<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Guru extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Guru_model');
        $this->load->model('User_model');

        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE, PUT");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");

        if ($this->input->method() === 'options') {
            $this->_response(['success' => true]);
        }
    }

    private function _response($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    private function _check_token()
    {
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');

        if (empty($auth_header)) {
            $this->_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        $parts = explode(' ', $auth_header);
        if (count($parts) != 2 || strtolower($parts[0]) !== 'bearer') {
            $this->_response(['success' => false, 'message' => 'Format token tidak valid'], 401);
        }

        $token = $parts[1];
        $payload = json_decode(base64_decode($token));

        if (!$payload || !isset($payload->id)) {
            $this->_response(['success' => false, 'message' => 'Token tidak valid'], 401);
        }

        return $payload;
    }

    private function _get_input()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $input = $this->input->post();
        }
        return $input;
    }

    private function _require_admin($payload)
    {
        if (!isset($payload->level) || $payload->level != 'administrator') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }
    }

    private function _require_staff($payload)
    {
        $allowed = ['administrator', 'admin', 'guru', 'kepsek'];
        if (!isset($payload->level) || !in_array($payload->level, $allowed)) {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }
    }

    private function _table_fields($table)
    {
        if (!$this->db->table_exists($table)) {
            return [];
        }
        return $this->db->list_fields($table);
    }

    private function _filter_fields($data, $table)
    {
        $fields = $this->_table_fields($table);
        if (empty($fields)) {
            return [];
        }
        return array_intersect_key($data, array_flip($fields));
    }

    private function _normalize_guru($guru)
    {
        if (!$guru) {
            return null;
        }

        $row = is_array($guru) ? $guru : (array) $guru;
        $foto = isset($row['foto']) ? $row['foto'] : null;

        $row['foto_url'] = $foto ? base_url('assets/foto_guru/' . $foto) : null;
        $row['status_text'] = (isset($row['status']) && (string) $row['status'] === '0') ? 'Pensiun' : 'Aktif';

        return $row;
    }

    private function _guru_payload($input, $is_update = false)
    {
        $data = [];

        $field_map = [
            'guru_nip' => 'guru_nip',
            'nip' => 'guru_nip',
            'guru_namalengkap' => 'guru_namalengkap',
            'nama' => 'guru_namalengkap',
            'guru_jk' => 'guru_jk',
            'jenis_kelamin' => 'guru_jk',
            'guru_mapel' => 'guru_mapel',
            'mapel' => 'guru_mapel',
            'foto' => 'foto',
            'kepegawaian_id' => 'kepegawaian_id',
            'status' => 'status',
        ];

        foreach ($field_map as $input_key => $db_key) {
            if (isset($input[$input_key])) {
                $data[$db_key] = is_string($input[$input_key]) ? trim($input[$input_key]) : $input[$input_key];
            }
        }

        if (!$is_update) {
            if (!isset($data['guru_password'])) {
                $data['guru_password'] = md5('123456');
            }
            if (!isset($data['foto'])) {
                $data['foto'] = 'default.png';
            }
            if (!isset($data['kepegawaian_id'])) {
                $data['kepegawaian_id'] = 1;
            }
            if (!isset($data['status'])) {
                $data['status'] = 1;
            }
        }

        if (isset($data['kepegawaian_id'])) {
            $data['kepegawaian_id'] = (int) $data['kepegawaian_id'];
        }
        if (isset($data['status'])) {
            $data['status'] = (int) $data['status'];
        }

        return $this->_filter_fields($data, 'tbl_guru');
    }

    private function _create_or_update_user($username, $level = 'guru', $password = 'patasjuara', $aktif = 1)
    {
        if (empty($username)) {
            return false;
        }

        $user_data = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'level' => $level,
            'aktif' => (int) $aktif,
        ];
        $user_data = $this->_filter_fields($user_data, 'users');

        $user = $this->User_model->get_user_by_username($username);
        if ($user) {
            unset($user_data['username']);
            if (empty($user_data)) {
                return true;
            }
            return $this->User_model->update_user($user->id, $user_data, true);
        }

        return $this->User_model->insert_user($user_data);
    }

    private function _ensure_default_role($username)
    {
        if (empty($username) || !$this->db->table_exists('tbl_role_akses')) {
            return;
        }

        $exists = $this->db->get_where('tbl_role_akses', [
            'username' => $username,
            'role' => 'guru_umum'
        ])->row();

        if (!$exists) {
            $this->db->insert('tbl_role_akses', [
                'username' => $username,
                'role' => 'guru_umum'
            ]);
        }
    }

    public function index()
    {
        $payload = $this->_check_token();
        $this->_require_staff($payload);

        $status = $this->input->get('status');
        $q = trim((string) $this->input->get('q'));

        if ($status === 'pensiun' || $status === '0') {
            $guru = $this->Guru_model->get_retired_guru()->result();
        } elseif ($status === 'semua' || $status === 'all') {
            $guru = $this->Guru_model->get_all_guru(false)->result();
        } else {
            $guru = $this->Guru_model->get_all_guru(true)->result();
        }

        if ($q !== '') {
            $guru = array_values(array_filter($guru, function ($row) use ($q) {
                $haystack = strtolower(($row->guru_nip ?? '') . ' ' . ($row->guru_namalengkap ?? '') . ' ' . ($row->guru_mapel ?? ''));
                return strpos($haystack, strtolower($q)) !== false;
            }));
        }

        $data = array_map([$this, '_normalize_guru'], $guru);

        $this->_response([
            'success' => true,
            'data' => $data,
            'total' => count($data)
        ]);
    }

    public function detail($guru_id = null)
    {
        $payload = $this->_check_token();
        $this->_require_staff($payload);

        if (!$guru_id) {
            $guru_id = $this->input->get('guru_id');
        }

        if (!$guru_id) {
            $this->_response(['success' => false, 'message' => 'Guru ID harus diisi'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_id($guru_id);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }

        $user = !empty($guru->guru_nip) ? $this->User_model->get_user_by_username($guru->guru_nip) : null;
        if ($user && isset($user->password)) {
            unset($user->password);
        }

        $this->_response([
            'success' => true,
            'data' => [
                'guru' => $this->_normalize_guru($guru),
                'user' => $user
            ]
        ]);
    }

    public function by_nip($nip = null)
    {
        $payload = $this->_check_token();
        $this->_require_staff($payload);

        if (!$nip) {
            $nip = $this->input->get('nip');
        }

        if (!$nip) {
            $this->_response(['success' => false, 'message' => 'NIP harus diisi'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_nip($nip);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }

        $this->_response([
            'success' => true,
            'data' => $this->_normalize_guru($guru)
        ]);
    }

    public function tambah()
    {
        $payload = $this->_check_token();
        $this->_require_admin($payload);

        $input = $this->_get_input();
        $nip = isset($input['guru_nip']) ? trim($input['guru_nip']) : (isset($input['nip']) ? trim($input['nip']) : '');
        $nama = isset($input['guru_namalengkap']) ? trim($input['guru_namalengkap']) : (isset($input['nama']) ? trim($input['nama']) : '');

        if ($nama === '') {
            $this->_response(['success' => false, 'message' => 'Nama Lengkap wajib diisi'], 400);
        }

        if ($nip !== '') {
            if ($this->Guru_model->get_guru_by_nip($nip)) {
                $this->_response(['success' => false, 'message' => 'NIP sudah digunakan oleh guru lain'], 400);
            }
            if ($this->User_model->get_user_by_username($nip)) {
                $this->_response(['success' => false, 'message' => 'NIP sudah digunakan sebagai username akun lain'], 400);
            }
        }

        $data = $this->_guru_payload($input, false);

        if (empty($data)) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak valid'], 400);
        }

        $buat_akun = isset($input['buat_akun']) ? (bool) $input['buat_akun'] : false;
        $password = isset($input['password']) && $input['password'] !== '' ? $input['password'] : 'patasjuara';

        $this->db->trans_start();
        $this->Guru_model->insert_guru($data);
        $guru_id = $this->db->insert_id();

        if ($buat_akun && $nip !== '') {
            $this->_create_or_update_user($nip, 'guru', $password, 1);
            $this->_ensure_default_role($nip);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === TRUE) {
            $guru = $this->Guru_model->get_guru_by_id($guru_id);
            $this->_response([
                'success' => true,
                'message' => 'Data GTK berhasil ditambahkan',
                'data' => $this->_normalize_guru($guru)
            ], 201);
        }

        $this->_response(['success' => false, 'message' => 'Gagal menambahkan data GTK'], 500);
    }

    public function edit($guru_id = null)
    {
        $payload = $this->_check_token();
        $this->_require_admin($payload);

        if (!$guru_id) {
            $guru_id = $this->input->get('guru_id');
        }

        if (!$guru_id) {
            $this->_response(['success' => false, 'message' => 'Guru ID harus diisi'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_id($guru_id);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }

        $input = $this->_get_input();
        $nip = isset($input['guru_nip']) ? trim($input['guru_nip']) : (isset($input['nip']) ? trim($input['nip']) : $guru->guru_nip);
        $nama = isset($input['guru_namalengkap']) ? trim($input['guru_namalengkap']) : (isset($input['nama']) ? trim($input['nama']) : $guru->guru_namalengkap);

        if ($nama === '') {
            $this->_response(['success' => false, 'message' => 'Nama Lengkap wajib diisi'], 400);
        }

        $old_nip = $guru->guru_nip;
        if ($nip !== $old_nip && $nip !== '') {
            $cek_nip = $this->Guru_model->get_guru_by_nip($nip);
            if ($cek_nip) {
                $this->_response(['success' => false, 'message' => 'NIP baru sudah digunakan oleh guru lain'], 400);
            }

            $cek_user = $this->User_model->get_user_by_username($nip);
            if ($cek_user) {
                $this->_response(['success' => false, 'message' => 'NIP baru sudah digunakan sebagai username akun lain'], 400);
            }
        }

        $data = $this->_guru_payload($input, true);
        if (empty($data)) {
            $this->_response(['success' => false, 'message' => 'Tidak ada data yang diperbarui'], 400);
        }

        $this->db->trans_start();
        $this->Guru_model->update_guru($guru_id, $data);

        if (!empty($old_nip) && $nip !== $old_nip) {
            $this->db->where('username', $old_nip);
            $this->db->update('users', ['username' => $nip]);

            if ($this->db->table_exists('tbl_role_akses')) {
                $this->db->where('username', $old_nip);
                $this->db->update('tbl_role_akses', ['username' => $nip]);
            }
        }

        if (isset($data['status']) && (int) $data['status'] === 0) {
            $this->db->where('username', !empty($nip) ? $nip : $old_nip);
            $this->db->update('users', ['aktif' => 0]);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === TRUE) {
            $guru = $this->Guru_model->get_guru_by_id($guru_id);
            $this->_response([
                'success' => true,
                'message' => 'Data GTK berhasil diperbarui',
                'data' => $this->_normalize_guru($guru)
            ]);
        }

        $this->_response(['success' => false, 'message' => 'Gagal memperbarui data GTK'], 500);
    }

    public function hapus($guru_id = null)
    {
        $payload = $this->_check_token();
        $this->_require_admin($payload);

        $input = $this->_get_input();
        if (!$guru_id && isset($input['guru_id'])) {
            $guru_id = $input['guru_id'];
        }

        if (!$guru_id) {
            $this->_response(['success' => false, 'message' => 'Guru ID harus diisi'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_id($guru_id);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }

        if (!empty($guru->foto) && $guru->foto != 'default.jpg' && $guru->foto != 'default.png') {
            $foto_path = FCPATH . 'assets/foto_guru/' . $guru->foto;
            if (file_exists($foto_path)) {
                @unlink($foto_path);
            }
        }

        if ($this->Guru_model->delete_guru($guru_id)) {
            $this->_response(['success' => true, 'message' => 'Data GTK berhasil dihapus']);
        }

        $this->_response(['success' => false, 'message' => 'Gagal menghapus data GTK'], 500);
    }

    public function pensiun()
    {
        $payload = $this->_check_token();
        $this->_require_admin($payload);

        $input = $this->_get_input();
        $guru_id = isset($input['guru_id']) ? $input['guru_id'] : $this->input->get('guru_id');

        if (!$guru_id) {
            $this->_response(['success' => false, 'message' => 'Guru ID harus diisi'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_id($guru_id);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }

        $this->db->trans_start();
        $this->Guru_model->update_guru($guru_id, $this->_filter_fields(['status' => 0], 'tbl_guru'));
        if (!empty($guru->guru_nip)) {
            $this->db->where('username', $guru->guru_nip);
            $this->db->update('users', ['aktif' => 0]);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === TRUE) {
            $guru = $this->Guru_model->get_guru_by_id($guru_id);
            $this->_response([
                'success' => true,
                'message' => 'Data GTK berhasil dipensiunkan',
                'data' => $this->_normalize_guru($guru)
            ]);
        }

        $this->_response(['success' => false, 'message' => 'Gagal memensiunkan data GTK'], 500);
    }

    public function aktifkan()
    {
        $payload = $this->_check_token();
        $this->_require_admin($payload);

        $input = $this->_get_input();
        $guru_id = isset($input['guru_id']) ? $input['guru_id'] : $this->input->get('guru_id');

        if (!$guru_id) {
            $this->_response(['success' => false, 'message' => 'Guru ID harus diisi'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_id($guru_id);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }

        $this->db->trans_start();
        $this->Guru_model->update_guru($guru_id, $this->_filter_fields(['status' => 1], 'tbl_guru'));
        if (!empty($guru->guru_nip)) {
            $this->db->where('username', $guru->guru_nip);
            $this->db->update('users', ['aktif' => 1]);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === TRUE) {
            $guru = $this->Guru_model->get_guru_by_id($guru_id);
            $this->_response([
                'success' => true,
                'message' => 'Data GTK berhasil diaktifkan',
                'data' => $this->_normalize_guru($guru)
            ]);
        }

        $this->_response(['success' => false, 'message' => 'Gagal mengaktifkan data GTK'], 500);
    }

    public function buat_akun()
    {
        $payload = $this->_check_token();
        $this->_require_admin($payload);

        $input = $this->_get_input();
        $guru_id = isset($input['guru_id']) ? $input['guru_id'] : null;
        $password = isset($input['password']) && $input['password'] !== '' ? $input['password'] : 'patasjuara';

        if (!$guru_id) {
            $this->_response(['success' => false, 'message' => 'Guru ID harus diisi'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_id($guru_id);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }
        if (empty($guru->guru_nip)) {
            $this->_response(['success' => false, 'message' => 'Guru belum memiliki NIP untuk username akun'], 400);
        }

        $this->db->trans_start();
        $this->_create_or_update_user($guru->guru_nip, 'guru', $password, 1);
        $this->_ensure_default_role($guru->guru_nip);
        $this->db->trans_complete();

        if ($this->db->trans_status() === TRUE) {
            $this->_response(['success' => true, 'message' => 'Akun guru berhasil dibuat/diaktifkan']);
        }

        $this->_response(['success' => false, 'message' => 'Gagal membuat akun guru'], 500);
    }

    public function reset_password()
    {
        $payload = $this->_check_token();
        $this->_require_admin($payload);

        $input = $this->_get_input();
        $guru_id = isset($input['guru_id']) ? $input['guru_id'] : null;
        $password = isset($input['password']) && $input['password'] !== '' ? $input['password'] : 'patasjuara';

        if (!$guru_id) {
            $this->_response(['success' => false, 'message' => 'Guru ID harus diisi'], 400);
        }

        $guru = $this->Guru_model->get_guru_by_id($guru_id);
        if (!$guru) {
            $this->_response(['success' => false, 'message' => 'Data guru tidak ditemukan'], 404);
        }
        if (empty($guru->guru_nip)) {
            $this->_response(['success' => false, 'message' => 'Guru belum memiliki NIP untuk username akun'], 400);
        }

        $user = $this->User_model->get_user_by_username($guru->guru_nip);
        if (!$user) {
            $this->_response(['success' => false, 'message' => 'Akun guru belum tersedia'], 404);
        }

        if ($this->User_model->update_user($user->id, ['password' => password_hash($password, PASSWORD_DEFAULT), 'aktif' => 1], true)) {
            $this->_response(['success' => true, 'message' => 'Password akun guru berhasil direset']);
        }

        $this->_response(['success' => false, 'message' => 'Gagal reset password akun guru'], 500);
    }
}
