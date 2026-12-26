<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggaran_model extends CI_Model {
    private static $_schema_checked = false;
    private static $_has_semester_col = null;

    public function __construct() {
        parent::__construct();
        $this->load->helper('semester');
        $this->ensure_semester_schema();
    }

    /**
     * Memastikan kolom semester tersedia di tbl_pelanggaran_siswa.
     * Semua data historis lama otomatis bertanda 'Ganjil' (history utuh, tidak dihapus).
     */
    public function ensure_semester_schema() {
        if (self::$_schema_checked) {
            return;
        }
        self::$_schema_checked = true;

        if (!$this->db->table_exists('tbl_pelanggaran_siswa')) {
            self::$_has_semester_col = false;
            return;
        }

        $col_q = @$this->db->query("SHOW COLUMNS FROM `tbl_pelanggaran_siswa` LIKE 'semester'");
        if (!$col_q || $col_q->num_rows() === 0) {
            $this->db->query("ALTER TABLE tbl_pelanggaran_siswa ADD COLUMN semester VARCHAR(10) NOT NULL DEFAULT 'Ganjil' AFTER pelanggaran_tgl");
            @$this->db->query("ALTER TABLE tbl_pelanggaran_siswa ADD INDEX idx_pelanggaran_siswa_sem (nim, semester, pelanggaran_tgl)");
            $col_q = @$this->db->query("SHOW COLUMNS FROM `tbl_pelanggaran_siswa` LIKE 'semester'");
        }
        self::$_has_semester_col = ($col_q && $col_q->num_rows() > 0);
    }

    public function has_semester_column() {
        if (self::$_has_semester_col === null) {
            $this->ensure_semester_schema();
        }
        return (bool) self::$_has_semester_col;
    }

    private function _apply_semester_filter($alias, $semester = 'active') {
        if ($semester === 'all' || $semester === null || $semester === '') {
            return;
        }
        if (!$this->has_semester_column()) {
            return;
        }
        $target = ($semester === 'active')
            ? get_semester_aktif($this)
            : normalize_semester_name($semester, get_semester_aktif($this));
        $col = ($alias !== '') ? ($alias . '.semester') : 'semester';
        $this->db->where($col, $target);
    }
    
    public function get_all_pelanggaran(){
        return $this->db->get('tbl_pelanggaran');
    }
    
    public function get_active_pelanggaran(){
        $this->db->where('status', 'aktif');
        return $this->db->get('tbl_pelanggaran');
    }

    public function get_all_reward(){
        return $this->db->get('tbl_reward');
    }

    function get_kesiangan($tanggal = null, $rombel_id = null) {
        // Tampilkan daftar siswa yang melakukan pelanggaran kesiangan
        // Default: pelanggaran_id = 53 untuk kesiangan
        $this->db->select('a.nim, a.nama, r.rombel_nama, b.pelanggaran_tgl, b.pelanggaran_id');
        $this->db->from('tbl_pelanggaran_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_rombel r', 'r.rombel_id = a.rombel_id');
        $this->db->where('b.pelanggaran_id', 53);

        // Filter opsional per tanggal (contoh: '2025' atau '2025-06' atau '2025-06-17')
        if ($tanggal !== null) {
            $this->db->like('b.pelanggaran_tgl', $tanggal);
        }

        // Filter opsional per rombel/kelas
        if ($rombel_id !== null) {
            $this->db->where('a.rombel_id', $rombel_id);
        }

        $this->db->order_by('b.pelanggaran_tgl', 'DESC');
        return $this->db->get();
    }


    public function get_pelanggaran($tanggal = null) {
        // Join tabel terkait
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
        $this->db->join('tbl_guru d', 'd.guru_nip = b.guru_nip');
         $this->db->join('tbl_rombel e', 'e.rombel_id = a.rombel_id');

        // Filter tanggal jika diisi (hanya tahun berjalan)
        if ($tanggal !== null) {
            // Gunakan LIKE dengan 'after' untuk filter tahun yang lebih akurat
            $this->db->like('b.pelanggaran_tgl', $tanggal, 'after'); // contoh: '2025' untuk filter tahun 2025
        }
        $this->db->order_by('b.pelanggaran_tgl','desc');
        // Ambil data dari tabel utama
        return $this->db->get('tbl_pelanggaran_siswa b');
    }

    public function get_pelanggaran_siswa($siswa, $tanggal = null, $semester = 'all') {
        $this->db->select('b.*, c.pelanggaran_nama, COALESCE(b.pelanggaran_point, c.pelanggaran_point) as pelanggaran_point, a.nama as siswa_nama');
        // Join tabel terkait
        $this->db->where('a.nim', $siswa);
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');

        if ($tanggal !== null) {
            $this->db->like('b.pelanggaran_tgl', $tanggal); // contoh: '2025-06'
        }
        $this->_apply_semester_filter('b', $semester);

        // Ambil data dari tabel utama
        return $this->db->get('tbl_pelanggaran_siswa b');
    }

    public function get_pelanggaran_siswa_period($siswa, $start_date, $end_date, $semester = 'all') {
        $this->db->select('b.*, c.pelanggaran_nama, COALESCE(b.pelanggaran_point, c.pelanggaran_point) as pelanggaran_point, a.nama as siswa_nama, d.guru_namalengkap');
        // Join tabel terkait
        $this->db->where('a.nim', $siswa);
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
        $this->db->join('tbl_guru d', 'd.guru_nip = b.guru_nip', 'left');
        
        // Filter berdasarkan periode tanggal
        if (!empty($start_date)) {
            $this->db->where('b.pelanggaran_tgl >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('b.pelanggaran_tgl <=', $end_date);
        }
        $this->_apply_semester_filter('b', $semester);
        
        // Urutkan berdasarkan tanggal terbaru
        $this->db->order_by('b.pelanggaran_tgl', 'DESC');

        // Ambil data dari tabel utama
        return $this->db->get('tbl_pelanggaran_siswa b');
    }

    

    public function get_reward_siswa($siswa, $tanggal = null) {
        // Join tabel terkait
        $this->db->where('a.nim', $siswa);
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_reward c', 'c.reward_id = b.reward_id');

        // Filter berdasarkan tanggal jika diberikan
        if ($tanggal !== null) {
            $this->db->like('b.reward_tgl', $tanggal); // contoh: '2025' untuk filter tahun
        }

        // Ambil data dari tabel utama
        return $this->db->get('tbl_reward_siswa b');
    }

    public function get_reward_siswa_period($siswa, $start_date, $end_date) {
        $this->db->select('b.*, c.*, a.*, d.guru_namalengkap');
        // Join tabel terkait
        $this->db->where('a.nim', $siswa);
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_reward c', 'c.reward_id = b.reward_id');
        $this->db->join('tbl_guru d', 'd.guru_nip = b.guru_nip', 'left');
        
        // Filter berdasarkan periode tanggal
        if (!empty($start_date)) {
            $this->db->where('b.reward_tgl >=', $start_date);
        }
        if (!empty($end_date)) {
            $this->db->where('b.reward_tgl <=', $end_date);
        }
        
        // Urutkan berdasarkan tanggal terbaru
        $this->db->order_by('b.reward_tgl', 'DESC');

        // Ambil data dari tabel utama
        return $this->db->get('tbl_reward_siswa b');
    }

     public function get_reward_siswa_all($tanggal = null) {
        // Join tabel terkait
        $this->db->where('a.status', '1');
        if ($tanggal !== null) {    
            $this->db->like('b.reward_tgl', $tanggal); // contoh: '2025-06'
        }
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_reward c', 'c.reward_id = b.reward_id');

        // Ambil data dari tabel utama
        return $this->db->get('tbl_reward_siswa b');
    }
    function get_siswa_all($kelas){
        $this->db->where('a.status','1');
        $this->db->where('b.rombel_id',$kelas);
        $this->db->join('tbl_rombel b','b.rombel_id = a.rombel_id');
        $this->db->order_by('a.nama', 'asc');
        $this->db->select('a.*, b.rombel_nama, b.kelas, b.walikelas_id');
        return $this->db->get('tbl_siswa a');
    }

    public function get_all_siswa() {
        try {
            $this->db->where('a.status','1');
            $this->db->join('tbl_rombel b','b.rombel_id = a.rombel_id');
            $this->db->order_by('b.no_urut', 'asc');
            $this->db->order_by('a.nama', 'asc');
            $this->db->select('a.*, b.rombel_nama, b.kelas, b.walikelas_id');
            
            $query = $this->db->get('tbl_siswa a');
            

            
            return $query;
        } catch (Exception $e) {
            log_message('error', 'Error in get_all_siswa: ' . $e->getMessage());
            return false;
        }
    }

    public function get_all_siswa_paginated($limit, $offset) {
        try {
            $this->db->where('a.status','1');
            $this->db->join('tbl_rombel b','b.rombel_id = a.rombel_id');
            $this->db->order_by('b.no_urut', 'asc');
            $this->db->order_by('a.nama', 'asc');
            $this->db->select('a.*, b.rombel_nama, b.kelas, b.walikelas_id');
            $this->db->limit($limit, $offset);
            
            $query = $this->db->get('tbl_siswa a');
            
            return $query;
        } catch (Exception $e) {
            log_message('error', 'Error in get_all_siswa_paginated: ' . $e->getMessage());
            return false;
        }
    }

    public function count_all_siswa() {
        try {
            $this->db->where('a.status','1');
            $this->db->join('tbl_rombel b','b.rombel_id = a.rombel_id');
            $this->db->select('COUNT(*) as total');
            
            $query = $this->db->get('tbl_siswa a');
            $result = $query->row();
            
            return $result ? $result->total : 0;
        } catch (Exception $e) {
            log_message('error', 'Error in count_all_siswa: ' . $e->getMessage());
            return 0;
        }
    }

    public function count_all_siswa_filtered($search = null, $rombel_filter = null) {
        try {
            $this->db->where('a.status','1');
            $this->db->join('tbl_rombel b','b.rombel_id = a.rombel_id');
            $this->db->select('COUNT(*) as total');
            
            // Filter berdasarkan pencarian
            if ($search) {
                $this->db->group_start();
                $this->db->like('LOWER(a.nama)', strtolower($search));
                $this->db->or_like('a.nim', $search);
                $this->db->group_end();
            }
            
            // Filter berdasarkan rombel
            if ($rombel_filter) {
                $this->db->where('a.rombel_id', $rombel_filter);
            }
            
            $query = $this->db->get('tbl_siswa a');
            $result = $query->row();
            
            return $result ? $result->total : 0;
        } catch (Exception $e) {
            log_message('error', 'Error in count_all_siswa_filtered: ' . $e->getMessage());
            return 0;
        }
    }

    public function get_all_siswa_paginated_filtered($limit, $offset, $search = null, $rombel_filter = null) {
        try {
            $this->db->where('a.status','1');
            $this->db->join('tbl_rombel b','b.rombel_id = a.rombel_id');
            $this->db->order_by('b.no_urut', 'asc');
            $this->db->order_by('a.nama', 'asc');
            $this->db->select('a.*, b.rombel_nama, b.kelas, b.walikelas_id');
            
            // Filter berdasarkan pencarian
            if ($search) {
                $this->db->group_start();
                $this->db->like('LOWER(a.nama)', strtolower($search));
                $this->db->or_like('a.nim', $search);
                $this->db->group_end();
            }
            
            // Filter berdasarkan rombel
            if ($rombel_filter) {
                $this->db->where('a.rombel_id', $rombel_filter);
            }
            
            $this->db->limit($limit, $offset);
            
            $query = $this->db->get('tbl_siswa a');
            
            return $query;
        } catch (Exception $e) {
            log_message('error', 'Error in get_all_siswa_paginated_filtered: ' . $e->getMessage());
            return false;
        }
    }

    function get_siswa($siswa){
        // $this->db->where('a.status','1');
        $this->db->where('b.nim',$siswa);
        $this->db->join('tbl_siswa b','b.rombel_id = a.rombel_id');
        // $this->db->join('tbl_guru c','c.guru_nip = a.walikelas_id');
        return $this->db->get('tbl_rombel a');
    }


    function get_guru($nip){
        return $this->db->get_where('tbl_guru', ['guru_id' => $nip]);
    }

    function get_pelanggaran_by_rombel($rombel_id, $tanggal = null, $end_date = null) {
        $this->db->select('b.*, c.pelanggaran_nama, COALESCE(b.pelanggaran_point, c.pelanggaran_point) as pelanggaran_point');
        // Join tabel terkait
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_rombel e', 'e.rombel_id = a.rombel_id');
        
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
        $this->db->join('tbl_guru d', 'd.guru_nip = b.guru_nip', 'left');
        $this->db->where('a.rombel_id', $rombel_id);

        // Filter tanggal
        if ($end_date !== null) {
            $this->db->where('b.pelanggaran_tgl >=', $tanggal);
            $this->db->where('b.pelanggaran_tgl <=', $end_date);
        } elseif ($tanggal !== null) {
            $this->db->like('b.pelanggaran_tgl', $tanggal); // contoh: '2025-06'
        }

        // Ambil data dari tabel utama
        return $this->db->get('tbl_pelanggaran_siswa b');
    }

    function get_reward_by_rombel($rombel_id, $tanggal = null, $end_date = null) {
        $this->db->select('b.*, c.reward_nama, c.reward_point');
        // Join tabel terkait
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_rombel e', 'e.rombel_id = a.rombel_id');

        $this->db->join('tbl_reward c', 'c.reward_id = b.reward_id');
        $this->db->join('tbl_guru d', 'd.guru_nip = b.guru_nip', 'left');
        $this->db->where('a.rombel_id', $rombel_id);

        // Filter tanggal
        if ($end_date !== null) {
            $this->db->where('b.reward_tgl >=', $tanggal);
            $this->db->where('b.reward_tgl <=', $end_date);
        } elseif ($tanggal !== null) {
            $this->db->like('b.reward_tgl', $tanggal);
        }

        // Ambil data dari tabel utama
        return $this->db->get('tbl_reward_siswa b');
    }

    public function count_pelanggaran_bulan($bulan, $tahun = '2025') {
        $bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);
        $this->db->like('b.pelanggaran_tgl', "$tahun-$bulan");
        return $this->db->get('tbl_pelanggaran_siswa b')->num_rows();
    }

    public function count_reward_bulan($bulan, $tahun = '2025') {
        $bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);
        $this->db->like('b.reward_tgl', "$tahun-$bulan");
        return $this->db->get('tbl_reward_siswa b')->num_rows();
    }

    public function get_top_reward_siswa($tahun = '2025') {
        $this->db->select('a.nama, a.nim, a.foto, SUM(c.reward_point) as total_point');
        $this->db->from('tbl_reward_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_reward c', 'c.reward_id = b.reward_id');
        $this->db->like('b.reward_tgl', $tahun);
        $this->db->group_by('a.nim');
        $this->db->order_by('total_point', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        return $query->row();
    }

    public function get_top_pelanggaran_siswa($tahun = '2025') {
        $this->db->select('a.nama, a.nim, a.foto, SUM(COALESCE(b.pelanggaran_point, c.pelanggaran_point)) as total_point');
        $this->db->from('tbl_pelanggaran_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
        $this->db->like('b.pelanggaran_tgl', $tahun);
        $this->db->group_by('a.nim');
        $this->db->order_by('total_point', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        return $query->row();
    }

    // Mendapatkan jenis pelanggaran paling sering dilakukan pada periode & semester tertentu
    public function get_top_pelanggaran_types($startDate = null, $endDate = null, $rombelId = null, $limit = 10, $semester = 'active') {
        $this->db->select('c.pelanggaran_nama, COUNT(b.id) as jumlah');
        $this->db->from('tbl_pelanggaran_siswa b');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        
        if (!empty($startDate)) {
            $this->db->where('b.pelanggaran_tgl >=', $startDate);
        }
        if (!empty($endDate)) {
            $this->db->where('b.pelanggaran_tgl <=', $endDate);
        }
        if (!empty($rombelId)) {
            $this->db->where('a.rombel_id', $rombelId);
        }
        $this->_apply_semester_filter('b', $semester);
        
        $this->db->group_by('b.pelanggaran_id');
        $this->db->order_by('jumlah', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int)$limit);
        }
        return $this->db->get();
    }

    // Rekap pelanggaran per siswa berdasarkan periode tanggal & semester (default semester aktif: mulai 0 di semester baru)
    public function get_rekap_pelanggaran_period($startDate = null, $endDate = null, $kelas = null, $limit = null, $semester = 'active') {
        $this->db->select('c.*, b.pelanggaran_tgl, a.nim, a.nama, a.foto, b2.rombel_nama, SUM(COALESCE(b.pelanggaran_point, c.pelanggaran_point)) as total_point');
        $this->db->from('tbl_pelanggaran_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_rombel b2', 'b2.rombel_id = a.rombel_id');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
        $this->db->where('a.status', '1');
        if (!empty($kelas)) {
            $this->db->where('a.rombel_id', $kelas);
        }
        if (!empty($startDate)) {
            $this->db->where('b.pelanggaran_tgl >=', $startDate);
        }
        if (!empty($endDate)) {
            $this->db->where('b.pelanggaran_tgl <=', $endDate);
        }
        $this->_apply_semester_filter('b', $semester);
        $this->db->group_by('a.nim');
        $this->db->order_by('total_point', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int)$limit);
        }
        return $this->db->get();
    }

    // Rekap reward per siswa berdasarkan periode tanggal (opsional filter kelas)
    public function get_rekap_reward_period($startDate = null, $endDate = null, $kelas = null, $limit = null) {
        $this->db->select('c.*, b.reward_tgl, a.nim, a.nama, a.foto, b2.rombel_nama, SUM(c.reward_point) as total_point');
        $this->db->from('tbl_reward_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_rombel b2', 'b2.rombel_id = a.rombel_id');
        $this->db->join('tbl_reward c', 'c.reward_id = b.reward_id');
        $this->db->where('a.status', '1');
        if (!empty($kelas)) {
            $this->db->where('a.rombel_id', $kelas);
        }
        if (!empty($startDate)) {
            $this->db->where('b.reward_tgl >=', $startDate);
        }
        if (!empty($endDate)) {
            $this->db->where('b.reward_tgl <=', $endDate);
        }
        $this->db->group_by('a.nim');
        $this->db->order_by('total_point', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int)$limit);
        }
        return $this->db->get();
    }

    function search_siswa($keyword) {
        $this->db->like('nama', $keyword);
        $this->db->or_like('nim', $keyword);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'asc');
        return $this->db->get('tbl_siswa');
    }

    function get_siswa_by_nim($nim) {
        try {
            if (is_array($nim)) {
                $this->db->where_in('a.nim', $nim);
            } else {
                $this->db->where('a.nim', $nim);
            }
            $this->db->where('a.status', '1');
            $this->db->join('tbl_rombel b', 'b.rombel_id = a.rombel_id');
            $this->db->select('a.nim, a.nama, a.status, b.rombel_nama as rombel, a.foto');
            
            $query = $this->db->get('tbl_siswa a');
            
            if (is_array($nim)) {
                return $query->result();
            } else {
                return $query->row();
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_siswa_by_nim: ' . $e->getMessage());
            return false;
        }
    }
    public function count_violation_repetition($nim, $pelanggaran_id, $semester = 'active') {
        $this->db->where('nim', $nim);
        $this->db->where('pelanggaran_id', $pelanggaran_id);
        $this->_apply_semester_filter('', $semester);
        return $this->db->count_all_results('tbl_pelanggaran_siswa');
    }

    function get_or_create_pelanggaran($nama_pelanggaran, $poin) {
        // Check if violation type already exists
        $existing = $this->db->get_where('tbl_pelanggaran', array('pelanggaran_nama' => $nama_pelanggaran))->row();
        
        if ($existing) {
            return $existing->pelanggaran_id;
        }
        
        // Create new violation type
        $data = array(
            'pelanggaran_nama' => $nama_pelanggaran,
            'pelanggaran_point' => $poin,
            'update_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert('tbl_pelanggaran', $data);
        return $this->db->insert_id();
    }

    function insert_pelanggaran_siswa($data) {
        if ($this->db->field_exists('semester', 'tbl_pelanggaran_siswa') && empty($data['semester'])) {
            $data['semester'] = get_semester_aktif($this);
        }
        return $this->db->insert('tbl_pelanggaran_siswa', $data);
    }

    public function get_rekap_reward($tahun = null) {
        $this->db->select('c.*,b.reward_tgl, a.nim, a.nama, b2.rombel_nama, SUM(c.reward_point) as total_point');
        $this->db->from('tbl_reward_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_rombel b2', 'b2.rombel_id = a.rombel_id');
        $this->db->join('tbl_reward c', 'c.reward_id = b.reward_id');
       
        if ($tahun !== null) {
            $this->db->like('b.reward_tgl', $tahun);
        }
        $this->db->group_by('a.nim');
        $this->db->order_by('total_point', 'DESC');
        return $this->db->get();
    }

    public function get_rekap_pelanggaran($tahun = null, $semester = 'active') {
        $active = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();

        $this->db->select('c.*,b.pelanggaran_tgl, a.nim, a.nama, b2.rombel_nama, SUM(IF(b.pelanggaran_point > 0, b.pelanggaran_point, c.pelanggaran_point)) as total_point');
        $this->db->from('tbl_pelanggaran_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_rombel b2', 'b2.rombel_id = a.rombel_id');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
       
        // Jika tahun tidak ditentukan, gunakan tahun ajaran aktif, jika ada maka parsing tahun tersebut
        $tahun_dipilih = $tahun ? $tahun : ($active ? $active->tahun_ajaran : null);
        
        if ($tahun_dipilih) {
            $parts = explode('-', str_replace(' ', '', $tahun_dipilih));
            if (count($parts) == 1) {
                $parts = explode('/', str_replace(' ', '', $tahun_dipilih));
            }
            if (count($parts) >= 2) {
                $year_start = $parts[0];
                $year_end = $parts[1];
                $this->db->where('b.pelanggaran_tgl >=', $year_start . '-07-01');
                $this->db->where('b.pelanggaran_tgl <=', $year_end . '-06-30');
            } else {
                $this->db->like('b.pelanggaran_tgl', $tahun_dipilih, 'after');
            }
        }
        $this->_apply_semester_filter('b', $semester);
        $this->db->group_by('a.nim');
        $this->db->having('total_point >', 0);
        $this->db->order_by('total_point', 'DESC');
        return $this->db->get();
    }

    public function get_rekap_pelanggaran_by_kelas($kelas, $tahun = null, $semester = 'active') {
        // Ambil tahun ajaran aktif dulu sebelum build query utama
        $active = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();

        $this->db->select('c.*,b.pelanggaran_tgl, a.nim, a.nama, b2.rombel_nama, SUM(IF(b.pelanggaran_point > 0, b.pelanggaran_point, c.pelanggaran_point)) as total_point');
        $this->db->from('tbl_pelanggaran_siswa b');
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_rombel b2', 'b2.rombel_id = a.rombel_id');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
        $this->db->where('a.rombel_id', $kelas);
       
        // Jika tahun tidak ditentukan, gunakan tahun ajaran aktif, jika ada maka parsing tahun tersebut
        $tahun_dipilih = $tahun ? $tahun : ($active ? $active->tahun_ajaran : null);
        
        if ($tahun_dipilih) {
            $parts = explode('-', str_replace(' ', '', $tahun_dipilih));
            if (count($parts) == 1) {
                $parts = explode('/', str_replace(' ', '', $tahun_dipilih));
            }
            if (count($parts) >= 2) {
                $year_start = $parts[0];
                $year_end = $parts[1];
                $this->db->where('b.pelanggaran_tgl >=', $year_start . '-07-01');
                $this->db->where('b.pelanggaran_tgl <=', $year_end . '-06-30');
            } else {
                $this->db->like('b.pelanggaran_tgl', $tahun_dipilih, 'after');
            }
        }
        $this->_apply_semester_filter('b', $semester);

        $this->db->group_by('a.nim');
        $this->db->having('total_point >', 0);
        $this->db->order_by('total_point', 'DESC');
        return $this->db->get();
    }

public function get_detail_pelanggaran_by_nims($nims, $tahun) {
        if (empty($nims)) {
            return [];
        }
        $this->db->select('b.nim, b.pelanggaran_tgl, c.pelanggaran_nama, COALESCE(b.pelanggaran_point, c.pelanggaran_point) as pelanggaran_point');
        $this->db->from('tbl_pelanggaran_siswa b');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');
        $this->db->where_in('b.nim', $nims);
        $this->db->like('b.pelanggaran_tgl', $tahun);
        $query = $this->db->get();
        return $query->result();
    }

    public function update_pelanggaran($id, $data) {
        $this->db->where('pelanggaran_id', $id);
        return $this->db->update('tbl_pelanggaran', $data);
    }

    public function get_kesiangan_pelanggaran_ids() {
        return array(111, 112, 53);
    }

    private function _normalize_kesiangan_filters($tahun = null, $semester = null, $bulan = null, $start_date = null, $end_date = null) {
        $norm_tahun = null;
        if ($tahun !== null && $tahun !== '' && $tahun !== 'semua' && preg_match('/^\d{4}$/', (string) $tahun)) {
            $norm_tahun = (string) $tahun;
        }

        $norm_semester = null;
        if (in_array($semester, array('ganjil', 'genap', 'semua'), true)) {
            $norm_semester = $semester;
        }

        $norm_bulan = null;
        if ($bulan !== null && $bulan !== '' && is_numeric($bulan)) {
            $b = (int) $bulan;
            if ($b >= 1 && $b <= 12) {
                $norm_bulan = $b;
            }
        }

        $norm_start = $this->_valid_date_or_null($start_date);
        $norm_end = $this->_valid_date_or_null($end_date);
        if ($norm_start !== null && $norm_end !== null && $norm_start > $norm_end) {
            $tmp = $norm_start;
            $norm_start = $norm_end;
            $norm_end = $tmp;
        }

        return array(
            'tahun' => $norm_tahun,
            'semester' => $norm_semester,
            'bulan' => $norm_bulan,
            'start_date' => $norm_start,
            'end_date' => $norm_end,
        );
    }

    private function _valid_date_or_null($date_str) {
        if ($date_str === null || $date_str === '') {
            return null;
        }
        $date_str = trim((string) $date_str);
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date_str, $m)) {
            return null;
        }
        if (!checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return null;
        }
        return $date_str;
    }

    private function _build_kesiangan_date_sql($alias, $filters) {
        $clauses = array();
        $params = array();

        if ($filters['start_date'] !== null || $filters['end_date'] !== null) {
            if ($filters['start_date'] !== null) {
                $clauses[] = "{$alias}.pelanggaran_tgl >= ?";
                $params[] = $filters['start_date'];
            }
            if ($filters['end_date'] !== null) {
                $clauses[] = "{$alias}.pelanggaran_tgl <= ?";
                $params[] = $filters['end_date'];
            }
            return array($clauses, $params);
        }

        $tahun = $filters['tahun'];
        $semester = $filters['semester'];
        $bulan = $filters['bulan'];

        if ($tahun !== null) {
            if ($bulan !== null) {
                $month_str = str_pad((string) $bulan, 2, '0', STR_PAD_LEFT);
                $last_day = date('t', strtotime($tahun . '-' . $month_str . '-01'));
                $clauses[] = "{$alias}.pelanggaran_tgl >= ?";
                $params[] = $tahun . '-' . $month_str . '-01';
                $clauses[] = "{$alias}.pelanggaran_tgl <= ?";
                $params[] = $tahun . '-' . $month_str . '-' . $last_day;
            } elseif ($semester === 'ganjil') {
                $clauses[] = "{$alias}.pelanggaran_tgl >= ?";
                $params[] = $tahun . '-07-01';
                $clauses[] = "{$alias}.pelanggaran_tgl <= ?";
                $params[] = $tahun . '-12-31';
            } elseif ($semester === 'genap') {
                $clauses[] = "{$alias}.pelanggaran_tgl >= ?";
                $params[] = $tahun . '-01-01';
                $clauses[] = "{$alias}.pelanggaran_tgl <= ?";
                $params[] = $tahun . '-06-30';
            } else {
                $clauses[] = "{$alias}.pelanggaran_tgl >= ?";
                $params[] = $tahun . '-01-01';
                $clauses[] = "{$alias}.pelanggaran_tgl <= ?";
                $params[] = $tahun . '-12-31';
            }
        } else {
            if ($bulan !== null) {
                $clauses[] = "MONTH({$alias}.pelanggaran_tgl) = ?";
                $params[] = $bulan;
            } elseif ($semester === 'ganjil') {
                $clauses[] = "MONTH({$alias}.pelanggaran_tgl) BETWEEN 7 AND 12";
            } elseif ($semester === 'genap') {
                $clauses[] = "MONTH({$alias}.pelanggaran_tgl) BETWEEN 1 AND 6";
            }
        }

        return array($clauses, $params);
    }

    public function get_rekap_kesiangan_per_kelas($tahun = null, $semester = null, $bulan = null, $start_date = null, $end_date = null, $rombel_id = null) {
        $filters = $this->_normalize_kesiangan_filters($tahun, $semester, $bulan, $start_date, $end_date);
        list($date_clauses, $date_params) = $this->_build_kesiangan_date_sql('ps', $filters);

        $join_date_sql = empty($date_clauses) ? '' : ' AND ' . implode(' AND ', $date_clauses);

        $sql = "SELECT r.rombel_id,
                       r.rombel_nama,
                       r.no_urut,
                       COALESCE(g.guru_namalengkap, '-') as nama_walikelas,
                       COUNT(DISTINCT CASE WHEN s.status = '1' THEN s.nim END) as total_siswa_kelas,
                       COALESCE(COUNT(ps.id), 0) as jumlah_kesiangan,
                       COUNT(DISTINCT ps.nim) as jumlah_siswa,
                       COALESCE(SUM(CASE WHEN ps.pelanggaran_id = 111 THEN 1 ELSE 0 END), 0) as jml_kurang_10,
                       COALESCE(SUM(CASE WHEN ps.pelanggaran_id IN (112, 53) THEN 1 ELSE 0 END), 0) as jml_lebih_10,
                       COALESCE(SUM(COALESCE(ps.pelanggaran_point, 0)), 0) as total_poin
                FROM tbl_rombel r
                JOIN tbl_tahunajaran ta ON ta.tahun_id = r.tahun_id
                LEFT JOIN tbl_guru g ON g.guru_id = r.walikelas_id
                LEFT JOIN tbl_siswa s ON s.rombel_id = r.rombel_id AND s.status = '1'
                LEFT JOIN tbl_pelanggaran_siswa ps ON ps.nim = s.nim AND ps.pelanggaran_id IN (111, 112, 53){$join_date_sql}
                WHERE ta.status = 'aktif'";

        $params = $date_params;
        if ($rombel_id !== null && $rombel_id !== '' && is_numeric($rombel_id)) {
            $sql .= " AND r.rombel_id = ?";
            $params[] = (int) $rombel_id;
        }

        $sql .= " GROUP BY r.rombel_id, r.rombel_nama, r.no_urut, g.guru_namalengkap
                  ORDER BY jumlah_kesiangan DESC, r.no_urut ASC";

        return $this->db->query($sql, $params);
    }

    public function get_detail_kesiangan_per_kelas($rombel_id, $tahun = null, $semester = null, $bulan = null, $start_date = null, $end_date = null) {
        $filters = $this->_normalize_kesiangan_filters($tahun, $semester, $bulan, $start_date, $end_date);
        list($date_clauses, $date_params) = $this->_build_kesiangan_date_sql('ps', $filters);

        $sql = "SELECT ps.id as pelanggaran_siswa_id,
                       s.nim,
                       s.nama,
                       r.rombel_nama,
                       ps.pelanggaran_tgl,
                       ps.pelanggaran_id,
                       COALESCE(ps.pelanggaran_point, 0) as pelanggaran_point,
                       ps.keterangan,
                       p.pelanggaran_nama,
                       COALESCE(MAX(gr.guru_namalengkap), ps.guru_nip, '-') as nama_pencatat
                FROM tbl_pelanggaran_siswa ps
                JOIN tbl_siswa s ON s.nim = ps.nim
                JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                LEFT JOIN tbl_pelanggaran p ON p.pelanggaran_id = ps.pelanggaran_id
                LEFT JOIN tbl_guru gr ON gr.guru_nip IS NOT NULL AND gr.guru_nip != '' AND gr.guru_nip = ps.guru_nip
                WHERE ps.pelanggaran_id IN (111, 112, 53)
                AND s.rombel_id = ?
                AND s.status = '1'";

        $params = array((int) $rombel_id);
        if (!empty($date_clauses)) {
            $sql .= ' AND ' . implode(' AND ', $date_clauses);
            $params = array_merge($params, $date_params);
        }

        $sql .= " GROUP BY ps.id, s.nim, s.nama, r.rombel_nama, ps.pelanggaran_tgl, ps.pelanggaran_id, ps.pelanggaran_point, ps.keterangan, p.pelanggaran_nama, ps.guru_nip
                  ORDER BY ps.pelanggaran_tgl DESC, ps.id DESC";

        return $this->db->query($sql, $params);
    }

    public function get_kesiangan_per_minggu($rombel_id, $tahun = null, $semester = null, $bulan = null, $start_date = null, $end_date = null) {
        $filters = $this->_normalize_kesiangan_filters($tahun, $semester, $bulan, $start_date, $end_date);
        list($date_clauses, $date_params) = $this->_build_kesiangan_date_sql('ps', $filters);

        $sql = "SELECT YEARWEEK(ps.pelanggaran_tgl, 1) as tahun_minggu,
                       DATE_FORMAT(MIN(ps.pelanggaran_tgl), '%d %M %Y') as minggu_mulai,
                       DATE_FORMAT(MAX(ps.pelanggaran_tgl), '%d %M %Y') as minggu_selesai,
                       MIN(ps.pelanggaran_tgl) as tgl_mulai,
                       MAX(ps.pelanggaran_tgl) as tgl_selesai,
                       COUNT(ps.id) as jumlah_kesiangan,
                       COUNT(DISTINCT ps.nim) as jumlah_siswa
                FROM tbl_pelanggaran_siswa ps
                JOIN tbl_siswa s ON s.nim = ps.nim
                JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                WHERE ps.pelanggaran_id IN (111, 112, 53)
                AND s.rombel_id = ?
                AND s.status = '1'";

        $params = array((int) $rombel_id);
        if (!empty($date_clauses)) {
            $sql .= ' AND ' . implode(' AND ', $date_clauses);
            $params = array_merge($params, $date_params);
        }

        $sql .= " GROUP BY YEARWEEK(ps.pelanggaran_tgl, 1)
                  ORDER BY tahun_minggu DESC";

        return $this->db->query($sql, $params);
    }

    public function get_tren_kesiangan_bulanan($tahun = null, $semester = null, $rombel_id = null) {
        $filters = $this->_normalize_kesiangan_filters($tahun, $semester);
        $target_tahun = $filters['tahun'] !== null ? $filters['tahun'] : date('Y');
        $filters['tahun'] = $target_tahun;
        list($date_clauses, $date_params) = $this->_build_kesiangan_date_sql('ps', $filters);

        $sql = "SELECT MONTH(ps.pelanggaran_tgl) as bulan, COUNT(ps.id) as total
                FROM tbl_pelanggaran_siswa ps
                JOIN tbl_siswa s ON s.nim = ps.nim
                JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                JOIN tbl_tahunajaran ta ON ta.tahun_id = r.tahun_id
                WHERE ps.pelanggaran_id IN (111, 112, 53)
                AND ta.status = 'aktif'
                AND s.status = '1'";

        $params = array();
        if (!empty($date_clauses)) {
            $sql .= ' AND ' . implode(' AND ', $date_clauses);
            $params = array_merge($params, $date_params);
        }
        if ($rombel_id !== null && $rombel_id !== '' && is_numeric($rombel_id)) {
            $sql .= " AND s.rombel_id = ?";
            $params[] = (int) $rombel_id;
        }

        $sql .= " GROUP BY MONTH(ps.pelanggaran_tgl) ORDER BY bulan ASC";

        $res = $this->db->query($sql, $params)->result();

        $bulan_map = array();
        foreach ($res as $row) {
            $bulan_map[(int) $row->bulan] = (int) $row->total;
        }

        if ($filters['semester'] === 'ganjil') {
            $months = array(7, 8, 9, 10, 11, 12);
        } elseif ($filters['semester'] === 'genap') {
            $months = array(1, 2, 3, 4, 5, 6);
        } else {
            $months = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12);
        }

        $result = array();
        foreach ($months as $m) {
            $result[] = isset($bulan_map[$m]) ? $bulan_map[$m] : 0;
        }

        return $result;
    }

    public function get_rekap_kesiangan_per_siswa($tahun = null, $semester = null, $bulan = null, $start_date = null, $end_date = null, $rombel_id = null, $limit = 50) {
        $filters = $this->_normalize_kesiangan_filters($tahun, $semester, $bulan, $start_date, $end_date);
        list($date_clauses, $date_params) = $this->_build_kesiangan_date_sql('ps', $filters);

        $sql = "SELECT s.nim,
                       s.nama,
                       r.rombel_id,
                       COALESCE(r.rombel_nama, 'Tanpa Rombel') as rombel_nama,
                       COALESCE(g.guru_namalengkap, '-') as nama_walikelas,
                       COUNT(ps.id) as jumlah_kesiangan,
                       COALESCE(SUM(CASE WHEN ps.pelanggaran_id = 111 THEN 1 ELSE 0 END), 0) as jml_kurang_10,
                       COALESCE(SUM(CASE WHEN ps.pelanggaran_id IN (112, 53) THEN 1 ELSE 0 END), 0) as jml_lebih_10,
                       COALESCE(SUM(COALESCE(ps.pelanggaran_point, 0)), 0) as total_poin,
                       MAX(ps.pelanggaran_tgl) as terakhir_terlambat
                FROM tbl_pelanggaran_siswa ps
                JOIN tbl_siswa s ON s.nim = ps.nim
                LEFT JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                LEFT JOIN tbl_guru g ON g.guru_id = r.walikelas_id
                WHERE ps.pelanggaran_id IN (111, 112, 53)
                AND s.status = '1'";

        $params = array();
        if (!empty($date_clauses)) {
            $sql .= ' AND ' . implode(' AND ', $date_clauses);
            $params = array_merge($params, $date_params);
        }

        if ($rombel_id !== null && $rombel_id !== '' && is_numeric($rombel_id)) {
            $sql .= " AND s.rombel_id = ?";
            $params[] = (int) $rombel_id;
        }

        $sql .= " GROUP BY s.nim, s.nama, r.rombel_id, r.rombel_nama, g.guru_namalengkap
                  ORDER BY jumlah_kesiangan DESC, total_poin DESC, s.nama ASC";

        if ($limit !== null && is_numeric($limit) && (int) $limit > 0) {
            $sql .= " LIMIT " . (int) $limit;
        }

        return $this->db->query($sql, $params);
    }

    public function get_detail_kesiangan_filtered($tahun = null, $semester = null, $bulan = null, $start_date = null, $end_date = null, $rombel_id = null, $limit = 500) {
        $filters = $this->_normalize_kesiangan_filters($tahun, $semester, $bulan, $start_date, $end_date);
        list($date_clauses, $date_params) = $this->_build_kesiangan_date_sql('ps', $filters);

        $sql = "SELECT ps.id as pelanggaran_siswa_id,
                       s.nim,
                       s.nama,
                       r.rombel_id,
                       COALESCE(r.rombel_nama, 'Tanpa Rombel') as rombel_nama,
                       ps.pelanggaran_tgl,
                       ps.pelanggaran_id,
                       COALESCE(ps.pelanggaran_point, 0) as pelanggaran_point,
                       ps.keterangan,
                       p.pelanggaran_nama,
                       COALESCE(MAX(gr.guru_namalengkap), ps.guru_nip, '-') as nama_pencatat
                FROM tbl_pelanggaran_siswa ps
                JOIN tbl_siswa s ON s.nim = ps.nim
                LEFT JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                LEFT JOIN tbl_pelanggaran p ON p.pelanggaran_id = ps.pelanggaran_id
                LEFT JOIN tbl_guru gr ON gr.guru_nip IS NOT NULL AND gr.guru_nip != '' AND gr.guru_nip = ps.guru_nip
                WHERE ps.pelanggaran_id IN (111, 112, 53)
                AND s.status = '1'";

        $params = array();
        if (!empty($date_clauses)) {
            $sql .= ' AND ' . implode(' AND ', $date_clauses);
            $params = array_merge($params, $date_params);
        }

        if ($rombel_id !== null && $rombel_id !== '' && is_numeric($rombel_id)) {
            $sql .= " AND s.rombel_id = ?";
            $params[] = (int) $rombel_id;
        }

        $sql .= " GROUP BY ps.id, s.nim, s.nama, r.rombel_id, r.rombel_nama, ps.pelanggaran_tgl, ps.pelanggaran_id, ps.pelanggaran_point, ps.keterangan, p.pelanggaran_nama, ps.guru_nip
                  ORDER BY ps.pelanggaran_tgl DESC, ps.id DESC";

        if ($limit !== null && is_numeric($limit) && (int) $limit > 0) {
            $sql .= " LIMIT " . (int) $limit;
        }

        return $this->db->query($sql, $params);
    }

    public function get_tahun_kesiangan_tersedia() {
        $sql = "SELECT DISTINCT YEAR(pelanggaran_tgl) as tahun
                FROM tbl_pelanggaran_siswa
                WHERE pelanggaran_id IN (111, 112, 53)
                AND pelanggaran_tgl IS NOT NULL
                ORDER BY tahun DESC";
        $rows = $this->db->query($sql)->result();

        $years = array((int) date('Y'));
        foreach ($rows as $row) {
            $y = (int) $row->tahun;
            if ($y >= 2020 && !in_array($y, $years, true)) {
                $years[] = $y;
            }
        }
        rsort($years);
        return $years;
    }

    public function get_rombel_aktif_list() {
        $sql = "SELECT r.rombel_id, r.rombel_nama, r.no_urut
                FROM tbl_rombel r
                JOIN tbl_tahunajaran ta ON ta.tahun_id = r.tahun_id
                WHERE ta.status = 'aktif'
                ORDER BY r.no_urut ASC, r.rombel_nama ASC";
        return $this->db->query($sql)->result();
    }

    public function get_ringkasan_kesiangan_global($tahun = null, $semester = null, $bulan = null, $start_date = null, $end_date = null, $rombel_id = null) {
        $filters = $this->_normalize_kesiangan_filters($tahun, $semester, $bulan, $start_date, $end_date);
        list($date_clauses, $date_params) = $this->_build_kesiangan_date_sql('ps', $filters);

        $sql = "SELECT COUNT(ps.id) as total_kejadian,
                       COUNT(DISTINCT ps.nim) as total_siswa_unik,
                       COUNT(DISTINCT CASE WHEN ta.status = 'aktif' THEN r.rombel_id END) as total_kelas_terlibat,
                       COALESCE(SUM(COALESCE(ps.pelanggaran_point, 0)), 0) as total_poin,
                       COALESCE(SUM(CASE WHEN ps.pelanggaran_id = 111 THEN 1 ELSE 0 END), 0) as jml_kurang_10,
                       COALESCE(SUM(CASE WHEN ps.pelanggaran_id IN (112, 53) THEN 1 ELSE 0 END), 0) as jml_lebih_10,
                       COALESCE(SUM(CASE WHEN ta.status = 'aktif' THEN 1 ELSE 0 END), 0) as kejadian_terkelas,
                       COALESCE(SUM(CASE WHEN ta.status IS NULL OR ta.status != 'aktif' THEN 1 ELSE 0 END), 0) as kejadian_tanpa_rombel
                FROM tbl_pelanggaran_siswa ps
                JOIN tbl_siswa s ON s.nim = ps.nim
                LEFT JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                LEFT JOIN tbl_tahunajaran ta ON ta.tahun_id = r.tahun_id
                WHERE ps.pelanggaran_id IN (111, 112, 53)
                AND s.status = '1'";

        $params = array();
        if (!empty($date_clauses)) {
            $sql .= ' AND ' . implode(' AND ', $date_clauses);
            $params = array_merge($params, $date_params);
        }

        if ($rombel_id !== null && $rombel_id !== '' && is_numeric($rombel_id)) {
            $sql .= " AND s.rombel_id = ?";
            $params[] = (int) $rombel_id;
        }

        $row = $this->db->query($sql, $params)->row();
        if (!$row) {
            return (object) array(
                'total_kejadian' => 0,
                'total_siswa_unik' => 0,
                'total_kelas_terlibat' => 0,
                'total_poin' => 0,
                'jml_kurang_10' => 0,
                'jml_lebih_10' => 0,
                'kejadian_terkelas' => 0,
                'kejadian_tanpa_rombel' => 0,
            );
        }
        return $row;
    }
    
    public function get_rekap_netto($tahun = null) {
        $year_filter = $tahun ? $tahun : date('Y');
        
        $sql = "SELECT 
                    s.nim, 
                    s.nama, 
                    r.rombel_nama,
                    COALESCE(p.total_pelanggaran, 0) as total_pelanggaran,
                    COALESCE(rw.total_reward, 0) as total_reward,
                    (COALESCE(rw.total_reward, 0) - COALESCE(p.total_pelanggaran, 0)) as poin_netto
                FROM tbl_siswa s
                JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                LEFT JOIN (
                    SELECT nim, SUM(pelanggaran_point) as total_pelanggaran 
                    FROM tbl_pelanggaran_siswa 
                    WHERE pelanggaran_tgl LIKE ?
                    GROUP BY nim
                ) p ON p.nim = s.nim
                LEFT JOIN (
                    SELECT b.nim, SUM(c.reward_point) as total_reward 
                    FROM tbl_reward_siswa b
                    JOIN tbl_reward c ON c.reward_id = b.reward_id
                    WHERE b.reward_tgl LIKE ?
                    GROUP BY b.nim
                ) rw ON rw.nim = s.nim
                WHERE s.status = '1'
                ORDER BY poin_netto DESC";
                
        return $this->db->query($sql, [$year_filter.'%', $year_filter.'%']);
    }

    public function delete_pelanggaran($id) {
        $this->db->where('pelanggaran_id', $id);
        return $this->db->delete('tbl_pelanggaran');
    }
}
