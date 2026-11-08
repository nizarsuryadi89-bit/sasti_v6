<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggaran_kelas_model extends CI_Model {

    public function get_all_rombel() {
        return $this->db->get('tbl_rombel');
    }

    public function insert_poin_kelas($data) {
        return $this->db->insert('tbl_pelanggaran_kelas', $data);
    }

    public function get_history_kelas($rombel_id = null) {
        $this->db->select('tbl_pelanggaran_kelas.*, tbl_rombel.rombel_nama');
        $this->db->join('tbl_rombel', 'tbl_pelanggaran_kelas.rombel_id = tbl_rombel.rombel_id');
        if ($rombel_id) {
            $this->db->where('tbl_pelanggaran_kelas.rombel_id', $rombel_id);
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tbl_pelanggaran_kelas');
    }

    public function get_rank_kelas($tipe = 'pelanggaran') {
        $this->db->select('tbl_rombel.rombel_nama, SUM(point) as total_poin');
        $this->db->join('tbl_rombel', 'tbl_pelanggaran_kelas.rombel_id = tbl_rombel.rombel_id');
        $this->db->where('tipe', $tipe);
        $this->db->group_by('tbl_pelanggaran_kelas.rombel_id');
        $this->db->order_by('total_poin', 'DESC');
        return $this->db->get('tbl_pelanggaran_kelas');
    }
}
