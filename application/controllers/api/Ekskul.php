<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ekskul extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Ekskul_model');
        $this->load->model('Siswa_model');

        // Cek origin untuk CORS jika diperlukan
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

    // =========================================================================
    // GENERAL / READ ENDPOINTS
    // =========================================================================

    public function index()
    {
        $payload = $this->_check_token();
        $level = $payload->level;

        $guru_id = null;
        if ($level == 'guru') {
            $username = $payload->username;
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            if ($guru) {
                $guru_id = $guru->guru_id;
            }
        }

        $ekskul = $this->Ekskul_model->get_all_ekskul($guru_id)->result();
        $this->_response([
            'success' => true,
            'data' => $ekskul
        ]);
    }

    public function detail($ekskul_id)
    {
        $payload = $this->_check_token();

        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        if (!$ekskul) {
            $this->_response(['success' => false, 'message' => 'Ekskul tidak ditemukan'], 404);
        }

        $anggota = $this->Ekskul_model->get_anggota_by_ekskul($ekskul_id)->result();
        $prestasi = $this->Ekskul_model->get_prestasi_by_ekskul($ekskul_id)->result();

        $this->_response([
            'success' => true,
            'data' => [
                'ekskul' => $ekskul,
                'anggota' => $anggota,
                'prestasi' => $prestasi
            ]
        ]);
    }

    // =========================================================================
    // SISWA (STUDENT) ENDPOINTS
    // =========================================================================

    public function pendaftaran()
    {
        $payload = $this->_check_token();
        if ($payload->level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $username = $payload->username;
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        
        if (!$siswa) {
            $this->_response(['success' => false, 'message' => 'Data siswa tidak ditemukan'], 404);
        }

        $ekskul_terdaftar = $this->Ekskul_model->get_ekskul_by_siswa($username)->result();
        $all_ekskul = $this->Ekskul_model->get_all_ekskul()->result();
        
        $ekskul_available = [];
        $ekskul_ids_terdaftar = array_column($ekskul_terdaftar, 'ekskul_id');
        
        foreach ($all_ekskul as $ekskul) {
            if (!in_array($ekskul->ekskul_id, $ekskul_ids_terdaftar)) {
                $ekskul_available[] = $ekskul;
            }
        }

        $this->_response([
            'success' => true,
            'data' => [
                'siswa' => $siswa,
                'ekskul_terdaftar' => $ekskul_terdaftar,
                'ekskul_available' => $ekskul_available,
                'jumlah_terdaftar' => count($ekskul_terdaftar),
                'max_ekskul' => 3
            ]
        ]);
    }

    public function daftar()
    {
        $payload = $this->_check_token();
        if ($payload->level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $username = $payload->username;
        $input = $this->_get_input();
        $ekskul_id = isset($input['ekskul_id']) ? $input['ekskul_id'] : null;

        if (!$ekskul_id) {
            $this->_response(['success' => false, 'message' => 'Ekskul ID harus diisi'], 400);
        }

        if ($this->Ekskul_model->is_siswa_terdaftar($username, $ekskul_id)) {
            $this->_response(['success' => false, 'message' => 'Anda sudah terdaftar di ekskul ini!'], 400);
        }

        $jumlah_terdaftar = $this->Ekskul_model->count_ekskul_siswa($username);
        if ($jumlah_terdaftar >= 3) {
            $this->_response(['success' => false, 'message' => 'Anda sudah mencapai batas maksimal 3 ekskul!'], 400);
        }

        $data = [
            'ekskul_id' => $ekskul_id,
            'nis' => $username,
            'jabatan_id' => 'Anggota',
            'status' => 'approved',
            'tanggal_daftar' => date('Y-m-d H:i:s')
        ];

        if ($this->Ekskul_model->daftar_ekskul($data)) {
            $this->_response(['success' => true, 'message' => 'Pendaftaran ekskul berhasil!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal mendaftar ekskul. Silakan coba lagi.'], 500);
        }
    }

    public function hapus_daftar()
    {
        $payload = $this->_check_token();
        if ($payload->level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $username = $payload->username;
        $input = $this->_get_input();
        $ekskul_id = isset($input['ekskul_id']) ? $input['ekskul_id'] : null;

        if (!$ekskul_id) {
            $this->_response(['success' => false, 'message' => 'Ekskul ID harus diisi'], 400);
        }

        if (!$this->Ekskul_model->is_siswa_terdaftar($username, $ekskul_id)) {
            $this->_response(['success' => false, 'message' => 'Anda tidak terdaftar di ekskul ini!'], 400);
        }

        if ($this->Ekskul_model->hapus_pendaftaran($username, $ekskul_id)) {
            $this->_response(['success' => true, 'message' => 'Pendaftaran ekskul berhasil dihapus!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menghapus pendaftaran. Silakan coba lagi.'], 500);
        }
    }

    public function riwayat_absensi()
    {
        $payload = $this->_check_token();
        $level = $payload->level;
        if ($level != 'siswa' && $level != 'orangtua') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $username = $payload->username;
        $input = $this->input->get();
        if ($level == 'orangtua') {
            $username = isset($input['nis']) ? $input['nis'] : str_replace('ortu_', '', $username);
        }

        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        if (!$siswa) {
            $this->_response(['success' => false, 'message' => 'Data siswa tidak ditemukan'], 404);
        }

        $rekap_nilai = $this->Ekskul_model->get_rekap_nilai_ekskul_siswa($username)->result();
        $riwayat_absen = $this->Ekskul_model->get_riwayat_absen_siswa($username)->result();

        $this->_response([
            'success' => true,
            'data' => [
                'siswa' => $siswa,
                'rekap_nilai' => $rekap_nilai,
                'riwayat_absen' => $riwayat_absen
            ]
        ]);
    }

    public function absensi()
    {
        $payload = $this->_check_token();
        if ($payload->level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $username = $payload->username;
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        
        if (!$siswa) {
            $this->_response(['success' => false, 'message' => 'Data siswa tidak ditemukan'], 404);
        }

        $ekskul_terdaftar = $this->Ekskul_model->get_ekskul_by_siswa($username)->result();
        
        $absen_hari_ini = [];
        foreach ($ekskul_terdaftar as $ekskul) {
            $absen = $this->Ekskul_model->get_absen_ekskul_siswa($username, $ekskul->ekskul_id)->row();
            $absen_hari_ini[$ekskul->ekskul_id] = $absen ? true : false;
        }

        $this->_response([
            'success' => true,
            'data' => [
                'siswa' => $siswa,
                'ekskul_terdaftar' => $ekskul_terdaftar,
                'absen_hari_ini' => $absen_hari_ini
            ]
        ]);
    }

    public function proses_absen()
    {
        $payload = $this->_check_token();
        if ($payload->level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $username = $payload->username;
        $input = $this->_get_input();
        $ekskul_id = isset($input['ekskul_id']) ? $input['ekskul_id'] : null;

        if (!$ekskul_id) {
            $this->_response(['success' => false, 'message' => 'Ekskul ID harus diisi'], 400);
        }

        if (!$this->Ekskul_model->is_siswa_terdaftar($username, $ekskul_id)) {
            $this->_response(['success' => false, 'message' => 'Anda tidak terdaftar di ekskul ini!'], 400);
        }

        if ($this->Ekskul_model->cek_absen_ekskul($username, $ekskul_id)) {
            $this->_response(['success' => false, 'message' => 'Anda sudah absen di ekskul ini hari ini!'], 400);
        }

        $data = [
            'nim' => $username,
            'ekskul_id' => $ekskul_id,
            'tanggal' => date('Y-m-d'),
            'waktu_absen' => date('H:i:s'),
            'status' => 'hadir'
        ];

        if ($this->Ekskul_model->input_absen_ekskul($data)) {
            $this->_response([
                'success' => true,
                'message' => 'Absensi berhasil!',
                'data' => [
                    'waktu' => date('H:i:s'),
                    'tanggal' => date('d M Y')
                ]
            ]);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal melakukan absensi. Silakan coba lagi.'], 500);
        }
    }

    public function scan()
    {
        $payload = $this->_check_token();
        if ($payload->level != 'siswa') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak. Fitur ini hanya untuk siswa!'], 403);
        }

        $username = $payload->username;
        $input = $this->_get_input();
        $raw_token = isset($input['qr_token']) ? $input['qr_token'] : null;

        if (!$raw_token) {
            $this->_response(['success' => false, 'message' => 'QR Token harus diisi'], 400);
        }

        $token_hash = hash('sha256', $raw_token);
        $sesi = $this->Ekskul_model->get_sesi_by_token($token_hash);

        if (!$sesi) {
            $this->_response(['success' => false, 'message' => 'QR Code tidak valid atau tidak ditemukan.'], 400);
        }

        if ($sesi->status != 'aktif' || strtotime($sesi->waktu_tutup) < time()) {
            $this->_response(['success' => false, 'message' => 'Sesi absensi sudah berakhir atau ditutup oleh guru.'], 400);
        }

        if (!$this->Ekskul_model->is_siswa_terdaftar($username, $sesi->ekskul_id)) {
            $this->_response(['success' => false, 'message' => 'Anda tidak terdaftar sebagai anggota ekskul ini.'], 400);
        }

        if ($this->Ekskul_model->cek_absen_ekskul($username, $sesi->ekskul_id)) {
            $this->_response(['success' => false, 'message' => 'Anda sudah melakukan absensi ekskul ini hari ini!'], 400);
        }

        // Simpan absensi
        $absen_data = [
            'nim' => $username,
            'ekskul_id' => $sesi->ekskul_id,
            'sesi_id' => $sesi->sesi_id,
            'tanggal' => date('Y-m-d'),
            'waktu_absen' => date('H:i:s'),
            'status' => 'hadir',
            'metode' => 'qr_scan',
            'ip_address' => $this->input->ip_address()
        ];

        if ($this->Ekskul_model->input_absen_ekskul($absen_data)) {
            $this->_response([
                'success' => true,
                'message' => 'Absensi berhasil dicatat!',
                'data' => [
                    'ekskul_nama' => $sesi->ekskul_nama,
                    'waktu' => date('H:i:s')
                ]
            ]);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyimpan absensi. Silakan coba lagi.'], 500);
        }
    }

    // =========================================================================
    // GURU / ADMIN ENDPOINTS
    // =========================================================================

    public function approve_anggota()
    {
        $payload = $this->_check_token();
        $level = $payload->level;
        if ($level != 'administrator' && $level != 'guru') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $input = $this->_get_input();
        $ekskul_id = isset($input['ekskul_id']) ? $input['ekskul_id'] : null;
        $nis = isset($input['nis']) ? $input['nis'] : null;

        if (!$ekskul_id || !$nis) {
            $this->_response(['success' => false, 'message' => 'Ekskul ID dan NIS harus diisi'], 400);
        }

        if ($this->Ekskul_model->approve_anggota($ekskul_id, $nis)) {
            $this->_response(['success' => true, 'message' => 'Anggota berhasil disetujui!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menyetujui anggota.'], 500);
        }
    }

    public function monitoring_absen()
    {
        $payload = $this->_check_token();
        $level = $payload->level;
        if ($level != 'administrator' && $level != 'guru') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $ekskul_id = $this->input->get('ekskul_id');

        $guru_id = null;
        if ($level == 'guru') {
            $username = $payload->username;
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $username])->row();
            if ($guru) {
                $guru_id = $guru->guru_id;
            }
        }

        $all_ekskul = $this->Ekskul_model->get_all_ekskul($guru_id)->result();

        // Validasi kepemilikan ekskul
        $is_allowed = false;
        if ($ekskul_id) {
            foreach ($all_ekskul as $e) {
                if ($e->ekskul_id == $ekskul_id) {
                    $is_allowed = true;
                    break;
                }
            }
        }
        
        if (!$is_allowed && !empty($all_ekskul)) {
            $ekskul_id = $all_ekskul[0]->ekskul_id;
        } else if (empty($all_ekskul)) {
            $ekskul_id = null;
        }

        $response_data = [
            'tanggal' => $tanggal,
            'ekskul_id' => $ekskul_id,
            'all_ekskul' => $all_ekskul,
            'sesi_aktif' => $ekskul_id ? $this->Ekskul_model->get_sesi_aktif_ekskul($ekskul_id) : null,
        ];

        if ($ekskul_id) {
            $response_data['ekskul'] = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
            $response_data['absen'] = $this->Ekskul_model->get_absen_ekskul($ekskul_id, $tanggal)->result();
            $response_data['statistik'] = $this->Ekskul_model->get_statistik_absen_ekskul($ekskul_id, $tanggal);
            $response_data['belum_absen'] = $this->Ekskul_model->get_siswa_belum_absen($ekskul_id, $tanggal);
        }

        $this->_response([
            'success' => true,
            'data' => $response_data
        ]);
    }

    public function get_absen_realtime()
    {
        $payload = $this->_check_token();
        $ekskul_id = $this->input->get('ekskul_id');
        $tanggal   = $this->input->get('tanggal') ?: date('Y-m-d');

        if (!$ekskul_id) {
            $this->_response(['success' => false, 'message' => 'Ekskul ID diperlukan'], 400);
        }

        $absen = $this->Ekskul_model->get_absen_ekskul($ekskul_id, $tanggal)->result();
        $statistik = $this->Ekskul_model->get_statistik_absen_ekskul($ekskul_id, $tanggal);
        $belum_absen = $this->Ekskul_model->get_siswa_belum_absen($ekskul_id, $tanggal);

        $this->_response([
            'success' => true,
            'data' => [
                'absen' => $absen,
                'statistik' => $statistik,
                'belum_absen' => $belum_absen,
                'timestamp' => date('H:i:s')
            ]
        ]);
    }

    public function buka_sesi()
    {
        $payload = $this->_check_token();
        $level = $payload->level;
        if ($level != 'administrator' && $level != 'guru') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $input = $this->_get_input();
        $ekskul_id = isset($input['ekskul_id']) ? $input['ekskul_id'] : null;
        $durasi = isset($input['durasi']) ? (int) $input['durasi'] : 30;

        if (!$ekskul_id) {
            $this->_response(['success' => false, 'message' => 'Ekskul ID harus diisi'], 400);
        }

        // Tutup sesi lama jika masih aktif
        $sesi_lama = $this->Ekskul_model->get_sesi_aktif_ekskul($ekskul_id);
        if ($sesi_lama) {
            $this->Ekskul_model->tutup_sesi($sesi_lama->sesi_id);
        }

        $raw_token  = bin2hex(random_bytes(32)); // 64 char hex
        $token_hash = hash('sha256', $raw_token);

        $sesi_data = [
            'ekskul_id' => $ekskul_id,
            'token' => $token_hash,
            'dibuka_oleh' => $payload->id,
            'waktu_buka' => date('Y-m-d H:i:s'),
            'waktu_tutup' => date('Y-m-d H:i:s', strtotime("+{$durasi} minutes")),
            'status' => 'aktif',
        ];

        $sesi_id = $this->Ekskul_model->buka_sesi($sesi_data);

        if ($sesi_id) {
            $this->_response([
                'success' => true,
                'message' => 'Sesi absensi berhasil dibuka',
                'data' => [
                    'sesi_id' => $sesi_id,
                    'raw_token' => $raw_token,
                    'waktu_tutup' => $sesi_data['waktu_tutup']
                ]
            ]);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal membuka sesi absensi!'], 500);
        }
    }

    public function get_status_sesi()
    {
        $payload = $this->_check_token();
        $level = $payload->level;
        if ($level != 'administrator' && $level != 'guru') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $sesi_id = $this->input->get('sesi_id');
        $sesi = $this->Ekskul_model->get_sesi_by_id($sesi_id);

        if (!$sesi) {
            $this->_response(['success' => false, 'message' => 'Sesi tidak ditemukan'], 404);
        }

        $tanggal = date('Y-m-d');
        $absen = $this->Ekskul_model->get_absen_ekskul($sesi->ekskul_id, $tanggal)->result();
        $statistik = $this->Ekskul_model->get_statistik_absen_ekskul($sesi->ekskul_id, $tanggal);
        $masih_aktif = ($sesi->status == 'aktif' && strtotime($sesi->waktu_tutup) > time());

        $this->_response([
            'success' => true,
            'data' => [
                'sesi_status' => $sesi->status,
                'aktif' => $masih_aktif,
                'waktu_tutup' => $sesi->waktu_tutup,
                'sisa_detik' => max(0, strtotime($sesi->waktu_tutup) - time()),
                'absen' => $absen,
                'statistik' => $statistik,
                'timestamp' => date('H:i:s')
            ]
        ]);
    }

    public function tutup_sesi()
    {
        $payload = $this->_check_token();
        $level = $payload->level;
        if ($level != 'administrator' && $level != 'guru') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $input = $this->_get_input();
        $sesi_id = isset($input['sesi_id']) ? $input['sesi_id'] : null;

        if (!$sesi_id) {
            $this->_response(['success' => false, 'message' => 'Sesi ID harus diisi'], 400);
        }

        $sesi = $this->Ekskul_model->get_sesi_by_id($sesi_id);
        if (!$sesi) {
            $this->_response(['success' => false, 'message' => 'Sesi tidak ditemukan'], 404);
        }

        if ($this->Ekskul_model->tutup_sesi($sesi_id)) {
            $this->_response(['success' => true, 'message' => 'Sesi absensi berhasil ditutup!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menutup sesi.'], 500);
        }
    }

    // =========================================================================
    // ADMINISTRATOR ENDPOINTS (CRUD)
    // =========================================================================

    public function tambah()
    {
        $payload = $this->_check_token();
        if ($payload->level != 'administrator') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $input = $this->_get_input();
        
        $this->load->library('form_validation');
        $this->form_validation->set_data($input);
        $this->form_validation->set_rules('ekskul_nama', 'Nama Ekskul', 'required|trim');
        $this->form_validation->set_rules('pembina_1', 'Pembina Utama', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->_response(['success' => false, 'message' => validation_errors()], 400);
        }

        $data = [
            'ekskul_nama' => $input['ekskul_nama'],
            'pembina_1' => (int) $input['pembina_1'],
            'pembina_2' => isset($input['pembina_2']) ? (int) $input['pembina_2'] : 0,
            'pelatih' => isset($input['pelatih']) ? (int) $input['pelatih'] : 0,
            'ekskul_jadwal' => isset($input['ekskul_jadwal']) ? $input['ekskul_jadwal'] : '',
            'ekskul_deskripsi' => isset($input['ekskul_deskripsi']) ? $input['ekskul_deskripsi'] : '',
            'deskripsi' => isset($input['deskripsi']) ? $input['deskripsi'] : '',
            'ekskul_status' => isset($input['ekskul_status']) ? $input['ekskul_status'] : '1',
        ];

        if ($this->Ekskul_model->insert_ekskul($data)) {
            $this->_response(['success' => true, 'message' => 'Ekstrakurikuler berhasil ditambahkan!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menambahkan ekstrakurikuler!'], 500);
        }
    }

    public function edit($ekskul_id)
    {
        $payload = $this->_check_token();
        if ($payload->level != 'administrator') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        if (!$ekskul) {
            $this->_response(['success' => false, 'message' => 'Data ekstrakurikuler tidak ditemukan!'], 404);
        }

        $input = $this->_get_input();
        
        $this->load->library('form_validation');
        $this->form_validation->set_data($input);
        $this->form_validation->set_rules('ekskul_nama', 'Nama Ekskul', 'required|trim');
        $this->form_validation->set_rules('pembina_1', 'Pembina Utama', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->_response(['success' => false, 'message' => validation_errors()], 400);
        }

        $data = [
            'ekskul_nama' => $input['ekskul_nama'],
            'pembina_1' => (int) $input['pembina_1'],
            'pembina_2' => isset($input['pembina_2']) ? (int) $input['pembina_2'] : 0,
            'pelatih' => isset($input['pelatih']) ? (int) $input['pelatih'] : 0,
            'ekskul_jadwal' => isset($input['ekskul_jadwal']) ? $input['ekskul_jadwal'] : '',
            'ekskul_deskripsi' => isset($input['ekskul_deskripsi']) ? $input['ekskul_deskripsi'] : '',
            'deskripsi' => isset($input['deskripsi']) ? $input['deskripsi'] : '',
            'ekskul_status' => isset($input['ekskul_status']) ? $input['ekskul_status'] : '1',
        ];

        if ($this->Ekskul_model->update_ekskul($ekskul_id, $data)) {
            $this->_response(['success' => true, 'message' => 'Ekstrakurikuler berhasil diperbarui!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal memperbarui ekstrakurikuler!'], 500);
        }
    }

    public function hapus($ekskul_id)
    {
        $payload = $this->_check_token();
        if ($payload->level != 'administrator') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $ekskul = $this->Ekskul_model->get_ekskul_by_id($ekskul_id)->row();
        if (!$ekskul) {
            $this->_response(['success' => false, 'message' => 'Data ekstrakurikuler tidak ditemukan!'], 404);
        }

        if ($this->Ekskul_model->delete_ekskul($ekskul_id)) {
            $this->_response(['success' => true, 'message' => 'Ekstrakurikuler berhasil dihapus!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menghapus ekstrakurikuler!'], 500);
        }
    }

    public function tambah_prestasi()
    {
        $payload = $this->_check_token();
        $level = $payload->level;
        if ($level != 'administrator' && $level != 'guru') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $input = $this->_get_input();
        
        $this->load->library('form_validation');
        $this->form_validation->set_data($input);
        $this->form_validation->set_rules('ekskul_id', 'Ekskul ID', 'required|numeric');
        $this->form_validation->set_rules('prestasi_nama', 'Nama Prestasi', 'required|trim');
        $this->form_validation->set_rules('tahun', 'Tahun', 'required|numeric|exact_length[4]');
        $this->form_validation->set_rules('tingkat', 'Tingkat', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->_response(['success' => false, 'message' => validation_errors()], 400);
        }

        $data = [
            'ekskul_id' => $input['ekskul_id'],
            'prestasi_nama' => $input['prestasi_nama'],
            'tahun' => $input['tahun'],
            'tingkat' => $input['tingkat'],
            'deskripsi' => isset($input['deskripsi']) ? $input['deskripsi'] : ''
        ];

        if ($this->Ekskul_model->insert_prestasi($data)) {
            $this->_response(['success' => true, 'message' => 'Prestasi ekskul berhasil ditambahkan!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menambahkan prestasi ekskul!'], 500);
        }
    }

    public function hapus_prestasi($prestasi_id)
    {
        $payload = $this->_check_token();
        $level = $payload->level;
        if ($level != 'administrator' && $level != 'guru') {
            $this->_response(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $prestasi = $this->Ekskul_model->get_prestasi_by_id($prestasi_id)->row();
        if (!$prestasi) {
            $this->_response(['success' => false, 'message' => 'Prestasi tidak ditemukan!'], 404);
        }

        if ($this->Ekskul_model->delete_prestasi($prestasi_id)) {
            $this->_response(['success' => true, 'message' => 'Prestasi ekskul berhasil dihapus!']);
        } else {
            $this->_response(['success' => false, 'message' => 'Gagal menghapus prestasi ekskul!'], 500);
        }
    }
}
