<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('log_activity')) {
    /**
     * Catat log aktivitas pengguna ke dalam tbl_activity_logs
     * 
     * @param string $action      Nama aksi (contoh: 'LOGIN', 'LOGOUT', 'SIMPAN_DATA', 'HAPUS_DATA', dsb)
     * @param string $description Keterangan / rincian aktivitas
     * @param string|null $username Username pengguna (opsional, otomatis dari session jika null)
     * @param string|null $role     Role/Level pengguna (opsional, otomatis dari session jika null)
     * @param string|null $nama_user Nama lengkap pengguna (opsional, otomatis dari session jika null)
     * @param string|int|null $user_id ID pengguna (opsional, otomatis dari session jika null)
     * @return bool
     */
    function log_activity($action = 'ACTIVITY', $description = '', $username = null, $role = null, $nama_user = null, $user_id = null) {
        $CI =& get_instance();
        if (!$CI) {
            return false;
        }

        // Pastikan library session & user_agent tersedia
        if (!isset($CI->session)) {
            $CI->load->library('session');
        }
        if (!isset($CI->agent)) {
            $CI->load->library('user_agent');
        }

        // Kompatibilitas jika dipanggil dengan 1 argumen teks deskripsi (legacy)
        $known_actions = ['LOGIN', 'LOGOUT', 'LOGIN_FAILED', 'CETAK_KARTU', 'CLEAR_LOGS', 'CREATE', 'UPDATE', 'DELETE', 'SIMPAN_DATA', 'HAPUS_DATA', 'SWITCH_ROLE'];
        if (empty($description) && !empty($action) && !in_array(strtoupper(trim($action)), $known_actions)) {
            $description = $action;
            $action = 'ACTIVITY';
        }

        // Resolusi user_id
        if ($user_id === null) {
            $user_id = $CI->session->userdata('user_id');
            if (empty($user_id)) {
                $user_id = 0;
            }
        }

        // Resolusi username
        if ($username === null) {
            $username = $CI->session->userdata('username');
            if (empty($username)) {
                $username = ($user_id == 0) ? 'guest' : 'system';
            }
        }

        // Resolusi nama_user
        if ($nama_user === null) {
            $nama_user = $CI->session->userdata('nama');
            if (empty($nama_user)) {
                $nama_user = $username;
            }
        }

        // Resolusi role
        if ($role === null) {
            $role = $CI->session->userdata('level');
            if (empty($role)) {
                $role = $CI->session->userdata('current_role');
            }
            if (empty($role)) {
                $role = ($user_id == 0) ? 'Guest' : 'User';
            }
        }

        // Format role agar rapi dan konsisten dengan tampilan badge
        $role_clean = strtolower(trim($role));
        if ($role_clean === 'admin' || $role_clean === 'administrator') {
            $role_formatted = 'Administrator';
        } elseif ($role_clean === 'guru') {
            $role_formatted = 'Guru';
        } elseif ($role_clean === 'siswa') {
            $role_formatted = 'Siswa';
        } elseif ($role_clean === 'orangtua' || $role_clean === 'ortu') {
            $role_formatted = 'Orangtua';
        } elseif ($role_clean === 'operator') {
            $role_formatted = 'Operator';
        } elseif ($role_clean === 'kantin' || $role_clean === 'kasir') {
            $role_formatted = 'Kantin';
        } else {
            $role_formatted = ucfirst($role);
        }

        $ip_address = $CI->input->ip_address();
        $user_agent = $CI->agent ? $CI->agent->agent_string() : '';

        $log_data = array(
            'user_id'     => (string)$user_id,
            'username'    => (string)$username,
            'nama_user'   => (string)$nama_user,
            'role'        => (string)$role_formatted,
            'action'      => strtoupper((string)$action),
            'description' => (string)$description,
            'ip_address'  => (string)$ip_address,
            'user_agent'  => (string)$user_agent,
            'created_at'  => date('Y-m-d H:i:s')
        );

        // 1. Simpan ke tbl_activity_logs (tabel audit utama yang ditampilkan di /activity_log)
        if ($CI->db->table_exists('tbl_activity_logs')) {
            return $CI->db->insert('tbl_activity_logs', $log_data);
        }

        // 2. Fallback jika hanya ada tbl_activity_log (singular legacy)
        if ($CI->db->table_exists('tbl_activity_log')) {
            $singular_data = array(
                'user_id'    => $user_id,
                'username'   => $username,
                'ip_address' => $ip_address,
                'user_agent' => $user_agent,
                'url'        => current_url(),
                'created_at' => date('Y-m-d H:i:s')
            );
            if ($CI->db->field_exists('activity', 'tbl_activity_log')) {
                $singular_data['activity'] = $action . ': ' . $description;
            }
            return $CI->db->insert('tbl_activity_log', $singular_data);
        }

        return false;
    }
}
