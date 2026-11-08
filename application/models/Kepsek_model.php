<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kepsek_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }

    // 1. Ringkasan Pelanggaran Mingguan (7 hari terakhir)
    public function get_pelanggaran_mingguan() {
        $this->db->select('COUNT(id) as total_pelanggaran, SUM(pelanggaran_point) as total_poin');
        $this->db->from('tbl_pelanggaran_siswa');
        $this->db->where('pelanggaran_tgl >=', date('Y-m-d', strtotime('-7 days')));
        return $this->db->get()->row();
    }

    // 2. Ringkasan Reward Mingguan
    public function get_reward_mingguan() {
        $this->db->select('COUNT(pr.id) as total_reward, SUM(r.reward_point) as total_poin');
        $this->db->from('tbl_pengajuan_reward pr');
        $this->db->join('tbl_reward r', 'r.reward_id = pr.reward_id', 'left');
        $this->db->where('pr.status', 'approved');
        $this->db->where('pr.tanggal_pengajuan >=', date('Y-m-d', strtotime('-7 days')));
        return $this->db->get()->row();
    }

    // 3. Ringkasan Absensi PPP oleh guru di kelas
    public function get_absensi_ppp_mingguan() {
        // Menghitung berapa kali tiap guru mengisi PPP dalam 7 hari terakhir
        $this->db->select('g.guru_namalengkap, COUNT(DISTINCT a.tanggal, a.jadwal_id) as total_sesi');
        $this->db->from('tbl_absensi_ppp a');
        $this->db->join('tbl_jadwal j', 'a.jadwal_id = j.id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('a.tanggal >=', date('Y-m-d', strtotime('-7 days')));
        $this->db->where('g.guru_namalengkap IS NOT NULL');
        $this->db->group_by('g.guru_id');
        $this->db->order_by('total_sesi', 'DESC');
        $this->db->limit(10); // Top 10
        return $this->db->get()->result();
    }

    // 4. Ringkasan kehadiran siswa
    public function get_kehadiran_siswa_mingguan() {
        $this->db->select('keterangan, COUNT(id) as total');
        $this->db->from('absensi_siswa');
        $this->db->where('tanggal >=', date('Y-m-d', strtotime('-7 days')));
        $this->db->group_by('keterangan');
        $result = $this->db->get()->result();
        
        $summary = [
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpa' => 0
        ];
        
        foreach($result as $r) {
            $ket = strtolower(trim($r->keterangan));
            if(isset($summary[$ket])) {
                $summary[$ket] += $r->total;
            } else if ($ket == 'bolos') {
                $summary['alpa'] += $r->total;
            } else {
                $summary['hadir'] += $r->total; // fallback (if it was 'masuk', etc)
            }
        }
        return $summary;
    }

    // 5. Ringkasan ketidakhadiran guru
    public function get_ketidakhadiran_guru_mingguan() {
        $this->db->select('keterangan, COUNT(id) as total');
        $this->db->from('tbl_piket_guru_absen');
        $this->db->where('tanggal >=', date('Y-m-d', strtotime('-7 days')));
        $this->db->group_by('keterangan');
        $result = $this->db->get()->result();
        
        $summary = [
            'sakit' => 0,
            'izin' => 0,
            'dinas luar' => 0,
            'tanpa keterangan' => 0
        ];
        
        foreach($result as $r) {
            $ket = strtolower(trim($r->keterangan));
            if(isset($summary[$ket])) {
                $summary[$ket] += $r->total;
            }
        }
        return $summary;
    }

    // 6. Ringkasan guru menggunakan aplikasi akademik
    public function get_penggunaan_aplikasi_guru() {
        // Guru aktif
        $this->db->where('status', 1);
        $total_guru = $this->db->count_all_results('tbl_guru');
        
        // Guru yang sudah menggunakan (menginput absensi mapel)
        $this->db->select('COUNT(DISTINCT j.guru_id) as guru_aktif');
        $this->db->from('tbl_absensi_mapel am');
        $this->db->join('tbl_jadwal j', 'am.mapel_id = j.mapel_id AND am.rombel_id = j.rombel_id', 'inner');
        $this->db->where('am.tanggal >=', date('Y-m-d', strtotime('-7 days')));
        $row = $this->db->get()->row();
        
        $guru_aktif = $row ? $row->guru_aktif : 0;
        
        return [
            'total_guru' => $total_guru,
            'sudah_menggunakan' => $guru_aktif,
            'belum_menggunakan' => max(0, $total_guru - $guru_aktif)
        ];
    }
}
