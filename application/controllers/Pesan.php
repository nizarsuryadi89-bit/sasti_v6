<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }
        $this->load->model('Pesan_model');
        date_default_timezone_set('Asia/Jakarta');
    }

    // [API] Siswa kirim pesan
    public function kirim_pesan() {
        if ($this->session->userdata('level') !== 'siswa') {
            echo json_encode(['success' => false, 'message' => 'Hanya siswa yang dapat mengirim pesan.']);
            return;
        }

        $nim = $this->session->userdata('username');
        $nip_guru = $this->input->post('penerima_nip', true);
        $isi_pesan = $this->input->post('isi_pesan', true);

        if (empty($nip_guru) || empty($isi_pesan)) {
            echo json_encode(['success' => false, 'message' => 'Lengkapi form pesan.']);
            return;
        }

        $data = [
            'pengirim_nim' => $nim,
            'penerima_nip' => $nip_guru,
            'isi_pesan' => $isi_pesan,
            'status' => 'unread',
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->Pesan_model->kirim_pesan($data)) {
            echo json_encode(['success' => true, 'message' => 'Pesan berhasil dikirim.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengirim pesan.']);
        }
    }

    // [API] Guru balas pesan
    public function balas_pesan() {
        if (!in_array($this->session->userdata('level'), ['guru', 'superadmin', 'admin'])) {
            echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
            return;
        }

        $pesan_id = $this->input->post('pesan_id', true);
        $balasan = $this->input->post('balasan_pesan', true);

        if (empty($pesan_id) || empty($balasan)) {
            echo json_encode(['success' => false, 'message' => 'Lengkapi balasan.']);
            return;
        }

        if ($this->Pesan_model->balas_pesan($pesan_id, $balasan)) {
            echo json_encode(['success' => true, 'message' => 'Balasan berhasil dikirim.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengirim balasan.']);
        }
    }

    // [API] Guru tandai pesan dibaca
    public function baca_pesan($pesan_id) {
        if (!in_array($this->session->userdata('level'), ['guru', 'superadmin', 'admin'])) {
            echo json_encode(['success' => false]);
            return;
        }
        
        $this->Pesan_model->tandai_dibaca($pesan_id);
        echo json_encode(['success' => true]);
    }
}
