<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->model('Sekolah_model');
        
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'superadmin', 'admin'])) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak');
        }
    }

    public function index()
    {
        $data['title'] = 'Pusat Konfigurasi & Pengaturan ERP';
        
        // Active Tab from query param (sekolah | role | menu | halaman)
        $data['active_tab'] = $this->input->get('tab', TRUE) ?: 'sekolah';

        // 1. Data Sekolah & Identitas Lembaga
        $data['sekolah'] = $this->Sekolah_model->get_sekolah_data()->row();
        if (!$data['sekolah']) {
            $default = $this->Sekolah_model->get_sekolah_data_default();
            $this->db->insert('tbl_sekolah', $default);
            $data['sekolah'] = $this->Sekolah_model->get_sekolah_data()->row();
        }

        // 2. Data Role & Hak Akses
        $this->db->order_by('hak_id', 'ASC');
        $data['hak_akses'] = $this->db->get('tbl_hakakases')->result();

        // User stats by Level
        $this->db->select('level, COUNT(*) as total');
        $this->db->group_by('level');
        $data['user_level_counts'] = $this->db->get('users')->result();

        // User count summary
        $data['total_users'] = $this->db->count_all('users');
        $data['total_guru'] = $this->db->get_where('users', ['level' => 'guru'])->num_rows();
        $data['total_siswa'] = $this->db->get_where('users', ['level' => 'siswa'])->num_rows();

        // Role khusus count from tbl_role_akses
        $this->db->select('role, COUNT(*) as total');
        $this->db->group_by('role');
        $data['role_assigned_counts'] = $this->db->get('tbl_role_akses')->result();

        // Available standard system roles
        $available_roles = [
            'administrator', 'superadmin', 'admin', 'guru', 'operator', 
            'kasir', 'siswa', 'orangtua', 'walikelas', 'bk', 'kepsek', 'wakasek'
        ];

        foreach ($data['hak_akses'] as $hak) {
            $hak_val = strtolower(str_replace([' ', '/'], '_', $hak->hak_nama));
            // Map strictly to match head.php and list_pengguna_guru.php
            if ($hak_val == 'guru') $hak_val = 'guru'; // Keep as guru for tbl_menu
            if ($hak_val == 'bp_bk') $hak_val = 'bk';
            if ($hak_val == 'kepala_sekolah') $hak_val = 'kepsek';

            if (!in_array($hak_val, $available_roles)) {
                $available_roles[] = $hak_val;
            }
        }
        $data['available_roles'] = $available_roles;

        // 3. Data Menu & Submenu Navigasi
        $this->_ensure_menu_user_access_columns();
        if (is_file(APPPATH . 'libraries/Sarpras_access.php') && is_file(APPPATH . 'config/sarpras.php')) {
            $this->load->library('Sarpras_access');
            if (method_exists($this->sarpras_access, 'ensure_menu_registered')) {
                $this->sarpras_access->ensure_menu_registered();
            }
        }
        $this->db->order_by('urutan', 'ASC');
        $data['menus'] = $this->db->get('tbl_menu')->result();
        
        $this->db->select('tbl_submenu.*, tbl_menu.title as menu_title');
        $this->db->from('tbl_submenu');
        $this->db->join('tbl_menu', 'tbl_menu.id = tbl_submenu.menu_id', 'left');
        $this->db->order_by('tbl_submenu.menu_id', 'ASC');
        $this->db->order_by('tbl_submenu.urutan', 'ASC');
        $data['submenus'] = $this->db->get()->result();

        // Daftar akun perorangan (staf/guru/pengelola) untuk pilihan hak akses menu individual
        $user_fields = $this->db->list_fields('users');
        $has_user_nama = in_array('nama', $user_fields, true);
        $nama_expr = $has_user_nama
            ? "COALESCE(NULLIF(TRIM(g.guru_namalengkap), ''), NULLIF(TRIM(u.nama), ''), u.username)"
            : "COALESCE(NULLIF(TRIM(g.guru_namalengkap), ''), u.username)";

        $this->db->select("u.id, u.username, u.level, {$nama_expr} AS display_name", false);
        $this->db->from('users u');
        $this->db->join('tbl_guru g', 'g.guru_nip = u.username', 'left');
        $this->db->where("LOWER(COALESCE(u.level, '')) NOT IN ('siswa', 'orangtua', 'ortu', 'wali')", null, false);
        $this->db->order_by('display_name', 'ASC');
        $data['akun_list'] = $this->db->get()->result();

        $akun_map = [];
        foreach ($data['akun_list'] as $ak) {
            $akun_map[(int) $ak->id] = $ak;
        }
        $data['akun_map'] = $akun_map;

        // 4. Data Tahun Ajaran
        $this->db->order_by('tahun_id', 'DESC');
        $data['tahun_ajaran'] = $this->db->get('tbl_tahunajaran')->result();

        // Active Tahun Ajaran
        $active_ta = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $data['active_ta'] = $active_ta ? $active_ta->tahun_ajaran : '-';

        // 5. System Health & Environment Info
        $mem_usage = memory_get_usage(true);
        $mem_formatted = ($mem_usage > 1048576) 
            ? round($mem_usage / 1048576, 2) . ' MB' 
            : round($mem_usage / 1024, 2) . ' KB';

        $server_software = $_SERVER['SERVER_SOFTWARE'] ?? '';
        $http_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        if (strpos($http_host, '.test') !== false || isset($_SERVER['HERD_HOME'])) {
            $web_server = 'Laravel Herd (' . (explode('/', $server_software)[0] ?: 'Nginx') . ')';
        } elseif (strpos($server_software, 'Apache') !== false) {
            $web_server = 'Apache Web Server';
        } elseif (strpos($server_software, 'nginx') !== false) {
            $web_server = 'Nginx Web Server';
        } else {
            $web_server = $server_software ?: 'Web Server';
        }

        $exts = ['curl', 'mbstring', 'mysqli', 'openssl', 'gd', 'zip', 'fileinfo'];
        $ext_status = [];
        foreach ($exts as $ext) {
            $ext_status[$ext] = extension_loaded($ext);
        }

        $os_name = php_uname('s') . ' ' . php_uname('r') . ' (' . php_uname('m') . ')';

        $data['system_info'] = [
            'php_version'        => PHP_VERSION,
            'php_sapi'           => php_sapi_name(),
            'ci_version'         => CI_VERSION,
            'web_server'         => $web_server,
            'server_host'        => $http_host,
            'server_ip'          => $_SERVER['SERVER_ADDR'] ?? (gethostbyname(gethostname()) ?: '127.0.0.1'),
            'server_os'          => $os_name,
            'db_host'            => $this->db->hostname ?: 'localhost',
            'db_name'            => $this->db->database,
            'db_driver'          => $this->db->dbdriver,
            'mysql_version'      => $this->db->version(),
            'timezone'           => date_default_timezone_get(),
            'memory_usage'       => $mem_formatted,
            'memory_limit'       => ini_get('memory_limit'),
            'upload_max_filesize'=> ini_get('upload_max_filesize'),
            'post_max_size'      => ini_get('post_max_size'),
            'max_execution_time' => ini_get('max_execution_time') . ' detik',
            'extensions'         => $ext_status
        ];

        // Header context
        $data['level'] = $this->session->userdata('level');
        $data['is_walikelas'] = $this->session->userdata('is_walikelas') ?? false;

        // 6. Data Riwayat WhatsApp Terkirim
        if (file_exists(APPPATH . 'helpers/wa_helper.php')) {
            $this->load->helper('wa');
        }
        if (function_exists('ensure_tbl_wa_history')) {
            ensure_tbl_wa_history($this);
        } else {
            $this->_ensure_tbl_wa_history_fallback();
        }

        if ($this->db->table_exists('tbl_wa_history')) {
            $data['wa_history'] = $this->db->order_by('created_at', 'DESC')->limit(100)->get('tbl_wa_history')->result();
            $data['wa_total_sukses'] = $this->db->where('status', 'sukses')->count_all_results('tbl_wa_history');
            $data['wa_total_gagal'] = $this->db->where('status', 'gagal')->count_all_results('tbl_wa_history');
            $data['wa_total_all'] = $this->db->count_all_results('tbl_wa_history');
        } else {
            $data['wa_history'] = [];
            $data['wa_total_sukses'] = 0;
            $data['wa_total_gagal'] = 0;
            $data['wa_total_all'] = 0;
        }

        $this->load->view('head', $data);
        $this->load->view('pengaturan/index', $data);
        $this->load->view('footer');
    }

    // ==========================================
    // 1. SETTING SEKOLAH (IDENTITAS & LOGO)
    // ==========================================
    public function update_sekolah()
    {
        $is_ajax = $this->input->is_ajax_request();

        $data = [
            'lembaga'   => $this->input->post('lembaga', TRUE),
            'domisili'  => $this->input->post('domisili', TRUE),
            'sekolah'   => $this->input->post('sekolah', TRUE),
            'lokasi'    => $this->input->post('lokasi', TRUE),
            'alamat'    => $this->input->post('alamat', TRUE),
            'kode_pos'  => $this->input->post('kode_pos', TRUE),
            'email'     => $this->input->post('email', TRUE),
            'telepon'   => $this->input->post('telepon', TRUE),
            'website'   => $this->input->post('website', TRUE),
            'kota'      => $this->input->post('kota', TRUE),
            'kepsek'    => $this->input->post('kepsek', TRUE),
            'nip'       => $this->input->post('nip', TRUE),
            'visi_misi' => $this->input->post('visi_misi') // Allow HTML formatting for rules/visi misi
        ];

        // Handle File Uploads
        $config['upload_path']   = './assets/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png|webp|svg|jfif|avif';
        $config['max_size']      = 5120; // 5MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        $files = ['logo', 'dinas', 'tanda_tangan', 'stempel', 'desain', 'kop_surat', 'bg_login'];
        $upload_errors = [];

        foreach ($files as $field) {
            if (isset($_FILES[$field]) && !empty($_FILES[$field]['name'])) {
                if ($this->upload->do_upload($field)) {
                    $upload_data = $this->upload->data();
                    $data[$field] = $upload_data['file_name'];
                } else {
                    $upload_errors[] = ucfirst($field) . ': ' . strip_tags($this->upload->display_errors());
                }
            }
        }

        if (!empty($upload_errors)) {
            $err_msg = 'Gagal upload file: ' . implode(', ', $upload_errors);
            if ($is_ajax) {
                echo json_encode(['success' => false, 'message' => $err_msg]);
                return;
            }
            $this->session->set_flashdata('error', $err_msg);
            redirect('pengaturan?tab=sekolah');
            return;
        }

        $update = $this->Sekolah_model->update_sekolah($data);

        if ($update) {
            if ($is_ajax) {
                echo json_encode(['success' => true, 'message' => 'Identitas sekolah & branding berhasil diperbarui!']);
                return;
            }
            $this->session->set_flashdata('success', 'Identitas sekolah & branding berhasil diperbarui!');
        } else {
            if ($is_ajax) {
                echo json_encode(['success' => false, 'message' => 'Tidak ada perubahan atau gagal menyimpan data.']);
                return;
            }
            $this->session->set_flashdata('error', 'Gagal memperbarui data identitas sekolah.');
        }

        redirect('pengaturan?tab=sekolah');
    }

    // ==========================================
    // 2. SETTING ROLE & HAK AKSES
    // ==========================================
    public function tambah_hak_akses()
    {
        $hak_nama = trim($this->input->post('hak_nama', TRUE));
        $hak_keterangan = trim($this->input->post('hak_keterangan', TRUE));

        if (empty($hak_nama)) {
            $this->session->set_flashdata('error', 'Nama role / hak akses tidak boleh kosong.');
            redirect('pengaturan?tab=role');
            return;
        }

        // Cek duplikasi
        $exists = $this->db->get_where('tbl_hakakases', ['hak_nama' => $hak_nama])->num_rows();
        if ($exists > 0) {
            $this->session->set_flashdata('error', 'Role / hak akses dengan nama "' . htmlspecialchars($hak_nama) . '" sudah ada.');
            redirect('pengaturan?tab=role');
            return;
        }

        $data = [
            'hak_nama'       => $hak_nama,
            'hak_keterangan' => $hak_keterangan ?: $hak_nama
        ];

        $this->db->insert('tbl_hakakases', $data);
        $this->session->set_flashdata('success', 'Role / hak akses baru berhasil ditambahkan.');
        redirect('pengaturan?tab=role');
    }

    public function edit_hak_akses($id)
    {
        $hak_nama = trim($this->input->post('hak_nama', TRUE));
        $hak_keterangan = trim($this->input->post('hak_keterangan', TRUE));

        if (empty($hak_nama)) {
            $this->session->set_flashdata('error', 'Nama role / hak akses tidak boleh kosong.');
            redirect('pengaturan?tab=role');
            return;
        }

        $data = [
            'hak_nama'       => $hak_nama,
            'hak_keterangan' => $hak_keterangan ?: $hak_nama
        ];

        $this->db->where('hak_id', $id)->update('tbl_hakakases', $data);
        $this->session->set_flashdata('success', 'Data role / hak akses berhasil diperbarui.');
        redirect('pengaturan?tab=role');
    }

    public function hapus_hak_akses($id)
    {
        $this->db->where('hak_id', $id)->delete('tbl_hakakases');
        $this->session->set_flashdata('success', 'Role / hak akses berhasil dihapus.');
        redirect('pengaturan?tab=role');
    }

    // ==========================================
    // 3. SETTING MENU & SUBMENU
    // ==========================================
    private function _ensure_menu_user_access_columns()
    {
        foreach (['tbl_menu', 'tbl_submenu'] as $table) {
            if ($this->db->table_exists($table) && !$this->db->field_exists('akses_users', $table)) {
                $this->db->query("ALTER TABLE {$table} ADD COLUMN akses_users TEXT NULL AFTER akses_role");
            }
        }
    }

    private function _sanitize_user_ids($raw)
    {
        if (!is_array($raw)) {
            return '';
        }
        $ids = [];
        foreach ($raw as $val) {
            $id = (int) $val;
            if ($id > 0) {
                $ids[$id] = $id;
            }
        }
        return !empty($ids) ? implode(',', array_values($ids)) : '';
    }

    public function tambah_menu()
    {
        $this->_ensure_menu_user_access_columns();
        $data = [
            'kategori'    => $this->input->post('kategori', TRUE),
            'title'       => $this->input->post('title', TRUE),
            'icon'        => $this->input->post('icon', TRUE),
            'url'         => $this->input->post('url', TRUE) ?: '#',
            'akses_role'  => is_array($this->input->post('akses_role')) ? implode(',', $this->input->post('akses_role')) : '',
            'akses_users' => $this->_sanitize_user_ids($this->input->post('akses_users')),
            'urutan'      => $this->input->post('urutan', TRUE) ?: 0,
            'is_active'   => $this->input->post('is_active', TRUE) !== null ? 1 : 0
        ];
        $this->db->insert('tbl_menu', $data);
        $this->session->set_flashdata('success', 'Menu utama berhasil ditambahkan!');
        redirect('pengaturan?tab=menu');
    }

    public function edit_menu($id)
    {
        $this->_ensure_menu_user_access_columns();
        $data = [
            'kategori'    => $this->input->post('kategori', TRUE),
            'title'       => $this->input->post('title', TRUE),
            'icon'        => $this->input->post('icon', TRUE),
            'url'         => $this->input->post('url', TRUE) ?: '#',
            'akses_role'  => is_array($this->input->post('akses_role')) ? implode(',', $this->input->post('akses_role')) : '',
            'akses_users' => $this->_sanitize_user_ids($this->input->post('akses_users')),
            'urutan'      => $this->input->post('urutan', TRUE) ?: 0,
            'is_active'   => $this->input->post('is_active', TRUE) !== null ? 1 : 0
        ];
        $this->db->where('id', $id)->update('tbl_menu', $data);
        $this->session->set_flashdata('success', 'Menu utama berhasil diperbarui!');
        redirect('pengaturan?tab=menu');
    }

    public function hapus_menu($id)
    {
        // Hapus juga submenunya agar tidak orphan
        $this->db->where('menu_id', $id)->delete('tbl_submenu');
        $this->db->where('id', $id)->delete('tbl_menu');
        $this->session->set_flashdata('success', 'Menu utama beserta submenunya berhasil dihapus!');
        redirect('pengaturan?tab=menu');
    }

    public function tambah_submenu()
    {
        $this->_ensure_menu_user_access_columns();
        $data = [
            'menu_id'          => $this->input->post('menu_id', TRUE),
            'kategori_submenu' => $this->input->post('kategori_submenu', TRUE),
            'title'            => $this->input->post('title', TRUE),
            'url'              => $this->input->post('url', TRUE),
            'akses_role'       => is_array($this->input->post('akses_role')) ? implode(',', $this->input->post('akses_role')) : '',
            'akses_users'      => $this->_sanitize_user_ids($this->input->post('akses_users')),
            'urutan'           => $this->input->post('urutan', TRUE) ?: 0,
            'is_active'        => $this->input->post('is_active', TRUE) !== null ? 1 : 0
        ];
        $this->db->insert('tbl_submenu', $data);
        $this->session->set_flashdata('success', 'Submenu berhasil ditambahkan!');
        redirect('pengaturan?tab=menu');
    }

    public function edit_submenu($id)
    {
        $this->_ensure_menu_user_access_columns();
        $data = [
            'menu_id'          => $this->input->post('menu_id', TRUE),
            'kategori_submenu' => $this->input->post('kategori_submenu', TRUE),
            'title'            => $this->input->post('title', TRUE),
            'url'              => $this->input->post('url', TRUE),
            'akses_role'       => is_array($this->input->post('akses_role')) ? implode(',', $this->input->post('akses_role')) : '',
            'akses_users'      => $this->_sanitize_user_ids($this->input->post('akses_users')),
            'urutan'           => $this->input->post('urutan', TRUE) ?: 0,
            'is_active'        => $this->input->post('is_active', TRUE) !== null ? 1 : 0
        ];
        $this->db->where('id', $id)->update('tbl_submenu', $data);
        $this->session->set_flashdata('success', 'Submenu berhasil diperbarui!');
        redirect('pengaturan?tab=menu');
    }

    public function hapus_submenu($id)
    {
        $this->db->where('id', $id)->delete('tbl_submenu');
        $this->session->set_flashdata('success', 'Submenu berhasil dihapus!');
        redirect('pengaturan?tab=menu');
    }

    public function toggle_menu_status()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        if ($id !== null && $status !== null) {
            $this->db->where('id', $id)->update('tbl_menu', ['is_active' => $status]);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function toggle_submenu_status()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        if ($id !== null && $status !== null) {
            $this->db->where('id', $id)->update('tbl_submenu', ['is_active' => $status]);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    // ==========================================
    // 4. SETTING HALAMAN & PREFERENSI SISTEM ERP
    // ==========================================
    public function update_halaman_settings()
    {
        $is_ajax = $this->input->is_ajax_request();

        $data = [
            'dash_admin'      => $this->input->post('dash_admin', TRUE) ?: 'v4',
            'dash_guru'       => $this->input->post('dash_guru', TRUE) ?: 'v4',
            'dash_siswa'      => $this->input->post('dash_siswa', TRUE) ?: 'v4',
            'dash_operator'   => $this->input->post('dash_operator', TRUE) ?: 'v4',
            'dashboard_mode'  => $this->input->post('dashboard_mode', TRUE) ?: 'default',
            'ramadhan_start'  => $this->input->post('ramadhan_start', TRUE) ?: null,
            'ramadhan_end'    => $this->input->post('ramadhan_end', TRUE) ?: null,
            'kelulusan_buka'  => $this->input->post('kelulusan_buka', TRUE) ?: null,
            'theme_primary'   => $this->input->post('theme_primary', TRUE) ?: '#6366f1',
            'theme_dark'      => $this->input->post('theme_dark', TRUE) ?: '#0f172a',
            'theme_success'   => $this->input->post('theme_success', TRUE) ?: '#10b981',
            'theme_warning'   => $this->input->post('theme_warning', TRUE) ?: '#f59e0b',
            'theme_danger'    => $this->input->post('theme_danger', TRUE) ?: '#ef4444',
            'theme_info'      => $this->input->post('theme_info', TRUE) ?: '#06b6d4',
            'theme_bg'        => $this->input->post('theme_bg', TRUE) ?: '#f8fafc'
        ];

        $update = $this->Sekolah_model->update_sekolah($data);

        if ($update) {
            if ($is_ajax) {
                echo json_encode(['success' => true, 'message' => 'Konfigurasi halaman & antarmuka ERP berhasil disimpan!']);
                return;
            }
            $this->session->set_flashdata('success', 'Konfigurasi halaman & antarmuka ERP berhasil disimpan!');
        } else {
            if ($is_ajax) {
                echo json_encode(['success' => false, 'message' => 'Gagal menyimpan konfigurasi halaman.']);
                return;
            }
            $this->session->set_flashdata('error', 'Gagal menyimpan konfigurasi halaman.');
        }

        redirect('pengaturan?tab=halaman');
    }

    // Set Tahun Ajaran Aktif
    public function set_tahun_ajaran_aktif($id)
    {
        $this->db->update('tbl_tahunajaran', ['status' => 'non aktif']);
        $this->db->where('tahun_id', $id)->update('tbl_tahunajaran', ['status' => 'aktif']);
        
        $this->session->set_flashdata('success', 'Tahun ajaran aktif berhasil diperbarui.');
        $referer = $this->input->get('ref', TRUE) ?: 'sekolah';
        redirect('pengaturan?tab=' . $referer);
    }

    // Set Semester Aktif (Ganjil / Genap) pada Tahun Ajaran yang sedang berjalan
    public function set_semester_aktif($semester = '')
    {
        $this->load->helper('semester');
        $sem = normalize_semester_name($semester, null);
        if ($sem === null) {
            $this->session->set_flashdata('error', 'Semester tidak valid. Pilih Ganjil atau Genap.');
            redirect('pengaturan?tab=sekolah');
            return;
        }

        if (!$this->db->field_exists('semester_aktif', 'tbl_sekolah')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_sekolah', [
                'semester_aktif' => [
                    'type' => 'VARCHAR',
                    'constraint' => 15,
                    'null' => TRUE
                ]
            ]);
        }

        $row = $this->db->limit(1)->get('tbl_sekolah')->row();
        if ($row) {
            $this->db->where('id', $row->id)->update('tbl_sekolah', ['semester_aktif' => $sem]);
        } else {
            $this->db->insert('tbl_sekolah', ['semester_aktif' => $sem]);
        }

        $this->load->model('Pelanggaran_model');

        $this->session->set_flashdata('success', 'Semester aktif berhasil diubah menjadi Semester ' . $sem . '. Seluruh rombel & jadwal tetap utuh, input nilai & absensi mapel diarahkan ke Semester ' . $sem . ', dan poin sikap pelanggaran dimulai kembali dari 0 (history semester sebelumnya tetap tersimpan).');
        $referer = $this->input->get('ref', TRUE) ?: 'sekolah';
        redirect('pengaturan?tab=' . $referer);
    }

    // Bersihkan Cache Sistem
    public function clear_cache()
    {
        $cache_file = APPPATH . 'cache/ranking_paralel.json';
        if (file_exists($cache_file)) {
            @unlink($cache_file);
        }

        // Clean CI file cache if available
        $cache_dir = APPPATH . 'cache/';
        if (is_dir($cache_dir)) {
            $files = glob($cache_dir . '*');
            foreach ($files as $file) {
                if (is_file($file) && basename($file) !== 'index.html' && basename($file) !== '.htaccess') {
                    @unlink($file);
                }
            }
        }

        $this->session->set_flashdata('success', 'Cache sistem dan temporary file berhasil dibersihkan!');
        redirect('pengaturan?tab=halaman');
    }

    // ==========================================
    // 5. SETTING WHATSAPP GATEWAY (FONNTE)
    // ==========================================
    public function update_wa_settings()
    {
        $data = [
            'wa_token'  => trim($this->input->post('wa_token', TRUE) ?: ''),
            'wa_status' => $this->input->post('wa_status', TRUE) ?: 'aktif',
            'wa_sender' => trim($this->input->post('wa_sender', TRUE) ?: '')
        ];

        $update = $this->Sekolah_model->update_sekolah($data);

        if ($update) {
            $this->session->set_flashdata('success', 'Pengaturan WhatsApp Gateway berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan pengaturan WhatsApp Gateway.');
        }

        redirect('pengaturan?tab=wa');
    }

    public function test_send_wa()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $target = $this->input->post('target_no', TRUE);
        $token = trim($this->input->post('wa_token', TRUE) ?: '');

        if (empty($target)) {
            echo json_encode(['status' => false, 'message' => 'Nomor WhatsApp tujuan wajib diisi.']);
            return;
        }

        $this->load->helper('wa');
        $sekolah_data = $this->Sekolah_model->get_sekolah_data()->row();
        $nama_sekolah = $sekolah_data->sekolah ?? 'SMAN 4 Tasikmalaya';
        $waktu = date('d-m-Y H:i:s');
        $pesan = "Halo! Ini adalah *Pesan Uji Coba WhatsApp Gateway*\n\n"
               . "🏫 *Sistem SASTI - {$nama_sekolah}*\n"
               . "⏱️ Waktu Tes: {$waktu}\n"
               . "✅ Integrasi Fonnte API Berhasil Terhubung!\n\n"
               . "_Pesan otomatis pengujian sistem ERP SASTI v6_";

        $res = send_wa($target, $pesan, !empty($token) ? $token : null, 'Uji Coba Pengaturan');
        echo json_encode($res);
    }

    private function _ensure_tbl_wa_history_fallback()
    {
        if (!$this->db->table_exists('tbl_wa_history')) {
            $this->load->dbforge();
            $this->dbforge->add_field([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'target' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => TRUE],
                'pesan' => ['type' => 'TEXT', 'null' => TRUE],
                'modul' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Umum', 'null' => TRUE],
                'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'gagal', 'null' => TRUE],
                'response_api' => ['type' => 'TEXT', 'null' => TRUE],
                'sent_by' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE],
                'created_at' => ['type' => 'DATETIME', 'null' => TRUE],
            ]);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('target');
            $this->dbforge->add_key('created_at');
            $this->dbforge->create_table('tbl_wa_history', TRUE);
        }
    }

    public function hapus_wa_history($id)
    {
        if ($this->db->table_exists('tbl_wa_history')) {
            $this->db->where('id', $id)->delete('tbl_wa_history');
        }
        $this->session->set_flashdata('success', 'Catatan riwayat WA berhasil dihapus.');
        redirect('pengaturan?tab=wa');
    }

    public function clear_wa_history()
    {
        if ($this->db->table_exists('tbl_wa_history')) {
            $this->db->truncate('tbl_wa_history');
        }
        $this->session->set_flashdata('success', 'Seluruh riwayat pengiriman WA berhasil dibersihkan.');
        redirect('pengaturan?tab=wa');
    }
}
