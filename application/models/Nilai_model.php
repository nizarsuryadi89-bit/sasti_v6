<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai_model extends CI_Model
{
    public function get_all_nilai()
    {
        // Join siswa dan mapel untuk mendapatkan nama siswa aktif saja (status = '1')
        $this->db->select('n.*, s.nama as nama_siswa, s.foto, r.rombel_nama as rombel_nama');
        $this->db->from('tbl_nilai n');
        $this->db->join('tbl_siswa s', 'n.nim = s.nim', 'inner');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.status', '1');
        $this->db->order_by('s.nama', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function insert_nilai($data)
    {
        return $this->db->insert('tbl_nilai', $data);
    }

    public function save_nilai($nim, $data)
    {
        $this->db->where('nim', $nim);
        $query = $this->db->get('tbl_nilai');
        if ($query->num_rows() > 0) {
            $this->db->where('nim', $nim);
            return $this->db->update('tbl_nilai', $data);
        } else {
            $data['nim'] = $nim;
            return $this->db->insert('tbl_nilai', $data);
        }
    }

    public function hapus_nilai($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_nilai');
    }

    public function get_nilai_by_rombel($rombel_id)
    {
        $this->db->select('n.*, s.nama as nama_siswa, r.rombel_nama as rombel_nama');
        $this->db->from('tbl_nilai n');
        $this->db->join('tbl_siswa s', 'n.nim = s.nim', 'inner');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('s.status', '1');
        $this->db->where('r.rombel_id', $rombel_id);
        $this->db->order_by('s.nama', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    function get_nilai_by_user($username)
    {
        $this->db->select('n.*, s.nama as nama_siswa');
        $this->db->from('tbl_nilai n');
        $this->db->join('tbl_siswa s', 'n.nim = s.nim', 'left');
        $this->db->where('s.nim', $username);

        return $query = $this->db->get();

    }

    public function get_nilai_siswa_all_mapel($username)
    {
        // Asumsi username adalah NIM siswa
        $this->db->where('nim', $username);
        $query = $this->db->get('tbl_nilai');
        return $query->result_array();
    }


}
