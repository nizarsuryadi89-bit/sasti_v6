<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sarana_model extends CI_Model {

    public function get_all_sarana() {
        // Join dengan tbl_sarpras untuk mendapatkan nama ruangan/lokasi
        $this->db->select('tbl_sarana.*, tbl_sarpras.nama_sarpras as nama_ruangan');
        $this->db->from('tbl_sarana');
        $this->db->join('tbl_sarpras', 'tbl_sarpras.id = tbl_sarana.prasarana_id', 'left');
        return $this->db->get();
    }

    public function get_sarana_by_id($id) {
        return $this->db->get_where('tbl_sarana', ['id' => $id])->row();
    }

    // Untuk pilihan dropdown lokasi
    public function get_all_prasarana() {
        return $this->db->get('tbl_sarpras')->result(); 
    }

    public function insert_sarana($data) {
        return $this->db->insert('tbl_sarana', $data);
    }

    public function update_sarana($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tbl_sarana', $data);
    }

    public function delete_sarana($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_sarana');
    }
}
