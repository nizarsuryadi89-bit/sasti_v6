<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model
{
    public function get_penggunaan_aplikasi_guru($bulan = null, $tahun = null)
    {
        $filter_tanggal = "";
        if ($bulan && $tahun) {
            // Using LAST_DAY to get the last date of the given month and year
            $start_date = $this->db->escape("$tahun-$bulan-01");
            $end_date = $this->db->escape(date("Y-m-t", strtotime("$tahun-$bulan-01")));
            
            $filter_ppp = " AND ap.tanggal >= $start_date AND ap.tanggal <= $end_date";
            $filter_keputrian = " AND ak.tanggal >= $start_date AND ak.tanggal <= $end_date";
            $filter_mapel = " AND am.tanggal >= $start_date AND am.tanggal <= $end_date";
        } else {
            $filter_ppp = "";
            $filter_keputrian = "";
            $filter_mapel = "";
        }

        $sql = "
            SELECT 
                g.guru_id,
                g.guru_namalengkap,
                g.foto,
                (SELECT COUNT(*) FROM tbl_absensi_ppp ap JOIN tbl_jadwal j ON ap.jadwal_id = j.id WHERE j.guru_id = g.guru_id $filter_ppp) as jumlah_absensi_ppp,
                (SELECT COUNT(*) FROM tbl_absensi_keputrian ak JOIN tbl_jadwal j ON ak.jadwal_id = j.id WHERE j.guru_id = g.guru_id $filter_keputrian) as jumlah_absensi_keputrian,
                (SELECT COUNT(*) FROM tbl_absensi_mapel am WHERE am.guru_id = g.guru_id $filter_mapel) as jumlah_absensi_mapel,
                (SELECT COUNT(*) FROM tbl_nilai_mapel nm JOIN tbl_jadwal j ON nm.jadwal_id = j.id WHERE j.guru_id = g.guru_id) as jumlah_nilai_input
            FROM tbl_guru g
            WHERE g.status = 1 AND g.guru_id != 0
            ORDER BY g.guru_namalengkap ASC
        ";
        
        return $this->db->query($sql)->result();
    }
    
    public function get_kinerja_bulanan_siswa($bulan = null, $tahun = null, $rombel_id = null)
    {
        $filter_absen = "";
        $filter_pelanggaran = "";
        $filter_reward = "";
        
        if ($bulan && $tahun) {
            $start_date = $this->db->escape("$tahun-$bulan-01");
            $end_date = $this->db->escape(date("Y-m-t", strtotime("$tahun-$bulan-01")));
            
            $filter_absen = " AND am.tanggal >= $start_date AND am.tanggal <= $end_date";
            $filter_pelanggaran = " AND ps.pelanggaran_tgl >= $start_date AND ps.pelanggaran_tgl <= $end_date";
            $filter_reward = " AND rs.reward_tgl >= $start_date AND rs.reward_tgl <= $end_date";
        }

        $sql = "
            SELECT 
                s.nim, s.nama, s.foto, r.rombel_nama,
                (SELECT COUNT(*) FROM tbl_absensi_mapel am WHERE am.siswa_nim = s.nim AND am.status = 'Hadir' $filter_absen) as total_hadir,
                (SELECT COUNT(*) FROM tbl_absensi_mapel am WHERE am.siswa_nim = s.nim AND am.status = 'Sakit' $filter_absen) as total_sakit,
                (SELECT COUNT(*) FROM tbl_absensi_mapel am WHERE am.siswa_nim = s.nim AND am.status = 'Izin' $filter_absen) as total_izin,
                (SELECT COUNT(*) FROM tbl_absensi_mapel am WHERE am.siswa_nim = s.nim AND am.status = 'Alpha' $filter_absen) as total_alpha,
                (SELECT COALESCE(SUM(p.pelanggaran_point), 0) FROM tbl_pelanggaran_siswa ps JOIN tbl_pelanggaran p ON ps.pelanggaran_id = p.pelanggaran_id WHERE ps.nim = s.nim $filter_pelanggaran) as total_poin_pelanggaran,
                (SELECT COALESCE(SUM(rw.reward_point), 0) FROM tbl_reward_siswa rs JOIN tbl_reward rw ON rs.reward_id = rw.reward_id WHERE rs.nim = s.nim $filter_reward) as total_poin_reward
            FROM tbl_siswa s
            LEFT JOIN tbl_rombel r ON s.rombel_id = r.rombel_id
            LEFT JOIN tbl_tahunajaran ta ON r.tahun_id = ta.tahun_id
            WHERE s.status = '1' AND ta.status = 'aktif'
        ";
        
        if ($rombel_id) {
            $sql .= " AND s.rombel_id = " . $this->db->escape($rombel_id);
        }
        
        $sql .= " ORDER BY r.rombel_nama ASC, s.nama ASC";
        
        return $this->db->query($sql)->result();
    }
}
