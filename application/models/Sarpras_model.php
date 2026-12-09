<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sarpras_model extends CI_Model {

    public function get_all_sarpras() {
        return $this->db->get('tbl_sarpras');
    }

    public function get_sarpras_by_id($id) {
        return $this->db->get_where('tbl_sarpras', ['id' => $id])->row();
    }

    public function insert_sarpras($data) {
        return $this->db->insert('tbl_sarpras', $data);
    }

    public function update_sarpras($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tbl_sarpras', $data);
    }

    public function delete_sarpras($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_sarpras');
    }
}
