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
            $c_role = $this->session->userdata('current_role') ?: $this->session->userdata('level');
            if ($c_role == 'kepsek' || ($this->session->userdata('level') == 'kepsek' && $c_role != 'guru_umum')) {
                redirect('kepsek');
            } else {
                redirect('home'); // Redirect ke halaman home jika sudah login
            }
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

        // --- Cek Deteksi Kepala Sekolah Secara Akurat ---
        $is_kepsek = false;
        if ($user->level == 'kepsek' || in_array('kepsek', $roles) || strtolower($user->username) == 'kepsek') {
            $is_kepsek = true;
        }

        // Cek jika akun memiliki mapel/jabatan kepala sekolah di tbl_guru (bukan kepala lab/perpus/jurusan)
        if (isset($guru) && $guru && !$is_kepsek) {
            $mapel = strtolower($guru['guru_mapel'] ?? '');
            $jabatan = strtolower($guru['guru_jabatan'] ?? '');
            if (
                strpos($mapel, 'kepala sekolah') !== false ||
                $mapel === 'kepsek' ||
                strpos($jabatan, 'kepala sekolah') !== false ||
                $jabatan === 'kepsek'
            ) {
                $is_kepsek = true;
            }
        }

        // Cek NIP Kepala Sekolah di tbl_sekolah
        $sekolah_check = $this->db->get('tbl_sekolah')->row();
        if ($sekolah_check && !empty($sekolah_check->nip)) {
            $clean_user = preg_replace('/[^0-9]/', '', (string)$user->username);
            $clean_sek_nip = preg_replace('/[^0-9]/', '', (string)$sekolah_check->nip);
            if (!empty($clean_sek_nip) && !empty($clean_user) && $clean_user === $clean_sek_nip) {
                $is_kepsek = true;
            }
        }

        // Normalisasi nama role lama 'guru' menjadi 'guru_umum'
        foreach ($roles as &$r_item) {
            if ($r_item === 'guru') {
                $r_item = 'guru_umum';
            }
        }
        unset($r_item);

        $raw_db_roles = $this->User_model->get_user_roles($user->username);

        if ($is_kepsek) {
            // KHUSUS KEPALA SEKOLAH:
            // Kepala sekolah tidak diberi peran guru_umum kecuali jika memiliki mata pelajaran mengajar aktif
            $has_teaching = !empty($guru['guru_mapel']) && strtolower(trim($guru['guru_mapel'])) !== 'kepala sekolah';
            if (!$has_teaching) {
                $roles = array_diff($roles, ['guru_umum', 'guru']);
            }
            if (!in_array('kepsek', $roles)) {
                $roles[] = 'kepsek';
            }
            $roles = array_diff($roles, ['kepsek']);
            array_unshift($roles, 'kepsek'); // Jadikan peran kepsek sebagai peran utama
            $roles = array_values(array_unique($roles));
            $this->session->set_userdata('is_kepsek', true);
        } else {
            // UNTUK GURU & MULTI-ROLE (Bukan Kepala Sekolah):
            // Jika akun guru memiliki hak akses guru_umum di database, posisikan guru_umum di indeks 0 (paling pertama)
            $has_guru = in_array('guru_umum', $roles) || in_array('guru', $roles) || $user->level == 'guru';
            if ($has_guru) {
                if (!in_array('guru_umum', $roles)) {
                    $roles[] = 'guru_umum';
                }
                $roles = array_diff($roles, ['guru_umum', 'guru']);
                array_unshift($roles, 'guru_umum');
                $roles = array_values(array_unique($roles));
            }
            $this->session->unset_userdata('is_kepsek');
        }

        $this->session->unset_userdata('has_switched_role'); // Reset switch role status saat login baru
        $this->session->set_userdata('roles', $roles);
        $this->session->set_userdata('current_role', $roles[0]);

        // Update last_login and increment login_count
        $this->User_model->update_user($user->id, ['last_login' => date('Y-m-d H:i:s')], true);
        $this->User_model->increment_login_count($user->id);

        // Log activity
        log_activity('LOGIN', 'Berhasil login ke dalam sistem.');

        if ($user->level == 'orangtua') {
            redirect('orangtua');
        } elseif (!$is_guru_user && ($is_kepsek || $this->session->userdata('is_kepsek') || $user->level == 'kepsek' || ($roles[0] ?? '') == 'kepsek')) {
            redirect('kepsek');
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
            $this->session->set_userdata('has_switched_role', true);
            log_activity('SWITCH_ROLE', 'Beralih hak akses ke: ' . strtoupper(str_replace('_', ' ', $role)));
            $this->session->set_flashdata('success', 'Berhasil beralih hak akses ke: ' . strtoupper(str_replace('_', ' ', $role)));
            if ($role == 'kepsek') {
                redirect('kepsek');
                return;
            } elseif ($role == 'pembina') {
                redirect('ekskul');
                return;
            } elseif ($role == 'walikelas') {
                redirect('walikelas');
                return;
            } elseif ($role == 'administrator' || $role == 'guru_umum' || $role == 'guru') {
                redirect('home');
                return;
            }
        }
        redirect($this->agent->referrer() ?: 'home');
    }

    public function register()
    {
        // Cek apakah user sudah login
        if ($this->session->userdata('user_id')) {
            $c_role = $this->session->userdata('current_role') ?: $this->session->userdata('level');
            if ($c_role == 'kepsek' || ($this->session->userdata('level') == 'kepsek' && $c_role != 'guru_umum')) {
                redirect('kepsek');
            } else {
                redirect('home'); // Redirect ke halaman home jika sudah login
            }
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
            $c_role = $this->session->userdata('current_role') ?: $this->session->userdata('level');
            if ($c_role == 'kepsek' || ($this->session->userdata('level') == 'kepsek' && $c_role != 'guru_umum')) {
                redirect('kepsek');
            } else {
                redirect('home'); // Redirect ke halaman home jika sudah login
            }
        }
        // Jika belum login, tampilkan halaman forgot password
        $this->load->view('head');
        $this->load->view('forgot_password');
        $this->load->view('footer');
    }

    public function request_reset()
    {
        $username         = trim((string) $this->input->post('username', true));
        $kelas            = trim((string) $this->input->post('kelas', true));
        $walikelas        = trim((string) $this->input->post('walikelas', true));
        $new_password     = (string) $this->input->post('new_password');
        $confirm_password = (string) $this->input->post('confirm_password');
        $old_data  = [
            'username'  => $username,
            'kelas'     => $kelas,
            'walikelas' => $walikelas,
        ];

        $lock_until = (int) $this->session->userdata('reset_verify_lock_until');
        if ($lock_until > time()) {
            $sisa_menit = max(1, (int) ceil(($lock_until - time()) / 60));
            $this->session->set_flashdata('reset_old', $old_data);
            $this->session->set_flashdata('error', 'Terlalu banyak percobaan verifikasi yang salah. Silakan coba lagi dalam ' . $sisa_menit . ' menit.');
            redirect('auth/forgot_password');
            return;
        }

        // Validasi input dasar
        if ($username === '') {
            $this->session->set_flashdata('reset_old', $old_data);
            $this->session->set_flashdata('error', 'Username / NIS harus diisi!');
            redirect('auth/forgot_password');
            return;
        }

        // Cek apakah user ada
        $user = $this->User_model->get_user($username);
        if (!$user) {
            $this->session->set_flashdata('reset_old', $old_data);
            $this->session->set_flashdata('error', 'Username / NIS tidak ditemukan!');
            redirect('auth/forgot_password');
            return;
        }

        // Cek data siswa + kelas + wali kelas untuk verifikasi keamanan akun siswa
        $siswa = $this->db->select('s.nim, s.nama, s.rombel_id, r.rombel_nama, g.guru_namalengkap as walikelas_nama')
            ->from('tbl_siswa s')
            ->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left')
            ->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left')
            ->where('s.nim', $username)
            ->order_by('s.status', 'DESC')
            ->limit(1)
            ->get()->row();

        $is_siswa = (strtolower((string) ($user->level ?? '')) === 'siswa') || !empty($siswa);
        if ($is_siswa) {
            if (!$siswa) {
                $this->session->set_flashdata('reset_old', $old_data);
                $this->session->set_flashdata('error', 'Data biodata siswa belum lengkap di sistem. Hubungi Wali Kelas atau Tata Usaha untuk reset manual.');
                redirect('auth/forgot_password');
                return;
            }

            if ($kelas === '' || $walikelas === '') {
                $this->session->set_flashdata('reset_old', $old_data);
                $this->session->set_flashdata('error', 'Untuk akun siswa, wajib mengisi pertanyaan keamanan (Kelas dan Nama Wali Kelas).');
                redirect('auth/forgot_password');
                return;
            }

            $failed_reasons = [];

            // 1. Verifikasi Kelas (kelas saat ini atau riwayat kelas asal)
            $norm_kelas = function ($str) {
                return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim((string) $str)));
            };
            $valid_kelas = [];
            if (!empty($siswa->rombel_nama)) {
                $valid_kelas[] = $norm_kelas($siswa->rombel_nama);
            }
            if ($this->db->table_exists('tbl_riwayat_kelas')) {
                $hist_rows = $this->db->select('rom.rombel_nama')
                    ->from('tbl_riwayat_kelas rk')
                    ->join('tbl_rombel rom', 'rk.rombel_id = rom.rombel_id', 'inner')
                    ->where('rk.nim', $username)
                    ->get()->result();
                foreach ($hist_rows as $hr) {
                    if (!empty($hr->rombel_nama)) {
                        $valid_kelas[] = $norm_kelas($hr->rombel_nama);
                    }
                }
            }
            $valid_kelas = array_values(array_unique(array_filter($valid_kelas)));
            $in_kelas_norm = $norm_kelas($kelas);
            if (!empty($valid_kelas) && ($in_kelas_norm === '' || !in_array($in_kelas_norm, $valid_kelas, true))) {
                $failed_reasons[] = 'Kelas';
            }

            // 2. Verifikasi Nama Wali Kelas
            $clean_teacher = function ($str) {
                $s = strtolower(trim((string) $str));
                $s = preg_replace('/\b(bapak|bpk|ibu|bu|pak|dr|drs|dra|hj|h|prof|ir|s\.?\s*pd\.?\s*i?|m\.?\s*pd|s\.?\s*kom|s\.?\s*t|m\.?\s*t|s\.?\s*si|s\.?\s*sos|s\.?\s*ag|m\.?\s*ag|s\.?\s*e|m\.?\s*m|s\.?\s*h|s\.?\s*pd|st)\b\.?/i', ' ', $s);
                $s = preg_replace('/[^a-z\s]/', ' ', $s);
                return trim(preg_replace('/\s+/', ' ', $s));
            };
            $db_wali_clean = $clean_teacher($siswa->walikelas_nama ?? '');
            if ($db_wali_clean !== '') {
                $in_wali_clean = $clean_teacher($walikelas);
                $tokens = array_values(array_filter(explode(' ', $in_wali_clean), function ($w) {
                    return strlen($w) >= 2;
                }));
                $has_long_token = false;
                $all_match = !empty($tokens) && strlen($in_wali_clean) >= 3;
                foreach ($tokens as $tk) {
                    if (strlen($tk) >= 3) $has_long_token = true;
                    if (strpos($db_wali_clean, $tk) === false) {
                        $all_match = false;
                        break;
                    }
                }
                if (!$all_match || !$has_long_token) {
                    $failed_reasons[] = 'Nama Wali Kelas';
                }
            }

            if (!empty($failed_reasons)) {
                $fails = (int) $this->session->userdata('reset_verify_fails') + 1;
                if ($fails >= 5) {
                    $this->session->set_userdata('reset_verify_lock_until', time() + 300);
                    $this->session->set_userdata('reset_verify_fails', 0);
                } else {
                    $this->session->set_userdata('reset_verify_fails', $fails);
                }
                $this->session->set_flashdata('reset_old', $old_data);
                $this->session->set_flashdata('error', 'Jawaban pertanyaan keamanan belum sesuai (' . implode(', ', $failed_reasons) . '). Pastikan data Kelas dan Nama Wali Kelas benar.');
                redirect('auth/forgot_password');
                return;
            }

            $this->session->unset_userdata(['reset_verify_fails', 'reset_verify_lock_until']);

            if (strlen($new_password) < 6) {
                $this->session->set_flashdata('reset_old', $old_data);
                $this->session->set_flashdata('error', 'Password baru minimal 6 karakter.');
                redirect('auth/forgot_password');
                return;
            }
            if ($new_password !== $confirm_password) {
                $this->session->set_flashdata('reset_old', $old_data);
                $this->session->set_flashdata('error', 'Konfirmasi password baru tidak cocok.');
                redirect('auth/forgot_password');
                return;
            }

            $updated = $this->User_model->update_user($username, [
                'password' => password_hash($new_password, PASSWORD_DEFAULT)
            ]);
            if (!$updated) {
                $this->session->set_flashdata('reset_old', $old_data);
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat menyimpan password baru. Silakan coba lagi.');
                redirect('auth/forgot_password');
                return;
            }

            // Tutup pengajuan pending lama (jika sebelumnya pernah mengajukan) agar tidak menumpuk di dashboard admin/walikelas
            if ($this->db->table_exists('tbl_reset_password')) {
                $this->db->where('username', $username)
                    ->where('status', 'pending')
                    ->update('tbl_reset_password', ['status' => 'approved']);
            }
            if (function_exists('log_activity')) {
                log_activity('RESET_PASSWORD_MANDIRI', 'Siswa memperbarui password mandiri via pertanyaan keamanan.', $username, $user->level ?? 'siswa');
            }

            $this->session->set_flashdata('success', 'Password berhasil diganti! Silakan login menggunakan password baru Anda.');
            redirect('auth');
            return;
        }

        // Untuk akun Guru / Staf tetap melalui persetujuan Admin
        $pending = $this->db->get_where('tbl_reset_password', ['username' => $username, 'status' => 'pending'])->row();
        if ($pending) {
            $this->session->set_flashdata('error', 'Anda sudah mengajukan reset password dan sedang menunggu persetujuan Admin.');
            redirect('auth');
            return;
        }

        $this->db->insert('tbl_reset_password', [
            'username' => $username,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->session->set_flashdata('success', 'Pengajuan reset password Guru/Staf berhasil dikirim. Silakan tunggu persetujuan Admin.');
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
