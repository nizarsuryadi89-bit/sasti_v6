<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property User_model $User_model
 * @property Siswa_model $Siswa_model
 * @property Guru_model $Guru_model
 */
class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        $this->load->model('User_model');
    }

    // Dashboard sederhana atau redirect
    public function index()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        // Redirect ke daftar siswa secara default
        redirect('user/siswa');
    }

    // Daftar akun siswa (cek akun)
    public function siswa()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $this->load->model('Siswa_model');
        
        // Dapatkan semua data
        $all_siswa = $this->Siswa_model->get_all_siswa_aktif()->result();
        $all_users = $this->User_model->get_all_users();
        $active_usernames = array_column($all_users, 'username');
        
        // Auto-aktivasi akun siswa yang belum ada (Fitur Otomatis)
        $count = 0;
        foreach ($all_siswa as $s) {
            if (!empty($s->nim) && !in_array($s->nim, $active_usernames)) {
                $data_user = [
                    'username' => $s->nim,
                    'password' => password_hash('patasjuara', PASSWORD_DEFAULT),
                    'level' => 'siswa',
                    'aktif' => 1
                ];
                $this->User_model->insert_user($data_user);
                $count++;
            }
        }
        
        // Refresh data user jika ada penambahan
        if ($count > 0) {
            $data['users'] = $this->User_model->get_all_users();
        } else {
            $data['users'] = $all_users;
        }
        
        $data['siswa'] = $all_siswa;

        $this->load->view('head');
        $this->load->view('list_pengguna', $data);
        $this->load->view('footer');
    }

    // Daftar akun orang tua
    public function orangtua()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $this->load->model('Siswa_model');
        $data['siswa'] = $this->Siswa_model->get_all_siswa_aktif()->result();
        $data['users'] = $this->User_model->get_all_users_ortu();

        $this->load->view('head');
        $this->load->view('list_pengguna_ortu', $data);
        $this->load->view('footer');
    }

    public function guru()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $this->load->model('Guru_model');
        $users = $this->User_model->get_all_users_guru();
        foreach ($users as &$user) {
            $user->roles = $this->User_model->get_user_roles($user->username);
            if (empty($user->roles)) {
                $user->roles = [$user->level == 'guru' ? 'guru_umum' : $user->level];
            }
        }
        $data['users'] = $users;
        $data['guru'] = $this->Guru_model->get_all_guru()->result();
        $data['top_guru'] = $this->User_model->get_top_active_guru(5);
        $data['hak_akses_list'] = $this->db->order_by('hak_id', 'ASC')->get('tbl_hakakases')->result();
        
        $has_sarpras = is_file(APPPATH . 'libraries/Sarpras_access.php') && is_file(APPPATH . 'config/sarpras.php');
        if ($has_sarpras) {
            $this->load->library('Sarpras_access');
            $data['sarpras_role_options'] = $this->sarpras_access->role_options();
            $data['sarpras_form_token'] = $this->sarpras_access->can('manage_roles')
                ? $this->sarpras_access->form_token() : '';
        } else {
            $data['sarpras_role_options'] = [];
            $data['sarpras_form_token'] = '';
        }

        $this->load->view('head');
        $this->load->view('list_pengguna_guru', $data);
        $this->load->view('footer');
    }

    // Update akun guru (level, aktif/non-aktif, reset password opsional)
    public function update_guru()
    {
        $has_sarpras = is_file(APPPATH . 'libraries/Sarpras_access.php') && is_file(APPPATH . 'config/sarpras.php');
        if ($has_sarpras) {
            $this->load->library('Sarpras_access');
            if (!$this->sarpras_access->require_role_form()) {
                return;
            }
            $username = $this->input->post('username');
            try {
                $roles_post = $this->sarpras_access->validate_roles($this->input->post('roles'));
            } catch (InvalidArgumentException $exception) {
                show_error($exception->getMessage(), 400);
                return;
            } catch (RuntimeException $exception) {
                show_error($exception->getMessage(), 503);
                return;
            }
        } else {
            $username = $this->input->post('username');
            $roles_post = (array) $this->input->post('roles');
        }
        
        // Determine the highest level for backward compatibility
        if (in_array('administrator', $roles_post)) {
            $level = 'administrator';
        } else {
            $level = 'guru';
        }

        $aktif = $this->input->post('aktif') ? '1' : '0';
        $reset_pw = $this->input->post('reset_password');

        if (!is_string($username) || trim($username) === '' || strlen($username) > 50) {
            show_error('Username tidak valid.', 400);
            return;
        }

        $data = ['level' => $level, 'aktif' => $aktif];
        if (!empty($reset_pw)) {
            $data['password'] = password_hash($reset_pw, PASSWORD_DEFAULT);
        }

        if (!$this->db->trans_start()) {
            show_error('Transaksi akun belum tersedia.', 503);
            return;
        }

        if (method_exists($this->User_model, 'lock_user_by_username')) {
            try {
                $target = $this->User_model->lock_user_by_username($username);
            } catch (Exception $exception) {
                $this->db->trans_rollback();
                show_error('Akun belum dapat diperbarui.', 503);
                return;
            }
        } else {
            $target = $this->User_model->get_user_by_username($username);
        }

        if (!$target) {
            $this->db->trans_rollback();
            show_error('Akun tidak ditemukan.', 404);
            return;
        }
        // Pastikan jika ada guru_umum, posisikan di indeks paling awal
        if (in_array('guru_umum', $roles_post) || in_array('guru', $roles_post)) {
            $roles_post = array_diff($roles_post, ['guru_umum', 'guru']);
            array_unshift($roles_post, 'guru_umum');
            $roles_post = array_values(array_unique($roles_post));
        }
        $before_roles = $this->User_model->get_user_roles($username);
        $this->User_model->update_user_guru($username, $data);
        $this->User_model->update_user_roles($username, $roles_post);
        $this->_log_sarpras_roles($username, $before_roles, $roles_post);
        $saved = $this->db->trans_complete();

        if ($saved) {
            $this->session->set_flashdata('success', 'Akun guru dan peran berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui akun guru');
        }
        redirect('user/guru');
    }

    public function toggle_aktif_guru_ajax()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $username = $this->input->post('username');
        $status = $this->input->post('status');
        
        $this->load->model('User_model');
        $aktif = ($status == 1 || $status == '1') ? '1' : '0';
        
        if ($this->User_model->update_user_guru($username, ['aktif' => $aktif])) {
            $msg = ($aktif == '1') ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.';
            echo json_encode(['success' => true, 'message' => $msg]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengubah status di database.']);
        }
    }

    public function toggle_aktif_guru($username, $status)
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }
        
        $aktif = ($status == 1) ? 1 : 0;
        
        if ($this->User_model->update_user_guru($username, ['aktif' => $aktif])) {
            $msg = ($aktif == 1) ? 'Akun berhasil diaktifkan' : 'Akun berhasil dinonaktifkan';
            $this->session->set_flashdata('success', $msg);
        } else {
            $this->session->set_flashdata('error', 'Gagal merubah status akun');
        }
        
        redirect('user/guru');
    }

    // Tambah Guru Baru & Akunnya
    public function simpan_guru()
    {
        $has_sarpras = is_file(APPPATH . 'libraries/Sarpras_access.php') && is_file(APPPATH . 'config/sarpras.php');
        if ($has_sarpras) {
            $this->load->library('Sarpras_access');
            if (!$this->sarpras_access->require_role_form()) {
                return;
            }
            try {
                $roles_post = $this->sarpras_access->validate_roles($this->input->post('roles'));
            } catch (InvalidArgumentException $exception) {
                show_error($exception->getMessage(), 400);
                return;
            } catch (RuntimeException $exception) {
                show_error($exception->getMessage(), 503);
                return;
            }
        } else {
            $roles_post = (array) $this->input->post('roles');
        }

        // Pastikan peran guru_umum selalu berada di urutan pertama untuk guru baru
        if (in_array('guru_umum', $roles_post) || in_array('guru', $roles_post)) {
            $roles_post = array_diff($roles_post, ['guru_umum', 'guru']);
            array_unshift($roles_post, 'guru_umum');
            $roles_post = array_values(array_unique($roles_post));
        }

        $nip = trim($this->input->post('nip'));
        $nama = trim($this->input->post('nama'));
        $mapel = trim($this->input->post('mapel'));
        $password = trim($this->input->post('password'));

        if (empty($nip) || empty($nama) || empty($password)) {
            $this->session->set_flashdata('error', 'NIP, Nama, and Password wajib diisi');
            redirect('user/guru');
        }

        // Cek apakah NIP sudah ada di tbl_guru
        $this->load->model('Guru_model');
        $cek_guru = $this->Guru_model->get_guru_by_nip($nip);
        if ($cek_guru) {
            $this->session->set_flashdata('error', 'NIP sudah terdaftar');
            redirect('user/guru');
        }

        // Cek apakah username sudah ada di tbl_user
        $cek_user = $this->User_model->get_user_by_username($nip);
        if ($cek_user) {
            $this->session->set_flashdata('error', 'Username (NIP) sudah digunakan');
            redirect('user/guru');
        }

        // Determine the highest level for backward compatibility
        if (in_array('administrator', $roles_post)) {
            $level = 'administrator';
        } else {
            $level = 'guru';
        }

        if (!$this->db->trans_start()) {
            show_error('Transaksi akun belum tersedia.', 503);
            return;
        }

        // 1. Simpan ke tbl_guru
        $data_guru = [
            'guru_nip' => $nip,
            'guru_namalengkap' => $nama,
            'guru_mapel' => $mapel
        ];
        $this->db->insert('tbl_guru', $data_guru);

        // 2. Simpan ke users
        $data_user = [
            'username' => $nip,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'level' => $level,
            'aktif' => '1'
        ];
        $this->db->insert('users', $data_user);

        // 3. Simpan peran ke tbl_role_akses
        foreach ($roles_post as $role) {
            $this->db->insert('tbl_role_akses', [
                'username' => $nip,
                'role' => $role
            ]);
        }

        $this->_log_sarpras_roles($nip, [], $roles_post);
        $saved = $this->db->trans_complete();

        if (!$saved) {
            $this->session->set_flashdata('error', 'Gagal menyimpan data guru');
        } else {
            $this->session->set_flashdata('success', 'Data guru dan akun berhasil dibuat');
        }

        redirect('user/guru');
    }

    private function _log_sarpras_roles($username, $before, $after)
    {
        if (!isset($this->sarpras_access)) {
            return;
        }
        $keys = array_keys($this->sarpras_access->role_options());
        $before = array_values(array_intersect($before, $keys));
        $after = array_values(array_intersect($after, $keys));
        sort($before);
        sort($after);
        if ($before === $after) {
            return;
        }
        $actor = $this->sarpras_access->current_user();
        $this->load->model('Activity_log_model');
        $this->load->library('user_agent');
        $this->Activity_log_model->add_log([
            'user_id' => (string) $actor['id'],
            'username' => $actor['username'],
            'nama_user' => $actor['nama'],
            'role' => $actor['level'],
            'action' => 'SARPRAS_ROLE_UPDATED',
            'description' => json_encode(['username' => $username, 'before' => $before, 'after' => $after]),
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->agent->agent_string(),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    // Reset password siswa/guru oleh admin
    public function reset_password()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }
        $username = $this->input->post('username');
        $new_pw = $this->input->post('new_password');

        if (empty($username) || empty($new_pw)) {
            $this->session->set_flashdata('error', 'Username dan password baru wajib diisi');
            redirect('user');
        }

        $updated = $this->User_model->update_user($username, [
            'password' => password_hash($new_pw, PASSWORD_DEFAULT)
        ]);

        if ($updated) {
            $this->session->set_flashdata('success', 'Password berhasil direset');
        } else {
            $this->session->set_flashdata('error', 'Gagal mereset password');
        }

        $redirect_to = $this->input->post('redirect_to');
        if ($redirect_to === 'guru') {
            redirect('user/guru');
        }
        redirect('user/siswa');
    }

    public function bulk_aktivasi_siswa()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }

        $this->load->model('Siswa_model');
        $all_siswa = $this->Siswa_model->get_all_siswa_aktif()->result();
        $all_users = $this->User_model->get_all_users();
        
        $active_usernames = array_column($all_users, 'username');
        
        $count = 0;
        foreach ($all_siswa as $s) {
            if (!in_array($s->nim, $active_usernames)) {
                $data_user = [
                    'username' => $s->nim,
                    'password' => password_hash('patasjuara', PASSWORD_DEFAULT), // Default Pass = patasjuara
                    'level' => 'siswa',
                    'aktif' => 1
                ];
                $this->User_model->insert_user($data_user);
                $count++;
            }
        }

        if ($count > 0) {
            $this->session->set_flashdata('success', $count . ' akun baru berhasil diaktivasi otomatis.');
        } else {
            $this->session->set_flashdata('info', 'Semua siswa sudah memiliki akun aktif.');
        }
        
        redirect('user/siswa');
    }

    public function aktivasi_siswa()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }

        $nim = $this->input->post('nim');
        if (empty($nim)) {
            $this->session->set_flashdata('error', 'Data siswa tidak valid.');
            redirect('user/siswa');
        }

        $exists = $this->User_model->get_user_by_username($nim);
        if ($exists) {
            $this->session->set_flashdata('error', 'Akun siswa sudah aktif.');
            redirect('user/siswa');
        }

        $this->load->model('Siswa_model');
        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        
        if (!$siswa) {
            $this->session->set_flashdata('error', 'Data siswa tidak ditemukan di database pokok.');
            redirect('user/siswa');
        }

        $data_user = [
            'username' => $nim,
            'password' => password_hash('patasjuara', PASSWORD_DEFAULT),
            'level' => 'siswa',
            'aktif' => 1
        ];

        if ($this->User_model->insert_user($data_user)) {
            $this->session->set_flashdata('success', 'Akun ' . $siswa['nama'] . ' berhasil diaktivasi.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengaktivasi akun.');
        }

        redirect('user/siswa');
    }

    public function aktivasi_guru()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }

        $nip = trim($this->input->post('nip'));
        if (empty($nip)) {
            $this->session->set_flashdata('error', 'Data guru tidak valid.');
            redirect('user/guru');
        }

        $exists = $this->User_model->get_user_by_username($nip);
        if ($exists) {
            $this->session->set_flashdata('error', 'Akun guru sudah aktif.');
            redirect('user/guru');
        }

        $this->load->model('Guru_model');
        $guru = $this->Guru_model->get_guru_by_nip($nip);
        
        if (!$guru) {
            $this->session->set_flashdata('error', 'Data guru tidak ditemukan.');
            redirect('user/guru');
        }

        $data_user = [
            'username' => $nip,
            'password' => password_hash('patasjuara', PASSWORD_DEFAULT), // Default pass = patasjuara
            'level' => 'guru',
            'aktif' => 1
        ];

        $this->db->trans_start();
        $this->User_model->insert_user($data_user);
        $this->db->insert('tbl_role_akses', ['username' => $nip, 'role' => 'guru_umum']);
        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE) {
            $this->session->set_flashdata('success', 'Akun ' . $guru['guru_namalengkap'] . ' berhasil diaktivasi.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengaktivasi akun.');
        }

        redirect('user/guru');
    }

    public function bulk_aktivasi_guru()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }

        $this->load->model('Guru_model');
        $all_guru = $this->Guru_model->get_all_guru()->result();
        $all_users = $this->User_model->get_all_users_guru();
        
        $active_usernames = array_column($all_users, 'username');
        
        $this->db->trans_start();
        $count = 0;
        $count_updated = 0;

        foreach ($all_guru as $g) {
            $nip = trim($g->guru_nip);
            
            if (!in_array($nip, $active_usernames)) {
                // Buat akun baru jika belum ada
                $data_user = [
                    'username' => $nip,
                    'password' => password_hash('patasjuara', PASSWORD_DEFAULT),
                    'level' => 'guru',
                    'aktif' => '1'
                ];
                $this->User_model->insert_user($data_user);
                $this->db->insert('tbl_role_akses', ['username' => $nip, 'role' => 'guru_umum']);
                $count++;
            } else {
                // Jika akun sudah ada tapi non-aktif, aktifkan kembali
                foreach ($all_users as $u) {
                    // Cek jika username cocok dan status tidak aktif (bisa '0' atau 0 atau null/kosong tapi array_key exists)
                    if (trim($u->username) == $nip && (isset($u->aktif) && ($u->aktif === '0' || $u->aktif === 0 || $u->aktif == 0))) {
                        $this->User_model->update_user_guru($nip, ['aktif' => '1']);
                        $count_updated++;
                        break;
                    }
                }
            }
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE && ($count > 0 || $count_updated > 0)) {
            $msg = '';
            if ($count > 0) $msg .= $count . ' akun baru dibuat. ';
            if ($count_updated > 0) $msg .= $count_updated . ' akun non-aktif telah diaktifkan kembali.';
            $this->session->set_flashdata('success', $msg);
        } else {
            $this->session->set_flashdata('info', 'Semua guru sudah memiliki akun dan berstatus aktif (Debug: count='.$count.', updated='.$count_updated.').');
        }
        
        redirect('user/guru');
    }
    // Daftar akun admin & administrator
    public function admin()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('home');
        }

        $data['users'] = $this->User_model->get_all_admins();
        $data['judul'] = "Kelola Akun Admin";

        $this->load->view('head', $data);
        $this->load->view('list_pengguna_admin', $data);
        $this->load->view('footer', $data);
    }

    public function tambah_admin()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }

        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $level = $this->input->post('level');

        if (empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'Username dan Password wajib diisi');
            redirect('user/admin');
        }

        // Check if exists
        if ($this->User_model->get_user_by_username($username)) {
            $this->session->set_flashdata('error', 'Username sudah digunakan');
            redirect('user/admin');
        }

        $data = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'level' => $level,
            'aktif' => 1
        ];

        if ($this->User_model->insert_user($data)) {
            $this->session->set_flashdata('success', 'Akun admin berhasil dibuat');
        } else {
            $this->session->set_flashdata('error', 'Gagal membuat akun');
        }
        redirect('user/admin');
    }

    public function update_admin()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }

        $id = $this->input->post('id');
        $level = $this->input->post('level');
        $password = $this->input->post('password');

        $data = ['level' => $level];
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($this->User_model->update_user($id, $data, true)) {
            $this->session->set_flashdata('success', 'Akun admin berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui akun');
        }
        redirect('user/admin');
    }

    public function hapus_admin($id)
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }

        // Prevent self-deletion
        if ($id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Anda tidak dapat menghapus akun sendiri');
            redirect('user/admin');
        }

        if ($this->User_model->delete_user($id)) {
            $this->session->set_flashdata('success', 'Akun berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus akun');
        }
        redirect('user/admin');
    }
}


