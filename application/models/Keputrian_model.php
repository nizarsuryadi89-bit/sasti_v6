<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keputrian_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->_check_and_create_tables();
    }

    private function _check_and_create_tables()
    {
        if (!$this->db->table_exists('tbl_absensi_keputrian')) {
            $this->db->query("
                CREATE TABLE `tbl_absensi_keputrian` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `jadwal_id` int(11) NOT NULL,
                  `siswa_nim` varchar(50) NOT NULL,
                  `tanggal` date NOT NULL,
                  `status` varchar(20) NOT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `jadwal_siswa_tanggal` (`jadwal_id`,`siswa_nim`,`tanggal`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if (!$this->db->table_exists('tbl_jurnal_keputrian')) {
            $this->db->query("
                CREATE TABLE `tbl_jurnal_keputrian` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `jadwal_id` int(11) NOT NULL,
                  `tanggal` date NOT NULL,
                  `guru_id` int(11) NOT NULL,
                  `materi_keputrian` int(1) NOT NULL DEFAULT 0,
                  `membaca_alquran` int(1) NOT NULL DEFAULT 0,
                  `diskusi` int(1) NOT NULL DEFAULT 0,
                  `shalat_dzuhur` int(1) NOT NULL DEFAULT 0,
                  `keterangan` text DEFAULT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `jadwal_tanggal` (`jadwal_id`,`tanggal`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }
    }

    public function get_jurnal($jadwal_id, $tanggal)
    {
        $this->db->where('jadwal_id', $jadwal_id);
        $this->db->where('tanggal', $tanggal);
        return $this->db->get('tbl_jurnal_keputrian')->row_array();
    }

    public function simpan_jurnal($data)
    {
        $existing = $this->get_jurnal($data['jadwal_id'], $data['tanggal']);
        if ($existing) {
            $this->db->where('id', $existing['id']);
            return $this->db->update('tbl_jurnal_keputrian', $data);
        } else {
            return $this->db->insert('tbl_jurnal_keputrian', $data);
        }
    }

    public function get_absensi($jadwal_id, $tanggal)
    {
        $this->db->where('jadwal_id', $jadwal_id);
        $this->db->where('tanggal', $tanggal);
        $result = $this->db->get('tbl_absensi_keputrian')->result_array();
        
        $mapped = [];
        foreach ($result as $row) {
            $mapped[$row['siswa_nim']] = $row['status'];
        }
        return $mapped;
    }

    public function simpan_absensi($jadwal_id, $tanggal, $nim_status_array)
    {
        $this->db->trans_start();
        
        foreach ($nim_status_array as $nim => $status) {
            $this->db->where('jadwal_id', $jadwal_id);
            $this->db->where('siswa_nim', $nim);
            $this->db->where('tanggal', $tanggal);
            $existing = $this->db->get('tbl_absensi_keputrian')->row();
            
            if ($existing) {
                $this->db->where('id', $existing->id);
                $this->db->update('tbl_absensi_keputrian', ['status' => $status]);
            } else {
                $this->db->insert('tbl_absensi_keputrian', [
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
    
    public function get_rekap_kehadiran_kelas($rombel_id)
    {
        $this->db->select("s.nim, s.nama, 
            SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
            SUM(CASE WHEN a.status = 'Tidak Hadir' THEN 1 ELSE 0 END) as tidak_hadir");
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_absensi_keputrian a', 's.nim = a.siswa_nim', 'left');
        $this->db->where('s.rombel_id', $rombel_id);
        $this->db->where('s.jenis_kelamin', 'p'); // Hanya perempuan
        $this->db->group_by('s.nim, s.nama');
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_absensi_siswa($nim)
    {
        $this->db->select('a.*, j.hari');
        $this->db->from('tbl_absensi_keputrian a');
        $this->db->join('tbl_jadwal j', 'a.jadwal_id = j.id', 'left');
        $this->db->where('a.siswa_nim', $nim);
        $this->db->order_by('a.tanggal', 'DESC');
        return $this->db->get()->result_array();
    }
}
