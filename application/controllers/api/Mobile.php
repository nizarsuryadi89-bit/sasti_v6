<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mobile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('User_model');
        $this->load->model('Siswa_model');
        $this->load->model('Guru_model');
        $this->load->helper('wa');

        // Cek origin untuk CORS jika diperlukan
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
    }

    private function _response($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
    public function change_password()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $username = $payload->username;
        $id = $payload->id;

        $input = json_decode(file_get_contents('php://input'), true);
        $old_password = isset($input['old_password']) ? $input['old_password'] : '';
        $new_password = isset($input['new_password']) ? $input['new_password'] : '';

        if (empty($old_password) || empty($new_password)) {
            $this->_response(['success' => false, 'message' => 'Password lama dan baru harus diisi'], 400);
        }

        $user = $this->User_model->get_user_by_id($id);
        if (!$user) {
            $this->_response(['success' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        if (!password_verify($old_password, $user->password)) {
            $this->_response(['success' => false, 'message' => 'Password lama salah!']);
        }

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $this->User_model->update_user($id, ['password' => $hashed_password], true);

        $this->_response(['success' => true, 'message' => 'Password berhasil diubah']);
    }
    public function upload_photo()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        if (empty($_FILES['foto']['name'])) {
            $this->_response(['success' => false, 'message' => 'Tidak ada foto yang diunggah'], 400);
        }

        $isGuru = in_array($level, ['guru', 'kepsek', 'admin', 'administrator']);
        $upload_path = $isGuru ? './assets/foto_guru/' : './assets/foto_siswa/';

        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size'] = 2048; // 2MB
        $config['file_name'] = $username . '_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('foto')) {
            $this->_response(['success' => false, 'message' => $this->upload->display_errors('', '')], 400);
        } else {
            $upload_data = $this->upload->data();
            $file_name = $upload_data['file_name'];

            // Update database
            if ($isGuru) {
                $this->db->where('guru_nip', $username);
                $this->db->update('tbl_guru', ['foto' => $file_name]);
                $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row_array();
                $nama = $guru ? $guru['guru_namalengkap'] : $username;
            } else {
                $this->db->where('nim', $username);
                $this->db->update('tbl_siswa', ['foto' => $file_name]);
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $username])->row_array();
                $nama = $siswa ? $siswa['nama'] : $username;
            }

            $token = base64_encode(json_encode([
                'id' => $payload->id,
                'username' => $username,
                'level' => $level,
                'time' => time()
            ]));

            $this->_response([
                'success' => true,
                'message' => 'Foto profil berhasil diperbarui',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'id' => $payload->id,
                        'username' => $username,
                        'level' => $level,
                        'nama' => $nama,
                        'foto' => $file_name
                    ]
                ]
            ]);
        }
    }

    public function login()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        // Tangkap input body berformat JSON dari aplikasi Flutter
        $input = json_decode(file_get_contents('php://input'), true);
        $username = isset($input['username']) ? $input['username'] : '';
        $password = isset($input['password']) ? $input['password'] : '';

        if (empty($username) || empty($password)) {
            $this->_response([
                'success' => false,
                'message' => 'Username dan password harus diisi'
            ], 400);
        }

        $user = $this->User_model->get_user($username);

        if ($user && password_verify($password, $user->password)) {
            // Pastikan level pengguna sesuai yang diminta: Kepala Sekolah, Guru, Siswa
            $allowed_levels = ['kepsek', 'guru', 'siswa', 'admin', 'administrator'];
            if (!in_array($user->level, $allowed_levels)) {
                $this->_response([
                    'success' => false,
                    'message' => 'Akses ditolak. Aplikasi mobile hanya untuk Kepala Sekolah, Guru, dan Siswa.'
                ], 403);
            }

            $nama = $user->username;

            // Ambil data spesifik sesuai level
            $foto = null;
            if ($user->level == 'siswa') {
                $siswa = $this->Siswa_model->get_siswa_by_nim($user->username);
                if ($siswa) {
                    $nama = $siswa['nama'];
                    $foto = $siswa['foto'] ?? null;
                    $rombel_nama = $siswa['rombel_nama'] ?? null;
                    $nim = $siswa['nim'] ?? $user->username;
                }
            } elseif ($user->level == 'guru' || $user->level == 'kepsek' || $user->level == 'admin' || $user->level == 'administrator') {
                $guru = $this->Guru_model->get_guru_by_nip($user->username);
                if ($guru) {
                    $nama = $guru['guru_namalengkap'];
                    $foto = $guru['foto'] ?? null;
                }
            }

            // Resolve roles user
            $roles = $this->_resolve_user_roles($user);
            $current_role = $roles[0] ?? $user->level;

            // Generate token sederhana with roles & current_role
            $token = base64_encode(json_encode([
                'id' => $user->id,
                'username' => $user->username,
                'level' => $user->level,
                'current_role' => $current_role,
                'roles' => $roles,
                'time' => time()
            ]));

            // Update info login
            $this->User_model->update_user($user->id, ['last_login' => date('Y-m-d H:i:s')], true);
            $this->User_model->increment_login_count($user->id);

            // Log activity
            $this->load->helper('activity');
            log_activity('LOGIN', 'Berhasil login melalui Mobile App.', $user->username, $user->level, $nama, $user->id);

            $this->_response([
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'id' => $user->id,
                        'username' => $user->username,
                        'level' => $user->level,
                        'current_role' => $current_role,
                        'roles' => $roles,
                        'nama' => $nama,
                        'foto' => $foto,
                        'rombel_nama' => $rombel_nama ?? null,
                        'nim' => $nim ?? $user->username,
                    ]
                ]
            ]);
        } else {
            $this->_response([
                'success' => false,
                'message' => 'Username atau password salah!'
            ], 401);
        }
    }

    private function _resolve_user_roles($user)
    {
        $this->load->model('User_model');
        $this->load->model('Guru_model');

        $roles = $this->User_model->get_user_roles($user->username);
        if (empty($roles)) {
            $roles = [$user->level == 'guru' ? 'guru_umum' : $user->level];
        }

        if ($user->level != 'siswa') {
            $guru = $this->Guru_model->get_guru_by_nip($user->username);
            if ($guru) {
                // Walikelas check
                $is_walikelas = $this->db->get_where('tbl_rombel', ['walikelas_id' => $guru['guru_id']])->num_rows() > 0;
                if ($is_walikelas && !in_array('walikelas', $roles)) {
                    $roles[] = 'walikelas';
                }

                // BK check
                $is_bk_assigned = $this->db->get_where('tbl_siswa', ['gurubp_id' => $guru['guru_id'], 'status' => '1'])->num_rows() > 0;
                $mapel = strtolower($guru['guru_mapel'] ?? '');
                $is_bk_mapel = (strpos($mapel, 'bk') !== false || strpos($mapel, 'konseling') !== false || strpos($mapel, 'bimbingan') !== false);
                if (($is_bk_assigned || $is_bk_mapel) && !in_array('bk', $roles)) {
                    $roles[] = 'bk';
                }

                // Administrator check
                if (in_array($user->level, ['admin', 'administrator', 'superadmin']) && !in_array('administrator', $roles)) {
                    $roles[] = 'administrator';
                }

                // Guru umum check (prioritaskan guru_umum di posisi paling pertama untuk akun guru)
                if (!in_array('guru_umum', $roles)) {
                    $roles[] = 'guru_umum';
                }
                $roles = array_diff($roles, ['guru_umum', 'guru']);
                array_unshift($roles, 'guru_umum');
            } else {
                if (in_array($user->level, ['admin', 'administrator', 'superadmin']) && !in_array('administrator', $roles)) {
                    $roles[] = 'administrator';
                }
            }
        }

        return array_values(array_unique($roles));
    }

    public function switch_role()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true);
        $target_role = $input['role'] ?? null;

        if (empty($target_role)) {
            $this->_response(['success' => false, 'message' => 'Role tujuan harus ditentukan'], 400);
            return;
        }

        $user = $this->User_model->get_user($payload->username);
        if (!$user) {
            $this->_response(['success' => false, 'message' => 'User tidak ditemukan'], 404);
            return;
        }

        $roles = $this->_resolve_user_roles($user);

        if (!in_array($target_role, $roles)) {
            $this->_response([
                'success' => false, 
                'message' => 'Anda tidak memiliki hak akses sebagai ' . strtoupper(str_replace('_', ' ', $target_role))
            ], 403);
            return;
        }

        // Generate token baru dengan current_role terupdate
        $new_token = base64_encode(json_encode([
            'id' => $user->id,
            'username' => $user->username,
            'level' => $user->level,
            'current_role' => $target_role,
            'roles' => $roles,
            'time' => time()
        ]));

        $this->load->helper('activity');
        log_activity('SWITCH_ROLE', 'Beralih hak akses mobile ke: ' . strtoupper(str_replace('_', ' ', $target_role)), $user->username, $target_role);

        $this->_response([
            'success' => true,
            'message' => 'Berhasil beralih hak akses ke ' . strtoupper(str_replace('_', ' ', $target_role)),
            'data' => [
                'token' => $new_token,
                'current_role' => $target_role,
                'roles' => $roles,
            ]
        ]);
    }

    public function get_user_roles()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $user = $this->User_model->get_user($payload->username);
        if (!$user) {
            $this->_response(['success' => false, 'message' => 'User tidak ditemukan'], 404);
            return;
        }

        $roles = $this->_resolve_user_roles($user);
        $current_role = (isset($payload->current_role) && in_array($payload->current_role, $roles)) ? $payload->current_role : ($roles[0] ?? $user->level);

        $this->_response([
            'success' => true,
            'data' => [
                'current_role' => $current_role,
                'roles' => $roles,
            ]
        ]);
    }

    private function _check_token()
    {
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');

        if (empty($auth_header)) {
            $this->_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        $parts = explode(' ', $auth_header);
        if (count($parts) != 2 || strtolower($parts[0]) !== 'bearer') {
            $this->_response(['success' => false, 'message' => 'Format token tidak valid'], 401);
        }

        $token = $parts[1];
        $payload = json_decode(base64_decode($token));

        if (!$payload || !isset($payload->id)) {
            $this->_response(['success' => false, 'message' => 'Token tidak valid'], 401);
        }

        return $payload;
    }

    private function _is_guru_or_admin($payload)
    {
        if (!$payload) return false;
        $allowed = ['guru', 'administrator', 'admin', 'superadmin'];
        if (isset($payload->level) && in_array(strtolower($payload->level), $allowed)) {
            return true;
        }
        if (isset($payload->current_role) && in_array(strtolower($payload->current_role), ['guru', 'guru_umum', 'walikelas', 'bk', 'administrator', 'admin', 'superadmin', 'piket', 'kurikulum', 'sarpras', 'pembina'])) {
            return true;
        }
        if (!empty($payload->roles) && is_array($payload->roles)) {
            $roles_lower = array_map('strtolower', $payload->roles);
            if (array_intersect($roles_lower, ['guru', 'guru_umum', 'walikelas', 'bk', 'administrator', 'admin', 'superadmin', 'piket', 'kurikulum', 'sarpras', 'pembina'])) {
                return true;
            }
        }
        if (!empty($payload->username)) {
            $is_guru = $this->db->get_where('tbl_guru', ['guru_nip' => $payload->username])->num_rows() > 0;
            if ($is_guru) return true;
        }
        return false;
    }

    private function _is_siswa($payload)
    {
        if (!$payload) return false;
        if (isset($payload->level) && strtolower($payload->level) === 'siswa') return true;
        if (isset($payload->current_role) && strtolower($payload->current_role) === 'siswa') return true;
        if (!empty($payload->username)) {
            return $this->db->get_where('tbl_siswa', ['nim' => $payload->username])->num_rows() > 0;
        }
        return false;
    }

    public function dashboard()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $user_id = $payload->id;
        $username = $payload->username;
        $level = $payload->level;

        $user = $this->User_model->get_user($username);
        if (!$user) {
            $this->_response(['success' => false, 'message' => 'Pengguna tidak ditemukan'], 404);
        }

        $roles = $this->_resolve_user_roles($user);
        $current_role = (isset($payload->current_role) && in_array($payload->current_role, $roles)) ? $payload->current_role : ($roles[0] ?? $level);

        $summary = [];

        // Ambil tahun ajaran aktif
        $tahun_aktif = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : null;

        if ($level == 'guru' || $level == 'kepsek' || $level == 'admin' || $level == 'administrator') {
            $guru = $this->Guru_model->get_guru_by_nip($username);

            // Logic PPP (Persentase Kedisiplinan)
            $ppp_score = 0;
            $ppp_actual = 0;
            $ppp_target = 0;
            $ppp_label = 'BELUM ADA DATA';

            $has_ppp_today = false;
            $has_piket_today = false;

            $days_map = [
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            ];
            $today_indo = $days_map[date('l')];

            if ($guru && $tahun_id) {
                // Cek jadwal piket hari ini
                $this->load->model('Piket_model');
                $has_piket_today = $this->Piket_model->is_piket_hari_ini($guru['guru_id'], $today_indo);

                $current_month = date('m');
                $current_year = date('Y');

                // Cari mapel PPP
                $this->db->select('id');
                $this->db->group_start();
                $this->db->like('nama_mapel', 'PPP');
                $this->db->or_like('nama_mapel', 'Pembiasaan');
                $this->db->group_end();
                $ppp_mapels = $this->db->get('tbl_mapel')->result_array();

                if (!empty($ppp_mapels)) {
                    $ppp_mapel_ids = array_column($ppp_mapels, 'id');

                    // Jadwal PPP untuk guru ini
                    $this->db->select('tbl_jadwal.id, tbl_jadwal.hari');
                    $this->db->where('guru_id', $guru['guru_id']);
                    $this->db->where_in('mapel_id', $ppp_mapel_ids);
                    $this->db->where('tahun_id', $tahun_id);
                    $this->db->join('tbl_rombel', 'tbl_jadwal.rombel_id = tbl_rombel.rombel_id');
                    $ppp_jadwals = $this->db->get('tbl_jadwal')->result_array();

                    if (!empty($ppp_jadwals)) {
                        // Cek apakah ada jadwal ppp hari ini
                        foreach ($ppp_jadwals as $pj) {
                            if (!empty($pj['hari']) && strtolower(trim($pj['hari'])) === strtolower($today_indo)) {
                                $has_ppp_today = true;
                                break;
                            }
                            if (!empty($pj['hari_2']) && strtolower(trim($pj['hari_2'])) === strtolower($today_indo)) {
                                $has_ppp_today = true;
                                break;
                            }
                        }

                        $jadwal_ids = array_column($ppp_jadwals, 'id');

                        $ppp_target = 0;
                        $today = (int) date('j');
                        $day_map = [
                            'senin' => 1,
                            'selasa' => 2,
                            'rabu' => 3,
                            'kamis' => 4,
                            'jumat' => 5,
                            'sabtu' => 6,
                            'minggu' => 7
                        ];

                        foreach ($ppp_jadwals as $pj) {
                            $haris = [];
                            if (!empty($pj['hari'])) $haris[] = strtolower(trim($pj['hari']));
                            if (!empty($pj['hari_2'])) $haris[] = strtolower(trim($pj['hari_2']));
                            
                            foreach ($haris as $hari) {
                                $target_day = isset($day_map[$hari]) ? $day_map[$hari] : 0;

                                if ($target_day > 0) {
                                    for ($i = 1; $i <= $today; $i++) {
                                        $d = date('N', strtotime($current_year . '-' . $current_month . '-' . str_pad($i, 2, '0', STR_PAD_LEFT)));
                                        if ($d == $target_day) {
                                            $ppp_target++;
                                        }
                                    }
                                } else {
                                    // Fallback jika hari kosong atau salah format
                                    $workdays = 0;
                                    for ($i = 1; $i <= $today; $i++) {
                                        $d = date('N', strtotime($current_year . '-' . $current_month . '-' . str_pad($i, 2, '0', STR_PAD_LEFT)));
                                        if ($d <= 5)
                                            $workdays++;
                                    }
                                    $ppp_target += $workdays;
                                }
                            }
                        }

                        $this->db->select('COUNT(DISTINCT CONCAT(jadwal_id, "-", tanggal)) as filled');
                        $this->db->where_in('jadwal_id', $jadwal_ids);
                        $this->db->where('MONTH(tanggal)', $current_month);
                        $this->db->where('YEAR(tanggal)', $current_year);
                        $actual_row = $this->db->get('tbl_absensi_ppp')->row();
                        $ppp_actual = $actual_row ? $actual_row->filled : 0;

                        $ppp_score = $ppp_target > 0 ? min(100, round(($ppp_actual / $ppp_target) * 100)) : 100;

                        if ($ppp_score >= 90)
                            $ppp_label = 'SANGAT DISIPLIN';
                        elseif ($ppp_score >= 70)
                            $ppp_label = 'DISIPLIN';
                        elseif ($ppp_score >= 50)
                            $ppp_label = 'KURANG DISIPLIN';
                        else
                            $ppp_label = 'PERLU PERBAIKAN';
                    }
                }
            }

            // Jabatan Guru (contoh: Guru Informatika)
            $jabatan = '';
            if ($guru) {
                // Mencari mapel yang diajarkan dari jadwal
                $this->db->select('m.nama_mapel');
                $this->db->from('tbl_jadwal j');
                $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
                $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
                $this->db->where('j.guru_id', $guru['guru_id']);
                if ($tahun_id)
                    $this->db->where('r.tahun_id', $tahun_id);
                $this->db->group_by('m.nama_mapel');
                $mapels = $this->db->get()->result_array();

                $mapel_names = array_column($mapels, 'nama_mapel');
                if (!empty($mapel_names)) {
                    $jabatan = 'Guru ' . implode(', ', $mapel_names);
                } else {
                    $jabatan = 'Guru';
                }
            }

            // Informasi Guru (Subtitle lengkap seperti web)
            $informasi_guru = $jabatan;
            if ($guru) {
                $mapel_tambahan = [];
                if (!empty($ppp_jadwals)) {
                    $mapel_tambahan[] = 'Pembiasaan Positif Pagi (PPP)';
                }
                if (!empty($mapel_tambahan)) {
                    $informasi_guru = $jabatan . ' & ' . implode(', ', $mapel_tambahan);
                }
            }

            // Cek status Wali Kelas
            $is_walikelas = false;
            $walikelas_rombel = '';
            $my_class_nims = [];
            if ($guru) {
                $this->db->select('tbl_rombel.rombel_id, tbl_rombel.rombel_nama');
                $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
                $this->db->where('tbl_rombel.walikelas_id', $guru['guru_id']);
                $this->db->where('LOWER(TRIM(tbl_tahunajaran.status))', 'aktif');
                $wk_rombel = $this->db->get('tbl_rombel')->row();
                if ($wk_rombel) {
                    $is_walikelas = true;
                    $walikelas_rombel = $wk_rombel->rombel_nama;
                    $my_students = $this->db->select('nim')->where('rombel_id', $wk_rombel->rombel_id)->get('tbl_siswa')->result_array();
                    $my_class_nims = array_column($my_students, 'nim');
                }
            }

            // Jadwal Guru & Total Jadwal
            $total_jadwal = 0;
            $jadwal_guru_list = [];
            if ($guru && $tahun_id) {
                $this->db->select('j.*, r.rombel_nama, m.nama_mapel');
                $this->db->from('tbl_jadwal j');
                $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
                $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
                $this->db->where('j.guru_id', $guru['guru_id']);
                $this->db->where('r.tahun_id', $tahun_id);
                $jadwal_guru_list = $this->db->get()->result_array();
                $total_jadwal = count($jadwal_guru_list);
            }

            // Ulang Tahun Guru & Siswa Hari Ini
            $hari_ini_md = date('md');
            $guru_ultah = [];
            $semua_guru = $this->db->get_where('tbl_guru', ['status' => 1])->result();
            foreach ($semua_guru as $g) {
                $is_u = false;
                if (isset($g->guru_tgl_lahir) && !empty($g->guru_tgl_lahir) && $g->guru_tgl_lahir != '0000-00-00') {
                    if (date('md', strtotime($g->guru_tgl_lahir)) == $hari_ini_md) $is_u = true;
                } else {
                    $nip = preg_replace('/[^0-9]/', '', (string)$g->guru_nip);
                    if (strlen($nip) >= 18 && substr($nip, 4, 4) == $hari_ini_md) $is_u = true;
                }
                if ($is_u) {
                    $guru_ultah[] = [
                        'nama' => $g->guru_namalengkap,
                        'tipe' => 'guru',
                        'role' => 'Guru'
                    ];
                }
            }

            // Siswa Ulang Tahun Hari Ini
            $this->db->select('tbl_siswa.nim, tbl_siswa.nama, tbl_rombel.rombel_nama');
            $this->db->from('tbl_siswa');
            $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
            $this->db->where('tbl_siswa.status', '1');
            $this->db->where('MONTH(tbl_siswa.tgl_lahir) =', (int)date('m'));
            $this->db->where('DAY(tbl_siswa.tgl_lahir) =', (int)date('d'));
            if ($tahun_id) {
                $this->db->where('tbl_rombel.tahun_id', $tahun_id);
            }
            $this->db->order_by('tbl_rombel.rombel_nama', 'ASC');
            $siswa_ultah_raw = $this->db->get()->result_array();
            $siswa_ultah = [];
            foreach ($siswa_ultah_raw as $su) {
                $is_my = in_array($su['nim'], $my_class_nims);
                $siswa_ultah[] = [
                    'nim' => $su['nim'],
                    'nama' => $su['nama'],
                    'rombel_nama' => $su['rombel_nama'],
                    'is_my_class' => $is_my,
                    'tipe' => 'siswa'
                ];
            }

            // Kehadiran Hari Ini (per rombel yang diajar)
            $kehadiran_hari_ini = [];
            $tanggal_hari_ini = date('Y-m-d');
            $rombel_ids_hari_ini = [];
            if (!empty($jadwal_guru_list)) {
                foreach ($jadwal_guru_list as $jg) {
                    if (!empty($jg['hari']) && strtolower(trim($jg['hari'])) == strtolower($today_indo)) {
                        if (!in_array($jg['rombel_id'], $rombel_ids_hari_ini)) {
                            $rombel_ids_hari_ini[] = $jg['rombel_id'];
                        }
                    }
                }
                $all_rombel_ids = array_values(array_unique(array_filter(array_column($jadwal_guru_list, 'rombel_id'))));
                if (!empty($all_rombel_ids)) {
                    $this->db->where_in('rombel_id', $all_rombel_ids);
                    $rombels = $this->db->get('tbl_rombel')->result_array();
                    $rombel_map = [];
                    foreach ($rombels as $r) {
                        $rombel_map[$r['rombel_id']] = $r['rombel_nama'];
                    }

                    $this->db->select('rombel_id, COUNT(nim) as total');
                    $this->db->where_in('rombel_id', $all_rombel_ids);
                    $this->db->where('status', '1');
                    $this->db->group_by('rombel_id');
                    $counts = $this->db->get('tbl_siswa')->result_array();
                    $siswa_counts = [];
                    foreach ($counts as $c) {
                        $siswa_counts[$c['rombel_id']] = (int)$c['total'];
                    }

                    $this->db->select('tbl_siswa.rombel_id, tbl_absensi.kehadiran, COUNT(tbl_absensi.id) as jumlah');
                    $this->db->from('tbl_absensi');
                    $this->db->join('tbl_siswa', 'tbl_absensi.siswa_id = tbl_siswa.id');
                    $this->db->where_in('tbl_siswa.rombel_id', $all_rombel_ids);
                    $this->db->where('DATE(tbl_absensi.waktu)', $tanggal_hari_ini);
                    $this->db->where_in('tbl_absensi.kehadiran', ['S', 'I', 'A']);
                    $this->db->group_by('tbl_siswa.rombel_id, tbl_absensi.kehadiran');
                    $absensi_rows = $this->db->get()->result_array();

                    $abs_map = [];
                    foreach ($absensi_rows as $ab) {
                        $rid = $ab['rombel_id'];
                        $st = strtoupper($ab['kehadiran']);
                        if (!isset($abs_map[$rid])) $abs_map[$rid] = ['S' => 0, 'I' => 0, 'A' => 0];
                        $abs_map[$rid][$st] = (int)$ab['jumlah'];
                    }

                    foreach ($all_rombel_ids as $rid) {
                        $tot = $siswa_counts[$rid] ?? 0;
                        $s = $abs_map[$rid]['S'] ?? 0;
                        $i = $abs_map[$rid]['I'] ?? 0;
                        $a = $abs_map[$rid]['A'] ?? 0;
                        $h = max(0, $tot - $s - $i - $a);
                        $pct = $tot > 0 ? round(($h / $tot) * 100) : 0;
                        $kehadiran_hari_ini[] = [
                            'rombel_id' => $rid,
                            'rombel_nama' => $rombel_map[$rid] ?? 'Kelas ' . $rid,
                            'total' => $tot,
                            'hadir' => $h,
                            'sakit' => $s,
                            'izin' => $i,
                            'alpa' => $a,
                            'percentage' => $pct,
                            'hari_ini' => in_array($rid, $rombel_ids_hari_ini)
                        ];
                    }
                }
            }

            // Demografi Siswa
            $this->db->select('r.rombel_nama, s.jenis_kelamin, COUNT(s.nim) as jumlah');
            $this->db->from('tbl_siswa s');
            $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
            $this->db->where('s.status', '1');
            if ($tahun_id)
                $this->db->where('r.tahun_id', $tahun_id);
            $this->db->group_by('r.rombel_nama, s.jenis_kelamin');
            $this->db->order_by('r.rombel_nama', 'ASC');
            $demografi_raw = $this->db->get()->result_array();

            $demografi = [];
            foreach ($demografi_raw as $row) {
                $kelas = $row['rombel_nama'];
                if (!isset($demografi[$kelas])) {
                    $demografi[$kelas] = ['kelas' => $kelas, 'L' => 0, 'P' => 0, 'total' => 0];
                }
                $jk = strtoupper($row['jenis_kelamin']);
                if ($jk == 'L' || $jk == 'LAKI-LAKI' || $jk == 'PRIA') {
                    $demografi[$kelas]['L'] += (int) $row['jumlah'];
                } else {
                    $demografi[$kelas]['P'] += (int) $row['jumlah'];
                }
                $demografi[$kelas]['total'] += (int) $row['jumlah'];
            }
            $demografi_list = array_values($demografi);

            $summary = [
                'current_role' => $current_role,
                'roles' => $roles,
                'ppp_score' => $ppp_score,
                'ppp_actual' => $ppp_actual,
                'ppp_target' => $ppp_target,
                'ppp_label' => $ppp_label,
                'jabatan' => $jabatan,
                'informasi_guru' => $informasi_guru,
                'is_walikelas' => $is_walikelas,
                'walikelas_rombel' => $walikelas_rombel,
                'total_jadwal' => $total_jadwal,
                'has_ppp_today' => $has_ppp_today,
                'has_piket_today' => $has_piket_today,
                'demografi' => $demografi_list,
                'guru_ultah' => $guru_ultah,
                'siswa_ultah' => $siswa_ultah,
                'kehadiran_hari_ini' => $kehadiran_hari_ini
            ];
        } else {
            // Data dummy Siswa untuk sementara jika level == 'siswa'
            $siswa = $this->db->get_where('tbl_siswa', ['nim' => $username])->row_array();

            $mapel_list = [];
            if ($siswa && !empty($siswa['rombel_id'])) {
                $this->db->select('m.id, m.nama_mapel, GROUP_CONCAT(j.id) as jadwal_ids');
                $this->db->from('tbl_jadwal j');
                $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
                $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
                $this->db->where('j.rombel_id', $siswa['rombel_id']);
                if ($tahun_id) {
                    $this->db->where('r.tahun_id', $tahun_id);
                }
                $this->db->group_by('m.id, m.nama_mapel');
                $mapel_result = $this->db->get()->result_array();

                foreach ($mapel_result as &$mapel) {
                    $jadwal_ids = explode(',', $mapel['jadwal_ids']);

                    // Unread materi count
                    $this->db->select('COUNT(id) as total');
                    $this->db->where_in('jadwal_id', $jadwal_ids);
                    $this->db->where("id NOT IN (SELECT materi_id FROM tbl_materi_selesai WHERE siswa_nim = '{$username}')", NULL, FALSE);
                    $materi_row = $this->db->get('tbl_materi')->row();
                    $mapel['unread_materi'] = $materi_row ? $materi_row->total : 0;

                    // Unread kuis count
                    $this->db->select('COUNT(id) as total');
                    $this->db->where_in('jadwal_id', $jadwal_ids);
                    $this->db->where("id NOT IN (SELECT kuis_id FROM tbl_kuis_hasil WHERE siswa_nim = '{$username}' AND status = 'selesai')", NULL, FALSE);
                    $kuis_row = $this->db->get('tbl_kuis')->row();
                    $mapel['unread_kuis'] = $kuis_row ? $kuis_row->total : 0;
                }
                $mapel_list = $mapel_result;
            }

            $summary = [
                'total_absensi' => 0,
                'total_reward_point' => 0,
                'total_pelanggaran_point' => 0,
                'unread_count' => 0,
                'recent_absensi' => [],
                'mapel_list' => $mapel_list
            ];
        }

        $this->_response([
            'success' => true,
            'message' => 'Berhasil memuat dashboard',
            'data' => [
                'summary' => $summary
            ]
        ]);
    }

    public function materi_siswa()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        if ($level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Hanya siswa yang dapat mengakses materi ini'], 403);
        }

        $mapel_id = $this->input->get('mapel_id');
        if (!$mapel_id) {
            $this->_response(['success' => false, 'message' => 'Parameter mapel_id dibutuhkan'], 400);
        }

        $siswa = $this->db->get_where('tbl_siswa', ['nim' => $username])->row_array();
        if (!$siswa || empty($siswa['rombel_id'])) {
            $this->_response(['success' => false, 'message' => 'Data rombel siswa tidak ditemukan'], 404);
        }

        // Get jadwal_ids for this mapel and rombel
        $this->db->select('id');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $siswa['rombel_id']);
        $jadwals = $this->db->get('tbl_jadwal')->result_array();

        if (empty($jadwals)) {
            $this->_response(['success' => true, 'data' => ['materi' => [], 'summary' => ['total' => 0, 'selesai' => 0, 'belum' => 0]]]);
            return;
        }

        $jadwal_ids = array_column($jadwals, 'id');

        // Fetch materi for these jadwal_ids
        $this->db->where_in('jadwal_id', $jadwal_ids);
        $this->db->order_by('created_at', 'DESC');
        $materi_list = $this->db->get('tbl_materi')->result_array();

        $total = count($materi_list);
        $selesai = 0;

        foreach ($materi_list as &$m) {
            $this->db->where('materi_id', $m['id']);
            $this->db->where('siswa_nim', $username);
            $cek = $this->db->get('tbl_materi_selesai')->row();

            if ($cek) {
                $m['is_completed'] = true;
                $selesai++;
            } else {
                $m['is_completed'] = false;
            }
        }

        $belum = $total - $selesai;

        $this->_response([
            'success' => true,
            'data' => [
                'materi' => $materi_list,
                'summary' => [
                    'total' => $total,
                    'selesai' => $selesai,
                    'belum' => $belum
                ]
            ]
        ]);
    }

    public function materi_detail()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $username = $payload->username;
        $materi_id = $this->input->get('materi_id');
        if (!$materi_id) {
            $this->_response(['success' => false, 'message' => 'Parameter materi_id dibutuhkan'], 400);
        }

        $materi = $this->db->get_where('tbl_materi', ['id' => $materi_id])->row_array();
        if (!$materi) {
            $this->_response(['success' => false, 'message' => 'Materi tidak ditemukan'], 404);
        }

        // Cek status selesai
        $cek_selesai = $this->db->get_where('tbl_materi_selesai', [
            'materi_id' => $materi_id,
            'siswa_nim' => $username
        ])->row();
        $materi['is_completed'] = $cek_selesai ? true : false;

        // Ambil respon jika ada
        $respon = $this->db->get_where('tbl_materi_respon', [
            'materi_id' => $materi_id,
            'siswa_nim' => $username
        ])->row_array();

        $this->_response([
            'success' => true,
            'data' => [
                'materi' => $materi,
                'respon' => $respon
            ]
        ]);
    }

    public function submit_materi_respon()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $username = $payload->username;

        $materi_id = $this->input->post('materi_id');
        $jawaban = $this->input->post('jawaban');

        if (!$materi_id) {
            $this->_response(['success' => false, 'message' => 'materi_id dibutuhkan'], 400);
        }

        $upload_file = null;
        if (isset($_FILES['file_respon']) && $_FILES['file_respon']['error'] == 0) {
            $config['upload_path'] = './assets/materi_respon/';
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }
            $config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . $_FILES['file_respon']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_respon')) {
                $upload_data = $this->upload->data();
                $upload_file = $upload_data['file_name'];
            } else {
                $this->_response(['success' => false, 'message' => $this->upload->display_errors()], 400);
            }
        }

        $data_respon = [
            'materi_id' => $materi_id,
            'siswa_nim' => $username,
            'jawaban' => $jawaban
        ];
        if ($upload_file) {
            $data_respon['file_respon'] = $upload_file;
        }

        // Cek apakah sudah ada respon
        $existing = $this->db->get_where('tbl_materi_respon', [
            'materi_id' => $materi_id,
            'siswa_nim' => $username
        ])->row();

        if ($existing) {
            $this->db->where('id', $existing->id)->update('tbl_materi_respon', $data_respon);
        } else {
            $this->db->insert('tbl_materi_respon', $data_respon);
        }

        // Tandai selesai
        $cek_selesai = $this->db->get_where('tbl_materi_selesai', [
            'materi_id' => $materi_id,
            'siswa_nim' => $username
        ])->row();

        if (!$cek_selesai) {
            $this->db->insert('tbl_materi_selesai', [
                'materi_id' => $materi_id,
                'siswa_nim' => $username
            ]);
        }

        $this->_response(['success' => true, 'message' => 'Respon berhasil disimpan']);
    }

    public function mapel()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Hanya guru yang dapat mengakses daftar Mapel'], 403);
        }

        $this->load->model('Guru_model');
        $this->load->model('Jadwal_model');

        $guru = $this->Guru_model->get_guru_by_nip($username);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }

        $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
        $all_jadwal = $this->Jadwal_model->get_all_jadwal($guru_id);

        // Filter out PPP if it is not scheduled for today
        $days_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $today_indo = $days_map[date('l')];

        $jadwal = [];
        foreach ($all_jadwal as $j) {
            $is_ppp = (stripos($j->nama_mapel, 'Pembiasaan Positif Pagi') !== false || stripos($j->nama_mapel, 'PPP') !== false);

            // If it's PPP and it has a scheduled day, only show it if the day matches today
            if ($is_ppp) {
                $jadwal_hari = strtolower(trim($j->hari ?? ''));
                $jadwal_hari2 = strtolower(trim($j->hari_2 ?? ''));
                if (!empty($jadwal_hari) || !empty($jadwal_hari2)) {
                    if ($jadwal_hari === strtolower($today_indo) || $jadwal_hari2 === strtolower($today_indo)) {
                        $jadwal[] = $j;
                    }
                } else {
                    $jadwal[] = $j;
                }
            } else {
                // If it's not PPP, show it normally
                $jadwal[] = $j;
            }
        }

        $this->_response([
            'success' => true,
            'message' => 'Berhasil memuat daftar mata pelajaran',
            'data' => [
                'jadwal' => $jadwal
            ]
        ]);
    }

    public function ppp_jadwal()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;
        $current_role = $this->input->get('role') ?: ($payload->current_role ?? $level);

        $this->load->model('Guru_model');
        $this->load->model('Jadwal_model');

        $guru = $this->Guru_model->get_guru_by_nip($username);
        $guru_id = $guru ? (is_array($guru) ? $guru['guru_id'] : $guru->guru_id) : -1;

        $is_admin = in_array($current_role, ['admin', 'superadmin', 'administrator']);

        $this->db->select('j.*, m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru, g.guru_nip');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');

        // Filter mapel PPP
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'PPP');
        $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
        $this->db->group_end();

        if (!$is_admin) {
            if ($current_role == 'walikelas' && $guru_id != -1) {
                // Walikelas: Tampilkan jadwal kelas bimbingannya
                $rombel_binaan = $this->db->get_where('tbl_rombel', ['walikelas_id' => $guru_id])->row();
                if ($rombel_binaan) {
                    $this->db->where('j.rombel_id', $rombel_binaan->rombel_id);
                } else {
                    $this->db->where('j.guru_id', $guru_id);
                }
            } else {
                // Guru Umum: Hanya jadwal yang ditugaskan kepada guru ini
                if ($guru_id != -1) {
                    $this->db->where('j.guru_id', $guru_id);
                }
            }
        }

        $this->db->order_by('j.hari', 'ASC');
        $jadwal_ppp = $this->db->get()->result();

        $this->_response([
            'success' => true,
            'message' => 'Berhasil memuat daftar jadwal PPP',
            'data' => [
                'current_role' => $current_role,
                'is_admin' => $is_admin,
                'jadwal' => $jadwal_ppp
            ]
        ]);
    }
    public function get_absensi_ppp_detail()
    {
        $jadwal_id = $this->input->get('jadwal_id');
        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');

        $this->load->model('Jadwal_model');
        $this->load->model('Ppp_model');

        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);
        if (!$jadwal) {
            $this->_response(['success' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
            return;
        }

        // Get students
        $this->db->select('s.nama, s.nim, s.jenis_kelamin, s.foto, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('s.rombel_id', $jadwal->rombel_id);
        $this->db->where('s.status', '1');
        $this->db->order_by('s.nama', 'ASC');
        $siswa = $this->db->get()->result();

        // Get absensi
        $absensi = $this->Ppp_model->get_absensi($jadwal_id, $tanggal);

        // Get jurnal
        $jurnal = $this->Ppp_model->get_jurnal($jadwal_id, $tanggal);

        // Fetch appearance violations for "Kelengkapan" check
        $this->db->group_start()
            ->like('pelanggaran_nama', 'seragam')
            ->or_like('pelanggaran_nama', 'baju')
            ->or_like('pelanggaran_nama', 'sepatu')
            ->or_like('pelanggaran_nama', 'atribut')
            ->or_like('pelanggaran_nama', 'lengkap')
            ->or_like('pelanggaran_nama', 'dasi')
            ->or_like('pelanggaran_nama', 'topi')
            ->or_like('pelanggaran_nama', 'rambut')
            ->or_like('pelanggaran_nama', 'kalung')
            ->or_like('pelanggaran_nama', 'gelang')
            ->or_like('pelanggaran_nama', 'cincin')
            ->group_end();
        $this->db->order_by('pelanggaran_nama', 'ASC');
        $list_pelanggaran = $this->db->get('tbl_pelanggaran')->result();

        // Fetch recorded students for completeness today
        $this->db->select('nim');
        $this->db->where('pelanggaran_tgl', $tanggal);
        $this->db->group_start()
            ->where('keterangan', 'Dilaporkan dari Pengecekan Kelengkapan PPP')
            ->or_where('keterangan', 'Dilaporkan dari Pengecekan Kelengkapan KBM')
            ->group_end();
        $recorded = $this->db->get('tbl_pelanggaran_siswa')->result_array();

        $recorded_kelengkapan = array_column($recorded, 'nim');

        // Determine day number & name
        $day_number = (int) date('N', strtotime($tanggal)); // 1 (Mon) - 7 (Sun)
        $nama_hari_map = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $hari_sop = $nama_hari_map[$day_number] ?? 'Unknown';

        // Fetch jadwal tadarus
        $jadwal_tadarus = $this->Ppp_model->get_jadwal_tadarus($tanggal);

        // Build SOP Items aligned with web
        $sop_items = [];
        if (in_array($day_number, [2, 3, 4, 5])) {
            $kegiatan_utama = '';
            if ($day_number == 2) $kegiatan_utama = 'Senam Anak Indonesia Hebat di Lapang';
            else if ($day_number == 3) $kegiatan_utama = 'Shalat Dhuha (Atau Pengajian Bulanan)';
            else if ($day_number == 4) $kegiatan_utama = 'Berseka';
            else if ($day_number == 5) $kegiatan_utama = 'Shalat Dhuha / Pengajian Bersama';

            $sop_items = [
                [
                    'waktu' => '06.30 - 07.00',
                    'kategori' => 'Pembukaan',
                    'badge' => 'primary',
                    'deskripsi' => 'Asmaul Husna, Tadarus, Pengabsenan, Pengecekan Kelengkapan attribut',
                    'has_asmaul_husna' => true,
                    'has_tadarus' => true,
                ],
                [
                    'waktu' => '07.00 - 07.30',
                    'kategori' => 'Kegiatan Utama',
                    'badge' => 'success',
                    'deskripsi' => $kegiatan_utama,
                    'has_asmaul_husna' => false,
                    'has_tadarus' => false,
                ],
                [
                    'waktu' => '07.30 - 08.00',
                    'kategori' => 'Sarapan',
                    'badge' => 'warning',
                    'deskripsi' => 'Sarapan Bersama (MBG) di Kelas',
                    'has_asmaul_husna' => false,
                    'has_tadarus' => false,
                ]
            ];
        }

        $this->_response([
            'success' => true,
            'data' => [
                'jadwal' => $jadwal,
                'siswa' => $siswa,
                'absensi' => $absensi,
                'jurnal' => $jurnal,
                'tanggal' => $tanggal,
                'day_number' => $day_number,
                'hari_sop' => $hari_sop,
                'jadwal_tadarus' => $jadwal_tadarus,
                'sop_items' => $sop_items,
                'list_pelanggaran' => $list_pelanggaran,
                'recorded_kelengkapan' => $recorded_kelengkapan,
            ]
        ], 200);
    }

    public function simpan_kelengkapan_ppp()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $guru_nip = $payload->username;

        $input = json_decode(file_get_contents('php://input'), true);
        $nim = $input['nim'] ?? null;
        $pelanggaran_ids = $input['pelanggaran_ids'] ?? []; // array
        $tanggal = $input['tanggal'] ?? date('Y-m-d');

        if (empty($nim) || empty($pelanggaran_ids)) {
            $this->_response(['success' => false, 'message' => 'Data tidak lengkap'], 400);
            return;
        }

        $this->load->model('Pelanggaran_model');

        foreach ($pelanggaran_ids as $pid) {
            // Cek apakah sudah diinput di hari yang sama
            $exists = $this->db->where('nim', $nim)
                ->where('pelanggaran_id', $pid)
                ->where('pelanggaran_tgl', $tanggal)
                ->count_all_results('tbl_pelanggaran_siswa');
            if ($exists > 0)
                continue;

            $type = $this->db->where('pelanggaran_id', $pid)->get('tbl_pelanggaran')->row();
            if (!$type)
                continue;

            $repetition = $this->Pelanggaran_model->count_violation_repetition($nim, $pid);
            $next_repetition = $repetition + 1;

            if ($next_repetition == 1) {
                $final_point = $type->point_1;
            } elseif ($next_repetition == 2) {
                $final_point = $type->point_2;
            } else {
                $final_point = $type->point_3;
            }

            $data = [
                'nim' => $nim,
                'pelanggaran_id' => $pid,
                'pelanggaran_tgl' => $tanggal,
                'pelanggaran_point' => $final_point,
                'keterangan' => 'Dilaporkan dari Pengecekan Kelengkapan PPP',
                'guru_nip' => $guru_nip,
                'update_data' => date('Y-m-d H:i:s')
            ];
            $this->Pelanggaran_model->insert_pelanggaran_siswa($data);
        }

        $this->_response(['success' => true, 'message' => 'Berhasil dicatat'], 200);
    }

    public function simpan_absensi_ppp()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $jadwal_id = $input['jadwal_id'] ?? null;
        $tanggal = $input['tanggal'] ?? null;
        $absensi = $input['absensi'] ?? []; // Map of nim => status

        if (!$jadwal_id || !$tanggal) {
            $this->_response(['success' => false, 'message' => 'Parameter tidak lengkap'], 400);
            return;
        }

        $this->load->model('Ppp_model');
        if ($this->Ppp_model->simpan_absensi($jadwal_id, $tanggal, $absensi)) {
            $this->_response(['success' => true, 'message' => 'Absensi berhasil disimpan'], 200);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan absensi'], 500);
        }
    }

    public function get_nilai_mapel()
    {
        $this->_check_token();
        $jadwal_id = $this->input->get('jadwal_id');
        $rombel_id = $this->input->get('rombel_id');

        if (!$jadwal_id || !$rombel_id) {
            $this->_response(['success' => false, 'message' => 'Parameter tidak lengkap'], 400);
            return;
        }

        $this->load->model('Nilai_mapel_model');
        $siswa_nilai = $this->Nilai_mapel_model->get_siswa_with_nilai($jadwal_id, $rombel_id);

        $this->_response([
            'success' => true,
            'data' => $siswa_nilai
        ], 200);
    }

    public function simpan_nilai_mapel()
    {
        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['nilai']) || !is_array($input['nilai'])) {
            $this->_response(['success' => false, 'message' => 'Data nilai tidak valid'], 400);
            return;
        }

        $this->load->model('Nilai_mapel_model');
        $this->Nilai_mapel_model->simpan_nilai($input['nilai']);

        $this->_response(['success' => true, 'message' => 'Nilai berhasil disimpan'], 200);
    }

    public function simpan_jurnal_ppp()
    {
        $input = json_decode(file_get_contents('php://input'), true);

        $payload = $this->_check_token();
        $this->load->model('Guru_model');
        $guru = $this->Guru_model->get_guru_by_nip($payload->username);
        $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;

        $data = [
            'jadwal_id' => $input['jadwal_id'] ?? null,
            'tanggal' => $input['tanggal'] ?? null,
            'guru_id' => $guru_id,
            'membaca_alquran' => !empty($input['membaca_alquran']) ? 1 : 0,
            'senam' => !empty($input['senam']) ? 1 : 0,
            'sarapan' => !empty($input['sarapan']) ? 1 : 0,
            'shalat_dhuha' => !empty($input['shalat_dhuha']) ? 1 : 0,
            'pengajian' => !empty($input['pengajian']) ? 1 : 0,
            'berseka' => !empty($input['berseka']) ? 1 : 0,
        ];

        if (!$data['jadwal_id'] || !$data['tanggal']) {
            $this->_response(['success' => false, 'message' => 'Parameter tidak lengkap'], 400);
            return;
        }

        $this->load->model('Ppp_model');
        if ($this->Ppp_model->simpan_jurnal($data)) {
            $this->_response(['success' => true, 'message' => 'Jurnal berhasil disimpan'], 200);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan jurnal'], 500);
        }
    }

    public function monitoring_ppp()
    {
        $this->_check_token();

        $tanggal_ini = $this->input->get('tanggal');
        if (empty($tanggal_ini)) {
            $tanggal_ini = date('Y-m-d');
        }

        $hari_ini_en = date('l', strtotime($tanggal_ini));
        $hari_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $hari_ini = $hari_map[$hari_ini_en];

        $this->db->select('j.id as jadwal_id, r.rombel_nama, g.guru_namalengkap as nama_guru, (SELECT COUNT(id) FROM tbl_jurnal_ppp WHERE jadwal_id = j.id AND tanggal = "' . $tanggal_ini . '") as sudah_input');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->group_start();
        $this->db->like('m.nama_mapel', 'PPP');
        $this->db->or_like('m.nama_mapel', 'Pembiasaan Positif');
        $this->db->group_end();
        $this->db->where('j.hari', $hari_ini);

        $monitoring = $this->db->get()->result_array();

        usort($monitoring, function ($a, $b) {
            $get_weight = function ($nama) {
                if (strpos($nama, 'XII') === 0)
                    return 3;
                if (strpos($nama, 'XI') === 0)
                    return 2;
                if (strpos($nama, 'X') === 0)
                    return 1;
                return 99; // others
            };

            $wA = $get_weight($a['rombel_nama']);
            $wB = $get_weight($b['rombel_nama']);

            if ($wA != $wB) {
                return $wA - $wB;
            }

            preg_match('/[-\s]+(\d+)/', $a['rombel_nama'], $mA);
            preg_match('/[-\s]+(\d+)/', $b['rombel_nama'], $mB);

            $numA = isset($mA[1]) ? (int) $mA[1] : 0;
            $numB = isset($mB[1]) ? (int) $mB[1] : 0;

            if ($numA != $numB && $numA > 0 && $numB > 0) {
                return $numA - $numB;
            }

            return strcmp($a['rombel_nama'], $b['rombel_nama']);
        });

        // Group by tingkat
        $grouped = [
            'X' => [],
            'XI' => [],
            'XII' => []
        ];

        foreach ($monitoring as $row) {
            $tingkat = 'Other';
            if (strpos($row['rombel_nama'], 'XII') === 0)
                $tingkat = 'XII';
            elseif (strpos($row['rombel_nama'], 'XI') === 0)
                $tingkat = 'XI';
            elseif (strpos($row['rombel_nama'], 'X') === 0)
                $tingkat = 'X';

            if (isset($grouped[$tingkat])) {
                $grouped[$tingkat][] = [
                    'jadwal_id' => $row['jadwal_id'],
                    'rombel_nama' => $row['rombel_nama'],
                    'nama_guru' => $row['nama_guru'],
                    'status' => (int) $row['sudah_input'] > 0 ? 'Selesai' : 'Belum'
                ];
            }
        }

        $this->_response([
            'success' => true,
            'data' => [
                'tanggal' => $tanggal_ini,
                'hari' => $hari_ini,
                'monitoring' => $grouped
            ]
        ], 200);
    }

    public function wali_kelas()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        if (!in_array($level, ['guru', 'administrator', 'admin', 'superadmin'])) {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');

        // Cari data guru berdasarkan username/nip
        $guru = $this->Guru_model->get_guru_by_nip($username);
        $guru_id = -1;
        if ($guru) {
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
        }

        $rombel = null;

        // 1. Cari rombel perwalian untuk guru ini pada tahun ajaran aktif
        if ($guru_id > 0) {
            $this->db->select('tbl_rombel.rombel_id, tbl_rombel.rombel_nama');
            $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
            $this->db->where('tbl_rombel.walikelas_id', $guru_id);
            $this->db->where('LOWER(TRIM(tbl_tahunajaran.status))', 'aktif');
            $rombel = $this->db->get('tbl_rombel')->row();

            // Fallback 1: Jika tahun_id di rombel belum sesuai atau tidak join
            if (!$rombel) {
                $this->db->select('tbl_rombel.rombel_id, tbl_rombel.rombel_nama');
                $this->db->from('tbl_rombel');
                $this->db->where('walikelas_id', $guru_id);
                $this->db->order_by('rombel_id', 'DESC');
                $rombel = $this->db->get()->row();
            }
        }

        // 2. Fallback untuk administrator jika belum diset sebagai walikelas
        if (!$rombel && in_array($level, ['admin', 'superadmin', 'administrator'])) {
            $rombel_id_param = $this->input->get('rombel_id');
            $this->db->select('tbl_rombel.rombel_id, tbl_rombel.rombel_nama');
            $this->db->from('tbl_rombel');
            if ($rombel_id_param) {
                $this->db->where('tbl_rombel.rombel_id', $rombel_id_param);
            }
            $this->db->order_by('tbl_rombel.rombel_nama', 'ASC');
            $rombel = $this->db->get()->row();
        }

        if (!$rombel) {
            $this->_response([
                'success' => false,
                'message' => 'Anda tidak tercatat sebagai Wali Kelas di tahun ajaran aktif'
            ], 404);
        }

        // Ambil daftar siswa di rombel tersebut dengan riwayat kelas (history) jika ada
        $siswa_raw = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);
        $siswa = [];

        if (!empty($siswa_raw)) {
            foreach ($siswa_raw as $s) {
                $siswa[] = [
                    'nim' => $s->nim,
                    'nama' => $s->nama,
                    'image' => $s->foto ?? null,
                    'tempat_lahir' => $s->tempat_lahir ?? null,
                    'tgl_lahir' => $s->tgl_lahir ?? null,
                    'alamat_lengkap' => $s->alamat_lengkap ?? null,
                    'nama_ayah' => $s->nama_ayah ?? null,
                    'nama_ibu' => $s->nama_ibu ?? null,
                    'pekerjaan_ayah' => $s->pekerjaan_ayah ?? null,
                    'pekerjaan_ibu' => $s->pekerjaan_ibu ?? null,
                    'no_hp_ortu' => $s->no_hp_ortu ?? null,
                ];
            }
        } else {
            // Direct query fallback
            $this->db->select('nim, nama, foto as image, tempat_lahir, tgl_lahir, alamat_lengkap, nama_ayah, nama_ibu, pekerjaan_ayah, pekerjaan_ibu, no_hp_ortu');
            $this->db->from('tbl_siswa');
            $this->db->where('rombel_id', $rombel->rombel_id);
            $this->db->order_by('nama', 'ASC');
            $siswa = $this->db->get()->result();
        }

        $this->_response([
            'success' => true,
            'message' => 'Berhasil memuat daftar siswa kelasku',
            'data' => [
                'rombel_id' => $rombel->rombel_id,
                'rombel_nama' => $rombel->rombel_nama,
                'siswa' => $siswa
            ]
        ]);
    }

    public function wali_kelas_simpan_biodata()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();

        $json = json_decode(file_get_contents('php://input'), true);
        $nim = isset($json['nim']) ? $json['nim'] : null;
        if (!$nim) {
            $this->_response(['success' => false, 'message' => 'NIM required'], 400);
        }

        $data = [
            'nama_ayah' => isset($json['nama_ayah']) ? $json['nama_ayah'] : '',
            'pekerjaan_ayah' => isset($json['pekerjaan_ayah']) ? $json['pekerjaan_ayah'] : '',
            'nama_ibu' => isset($json['nama_ibu']) ? $json['nama_ibu'] : '',
            'pekerjaan_ibu' => isset($json['pekerjaan_ibu']) ? $json['pekerjaan_ibu'] : '',
            'no_hp_ortu' => isset($json['no_hp_ortu']) ? $json['no_hp_ortu'] : '',
            'alamat_lengkap' => isset($json['alamat_lengkap']) ? $json['alamat_lengkap'] : ''
        ];

        $this->db->where('nim', $nim);
        if ($this->db->update('tbl_siswa', $data)) {
            $this->_response(['success' => true, 'message' => 'Biodata berhasil disimpan']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan biodata'], 500);
        }
    }

    public function wali_kelas_jurnal()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $nim = $this->input->get('nim');

        if (!$nim) {
            $this->_response(['success' => false, 'message' => 'NIM required'], 400);
        }

        $this->db->select('id, nim, guru_id, tanggal, catatan');
        $this->db->from('tbl_jurnal_walikelas');
        $this->db->where('nim', $nim);
        $this->db->order_by('tanggal', 'DESC');
        $jurnal = $this->db->get()->result();

        $this->_response([
            'success' => true,
            'data' => $jurnal
        ]);
    }

    public function wali_kelas_simpan_jurnal()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $username = $payload->username;
        $this->load->model('Guru_model');
        $guru = $this->Guru_model->get_guru_by_nip($username);
        $guru_id = -1;
        if ($guru) {
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
        }

        $json = json_decode(file_get_contents('php://input'), true);
        $nim = isset($json['nim']) ? $json['nim'] : null;
        $catatan = isset($json['catatan']) ? $json['catatan'] : '';

        if (!$nim || empty($catatan)) {
            $this->_response(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        $data = [
            'nim' => $nim,
            'guru_id' => $guru_id,
            'tanggal' => date('Y-m-d H:i:s'),
            'catatan' => $catatan
        ];

        if ($this->db->insert('tbl_jurnal_walikelas', $data)) {
            $this->_response(['success' => true, 'message' => 'Jurnal berhasil disimpan']);
        } else {
            $error = $this->db->error();
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan jurnal: ' . ($error['message'] ?? 'Unknown Error')], 500);
        }
    }

    public function wali_kelas_hapus_jurnal()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();

        $json = json_decode(file_get_contents('php://input'), true);
        $id = isset($json['id']) ? $json['id'] : null;

        if (!$id) {
            $this->_response(['success' => false, 'message' => 'ID jurnal required'], 400);
        }

        $this->db->where('id', $id);
        if ($this->db->delete('tbl_jurnal_walikelas')) {
            $this->_response(['success' => true, 'message' => 'Jurnal berhasil dihapus']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menghapus jurnal'], 500);
        }
    }

    public function notifikasi($action = '')
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        if ($action === 'read' && $this->input->method() === 'post') {
            $id = $this->input->post('id');
            // If raw json body
            if (!$id) {
                $raw = json_decode(file_get_contents('php://input'), true);
                $id = $raw['id'] ?? null;
            }
            if ($id) {
                if ($level == 'guru') {
                    $this->load->model('Guru_model');
                    $guru = $this->Guru_model->get_guru_by_nip($username);
                    $guru_id = is_array($guru) ? $guru['guru_id'] : ($guru ? $guru->guru_id : 0);
                    $this->db->where('id', $id);
                    $this->db->where('guru_id', $guru_id);
                    $this->db->update('tbl_notifikasi_guru', [
                        'status' => 'read',
                        'read_at' => date('Y-m-d H:i:s')
                    ]);
                } else {
                    $this->db->where('id', $id);
                    // ensure only updating own notif if they are a student
                    if ($level == 'siswa') {
                        $this->db->where('nim', $username);
                    }
                    $this->db->update('tbl_notifikasi', [
                        'status' => 'read',
                        'read_at' => date('Y-m-d H:i:s')
                    ]);
                }
            }
            $this->_response(['success' => true]);
            return;
        }

        $items = [];
        $limit = $this->input->get('limit') ?: 50;
        
        if ($level == 'guru') {
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($username);
            $guru_id = is_array($guru) ? $guru['guru_id'] : ($guru ? $guru->guru_id : 0);
            
            $this->db->where('guru_id', $guru_id);
            $this->db->order_by('created_at', 'DESC');
            $this->db->limit($limit);
            $notifs = $this->db->get('tbl_notifikasi_guru')->result_array();
            
            foreach ($notifs as $n) {
                $items[] = [
                    'id' => $n['id'],
                    'judul' => $n['judul'],
                    'pesan' => $n['pesan'],
                    'status' => $n['status'],
                    'created_at' => date('d M Y H:i', strtotime($n['created_at']))
                ];
            }
        } elseif ($level == 'siswa') {
            $this->db->where('nim', $username);
            $this->db->order_by('created_at', 'DESC');
            $this->db->limit($limit);
            $notifs = $this->db->get('tbl_notifikasi')->result_array();

            foreach ($notifs as $n) {
                $items[] = [
                    'id' => $n['id'],
                    'judul' => $n['judul'],
                    'pesan' => $n['pesan'],
                    'status' => $n['status'], // 'unread' or 'read'
                    'created_at' => date('d M Y H:i', strtotime($n['created_at']))
                ];
            }
        }
        $this->_response(['success' => true, 'items' => $items]);
    }

    public function absensi()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        $items = [];
        if ($level == 'siswa') {
            $this->db->select('a.*, s.nama');
            $this->db->from('absensi_siswa a');
            $this->db->join('tbl_siswa s', 'a.nim = s.nim', 'left');
            $this->db->where('a.nim', $username);
            $this->db->order_by('a.tanggal', 'DESC');
            $this->db->limit(30);
            $result = $this->db->get()->result_array();

            foreach ($result as $row) {
                $items[] = [
                    'absen_status' => ucfirst($row['keterangan']),
                    'absen_tgl' => date('d M Y', strtotime($row['tanggal']))
                ];
            }
        } else {
            // Guru / Administrator: Jurnal Mengajar / KBM
            $guru_id = null;
            if ($level == 'guru') {
                $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
                if ($guru) $guru_id = $guru->guru_id;
            }

            if ($this->db->table_exists('tbl_absensi_mapel')) {
                $this->db->select('am.tanggal, am.mapel_id, am.rombel_id, am.pertemuan_ke, am.materi, m.nama_mapel, r.rombel_nama,
                    COUNT(am.siswa_nim) as total_siswa,
                    SUM(CASE WHEN am.status = "Hadir" THEN 1 ELSE 0 END) as hadir,
                    SUM(CASE WHEN am.status = "Sakit" THEN 1 ELSE 0 END) as sakit,
                    SUM(CASE WHEN am.status = "Izin" THEN 1 ELSE 0 END) as izin,
                    SUM(CASE WHEN am.status = "Alpha" OR am.status = "Alpa" THEN 1 ELSE 0 END) as alpa');
                $this->db->from('tbl_absensi_mapel am');
                $this->db->join('tbl_mapel m', 'am.mapel_id = m.id', 'left');
                $this->db->join('tbl_rombel r', 'am.rombel_id = r.rombel_id', 'left');
                if ($guru_id && $level != 'administrator') {
                    $this->db->where('am.guru_id', $guru_id);
                }
                $this->db->group_by('am.tanggal, am.mapel_id, am.rombel_id, am.pertemuan_ke');
                $this->db->order_by('am.tanggal', 'DESC');
                $this->db->limit(30);
                $result = $this->db->get()->result_array();

                foreach ($result as $row) {
                    $items[] = [
                        'type' => 'kbm',
                        'rombel_nama' => $row['rombel_nama'] ?? 'Kelas',
                        'nama_mapel' => $row['nama_mapel'] ?? 'Mata Pelajaran',
                        'pertemuan_ke' => $row['pertemuan_ke'] ?? '1',
                        'materi' => $row['materi'] ?? '',
                        'tanggal' => date('d M Y', strtotime($row['tanggal'])),
                        'raw_tanggal' => $row['tanggal'],
                        'total_siswa' => intval($row['total_siswa']),
                        'hadir' => intval($row['hadir']),
                        'sakit' => intval($row['sakit']),
                        'izin' => intval($row['izin']),
                        'alpa' => intval($row['alpa']),
                        'absen_status' => ($row['rombel_nama'] ?? 'Kelas') . ' • ' . ($row['nama_mapel'] ?? ''),
                        'absen_tgl' => date('d M Y', strtotime($row['tanggal'])) . ' (Pertemuan ' . ($row['pertemuan_ke'] ?? '1') . ')'
                    ];
                }
            }
        }
        $this->_response(['success' => true, 'items' => $items]);
    }

    public function riwayat_ppp()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        $guru_id = null;
        if ($level == 'guru') {
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            if ($guru) $guru_id = $guru->guru_id;
        }

        $items = [];
        if ($this->db->table_exists('tbl_jurnal_ppp')) {
            $this->db->select('jp.*, j.hari, r.rombel_nama, g.guru_namalengkap as nama_guru,
                (SELECT COUNT(*) FROM tbl_absensi_ppp WHERE jadwal_id = jp.jadwal_id AND tanggal = jp.tanggal) as total_absen,
                (SELECT COUNT(*) FROM tbl_absensi_ppp WHERE jadwal_id = jp.jadwal_id AND tanggal = jp.tanggal AND status = "Hadir") as hadir_absen');
            $this->db->from('tbl_jurnal_ppp jp');
            $this->db->join('tbl_jadwal j', 'jp.jadwal_id = j.id', 'left');
            $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
            $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
            if ($guru_id && $level != 'administrator') {
                $this->db->where('j.guru_id', $guru_id);
            }
            $this->db->order_by('jp.tanggal', 'DESC');
            $this->db->limit(30);
            $result = $this->db->get()->result_array();

            foreach ($result as $row) {
                $items[] = [
                    'id' => $row['id'],
                    'jadwal_id' => $row['jadwal_id'],
                    'rombel_nama' => $row['rombel_nama'] ?? 'Kelas',
                    'hari' => $row['hari'] ?? '',
                    'tanggal' => date('d M Y', strtotime($row['tanggal'])),
                    'raw_tanggal' => $row['tanggal'],
                    'nama_guru' => $row['nama_guru'] ?? '',
                    'mengaji' => intval($row['mengaji'] ?? 0),
                    'senam' => intval($row['senam'] ?? 0),
                    'sarapan' => intval($row['sarapan'] ?? 0),
                    'dhuha' => intval($row['dhuha'] ?? 0),
                    'pengajian' => intval($row['pengajian'] ?? 0),
                    'berseka' => intval($row['berseka'] ?? 0),
                    'keterangan' => $row['keterangan'] ?? '',
                    'total_absen' => intval($row['total_absen'] ?? 0),
                    'hadir_absen' => intval($row['hadir_absen'] ?? 0),
                ];
            }
        }

        $this->_response(['success' => true, 'items' => $items]);
    }

    public function reward()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        $items = [];
        if ($level == 'siswa') {
            $this->db->select('rs.*, r.reward_nama as jk_reward, r.reward_point');
            $this->db->from('tbl_reward_siswa rs');
            $this->db->join('tbl_reward r', 'rs.reward_id = r.reward_id', 'left');
            $this->db->where('rs.nim', $username);
            $this->db->order_by('rs.reward_tgl', 'DESC');
            $this->db->limit(30);
            $result = $this->db->get()->result_array();

            foreach ($result as $row) {
                $items[] = [
                    'jk_reward' => $row['jk_reward'],
                    'reward_tgl' => date('d M Y', strtotime($row['reward_tgl'])),
                    'reward_point' => $row['reward_point']
                ];
            }
        } else {
            // Guru / Administrator
            $this->db->select('rs.*, r.reward_nama as jk_reward, r.reward_point, s.nama as nama_siswa, rom.rombel_nama');
            $this->db->from('tbl_reward_siswa rs');
            $this->db->join('tbl_reward r', 'rs.reward_id = r.reward_id', 'left');
            $this->db->join('tbl_siswa s', 'rs.nim = s.nim', 'left');
            $this->db->join('tbl_rombel rom', 's.rombel_id = rom.rombel_id', 'left');
            if ($level != 'administrator') {
                $this->db->where('rs.guru_nip', $username);
            }
            $this->db->order_by('rs.reward_tgl', 'DESC');
            $this->db->limit(30);
            $result = $this->db->get()->result_array();

            foreach ($result as $row) {
                $items[] = [
                    'jk_reward' => $row['jk_reward'] ?? 'Reward Prestasi',
                    'reward_tgl' => date('d M Y', strtotime($row['reward_tgl'])),
                    'reward_point' => $row['reward_point'] ?? 0,
                    'nama_siswa' => $row['nama_siswa'] ?? 'Siswa',
                    'rombel_nama' => $row['rombel_nama'] ?? '',
                    'keterangan' => $row['keterangan'] ?? ''
                ];
            }
        }
        $this->_response(['success' => true, 'items' => $items]);
    }

    public function pelanggaran()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        $items = [];
        if ($level == 'siswa') {
            $this->db->select('ps.*, p.pelanggaran_nama as jk_pelanggaran, p.pelanggaran_point');
            $this->db->from('tbl_pelanggaran_siswa ps');
            $this->db->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id', 'left');
            $this->db->where('ps.nim', $username);
            $this->db->order_by('ps.pelanggaran_tgl', 'DESC');
            $this->db->limit(30);
            $result = $this->db->get()->result_array();

            foreach ($result as $row) {
                $items[] = [
                    'jk_pelanggaran' => $row['jk_pelanggaran'],
                    'pelanggaran_tgl' => date('d M Y', strtotime($row['pelanggaran_tgl'])),
                    'pelanggaran_point' => $row['pelanggaran_point']
                ];
            }
        } else {
            // Guru / Administrator
            $this->db->select('ps.*, p.pelanggaran_nama as jk_pelanggaran, p.pelanggaran_point, s.nama as nama_siswa, rom.rombel_nama');
            $this->db->from('tbl_pelanggaran_siswa ps');
            $this->db->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id', 'left');
            $this->db->join('tbl_siswa s', 'ps.nim = s.nim', 'left');
            $this->db->join('tbl_rombel rom', 's.rombel_id = rom.rombel_id', 'left');
            if ($level != 'administrator') {
                $this->db->where('ps.guru_nip', $username);
            }
            $this->db->order_by('ps.pelanggaran_tgl', 'DESC');
            $this->db->limit(30);
            $result = $this->db->get()->result_array();

            foreach ($result as $row) {
                $items[] = [
                    'jk_pelanggaran' => $row['jk_pelanggaran'] ?? 'Catatan Ketertiban',
                    'pelanggaran_tgl' => date('d M Y', strtotime($row['pelanggaran_tgl'])),
                    'pelanggaran_point' => $row['pelanggaran_point'] ?? 0,
                    'nama_siswa' => $row['nama_siswa'] ?? 'Siswa',
                    'rombel_nama' => $row['rombel_nama'] ?? '',
                    'keterangan' => $row['keterangan'] ?? ''
                ];
            }
        }
        $this->_response(['success' => true, 'items' => $items]);
    }

    public function absensi_siswa()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $level = $payload->level;

        if (!in_array($level, ['guru', 'administrator', 'admin', 'superadmin'])) {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $jadwal_id = $this->input->get('jadwal_id');
        $pertemuan_req = $this->input->get('p'); // Optional

        if (!$jadwal_id) {
            $this->_response(['success' => false, 'message' => 'Parameter jadwal_id wajib diisi'], 400);
        }

        $this->load->model('Jadwal_model');
        $this->load->model('Absensi_mapel_model');

        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);
        if (!$jadwal) {
            $this->_response(['success' => false, 'message' => 'Jadwal tidak ditemukan'], 404);
        }

        $mapel = $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row();
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row();

        $info = [
            'id' => $jadwal->id,
            'mapel_id' => $jadwal->mapel_id,
            'rombel_id' => $jadwal->rombel_id,
            'mapel' => $mapel ? $mapel->nama_mapel : '-',
            'rombel' => $rombel ? $rombel->rombel_nama : '-',
            'tanggal' => date('Y-m-d')
        ];

        if ($pertemuan_req) {
            $meeting_info = $this->Absensi_mapel_model->get_meeting_info_by_number($jadwal->mapel_id, $jadwal->rombel_id, $pertemuan_req);
            $info['next_meeting'] = $pertemuan_req;
            $info['materi_today'] = $meeting_info ? $meeting_info->materi : '';
            $info['tanggal'] = $meeting_info ? $meeting_info->tanggal : date('Y-m-d');
            $students = $this->Absensi_mapel_model->get_siswa_with_absensi_by_meeting($jadwal->rombel_id, $jadwal->mapel_id, $pertemuan_req);
        } else {
            $today_info = $this->Absensi_mapel_model->get_meeting_info_by_date($jadwal->mapel_id, $jadwal->rombel_id, date('Y-m-d'));
            if ($today_info) {
                $info['next_meeting'] = $today_info->pertemuan_ke;
                $info['materi_today'] = $today_info->materi;
                $students = $this->Absensi_mapel_model->get_siswa_with_absensi_by_meeting($jadwal->rombel_id, $jadwal->mapel_id, $today_info->pertemuan_ke);
            } else {
                $last_meeting = $this->Absensi_mapel_model->get_last_meeting_number($jadwal->mapel_id, $jadwal->rombel_id);
                $new_meeting = ($last_meeting) ? $last_meeting + 1 : 1;
                $info['next_meeting'] = $new_meeting;
                $info['materi_today'] = '';
                $students = $this->Absensi_mapel_model->get_siswa_with_absensi_by_meeting($jadwal->rombel_id, $jadwal->mapel_id, $new_meeting);
            }
        }

        $master_pelanggaran = $this->db->get_where('tbl_pelanggaran', ['status' => 'aktif'])->result();

        $status_map_to_initial = [
            'Hadir' => 'H',
            'Izin' => 'I',
            'Sakit' => 'S',
            'Alpha' => 'A'
        ];
        foreach ($students as &$s) {
            if (!empty($s->status_absen) && isset($status_map_to_initial[$s->status_absen])) {
                $s->status_absen = $status_map_to_initial[$s->status_absen];
            }
        }

        $this->_response([
            'success' => true,
            'message' => 'Berhasil memuat data',
            'data' => [
                'info' => $info,
                'students' => $students,
                'master_pelanggaran' => $master_pelanggaran
            ]
        ]);
    }

    public function simpan_absensi_mapel()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $user_id = $payload->id;
        $level = $payload->level;

        if (!in_array($level, ['guru', 'administrator', 'admin', 'superadmin'])) {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        // Get JSON body
        $json_data = json_decode(file_get_contents('php://input'), true);

        $jadwal_id = $json_data['jadwal_id'] ?? null;
        $mapel_id = $json_data['mapel_id'] ?? null;
        $rombel_id = $json_data['rombel_id'] ?? null;
        $tanggal = $json_data['tanggal'] ?? date('Y-m-d');
        $pertemuan_ke = $json_data['pertemuan_ke'] ?? null;
        $materi = $json_data['materi'] ?? '';
        $students = $json_data['students'] ?? [];

        if (!$jadwal_id || empty($students) || !$pertemuan_ke) {
            $this->_response(['success' => false, 'message' => 'Data tidak lengkap (jadwal_id, pertemuan_ke, students wajib ada)'], 400);
        }

        $this->load->model('Absensi_mapel_model');

        // Ambil data tahun ajaran aktif
        $ta_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $tahun_id = $ta_aktif ? $ta_aktif->tahun_id : null;
        $semester_id = 0;
        $guru_nip = $payload->username ?? null;

        $batch_data = [];
        $pelanggaran_batch = [];

        $status_map_from_initial = [
            'H' => 'Hadir',
            'I' => 'Izin',
            'S' => 'Sakit',
            'A' => 'Alpha'
        ];

        foreach ($students as $s) {
            $nim = $s['nim'];
            $status_initial = $s['status'] ?? 'H';
            $status = isset($status_map_from_initial[$status_initial]) ? $status_map_from_initial[$status_initial] : 'Hadir';
            $keterangan = $s['keterangan'] ?? '';

            $batch_data[] = [
                'mapel_id' => $mapel_id,
                'rombel_id' => $rombel_id,
                'siswa_nim' => $nim,
                'tanggal' => $tanggal,
                'status' => $status,
                'keterangan' => $keterangan,
                'pertemuan_ke' => $pertemuan_ke,
                'materi' => $materi,
                'guru_id' => $user_id, // Who took attendance
            ];

            // Proses pelanggaran
            if (!empty($s['pelanggaran_id'])) {
                $pelanggaran_batch[] = [
                    'nim' => $nim,
                    'pelanggaran_tgl' => $tanggal,
                    'pelanggaran_id' => $s['pelanggaran_id'],
                    'guru_nip' => $guru_nip,
                    'semester_id' => $semester_id,
                    'tahun_id' => $tahun_id,
                    'keterangan' => $s['pelanggaran_keterangan'] ?? ''
                ];
            }
        }

        $this->Absensi_mapel_model->simpan_absensi($batch_data);

        // Simpan pelanggaran jika ada
        if (!empty($pelanggaran_batch)) {
            $this->load->helper('semester');
            $this->load->model('Pelanggaran_model');
            if ($this->db->field_exists('semester', 'tbl_pelanggaran_siswa')) {
                $sem_aktif_mob = get_semester_aktif($this);
                foreach ($pelanggaran_batch as &$pb_row) {
                    if (empty($pb_row['semester'])) {
                        $pb_row['semester'] = $sem_aktif_mob;
                    }
                }
                unset($pb_row);
            }
            $this->db->insert_batch('tbl_pelanggaran_siswa', $pelanggaran_batch);
        }

        $this->_response([
            'success' => true,
            'message' => 'Absensi berhasil disimpan'
        ]);
    }
    // =========================================================================
    // PENCARIAN CEPAT & INPUT CEPAT (REWARD, KASUS, IZIN)
    // =========================================================================

    public function search_siswa()
    {
        $q = $this->input->get('q');
        if (empty($q)) {
            $this->_response(['success' => true, 'data' => []], 200);
            return;
        }

        $this->db->select('s.nim, s.nama, s.foto as image, r.rombel_nama as rombel');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.status', '1'); // Hanya siswa aktif
        $this->db->group_start();
        $this->db->like('s.nama', $q);
        $this->db->or_like('s.nim', $q);
        $this->db->group_end();
        $this->db->limit(10);
        $data = $this->db->get()->result();

        $this->_response(['success' => true, 'data' => $data], 200);
    }

    public function get_master_input()
    {
        $rewards = $this->db->select('reward_id as id, reward_nama as nama, reward_point as point')->get('tbl_reward')->result();
        $pelanggaran = $this->db->select('pelanggaran_id as id, pelanggaran_nama as nama, point_1 as point')->get('tbl_pelanggaran')->result();

        $this->_response([
            'success' => true,
            'data' => [
                'reward' => $rewards,
                'pelanggaran' => $pelanggaran
            ]
        ], 200);
    }

    public function simpan_reward_cepat()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $nim = $input['nim'] ?? null;
        $reward_id = $input['reward_id'] ?? null;
        $keterangan = $input['keterangan'] ?? '';
        $tanggal = $input['tanggal'] ?? date('Y-m-d');

        $user_id = $input['user_id'] ?? null; // This will be passed from mobile
        $user = $this->db->get_where('users', ['id' => $user_id])->row();
        $guru_nip = $user ? $user->username : '';

        if (!$nim || !$reward_id) {
            $this->_response(['success' => false, 'message' => 'NIM dan ID Reward wajib diisi'], 400);
            return;
        }

        $data = [
            'nim' => $nim,
            'reward_id' => $reward_id,
            'keterangan' => $keterangan,
            'guru_nip' => $guru_nip,
            'reward_tgl' => $tanggal,
            'update_data' => date('Y-m-d H:i:s')
        ];

        if ($this->db->insert('tbl_reward_siswa', $data)) {
            // WA Notification
            $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim])->row();
            $reward = $this->db->get_where('tbl_reward', ['reward_id' => $reward_id])->row();
            if ($siswa && !empty($siswa->no_hp_ortu) && $reward) {
                $pesan = "INFORMASI PRESTASI/REWARD - SMAN 4 TASIKMALAYA\n\n";
                $pesan .= "Yth. Orang Tua / Wali dari:\n";
                $pesan .= "Nama : " . $siswa->nama . "\n";
                $pesan .= "NIS : " . $siswa->nim . "\n\n";
                $pesan .= "Dengan bangga kami menyampaikan bahwa ananda telah mendapatkan penghargaan/prestasi pada tanggal " . date('d-m-Y', strtotime($tanggal)) . " dengan rincian:\n";
                $pesan .= "- " . $reward->reward_nama . " (Poin: " . $reward->reward_point . ")\n\n";
                if (!empty($keterangan)) {
                    $pesan .= "Keterangan: " . $keterangan . "\n\n";
                }
                $pesan .= "Terima kasih atas dukungan Bapak/Ibu. Mari kita terus motivasi ananda untuk berprestasi lebih baik lagi.\n\n";
                $pesan .= "Hormat kami,\nSMAN 4 Tasikmalaya";

                send_wa($siswa->no_hp_ortu, $pesan, null, 'Mobile Reward');
            }

            $this->_response(['success' => true, 'message' => 'Reward berhasil disimpan'], 200);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan reward'], 500);
        }
    }

    public function simpan_kasus_cepat()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $nim = $input['nim'] ?? null;
        $pelanggaran_id = $input['pelanggaran_id'] ?? null;
        $keterangan = $input['keterangan'] ?? '';
        $tanggal = $input['tanggal'] ?? date('Y-m-d');

        $user_id = $input['user_id'] ?? null;
        $user = $this->db->get_where('users', ['id' => $user_id])->row();
        $guru_nip = $user ? $user->username : '';

        if (!$nim || !$pelanggaran_id) {
            $this->_response(['success' => false, 'message' => 'NIM dan ID Kasus wajib diisi'], 400);
            return;
        }

        $kasus = $this->db->get_where('tbl_pelanggaran', ['pelanggaran_id' => $pelanggaran_id])->row();

        $this->load->model('Pelanggaran_model');
        $repetition = $this->Pelanggaran_model->count_violation_repetition($nim, $pelanggaran_id);
        $next_repetition = $repetition + 1;

        if ($next_repetition == 1) {
            $point = $kasus ? $kasus->point_1 : 0;
        } elseif ($next_repetition == 2) {
            $point = $kasus ? $kasus->point_2 : 0;
        } else {
            $point = $kasus ? $kasus->point_3 : 0;
        }

        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $data = [
            'nim' => $nim,
            'pelanggaran_id' => $pelanggaran_id,
            'pelanggaran_point' => $point,
            'keterangan' => $keterangan,
            'guru_nip' => $guru_nip,
            'pelanggaran_tgl' => $tanggal,
            'update_data' => date('Y-m-d H:i:s')
        ];
        if ($this->db->field_exists('semester', 'tbl_pelanggaran_siswa')) {
            $data['semester'] = get_semester_aktif($this);
        }

        if ($this->db->insert('tbl_pelanggaran_siswa', $data)) {
            // WA Notification
            $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim])->row();
            if ($siswa && !empty($siswa->no_hp_ortu) && $kasus) {
                $pesan = "INFORMASI KEDISIPLINAN - SMAN 4 TASIKMALAYA\n\n";
                $pesan .= "Yth. Orang Tua / Wali dari:\n";
                $pesan .= "Nama : " . $siswa->nama . "\n";
                $pesan .= "NIS : " . $siswa->nim . "\n\n";
                $pesan .= "Dengan ini kami memberitahukan bahwa ananda telah melakukan pelanggaran kedisiplinan pada tanggal " . date('d-m-Y', strtotime($tanggal)) . " dengan rincian:\n";
                $pesan .= "1. " . $kasus->pelanggaran_nama . " (Poin: " . $point . ")\n\n";
                if (!empty($keterangan)) {
                    $pesan .= "Keterangan: " . $keterangan . "\n\n";
                }
                $pesan .= "Mohon bantuan Bapak/Ibu untuk memberikan bimbingan kepada ananda di rumah.\n\n";
                $pesan .= "Hormat kami,\nBimbingan Konseling (BK) SMAN 4 Tasikmalaya";

                send_wa($siswa->no_hp_ortu, $pesan, null, 'Mobile Reward');
            }

            $this->_response(['success' => true, 'message' => 'Kasus berhasil disimpan'], 200);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan kasus'], 500);
        }
    }

    public function simpan_izin_cepat()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $nim = $input['nim'] ?? null;
        $keperluan = $input['keperluan'] ?? '';
        $jam_keluar = date('H:i');

        if (!$nim || !$keperluan) {
            $this->_response(['success' => false, 'message' => 'NIM dan Keperluan wajib diisi'], 400);
            return;
        }

        $data = [
            'nim' => $nim,
            'tanggal' => date('Y-m-d'),
            'jam_keluar' => $jam_keluar,
            'keperluan' => $keperluan,
            'status' => '0',
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->db->insert('tbl_izin_keluar', $data)) {
            $this->_response(['success' => true, 'message' => 'Izin berhasil disimpan'], 200);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan izin'], 500);
        }
    }

    public function get_kuis()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        $is_guru = $this->_is_guru_or_admin($payload);
        $is_siswa = $this->_is_siswa($payload);

        if (!$is_guru && !$is_siswa) {
            $this->_response(['success' => false, 'message' => 'Hanya guru atau siswa yang dapat mengakses kuis'], 403);
            return;
        }

        $jadwal_id = $this->input->get('jadwal_id');
        if (!$jadwal_id) {
            $this->_response(['success' => false, 'message' => 'Parameter jadwal_id wajib diisi'], 400);
            return;
        }

        if (strpos($jadwal_id, ',') !== false) {
            $ids = explode(',', $jadwal_id);
            $this->db->where_in('jadwal_id', $ids);
        } else {
            $this->db->where('jadwal_id', $jadwal_id);
        }

        if ($is_siswa && !$is_guru) {
            date_default_timezone_set('Asia/Jakarta');
            $now = date('Y-m-d H:i:s');

            $this->db->group_start();
            $this->db->group_start();
            $this->db->where('waktu_mulai <=', $now);
            $this->db->where('waktu_selesai >=', $now);
            $this->db->group_end();
            $this->db->or_where('waktu_mulai IS NULL');
            $this->db->group_end();
        }

        $this->db->order_by('created_at', 'DESC');
        $kuis = $this->db->get('tbl_kuis')->result();

        if ($is_siswa && !$is_guru) {
            $this->load->model('Kuis_model');
            foreach ($kuis as &$k) {
                $status = $this->Kuis_model->check_siswa_quiz_status($k->id, $payload->id);
                $k->status_pengerjaan = $status ? $status->status : 'belum';
            }
        }

        $this->_response([
            'success' => true,
            'data' => $kuis
        ], 200);
    }

    public function update_kuis_pengaturan()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Hanya guru yang dapat mengubah pengaturan'], 403);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $input = $this->input->post();
        }

        $id = isset($input['id']) ? $input['id'] : '';
        if (!$id) {
            $this->_response(['success' => false, 'message' => 'Parameter id wajib diisi'], 400);
            return;
        }

        $data = [
            'token' => isset($input['token']) ? $input['token'] : '',
            'durasi_menit' => isset($input['durasi_menit']) ? $input['durasi_menit'] : '0',
            'waktu_mulai' => !empty($input['waktu_mulai']) ? $input['waktu_mulai'] : null,
            'waktu_selesai' => !empty($input['waktu_selesai']) ? $input['waktu_selesai'] : null,
        ];

        $this->db->where('id', $id);
        if ($this->db->update('tbl_kuis', $data)) {
            $this->_response(['success' => true, 'message' => 'Pengaturan kuis berhasil disimpan'], 200);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan pengaturan'], 500);
        }
    }

    public function get_nilai_kuis()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Hanya guru yang dapat mengakses nilai'], 403);
            return;
        }

        $kuis_id = $this->input->get('kuis_id');
        if (!$kuis_id) {
            $this->_response(['success' => false, 'message' => 'Parameter kuis_id wajib diisi'], 400);
            return;
        }

        $this->load->model('Kuis_model');
        $hasil = $this->Kuis_model->get_hasil_by_kuis($kuis_id);

        $this->_response([
            'success' => true,
            'data' => $hasil
        ], 200);
    }

    public function get_materi_guru()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Hanya guru yang dapat mengakses fitur ini'], 403);
            return;
        }

        $jadwal_id = $this->input->get('jadwal_id');
        if (!$jadwal_id) {
            $this->_response(['success' => false, 'message' => 'Parameter jadwal_id wajib diisi'], 400);
            return;
        }

        $this->load->model('Materi_model');
        $materi = $this->Materi_model->get_materi_by_jadwal($jadwal_id);

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
        $bank_cp = [];
        $bank_tp = [];
        if ($jadwal) {
            $cp_rows = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'CP')->get('tbl_bank_capaian')->result();
            $tp_rows = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'TP')->get('tbl_bank_capaian')->result();
            foreach ($cp_rows as $r) {
                $val = trim($r->isi);
                if (!empty($val) && !in_array($val, $bank_cp)) {
                    $bank_cp[] = $val;
                }
            }
            foreach ($tp_rows as $r) {
                $val = trim($r->isi);
                if (!empty($val) && !in_array($val, $bank_tp)) {
                    $bank_tp[] = $val;
                }
            }
        }

        $this->_response([
            'success' => true,
            'data' => $materi,
            'bank_cp' => $bank_cp,
            'bank_tp' => $bank_tp
        ], 200);
    }

    public function get_materi_respon_guru()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Hanya guru yang dapat mengakses fitur ini'], 403);
            return;
        }

        $materi_id = $this->input->get('materi_id');
        $rombel_id = $this->input->get('rombel_id'); // Untuk mengetahui siswa belum respon

        if (!$materi_id || !$rombel_id) {
            $this->_response(['success' => false, 'message' => 'Parameter materi_id dan rombel_id wajib diisi'], 400);
            return;
        }

        $this->load->model('Materi_model');
        $sudah_respon = $this->Materi_model->get_all_respon_by_materi($materi_id);
        $belum_respon = $this->Materi_model->get_siswa_belum_respon($materi_id, $rombel_id);

        $this->_response([
            'success' => true,
            'data' => [
                'sudah_respon' => $sudah_respon,
                'belum_respon' => $belum_respon
            ]
        ], 200);
    }

    public function update_respon_materi_guru()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data || !isset($data['respon_id'])) {
            $this->_response(['success' => false, 'message' => 'Data tidak valid'], 400);
        }

        $this->load->model('Materi_model');
        $respon_id = $data['respon_id'];

        if (isset($data['skor'])) {
            $this->Materi_model->update_skor_respon($respon_id, $data['skor']);
        }

        if (isset($data['feedback'])) {
            $this->Materi_model->update_feedback_respon($respon_id, $data['feedback']);
        }

        $this->_response([
            'success' => true,
            'message' => 'Berhasil menyimpan penilaian'
        ]);
    }

    public function simpan_materi_guru()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
            return;
        }

        // Support both JSON body and multipart form data
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($input)) {
            $input = $this->input->post();
        }

        $jadwal_id = $input['jadwal_id'] ?? $this->input->post('jadwal_id');
        $judul = trim($input['judul'] ?? $this->input->post('judul') ?? '');
        $id = $input['id'] ?? $this->input->post('id') ?? null;

        if (!$jadwal_id || empty($judul)) {
            $this->_response(['success' => false, 'message' => 'Jadwal dan Judul materi wajib diisi'], 400);
            return;
        }

        $this->load->model('Guru_model');
        $guru = $this->Guru_model->get_guru_by_nip($payload->username);
        $guru_id = $guru ? (is_array($guru) ? $guru['guru_id'] : $guru->guru_id) : null;

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
        if ($jadwal && !$guru_id) {
            $guru_id = $jadwal->guru_id;
        }

        $data = [
            'jadwal_id' => $jadwal_id,
            'judul' => $judul,
            'deskripsi' => $input['deskripsi'] ?? $this->input->post('deskripsi') ?? '',
            'kd' => $input['kd'] ?? $this->input->post('kd') ?? null,
            'tp' => $input['tp'] ?? $this->input->post('tp') ?? null,
            'link_video' => $input['link_video'] ?? $this->input->post('link_video') ?? null,
            'status' => isset($input['status']) ? intval($input['status']) : 1,
            'guru_id' => $guru_id
        ];

        // Handle File Attachment: Multipart or Base64
        $upload_dir = './assets/materi/';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0777, true);
        }

        if (!empty($_FILES['file_materi']['name'])) {
            $config['upload_path'] = $upload_dir;
            $config['allowed_types'] = 'pdf|doc|docx|ppt|pptx|zip';
            $config['max_size'] = 15360; // 15MB
            $config['encrypt_name'] = true;

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_materi')) {
                $upload_data = $this->upload->data();
                $data['file_path'] = $upload_data['file_name'];
            }
        } elseif (!empty($input['file_base64']) && !empty($input['file_name'])) {
            $file_bytes = base64_decode($input['file_base64']);
            if ($file_bytes !== false) {
                $ext = strtolower(pathinfo($input['file_name'], PATHINFO_EXTENSION));
                $safe_exts = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip'];
                if (in_array($ext, $safe_exts)) {
                    $new_name = 'materi_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                    file_put_contents($upload_dir . $new_name, $file_bytes);
                    $data['file_path'] = $new_name;
                }
            }
        }

        $this->load->model('Materi_model');

        if ($id) {
            $this->Materi_model->update_materi($id, $data);
            $saved_id = $id;
            $msg = 'Materi berhasil diperbarui';
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->Materi_model->insert_materi($data);
            $saved_id = $this->db->insert_id();
            $msg = 'Materi berhasil diterbitkan';
        }

        // Auto Save to Bank CP/TP
        if ($jadwal) {
            $mapel_id = $jadwal->mapel_id;
            if (!empty($data['kd'])) {
                $exists = $this->db->get_where('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'CP', 'isi' => $data['kd']])->row();
                if (!$exists) {
                    $this->db->insert('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'CP', 'isi' => $data['kd']]);
                }
            }
            if (!empty($data['tp'])) {
                $exists = $this->db->get_where('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'TP', 'isi' => $data['tp']])->row();
                if (!$exists) {
                    $this->db->insert('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'TP', 'isi' => $data['tp']]);
                }
            }
        }

        $this->_response([
            'success' => true,
            'message' => $msg,
            'id' => $saved_id
        ], 200);
    }

    public function hapus_materi_guru()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $materi_id = $input['id'] ?? $this->input->post('id') ?? $this->input->get('id');

        if (!$materi_id) {
            $this->_response(['success' => false, 'message' => 'ID materi wajib diisi'], 400);
            return;
        }

        $this->load->model('Materi_model');
        $materi = $this->Materi_model->get_materi_by_id($materi_id);
        if (!$materi) {
            $this->_response(['success' => false, 'message' => 'Materi tidak ditemukan'], 404);
            return;
        }

        if (!empty($materi->file_path) && file_exists('./assets/materi/' . $materi->file_path)) {
            @unlink('./assets/materi/' . $materi->file_path);
        }

        $this->Materi_model->delete_materi($materi_id);

        $this->_response([
            'success' => true,
            'message' => 'Materi berhasil dihapus'
        ], 200);
    }

    public function toggle_materi_status_guru()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload)) {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $materi_id = $input['id'] ?? $this->input->post('id') ?? $this->input->get('id');

        if (!$materi_id) {
            $this->_response(['success' => false, 'message' => 'ID materi wajib diisi'], 400);
            return;
        }

        $this->load->model('Materi_model');
        $materi = $this->Materi_model->get_materi_by_id($materi_id);
        if (!$materi) {
            $this->_response(['success' => false, 'message' => 'Materi tidak ditemukan'], 404);
            return;
        }

        $new_status = ($materi->status == 1 || $materi->status === null) ? 0 : 1;
        $this->Materi_model->update_materi($materi_id, ['status' => $new_status]);

        $this->_response([
            'success' => true,
            'status' => $new_status,
            'message' => $new_status == 1 ? 'Materi berhasil diaktifkan' : 'Materi dinonaktifkan'
        ], 200);
    }

    public function get_rekap_pelanggaran_reward()
    {
        $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $type = $input['type'] ?? $this->input->get('type');

        $this->load->model('Pelanggaran_model');

        $active_tahun = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
        $start = null;
        $end = null;
        if ($active_tahun) {
            $tahun_parts = explode('-', $active_tahun->tahun_ajaran);
            if (count($tahun_parts) == 1) {
                $tahun_parts = explode('/', $active_tahun->tahun_ajaran);
            }
            if (count($tahun_parts) >= 2) {
                $start_year = trim($tahun_parts[0]);
                $end_year = trim($tahun_parts[1]);
                $start = $start_year . '-07-01';
                $end = $end_year . '-06-30';
            }
        }

        if ($type == 'reward') {
            $data = $this->Pelanggaran_model->get_rekap_reward_period($start, $end)->result();
        } else {
            $data = $this->Pelanggaran_model->get_rekap_pelanggaran_period($start, $end)->result();
        }

        $this->_response([
            'success' => true,
            'data' => $data
        ]);
    }

    public function get_riwayat_pelanggaran_reward()
    {
        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $type = $input['type'] ?? $this->input->get('type');
        $nim = $payload->username; // Gunakan username dari token (yaitu NIM)

        $this->load->model('Pelanggaran_model');

        $active_tahun = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
        $start = null;
        $end = null;
        if ($active_tahun) {
            $tahun_parts = explode('-', $active_tahun->tahun_ajaran);
            if (count($tahun_parts) == 1) {
                $tahun_parts = explode('/', $active_tahun->tahun_ajaran);
            }
            if (count($tahun_parts) >= 2) {
                $start_year = trim($tahun_parts[0]);
                $end_year = trim($tahun_parts[1]);
                $start = $start_year . '-07-01';
                $end = $end_year . '-06-30';
            }
        }

        if ($type == 'reward') {
            $raw_data = $this->Pelanggaran_model->get_reward_siswa_period($nim, $start, $end)->result();
            $data = [];
            foreach ($raw_data as $r) {
                $data[] = [
                    'nama_reward' => $r->reward_nama ?? 'Reward',
                    'keterangan' => !empty($r->keterangan) ? $r->keterangan : ('Dicatat oleh ' . ($r->guru_namalengkap ?? 'Sistem')),
                    'tanggal' => date('d M Y', strtotime($r->reward_tgl)),
                    'poin' => $r->reward_point,
                ];
            }
        } else {
            $raw_data = $this->Pelanggaran_model->get_pelanggaran_siswa_period($nim, $start, $end)->result();
            $data = [];
            foreach ($raw_data as $r) {
                $data[] = [
                    'nama_pelanggaran' => $r->pelanggaran_nama ?? 'Pelanggaran',
                    'keterangan' => !empty($r->keterangan) ? $r->keterangan : ('Dicatat oleh ' . ($r->guru_namalengkap ?? 'Sistem')),
                    'tanggal' => date('d M Y', strtotime($r->pelanggaran_tgl)),
                    'poin' => $r->pelanggaran_point,
                ];
            }
        }

        $this->_response([
            'success' => true,
            'data' => $data
        ]);
    }

    // ==========================================
    // API KO-KURIKULER (MOBILE NATIVE)
    // ==========================================

    public function get_kokurikuler_rombels()
    {
        $payload = $this->_check_token();
        if (!$this->_is_guru_or_admin($payload) && ($payload->level ?? '') != 'kepsek') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        $guru = $this->Guru_model->get_guru_by_nip($payload->username);
        $guru_id = is_array($guru) ? $guru['guru_id'] : ($guru ? $guru->guru_id : 0);

        $this->db->select('t.*, r.rombel_nama');
        $this->db->from('tbl_kokurikuler_tugas t');
        $this->db->join('tbl_rombel r', 't.rombel_id = r.rombel_id');
        if ($payload->level == 'guru') {
            $this->db->where('t.guru_id', $guru_id);
        }
        $this->db->where('r.tahun_id', $tahun_id);
        $this->db->order_by("CASE WHEN r.kelas = 'X' THEN 1 WHEN r.kelas = 'XI' THEN 2 WHEN r.kelas = 'XII' THEN 3 ELSE 4 END", 'ASC');
        $this->db->order_by('r.no_urut', 'ASC');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $assignments = $this->db->get()->result();

        $rombel_map = [];
        foreach ($assignments as $a) {
            if (!isset($rombel_map[$a->rombel_id])) {
                $rombel_map[$a->rombel_id] = [
                    'rombel_id' => $a->rombel_id,
                    'rombel_name' => $a->rombel_nama,
                    'is_coordinator' => false,
                    'is_facilitator' => false
                ];
            }
            if ($a->peran == 'koordinator')
                $rombel_map[$a->rombel_id]['is_coordinator'] = true;
            if ($a->peran == 'fasilitator')
                $rombel_map[$a->rombel_id]['is_facilitator'] = true;
        }

        $rombels = [];
        foreach ($rombel_map as $r_id => $info) {
            // Get coordinators
            $this->db->select('g.guru_namalengkap');
            $this->db->from('tbl_kokurikuler_tugas t');
            $this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
            $this->db->where(['t.rombel_id' => $r_id, 't.peran' => 'koordinator']);
            $coors = $this->db->get()->result_array();

            // Get facilitators
            $this->db->select('g.guru_namalengkap');
            $this->db->from('tbl_kokurikuler_tugas t');
            $this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
            $this->db->where(['t.rombel_id' => $r_id, 't.peran' => 'fasilitator']);
            $facs = $this->db->get()->result_array();

            $info['coordinators'] = array_column($coors, 'guru_namalengkap');
            $info['facilitators'] = array_column($facs, 'guru_namalengkap');
            $rombels[] = $info;
        }

        $this->_response(['success' => true, 'data' => $rombels]);
    }

    public function get_kokurikuler_presensi()
    {
        $payload = $this->_check_token();
        $rombel_id = $this->input->get('rombel_id');
        $pertemuan_ke = $this->input->get('pertemuan_ke');

        if (!$rombel_id || !$pertemuan_ke) {
            $this->_response(['success' => false, 'message' => 'Parameter tidak lengkap'], 400);
        }

        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'ASC');
        $students = $this->db->get('tbl_siswa')->result();

        $existing = $this->db->get_where('tbl_kokurikuler_absensi', [
            'rombel_id' => $rombel_id,
            'pertemuan_ke' => $pertemuan_ke
        ])->result();

        $attendance = [];
        foreach ($existing as $e) {
            $attendance[$e->siswa_nim] = $e->status;
        }

        foreach ($students as &$s) {
            $s->status = isset($attendance[$s->nim]) ? $attendance[$s->nim] : '';
        }

        $this->_response(['success' => true, 'data' => $students]);
    }

    public function save_kokurikuler_presensi()
    {
        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true) ?: $this->input->post();

        $rombel_id = $input['rombel_id'] ?? null;
        $pertemuan_ke = $input['pertemuan_ke'] ?? null;
        $tanggal = $input['tanggal'] ?? date('Y-m-d');
        $absensi = $input['absensi'] ?? []; // array [{nim: ..., status: ...}]

        if (!$rombel_id || !$pertemuan_ke || empty($absensi)) {
            $this->_response(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_nip($payload->username);
        $guru_id = is_array($guru) ? $guru['guru_id'] : ($guru ? $guru->guru_id : 1);

        foreach ($absensi as $a) {
            $nim = $a['nim'];
            $status = $a['status'];

            $exist = $this->db->get_where('tbl_kokurikuler_absensi', [
                'rombel_id' => $rombel_id,
                'siswa_nim' => $nim,
                'pertemuan_ke' => $pertemuan_ke
            ])->row();

            $data = [
                'guru_id' => $guru_id,
                'tanggal' => $tanggal,
                'status' => $status
            ];

            if ($exist) {
                $this->db->where('id', $exist->id);
                $this->db->update('tbl_kokurikuler_absensi', $data);
            } else {
                $data['rombel_id'] = $rombel_id;
                $data['siswa_nim'] = $nim;
                $data['pertemuan_ke'] = $pertemuan_ke;
                $this->db->insert('tbl_kokurikuler_absensi', $data);
            }
        }

        $this->_response(['success' => true, 'message' => 'Presensi berhasil disimpan']);
    }

    public function get_kokurikuler_jurnal()
    {
        $payload = $this->_check_token();
        $rombel_id = $this->input->get('rombel_id');
        if (!$rombel_id)
            $this->_response(['success' => false, 'message' => 'Missing rombel_id'], 400);

        $this->db->select('j.*, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_kokurikuler_jurnal j');
        $this->db->join('tbl_guru g', 'j.guru_nip = g.guru_nip', 'left');
        $this->db->where('j.rombel_id', $rombel_id);
        $this->db->order_by('j.pertemuan_ke', 'DESC');
        $jurnals = $this->db->get()->result();

        $this->_response(['success' => true, 'data' => $jurnals]);
    }

    public function save_kokurikuler_jurnal()
    {
        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true) ?: $this->input->post();

        $rombel_id = $input['rombel_id'] ?? null;
        $pertemuan_ke = $input['pertemuan_ke'] ?? null;
        $tanggal = $input['tanggal'] ?? date('Y-m-d');

        if (!$rombel_id || !$pertemuan_ke) {
            $this->_response(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        $exist = $this->db->get_where('tbl_kokurikuler_jurnal', [
            'rombel_id' => $rombel_id,
            'pertemuan_ke' => $pertemuan_ke
        ])->row();

        $data = [
            'tanggal' => $tanggal,
            'guru_nip' => $payload->username,
            'materi' => $input['materi'] ?? '',
            'kegiatan' => $input['kegiatan'] ?? '',
            'kendala' => $input['kendala'] ?? '',
            'solusi' => $input['solusi'] ?? ''
        ];

        if ($exist) {
            $this->db->where('id', $exist->id);
            $this->db->update('tbl_kokurikuler_jurnal', $data);
        } else {
            $data['rombel_id'] = $rombel_id;
            $data['pertemuan_ke'] = $pertemuan_ke;
            $this->db->insert('tbl_kokurikuler_jurnal', $data);
        }

        $this->_response(['success' => true, 'message' => 'Jurnal berhasil disimpan']);
    }

    public function get_kokurikuler_nilai()
    {
        $payload = $this->_check_token();
        $rombel_id = $this->input->get('rombel_id');

        if (!$rombel_id)
            $this->_response(['success' => false, 'message' => 'Missing rombel_id'], 400);

        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'ASC');
        $students = $this->db->get('tbl_siswa')->result();

        $existing = $this->db->get_where('tbl_kokurikuler_jurnal_mingguan', [
            'rombel_id' => $rombel_id,
            'tahun_id' => $tahun_id
        ])->result();

        $jurnal_mingguan = [];
        foreach ($existing as $e) {
            $jurnal_mingguan[$e->nim][$e->minggu_ke] = $e;
        }

        $hafalan_raw = $this->db->query("
            SELECT nim, COUNT(*) as tuntas_count
            FROM tbl_numerasi_hafalan
            WHERE tuntas = 1
            GROUP BY nim
        ")->result();
        $hafalan_status = [];
        foreach ($hafalan_raw as $h) {
            $hafalan_status[$h->nim] = $h->tuntas_count;
        }

        foreach ($students as &$s) {
            $s->jurnal_mingguan = isset($jurnal_mingguan[$s->nim]) ? $jurnal_mingguan[$s->nim] : new stdClass();
            $s->hafalan_tuntas = isset($hafalan_status[$s->nim]) ? $hafalan_status[$s->nim] : 0;
        }

        $this->_response(['success' => true, 'data' => $students]);
    }

    public function save_kokurikuler_nilai_mingguan()
    {
        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true) ?: $this->input->post();

        $nim = $input['nim'] ?? null;
        $rombel_id = $input['rombel_id'] ?? null;
        $minggu_ke = $input['minggu_ke'] ?? null;
        $type = $input['type'] ?? null; // 'literasi' or 'numerasi'
        $value = $input['value'] ?? 0;

        if (!$nim || !$rombel_id || !$minggu_ke || !$type) {
            $this->_response(['success' => false, 'message' => 'Parameter tidak lengkap'], 400);
        }

        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        $exist = $this->db->get_where('tbl_kokurikuler_jurnal_mingguan', [
            'nim' => $nim,
            'tahun_id' => $tahun_id,
            'minggu_ke' => $minggu_ke
        ])->row();

        if ($exist) {
            $this->db->where('id', $exist->id);
            $this->db->update('tbl_kokurikuler_jurnal_mingguan', [$type => $value]);
        } else {
            $this->db->insert('tbl_kokurikuler_jurnal_mingguan', [
                'nim' => $nim,
                'rombel_id' => $rombel_id,
                'tahun_id' => $tahun_id,
                'minggu_ke' => $minggu_ke,
                $type => $value
            ]);
        }

        $this->_response(['success' => true]);
    }

    public function get_kokurikuler_rekap()
    {
        $payload = $this->_check_token();
        $rombel_id = $this->input->get('rombel_id');

        if (!$rombel_id)
            $this->_response(['success' => false, 'message' => 'Missing rombel_id'], 400);

        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'ASC');
        $students_raw = $this->db->get('tbl_siswa')->result();

        $attendance_raw = $this->db->get_where('tbl_kokurikuler_absensi', ['rombel_id' => $rombel_id])->result();
        $attendance_map = [];
        foreach ($attendance_raw as $a) {
            if (!isset($attendance_map[$a->siswa_nim])) {
                $attendance_map[$a->siswa_nim] = [];
            }
            $attendance_map[$a->siswa_nim][$a->pertemuan_ke] = $a->status;
        }

        $students = [];
        foreach ($students_raw as $s) {
            $record = [
                'nim' => $s->nim,
                'nama' => $s->nama,
                'jenis_kelamin' => $s->jenis_kelamin,
                'absensi' => []
            ];
            for ($i = 1; $i <= 20; $i++) {
                $record['absensi'][$i] = isset($attendance_map[$s->nim][$i]) ? $attendance_map[$s->nim][$i] : '-';
            }
            $students[] = $record;
        }

        $this->_response(['success' => true, 'data' => $students]);
    }


    // ==========================================
    // PIKET JURNAL MOBILE APIS
    // ==========================================

    private function _get_kesiangan_ids()
    {
        $this->db->select('pelanggaran_id');
        $this->db->like('pelanggaran_nama', 'Terlambat');
        $this->db->or_like('pelanggaran_nama', 'Kesiangan');
        $res = $this->db->get('tbl_pelanggaran')->result();

        $ids = [];
        foreach ($res as $r) {
            $ids[] = $r->pelanggaran_id;
        }
        if (empty($ids)) {
            $ids = [53]; // Fallback
        }
        return $ids;
    }

    public function get_piket_data()
    {
        $payload = $this->_check_token();
        $tanggal_ini = date('Y-m-d');
        $kesiangan_ids = $this->_get_kesiangan_ids();

        // Jenis Kesiangan
        $this->db->where_in('pelanggaran_id', $kesiangan_ids);
        $this->db->where('status', 'aktif');
        $kesiangan_jenis = $this->db->get('tbl_pelanggaran')->result();

        // Siswa Kesiangan Hari Ini
        $this->db->select('tbl_pelanggaran_siswa.*, tbl_siswa.nama, tbl_rombel.rombel_nama');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_pelanggaran_siswa.nim', 'left');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
        $this->db->where('pelanggaran_tgl', $tanggal_ini);
        $this->db->where_in('tbl_pelanggaran_siswa.pelanggaran_id', $kesiangan_ids);
        $this->db->order_by('tbl_pelanggaran_siswa.id', 'DESC');
        $kesiangan_hari_ini = $this->db->get('tbl_pelanggaran_siswa')->result_array();

        // Rombel (for dropdown)
        // Ambil tahun ajaran aktif
        $tahun_aktif = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
        if ($tahun_aktif) {
            $this->db->where('tahun_id', $tahun_aktif->tahun_id);
        }
        $rombel = $this->db->get('tbl_rombel')->result();

        $this->_response([
            'success' => true,
            'data' => [
                'kesiangan_jenis' => $kesiangan_jenis,
                'kesiangan_hari_ini' => $kesiangan_hari_ini,
                'rombel' => $rombel
            ]
        ]);
    }

    public function get_siswa_by_rombel()
    {
        $payload = $this->_check_token();
        $rombel_id = $this->input->get('rombel_id');

        if (empty($rombel_id)) {
            $this->_response(['success' => false, 'message' => 'rombel_id is required'], 400);
        }

        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'ASC');
        $siswa = $this->db->get('tbl_siswa')->result();

        $this->_response([
            'success' => true,
            'data' => $siswa
        ]);
    }

    public function save_piket_kesiangan()
    {
        $payload = $this->_check_token();

        // Cek request method
        if ($this->input->method() !== 'post') {
            if ($this->input->method() === 'options') {
                $this->_response(['success' => true]);
            }
            $this->_response(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        // Parse JSON body
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $input = $this->input->post();
        }

        $nim = isset($input['nim']) ? $input['nim'] : null;
        $pelanggaran_id = isset($input['pelanggaran_id']) ? $input['pelanggaran_id'] : 53;

        if (empty($nim)) {
            $this->_response(['success' => false, 'message' => 'NIM wajib diisi']);
        }

        $tanggal = date('Y-m-d');

        // Cek duplicate
        $this->db->where('nim', $nim);
        $this->db->where('pelanggaran_id', $pelanggaran_id);
        $this->db->where('pelanggaran_tgl', $tanggal);
        $sudah = $this->db->count_all_results('tbl_pelanggaran_siswa');

        if ($sudah > 0) {
            $this->_response(['success' => false, 'message' => 'Siswa ini sudah dicatat kesiangan hari ini. Tidak boleh duplikat!']);
        }

        // Ambil info akademik aktif
        $tahun_aktif = $this->db->where('status', 'aktif')->get('tbl_tahunajaran')->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;
        $semester_id = 0; // standard based on Piket.php

        // Hitung point
        $this->db->where('nim', $nim);
        $this->db->where('pelanggaran_id', $pelanggaran_id);
        $jumlah_kesiangan = $this->db->count_all_results('tbl_pelanggaran_siswa');

        $pelanggaran_point = 0;
        $p = $this->db->get_where('tbl_pelanggaran', ['pelanggaran_id' => $pelanggaran_id])->row();
        if ($p) {
            if ($jumlah_kesiangan == 0) {
                $pelanggaran_point = $p->point_1;
            } else if ($jumlah_kesiangan == 1) {
                $pelanggaran_point = $p->point_2;
            } else {
                $pelanggaran_point = $p->point_3;
            }
        }

        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $data = [
            'nim' => $nim,
            'pelanggaran_tgl' => $tanggal,
            'pelanggaran_id' => $pelanggaran_id,
            'pelanggaran_point' => $pelanggaran_point,
            'guru_nip' => $payload->username,
            'semester_id' => $semester_id,
            'tahun_id' => $tahun_id,
            'keterangan' => 'Dari Aplikasi Mobile'
        ];
        if ($this->db->field_exists('semester', 'tbl_pelanggaran_siswa')) {
            $data['semester'] = get_semester_aktif($this);
        }

        if ($this->db->insert('tbl_pelanggaran_siswa', $data)) {
            // Get student info for response
            $siswa = $this->db->get_where('tbl_siswa', ['nim' => $nim])->row();
            $this->_response([
                'success' => true,
                'message' => 'Berhasil mencatat Kesiangan: ' . ($siswa ? $siswa->nama : $nim) . ' (' . $pelanggaran_point . ' Poin)',
                'data' => [
                    'nim' => $nim,
                    'nama' => $siswa ? $siswa->nama : '',
                    'poin' => $pelanggaran_point,
                    'waktu' => date('H:i:s')
                ]
            ]);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan catatan.']);
        }
    }

    public function get_jadwal_piket()
    {
        $payload = $this->_check_token();
        $this->load->model('Piket_model');
        $jadwal_grouped = $this->Piket_model->get_jadwal_grouped_by_hari();

        $this->_response([
            'success' => true,
            'data' => $jadwal_grouped
        ]);
    }

    public function get_user_by_nfc()
    {
        $payload = $this->_check_token();
        $uid = $this->input->get('uid');
        if (empty($uid)) {
            $this->_response(['success' => false, 'message' => 'UID kosong']);
        }

        // Cek Siswa
        $this->db->select('tbl_siswa.id_siswa, tbl_siswa.nama, tbl_siswa.nim, tbl_siswa.image, tbl_siswa.id_rombel, tbl_rombel.nama_rombel');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_rombel.id_rombel = tbl_siswa.id_rombel', 'left');
        $this->db->where('uid_nfc', $uid);
        $siswa = $this->db->get()->row_array();

        if ($siswa) {
            $siswa['role'] = 'siswa';
            $this->_response(['success' => true, 'data' => $siswa]);
        }

        // Cek Guru
        $this->db->select('id_guru, nama_guru, nip, foto');
        $this->db->from('tbl_guru');
        $this->db->where('uid_nfc', $uid);
        $guru = $this->db->get()->row_array();

        if ($guru) {
            $guru['role'] = 'guru';
            $this->_response(['success' => true, 'data' => $guru]);
        }

        $this->_response(['success' => false, 'message' => 'E-KTP belum terdaftar']);
    }

    public function register_nfc()
    {
        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true);

        $uid = isset($input['uid']) ? $input['uid'] : '';
        $role = isset($input['role']) ? $input['role'] : '';
        $id = isset($input['id']) ? $input['id'] : '';

        if (empty($uid) || empty($role) || empty($id)) {
            $this->_response(['success' => false, 'message' => 'Data tidak lengkap']);
        }

        // Pastikan UID belum dipakai orang lain
        $cek_siswa = $this->db->get_where('tbl_siswa', ['uid_nfc' => $uid])->num_rows();
        $cek_guru = $this->db->get_where('tbl_guru', ['uid_nfc' => $uid])->num_rows();

        if ($cek_siswa > 0 || $cek_guru > 0) {
            $this->_response(['success' => false, 'message' => 'E-KTP ini sudah terdaftar atas nama orang lain']);
        }

        if ($role === 'siswa') {
            $this->db->where('id_siswa', $id);
            $this->db->update('tbl_siswa', ['uid_nfc' => $uid]);
        } else if ($role === 'guru') {
            $this->db->where('id_guru', $id);
            $this->db->update('tbl_guru', ['uid_nfc' => $uid]);
        } else {
            $this->_response(['success' => false, 'message' => 'Role tidak valid']);
        }

        $this->_response(['success' => true, 'message' => 'E-KTP berhasil didaftarkan']);
    }

    // ==========================================
    // KUIS MOBILE (NATIVE)
    // ==========================================

    public function get_kerjakan_kuis()
    {
        $payload = $this->_check_token();
        if ($payload->level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Hanya siswa yang bisa mengerjakan kuis'], 403);
        }

        $kuis_id = $this->input->get('kuis_id');
        $nim = $payload->id;

        $this->load->model('Kuis_model');
        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        if (!$kuis) {
            $this->_response(['success' => false, 'message' => 'Kuis tidak ditemukan'], 404);
        }

        if (!$this->Kuis_model->siswa_can_access_kuis($kuis, $nim)) {
            $this->_response(['success' => false, 'message' => 'Kuis susulan ini hanya untuk siswa yang belum mengikuti ujian utama.'], 403);
        }

        $status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
        $status_value = $status ? strtolower(trim((string) $status->status)) : '';
        if ($status_value == 'selesai') {
            $this->_response(['success' => false, 'message' => 'Anda sudah mengerjakan kuis ini.'], 403);
        }
        if ($status_value == 'diskualifikasi') {
            $this->_response(['success' => false, 'message' => 'Akses kuis dikunci karena Anda terdiskualifikasi. Minta guru untuk reset/izinkan ulang.'], 403);
        }

        $soal = $this->Kuis_model->get_soal_by_kuis($kuis_id);

        $limit_soal = isset($kuis->limit_soal) ? (int) $kuis->limit_soal : 0;
        $saved_order = null;

        if ($status && !empty($status->soal_terpilih)) {
            $saved_order = json_decode($status->soal_terpilih, true);
        }

        if (!is_array($saved_order) || empty($saved_order)) {
            shuffle($soal);
            if ($limit_soal > 0 && count($soal) > $limit_soal) {
                $soal = array_slice($soal, 0, $limit_soal);
            }
            $saved_order = array_map(function ($s) {
                return (int) $s->id; }, $soal);
        } else {
            // Filter soal to only include those in saved_order
            $filtered_soal = [];
            foreach ($soal as $s) {
                if (in_array((int) $s->id, $saved_order)) {
                    $filtered_soal[] = $s;
                }
            }
            $soal = $filtered_soal;

            $order_map = array_flip($saved_order);
            usort($soal, function ($a, $b) use ($order_map) {
                return ($order_map[(int) $a->id] ?? 99999) <=> ($order_map[(int) $b->id] ?? 99999);
            });
        }

        if (!$status) {
            $this->db->insert('tbl_kuis_hasil', [
                'kuis_id' => $kuis_id,
                'siswa_nim' => $nim,
                'status' => 'proses',
                'soal_terpilih' => json_encode($saved_order),
                'waktu_mulai' => date('Y-m-d H:i:s')
            ]);
            $status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
        } elseif (empty($status->soal_terpilih)) {
            $this->db->where('id', $status->id)->update('tbl_kuis_hasil', ['soal_terpilih' => json_encode($saved_order)]);
            $status->soal_terpilih = json_encode($saved_order);
        }

        // Prepare opsi list with random_opsi check
        foreach ($soal as &$s) {
            $opsi_list = [];
            foreach (['A', 'B', 'C', 'D', 'E'] as $o) {
                $k = 'opsi_' . strtolower($o);
                $k_foto = $k . '_foto';
                if (!empty($s->{$k})) {
                    $opsi = ['key' => $o, 'text' => $s->{$k}];
                    if (!empty($s->{$k_foto})) {
                        $opsi['foto'] = $s->{$k_foto};
                    }
                    $opsi_list[] = $opsi;
                }
            }
            if (!empty($kuis->random_opsi)) {
                shuffle($opsi_list);
            }
            $s->opsi_list = $opsi_list;
        }

        $started_at = $status && !empty($status->waktu_mulai) ? strtotime($status->waktu_mulai) : time();
        $elapsed_seconds = max(0, time() - $started_at);
        $total_seconds = ((int) $kuis->durasi_menit) * 60;
        $remaining_seconds = max(0, $total_seconds - $elapsed_seconds);

        $this->_response([
            'success' => true,
            'data' => [
                'kuis' => $kuis,
                'soal' => $soal,
                'hasil' => $status,
                'remaining_seconds' => $remaining_seconds
            ]
        ]);
    }

    public function autosave_kuis_mobile()
    {
        $payload = $this->_check_token();
        $input = json_decode($this->input->raw_input_stream, true) ?: [];
        $kuis_id = isset($input['kuis_id']) ? $input['kuis_id'] : $this->input->post('kuis_id');
        $jawaban = isset($input['jawaban']) ? (is_array($input['jawaban']) ? json_encode($input['jawaban']) : $input['jawaban']) : $this->input->post('jawaban');

        $nim = $payload->id;
        $this->load->model('Kuis_model');
        $status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);

        if ($status && $status->status != 'selesai' && $status->status != 'diskualifikasi') {
            $this->db->where('id', $status->id)->update('tbl_kuis_hasil', [
                'jawaban_json' => $jawaban
            ]);
            $this->_response(['success' => true]);
        } else {
            $this->_response(['success' => false, 'message' => 'Status kuis tidak valid untuk disave.']);
        }
    }

    public function diskualifikasi_kuis_mobile()
    {
        $payload = $this->_check_token();
        $input = json_decode($this->input->raw_input_stream, true) ?: [];
        $kuis_id = isset($input['kuis_id']) ? $input['kuis_id'] : $this->input->post('kuis_id');
        $nim = $payload->id;

        $this->load->model('Kuis_model');
        $status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
        if ($status && $status->status != 'selesai') {
            $this->db->where('id', $status->id)->update('tbl_kuis_hasil', [
                'status' => 'diskualifikasi',
                'skor' => 0,
                'waktu_selesai' => date('Y-m-d H:i:s')
            ]);
            $this->_response(['success' => true, 'message' => 'Anda telah didiskualifikasi.']);
        } else {
            $this->_response(['success' => false]);
        }
    }

    public function submit_kuis_mobile()
    {
        $payload = $this->_check_token();
        $input = json_decode($this->input->raw_input_stream, true) ?: [];
        $kuis_id = isset($input['kuis_id']) ? $input['kuis_id'] : $this->input->post('kuis_id');
        $jawaban_json = isset($input['jawaban']) ? (is_array($input['jawaban']) ? json_encode($input['jawaban']) : $input['jawaban']) : $this->input->post('jawaban');
        $jawaban = json_decode($jawaban_json, true) ?: [];
        $nim = $payload->id;

        $this->load->model('Kuis_model');
        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        $current_status = $this->Kuis_model->check_siswa_quiz_status($kuis_id, $nim);
        $current_status_value = $current_status ? strtolower(trim((string) $current_status->status)) : '';

        if ($current_status_value == 'diskualifikasi') {
            $this->_response(['success' => false, 'message' => 'Akses kuis dikunci. Minta guru untuk reset/izinkan ulang.'], 403);
        }
        if ($current_status_value == 'selesai') {
            $this->_response(['success' => false, 'message' => 'Kuis sudah disubmit sebelumnya.'], 403);
        }

        $soal = $this->Kuis_model->get_soal_by_kuis($kuis_id);
        $skor_dapat = 0;
        $total_bobot = 0;

        if ($soal) {
            foreach ($soal as $s) {
                $user_ans = $jawaban[$s->id] ?? null;
                $bobot = isset($s->bobot) ? floatval($s->bobot) : 1;
                $total_bobot += $bobot;
                $point = 0;

                if ($user_ans !== null) {
                    if ($s->tipe_soal == 'pilihan_ganda') {
                        if (strtoupper(trim((string)$user_ans)) === strtoupper(trim((string)$s->jawaban_benar)))
                            $point = $bobot;
                    } elseif ($s->tipe_soal == 'ceklis') {
                        if (is_array($user_ans)) {
                            $kunci_arr = array_map('trim', explode(',', strtoupper($s->jawaban_benar)));
                            $kunci_arr = array_filter($kunci_arr);
                            $jumlah_kunci = count($kunci_arr);
                            $point_per_ceklis = $jumlah_kunci > 0 ? $bobot / $jumlah_kunci : 0;

                            $ceklis_benar = 0;
                            $ceklis_salah = 0;
                            foreach ($user_ans as $ua) {
                                if (in_array(strtoupper(trim($ua)), $kunci_arr)) {
                                    $ceklis_benar++;
                                } else {
                                    $ceklis_salah++;
                                }
                            }
                            $raw_point = ($ceklis_benar - $ceklis_salah) * $point_per_ceklis;
                            $point = max(0, round($raw_point, 2));
                        }
                    } elseif ($s->tipe_soal == 'menjodohkan') {
                        if (is_array($user_ans)) {
                            $kunci_pairs = [];
                            $lines = array_map('trim', explode("\n", $s->jawaban_benar));
                            foreach ($lines as $line) {
                                $parts = array_map('trim', explode("=", $line));
                                if (count($parts) == 2) {
                                    $kunci_pairs[strtoupper($parts[0])] = strtoupper($parts[1]);
                                }
                            }
                            $jumlah_pasangan = count($kunci_pairs);
                            $point_per_pasangan = $jumlah_pasangan > 0 ? $bobot / $jumlah_pasangan : 0;

                            $pasangan_benar = 0;
                            foreach ($user_ans as $ua_key => $ua_val) {
                                $k = strtoupper(trim($ua_key));
                                $v = strtoupper(trim($ua_val));
                                if (isset($kunci_pairs[$k]) && $kunci_pairs[$k] == $v) {
                                    $pasangan_benar++;
                                }
                            }
                            $point = round($pasangan_benar * $point_per_pasangan, 2);
                        }
                    } elseif ($s->tipe_soal == 'isian_singkat') {
                        $kunci_arr = array_map(function ($val) {
                            return strtolower(trim($val));
                        }, explode('||', $s->jawaban_benar));

                        if (in_array(strtolower(trim((string) $user_ans)), $kunci_arr)) {
                            $point = $bobot;
                        }
                    } elseif ($s->tipe_soal == 'essay') {
                        $point = 0; // Essay dinilai manual
                    }
                }
                $skor_dapat += $point;
            }
        }

        $skor_akhir = ($total_bobot > 0) ? round(($skor_dapat / $total_bobot) * 100, 2) : 0;

        $this->db->db_debug = FALSE;

        if ($current_status) {
            $success = $this->db->where('id', $current_status->id)->update('tbl_kuis_hasil', [
                'jawaban_json' => $jawaban_json,
                'status' => 'selesai',
                'skor' => $skor_akhir,
                'waktu_selesai' => date('Y-m-d H:i:s')
            ]);
        } else {
            $success = $this->db->insert('tbl_kuis_hasil', [
                'kuis_id' => $kuis_id,
                'siswa_nim' => $nim,
                'jawaban_json' => $jawaban_json,
                'status' => 'selesai',
                'skor' => $skor_akhir,
                'waktu_mulai' => date('Y-m-d H:i:s'),
                'waktu_selesai' => date('Y-m-d H:i:s')
            ]);
        }

        if (!$success) {
            $error = $this->db->error();
            $debug_info = [
                'input' => $input,
                'post' => $_POST,
                'raw' => $this->input->raw_input_stream,
                'kuis_id' => $kuis_id,
            ];
            $this->_response([
                'success' => false,
                'message' => 'DB Error: ' . $error['message'] . ' | Debug: ' . json_encode($debug_info),
            ], 500);
        }

        $this->db->db_debug = TRUE; // restore
        $this->_response(['success' => true, 'message' => 'Kuis berhasil disubmit.', 'skor' => $skor_akhir]);
    }

    public function get_nilai_siswa()
    {
        if ($this->input->method() === 'options')
            $this->_response(['success' => true]);

        $payload = $this->_check_token();
        $nim = $payload->username;
        $level = $payload->level;

        if ($level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Hanya siswa yang dapat mengakses fitur ini'], 403);
        }

        $siswa = $this->db->where('nim', $nim)->get('tbl_siswa')->row();
        if (!$siswa) {
            $this->_response(['success' => false, 'message' => 'Siswa tidak ditemukan'], 404);
        }

        $this->load->model('Nilai_mapel_model');
        $nilai = $this->Nilai_mapel_model->get_subject_grades_by_siswa($nim, $siswa->rombel_id);

        $this->_response(['success' => true, 'data' => $nilai]);
    }

    public function get_ppp_siswa()
    {
        if ($this->input->method() === 'options')
            $this->_response(['success' => true]);

        $payload = $this->_check_token();
        $nim = $payload->username;
        $level = $payload->level;

        if ($level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Hanya siswa yang dapat mengakses fitur ini'], 403);
        }

        $this->db->select('*');
        $this->db->from('tbl_absensi_ppp');
        $this->db->where('siswa_nim', $nim);
        $this->db->order_by('tanggal', 'DESC');
        $history = $this->db->get()->result_array();

        $this->_response(['success' => true, 'data' => $history]);
    }

    public function get_7kahi_history()
    {
        if ($this->input->method() === 'options')
            $this->_response(['success' => true]);
        $payload = $this->_check_token();
        $this->load->model('Jurnal_harian_model');
        $data = $this->Jurnal_harian_model->get_jurnal_siswa_detailed($payload->id);
        $this->_response(['success' => true, 'data' => $data]);
    }

    public function check_7kahi_today()
    {
        if ($this->input->method() === 'options')
            $this->_response(['success' => true]);
        $payload = $this->_check_token();
        $this->load->model('Jurnal_harian_model');
        $today = date('Y-m-d');
        $is_filled = $this->Jurnal_harian_model->check_duplicate($payload->id, $today);
        $this->_response(['success' => true, 'is_filled' => $is_filled]);
    }

    public function submit_7kahi()
    {
        if ($this->input->method() === 'options')
            $this->_response(['success' => true]);
        $payload = $this->_check_token();
        $input = json_decode(file_get_contents('php://input'), true) ?: [];

        $this->load->model('Jurnal_harian_model');
        $today = date('Y-m-d');

        if ($this->Jurnal_harian_model->check_duplicate($payload->id, $today)) {
            $this->_response(['success' => false, 'message' => 'Anda sudah mengisi Jurnal 7KAHI hari ini.']);
        }

        $data = [
            'user_id' => $payload->id,
            'tanggal' => $today,
            'kebiasaan_1' => !empty($input['kebiasaan_1']) ? 1 : 0,
            'kebiasaan_2' => !empty($input['kebiasaan_2']) ? 1 : 0,
            'kebiasaan_3' => !empty($input['kebiasaan_3']) ? 1 : 0,
            'kebiasaan_4' => !empty($input['kebiasaan_4']) ? 1 : 0,
            'kebiasaan_5' => !empty($input['kebiasaan_5']) ? 1 : 0,
            'kebiasaan_6' => !empty($input['kebiasaan_6']) ? 1 : 0,
            'kebiasaan_7' => !empty($input['kebiasaan_7']) ? 1 : 0,
            'catatan_refleksi' => $input['catatan_refleksi'] ?? ''
        ];

        if ($this->Jurnal_harian_model->insert($data)) {
            $this->_response(['success' => true, 'message' => 'Berhasil menyimpan jurnal']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan jurnal']);
        }
    }

    public function get_ekskul_list()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();

        // Create table automatically if not exists on remote server
        $sql = "CREATE TABLE IF NOT EXISTS tbl_siswa_ekskul (
          id INT AUTO_INCREMENT PRIMARY KEY,
          nim VARCHAR(15) NOT NULL,
          ekskul_id INT NOT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          UNIQUE KEY unique_siswa_ekskul (nim, ekskul_id)
        )";
        $this->db->query($sql);

        // status = 1 (Aktif)
        $this->db->select('ekskul_id, ekskul_nama, ekskul_ket, ekskul_jadwal, logo');
        $this->db->where('ekskul_status', '1');
        $query = $this->db->get('tbl_ekskul');

        $this->_response(['success' => true, 'data' => $query->result()]);
    }

    public function get_my_ekskul()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $nim = $payload->username;

        // Create table automatically if not exists on remote server
        $sql = "CREATE TABLE IF NOT EXISTS tbl_siswa_ekskul (
          id INT AUTO_INCREMENT PRIMARY KEY,
          nim VARCHAR(15) NOT NULL,
          ekskul_id INT NOT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          UNIQUE KEY unique_siswa_ekskul (nim, ekskul_id)
        )";
        $this->db->query($sql);

        $this->db->select('e.ekskul_id, e.ekskul_nama, e.ekskul_ket, e.ekskul_jadwal, e.logo');
        $this->db->from('tbl_siswa_ekskul se');
        $this->db->join('tbl_ekskul e', 'se.ekskul_id = e.ekskul_id');
        $this->db->where('se.nim', $nim);
        $query = $this->db->get();

        $this->_response(['success' => true, 'data' => $query->result()]);
    }

    public function daftar_ekskul()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $nim = $payload->username;
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['ekskul_ids']) || !is_array($input['ekskul_ids'])) {
            $this->_response(['success' => false, 'message' => 'Data tidak valid']);
        }

        $ekskul_ids = $input['ekskul_ids'];

        if (count($ekskul_ids) > 3) {
            $this->_response(['success' => false, 'message' => 'Maksimal memilih 3 ekstrakurikuler']);
        }

        $this->db->trans_start();

        // Hapus pilihan sebelumnya
        $this->db->where('nim', $nim);
        $this->db->delete('tbl_siswa_ekskul');

        // Insert pilihan baru
        if (!empty($ekskul_ids)) {
            $data_insert = [];
            foreach ($ekskul_ids as $eid) {
                $data_insert[] = [
                    'nim' => $nim,
                    'ekskul_id' => $eid
                ];
            }
            $this->db->insert_batch('tbl_siswa_ekskul', $data_insert);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan pilihan ekstrakurikuler']);
        } else {
            $this->_response(['success' => true, 'message' => 'Berhasil menyimpan pilihan ekstrakurikuler']);
        }
    }

    public function get_riwayat_ekskul()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $nim = $payload->username;

        $this->db->select('a.*, e.ekskul_nama');
        $this->db->from('tbl_absen_ekskul a');
        $this->db->join('tbl_ekskul e', 'a.ekskul_id = e.ekskul_id', 'left');
        $this->db->where('a.nim', $nim);
        $this->db->order_by('a.tanggal', 'DESC');
        $this->db->order_by('a.waktu_absen', 'DESC');
        $query = $this->db->get();

        $this->_response(['success' => true, 'data' => $query->result()]);
    }

    public function get_riwayat_izin()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $nim = $payload->username;

        // Auto-create table
        $sql = "CREATE TABLE IF NOT EXISTS tbl_pengajuan_izin (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nim VARCHAR(15) NOT NULL,
            jenis VARCHAR(20) NOT NULL,
            tanggal_mulai DATE NOT NULL,
            tanggal_selesai DATE NOT NULL,
            alasan TEXT NOT NULL,
            foto_bukti VARCHAR(255) NULL,
            status ENUM('pending', 'disetujui', 'ditolak') DEFAULT 'pending',
            catatan_approval TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $this->db->query($sql);

        $this->db->select('*');
        $this->db->from('tbl_pengajuan_izin');
        $this->db->where('nim', $nim);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();

        $this->_response(['success' => true, 'data' => $query->result()]);
    }

    public function ajukan_izin()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $nim = $payload->username;

        $jenis = $this->input->post('jenis');
        $tanggal_mulai = $this->input->post('tanggal_mulai');
        $tanggal_selesai = $this->input->post('tanggal_selesai');
        $alasan = $this->input->post('alasan');

        if (!$jenis || !$tanggal_mulai || !$tanggal_selesai || !$alasan) {
            $this->_response(['success' => false, 'message' => 'Lengkapi form pengajuan'], 400);
        }

        $foto_bukti = null;
        if (!empty($_FILES['foto_bukti']['name'])) {
            $upload_path = './assets/bukti_izin/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }

            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = $nim . '_' . time();

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto_bukti')) {
                $upload_data = $this->upload->data();
                $foto_bukti = $upload_data['file_name'];
            } else {
                $this->_response(['success' => false, 'message' => $this->upload->display_errors('', '')], 400);
            }
        }

        // Auto-create table just in case
        $sql = "CREATE TABLE IF NOT EXISTS tbl_pengajuan_izin (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nim VARCHAR(15) NOT NULL,
            jenis VARCHAR(20) NOT NULL,
            tanggal_mulai DATE NOT NULL,
            tanggal_selesai DATE NOT NULL,
            alasan TEXT NOT NULL,
            foto_bukti VARCHAR(255) NULL,
            status ENUM('pending', 'disetujui', 'ditolak') DEFAULT 'pending',
            catatan_approval TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $this->db->query($sql);

        $data = [
            'nim' => $nim,
            'jenis' => $jenis,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'alasan' => $alasan,
            'foto_bukti' => $foto_bukti,
            'status' => 'pending'
        ];

        if ($this->db->insert('tbl_pengajuan_izin', $data)) {
            $this->_response(['success' => true, 'message' => 'Pengajuan berhasil dikirim']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan pengajuan']);
        }
    }

    public function get_profile()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        if ($level === 'siswa') {
            $this->load->model('Siswa_model');
            $data = $this->Siswa_model->get_siswa_by_nim($username);
        } else {
            $this->load->model('Guru_model');
            $data = $this->Guru_model->get_guru_by_nip($username);
        }

        if ($data) {
            $this->load->model('Sekolah_model');
            $sekolah = $this->Sekolah_model->get_sekolah_data()->row();

            $this->_response(['success' => true, 'data' => $data, 'sekolah' => $sekolah]);
        } else {
            $this->_response(['success' => false, 'message' => 'Data tidak ditemukan']);
        }
    }

    public function update_profile()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $payload = $this->_check_token();
        $username = $payload->username;
        $level = $payload->level;

        $input = json_decode(file_get_contents('php://input'), true);

        if ($level === 'siswa') {
            $allowed_fields = ['tempat_lahir', 'tgl_lahir', 'alamat_lengkap', 'no_hp_ortu'];
            $data_update = [];
            foreach ($allowed_fields as $field) {
                if (isset($input[$field])) {
                    $data_update[$field] = $input[$field];
                }
            }

            $this->load->model('Siswa_model');
            if ($this->Siswa_model->update_siswa($username, $data_update)) {
                $this->_response(['success' => true, 'message' => 'Profil berhasil diperbarui']);
            } else {
                $this->_response(['success' => false, 'message' => 'Gagal memperbarui profil']);
            }
        } elseif (in_array($level, ['guru', 'admin', 'administrator'])) {
            $allowed_fields = ['guru_namalengkap', 'guru_nohp', 'guru_email', 'guru_jk', 'guru_mapel', 'guru_tgl_lahir', 'guru_alamat'];
            $data_update = [];
            foreach ($allowed_fields as $field) {
                if (isset($input[$field])) {
                    $data_update[$field] = $input[$field];
                }
            }
            // Support alias keys from frontend / flutter
            if (isset($input['nama'])) $data_update['guru_namalengkap'] = $input['nama'];
            if (isset($input['no_hp'])) $data_update['guru_nohp'] = $input['no_hp'];
            if (isset($input['email'])) $data_update['guru_email'] = $input['email'];
            if (isset($input['jenis_kelamin'])) $data_update['guru_jk'] = $input['jenis_kelamin'];
            if (isset($input['mapel'])) $data_update['guru_mapel'] = $input['mapel'];
            if (isset($input['tgl_lahir'])) $data_update['guru_tgl_lahir'] = $input['tgl_lahir'];
            if (isset($input['alamat'])) $data_update['guru_alamat'] = $input['alamat'];

            $this->load->model('Guru_model');
            if ($this->Guru_model->update_guru_profile($username, $data_update)) {
                $this->_response(['success' => true, 'message' => 'Profil guru berhasil diperbarui']);
            } else {
                $this->_response(['success' => false, 'message' => 'Gagal memperbarui profil guru']);
            }
        } else {
            $this->_response(['success' => false, 'message' => 'Update profil belum didukung untuk level ini']);
        }
    }

    public function get_berita()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $limit = (int)($this->input->get('limit') ?: 10);
        $kategori = $this->input->get('kategori');
        $q = $this->input->get('q');

        $this->db->where('status', 'publish');
        if (!empty($kategori) && $kategori !== 'Semua') {
            $this->db->where('kategori', $kategori);
        }
        if (!empty($q)) {
            $this->db->group_start();
            $this->db->like('judul', $q);
            $this->db->or_like('ringkasan', $q);
            $this->db->or_like('isi', $q);
            $this->db->group_end();
        }
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit);
        $berita = $this->db->get('tbl_web_berita')->result_array();

        foreach ($berita as &$b) {
            if (!empty($b['gambar'])) {
                if (!preg_match('/^https?:\/\//i', $b['gambar'])) {
                    $b['gambar_url'] = 'https://sman4-tsm.sch.id/' . ltrim($b['gambar'], '/');
                } else {
                    $b['gambar_url'] = $b['gambar'];
                }
            } else {
                $b['gambar_url'] = 'https://sman4-tsm.sch.id/assets/web/berita1.jpg';
            }
        }

        $this->_response([
            'success' => true,
            'data' => $berita
        ]);
    }

    public function get_berita_detail()
    {
        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }

        $id = $this->input->get('id');
        $slug = $this->input->get('slug');

        if ($id) {
            $this->db->where('id', $id);
        } else if ($slug) {
            $this->db->where('slug', $slug);
        } else {
            $this->_response(['success' => false, 'message' => 'Parameter id atau slug dibutuhkan'], 400);
            return;
        }

        $berita = $this->db->get('tbl_web_berita')->row_array();
        if (!$berita) {
            $this->_response(['success' => false, 'message' => 'Berita tidak ditemukan'], 404);
            return;
        }

        $this->db->set('dibaca', 'dibaca + 1', FALSE);
        $this->db->where('id', $berita['id']);
        $this->db->update('tbl_web_berita');

        if (!empty($berita['gambar'])) {
            if (!preg_match('/^https?:\/\//i', $berita['gambar'])) {
                $berita['gambar_url'] = 'https://sman4-tsm.sch.id/' . ltrim($berita['gambar'], '/');
            } else {
                $berita['gambar_url'] = $berita['gambar'];
            }
        } else {
            $berita['gambar_url'] = 'https://sman4-tsm.sch.id/assets/web/berita1.jpg';
        }

        $this->_response([
            'success' => true,
            'data' => $berita
        ]);
    }
}
