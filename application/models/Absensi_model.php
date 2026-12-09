<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi_model extends CI_Model
{

    /**
     * Get all absensi
     */
    public function get_all_absensi()
    {
        $this->db->select('a.*, s.nama, r.rombel_nama');
        $this->db->from('absensi_siswa a');
        $this->db->join('tbl_siswa s', 'a.nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->order_by('a.tanggal', 'DESC');
        $this->db->order_by('a.jam', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get absensi by tanggal
     */
    public function get_absen_by_tanggal($tanggal)
    {
        $this->db->select('a.*, s.nama, r.rombel_nama');
        $this->db->from('absensi_siswa a');
        $this->db->join('tbl_siswa s', 'a.nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('a.tanggal', $tanggal);
        $this->db->order_by('a.jam', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get absensi terbaru
     */
    public function get_absen_terbaru($limit = 10)
    {
        $this->db->select('a.*, s.nama, r.rombel_nama');
        $this->db->from('absensi_siswa a');
        $this->db->join('tbl_siswa s', 'a.nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->order_by('a.tanggal', 'DESC');
        $this->db->order_by('a.jam', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    /**
     * Get statistik absensi hari ini
     */
    public function get_statistik_absen_hari_ini($tanggal)
    {
        // Total siswa
        $total_siswa = $this->db->where('status', '1')->count_all_results('tbl_siswa');

        // Total yang sudah absen
        $this->db->where('tanggal', $tanggal);
        $this->db->distinct('nim');
        $sudah_absen = $this->db->count_all_results('absensi_siswa');

        // Terlambat
        $this->db->where('tanggal', $tanggal);
        $this->db->where('keterangan', 'terlambat');
        $terlambat = $this->db->count_all_results('absensi_siswa');

        // Hadir tepat waktu
        $this->db->where('tanggal', $tanggal);
        $this->db->where('keterangan', 'hadir');
        $hadir = $this->db->count_all_results('absensi_siswa');

        // Belum absen
        $belum_absen = $total_siswa - $sudah_absen;

        return array(
            'total_siswa' => $total_siswa,
            'sudah_absen' => $sudah_absen,
            'belum_absen' => $belum_absen,
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'persentase' => $total_siswa > 0 ? round(($sudah_absen / $total_siswa) * 100, 2) : 0
        );
    }

    /**
     * Cek RFID dan return data siswa
     */
    function cek_nim($rfid)
    {
        // Cek apakah RFID sudah ada di database
        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->group_start();
        $this->db->where('tbl_siswa.rfid', $rfid);
        $this->db->or_where('tbl_siswa.nim', $rfid);
        $this->db->group_end();
        $this->db->where('tbl_siswa.status', '1');
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Get siswa by NIM
     */
    function get_siswa_by_nim($nim)
    {
        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->where('tbl_siswa.nim', $nim);
        $this->db->where('tbl_siswa.status', '1');
        return $this->db->get()->row();
    }

    /**
     * Cek apakah sudah absen
     */
    function cek_absen($nim, $tanggal)
    {
        $this->db->where('nim', $nim);
        $this->db->where('tanggal', $tanggal);
        $query = $this->db->get('absensi_siswa');
        return $query->row_array();
    }
}
