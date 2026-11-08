<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggaran_model extends CI_Model {
    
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

    public function get_pelanggaran_siswa($siswa, $tanggal = null) {
        $this->db->select('b.*, c.pelanggaran_nama, COALESCE(b.pelanggaran_point, c.pelanggaran_point) as pelanggaran_point, a.nama as siswa_nama');
        // Join tabel terkait
        $this->db->where('a.nim', $siswa);
        $this->db->join('tbl_siswa a', 'a.nim = b.nim');
        $this->db->join('tbl_pelanggaran c', 'c.pelanggaran_id = b.pelanggaran_id');

         if ($tanggal !== null) {
            $this->db->like('b.pelanggaran_tgl', $tanggal); // contoh: '2025-06'
        }

        // Ambil data dari tabel utama
        return $this->db->get('tbl_pelanggaran_siswa b');
    }

    public function get_pelanggaran_siswa_period($siswa, $start_date, $end_date) {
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

    // Mendapatkan jenis pelanggaran paling sering dilakukan pada periode tertentu
    public function get_top_pelanggaran_types($startDate = null, $endDate = null, $rombelId = null, $limit = 10) {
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
        
        $this->db->group_by('b.pelanggaran_id');
        $this->db->order_by('jumlah', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int)$limit);
        }
        return $this->db->get();
    }

    // Rekap pelanggaran per siswa berdasarkan periode tanggal (opsional filter kelas)
    public function get_rekap_pelanggaran_period($startDate = null, $endDate = null, $kelas = null, $limit = null) {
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
    public function count_violation_repetition($nim, $pelanggaran_id) {
        $this->db->where('nim', $nim);
        $this->db->where('pelanggaran_id', $pelanggaran_id);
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

public function get_rekap_pelanggaran($tahun = null) {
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
        $this->db->group_by('a.nim');
        $this->db->having('total_point >', 0);
        $this->db->order_by('total_point', 'DESC');
        return $this->db->get();
    }

    public function get_rekap_pelanggaran_by_kelas($kelas, $tahun = null) {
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

    public function get_rekap_kesiangan_per_kelas($tahun = null, $semester = null) {
        $sql = "SELECT r.rombel_id, r.rombel_nama, 
                       g.guru_namalengkap as nama_walikelas,
                       COALESCE(COUNT(ps.nim), 0) as jumlah_kesiangan
                FROM tbl_rombel r
                JOIN tbl_tahunajaran ta ON ta.tahun_id = r.tahun_id
                LEFT JOIN tbl_guru g ON g.guru_id = r.walikelas_id
                LEFT JOIN tbl_siswa s ON s.rombel_id = r.rombel_id
                LEFT JOIN tbl_pelanggaran_siswa ps ON ps.nim = s.nim AND ps.pelanggaran_id IN (111, 112, 53)";
        
        if ($tahun !== null) {
            $sql .= " AND ps.pelanggaran_tgl LIKE '%" . $tahun . "%'";
            
            if ($semester === 'ganjil') {
                $sql .= " AND MONTH(ps.pelanggaran_tgl) BETWEEN 7 AND 12";
            } elseif ($semester === 'genap') {
                $sql .= " AND MONTH(ps.pelanggaran_tgl) BETWEEN 1 AND 6";
            }
        }
        
        $sql .= " WHERE ta.status = 'aktif'
                  GROUP BY r.rombel_id, r.rombel_nama, g.guru_namalengkap
                  ORDER BY jumlah_kesiangan DESC, r.no_urut ASC";
        
        return $this->db->query($sql);
    }

    public function get_detail_kesiangan_per_kelas($rombel_id, $tahun = null, $semester = null) {
        $this->db->select('ps.id as pelanggaran_siswa_id, s.nim, s.nama, r.rombel_nama, ps.pelanggaran_tgl, p.pelanggaran_nama');
        $this->db->from('tbl_pelanggaran_siswa ps');
        $this->db->join('tbl_siswa s', 's.nim = ps.nim');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id');
        $this->db->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id', 'left');
        $this->db->where_in('ps.pelanggaran_id', [111, 112, 53]);
        $this->db->where('s.rombel_id', $rombel_id);
        $this->db->where('ta.status', 'aktif');
        
        if ($tahun !== null) {
            $this->db->like('ps.pelanggaran_tgl', $tahun);
            if ($semester === 'ganjil') {
                $this->db->where('MONTH(ps.pelanggaran_tgl) >=', 7);
                $this->db->where('MONTH(ps.pelanggaran_tgl) <=', 12);
            } elseif ($semester === 'genap') {
                $this->db->where('MONTH(ps.pelanggaran_tgl) >=', 1);
                $this->db->where('MONTH(ps.pelanggaran_tgl) <=', 6);
            }
        }
        
        $this->db->order_by('ps.pelanggaran_tgl', 'DESC');
        return $this->db->get();
    }

    public function get_kesiangan_per_minggu($rombel_id, $tahun = null, $semester = null) {
        $sql = "SELECT 
                    YEARWEEK(ps.pelanggaran_tgl, 1) as tahun_minggu,
                    DATE_FORMAT(MIN(ps.pelanggaran_tgl), '%d %M %Y') as minggu_mulai,
                    DATE_FORMAT(MAX(ps.pelanggaran_tgl), '%d %M %Y') as minggu_selesai,
                    COUNT(ps.nim) as jumlah_kesiangan
                FROM tbl_pelanggaran_siswa ps
                JOIN tbl_siswa s ON s.nim = ps.nim
                JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                JOIN tbl_tahunajaran ta ON ta.tahun_id = r.tahun_id
                WHERE ps.pelanggaran_id IN (111, 112, 53)
                AND s.rombel_id = ?
                AND ta.status = 'aktif'";

        
        $params = array($rombel_id);
        
        if ($tahun !== null) {
            $sql .= " AND ps.pelanggaran_tgl LIKE ?";
            $params[] = '%' . $tahun . '%';
            
            if ($semester === 'ganjil') {
                $sql .= " AND MONTH(ps.pelanggaran_tgl) BETWEEN 7 AND 12";
            } elseif ($semester === 'genap') {
                $sql .= " AND MONTH(ps.pelanggaran_tgl) BETWEEN 1 AND 6";
            }
        }
        
        $sql .= " GROUP BY YEARWEEK(ps.pelanggaran_tgl, 1)
                  ORDER BY tahun_minggu DESC";
        
        return $this->db->query($sql, $params);
    }

    public function get_tren_kesiangan_bulanan($tahun = null, $semester = null) {
        $tahun = ($tahun !== null) ? $tahun : date('Y');
        $sql = "SELECT MONTH(ps.pelanggaran_tgl) as bulan, COUNT(ps.id) as total
                FROM tbl_pelanggaran_siswa ps
                JOIN tbl_siswa s ON s.nim = ps.nim
                JOIN tbl_rombel r ON r.rombel_id = s.rombel_id
                JOIN tbl_tahunajaran ta ON ta.tahun_id = r.tahun_id
                WHERE ps.pelanggaran_id IN (111, 112, 53)
                AND ta.status = 'aktif'
                AND ps.pelanggaran_tgl LIKE ?";

        if ($semester === 'ganjil') {
            $sql .= " AND MONTH(ps.pelanggaran_tgl) BETWEEN 7 AND 12";
        } else {
            $sql .= " AND MONTH(ps.pelanggaran_tgl) BETWEEN 1 AND 6";
        }

        $sql .= " GROUP BY MONTH(ps.pelanggaran_tgl) ORDER BY bulan ASC";

        $res = $this->db->query($sql, array($tahun . '%'))->result();

        $bulan_map = [];
        foreach ($res as $row) {
            $bulan_map[(int)$row->bulan] = (int)$row->total;
        }

        $months = ($semester === 'ganjil') ? [7, 8, 9, 10, 11, 12] : [1, 2, 3, 4, 5, 6];
        $result = [];
        foreach ($months as $m) {
            $result[] = isset($bulan_map[$m]) ? $bulan_map[$m] : 0;
        }

        return $result;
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
