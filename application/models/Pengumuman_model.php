<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman_model extends CI_Model
{

    public function get_all()
    {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tbl_pengumuman')->result_array();
    }

    public function get_active($target_level = 'semua')
    {
        $this->db->where('status', 'aktif');
        if ($target_level != 'semua') {
            $this->db->group_start();
            $this->db->where('target_level', 'semua');
            $this->db->or_where('target_level', $target_level);
            $this->db->group_end();
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tbl_pengumuman')->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('tbl_pengumuman', ['id' => $id])->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('tbl_pengumuman', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_pengumuman', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_pengumuman');
    }
}
