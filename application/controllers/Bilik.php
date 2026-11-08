<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bilik extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library(['session']);
        $this->load->helper(['url', 'cookie']);
        $this->load->model('User_model');
        $this->load->model('Pilketos_model');
        $this->load->model('Siswa_model');
        date_default_timezone_set('Asia/Jakarta');
    }

    private function require_bilik_cookie() {
        if ($this->input->cookie('sasti_bilik') !== 'terdaftar') {
            $this->output->set_status_header(403);
            return false;
        }
        return true;
    }

    public function index() {
        if (!$this->require_bilik_cookie()) {
            $this->session->set_flashdata('error', 'Akses ditolak! Komputer ini belum diregistrasi sebagai Bilik Suara. Hubungi panitia.');
            redirect('auth');
        }

        $this->load->view('pilketos/bilik_suara');
    }

    public function setup($pin = '') {
        $secret_pin = 'sasti2025aman'; // Kita hardcode sesuai kesepakatan
        
        if ($pin === $secret_pin) {
            $this->input->set_cookie('sasti_bilik', 'terdaftar', 86400); // Aktif 24 jam
            echo "<!DOCTYPE html><html><head><title>Bilik Suara Setup</title><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'></head><body class='bg-light d-flex align-items-center justify-content-center vh-100'>";
            echo "<div class='text-center bg-white p-5 rounded-4 shadow-sm border border-success border-2'>";
            echo "<h1 class='text-success mb-3'>✅ Berhasil!</h1>";
            echo "<p class='text-muted fs-5 mb-4'>Komputer ini telah didaftarkan secara sah sebagai <b>Bilik Suara</b> Pilketos.</p>";
            echo "<a href='".base_url('bilik')."' class='btn btn-primary btn-lg px-5 rounded-pill'>Buka Layar Bilik Suara</a>";
            echo "</div></body></html>";
        } else {
            echo "<h1 style='color:red; text-align:center; margin-top:50px;'>PIN SALAH! AKSES DITOLAK.</h1>";
        }
    }

    public function hapus() {
        delete_cookie('sasti_bilik');
        echo "Bilik suara dinonaktifkan dari perangkat ini.";
    }

    // --- API ENDPOINTS (AJAX) ---

    public function api_login() {
        header('Content-Type: application/json');
        
        if (!$this->require_bilik_cookie()) {
            echo json_encode(['status' => 'error', 'message' => 'Komputer ini tidak terdaftar sebagai Bilik Suara.']);
            return;
        }

        $username = $this->input->post('username');
        $password = $this->input->post('password');

        if(empty($username) || empty($password)) {
            echo json_encode(['status' => 'error', 'message' => 'NIS dan Password harus diisi.']);
            return;
        }

        $user = $this->User_model->get_user($username);
        
        $is_password_valid = false;
        if ($user) {
            if (password_verify($password, $user->password)) {
                $is_password_valid = true;
            } elseif (md5($password) === $user->password) {
                $is_password_valid = true;
            } elseif ($password === $user->password) {
                $is_password_valid = true;
            }
        }
        
        if ($user && $is_password_valid) {
            if (!$this->Pilketos_model->is_voting_open()) {
                $setting = $this->Pilketos_model->get_setting();
                $now = date('Y-m-d H:i:s');
                $debug_msg = 'Sistem Pemilihan saat ini sedang ditutup. ';
                if (!$setting) { $debug_msg .= '(Setting belum dibuat)'; }
                else if ((int)$setting->is_active !== 1) { $debug_msg .= '(Status tidak aktif)'; }
                else { $debug_msg .= "(Waktu sekarang: $now. Jadwal: {$setting->start_at} - {$setting->end_at})"; }
                
                echo json_encode(['status' => 'error', 'message' => $debug_msg]);
                return;
            }

            if ($this->Pilketos_model->has_voted($user->id)) {
                echo json_encode(['status' => 'error', 'message' => 'MAAF! Anda sudah menggunakan hak suara Anda sebelumnya. Tidak bisa memilih dua kali.']);
                return;
            }

            $this->session->set_userdata('user_id', $user->id);
            $this->session->set_userdata('level', $user->level);
            $this->session->set_userdata('username', $user->username);
            
            $nama = $user->username;
            if ($user->level == 'siswa') {
                $siswa = $this->Siswa_model->get_siswa_by_nim($user->username);
                if ($siswa) {
                    $nama = $siswa['nama'];
                }
            }
            $this->session->set_userdata('nama', $nama);

            echo json_encode([
                'status' => 'success', 
                'message' => 'Login berhasil!',
                'data' => [
                    'nama' => $nama,
                    'level' => $user->level
                ]
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'NIS/Username atau password salah!']);
        }
    }

    public function api_calon() {
        header('Content-Type: application/json');
        
        if (!$this->require_bilik_cookie() || !$this->session->userdata('user_id')) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        $candidates = $this->Pilketos_model->get_candidates();
        
        // Bersihkan data agar tidak return full objek yang tidak perlu
        $clean = [];
        foreach($candidates as $c) {
            $clean[] = [
                'id' => $c->id,
                'no_urut' => $c->no_urut,
                'nama' => $c->nama,
                'slogan' => $c->slogan,
                'foto' => base_url('assets/pilketos/' . $c->foto)
            ];
        }
        
        echo json_encode(['status' => 'success', 'data' => $clean]);
    }

    public function api_vote() {
        header('Content-Type: application/json');
        
        if (!$this->require_bilik_cookie() || !$this->session->userdata('user_id')) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized / Sesi Berakhir. Silakan login kembali.']);
            return;
        }

        $userId = $this->session->userdata('user_id');
        $username = $this->session->userdata('username');
        $candidateId = (int)$this->input->post('candidate_id');

        if (!$this->Pilketos_model->is_voting_open()) {
            echo json_encode(['status' => 'error', 'message' => 'Pemilihan telah ditutup.']);
            return;
        }

        if ($this->Pilketos_model->has_voted($userId)) {
            echo json_encode(['status' => 'error', 'message' => 'Anda sudah memberikan suara!']);
            return;
        }

        if (!$this->Pilketos_model->candidate_exists($candidateId)) {
            echo json_encode(['status' => 'error', 'message' => 'Kandidat tidak valid!']);
            return;
        }

        $ok = $this->Pilketos_model->cast_vote($userId, $username, $candidateId);

        if ($ok) {
            echo json_encode(['status' => 'success', 'message' => 'Suara Anda berhasil direkam dengan aman!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal merekam suara ke database.']);
        }
    }

    public function api_logout() {
        header('Content-Type: application/json');
        $this->session->sess_destroy();
        echo json_encode(['status' => 'success']);
    }
}
