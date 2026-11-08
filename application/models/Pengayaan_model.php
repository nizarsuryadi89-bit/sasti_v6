<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengayaan_model extends CI_Model {

    // --- Kelas Pengayaan ---
    public function get_all_kelas() {
        $this->db->select('tbl_pengayaan_kelas.*, tbl_guru.guru_namalengkap as nama_guru');
        $this->db->from('tbl_pengayaan_kelas');
        $this->db->join('tbl_guru', 'tbl_guru.guru_id = tbl_pengayaan_kelas.id_guru', 'left');
        return $this->db->get()->result();
    }

    public function get_kelas_by_id($id) {
        $this->db->where('id_pengayaan_kelas', $id);
        return $this->db->get('tbl_pengayaan_kelas')->row();
    }

    public function insert_kelas($data) {
        return $this->db->insert('tbl_pengayaan_kelas', $data);
    }

    public function update_kelas($id, $data) {
        $this->db->where('id_pengayaan_kelas', $id);
        return $this->db->update('tbl_pengayaan_kelas', $data);
    }

    public function delete_kelas($id) {
        $this->db->where('id_pengayaan_kelas', $id);
        return $this->db->delete('tbl_pengayaan_kelas');
    }

    // --- Peserta Pengayaan ---
    public function get_peserta_by_kelas($id_kelas) {
        $this->db->select('tbl_pengayaan_peserta.*, tbl_siswa.nama as nama_siswa, tbl_siswa.nisn, tbl_rombel.rombel_nama');
        $this->db->from('tbl_pengayaan_peserta');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_pengayaan_peserta.id_siswa');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
        $this->db->where('tbl_pengayaan_peserta.id_pengayaan_kelas', $id_kelas);
        $this->db->order_by('tbl_siswa.nama', 'asc');
        return $this->db->get()->result();
    }

    public function get_siswa_not_in_kelas($id_kelas) {
        // Get siswa that are active and not already in this kelas
        $subquery = $this->db->select('id_siswa')->from('tbl_pengayaan_peserta')->where('id_pengayaan_kelas', $id_kelas)->get_compiled_select();
        
        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
        $this->db->where("tbl_siswa.nim NOT IN ($subquery)", NULL, FALSE);
        $this->db->where('tbl_siswa.status', 1); // active students only
        $this->db->order_by('tbl_rombel.rombel_nama', 'asc');
        $this->db->order_by('tbl_siswa.nama', 'asc');
        return $this->db->get()->result();
    }

    public function insert_peserta($data) {
        return $this->db->insert('tbl_pengayaan_peserta', $data);
    }

    public function delete_peserta($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_pengayaan_peserta');
    }

    public function delete_peserta_by_kelas($id_kelas) {
        $this->db->where('id_pengayaan_kelas', $id_kelas);
        return $this->db->delete('tbl_pengayaan_peserta');
    }

    // --- Jadwal Pengayaan ---
    public function get_jadwal_by_kelas($id_kelas) {
        $this->db->where('id_pengayaan_kelas', $id_kelas);
        $this->db->order_by('tanggal', 'desc');
        $this->db->order_by('jam_mulai', 'desc');
        return $this->db->get('tbl_pengayaan_jadwal')->result();
    }

    public function get_jadwal_by_guru_today($id_guru, $tanggal = null) {
        if (!$tanggal) $tanggal = date('Y-m-d');
        
        $this->db->select('tbl_pengayaan_jadwal.*, tbl_pengayaan_kelas.nama_kelas');
        $this->db->from('tbl_pengayaan_jadwal');
        $this->db->join('tbl_pengayaan_kelas', 'tbl_pengayaan_kelas.id_pengayaan_kelas = tbl_pengayaan_jadwal.id_pengayaan_kelas');
        $this->db->where('tbl_pengayaan_kelas.id_guru', $id_guru);
        $this->db->where('tbl_pengayaan_jadwal.tanggal', $tanggal);
        return $this->db->get()->result();
    }

    public function get_jadwal_by_id($id_jadwal) {
        $this->db->select('tbl_pengayaan_jadwal.*, tbl_pengayaan_kelas.nama_kelas');
        $this->db->from('tbl_pengayaan_jadwal');
        $this->db->join('tbl_pengayaan_kelas', 'tbl_pengayaan_kelas.id_pengayaan_kelas = tbl_pengayaan_jadwal.id_pengayaan_kelas');
        $this->db->where('id_jadwal', $id_jadwal);
        return $this->db->get()->row();
    }

    public function insert_jadwal($data) {
        $this->db->insert('tbl_pengayaan_jadwal', $data);
        return $this->db->insert_id();
    }

    public function delete_jadwal($id) {
        $this->db->where('id_jadwal', $id);
        return $this->db->delete('tbl_pengayaan_jadwal');
    }

    public function delete_jadwal_by_kelas($id_kelas) {
        $this->db->where('id_pengayaan_kelas', $id_kelas);
        return $this->db->delete('tbl_pengayaan_jadwal');
    }

    // --- Absensi Pengayaan ---
    public function get_absensi_by_jadwal($id_jadwal) {
        $this->db->select('tbl_pengayaan_absen.*, tbl_siswa.nama as nama_siswa, tbl_siswa.nisn, tbl_rombel.rombel_nama');
        $this->db->from('tbl_pengayaan_absen');
        $this->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_pengayaan_absen.id_siswa');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
        $this->db->where('tbl_pengayaan_absen.id_jadwal', $id_jadwal);
        $this->db->order_by('tbl_pengayaan_absen.waktu_scan', 'desc');
        return $this->db->get()->result();
    }
    
    public function cek_absen_siswa($id_jadwal, $id_siswa) {
        $this->db->where('id_jadwal', $id_jadwal);
        $this->db->where('id_siswa', $id_siswa);
        return $this->db->get('tbl_pengayaan_absen')->row();
    }

    public function catat_absen($data) {
        return $this->db->insert('tbl_pengayaan_absen', $data);
    }
}
