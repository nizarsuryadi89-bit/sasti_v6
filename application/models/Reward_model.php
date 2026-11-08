<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reward_model extends CI_Model {
    public function get_all_reward() {
        return $this->db->get('tbl_reward');
    }

    public function get_reward_by_id($reward_id) {
        $this->db->where('reward_id', $reward_id);
        return $this->db->get('tbl_reward')->row();
    }

    public function insert_reward_siswa($data) {
        return $this->db->insert('tbl_reward_siswa', $data);
    }

    /**
     * Pengajuan Reward Methods
     */
    
    /**
     * Insert pengajuan reward oleh siswa
     */
    public function insert_pengajuan_reward($data) {
        return $this->db->insert('tbl_pengajuan_reward', $data);
    }

    /**
     * Get pengajuan reward siswa
     */
    public function get_pengajuan_by_siswa($nim, $status = null) {
        $this->db->select('pr.*, r.reward_nama, r.reward_point, s.nama as nama_siswa, rom.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_pengajuan_reward pr');
        $this->db->join('tbl_reward r', 'r.reward_id = pr.reward_id');
        $this->db->join('tbl_siswa s', 's.nim = pr.nim', 'left');
        $this->db->join('tbl_rombel rom', 'rom.rombel_id = s.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'g.guru_nip = pr.guru_nip', 'left');
        $this->db->where('pr.nim', $nim);
        if ($status !== null) {
            $this->db->where('pr.status', $status);
        }
        $this->db->order_by('pr.tanggal_pengajuan', 'DESC');
        return $this->db->get();
    }

    /**
     * Get semua pengajuan (untuk guru/admin)
     */
    public function get_all_pengajuan($status = null, $nim = null) {
        $this->db->select('pr.*, r.reward_nama, r.reward_point, s.nama as nama_siswa, rom.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_pengajuan_reward pr');
        $this->db->join('tbl_reward r', 'r.reward_id = pr.reward_id');
        $this->db->join('tbl_siswa s', 's.nim = pr.nim', 'left');
        $this->db->join('tbl_rombel rom', 'rom.rombel_id = s.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'g.guru_nip = pr.guru_nip', 'left');
        if ($status !== null && $status !== 'all') {
            $this->db->where('pr.status', $status);
        }
        if ($nim !== null) {
            $this->db->where('pr.nim', $nim);
        }
        $this->db->order_by('pr.tanggal_pengajuan', 'DESC');
        return $this->db->get();
    }

    /**
     * Get pengajuan by ID
     */
    public function get_pengajuan_by_id($id) {
        $this->db->select('pr.*, r.reward_nama, r.reward_point, s.nama as nama_siswa, rom.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_pengajuan_reward pr');
        $this->db->join('tbl_reward r', 'r.reward_id = pr.reward_id');
        $this->db->join('tbl_siswa s', 's.nim = pr.nim', 'left');
        $this->db->join('tbl_rombel rom', 'rom.rombel_id = s.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'g.guru_nip = pr.guru_nip', 'left');
        $this->db->where('pr.id', $id);
        return $this->db->get()->row();
    }

    /**
     * Update status pengajuan (approve/reject)
     */
    public function update_pengajuan($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tbl_pengajuan_reward', $data);
    }

    /**
     * Count pengajuan by status
     */
    public function count_pengajuan_by_status($status, $nim = null) {
        $this->db->where('status', $status);
        if ($nim !== null) {
            $this->db->where('nim', $nim);
        }
        $this->db->from('tbl_pengajuan_reward');
        return $this->db->count_all_results();
    }

    /**
     * Master Data Reward Methods
     */
    public function insert_reward($data) {
        return $this->db->insert('tbl_reward', $data);
    }

    public function update_reward($id, $data) {
        $this->db->where('reward_id', $id);
        return $this->db->update('tbl_reward', $data);
    }

    public function delete_reward($id) {
        $this->db->where('reward_id', $id);
        return $this->db->delete('tbl_reward');
    }
} 