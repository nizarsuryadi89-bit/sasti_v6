<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ppp_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->_check_and_create_tables();
    }

    private function _check_and_create_tables()
    {
        if (!$this->db->table_exists('tbl_absensi_ppp')) {
            $this->db->query("
                CREATE TABLE `tbl_absensi_ppp` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `jadwal_id` int(11) NOT NULL,
                  `siswa_nim` varchar(50) NOT NULL,
                  `tanggal` date NOT NULL,
                  `status` varchar(20) NOT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  PRIMARY KEY (`id`),
                  KEY `jadwal_id` (`jadwal_id`),
                  KEY `siswa_nim` (`siswa_nim`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if (!$this->db->table_exists('tbl_jurnal_ppp')) {
            $this->db->query("
                CREATE TABLE `tbl_jurnal_ppp` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `jadwal_id` int(11) NOT NULL,
                  `tanggal` date NOT NULL,
                  `mengaji` tinyint(1) NOT NULL DEFAULT 0,
                  `senam` tinyint(1) NOT NULL DEFAULT 0,
                  `sarapan` tinyint(1) NOT NULL DEFAULT 0,
                  `dhuha` tinyint(1) NOT NULL DEFAULT 0,
                  `pengajian` tinyint(1) NOT NULL DEFAULT 0,
                  `berseka` tinyint(1) NOT NULL DEFAULT 0,
                  `keterangan` text DEFAULT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  PRIMARY KEY (`id`),
                  KEY `jadwal_id` (`jadwal_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if (!$this->db->table_exists('tbl_jadwal_tadarus')) {
            $this->db->query("
                CREATE TABLE `tbl_jadwal_tadarus` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `tanggal` date NOT NULL,
                  `surat` varchar(150) NOT NULL,
                  `ayat` varchar(100) NOT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `tanggal` (`tanggal`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }
    }

    public function get_jurnal($jadwal_id, $tanggal)
    {
        $this->db->where('jadwal_id', $jadwal_id);
        $this->db->where('tanggal', $tanggal);
        return $this->db->get('tbl_jurnal_ppp')->row_array();
    }

    public function simpan_jurnal($data)
    {
        $existing = $this->get_jurnal($data['jadwal_id'], $data['tanggal']);
        if ($existing) {
            $this->db->where('id', $existing['id']);
            return $this->db->update('tbl_jurnal_ppp', $data);
        } else {
            return $this->db->insert('tbl_jurnal_ppp', $data);
        }
    }

    public function get_absensi($jadwal_id, $tanggal)
    {
        $this->db->where('jadwal_id', $jadwal_id);
        $this->db->where('tanggal', $tanggal);
        $result = $this->db->get('tbl_absensi_ppp')->result_array();
        
        $mapped = [];
        foreach ($result as $row) {
            $mapped[$row['siswa_nim']] = $row['status'];
        }
        return $mapped;
    }

    public function simpan_absensi($jadwal_id, $tanggal, $nim_status_array)
    {
        // $nim_status_array = ['123' => 'Hadir', '124' => 'Tidak Hadir']
        
        $this->db->trans_start();
        
        foreach ($nim_status_array as $nim => $status) {
            // Check existing
            $this->db->where('jadwal_id', $jadwal_id);
            $this->db->where('siswa_nim', $nim);
            $this->db->where('tanggal', $tanggal);
            $existing = $this->db->get('tbl_absensi_ppp')->row();
            
            if ($existing) {
                $this->db->where('id', $existing->id);
                $this->db->update('tbl_absensi_ppp', ['status' => $status]);
            } else {
                $this->db->insert('tbl_absensi_ppp', [
                    'jadwal_id' => $jadwal_id,
                    'siswa_nim' => $nim,
                    'tanggal' => $tanggal,
                    'status' => $status
                ]);
            }
        }
        
        $this->db->trans_complete();
        return $this->db->trans_status();
    }
    
    public function get_ranking_terajin($limit = 10)
    {
        // Rank by highest 'Hadir' count
        $this->db->select('s.nama, s.nim, r.rombel_nama as kelas, COUNT(a.id) as total_hadir');
        $this->db->from('tbl_absensi_ppp a');
        $this->db->join('tbl_siswa s', 'a.siswa_nim = s.nim');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('a.status', 'Hadir');
        $this->db->group_by('s.nim');
        $this->db->order_by('total_hadir', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }
    
    public function get_ranking_termalas($limit = 10)
    {
        // Rank by highest 'Tidak Hadir' count
        $this->db->select('s.nama, s.nim, r.rombel_nama as kelas, COUNT(a.id) as total_tidak_hadir');
        $this->db->from('tbl_absensi_ppp a');
        $this->db->join('tbl_siswa s', 'a.siswa_nim = s.nim');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('a.status', 'Tidak Hadir');
        $this->db->group_by('s.nim');
        $this->db->order_by('total_tidak_hadir', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }
    
    public function get_rekap_kehadiran_kelas($rombel_id)
    {
        $this->db->select("s.nim, s.nama, 
            SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
            SUM(CASE WHEN a.status = 'Tidak Hadir' THEN 1 ELSE 0 END) as tidak_hadir");
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_absensi_ppp a', 's.nim = a.siswa_nim', 'left');
        $this->db->where('s.rombel_id', $rombel_id);
        $this->db->group_by('s.nim, s.nama');
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_absensi_siswa($nim)
    {
        $this->db->select('a.*, j.hari');
        $this->db->from('tbl_absensi_ppp a');
        $this->db->join('tbl_jadwal j', 'a.jadwal_id = j.id', 'left');
        $this->db->where('a.siswa_nim', $nim);
        $this->db->order_by('a.tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_jadwal_tadarus($tanggal)
    {
        $this->db->where('tanggal', $tanggal);
        return $this->db->get('tbl_jadwal_tadarus')->row_array();
    }

    public function get_all_jadwal_tadarus()
    {
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get('tbl_jadwal_tadarus')->result();
    }

    public function simpan_jadwal_tadarus($data)
    {
        if (!empty($data['id'])) {
            $this->db->where('id', $data['id']);
            return $this->db->update('tbl_jadwal_tadarus', [
                'tanggal' => $data['tanggal'],
                'surat' => $data['surat'],
                'ayat' => $data['ayat']
            ]);
        } else {
            return $this->db->insert('tbl_jadwal_tadarus', [
                'tanggal' => $data['tanggal'],
                'surat' => $data['surat'],
                'ayat' => $data['ayat']
            ]);
        }
    }

    public function hapus_jadwal_tadarus($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_jadwal_tadarus');
    }
}
