<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_barang_model extends CI_Model {

    public function get_all() {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tbl_master_barang')->result();
    }

    public function insert($data) {
        return $this->db->insert('tbl_master_barang', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tbl_master_barang', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_master_barang');
    }
}
