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

    private function _guru_role_catalog()
    {
        return [
            'administrator' => ['label' => 'Administrator', 'class' => 'danger', 'desc' => 'Akses penuh seluruh sistem & manajemen user'],
            'admin' => ['label' => 'Admin Reguler', 'class' => 'warning', 'desc' => 'Administrasi operasional sekolah'],
            'guru_umum' => ['label' => 'Guru Umum', 'class' => 'primary', 'desc' => 'Akses mengajar, nilai, kuis & presensi'],
            'walikelas' => ['label' => 'Wali Kelas', 'class' => 'success', 'desc' => 'Monitoring & pembinaan siswa per rombel'],
            'kepsek' => ['label' => 'Kepala Sekolah', 'class' => 'dark', 'desc' => 'Ringkasan eksekutif & supervisi sekolah'],
            'wakasek' => ['label' => 'Wakasek', 'class' => 'secondary', 'desc' => 'Koordinasi manajemen bidang wakil kepsek'],
            'wakasek_kesiswaan' => ['label' => 'Wakasek Kesiswaan', 'class' => 'secondary', 'desc' => 'Disiplin, pelanggaran, izin & kesiswaan'],
            'bk' => ['label' => 'Guru BP/BK', 'class' => 'info', 'desc' => 'Bimbingan konseling & penanganan siswa'],
            'pembina' => ['label' => 'Pembina', 'class' => 'info', 'desc' => 'Pembina ekstrakurikuler & kegiatan siswa'],
            'pelatih' => ['label' => 'Pelatih', 'class' => 'secondary', 'desc' => 'Pelatih kegiatan ekstrakurikuler'],
            'perpustakaan' => ['label' => 'Perpustakaan', 'class' => 'primary', 'desc' => 'Pengelola layanan perpustakaan'],
            'master' => ['label' => 'Master Data', 'class' => 'dark', 'desc' => 'Pengelolaan master data sekolah'],
            'operator' => ['label' => 'Operator', 'class' => 'warning', 'desc' => 'Operator administrasi & dapodik'],
            'kantin' => ['label' => 'Kantin', 'class' => 'secondary', 'desc' => 'Pengelola transaksi kantin'],
            'admin_sarpras' => ['label' => 'Admin Sarpras', 'class' => 'primary', 'desc' => 'Kelola penuh master, aset & mutasi sarpras'],
            'petugas_sarpras' => ['label' => 'Petugas Sarpras', 'class' => 'info', 'desc' => 'Input aset baru & update kondisi barang'],
            'viewer_sarpras' => ['label' => 'Viewer Sarpras', 'class' => 'secondary', 'desc' => 'Akses lihat data & laporan sarpras'],
        ];
    }

    private function _normalize_guru_roles($roles_raw)
    {
        $clean = [];
        foreach ((array) $roles_raw as $r) {
            if (!is_string($r)) {
                continue;
            }
            $r = trim($r);
            if ($r === '') {
                continue;
            }
            if ($r === 'guru') {
                $r = 'guru_umum';
            }
            if (!in_array($r, $clean, true)) {
                $clean[] = $r;
            }
        }
        if (empty($clean)) {
            $clean = ['guru_umum'];
        }
        if (in_array('guru_umum', $clean, true)) {
            $clean = array_values(array_diff($clean, ['guru_umum']));
            array_unshift($clean, 'guru_umum');
        }
        return $clean;
    }

    private function _respond_guru_update($is_ajax, $success, $message, $http_status = 200, $extra = [])
    {
        if ($is_ajax) {
            $payload = array_merge(['success' => (bool) $success, 'message' => $message], $extra);
            $this->output
                ->set_status_header($http_status)
                ->set_content_type('application/json')
                ->set_output(json_encode($payload));
            return;
        }
        $this->session->set_flashdata($success ? 'success' : 'error', $message);
        redirect('user/guru');
    }

    public function guru()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
            return;
        }

        $sess_level = (string) $this->session->userdata('level');
        $sess_roles = (array) $this->session->userdata('roles');
        if (!in_array($sess_level, ['administrator', 'admin', 'kepsek'], true) && !in_array('administrator', $sess_roles, true)) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin mengakses halaman manajemen akun guru.');
            redirect('home');
            return;
        }

        $this->load->model('Guru_model');
        $users = $this->User_model->get_all_users_guru();
        $usernames = array_column($users, 'username');
        $roles_map = $this->User_model->get_roles_map_for_usernames($usernames);

        foreach ($users as &$user) {
            $u_roles = isset($roles_map[$user->username]) ? $roles_map[$user->username] : [];
            if (empty($u_roles)) {
                $fallback = ($user->level === 'administrator') ? 'administrator' : 'guru_umum';
                $u_roles = [$fallback];
            }
            $user->roles = $this->_normalize_guru_roles($u_roles);
        }
        unset($user);

        $data['users'] = $users;
        $data['guru'] = $this->Guru_model->get_all_guru()->result();
        $data['top_guru'] = $this->User_model->get_top_active_guru(5);
        $data['hak_akses_list'] = $this->db->order_by('hak_id', 'ASC')->get('tbl_hakakases')->result();
        $data['role_catalog'] = $this->_guru_role_catalog();
        $data['current_username'] = (string) $this->session->userdata('username');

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

        $this->load->view('head', $data);
        $this->load->view('list_pengguna_guru', $data);
        $this->load->view('footer', $data);
    }

    // Update akun guru (peran, level, aktif/non-aktif, reset password opsional) - mendukung AJAX & form POST biasa
    public function update_guru()
    {
        $is_ajax = $this->input->is_ajax_request();
        $has_sarpras = is_file(APPPATH . 'libraries/Sarpras_access.php') && is_file(APPPATH . 'config/sarpras.php');

        if ($has_sarpras) {
            $this->load->library('Sarpras_access');
            if (!$this->sarpras_access->require_role_form()) {
                return;
            }
            try {
                $roles_post = $this->sarpras_access->validate_roles($this->input->post('roles'));
            } catch (InvalidArgumentException $exception) {
                $this->_respond_guru_update($is_ajax, false, $exception->getMessage(), 400);
                return;
            } catch (RuntimeException $exception) {
                $this->_respond_guru_update($is_ajax, false, $exception->getMessage(), 503);
                return;
            }
        } else {
            if ($this->session->userdata('level') !== 'administrator') {
                $this->_respond_guru_update($is_ajax, false, 'Anda tidak memiliki izin mengubah akses guru.', 403);
                return;
            }
            $roles_post = (array) $this->input->post('roles');
        }

        $username = trim((string) $this->input->post('username'));
        if ($username === '' || strlen($username) > 50) {
            $this->_respond_guru_update($is_ajax, false, 'Username tidak valid.', 400);
            return;
        }

        $roles_post = $this->_normalize_guru_roles($roles_post);

        $aktif_raw = $this->input->post('aktif');
        $aktif = ($aktif_raw === '1' || $aktif_raw === 1 || $aktif_raw === 'on' || $aktif_raw === true || $aktif_raw === 'true') ? '1' : '0';
        $reset_pw = (string) $this->input->post('reset_password');

        // Lindungi administrator agar tidak mengunci akses dirinya sendiri secara tidak sengaja
        $current_username = (string) $this->session->userdata('username');
        if ($username === $current_username) {
            if ($aktif !== '1') {
                $this->_respond_guru_update($is_ajax, false, 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang digunakan.', 400);
                return;
            }
            if ($this->session->userdata('level') === 'administrator' && !in_array('administrator', $roles_post, true)) {
                $this->_respond_guru_update($is_ajax, false, 'Anda tidak dapat mencabut peran Administrator dari akun Anda sendiri.', 400);
                return;
            }
        }

        if ($reset_pw !== '' && strlen($reset_pw) < 6) {
            $this->_respond_guru_update($is_ajax, false, 'Password baru minimal terdiri dari 6 karakter.', 400);
            return;
        }

        if (in_array('administrator', $roles_post, true)) {
            $level = 'administrator';
        } elseif (in_array('operator', $roles_post, true) && !in_array('guru_umum', $roles_post, true)) {
            $level = 'operator';
        } else {
            $level = 'guru';
        }

        $data = ['level' => $level, 'aktif' => $aktif];
        $password_changed = false;
        if ($reset_pw !== '') {
            $data['password'] = password_hash($reset_pw, PASSWORD_DEFAULT);
            $password_changed = true;
        }

        if (!$this->db->trans_start()) {
            $this->_respond_guru_update($is_ajax, false, 'Transaksi akun belum tersedia.', 503);
            return;
        }

        if (method_exists($this->User_model, 'lock_user_by_username')) {
            try {
                $target = $this->User_model->lock_user_by_username($username);
            } catch (Exception $exception) {
                $this->db->trans_rollback();
                $this->_respond_guru_update($is_ajax, false, 'Akun belum dapat diperbarui. Silakan coba lagi.', 503);
                return;
            }
        } else {
            $target = $this->User_model->get_user_by_username($username);
        }

        if (!$target) {
            $this->db->trans_rollback();
            $this->_respond_guru_update($is_ajax, false, 'Akun guru tidak ditemukan.', 404);
            return;
        }

        $before_roles = $this->User_model->get_user_roles($username);
        $this->User_model->update_user_guru($username, $data);
        $this->User_model->update_user_roles($username, $roles_post, false);
        $saved = $this->db->trans_complete();

        if (!$saved) {
            $this->_respond_guru_update($is_ajax, false, 'Gagal menyimpan perubahan akun guru ke database.', 500);
            return;
        }

        // Audit log dijalankan di luar transaksi utama agar tidak menggagalkan penyimpanan role
        try {
            $this->_log_sarpras_roles($username, $before_roles, $roles_post);
        } catch (Throwable $e) {
            log_message('error', 'Failed to log sarpras roles for ' . $username . ': ' . $e->getMessage());
        }

        // Sinkronkan session jika admin mengubah peran akunnya sendiri
        if ($username === $current_username) {
            $this->session->set_userdata('level', $level);
            $this->session->set_userdata('roles', $roles_post);
        }

        $catalog = $this->_guru_role_catalog();
        $role_items = [];
        foreach ($roles_post as $r) {
            $meta = isset($catalog[$r]) ? $catalog[$r] : ['label' => ucwords(str_replace('_', ' ', $r)), 'class' => 'secondary'];
            $role_items[] = [
                'key' => $r,
                'label' => $meta['label'],
                'class' => $meta['class'],
            ];
        }

        $msg = 'Akses & pengaturan akun guru berhasil diperbarui' . ($password_changed ? ' (termasuk password baru).' : '.');
        $this->_respond_guru_update($is_ajax, true, $msg, 200, [
            'user' => [
                'username' => $username,
                'level' => $level,
                'aktif' => (int) $aktif,
                'roles' => $roles_post,
                'role_items' => $role_items,
                'password_changed' => $password_changed,
            ],
        ]);
    }

    public function toggle_aktif_guru_ajax()
    {
        $this->output->set_content_type('application/json');

        if ($this->session->userdata('level') !== 'administrator') {
            $this->output->set_status_header(403)->set_output(json_encode(['success' => false, 'message' => 'Unauthorized']));
            return;
        }

        $username = trim((string) $this->input->post('username'));
        $status = $this->input->post('status');

        if ($username === '') {
            $this->output->set_status_header(400)->set_output(json_encode(['success' => false, 'message' => 'Username tidak valid.']));
            return;
        }

        $aktif = ($status == 1 || $status === '1') ? '1' : '0';
        if ($username === (string) $this->session->userdata('username') && $aktif !== '1') {
            $this->output->set_status_header(400)->set_output(json_encode(['success' => false, 'message' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']));
            return;
        }

        $target = $this->User_model->get_user_by_username($username);
        if (!$target) {
            $this->output->set_status_header(404)->set_output(json_encode(['success' => false, 'message' => 'Akun guru tidak ditemukan.']));
            return;
        }

        if ($this->User_model->update_user_guru($username, ['aktif' => $aktif])) {
            $msg = ($aktif == '1') ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.';
            $this->output->set_output(json_encode(['success' => true, 'message' => $msg, 'aktif' => (int) $aktif]));
        } else {
            $this->output->set_status_header(500)->set_output(json_encode(['success' => false, 'message' => 'Gagal mengubah status di database.']));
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

        $roles_post = $this->_normalize_guru_roles($roles_post);

        $nip = trim((string) $this->input->post('nip'));
        $nama = trim((string) $this->input->post('nama'));
        $mapel = trim((string) $this->input->post('mapel'));
        $password = (string) $this->input->post('password');

        if (empty($nip) || empty($nama) || empty($password)) {
            $this->session->set_flashdata('error', 'NIP, Nama, dan Password wajib diisi');
            redirect('user/guru');
            return;
        }
        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password minimal terdiri dari 6 karakter');
            redirect('user/guru');
            return;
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

        $saved = $this->db->trans_complete();

        if (!$saved) {
            $this->session->set_flashdata('error', 'Gagal menyimpan data guru');
        } else {
            try {
                $this->_log_sarpras_roles($nip, [], $roles_post);
            } catch (Throwable $e) {
                log_message('error', 'Failed to log sarpras roles on create for ' . $nip . ': ' . $e->getMessage());
            }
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


