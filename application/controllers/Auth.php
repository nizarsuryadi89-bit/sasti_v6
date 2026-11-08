<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_User_agent $agent
 * @property User_model $User_model
 * @property Siswa_model $Siswa_model
 * @property Sekolah_model $Sekolah_model
 * @property Nilai_model $Nilai_model
 * @property Guru_model $Guru_model
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        $this->load->model('User_model'); // Pastikan model User_model ada
        $this->load->model('Siswa_model'); // Pastikan model Siswa_model ada
    }

    public function index()
    {
        // Cek apakah user sudah login
        if ($this->session->userdata('user_id')) {
            redirect('home'); // Redirect ke halaman home jika sudah login
        }

        // Load models for ranking data
        $this->load->model('Sekolah_model');
        $this->load->model('Nilai_model');

        // Get dashboard mode
        $sekolah_info = $this->Sekolah_model->get_sekolah_data()->row();
        $dashboard_mode = isset($sekolah_info->dashboard_mode) ? $sekolah_info->dashboard_mode : 'default';

        $data = [];
        $data['dashboard_mode'] = $dashboard_mode;
        $data['sekolah'] = $sekolah_info;
        $data['rankings'] = [];

        // If ranking mode is active, calculate rankings
        if ($dashboard_mode == 'ranking_paralel') {
            $data['rankings'] = $this->_get_ranking_paralel();
        }

        $this->load->view('head');
        $this->load->view('login', $data);
        $this->load->view('footer');
    }

    private function _get_ranking_paralel()
    {
        $cache_file = APPPATH . 'cache/ranking_paralel.json';
        if (file_exists($cache_file) && (time() - filemtime($cache_file)) < 3600) {
            $cached_data = json_decode(file_get_contents($cache_file), true);
            if ($cached_data) return $cached_data;
        }

        $subjects = ['pai', 'ppkn', 'indo', 'mat', 'ing', 'sji', 'pkwu', 'pjok', 'inf', 'seni', 'sun', 'mam', 'bio', 'sos', 'kim', 'inglm', 'indl', 'jer', 'sejm', 'fis', 'eko', 'geo'];

        $rankings = [
            'X' => [],
            'XI' => [],
            'XII' => []
        ];

        $semesters_map = [
            'XII' => ['sems' => [5, 6], 'where' => "r.rombel_nama LIKE 'XII%'"],
            'XI'  => ['sems' => [3, 4], 'where' => "r.rombel_nama LIKE 'XI%' AND r.rombel_nama NOT LIKE 'XII%'"],
            'X'   => ['sems' => [1, 2], 'where' => "r.rombel_nama LIKE 'X%' AND r.rombel_nama NOT LIKE 'XI%' AND r.rombel_nama NOT LIKE 'XII%'"]
        ];

        foreach ($semesters_map as $kelas => $config) {
            // Build the dynamic sum SQL string for this class
            $sum_sql_parts = [];
            foreach ($subjects as $sub) {
                foreach ($config['sems'] as $sem) {
                    $sum_sql_parts[] = "IFNULL(n.{$sub}_{$sem}, 0)";
                }
            }
            $total_sql = implode(' + ', $sum_sql_parts);

            $this->db->select("n.nim, s.nama as nama_siswa, r.rombel_nama, s.foto, ($total_sql) as total", FALSE);
            $this->db->from('tbl_nilai n');
            $this->db->join('tbl_siswa s', 'n.nim = s.nim', 'left');
            $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
            $this->db->where($config['where'], null, false);
            $this->db->having('total >', 0);
            $this->db->order_by('total', 'DESC');
            $this->db->limit(3);

            $results = $this->db->get()->result_array();
            
            foreach ($results as $res) {
                $rankings[$kelas][] = [
                    'nim' => $res['nim'],
                    'nama' => $res['nama_siswa'],
                    'rombel' => $res['rombel_nama'],
                    'total' => (float)$res['total'],
                    'foto' => $res['foto']
                ];
            }
        }

        @file_put_contents($cache_file, json_encode($rankings));
        return $rankings;
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // Cek login sebagai User (Admin/Guru/Siswa/Operator)
        $user = $this->User_model->get_user($username);

        if (!$user) {
            log_activity('LOGIN_FAILED', 'Username tidak ditemukan: ' . $username, $username, 'guest');
            $this->session->set_flashdata('error', 'Username/NIP/NIS tidak terdaftar di sistem!<br><small class="mt-1 d-block opacity-75">Pastikan Anda memasukkan identitas dengan benar.</small>');
            redirect('auth');
            return;
        }

        if (!password_verify($password, $user->password)) {
            log_activity('LOGIN_FAILED', 'Password salah untuk username: ' . $username, $username, 'guest');
            $this->session->set_flashdata('error', 'Password yang Anda masukkan salah!<br><small class="mt-1 d-block opacity-75">Silakan hubungi admin atau <a href="'.site_url('auth/forgot_password').'" class="text-white text-decoration-underline fw-bold">Reset Password</a>.</small>');
            redirect('auth');
            return;
        }

        // Cek apakah akun dinonaktifkan (jika field aktif ada dan bernilai 0)
        if (isset($user->aktif) && $user->aktif == 0) {
            log_activity('LOGIN_FAILED', 'Percobaan login ke akun non-aktif: ' . $username, $username, 'guest');
            $this->session->set_flashdata('error', 'Akun Anda sedang dinonaktifkan!<br><small class="mt-1 d-block opacity-75">Silakan hubungi Administrator sekolah untuk membuka blokir.</small>');
            redirect('auth');
            return;
        }

        // --- LOGIN BERHASIL --- //
        $this->session->set_userdata('user_id', $user->id);
        $this->session->set_userdata('level', $user->level);
        $this->session->set_userdata('username', $user->username);
        $this->session->set_userdata('nama', $user->username); // Default nama

        // Load roles from database
        $roles = $this->User_model->get_user_roles($user->username);
        if (empty($roles)) {
            $roles = [$user->level == 'guru' ? 'guru_umum' : $user->level];
        }

        // Ambil nama asli jika siswa/guru/ortu
        if ($user->level == 'siswa') {
            $siswa = $this->Siswa_model->get_siswa_by_nim($user->username);
            if ($siswa) {
                $this->session->set_userdata('nama', $siswa['nama']);
            }
        } elseif ($user->level == 'orangtua') {
            $nim = str_replace('ortu_', '', $user->username);
            $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
            if ($siswa) {
                $this->session->set_userdata('nama', 'Ortu: ' . $siswa['nama']);
                $this->session->set_userdata('nis_siswa', $nim);
            }
        } else {
            // Untuk guru, admin, dan administrator, kita cek ke tbl_guru
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($user->username);
            if ($guru) {
                $this->session->set_userdata('nama', $guru['guru_namalengkap']);
                $this->session->set_userdata('guru_id', $guru['guru_id']);
                
                // Dynamic check for walikelas assignment
                $is_walikelas = $this->db->get_where('tbl_rombel', ['walikelas_id' => $guru['guru_id']])->num_rows() > 0;
                if ($is_walikelas && !in_array('walikelas', $roles)) {
                    $roles[] = 'walikelas';
                }
                
                // Dynamic check for BK assignment or mapel keywords
                $is_bk_assigned = $this->db->get_where('tbl_siswa', ['gurubp_id' => $guru['guru_id'], 'status' => '1'])->num_rows() > 0;
                $mapel = strtolower($guru['guru_mapel']);
                $is_bk_mapel = (strpos($mapel, 'bk') !== false || strpos($mapel, 'konseling') !== false || strpos($mapel, 'bimbingan') !== false);
                
                if ($is_bk_assigned || $is_bk_mapel || in_array('bk', $roles)) {
                    if (!in_array('bk', $roles)) {
                        $roles[] = 'bk';
                    }
                    $this->session->set_userdata('is_bk', true);
                }
            } else {
                // Fallback untuk admin murni yang tidak ada di tbl_guru
                if (!empty($user->nama)) {
                    $this->session->set_userdata('nama', $user->nama);
                }
            }
        }

        $this->session->set_userdata('roles', $roles);
        $this->session->set_userdata('current_role', $roles[0]);


        // Update last_login and increment login_count
        $this->User_model->update_user($user->id, ['last_login' => date('Y-m-d H:i:s')], true);
        $this->User_model->increment_login_count($user->id);

        // Log activity
        log_activity('LOGIN', 'Berhasil login ke dalam sistem.');

        if ($user->level == 'orangtua') {
            redirect('orangtua');
        } else {
            redirect('home');
        }
    }

    public function logout()
    {
        log_activity('LOGOUT', 'Berhasil logout dari sistem.');
        // Stop notifications for this browser when its account signs out.
        $push_hash = $this->session->userdata('pwa_subscription_hash');
        if ($push_hash) {
            $this->load->model('Pwa_model');
            if ($this->Pwa_model->ready()) {
                $this->Pwa_model->remove_subscription($this->session->userdata('user_id'), $push_hash);
            }
        }
        $this->session->sess_destroy();
        redirect('auth');
    }

    public function switch_role($role)
    {
        $roles = $this->session->userdata('roles');
        if ($roles && in_array($role, $roles)) {
            $this->session->set_userdata('current_role', $role);
            log_activity('SWITCH_ROLE', 'Beralih hak akses ke: ' . strtoupper(str_replace('_', ' ', $role)));
            $this->session->set_flashdata('success', 'Berhasil beralih hak akses ke: ' . strtoupper(str_replace('_', ' ', $role)));
        }
        redirect($this->agent->referrer() ?: 'home');
    }

    public function register()
    {
        // Cek apakah user sudah login
        if ($this->session->userdata('user_id')) {
            redirect('home'); // Redirect ke halaman home jika sudah login
        }
        // Jika belum login, tampilkan halaman register
        $this->load->helper('form');
        $this->load->view('head');
        $this->load->view('register');
        $this->load->view('footer');
    }

    public function do_register()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $level = $this->input->post('level');

        // cek username adalah NIM yang ada di tabel siswa
        $ceknim = $this->User_model->get_siswa_by_nim($username);
        if (!$ceknim) {
            $this->session->set_flashdata('error', 'NIS tidak ditemukan! / NIS tidak aktif!');
            redirect('auth/register');
        }

        // Validasi input
        if (empty($username) || empty($password) || empty($level)) {
            $this->session->set_flashdata('error', 'Semua field harus diisi!');
            redirect('auth/register');
        }

        // Cek apakah username sudah ada
        if ($this->User_model->get_user($username)) {
            $this->session->set_flashdata('error', 'Username sudah terdaftar!');
            redirect('auth/register');
        }

        // Simpan user baru
        $data = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'level' => $level
        ];

        if ($this->User_model->insert_user($data)) {
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
            redirect('auth');
        }
        else {
            $this->session->set_flashdata('error', 'Registrasi gagal! Coba lagi.');
            redirect('auth/register');
        }
    }


    public function forgot_password()
    {
        // Cek apakah user sudah login
        if ($this->session->userdata('user_id')) {
            redirect('home'); // Redirect ke halaman home jika sudah login
        }
        // Jika belum login, tampilkan halaman forgot password
        $this->load->view('head');
        $this->load->view('forgot_password');
        $this->load->view('footer');
    }

    public function request_reset()
    {
        $username = $this->input->post('username');

        // Validasi input
        if (empty($username)) {
            $this->session->set_flashdata('error', 'Username / NIS harus diisi!');
            redirect('auth/forgot_password');
        }

        // Cek apakah user ada
        $user = $this->User_model->get_user($username);
        if (!$user) {
            $this->session->set_flashdata('error', 'Username tidak ditemukan!');
            redirect('auth/forgot_password');
        }
        
        // Cek apakah sudah ada pengajuan pending
        $pending = $this->db->get_where('tbl_reset_password', ['username' => $username, 'status' => 'pending'])->row();
        if ($pending) {
            $this->session->set_flashdata('error', 'Anda sudah mengajukan reset password dan sedang menunggu persetujuan Wali Kelas / Admin.');
            redirect('auth');
        }

        // Masukkan pengajuan
        $this->db->insert('tbl_reset_password', [
            'username' => $username,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->session->set_flashdata('success', 'Pengajuan reset password berhasil dikirim. Silakan tunggu persetujuan dari Wali Kelas atau Admin.');
        redirect('auth');
    }

    public function approve_reset_request($id)
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'guru'])) {
            redirect('auth');
        }
        
        $request = $this->db->get_where('tbl_reset_password', ['id' => $id, 'status' => 'pending'])->row();
        if ($request) {
            // Check if guru is walikelas for this user
            if ($level == 'guru') {
                $guru_id = $this->session->userdata('guru_id');
                $is_authorized = false;
                
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $request->username])->row();
                if ($siswa) {
                    $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $siswa->rombel_id])->row();
                    if ($rombel && $rombel->walikelas_id == $guru_id) {
                        $is_authorized = true;
                    }
                }
                
                if (!$is_authorized) {
                    $this->session->set_flashdata('error', 'Akses ditolak: Anda bukan walikelas siswa tersebut.');
                    redirect($this->agent->referrer() ?: 'home');
                    return;
                }
            }

            // Update status pengajuan
            $this->db->where('id', $id);
            $this->db->update('tbl_reset_password', ['status' => 'approved']);
            
            // Reset password ke default user request 'patasteratas'
            $this->User_model->update_user($request->username, ['password' => password_hash('patasteratas', PASSWORD_DEFAULT)]);
            
            $this->session->set_flashdata('success', 'Pengajuan reset password untuk ' . $request->username . ' disetujui. Password direset menjadi: patasteratas');
        }
        redirect($this->agent->referrer() ?: 'home');
    }
    
    public function reject_reset_request($id)
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'guru'])) {
            redirect('auth');
        }
        
        $request = $this->db->get_where('tbl_reset_password', ['id' => $id, 'status' => 'pending'])->row();
        if ($request) {
            // Check if guru is walikelas for this user
            if ($level == 'guru') {
                $guru_id = $this->session->userdata('guru_id');
                $is_authorized = false;
                
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $request->username])->row();
                if ($siswa) {
                    $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $siswa->rombel_id])->row();
                    if ($rombel && $rombel->walikelas_id == $guru_id) {
                        $is_authorized = true;
                    }
                }
                
                if (!$is_authorized) {
                    $this->session->set_flashdata('error', 'Akses ditolak: Anda bukan walikelas siswa tersebut.');
                    redirect($this->agent->referrer() ?: 'home');
                    return;
                }
            }

            // Update status pengajuan
            $this->db->where('id', $id);
            $this->db->update('tbl_reset_password', ['status' => 'rejected']);
            
            $this->session->set_flashdata('success', 'Pengajuan reset password untuk ' . $request->username . ' ditolak.');
        }
        redirect($this->agent->referrer() ?: 'home');
    }



    function list_pengguna()
    {
        // Cek apakah user sudah login
        if (!$this->session->userdata('user_id')) {
            redirect('auth'); // Redirect ke halaman login jika belum login
        }

        $data['users'] = $this->User_model->get_all_users();
        $data['siswa'] = $this->Siswa_model->get_all_siswa()->result();

        $this->load->view('head');
        $this->load->view('list_pengguna', $data);
        $this->load->view('footer');
    }

    function list_pengguna_guru()
    {
        // Cek apakah user sudah login
        if (!$this->session->userdata('user_id')) {
            redirect('auth'); // Redirect ke halaman login jika belum login
        }

        $this->load->model('Guru_model');
        $data['users'] = $this->User_model->get_all_users_guru(); // Pastikan method ini ada di User_model
        $data['guru'] = $this->Guru_model->get_all_guru()->result();

        $this->load->view('head');
        $this->load->view('list_pengguna_guru', $data);
        $this->load->view('footer');
    }

    // Update akun guru (level, aktif/non-aktif, reset password opsional)
    public function update_akun_guru()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }
        $username = $this->input->post('username');
        $level = isset($_POST['level']) ? $_POST['level'] : 'guru';
        $aktif = $this->input->post('aktif') ? 1 : 0;
        $reset_pw = $this->input->post('reset_password');
        if (empty($username)) {
            $this->session->set_flashdata('error', 'Username tidak boleh kosong');
            redirect('auth/list_pengguna_guru');
        }
        $data = ['level' => $level, 'aktif' => $aktif];
        if (!empty($reset_pw)) {
            $data['password'] = password_hash($reset_pw, PASSWORD_DEFAULT);
        }
        if ($this->User_model->update_user_guru($username, $data)) {
            $this->session->set_flashdata('success', 'Akun guru berhasil diperbarui');
        }
        else {
            $this->session->set_flashdata('error', 'Gagal memperbarui akun guru');
        }
        redirect('auth/list_pengguna_guru');
    }

    // Reset password siswa/guru oleh admin
    public function admin_reset_password()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }
        $username = $this->input->post('username');
        $new_pw = $this->input->post('new_password');
        
        if (empty($new_pw)) {
            $new_pw = 'patasteratas';
        }

        if (empty($username)) {
            $this->session->set_flashdata('error', 'Username wajib diisi');
            redirect($this->agent->referrer() ?: 'auth');
        }
        $updated = $this->User_model->update_user($username, ['password' => password_hash($new_pw, PASSWORD_DEFAULT)]);
        if ($updated) {
            log_activity('RESET_PASSWORD', 'Mereset password pengguna: ' . $username);
            $this->session->set_flashdata('success', 'Password berhasil direset ke patasteratas');
        }
        else {
            $this->session->set_flashdata('error', 'Gagal mereset password');
        }
        redirect($this->agent->referrer() ?: 'auth');
    }

    public function toggle_user_status()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('auth');
        }
        $username = $this->input->post('username');
        $status = $this->input->post('status');
        
        if (!empty($username)) {
            $this->User_model->update_user($username, ['aktif' => $status]);
            log_activity('STATUS_AKUN', ($status == 1 ? 'Mengaktifkan' : 'Menonaktifkan') . ' status akun pengguna: ' . $username);
            $this->session->set_flashdata('success', 'Status akun berhasil diperbarui');
        }
        redirect($this->agent->referrer() ?: 'auth');
    }

    function action_ganti_password()
    {
        // Cek apakah user sudah login
        if (!$this->session->userdata('username')) {
            redirect('auth'); // Redirect ke halaman login jika belum login
        }

        $username = $this->session->userdata('username');
        $old_password = $this->input->post('old_password');
        $new_password = $this->input->post('new_password');

        // Validasi input
        if (empty($old_password) || empty($new_password)) {
            $this->session->set_flashdata('error', 'Semua field harus diisi!');
            redirect('profile');
        }

        // Cek apakah password lama benar
        $user = $this->User_model->get_user_by_username($username);
        if (!$user || !password_verify($old_password, $user->password)) {
            $this->session->set_flashdata('error', 'Password lama salah!');
            redirect('profile');
        }

        // Update password baru
        $data = [
            'password' => password_hash($new_password, PASSWORD_DEFAULT)
        ];

        if ($this->User_model->update_user($username, $data)) {
            log_activity('UPDATE_PASSWORD', 'Pengguna berhasil memperbarui password mandiri.');
            $this->session->set_flashdata('success', 'Password berhasil diganti!');
            redirect('profile');
        }
        else {
            $this->session->set_flashdata('error', 'Gagal mengganti password! Coba lagi.');
            redirect('profile');
        }
    }

    // Register Orang Tua Page
    public function register_orangtua()
    {
        if ($this->session->userdata('user_id')) {
            redirect('home');
        }
        $this->load->view('register_orangtua');
    }

    // Process Register Orang Tua
    public function do_register_orangtua()
    {
        $nim = $this->input->post('nim'); // Ubah ambil nim
        $tgl_lahir = $this->input->post('tgl_lahir');
        $password = $this->input->post('password');
        $conf_password = $this->input->post('conf_password');

        // Validasi Password
        if ($password !== $conf_password) {
            $this->session->set_flashdata('error', 'Konfirmasi password tidak sesuai!');
            redirect('auth/register_orangtua');
        }

        // Cek Data Siswa (Verifikasi) using NIS (NIM)
        $siswa = $this->Siswa_model->cek_login_orangtua($nim, $tgl_lahir);

        if (!$siswa) {
            $this->session->set_flashdata('error', 'Data siswa tidak ditemukan! Pastikan NIS dan Tanggal Lahir benar.');
            redirect('auth/register_orangtua');
        }

        // Cek apakah akun sudah ada di table users
        // Username ortu = o + NIM
        $username_ortu = 'o' . $nim;

        $existing_user = $this->User_model->get_user($username_ortu);
        if ($existing_user) {
            $this->session->set_flashdata('error', 'Akun orang tua sudah terdaftar!');
            redirect('auth/register_orangtua');
        }

        $data = [
            'username' => $username_ortu,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'level' => 'orangtua',
            'aktif' => 1
        ];

        if ($this->User_model->insert_user($data)) {
            $this->session->set_flashdata('success', 'Akun Orang Tua berhasil dibuat! Username: <strong>' . $username_ortu . '</strong>');
            redirect('auth');
        }
        else {
            $this->session->set_flashdata('error', 'Gagal membuat akun.');
            redirect('auth/register_orangtua');
        }
    }

    // E-Kantin Admin Login
    public function kantin()
    {
        if ($this->session->userdata('user_id')) {
            $level = $this->session->userdata('level');
            if (in_array($level, ['administrator', 'admin', 'kasir', 'operator', 'kantin'])) {
                redirect('kantin/admin');
            } else {
                redirect('home');
            }
        }
        
        $this->load->view('head');
        $this->load->view('login_kantin');
        $this->load->view('footer');
    }

    public function do_login_kantin()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->get_user($username);

        if (!$user) {
            $this->session->set_flashdata('error', 'Username tidak terdaftar di sistem!');
            redirect('auth/kantin');
            return;
        }

        if (!password_verify($password, $user->password)) {
            $this->session->set_flashdata('error', 'Password yang Anda masukkan salah!');
            redirect('auth/kantin');
            return;
        }

        if (isset($user->aktif) && $user->aktif == 0) {
            $this->session->set_flashdata('error', 'Akun Anda sedang dinonaktifkan!');
            redirect('auth/kantin');
            return;
        }

        // Cek apakah dia benar-benar admin/kasir/kantin
        if (in_array($user->level, ['administrator', 'admin', 'kasir', 'operator', 'kantin'])) {
            $this->session->set_userdata('user_id', $user->id);
            $this->session->set_userdata('level', $user->level);
            $this->session->set_userdata('username', $user->username);
            $this->session->set_userdata('nama', 'Petugas Kantin'); 

            $this->User_model->update_user($user->id, ['last_login' => date('Y-m-d H:i:s')], true);
            $this->User_model->increment_login_count($user->id);
            log_activity('LOGIN', 'Berhasil login sebagai Petugas Kantin.', $user->username, $user->level, 'Petugas Kantin', $user->id);
            redirect('kantin/admin');
        } else {
            $this->session->set_flashdata('error', 'Akses ditolak! Akun Anda bukan petugas kantin.');
            redirect('auth/kantin');
        }
    }

}
