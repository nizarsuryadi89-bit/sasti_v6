<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cp_atp_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_cp_atp()
    {
        $this->db->select('tbl_cp_atp.*, tbl_mapel.nama_mapel, tbl_mapel.kode_mapel');
        $this->db->from('tbl_cp_atp');
        $this->db->join('tbl_mapel', 'tbl_cp_atp.mapel_id = tbl_mapel.id', 'left');
        $this->db->order_by('tbl_mapel.nama_mapel', 'ASC');
        $this->db->order_by('tbl_cp_atp.fase_kelas', 'ASC');
        return $this->db->get()->result();
    }

    public function get_cp_atp_by_id($id)
    {
        return $this->db->get_where('tbl_cp_atp', ['id' => $id])->row();
    }

    public function insert_cp_atp($data)
    {
        return $this->db->insert('tbl_cp_atp', $data);
    }

    public function update_cp_atp($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_cp_atp', $data);
    }

    public function delete_cp_atp($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_cp_atp');
    }
}
