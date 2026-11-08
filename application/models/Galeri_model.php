<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri_model extends CI_Model {

    public function get_all_galeri() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tbl_galeri');
    }

    public function insert_galeri($data) {
        return $this->db->insert('tbl_galeri', $data);
    }

    public function get_galeri_by_id($id) {
        return $this->db->get_where('tbl_galeri', ['id' => $id]);
    }

    public function delete_galeri($id) {
        return $this->db->delete('tbl_galeri', ['id' => $id]);
    }

}
