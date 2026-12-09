<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekonseling_model extends CI_Model {

    public function get_all_kasus() {
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $this->db->select('k.*, s.nama, r.rombel_nama');
        $this->db->from('tbl_konseling_kasus k');
        $this->db->join('tbl_siswa s', 's.nim = k.nim');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->where('s.status', '1');
        $this->db->where('s.rombel_id >', 0);
        if ($tahun_aktif) {
            $this->db->where('r.tahun_id', (int) $tahun_aktif->tahun_id);
        }
        $this->db->order_by('k.created_at', 'DESC');
        return $this->db->get();
    }

    public function get_kasus_by_id($id) {
        $this->db->select('k.*, s.nama, r.rombel_nama');
        $this->db->from('tbl_konseling_kasus k');
        $this->db->join('tbl_siswa s', 's.nim = k.nim');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->where('k.kasus_id', $id);
        return $this->db->get()->row();
    }

    public function get_timeline($kasus_id) {
        $this->db->where('kasus_id', $kasus_id);
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get('tbl_konseling_timeline')->result();
    }

    public function insert_kasus($data) {
        return $this->db->insert('tbl_konseling_kasus', $data);
    }

    public function insert_timeline($data) {
        // Update main case status
        $this->db->where('kasus_id', $data['kasus_id']);
        $this->db->update('tbl_konseling_kasus', ['status_tahap' => $data['tahapan']]);
        
        return $this->db->insert('tbl_konseling_timeline', $data);
    }

    public function get_stats_by_status() {
        $this->db->select('status_tahap as label, COUNT(*) as value');
        $this->db->group_by('status_tahap');
        return $this->db->get('tbl_konseling_kasus')->result();
    }

    public function get_stats_by_kategori() {
        $this->db->select('kategori as label, COUNT(*) as value');
        $this->db->group_by('kategori');
        return $this->db->get('tbl_konseling_kasus')->result();
    }

    public function get_pelanggaran_summary($tahun = null) {
        $year = $tahun ? $tahun : date('Y');
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $this->db->select('s.nim, s.nama, r.rombel_nama, COUNT(ps.id) as total_kejadian, SUM(ps.pelanggaran_point) as total_poin');
        $this->db->from('tbl_pelanggaran_siswa ps');
        $this->db->join('tbl_siswa s', 's.nim = ps.nim');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id');
        $this->db->where('s.status', '1');
        $this->db->where('s.rombel_id >', 0);
        if ($tahun_aktif) {
            $this->db->where('r.tahun_id', (int) $tahun_aktif->tahun_id);
        }
        $this->db->where('YEAR(ps.pelanggaran_tgl)', $year);
        $this->db->group_by('s.nim');
        $this->db->order_by('total_poin', 'DESC');
        return $this->db->get();
    }
}
