<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    public function lock_user_by_username($username) {
        if (!$this->db->trans_active()) {
            throw new LogicException('Penguncian akun memerlukan transaksi.');
        }
        $query = $this->db->query('SELECT id FROM users WHERE username = ? LIMIT 1 FOR UPDATE', [$username]);
        if ($query === false) {
            throw new RuntimeException('Akun belum dapat dikunci.');
        }
        $user = $query->row_array();
        $query->free_result();
        return $user;
    }

    public function get_user($username) {
        return $this->db->get_where('users', ['username' => $username])->row();
    }
    
    function get_siswa_by_nim($nim) {
        $this->db->where('nim', $nim);
        $this->db->where('status', '1'); // Pastikan hanya mengambil siswa yang aktif
        return $this->db->get('tbl_siswa')->row();
    }

    function insert_user($data) {
        return $this->db->insert('users', $data);
    }

    function get_all_users() {
        $this->db->select('users.*, tbl_siswa.nama, tbl_rombel.rombel_nama, tbl_rombel.no_urut');
        $this->db->from('users');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->where('users.level !=', 'admin'); // Hanya ambil user yang bukan admin
        $this->db->where('tbl_siswa.status', '1'); // Hanya ambil user dari siswa yang aktif
        $this->db->order_by('tbl_rombel.no_urut', 'asc');
        $this->db->order_by('tbl_siswa.nama', 'asc');
        return $this->db->get()->result();
    }

    function update_user($key, $data, $by_id = false) {
        if ($by_id) {
            $this->db->where('id', $key);
        } else {
            $this->db->where('username', $key);
        }
        return $this->db->update('users', $data);
    }

    function get_all_users_guru() {
        $this->db->select('users.*, tbl_guru.guru_namalengkap, tbl_guru.guru_nip, tbl_guru.guru_mapel');
        $this->db->from('users');
        $this->db->join('tbl_guru', 'users.username = tbl_guru.guru_nip');
        $this->db->order_by('tbl_guru.guru_namalengkap', 'asc');
        return $this->db->get()->result();
    }

    function update_user_guru($key, $data) {
        $this->db->where('username', $key);
        return $this->db->update('users', $data);
    }

    function get_user_by_username($username) {
        $this->db->where('username', $username);
        return $this->db->get('users')->row();
    }
    function get_all_admins() {
        $this->db->where_in('level', ['admin', 'administrator']);
        return $this->db->get('users')->result();
    }

    function delete_user($id) {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }

    function get_user_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    function get_user_roles($username) {
        $this->db->select('role');
        $this->db->where('username', $username);
        $query = $this->db->get('tbl_role_akses');
        $roles = [];
        foreach ($query->result() as $row) {
            $roles[] = $row->role;
        }
        return $roles;
    }

    function update_user_roles($username, $roles_array) {
        $this->db->trans_start();
        // Clear old roles
        $this->db->delete('tbl_role_akses', ['username' => $username]);
        // Insert new roles
        if (!empty($roles_array)) {
            $data = [];
            foreach ($roles_array as $role) {
                $data[] = [
                    'username' => $username,
                    'role' => $role
                ];
            }
            $this->db->insert_batch('tbl_role_akses', $data);
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function increment_login_count($id) {
        $this->db->set('login_count', 'login_count+1', FALSE);
        $this->db->where('id', $id);
        $this->db->update('users');
    }

    public function get_top_active_guru($limit = 10) {
        $this->db->select('users.*, tbl_guru.guru_namalengkap, tbl_guru.guru_mapel');
        $this->db->from('users');
        $this->db->join('tbl_guru', 'users.username = tbl_guru.guru_nip');
        $this->db->where('users.login_count >', 0);
        $this->db->order_by('users.login_count', 'DESC');
        $this->db->order_by('users.last_login', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    function get_all_users_ortu() {
        $this->db->select("users.*, tbl_siswa.nama as nama_siswa, tbl_rombel.rombel_nama, tbl_rombel.no_urut");
        $this->db->from('users');
        $this->db->join('tbl_siswa', "REPLACE(users.username, 'ortu_', '') = tbl_siswa.nim", 'left');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->where('users.level', 'orangtua');
        $this->db->order_by('tbl_rombel.no_urut', 'ASC');
        $this->db->order_by('tbl_siswa.nama', 'ASC');
        return $this->db->get()->result();
    }
}
