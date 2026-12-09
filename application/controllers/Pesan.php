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

    public function index() {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        $data['judul'] = 'Kotak Pesan & Komunikasi';
        $data['level'] = $level;
        $data['username'] = $username;
        $data['guru_tujuan'] = $this->Pesan_model->get_guru_tujuan();

        $guru_id = $this->session->userdata('guru_id');

        if ($level === 'siswa') {
            $data['is_siswa'] = true;
            $data['is_monitoring_mode'] = false;
            $data['pesan_list'] = $this->Pesan_model->get_pesan_siswa($username);
            $data['total_pesan'] = count($data['pesan_list']);
            $data['unread_count'] = 0;
            $data['read_count'] = 0;
            $data['replied_count'] = 0;
            foreach ($data['pesan_list'] as $p) {
                if ($p->status === 'replied') $data['replied_count']++;
                elseif ($p->status === 'read') $data['read_count']++;
                else $data['unread_count']++;
            }
        } else {
            $data['is_siswa'] = false;
            // Dapatkan NIP resmi dari username dan/atau guru_id yang login
            $nips = $this->Pesan_model->get_user_nips($username, $guru_id);
            $data['user_nips'] = $nips;

            // Cek opsi monitoring jika level administrator/superadmin meminta mode=all
            $mode = $this->input->get('mode', true);
            if (in_array($level, ['administrator', 'superadmin']) && $mode === 'all') {
                $data['is_monitoring_mode'] = true;
                $data['pesan_list'] = $this->Pesan_model->get_all_pesan();
                $data['total_pesan'] = count($data['pesan_list']);
                $data['unread_count'] = 0;
                $data['read_count'] = 0;
                $data['replied_count'] = 0;
                foreach ($data['pesan_list'] as $p) {
                    if ($p->status === 'unread') $data['unread_count']++;
                    elseif ($p->status === 'read') $data['read_count']++;
                    elseif ($p->status === 'replied') $data['replied_count']++;
                }
            } else {
                // DEFAULT & UTAMA: HANYA tampilkan pesan untuk user yang sedang login!
                $data['is_monitoring_mode'] = false;
                $data['pesan_list'] = $this->Pesan_model->get_pesan_masuk_guru($nips);
                $data['total_pesan'] = count($data['pesan_list']);
                $data['unread_count'] = $this->Pesan_model->count_unread_guru($nips);
                $data['read_count'] = $this->Pesan_model->count_read_guru($nips);
                $data['replied_count'] = $this->Pesan_model->count_replied_guru($nips);
            }
        }

        $this->load->view('head', $data);
        $this->load->view('pesan/index', $data);
        $this->load->view('footer', $data);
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

    // [API] Guru / Kepsek / Admin balas pesan
    public function balas_pesan() {
        if (!in_array($this->session->userdata('level'), ['guru', 'superadmin', 'admin', 'administrator', 'kepsek'])) {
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

    // [API] Guru / Kepsek / Admin tandai satu pesan dibaca
    public function baca_pesan($pesan_id) {
        if (!in_array($this->session->userdata('level'), ['guru', 'superadmin', 'admin', 'administrator', 'kepsek'])) {
            echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
            return;
        }
        
        if ($this->Pesan_model->tandai_dibaca($pesan_id)) {
            echo json_encode(['success' => true, 'message' => 'Pesan ditandai sudah dibaca.']);
        } else {
            echo json_encode(['success' => true, 'message' => 'Status pesan telah diperbarui.']);
        }
    }

    // [API] Guru / Kepsek / Admin tandai semua pesan unread menjadi sudah dibaca
    public function tandai_semua_dibaca() {
        if (!in_array($this->session->userdata('level'), ['guru', 'superadmin', 'admin', 'administrator', 'kepsek'])) {
            echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
            return;
        }

        $username = $this->session->userdata('username');
        $guru_id = $this->session->userdata('guru_id');
        $nips = $this->Pesan_model->get_user_nips($username, $guru_id);

        if ($this->Pesan_model->tandai_semua_dibaca_user($nips)) {
            echo json_encode(['success' => true, 'message' => 'Semua pesan baru berhasil ditandai sudah dibaca.']);
        } else {
            echo json_encode(['success' => true, 'message' => 'Semua pesan sudah dalam status terbaca.']);
        }
    }
}
