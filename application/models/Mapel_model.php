<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mapel_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_mapel()
    {
        $this->db->order_by('no_urut', 'ASC');
        $this->db->order_by('nama_mapel', 'ASC');
        return $this->db->get('tbl_mapel')->result();
    }

    public function get_mapel_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('tbl_mapel')->row();
    }
}
