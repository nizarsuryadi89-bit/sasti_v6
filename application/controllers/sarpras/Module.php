<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Utama Modul Sarpras (Dashboard, Master Data, Inventaris, Mutasi & Kondisi).
 *
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property Sarpras_access $sarpras_access
 */
class Module extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'Sarpras_access']);
        $this->_ensure_sarpras_tables();
        $menu_flag = APPPATH . 'cache/sarpras_menu_ready.flag';
        if (!file_exists($menu_flag) && method_exists($this->sarpras_access, 'ensure_menu_registered')) {
            $this->sarpras_access->ensure_menu_registered();
            @file_put_contents($menu_flag, date('c'));
        }
    }

    private function _ensure_sarpras_tables()
    {
        $schema_flag = APPPATH . 'cache/sarpras_schema_ready.flag';
        if (file_exists($schema_flag)) {
            return;
        }
        $existing = $this->db->query("SHOW TABLES LIKE 'sarpras_%'")->num_rows();
        if ($existing >= 9) {
            @file_put_contents($schema_flag, date('c'));
            return;
        }
        $sql_file = APPPATH . 'migrations/sql/202610030001_sarpras_foundation.sql';
        if (!file_exists($sql_file)) {
            return;
        }
        $raw = file_get_contents($sql_file);
        $lines = preg_split('/\R/', $raw);
        $clean = [];
        foreach ($lines as $ln) {
            $trim = ltrim($ln);
            if (strpos($trim, '--') === 0 || stripos($trim, 'SET SESSION sql_mode') === 0) {
                continue;
            }
            $clean[] = $ln;
        }
        $sql_text = str_replace('CREATE TABLE `', 'CREATE TABLE IF NOT EXISTS `', implode("\n", $clean));
        foreach (preg_split('/;\s*(?=\R|$)/', $sql_text) as $stmt) {
            $stmt = trim($stmt);
            if ($stmt !== '') {
                $this->db->query($stmt);
            }
        }
    }

    public function index($section = 'dashboard')
    {
        if (!$this->sarpras_access->require_permission('view')) {
            return;
        }
        if ($this->input->method() !== 'get') {
            $this->output->set_header('Allow: GET');
            show_error('Halaman ini hanya menerima GET.', 405);
            return;
        }
        $menu = $this->sarpras_access->menu_items();
        if (!is_string($section) || !isset($menu[$section])) {
            show_404();
            return;
        }

        $data = [
            'title'                => $menu[$section]['label'],
            'subtitle'             => 'Sarana Prasarana SMA Negeri 4 Tasikmalaya',
            'sarpras_section'      => $section,
            'sarpras_section_info' => $menu[$section],
            'sarpras_menu'         => $menu,
            'form_token'           => $this->sarpras_access->form_token(),
            'can_manage_master'    => $this->sarpras_access->can('manage_master'),
            'can_create_asset'     => $this->sarpras_access->can('create_asset'),
            'can_update_asset'     => $this->sarpras_access->can('update_asset'),
            'can_update_condition' => $this->sarpras_access->can('update_condition'),
            'can_move_asset'       => $this->sarpras_access->can('move_asset'),
        ];

        $this->load->view('head', $data);

        if ($section === 'dashboard') {
            $data = array_merge($data, $this->_dashboard_data());
            $this->load->view('sarpras/dashboard', $data);
        } else {
            $data = array_merge($data, $this->_section_list_data($section));
            $this->load->view('sarpras/crud', $data);
        }

        $this->load->view('footer', $data);
    }

    public function save($section = '')
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        if (!$this->sarpras_access->valid_form_token($this->input->post('sarpras_token'))) {
            if ($section === 'inventaris' && $this->input->is_ajax_request()) {
                $this->_respond_inventaris_save(false, 'Token keamanan tidak valid. Muat ulang halaman lalu coba kembali.', 403);
                return;
            }
            $this->session->set_flashdata('error', 'Token keamanan tidak valid. Silakan muat ulang halaman.');
            redirect('sarpras/' . $section);
            return;
        }

        $action_mode = (string) $this->input->post('action_mode');
        if ($section === 'inventaris') {
            if ($action_mode === 'condition') {
                if (!$this->sarpras_access->require_permission('update_condition')) return;
                $this->_save_asset_condition();
                return;
            }
            if ($action_mode === 'move') {
                if (!$this->sarpras_access->require_permission('move_asset')) return;
                $this->_save_asset_move();
                return;
            }
            if ($action_mode === 'bulk') {
                if (!$this->sarpras_access->require_permission('create_asset')) return;
                $this->_save_inventaris_bulk();
                return;
            }
            $id = (int) $this->input->post('id');
            $perm = $id > 0 ? 'update_asset' : 'create_asset';
            if (!$this->sarpras_access->require_permission($perm)) return;
            $this->_save_inventaris($id);
            return;
        }

        if (!$this->sarpras_access->require_permission('manage_master')) {
            return;
        }

        switch ($section) {
            case 'area':            $this->_save_area(); break;
            case 'gedung':          $this->_save_gedung(); break;
            case 'lantai':          $this->_save_lantai(); break;
            case 'ruangan':         $this->_save_ruangan(); break;
            case 'kategori_barang': $this->_save_kategori_barang(); break;
            case 'barang':          $this->_save_barang(); break;
            default:                show_404();
        }
    }

    public function delete($section = '', $id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        if (!$this->sarpras_access->valid_form_token($this->input->post('sarpras_token'))) {
            if ($section === 'inventaris' && $this->input->is_ajax_request()) {
                $this->_respond_inventory_delete(false, 'Token keamanan tidak valid. Muat ulang halaman lalu coba kembali.', 403);
                return;
            }
            $this->session->set_flashdata('error', 'Token keamanan tidak valid.');
            redirect('sarpras/' . $section);
            return;
        }
        $perm = $section === 'inventaris' ? 'update_asset' : 'manage_master';
        if (!$this->sarpras_access->require_permission($perm)) {
            return;
        }

        if ($section === 'inventaris' && (string) $id === 'selected') {
            $this->_delete_selected_inventory_assets();
            return;
        }

        $id = (int) $id;
        if ($id <= 0) {
            if ($section === 'inventaris') {
                $this->_respond_inventory_delete(false, 'ID data tidak valid.', 422);
                return;
            }
            $this->session->set_flashdata('error', 'ID data tidak valid.');
            redirect('sarpras/' . $section);
            return;
        }

        $model_map = [
            'area'            => ['Sarpras_area_model', 'sarpras_area'],
            'gedung'          => ['Sarpras_gedung_model', 'sarpras_gedung'],
            'lantai'          => ['Sarpras_lantai_model', 'sarpras_lantai'],
            'ruangan'         => ['Sarpras_ruangan_model', 'sarpras_ruangan'],
            'kategori_barang' => ['Sarpras_kategori_barang_model', 'sarpras_kategori_barang'],
            'barang'          => ['Sarpras_barang_model', 'sarpras_barang'],
            'inventaris'      => ['Sarpras_aset_model', 'sarpras_aset'],
        ];
        if (!isset($model_map[$section])) {
            show_404();
            return;
        }

        [$model_name, $table] = $model_map[$section];
        $this->load->model('sarpras/' . $model_name, 'target_model');

        if ($this->target_model->has_dependents($id)) {
            if ($section === 'inventaris') {
                $this->_respond_inventory_delete(false, 'Aset tidak dapat dihapus karena masih memiliki riwayat atau mutasi.', 409);
                return;
            }
            $this->session->set_flashdata('error', 'Data tidak dapat dihapus karena masih digunakan oleh data turunan atau riwayat.');
            redirect('sarpras/' . $section);
            return;
        }

        $deleted = $this->db->where('id', $id)->delete($table);
        if ($section === 'inventaris') {
            if (!$deleted || $this->db->affected_rows() !== 1) {
                $this->_respond_inventory_delete(false, 'Aset gagal dihapus. Muat ulang daftar lalu coba kembali.', 500);
                return;
            }
            $this->_respond_inventory_delete(true, 'Aset berhasil dihapus.');
            return;
        }
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect('sarpras/' . $section);
    }

    private function _respond_inventory_delete($success, $message, $status = 200)
    {
        if ($this->input->is_ajax_request()) {
            $this->output->set_status_header($status)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['success' => (bool) $success, 'message' => $message]));
            return;
        }
        $this->session->set_flashdata($success ? 'success' : 'error', $message);
        redirect('sarpras/inventaris');
    }

    private function _delete_selected_inventory_assets()
    {
        $asset_ids_input = $this->input->post('asset_ids');
        if (!is_array($asset_ids_input) || !$asset_ids_input) {
            $this->_respond_inventory_delete(false, 'Pilih minimal satu aset untuk dihapus.', 422);
            return;
        }

        $asset_ids = [];
        foreach ($asset_ids_input as $asset_id_input) {
            $asset_id_text = is_scalar($asset_id_input) ? trim((string) $asset_id_input) : '';
            if (!preg_match('/^[1-9][0-9]*$/D', $asset_id_text)
                || strlen($asset_id_text) > 10
                || (strlen($asset_id_text) === 10 && strcmp($asset_id_text, '4294967295') > 0)) {
                $this->_respond_inventory_delete(false, 'Pilihan aset tidak valid. Muat ulang halaman lalu pilih kembali.', 422);
                return;
            }
            $asset_ids[(int) $asset_id_text] = (int) $asset_id_text;
        }
        $asset_ids = array_values($asset_ids);
        sort($asset_ids, SORT_NUMERIC);

        $this->load->model('sarpras/Sarpras_aset_model', 'delete_aset_model');
        if (!$this->db->trans_begin()) {
            $this->_respond_inventory_delete(false, 'Transaksi penghapusan tidak dapat dimulai.', 500);
            return;
        }
        $result = $this->delete_aset_model->delete_many($asset_ids);
        if ($result === false || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            $this->_respond_inventory_delete(false, 'Aset terpilih gagal dihapus. Tidak ada perubahan yang disimpan.', 500);
            return;
        }
        if (!$result['success']) {
            $this->db->trans_rollback();
            $message = $result['reason'] === 'has_history'
                ? 'Aset terpilih memiliki riwayat atau mutasi dan tidak dapat dihapus. Tidak ada aset yang dihapus.'
                : 'Satu atau beberapa aset tidak ditemukan. Tidak ada aset yang dihapus.';
            $this->_respond_inventory_delete(false, $message, 409);
            return;
        }
        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();
            $this->_respond_inventory_delete(false, 'Transaksi penghapusan tidak berhasil dikonfirmasi.', 500);
            return;
        }

        $this->_respond_inventory_delete(true, $result['deleted'] . ' aset terpilih berhasil dihapus.');
    }

    public function sync_campus_rooms()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        if (!$this->sarpras_access->valid_form_token($this->input->post('sarpras_token'))) {
            $this->session->set_flashdata('error', 'Token keamanan tidak valid.');
            redirect('sarpras/dashboard');
            return;
        }
        if (!$this->sarpras_access->can('manage_master') && !$this->sarpras_access->can('create_asset')) {
            $this->sarpras_access->require_permission('manage_master');
            return;
        }

        // 1. Sekolah & Area Utama
        $sekolah = $this->db->table_exists('tbl_sekolah')
            ? $this->db->order_by('id', 'ASC')->get('tbl_sekolah')->row()
            : null;
        $sekolah_id = $sekolah ? (int) $sekolah->id : 1;

        $area = $this->db->get_where('sarpras_area', ['kode_area' => 'AREA-01'])->row();
        if (!$area) {
            $area_id = $this->_upsert_row('sarpras_area', 0, [
                'sekolah_id' => $sekolah_id,
                'kode_area'  => 'AREA-01',
                'nama_area'  => $sekolah && !empty($sekolah->sekolah) ? 'Kampus ' . $sekolah->sekolah : 'Kampus Utama',
                'keterangan' => 'Area utama kampus sekolah',
                'status'     => 'AKTIF',
            ]);
        } else {
            $area_id = (int) $area->id;
        }

        // 2. Gedung & Lantai (Utara, Barat, Tengah, Selatan, Fasilitas Umum)
        $gedung_defs = [
            'GDG-UTARA'   => ['nama' => 'Gedung Utara', 'lantai' => 2],
            'GDG-BARAT'   => ['nama' => 'Gedung Barat', 'lantai' => 2],
            'GDG-TENGAH'  => ['nama' => 'Gedung Tengah', 'lantai' => 2],
            'GDG-SELATAN' => ['nama' => 'Gedung Selatan', 'lantai' => 2],
            'GDG-UMUM'    => ['nama' => 'Fasilitas Umum & Kantor', 'lantai' => 2],
        ];
        $lantai_map = [];
        foreach ($gedung_defs as $g_kode => $g_info) {
            $g_row = $this->db->get_where('sarpras_gedung', ['kode_gedung' => $g_kode])->row();
            $g_id = $g_row ? (int) $g_row->id : $this->_upsert_row('sarpras_gedung', 0, [
                'area_id'       => $area_id,
                'kode_gedung'   => $g_kode,
                'nama_gedung'   => $g_info['nama'],
                'jumlah_lantai' => $g_info['lantai'],
                'status'        => 'AKTIF',
            ]);
            for ($no = 1; $no <= $g_info['lantai']; $no++) {
                $l_kode = $g_kode . '-L' . $no;
                $l_row = $this->db->get_where('sarpras_lantai', ['gedung_id' => $g_id, 'nomor_lantai' => $no])->row();
                $l_id = $l_row ? (int) $l_row->id : $this->_upsert_row('sarpras_lantai', 0, [
                    'gedung_id'    => $g_id,
                    'kode_lantai'  => $l_kode,
                    'nama_lantai'  => 'Lantai ' . $no,
                    'nomor_lantai' => $no,
                    'status'       => 'AKTIF',
                ]);
                $lantai_map[$g_kode][$no] = $l_id;
            }
        }

        // 3. Sinkronkan 34 Ruang Kelas dari tbl_rombel aktif
        $added_rooms = 0;
        if ($this->db->table_exists('tbl_rombel')) {
            $ta = $this->db->table_exists('tbl_tahunajaran')
                ? $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row()
                : null;
            if ($ta) $this->db->where('tahun_id', $ta->tahun_id);
            $rombels = $this->db->get('tbl_rombel')->result();

            foreach ($rombels as $r) {
                $key = strtoupper(preg_replace('/\s*-\s*/', '-', trim($r->rombel_nama)));
                $kode = 'KLS-' . preg_replace('/[^A-Z0-9]/', '', $key);
                $exists = $this->db->group_start()
                    ->where('kode_ruangan', $kode)
                    ->or_where('nama_ruangan', $r->rombel_nama)
                    ->group_end()
                    ->get('sarpras_ruangan')->row();
                if ($exists) continue;

                $gedung_key = 'GDG-UTARA';
                $lantai_no = 1;
                if (preg_match('/^XI-/', $key)) {
                    $lantai_no = 2;
                    if (in_array($key, ['XI-8', 'XI-9', 'XI-10', 'XI-11'], true)) $gedung_key = 'GDG-BARAT';
                } elseif (preg_match('/^X-(7|8)$/', $key)) {
                    $gedung_key = 'GDG-TENGAH';
                    $lantai_no = 2;
                } elseif (preg_match('/^X-(9|10|11|12)$/', $key)) {
                    $gedung_key = 'GDG-SELATAN';
                    $lantai_no = 2;
                } elseif (preg_match('/^XII-(1|2|3)$/', $key)) {
                    $gedung_key = 'GDG-BARAT';
                } elseif (preg_match('/^XII-(8|9|10|11)$/', $key)) {
                    $gedung_key = 'GDG-SELATAN';
                }

                $this->_upsert_row('sarpras_ruangan', 0, [
                    'lantai_id'     => $lantai_map[$gedung_key][$lantai_no],
                    'kode_ruangan'  => $kode,
                    'nama_ruangan'  => $r->rombel_nama,
                    'jenis_ruangan' => 'KELAS',
                    'kapasitas'     => 36,
                    'svg_id'        => $key,
                    'status'        => 'AKTIF',
                ]);
                $added_rooms++;
            }
        }

        // 4. Sinkronkan Fasilitas Kampus Non-Kelas
        $facilities = [
            ['R. Tata Usaha', 1, 'KANTOR'], ['Gudang TU', 1, 'GUDANG'], ['Kantin Utara', 1, 'FASILITAS'],
            ['UKS', 1, 'KESEHATAN'], ['R. Wakasek', 1, 'KANTOR'], ['WC Siswa Lt. 1', 1, 'SANITASI'],
            ['R. Kepsek', 1, 'KANTOR'], ['R. Rapat', 1, 'KANTOR'], ['Ruang Guru', 1, 'KANTOR'],
            ['Kantin', 1, 'FASILITAS'], ['Kantor AI', 1, 'KANTOR'], ['Lab. Fisika', 1, 'LABORATORIUM'],
            ['Mesjid', 1, 'IBADAH'], ['Ruang Server', 2, 'IT'], ['Ruang BP/BK', 2, 'KANTOR'],
            ['Lab. Kimia', 2, 'LABORATORIUM'], ['Lab. Komputer', 2, 'LABORATORIUM'], ['Lab. Biologi', 2, 'LABORATORIUM'],
            ['Lab. Multimedia', 2, 'LABORATORIUM'], ['WC Siswa Lt. 2', 2, 'SANITASI'], ['Ruang OSIS', 2, 'KANTOR'],
            ['Perpustakaan', 2, 'PERPUSTAKAAN'],
        ];
        foreach ($facilities as $fac) {
            [$fname, $flantai, $fjenis] = $fac;
            $fkode = 'FAC-' . strtoupper(preg_replace('/[^A-Z0-9]/', '', $fname));
            $exists = $this->db->group_start()
                ->where('kode_ruangan', $fkode)
                ->or_where('nama_ruangan', $fname)
                ->group_end()
                ->get('sarpras_ruangan')->row();
            if ($exists) continue;

            $this->_upsert_row('sarpras_ruangan', 0, [
                'lantai_id'     => $lantai_map['GDG-UMUM'][$flantai],
                'kode_ruangan'  => $fkode,
                'nama_ruangan'  => $fname,
                'jenis_ruangan' => $fjenis,
                'kapasitas'     => 20,
                'svg_id'        => $fname,
                'status'        => 'AKTIF',
            ]);
            $added_rooms++;
        }

        // 5. Seed Kategori, Master Barang, & Aset Standar Sekolah
        $seeded_items = $this->_seed_school_master_and_assets();

        $this->session->set_flashdata('success', 'Sinkronisasi selesai! ' . $added_rooms . ' ruangan & ' . $seeded_items . ' entri inventaris sekolah siap digunakan.');
        redirect('sarpras/dashboard');
    }

    public function seed_school_assets()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        if (!$this->sarpras_access->valid_form_token($this->input->post('sarpras_token'))) {
            $this->session->set_flashdata('error', 'Token keamanan tidak valid.');
            redirect('sarpras/barang');
            return;
        }
        if (!$this->sarpras_access->can('manage_master') && !$this->sarpras_access->can('create_asset')) {
            $this->sarpras_access->require_permission('create_asset');
            return;
        }

        $seeded_items = $this->_seed_school_master_and_assets();
        $this->session->set_flashdata('success', 'Master barang sekolah & ' . $seeded_items . ' data inventaris ruangan berhasil ditambahkan!');
        $ref = $this->input->post('redirect_to') ?: 'sarpras/inventaris';
        redirect($ref);
    }

    private function _seed_school_master_and_assets()
    {
        $kat_defs = [
            'KAT-MBL' => 'Mebelair',
            'KAT-ELK' => 'Elektronik & IT',
            'KAT-PRL' => 'Perlengkapan Kelas',
            'KAT-LAB' => 'Alat Laboratorium',
            'KAT-OLR' => 'Olahraga & Kesehatan',
            'KAT-IBD' => 'Perlengkapan Ibadah',
        ];
        $kat_ids = [];
        foreach ($kat_defs as $k_kode => $k_nama) {
            $row = $this->db->get_where('sarpras_kategori_barang', ['kode_kategori' => $k_kode])->row();
            $kat_ids[$k_kode] = $row ? (int) $row->id : $this->_upsert_row('sarpras_kategori_barang', 0, [
                'kode_kategori' => $k_kode,
                'nama_kategori' => $k_nama,
                'status'        => 'AKTIF',
            ]);
        }

        $barang_defs = [
            ['KAT-MBL', 'BRG-MJ01', 'Meja Siswa', 'Olympic', 'Unit'],
            ['KAT-MBL', 'BRG-KR01', 'Kursi Siswa', 'Olympic', 'Unit'],
            ['KAT-MBL', 'BRG-MG01', 'Meja Guru', 'Olympic', 'Unit'],
            ['KAT-MBL', 'BRG-KG01', 'Kursi Guru', 'Chitose', 'Unit'],
            ['KAT-MBL', 'BRG-LM01', 'Lemari Kelas', 'Brother', 'Unit'],
            ['KAT-MBL', 'BRG-RB01', 'Rak Buku', 'Kayu Jati', 'Unit'],
            ['KAT-MBL', 'BRG-MR01', 'Meja Rapat', 'Custom', 'Unit'],
            ['KAT-ELK', 'BRG-PRJ1', 'Proyektor LCD', 'Epson', 'Unit'],
            ['KAT-ELK', 'BRG-AC01', 'AC Split', 'Daikin', 'Unit'],
            ['KAT-ELK', 'BRG-PC01', 'Komputer PC', 'Lenovo', 'Unit'],
            ['KAT-ELK', 'BRG-PRT1', 'Printer', 'Epson L3210', 'Unit'],
            ['KAT-ELK', 'BRG-KPS1', 'Kipas Angin', 'Miyako', 'Unit'],
            ['KAT-ELK', 'BRG-RTR1', 'Router WiFi', 'MikroTik', 'Unit'],
            ['KAT-ELK', 'BRG-SRV1', 'Server Rack', 'Dell PowerEdge', 'Unit'],
            ['KAT-ELK', 'BRG-SND1', 'Sound System', 'TOA', 'Set'],
            ['KAT-PRL', 'BRG-PT01', 'Papan Tulis Whiteboard', 'Sakana', 'Unit'],
            ['KAT-PRL', 'BRG-JD01', 'Jam Dinding', 'Seiko', 'Unit'],
            ['KAT-PRL', 'BRG-TS01', 'Tempat Sampah', 'Lion Star', 'Unit'],
            ['KAT-PRL', 'BRG-CCTV', 'CCTV Ruangan', 'Hikvision', 'Unit'],
            ['KAT-LAB', 'BRG-MKR1', 'Mikroskop', 'Olympus', 'Unit'],
            ['KAT-LAB', 'BRG-KIT1', 'Kit Praktikum IPA', 'Pudak', 'Set'],
            ['KAT-LAB', 'BRG-FIS1', 'Alat Peraga Fisika', 'Pudak', 'Set'],
            ['KAT-OLR', 'BRG-UKS1', 'Tempat Tidur UKS', 'Standar', 'Unit'],
            ['KAT-OLR', 'BRG-P3K1', 'Kotak P3K', 'Onemed', 'Set'],
            ['KAT-IBD', 'BRG-SJD1', 'Karpet Sajadah', 'Turki', 'Roll'],
            ['KAT-IBD', 'BRG-MBR1', 'Mimbar', 'Kayu Jati', 'Unit'],
        ];
        $brg_ids = [];
        foreach ($barang_defs as [$k_kode, $b_kode, $b_nama, $b_merk, $b_sat]) {
            $row = $this->db->get_where('sarpras_barang', ['kode_barang' => $b_kode])->row();
            $brg_ids[$b_kode] = $row ? (int) $row->id : $this->_upsert_row('sarpras_barang', 0, [
                'kategori_id' => $kat_ids[$k_kode],
                'kode_barang' => $b_kode,
                'nama_barang' => $b_nama,
                'merk'        => $b_merk,
                'satuan'      => $b_sat,
                'status'      => 'AKTIF',
            ]);
        }

        // Seed aset standar pada ruangan yang belum memiliki aset sama sekali
        $has_qty = $this->db->field_exists('jumlah', 'sarpras_aset');
        $rooms = $this->db->where('status', 'AKTIF')->get('sarpras_ruangan')->result();
        $added_assets = 0;
        $year = (int) date('Y');

        foreach ($rooms as $rm) {
            $exist_cnt = (int) $this->db->where('ruangan_id', $rm->id)->count_all_results('sarpras_aset');
            if ($exist_cnt > 0) {
                continue;
            }

            $rname = strtolower($rm->nama_ruangan);
            $rjenis = strtoupper($rm->jenis_ruangan ?? '');
            $template = [];

            if ($rjenis === 'KELAS') {
                $template = [
                    ['BRG-MJ01', 36, 'BAIK'],
                    ['BRG-KR01', 36, 'BAIK'],
                    ['BRG-MG01', 1, 'BAIK'],
                    ['BRG-KG01', 1, 'BAIK'],
                    ['BRG-PT01', 1, 'BAIK'],
                    ['BRG-PRJ1', 1, 'BAIK'],
                    ['BRG-KPS1', 2, 'BAIK'],
                    ['BRG-LM01', 1, 'BAIK'],
                    ['BRG-TS01', 1, 'BAIK'],
                ];
            } elseif (strpos($rname, 'komputer') !== false || strpos($rname, 'multimedia') !== false) {
                $template = [
                    ['BRG-PC01', 30, 'SANGAT_BAIK'],
                    ['BRG-MJ01', 30, 'BAIK'],
                    ['BRG-KR01', 30, 'BAIK'],
                    ['BRG-AC01', 2, 'BAIK'],
                    ['BRG-PRJ1', 1, 'BAIK'],
                    ['BRG-RTR1', 1, 'SANGAT_BAIK'],
                    ['BRG-PT01', 1, 'BAIK'],
                ];
            } elseif (strpos($rname, 'lab.') !== false) {
                $template = [
                    ['BRG-MJ01', 20, 'BAIK'],
                    ['BRG-KR01', 20, 'BAIK'],
                    ['BRG-LM01', 2, 'BAIK'],
                    ['BRG-PT01', 1, 'BAIK'],
                    ['BRG-KIT1', 4, 'BAIK'],
                ];
                if (strpos($rname, 'biologi') !== false) $template[] = ['BRG-MKR1', 6, 'BAIK'];
                if (strpos($rname, 'fisika') !== false) $template[] = ['BRG-FIS1', 4, 'BAIK'];
            } elseif (strpos($rname, 'perpustakaan') !== false) {
                $template = [
                    ['BRG-RB01', 10, 'BAIK'],
                    ['BRG-MR01', 4, 'BAIK'],
                    ['BRG-KR01', 24, 'BAIK'],
                    ['BRG-AC01', 2, 'BAIK'],
                    ['BRG-PC01', 2, 'BAIK'],
                ];
            } elseif (strpos($rname, 'server') !== false) {
                $template = [
                    ['BRG-SRV1', 2, 'SANGAT_BAIK'],
                    ['BRG-RTR1', 4, 'SANGAT_BAIK'],
                    ['BRG-AC01', 2, 'SANGAT_BAIK'],
                    ['BRG-PC01', 2, 'BAIK'],
                ];
            } elseif (strpos($rname, 'uks') !== false) {
                $template = [
                    ['BRG-UKS1', 2, 'BAIK'],
                    ['BRG-P3K1', 2, 'BAIK'],
                    ['BRG-LM01', 1, 'BAIK'],
                    ['BRG-KPS1', 1, 'BAIK'],
                ];
            } elseif (strpos($rname, 'mesjid') !== false) {
                $template = [
                    ['BRG-SJD1', 10, 'BAIK'],
                    ['BRG-MBR1', 1, 'BAIK'],
                    ['BRG-SND1', 1, 'BAIK'],
                    ['BRG-KPS1', 4, 'BAIK'],
                ];
            } elseif ($rjenis === 'KANTOR' || strpos($rname, 'kantor') !== false || strpos($rname, 'guru') !== false || strpos($rname, 'kepsek') !== false || strpos($rname, 'wakasek') !== false || strpos($rname, 'rapat') !== false || strpos($rname, 'tata usaha') !== false) {
                $template = [
                    ['BRG-MG01', 4, 'BAIK'],
                    ['BRG-KG01', 4, 'BAIK'],
                    ['BRG-PC01', 2, 'BAIK'],
                    ['BRG-PRT1', 1, 'BAIK'],
                    ['BRG-AC01', 1, 'BAIK'],
                    ['BRG-LM01', 2, 'BAIK'],
                    ['BRG-RTR1', 1, 'BAIK'],
                ];
            }

            foreach ($template as $idx => [$b_kode, $qty, $kondisi]) {
                if (!isset($brg_ids[$b_kode])) continue;
                $kode_aset = 'AST-' . $rm->id . '-' . $b_kode;
                if ($this->db->get_where('sarpras_aset', ['kode_aset' => $kode_aset])->row()) {
                    continue;
                }
                $payload = [
                    'barang_id'        => $brg_ids[$b_kode],
                    'ruangan_id'       => (int) $rm->id,
                    'kode_aset'        => $kode_aset,
                    'nomor_inventaris' => 'INV/' . $year . '/' . $rm->kode_ruangan . '/' . ($idx + 1),
                    'tahun_perolehan'  => $year,
                    'sumber_dana'      => 'BOS / APBD',
                    'kondisi'          => $kondisi,
                    'status_aset'      => 'AKTIF',
                    'catatan'          => 'Data inventaris standar ' . $rm->nama_ruangan . ' (' . $qty . ' unit)',
                ];
                if ($has_qty) {
                    $payload['jumlah'] = $qty;
                }
                $this->_upsert_row('sarpras_aset', 0, $payload);
                $added_assets++;
            }
        }

        // Bersihkan cache live_state agar Mode Sarana di /live langsung update
        foreach (glob(APPPATH . 'cache/live_state_*.json') ?: [] as $cf) {
            @unlink($cf);
        }

        return $added_assets;
    }

    private function _dashboard_data()
    {
        $has_assets_table = $this->db->table_exists('sarpras_aset');
        $asset_quantity = $has_assets_table && $this->db->field_exists('jumlah', 'sarpras_aset') ? 'jumlah' : '1';
        $asset_total = 0;
        if ($has_assets_table) {
            $asset_total_row = $this->db->select('COALESCE(SUM(' . $asset_quantity . '), 0) AS total', false)
                ->get('sarpras_aset')->row_array();
            $asset_total = (int) ($asset_total_row['total'] ?? 0);
        }
        $counts = [
            'area'     => $this->db->table_exists('sarpras_area') ? (int) $this->db->count_all('sarpras_area') : 0,
            'gedung'   => $this->db->table_exists('sarpras_gedung') ? (int) $this->db->count_all('sarpras_gedung') : 0,
            'lantai'   => $this->db->table_exists('sarpras_lantai') ? (int) $this->db->count_all('sarpras_lantai') : 0,
            'ruangan'  => $this->db->table_exists('sarpras_ruangan') ? (int) $this->db->count_all('sarpras_ruangan') : 0,
            'kategori' => $this->db->table_exists('sarpras_kategori_barang') ? (int) $this->db->count_all('sarpras_kategori_barang') : 0,
            'barang'   => $this->db->table_exists('sarpras_barang') ? (int) $this->db->count_all('sarpras_barang') : 0,
            'aset'     => $asset_total,
        ];

        $kondisi_summary = array_fill_keys(['SANGAT_BAIK', 'BAIK', 'PERLU_PERAWATAN', 'RUSAK_RINGAN', 'RUSAK_BERAT', 'TIDAK_DIGUNAKAN'], 0);
        $status_summary = array_fill_keys(['AKTIF', 'DIPINJAM', 'DIPERBAIKI', 'HILANG', 'DIHAPUSKAN'], 0);
        $ruangan_bermasalah = [];

        if ($this->db->table_exists('sarpras_aset')) {
            foreach ($this->db->select('kondisi, SUM(' . $asset_quantity . ') as jml', false)->group_by('kondisi')->get('sarpras_aset')->result() as $row) {
                if (isset($kondisi_summary[$row->kondisi])) $kondisi_summary[$row->kondisi] = (int) $row->jml;
            }
            foreach ($this->db->select('status_aset, SUM(' . $asset_quantity . ') as jml', false)->group_by('status_aset')->get('sarpras_aset')->result() as $row) {
                if (isset($status_summary[$row->status_aset])) $status_summary[$row->status_aset] = (int) $row->jml;
            }
            if ($this->db->table_exists('sarpras_ruangan')) {
                $room_quantity = $this->db->field_exists('jumlah', 'sarpras_aset') ? 'a.jumlah' : '1';
                $ruangan_bermasalah = $this->db->select("r.id, r.kode_ruangan, r.nama_ruangan, COALESCE(SUM(" . $room_quantity . "), 0) as total_aset, SUM(CASE WHEN a.kondisi IN ('PERLU_PERAWATAN','RUSAK_RINGAN','RUSAK_BERAT') THEN " . $room_quantity . " ELSE 0 END) as jml_masalah", false)
                    ->from('sarpras_ruangan r')
                    ->join('sarpras_aset a', 'a.ruangan_id = r.id', 'inner')
                    ->group_by('r.id, r.kode_ruangan, r.nama_ruangan')
                    ->having('jml_masalah >', 0)
                    ->order_by('jml_masalah', 'DESC')
                    ->limit(10)
                    ->get()->result_array();
            }
        }

        $ruangan_list = [];
        if ($this->db->table_exists('sarpras_ruangan')) {
            $room_quantity = $this->db->table_exists('sarpras_aset') && $this->db->field_exists('jumlah', 'sarpras_aset')
                ? 'a.jumlah' : '1';
            $ruangan_list = $this->db->select("
                    r.id, r.kode_ruangan, r.nama_ruangan, r.jenis_ruangan,
                    g.nama_gedung, l.nama_lantai,
                    SUM(CASE WHEN a.id IS NOT NULL THEN " . $room_quantity . " ELSE 0 END) as total_aset,
                    SUM(CASE WHEN a.kondisi IN ('SANGAT_BAIK','BAIK') THEN " . $room_quantity . " ELSE 0 END) as jml_baik,
                    SUM(CASE WHEN a.kondisi IN ('PERLU_PERAWATAN','RUSAK_RINGAN','RUSAK_BERAT') THEN " . $room_quantity . " ELSE 0 END) as jml_masalah
                ", false)
                ->from('sarpras_ruangan r')
                ->join('sarpras_lantai l', 'l.id = r.lantai_id', 'left')
                ->join('sarpras_gedung g', 'g.id = l.gedung_id', 'left')
                ->join('sarpras_aset a', "a.ruangan_id = r.id AND a.status_aset != 'DIHAPUSKAN'", 'left')
                ->where('r.status', 'AKTIF')
                ->group_by('r.id, r.kode_ruangan, r.nama_ruangan, r.jenis_ruangan, g.nama_gedung, l.nama_lantai')
                ->order_by('r.jenis_ruangan ASC, r.nama_ruangan ASC')
                ->get()->result_array();
        }

        return [
            'counts'             => $counts,
            'kondisi_summary'    => $kondisi_summary,
            'status_summary'     => $status_summary,
            'ruangan_bermasalah' => $ruangan_bermasalah,
            'ruangan_list'       => $ruangan_list,
        ];
    }

    private function _section_list_data($section)
    {
        $model_map = [
            'area'            => 'Sarpras_area_model',
            'gedung'          => 'Sarpras_gedung_model',
            'lantai'          => 'Sarpras_lantai_model',
            'ruangan'         => 'Sarpras_ruangan_model',
            'kategori_barang' => 'Sarpras_kategori_barang_model',
            'barang'          => 'Sarpras_barang_model',
            'inventaris'      => 'Sarpras_aset_model',
        ];
        $this->load->model('sarpras/' . $model_map[$section], 'active_model');

        $allowed_filters = ['search', 'status', 'area_id', 'gedung_id', 'lantai_id', 'ruangan_id', 'kategori_id', 'barang_id', 'kondisi', 'status_aset'];
        $filters = [];
        foreach ($allowed_filters as $fk) {
            $val = $this->input->get($fk, true);
            if ($val !== null && $val !== '') {
                $filters[$fk] = trim((string) $val);
            }
        }

        $page = max(1, (int) ($this->input->get('page') ?: 1));
        $limit = 25;
        $offset = ($page - 1) * $limit;

        $total_rows = $this->active_model->count_list($filters);
        $rows = $this->active_model->get_list($filters, $limit, $offset);
        $barang_foto_tersedia = $this->db->table_exists('sarpras_barang')
            && $this->db->field_exists('foto', 'sarpras_barang');

        if ($section === 'inventaris') {
            $barang_foto_by_id = [];
            if ($barang_foto_tersedia && !empty($rows)) {
                $barang_ids = array_values(array_unique(array_filter(array_map(
                    function ($row) { return (int) ($row['barang_id'] ?? 0); },
                    $rows
                ))));
                if ($barang_ids) {
                    $this->db->reset_query();
                    foreach ($this->db->select('id, foto')->where_in('id', $barang_ids)->get('sarpras_barang')->result_array() as $barang_foto) {
                        $barang_foto_by_id[(int) $barang_foto['id']] = $barang_foto['foto'];
                    }
                }
            }
            foreach ($rows as &$asset_row) {
                $asset_row['foto_barang'] = $barang_foto_by_id[(int) ($asset_row['barang_id'] ?? 0)] ?? null;
            }
            unset($asset_row);
        }

        $barang_list = [];
        if ($this->db->table_exists('sarpras_barang')) {
            $barang_fields = 'id, kategori_id, kode_barang, nama_barang, merk, satuan';
            if ($barang_foto_tersedia) {
                $barang_fields .= ', foto';
            }
            $this->db->reset_query();
            $barang_list = $this->db->select($barang_fields)->order_by('nama_barang', 'ASC')->get('sarpras_barang')->result_array();
        }

        $ruangan_aktif_list = [];
        if ($section === 'inventaris' && $this->db->table_exists('sarpras_ruangan')) {
            $this->db->reset_query();
            $ruangan_aktif_list = $this->db->select('id, kode_ruangan, nama_ruangan')
                ->where('status', 'AKTIF')
                ->order_by('nama_ruangan', 'ASC')
                ->get('sarpras_ruangan')
                ->result_array();
        }

        // Dropdown references untuk form & filter
        $refs = [
            'sekolah_list'  => $this->db->table_exists('tbl_sekolah') ? $this->db->select('id, sekolah')->order_by('id', 'ASC')->get('tbl_sekolah')->result_array() : [],
            'area_list'     => $this->db->table_exists('sarpras_area') ? $this->db->select('id, kode_area, nama_area')->order_by('nama_area', 'ASC')->get('sarpras_area')->result_array() : [],
            'gedung_list'   => $this->db->table_exists('sarpras_gedung') ? $this->db->select('id, area_id, kode_gedung, nama_gedung')->order_by('nama_gedung', 'ASC')->get('sarpras_gedung')->result_array() : [],
            'lantai_list'   => $this->db->table_exists('sarpras_lantai') ? $this->db->select('l.id, l.gedung_id, l.kode_lantai, l.nama_lantai, l.nomor_lantai, g.nama_gedung')->from('sarpras_lantai l')->join('sarpras_gedung g', 'g.id = l.gedung_id', 'left')->order_by('g.nama_gedung ASC, l.nomor_lantai ASC')->get()->result_array() : [],
            'ruangan_list'  => $this->db->table_exists('sarpras_ruangan') ? $this->db->select('id, lantai_id, kode_ruangan, nama_ruangan')->order_by('nama_ruangan', 'ASC')->get('sarpras_ruangan')->result_array() : [],
            'ruangan_aktif_list' => $ruangan_aktif_list,
            'kategori_list' => $this->db->table_exists('sarpras_kategori_barang') ? $this->db->select('id, kode_kategori, nama_kategori')->order_by('nama_kategori', 'ASC')->get('sarpras_kategori_barang')->result_array() : [],
            'barang_list'   => $barang_list,
            'barang_foto_tersedia' => $barang_foto_tersedia,
            'guru_list'     => $this->db->table_exists('tbl_guru') ? $this->db->select('guru_id, guru_namalengkap')->where('status', '1')->order_by('guru_namalengkap', 'ASC')->get('tbl_guru')->result_array() : [],
        ];

        return [
            'rows'       => $rows,
            'total_rows' => $total_rows,
            'page'       => $page,
            'limit'      => $limit,
            'total_pages'=> max(1, (int) ceil($total_rows / $limit)),
            'filters'    => $filters,
            'refs'       => $refs,
        ];
    }

    private function _save_area()
    {
        $this->load->model('sarpras/Sarpras_area_model', 'm_area');
        $id = (int) $this->input->post('id');
        $kode = trim((string) $this->input->post('kode_area', true));
        $nama = trim((string) $this->input->post('nama_area', true));
        $sekolah_id = (int) $this->input->post('sekolah_id');
        $status = $this->input->post('status') === 'NONAKTIF' ? 'NONAKTIF' : 'AKTIF';

        if ($kode === '' || $nama === '' || $sekolah_id === 0) {
            $this->session->set_flashdata('error', 'Kode area, nama area, dan sekolah wajib diisi.');
            redirect('sarpras/area');
            return;
        }
        if ($this->m_area->code_exists($kode, $id ?: null)) {
            $this->session->set_flashdata('error', 'Kode area sudah digunakan.');
            redirect('sarpras/area');
            return;
        }

        $payload = [
            'sekolah_id' => $sekolah_id,
            'kode_area'  => $kode,
            'nama_area'  => $nama,
            'keterangan' => trim((string) $this->input->post('keterangan', true)),
            'status'     => $status,
        ];
        $this->_upsert_row('sarpras_area', $id, $payload);
        $this->session->set_flashdata('success', 'Data Master Area berhasil disimpan.');
        redirect('sarpras/area');
    }

    private function _save_gedung()
    {
        $this->load->model('sarpras/Sarpras_gedung_model', 'm_gedung');
        $id = (int) $this->input->post('id');
        $area_id = (int) $this->input->post('area_id');
        $kode = trim((string) $this->input->post('kode_gedung', true));
        $nama = trim((string) $this->input->post('nama_gedung', true));
        $jml_lantai = max(1, (int) ($this->input->post('jumlah_lantai') ?: 1));
        $status = $this->input->post('status') === 'NONAKTIF' ? 'NONAKTIF' : 'AKTIF';

        if ($area_id <= 0 || $kode === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Area, kode gedung, dan nama gedung wajib diisi.');
            redirect('sarpras/gedung');
            return;
        }
        if ($this->m_gedung->code_exists($kode, $id ?: null)) {
            $this->session->set_flashdata('error', 'Kode gedung sudah digunakan.');
            redirect('sarpras/gedung');
            return;
        }

        $payload = [
            'area_id'       => $area_id,
            'kode_gedung'   => $kode,
            'nama_gedung'   => $nama,
            'jumlah_lantai' => $jml_lantai,
            'keterangan'    => trim((string) $this->input->post('keterangan', true)),
            'status'        => $status,
        ];
        $this->_upsert_row('sarpras_gedung', $id, $payload);
        $this->session->set_flashdata('success', 'Data Master Gedung berhasil disimpan.');
        redirect('sarpras/gedung');
    }

    private function _save_lantai()
    {
        $this->load->model('sarpras/Sarpras_lantai_model', 'm_lantai');
        $id = (int) $this->input->post('id');
        $gedung_id = (int) $this->input->post('gedung_id');
        $kode = trim((string) $this->input->post('kode_lantai', true));
        $nama = trim((string) $this->input->post('nama_lantai', true));
        $nomor = (int) ($this->input->post('nomor_lantai') ?: 1);
        $status = $this->input->post('status') === 'NONAKTIF' ? 'NONAKTIF' : 'AKTIF';

        if ($gedung_id <= 0 || $kode === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Gedung, kode lantai, dan nama lantai wajib diisi.');
            redirect('sarpras/lantai');
            return;
        }
        if ($this->m_lantai->code_exists($kode, $id ?: null, $gedung_id)) {
            $this->session->set_flashdata('error', 'Kode lantai sudah digunakan pada gedung ini.');
            redirect('sarpras/lantai');
            return;
        }

        $payload = [
            'gedung_id'    => $gedung_id,
            'kode_lantai'  => $kode,
            'nama_lantai'  => $nama,
            'nomor_lantai' => $nomor,
            'status'       => $status,
        ];
        $this->_upsert_row('sarpras_lantai', $id, $payload);
        $this->session->set_flashdata('success', 'Data Master Lantai berhasil disimpan.');
        redirect('sarpras/lantai');
    }

    private function _save_ruangan()
    {
        $this->load->model('sarpras/Sarpras_ruangan_model', 'm_ruangan');
        $id = (int) $this->input->post('id');
        $lantai_id = (int) $this->input->post('lantai_id');
        $kode = trim((string) $this->input->post('kode_ruangan', true));
        $nama = trim((string) $this->input->post('nama_ruangan', true));
        $pj = (int) $this->input->post('penanggung_jawab_id');
        $status = $this->input->post('status') === 'NONAKTIF' ? 'NONAKTIF' : 'AKTIF';

        if ($lantai_id <= 0 || $kode === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Lantai, kode ruangan, dan nama ruangan wajib diisi.');
            redirect('sarpras/ruangan');
            return;
        }
        if ($this->m_ruangan->code_exists($kode, $id ?: null)) {
            $this->session->set_flashdata('error', 'Kode ruangan sudah digunakan.');
            redirect('sarpras/ruangan');
            return;
        }

        $payload = [
            'lantai_id'           => $lantai_id,
            'kode_ruangan'        => $kode,
            'nama_ruangan'        => $nama,
            'jenis_ruangan'       => trim((string) $this->input->post('jenis_ruangan', true)) ?: 'KELAS',
            'kapasitas'           => max(0, (int) $this->input->post('kapasitas')),
            'svg_id'              => trim((string) $this->input->post('svg_id', true)) ?: null,
            'penanggung_jawab_id' => $pj !== 0 ? $pj : null,
            'status'              => $status,
        ];
        $this->_upsert_row('sarpras_ruangan', $id, $payload);
        $this->session->set_flashdata('success', 'Data Master Ruangan berhasil disimpan.');
        redirect('sarpras/ruangan');
    }

    private function _save_kategori_barang()
    {
        $this->load->model('sarpras/Sarpras_kategori_barang_model', 'm_kat');
        $id = (int) $this->input->post('id');
        $kode = trim((string) $this->input->post('kode_kategori', true));
        $nama = trim((string) $this->input->post('nama_kategori', true));
        $status = $this->input->post('status') === 'NONAKTIF' ? 'NONAKTIF' : 'AKTIF';

        if ($kode === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Kode dan nama kategori wajib diisi.');
            redirect('sarpras/kategori_barang');
            return;
        }
        if ($this->m_kat->code_exists($kode, $id ?: null)) {
            $this->session->set_flashdata('error', 'Kode kategori sudah digunakan.');
            redirect('sarpras/kategori_barang');
            return;
        }

        $payload = [
            'kode_kategori' => $kode,
            'nama_kategori' => $nama,
            'keterangan'    => trim((string) $this->input->post('keterangan', true)),
            'status'        => $status,
        ];
        $this->_upsert_row('sarpras_kategori_barang', $id, $payload);
        $this->session->set_flashdata('success', 'Data Kategori Barang berhasil disimpan.');
        redirect('sarpras/kategori_barang');
    }

    private function _save_barang()
    {
        $this->load->model('sarpras/Sarpras_barang_model', 'm_barang');
        $id = (int) $this->input->post('id');
        $kategori_id = (int) $this->input->post('kategori_id');
        $kode = trim((string) $this->input->post('kode_barang', true));
        $nama = trim((string) $this->input->post('nama_barang', true));
        $status = $this->input->post('status') === 'NONAKTIF' ? 'NONAKTIF' : 'AKTIF';

        if ($kategori_id <= 0 || $kode === '' || $nama === '') {
            $this->session->set_flashdata('error', 'Kategori, kode barang, dan nama barang wajib diisi.');
            redirect('sarpras/barang');
            return;
        }
        if ($this->m_barang->code_exists($kode, $id ?: null)) {
            $this->session->set_flashdata('error', 'Kode barang sudah digunakan.');
            redirect('sarpras/barang');
            return;
        }

        $uploaded_photo = null;
        $previous_photo = null;
        if (!empty($_FILES['foto']['name'])) {
            if (!$this->db->field_exists('foto', 'sarpras_barang')) {
                $this->session->set_flashdata('error', 'Kolom foto belum tersedia. Terapkan migration 202612070001_sarpras_barang_foto.sql terlebih dahulu.');
                redirect('sarpras/barang');
                return;
            }

            if ($id > 0) {
                $this->db->reset_query();
                $current_barang = $this->db->select('foto')->get_where('sarpras_barang', ['id' => $id])->row_array();
                $previous_photo = $current_barang['foto'] ?? null;
            }

            $upload_dir = FCPATH . 'assets/uploads/sarpras_barang/';
            if (!is_dir($upload_dir) && !@mkdir($upload_dir, 0755, true) && !is_dir($upload_dir)) {
                $this->session->set_flashdata('error', 'Folder penyimpanan foto barang tidak dapat dibuat.');
                redirect('sarpras/barang');
                return;
            }
            $upload_config = [
                'upload_path'      => $upload_dir,
                'allowed_types'    => 'jpg|jpeg|png|webp',
                'max_size'         => 4096,
                'encrypt_name'     => true,
                'file_ext_tolower' => true,
            ];
            $this->load->library('upload');
            $this->upload->initialize($upload_config, true);
            if (!$this->upload->do_upload('foto')) {
                $this->session->set_flashdata('error', strip_tags($this->upload->display_errors('', '')));
                redirect('sarpras/barang');
                return;
            }
            $uploaded_photo = $this->upload->data('file_name');
        }

        $payload = [
            'kategori_id' => $kategori_id,
            'kode_barang' => $kode,
            'nama_barang' => $nama,
            'merk'        => trim((string) $this->input->post('merk', true)) ?: null,
            'tipe'        => trim((string) $this->input->post('tipe', true)) ?: null,
            'satuan'      => trim((string) $this->input->post('satuan', true)) ?: 'Unit',
            'spesifikasi' => trim((string) $this->input->post('spesifikasi', true)) ?: null,
            'status'      => $status,
        ];
        if ($uploaded_photo !== null) {
            $payload['foto'] = $uploaded_photo;
        }

        $this->db->trans_begin();
        $saved_id = $this->_upsert_row('sarpras_barang', $id, $payload);
        if ($saved_id <= 0 || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            if ($uploaded_photo !== null) {
                $uploaded_path = FCPATH . 'assets/uploads/sarpras_barang/' . $uploaded_photo;
                if (is_file($uploaded_path) && !unlink($uploaded_path)) {
                    log_message('error', 'Gagal membersihkan foto master barang setelah penyimpanan gagal.');
                }
            }
            $this->session->set_flashdata('error', 'Data Master Barang gagal disimpan.');
            redirect('sarpras/barang');
            return;
        }
        $this->db->trans_commit();

        if ($uploaded_photo !== null && $previous_photo) {
            $previous_filename = basename((string) $previous_photo);
            if ($previous_filename !== '' && $previous_filename !== $uploaded_photo) {
                $previous_path = FCPATH . 'assets/uploads/sarpras_barang/' . $previous_filename;
                if (is_file($previous_path) && !unlink($previous_path)) {
                    log_message('error', 'Gagal menghapus foto master barang lama setelah foto baru disimpan.');
                }
            }
        }

        $this->session->set_flashdata('success', 'Data Master Barang berhasil disimpan.');
        redirect('sarpras/barang');
    }

    private function _save_inventaris($id)
    {
        $this->load->model('sarpras/Sarpras_aset_model', 'm_aset');
        $barang_id = (int) $this->input->post('barang_id');
        $ruangan_id = (int) $this->input->post('ruangan_id');
        $kode = trim((string) $this->input->post('kode_aset', true));
        $jumlah_input = $this->input->post('jumlah');
        $kondisi = in_array($this->input->post('kondisi'), Sarpras_model::KONDISI, true) ? $this->input->post('kondisi') : 'BAIK';
        $status_aset = in_array($this->input->post('status_aset'), Sarpras_model::STATUS_ASET, true) ? $this->input->post('status_aset') : 'AKTIF';

        if ($barang_id <= 0 || $kode === '') {
            $this->_respond_inventaris_save(false, 'Barang dan kode aset wajib diisi.', 422);
            return;
        }
        if (!$this->db->field_exists('jumlah', 'sarpras_aset')) {
            $this->_respond_inventaris_save(false, 'Kolom jumlah belum tersedia. Terapkan migration 202612070002_sarpras_aset_jumlah.sql terlebih dahulu.', 503);
            return;
        }
        $jumlah = $this->_parse_inventaris_quantity($jumlah_input);
        if ($jumlah === null) {
            $this->_respond_inventaris_save(false, 'Jumlah harus berupa bilangan bulat antara 1 dan 4.294.967.295.', 422);
            return;
        }
        if (!$this->db->get_where('sarpras_barang', ['id' => $barang_id])->row()) {
            $this->_respond_inventaris_save(false, 'Master barang tidak ditemukan. Perbarui halaman lalu pilih barang yang tersedia.', 422);
            return;
        }
        if ($ruangan_id > 0 && !$this->db->get_where('sarpras_ruangan', ['id' => $ruangan_id])->row()) {
            $this->_respond_inventaris_save(false, 'Ruangan tidak ditemukan. Perbarui halaman lalu pilih ruangan yang tersedia.', 422);
            return;
        }
        if ($id > 0 && !$this->db->select('id')->get_where('sarpras_aset', ['id' => $id])->row()) {
            $this->_respond_inventaris_save(false, 'Data aset tidak ditemukan atau sudah dihapus.', 404);
            return;
        }
        if ($this->m_aset->code_exists($kode, $id ?: null)) {
            $this->_respond_inventaris_save(false, 'Kode aset sudah digunakan.', 409);
            return;
        }

        $payload = [
            'barang_id'        => $barang_id,
            'ruangan_id'       => $ruangan_id > 0 ? $ruangan_id : null,
            'jumlah'           => (int) $jumlah,
            'kode_aset'        => $kode,
            'nomor_inventaris' => trim((string) $this->input->post('nomor_inventaris', true)) ?: null,
            'nomor_seri'       => trim((string) $this->input->post('nomor_seri', true)) ?: null,
            'tahun_perolehan'  => ((int) $this->input->post('tahun_perolehan')) ?: (int) date('Y'),
            'sumber_dana'      => trim((string) $this->input->post('sumber_dana', true)) ?: null,
            'harga_perolehan'  => is_numeric($this->input->post('harga_perolehan')) ? (float) $this->input->post('harga_perolehan') : null,
            'kondisi'          => $kondisi,
            'status_aset'      => $status_aset,
            'catatan'          => trim((string) $this->input->post('catatan', true)) ?: null,
        ];
        $this->db->trans_begin();
        $saved_id = $this->_upsert_row('sarpras_aset', $id, $payload);
        if ($saved_id <= 0 || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            $this->_respond_inventaris_save(false, 'Data inventaris gagal disimpan. Periksa data dan koneksi database, lalu coba kembali.', 500);
            return;
        }
        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();
            $this->_respond_inventaris_save(false, 'Transaksi penyimpanan inventaris tidak berhasil dikonfirmasi.', 500);
            return;
        }
        $this->_respond_inventaris_save(true, 'Data Inventaris Aset berhasil disimpan.');
    }

    private function _save_inventaris_bulk()
    {
        $this->load->model('sarpras/Sarpras_aset_model', 'm_aset');
        if (!$this->db->field_exists('jumlah', 'sarpras_aset')) {
            $this->_respond_inventaris_save(false, 'Kolom jumlah belum tersedia. Terapkan migration 202612070002_sarpras_aset_jumlah.sql terlebih dahulu.', 503);
            return;
        }

        $barang_id_input = $this->input->post('barang_id');
        $barang_text = is_scalar($barang_id_input) ? trim((string) $barang_id_input) : '';
        $jumlah = $this->_parse_inventaris_quantity($this->input->post('jumlah'));
        $kondisi_input = $this->input->post('kondisi');
        $status_input = $this->input->post('status_aset');
        $kondisi = is_string($kondisi_input) ? $kondisi_input : '';
        $status_aset = is_string($status_input) ? $status_input : '';
        $room_input = $this->input->post('ruangan_ids');

        if (!preg_match('/^[1-9][0-9]*$/D', $barang_text)
            || strlen($barang_text) > 10
            || (strlen($barang_text) === 10 && strcmp($barang_text, '4294967295') > 0)) {
            $this->_respond_inventaris_save(false, 'Pilih master barang yang valid.', 422);
            return;
        }
        $barang_id = (int) $barang_text;
        if ($jumlah === null) {
            $this->_respond_inventaris_save(false, 'Jumlah per ruangan harus berupa bilangan bulat antara 1 dan 4.294.967.295.', 422);
            return;
        }
        if (!in_array($kondisi, Sarpras_model::KONDISI, true)
            || !in_array($status_aset, ['AKTIF', 'DIPINJAM', 'DIPERBAIKI', 'HILANG'], true)) {
            $this->_respond_inventaris_save(false, 'Kondisi atau status aset tidak valid untuk input massal.', 422);
            return;
        }
        if (!is_array($room_input) || !$room_input) {
            $this->_respond_inventaris_save(false, 'Pilih minimal satu ruangan.', 422);
            return;
        }

        $room_ids = [];
        foreach ($room_input as $room_value) {
            $room_text = is_scalar($room_value) ? trim((string) $room_value) : '';
            if (!preg_match('/^[1-9][0-9]*$/D', $room_text)
                || strlen($room_text) > 10
                || (strlen($room_text) === 10 && strcmp($room_text, '4294967295') > 0)) {
                $this->_respond_inventaris_save(false, 'Daftar ruangan berisi pilihan yang tidak valid.', 422);
                return;
            }
            $room_ids[(int) $room_text] = (int) $room_text;
        }
        $room_ids = array_values($room_ids);
        sort($room_ids, SORT_NUMERIC);

        if (!$this->db->get_where('sarpras_barang', ['id' => $barang_id])->row()) {
            $this->_respond_inventaris_save(false, 'Master barang tidak ditemukan. Perbarui halaman lalu pilih barang yang tersedia.', 422);
            return;
        }
        $this->db->reset_query();
        $valid_rooms = $this->db->select('id')
            ->where_in('id', $room_ids)
            ->where('status', 'AKTIF')
            ->get('sarpras_ruangan')
            ->result_array();
        if (count($valid_rooms) !== count($room_ids)) {
            $this->_respond_inventaris_save(false, 'Satu atau beberapa ruangan tidak aktif atau tidak ditemukan. Muat ulang halaman lalu pilih kembali.', 422);
            return;
        }

        if (!$this->db->trans_begin()) {
            $this->_respond_inventaris_save(false, 'Transaksi input inventaris massal tidak dapat dimulai.', 500);
            return;
        }
        foreach ($room_ids as $room_id) {
            $payload = [
                'barang_id' => $barang_id,
                'ruangan_id' => $room_id,
                'kode_aset' => $this->_generate_bulk_asset_code(),
                'jumlah' => $jumlah,
                'tahun_perolehan' => (int) date('Y'),
                'kondisi' => $kondisi,
                'status_aset' => $status_aset,
            ];
            $result = $this->m_aset->add_quantity_to_room($payload, $jumlah);
            if ($result === false || !$this->db->trans_status()) {
                $this->db->trans_rollback();
                $this->_respond_inventaris_save(false, 'Input inventaris massal gagal disimpan. Periksa koneksi database dan coba kembali.', 500);
                return;
            }
            if (!$result['success']) {
                $this->db->trans_rollback();
                $this->_respond_inventaris_save(false, 'Jumlah di salah satu ruangan akan melebihi batas penyimpanan. Tidak ada perubahan yang disimpan.', 422);
                return;
            }
        }
        if (!$this->db->trans_status() || !$this->db->trans_commit()) {
            $this->db->trans_rollback();
            $this->_respond_inventaris_save(false, 'Transaksi input inventaris massal tidak berhasil dikonfirmasi.', 500);
            return;
        }

        $total_quantity = $jumlah * count($room_ids);
        $this->_respond_inventaris_save(
            true,
            number_format($total_quantity, 0, ',', '.') . ' unit berhasil dicatat ke ' . count($room_ids) . ' ruangan (' . number_format($jumlah, 0, ',', '.') . ' unit per ruangan).'
        );
    }

    private function _parse_inventaris_quantity($value)
    {
        $text = is_scalar($value) ? trim((string) $value) : '';
        $normalized = ltrim($text, '0');
        if (!preg_match('/^[0-9]+$/D', $text) || $normalized === ''
            || strlen($normalized) > 10
            || (strlen($normalized) === 10 && strcmp($normalized, '4294967295') > 0)) {
            return null;
        }
        return (int) $normalized;
    }

    private function _generate_bulk_asset_code()
    {
        return 'AST-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(6)));
    }

    private function _respond_inventaris_save($success, $message, $status = 200)
    {
        if ($this->input->is_ajax_request()) {
            $this->output->set_status_header($status)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['success' => (bool) $success, 'message' => $message]));
            return;
        }
        $this->session->set_flashdata($success ? 'success' : 'error', $message);
        redirect('sarpras/inventaris');
    }

    private function _save_asset_condition()
    {
        $id = (int) $this->input->post('id');
        $kondisi = (string) $this->input->post('kondisi');
        if ($id <= 0 || !in_array($kondisi, Sarpras_model::KONDISI, true)) {
            $this->session->set_flashdata('error', 'Data kondisi tidak valid.');
            redirect('sarpras/inventaris');
            return;
        }

        $aset = $this->db->get_where('sarpras_aset', ['id' => $id])->row();
        if (!$aset) {
            $this->session->set_flashdata('error', 'Aset tidak ditemukan.');
            redirect('sarpras/inventaris');
            return;
        }

        $update = ['kondisi' => $kondisi];
        if ($this->db->field_exists('updated_at', 'sarpras_aset')) {
            $update['updated_at'] = date('Y-m-d H:i:s');
        }
        $this->db->where('id', $id)->update('sarpras_aset', $update);

        if ($this->db->table_exists('sarpras_riwayat_kondisi')) {
            $user = $this->sarpras_access->current_user();
            $this->db->insert('sarpras_riwayat_kondisi', [
                'aset_id'             => $id,
                'kondisi'             => $kondisi,
                'tanggal_pemeriksaan' => date('Y-m-d H:i:s'),
                'pemeriksa_id'        => $user ? (int) $user['id'] : null,
                'catatan'             => trim((string) $this->input->post('catatan', true)) ?: ('Diubah dari ' . $aset->kondisi . ' ke ' . $kondisi),
            ]);
        }

        $this->session->set_flashdata('success', 'Kondisi aset berhasil diperbarui.');
        redirect('sarpras/inventaris');
    }

    private function _save_asset_move()
    {
        $id = (int) $this->input->post('id');
        $ruangan_tujuan_id = (int) $this->input->post('ruangan_tujuan_id');
        if ($id <= 0 || $ruangan_tujuan_id <= 0) {
            $this->session->set_flashdata('error', 'Aset dan ruangan tujuan wajib dipilih.');
            redirect('sarpras/inventaris');
            return;
        }

        $aset = $this->db->get_where('sarpras_aset', ['id' => $id])->row();
        if (!$aset) {
            $this->session->set_flashdata('error', 'Aset tidak ditemukan.');
            redirect('sarpras/inventaris');
            return;
        }

        $update = ['ruangan_id' => $ruangan_tujuan_id];
        if ($this->db->field_exists('updated_at', 'sarpras_aset')) {
            $update['updated_at'] = date('Y-m-d H:i:s');
        }
        $this->db->where('id', $id)->update('sarpras_aset', $update);

        if ($this->db->table_exists('sarpras_mutasi')) {
            $user = $this->sarpras_access->current_user();
            $this->db->insert('sarpras_mutasi', [
                'aset_id'           => $id,
                'ruangan_asal_id'   => $aset->ruangan_id,
                'ruangan_tujuan_id' => $ruangan_tujuan_id,
                'tanggal_mutasi'    => date('Y-m-d H:i:s'),
                'petugas_id'        => $user ? (int) $user['id'] : null,
                'alasan'            => trim((string) $this->input->post('alasan', true)) ?: 'Mutasi ruangan via Modul Sarpras',
            ]);
        }

        $this->session->set_flashdata('success', 'Aset berhasil dipindahkan ke ruangan baru.');
        redirect('sarpras/inventaris');
    }

    private function _upsert_row($table, $id, array $payload)
    {
        $now = date('Y-m-d H:i:s');
        $filtered = [];
        foreach ($payload as $col => $val) {
            if ($this->db->field_exists($col, $table)) {
                $filtered[$col] = $val;
            }
        }
        if ($id > 0) {
            if ($this->db->field_exists('updated_at', $table)) {
                $filtered['updated_at'] = $now;
            }
            $this->db->where('id', $id)->update($table, $filtered);
            return $id;
        }
        if ($this->db->field_exists('created_at', $table)) {
            $filtered['created_at'] = $now;
        }
        if ($this->db->field_exists('updated_at', $table)) {
            $filtered['updated_at'] = $now;
        }
        $this->db->insert($table, $filtered);
        return $this->db->insert_id();
    }
}
