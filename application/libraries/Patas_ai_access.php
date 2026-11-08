<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Gerbang PatasAI berdasarkan akun aktif dan konfigurasi role tbl_menu existing. */
class Patas_ai_access
{
    protected $ci;
    protected $resolved = false;
    protected $status = 401;
    protected $context = null;
    protected $menu = null;

    public function __construct() { $this->ci =& get_instance(); }
    public function can_access() { $this->resolve(); return $this->status === 200; }
    public function decision() { $this->resolve(); return $this->status; }

    public function require_access()
    {
        $status = $this->decision();
        if ($status === 200) return true;
        if ($status === 401 && !$this->ci->input->is_ajax_request()) {
            redirect('auth');
            return false;
        }
        show_error($status === 503 ? 'Konfigurasi akses PatasAI belum tersedia.' : 'Anda tidak memiliki izin untuk mengakses PatasAI.', $status, 'Akses PatasAI');
        return false;
    }

    public function menu_item() { $this->resolve(); return $this->status === 200 ? $this->menu : null; }
    public function user_context() { $this->resolve(); return $this->status === 200 ? $this->context : null; }
    public function tool_token()
    {
        $token = $this->ci->session->userdata('patas_ai_tool_token');
        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) {
            $token = bin2hex(random_bytes(32));
            $this->ci->session->set_userdata('patas_ai_tool_token', $token);
        }
        return $token;
    }
    public function valid_tool_token($submitted)
    {
        $token = $this->ci->session->userdata('patas_ai_tool_token');
        return is_string($token) && is_string($submitted) && strlen($token) === 64 && hash_equals($token, $submitted);
    }
    public function refresh() { $this->resolved = false; $this->status = 401; $this->context = null; $this->menu = null; }

    protected function resolve()
    {
        if ($this->resolved) return;
        $this->resolved = true;
        $id = $this->ci->session->userdata('user_id');
        if ((!is_int($id) && !is_string($id)) || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $id)) return;

        $db = $this->ci->db;
        $debug = $db->db_debug;
        $db->db_debug = false;
        try {
            $query = $db->select('id, username, nama, level, aktif')->from('users')->where('id', (int) $id)->limit(1)->get();
            if ($query === false) { $this->status = 503; return; }
            $user = $query->row_array();
            $query->free_result();
            if (!$user) return;
            $this->status = 403;
            if ((string) $user['aktif'] !== '1') return;

            $query = $db->select('title, url, icon, akses_role, is_active')->from('tbl_menu')
                ->where('url', 'patas-ai')->where('is_active', 1)->limit(1)->get();
            if ($query === false) { $this->status = 503; return; }
            $menu = $query->row_array();
            $query->free_result();
            if (!$menu) { $this->status = 503; return; }

            $role = $this->ci->session->userdata('current_role');
            if (!is_string($role) || !preg_match('/^[a-z0-9_]{1,50}$/D', $role)) {
                $role = $user['level'] === 'guru' ? 'guru_umum' : $user['level'];
            }
            if (!$this->role_is_current($user, $role)) return;

            $allowed = array_filter(array_map('trim', explode(',', (string) $menu['akses_role'])), 'strlen');
            $menuRole = $role === 'guru_umum' ? 'guru' : $role;
            if (!in_array($role, $allowed, true) && !in_array($menuRole, $allowed, true)) return;

            $this->menu = $menu;
            $this->context = $this->build_context($user, $role);
            $this->status = 200;
        } catch (Throwable $exception) {
            $this->status = 503;
        } finally {
            $db->db_debug = $debug;
            $db->reset_query();
        }
    }

    protected function role_is_current(array $user, $role)
    {
        if ($role === $user['level'] || ($user['level'] === 'guru' && in_array($role, ['guru', 'guru_umum'], true))) return true;
        $query = $this->ci->db->select('role')->from('tbl_role_akses')->where('username', $user['username'])->where('role', $role)->limit(1)->get();
        if ($query === false) throw new RuntimeException('Role assignment tidak dapat diperiksa.');
        $assigned = $query->num_rows() === 1;
        $query->free_result();
        if ($assigned) return true;
        if (!in_array($role, ['walikelas', 'bk'], true)) return false;

        $guru = $this->ci->db->select('guru_id, guru_mapel')->from('tbl_guru')->where('guru_nip', $user['username'])->limit(1)->get()->row_array();
        if (!$guru) return false;
        if ($role === 'walikelas') {
            return $this->ci->db->from('tbl_rombel')->where('walikelas_id', $guru['guru_id'])->limit(1)->count_all_results() > 0;
        }
        $mapel = strtolower((string) $guru['guru_mapel']);
        return strpos($mapel, 'bk') !== false || strpos($mapel, 'konseling') !== false || strpos($mapel, 'bimbingan') !== false
            || $this->ci->db->from('tbl_siswa')->where('gurubp_id', $guru['guru_id'])->where('status', '1')->limit(1)->count_all_results() > 0;
    }

    protected function build_context(array $user, $role)
    {
        $context = [
            'user_id' => (int) $user['id'],
            'nama' => (string) ($this->ci->session->userdata('nama') ?: $user['nama'] ?: $user['username']),
            'role' => $role, 'guru_id' => null, 'siswa_id' => null,
            'kelas_id' => null, 'wali_kelas_id' => null
        ];
        if ($user['level'] === 'siswa') {
            $siswa = $this->ci->db->select('nim, rombel_id')->from('tbl_siswa')->where('nim', $user['username'])->limit(1)->get()->row_array();
            if ($siswa) {
                $context['siswa_id'] = $siswa['nim'];
                $context['kelas_id'] = $siswa['rombel_id'] !== null ? (int) $siswa['rombel_id'] : null;
                if ($context['kelas_id']) {
                    $rombel = $this->ci->db->select('walikelas_id')->from('tbl_rombel')->where('rombel_id', $context['kelas_id'])->limit(1)->get()->row_array();
                    $context['wali_kelas_id'] = $rombel && $rombel['walikelas_id'] !== null ? (int) $rombel['walikelas_id'] : null;
                }
            }
        } elseif ($user['level'] === 'guru') {
            $guru = $this->ci->db->select('guru_id')->from('tbl_guru')->where('guru_nip', $user['username'])->limit(1)->get()->row_array();
            if ($guru) {
                $context['guru_id'] = (int) $guru['guru_id'];
                $rombel = $this->ci->db->select('rombel_id')->from('tbl_rombel')->where('walikelas_id', $guru['guru_id'])->limit(1)->get()->row_array();
                if ($rombel) {
                    $context['kelas_id'] = (int) $rombel['rombel_id'];
                    $context['wali_kelas_id'] = (int) $guru['guru_id'];
                }
            }
        }
        return $context;
    }
}
