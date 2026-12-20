<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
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

    public function lock_user_by_username($username) {
        $query = $this->db->query('SELECT * FROM users WHERE username = ? LIMIT 1 FOR UPDATE', [$username]);
        if ($query === false) {
            throw new RuntimeException('Gagal mengunci data akun.');
        }
        return $query->row();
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
        $this->db->where('role !=', '');
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('tbl_role_akses');
        $roles = [];
        foreach ($query->result() as $row) {
            $role = trim((string) $row->role);
            if ($role !== '' && !in_array($role, $roles, true)) {
                $roles[] = $role;
            }
        }
        return $roles;
    }

    public function get_roles_map_for_usernames($usernames) {
        $map = [];
        if (empty($usernames) || !is_array($usernames)) {
            return $map;
        }
        $clean = array_values(array_unique(array_filter(array_map('strval', $usernames), function ($u) {
            return trim($u) !== '';
        })));
        if (empty($clean)) {
            return $map;
        }
        $this->db->select('username, role');
        $this->db->from('tbl_role_akses');
        $this->db->where_in('username', $clean);
        $this->db->where('role !=', '');
        $this->db->order_by('id', 'ASC');
        $rows = $this->db->get()->result();
        foreach ($rows as $row) {
            $u = (string) $row->username;
            $r = trim((string) $row->role);
            if ($r === '') {
                continue;
            }
            if (!isset($map[$u])) {
                $map[$u] = [];
            }
            if (!in_array($r, $map[$u], true)) {
                $map[$u][] = $r;
            }
        }
        return $map;
    }

    function update_user_roles($username, $roles_array, $use_transaction = true) {
        $clean_roles = [];
        if (is_array($roles_array)) {
            foreach ($roles_array as $role) {
                $r = trim((string) $role);
                if ($r !== '' && !in_array($r, $clean_roles, true)) {
                    $clean_roles[] = $r;
                }
            }
        }

        if ($use_transaction) {
            $this->db->trans_start();
        }
        $this->db->delete('tbl_role_akses', ['username' => $username]);
        if (!empty($clean_roles)) {
            $data = [];
            foreach ($clean_roles as $role) {
                $data[] = [
                    'username' => $username,
                    'role' => $role
                ];
            }
            $this->db->insert_batch('tbl_role_akses', $data);
        }
        if ($use_transaction) {
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return true;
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
