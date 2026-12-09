<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Akses Sarpras memakai session/auth existing, dengan otoritas dari DB terkini. */
class Sarpras_access
{
    protected $ci;
    protected $resolved = false;
    protected $user = null;
    protected $roles = [];
    protected $status = 401;

    public function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->config->load('sarpras', true);
    }

    public function role_options()
    {
        return $this->ci->config->item('roles', 'sarpras');
    }

    public function can($permission = 'view')
    {
        if (!is_string($permission) || !in_array($permission, $this->ci->config->item('permissions', 'sarpras'), true)) {
            return false;
        }
        $this->resolve();
        if ($this->status !== 200) {
            return false;
        }
        if ($this->user['level'] === 'administrator') {
            return true;
        }
        foreach ($this->roles as $role) {
            if (in_array($permission, $this->role_options()[$role]['permissions'], true)) {
                return true;
            }
        }
        return false;
    }

    public function decision($permission = 'view')
    {
        $allowed = $this->can($permission);
        return $allowed ? 200 : ($this->status === 200 ? 403 : $this->status);
    }

    /** Guest HTML menuju login existing; AJAX menerima JSON 401/403/503. */
    public function require_permission($permission = 'view')
    {
        $status = $this->decision($permission);
        if ($status === 200) {
            return true;
        }
        if ($status === 401 && !$this->ci->input->is_ajax_request()) {
            // Hapus identitas kedaluwarsa agar Auth tidak mengarahkan kembali ke Home lalu Sarpras.
            $this->ci->session->unset_userdata([
                'user_id', 'level', 'username', 'nama', 'roles', 'current_role',
                'has_switched_role', 'is_kepsek', 'active_anak', 'nis_siswa',
            ]);
            redirect('auth');
            return false;
        }
        $message = $status === 503 ? 'Pemeriksaan akses Sarpras belum tersedia.' : 'Anda tidak memiliki izin untuk mengakses Sarpras.';
        $this->deny($status, $message);
        return false;
    }

    public function current_user()
    {
        $this->resolve();
        return $this->status === 200 ? $this->user : null;
    }

    public function menu_items()
    {
        return $this->can('view') ? $this->ci->config->item('menu', 'sarpras') : [];
    }

    /** Token session khusus form role; tidak mengubah pengaturan CSRF global. */
    public function form_token()
    {
        $token = $this->ci->session->userdata('sarpras_form_token');
        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) {
            $token = bin2hex(random_bytes(32));
            $this->ci->session->set_userdata('sarpras_form_token', $token);
        }
        return $token;
    }

    public function valid_form_token($submitted)
    {
        $token = $this->ci->session->userdata('sarpras_form_token');
        return is_string($token) && strlen($token) === 64 && is_string($submitted)
            && hash_equals($token, $submitted);
    }

    /** Kedua form akun existing yang dapat menetapkan role Sarpras. */
    public function require_role_form()
    {
        if (!$this->require_permission('manage_roles')) {
            return false;
        }
        if ($this->ci->input->method() !== 'post') {
            $this->ci->output->set_header('Allow: POST');
            $this->deny(405, 'Penyimpanan akun harus menggunakan POST.');
            return false;
        }
        if (!$this->valid_form_token($this->ci->input->post('sarpras_form_token'))) {
            $this->deny(403, 'Form kedaluwarsa atau token tidak valid. Muat ulang halaman akun.');
            return false;
        }
        return true;
    }

    public function validate_roles($submitted)
    {
        if ($submitted === null || $submitted === []) {
            return ['guru_umum'];
        }
        if (!is_array($submitted) || count($submitted) > 30) {
            throw new InvalidArgumentException('Pilihan role tidak valid.');
        }
        $allowed = array_merge($this->ci->config->item('existing_roles', 'sarpras'), array_keys($this->role_options()));
        // Form akun existing juga menyediakan role dari master hak akses.
        $query = $this->ci->db->select('hak_nama')->get('tbl_hakakases');
        if ($query === false) {
            throw new RuntimeException('Daftar hak akses belum tersedia.');
        }
        foreach ($query->result_array() as $row) {
            $role = strtolower(str_replace([' ', '/'], '_', $row['hak_nama']));
            $aliases = ['guru' => 'guru_umum', 'bp_bk' => 'bk', 'kepala_sekolah' => 'kepsek'];
            $allowed[] = isset($aliases[$role]) ? $aliases[$role] : $role;
        }
        $query->free_result();
        foreach ($submitted as $role) {
            if (!is_string($role) || !in_array($role, $allowed, true)) {
                throw new InvalidArgumentException('Pilihan role tidak dikenali.');
            }
        }
        return array_values(array_unique($submitted));
    }

    public function refresh()
    {
        $this->resolved = false;
        $this->user = null;
        $this->roles = [];
        $this->status = 401;
    }

    protected function resolve()
    {
        if ($this->resolved) {
            return;
        }
        $this->resolved = true;
        $id = $this->ci->session->userdata('user_id');
        if ((!is_int($id) && !is_string($id)) || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $id) || $id > 2147483647) {
            return;
        }
        $db = $this->ci->db;
        $db->reset_query();
        // Gagal tertutup tanpa memutus tampilan modul lain jika DB gagal.
        $debug = $db->db_debug;
        $db->db_debug = false;
        try {
            $query = $db->select('id, username, nama, level, aktif')->from('users')->where('id', (int) $id)->limit(1)->get();
            if ($query === false) {
                $this->status = 503;
                return;
            }
            $user = $query->row_array();
            $query->free_result();
            if (!$user) {
                return;
            }
            $this->status = 403;
            if ((string) $user['aktif'] !== '1' || !in_array($user['level'], $this->ci->config->item('staff_levels', 'sarpras'), true)) {
                return;
            }
            $this->user = $user;
            if ($user['level'] === 'administrator') {
                $this->status = 200;
                return;
            }
            $db->reset_query();
            $query = $db->select('role')->from('tbl_role_akses')->where('username', $user['username'])->get();
            if ($query === false) {
                $this->status = 503;
                return;
            }
            $options = $this->role_options();
            foreach ($query->result_array() as $row) {
                if (isset($options[$row['role']])) {
                    $this->roles[] = $row['role'];
                }
            }
            $query->free_result();
            $this->status = $this->roles ? 200 : 403;
        } catch (Throwable $exception) {
            $this->status = 503;
        } finally {
            $db->db_debug = $debug;
            $db->reset_query();
        }
    }

    protected function deny($status, $message)
    {
        if ($this->ci->input->is_ajax_request()) {
            $this->ci->output->set_status_header($status)->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => $message]));
        } else {
            show_error($message, $status, 'Akses Sarpras');
        }
    }

    /** Pastikan menu & submenu Sarana Prasarana terdaftar di tbl_menu dan tbl_submenu. */
    public function ensure_menu_registered()
    {
        $db = $this->ci->db;
        if (!$db->table_exists('tbl_menu')) {
            return;
        }

        $db->reset_query();
        $menu = $db->where('url', 'sarpras')->get('tbl_menu')->row();
        if (!$menu) {
            $db->reset_query();
            $menu = $db->where('title', 'Sarpras')->or_where('title', 'Sarana Prasarana')->get('tbl_menu')->row();
        }

        if (!$menu) {
            $fields_m = $db->list_fields('tbl_menu');
            $m_data = [
                'title'      => 'Sarpras',
                'url'        => '#',
                'akses_role' => 'administrator,superadmin,admin,guru,operator,wakasek,kepsek',
                'urutan'     => 10,
                'is_active'  => 1,
            ];
            if (in_array('kategori', $fields_m, true)) {
                $m_data['kategori'] = 'Sarana Prasarana';
            }
            if (in_array('icon', $fields_m, true)) {
                $m_data['icon'] = 'bi bi-buildings';
            }
            $db->insert('tbl_menu', $m_data);
            $menu_id = (int) $db->insert_id();
        } else {
            $menu_id = (int) $menu->id;
            if ($menu->url !== '#') {
                $db->where('id', $menu_id)->update('tbl_menu', ['url' => '#']);
            }
        }

        if ($menu_id <= 0 || !$db->table_exists('tbl_submenu')) {
            return;
        }

        $this->ci->config->load('sarpras', true);
        $items = $this->ci->config->item('menu', 'sarpras');
        if (!is_array($items) || empty($items)) {
            $items = [
                ['label' => 'Dashboard Sarpras', 'url' => 'sarpras/dashboard'],
                ['label' => 'Master Area', 'url' => 'sarpras/area'],
                ['label' => 'Master Gedung', 'url' => 'sarpras/gedung'],
                ['label' => 'Master Lantai', 'url' => 'sarpras/lantai'],
                ['label' => 'Master Ruangan', 'url' => 'sarpras/ruangan'],
                ['label' => 'Kategori Barang', 'url' => 'sarpras/kategori_barang'],
                ['label' => 'Master Barang', 'url' => 'sarpras/barang'],
                ['label' => 'Data Inventaris', 'url' => 'sarpras/inventaris'],
            ];
        }

        $fields_s = $db->list_fields('tbl_submenu');
        $urutan = 1;
        foreach ($items as $item) {
            $url = $item['url'];
            $exists = $db->where('url', $url)->get('tbl_submenu')->row();
            if (!$exists) {
                $s_data = [
                    'menu_id'    => $menu_id,
                    'title'      => $item['label'],
                    'url'        => $url,
                    'akses_role' => $menu ? ($menu->akses_role ?: 'administrator,superadmin,admin') : 'administrator,superadmin,admin,guru,operator,wakasek,kepsek',
                    'urutan'     => $urutan,
                    'is_active'  => 1,
                ];
                if (in_array('kategori_submenu', $fields_s, true)) {
                    $s_data['kategori_submenu'] = 'Sarana Prasarana';
                }
                if (in_array('icon', $fields_s, true)) {
                    $s_data['icon'] = 'bi bi-building';
                }
                $db->insert('tbl_submenu', $s_data);
            }
            $urutan++;
        }
    }
}
