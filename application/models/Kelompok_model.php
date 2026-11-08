<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelompok_model extends CI_Model
{
    public function get_kelompok_by_jadwal($jadwal_id)
    {
        $this->db->where('jadwal_id', $jadwal_id);
        $this->db->order_by('id', 'ASC');
        return $this->db->get('tbl_kelompok')->result();
    }

    public function get_members($kelompok_id)
    {
        $this->db->select('s.*');
        $this->db->from('tbl_kelompok_siswa ks');
        $this->db->join('tbl_siswa s', 'ks.siswa_nim = s.nim');
        $this->db->where('ks.kelompok_id', $kelompok_id);
        return $this->db->get()->result();
    }

    public function insert_kelompok($data)
    {
        $this->db->insert('tbl_kelompok', $data);
        return $this->db->insert_id();
    }

    public function insert_member($data)
    {
        $this->db->insert('tbl_kelompok_siswa', $data);
    }

    public function delete_all_by_jadwal($jadwal_id)
    {
        // Get all group IDs for this schedule
        $this->db->select('id');
        $this->db->where('jadwal_id', $jadwal_id);
        $groups = $this->db->get('tbl_kelompok')->result();
        
        if (!empty($groups)) {
            $group_ids = array_column($groups, 'id');
            $this->db->where_in('kelompok_id', $group_ids);
            $this->db->delete('tbl_kelompok_siswa');
        }

        $this->db->where('jadwal_id', $jadwal_id);
        $this->db->delete('tbl_kelompok');
    }

    public function update_nilai_kelompok($kelompok_id, $nilai)
    {
        $this->db->where('id', $kelompok_id);
        $this->db->update('tbl_kelompok', ['nilai' => $nilai]);
    }

    public function delete_member($kelompok_id, $siswa_nim)
    {
        $this->db->where('kelompok_id', $kelompok_id);
        $this->db->where('siswa_nim', $siswa_nim);
        $this->db->delete('tbl_kelompok_siswa');
    }

    public function delete_kelompok($kelompok_id)
    {
        $this->db->where('kelompok_id', $kelompok_id);
        $this->db->delete('tbl_kelompok_siswa');
        $this->db->where('id', $kelompok_id);
        $this->db->delete('tbl_kelompok');
    }

    public function get_available_students($jadwal_id, $rombel_id)
    {
        // Get students already in groups for this jadwal
        $this->db->select('siswa_nim');
        $this->db->from('tbl_kelompok_siswa ks');
        $this->db->join('tbl_kelompok k', 'ks.kelompok_id = k.id');
        $this->db->where('k.jadwal_id', $jadwal_id);
        $already_assigned_query = $this->db->get_compiled_select();

        $this->db->select('s.*');
        $this->db->from('tbl_siswa s');
        $this->db->where('s.rombel_id', $rombel_id);
        $this->db->where('s.status', '1');
        $this->db->where("s.nim NOT IN ($already_assigned_query)", NULL, FALSE);
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }
}
