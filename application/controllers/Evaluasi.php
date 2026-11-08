<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluasi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        $this->load->model('Evaluasi_model');
        date_default_timezone_set('Asia/Jakarta');
    }

    private function get_active_tahun()
    {
        $this->db->where('status', 'Aktif');
        $row = $this->db->get('tbl_tahunajaran')->row();
        return $row ? $row->tahun_id : 1;
    }

    // Untuk Admin / Kepsek melihat rekap
    public function index()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['admin', 'superadmin', 'administrator', 'kepsek'])) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('home');
            return;
        }

        $tahun_id = $this->get_active_tahun();
        $data['rekap'] = $this->Evaluasi_model->get_rekap_evaluasi($tahun_id);

        $this->load->view('head', $data);
        $this->load->view('evaluasi/rekap_admin', $data);
        $this->load->view('footer');
    }

    // Halaman untuk melihat komentar per guru
    public function komentar($guru_id)
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['admin', 'superadmin', 'administrator', 'kepsek'])) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('home');
            return;
        }

        $tahun_id = $this->get_active_tahun();
        $this->load->model('Guru_model');
        $data['guru'] = $this->Guru_model->get_guru_by_id($guru_id);
        
        if (!$data['guru']) {
            show_404();
        }

        $data['komentar'] = $this->Evaluasi_model->get_komentar_guru($guru_id, $tahun_id);

        $this->load->view('head', $data);
        $this->load->view('evaluasi/komentar_admin', $data);
        $this->load->view('footer');
    }

    // Untuk Siswa melihat daftar guru yang mengajarnya
    public function siswa()
    {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('home');
            return;
        }

        $nim = $this->session->userdata('username');
        $this->load->model('Siswa_model');
        $siswa = $this->Siswa_model->get_siswa($nim)->row();
        
        if (!$siswa) {
            show_404();
        }

        $rombel_id = $siswa->rombel_id;
        $tahun_id = $this->get_active_tahun();
        
        $guru_list = $this->Evaluasi_model->get_guru_mengajar($rombel_id);
        
        // Tambahkan informasi apakah sudah dievaluasi
        foreach ($guru_list as &$g) {
            $g['sudah_dievaluasi'] = $this->Evaluasi_model->cek_sudah_evaluasi($nim, $g['guru_id'], $tahun_id);
        }

        $data['guru_list'] = $guru_list;

        $this->load->view('head', $data);
        $this->load->view('evaluasi/daftar_guru_siswa', $data);
        $this->load->view('footer');
    }

    public function form($guru_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('home');
            return;
        }

        $nim = $this->session->userdata('username');
        $tahun_id = $this->get_active_tahun();

        if ($this->Evaluasi_model->cek_sudah_evaluasi($nim, $guru_id, $tahun_id)) {
            $this->session->set_flashdata('error', 'Anda sudah memberikan evaluasi untuk guru ini di semester aktif.');
            redirect('evaluasi/siswa');
            return;
        }

        $this->load->model('Guru_model');
        $data['guru'] = $this->Guru_model->get_guru_by_id($guru_id);
        
        if (!$data['guru']) {
            show_404();
        }

        $this->load->view('head', $data);
        $this->load->view('evaluasi/form_siswa', $data);
        $this->load->view('footer');
    }

    public function submit()
    {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('home');
            return;
        }

        $nim = $this->session->userdata('username');
        $tahun_id = $this->get_active_tahun();
        $guru_id = $this->input->post('guru_id');

        if ($this->Evaluasi_model->cek_sudah_evaluasi($nim, $guru_id, $tahun_id)) {
            $this->session->set_flashdata('error', 'Anda sudah memberikan evaluasi untuk guru ini.');
            redirect('evaluasi/siswa');
            return;
        }

        $data_evaluasi = [
            'tahun_id' => $tahun_id,
            'guru_id' => $guru_id,
            'aspek_1_skor' => $this->input->post('aspek_1_skor'),
            'aspek_2_skor' => $this->input->post('aspek_2_skor'),
            'aspek_3_skor' => $this->input->post('aspek_3_skor'),
            'komentar' => htmlspecialchars($this->input->post('komentar')),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $data_log = [
            'tahun_id' => $tahun_id,
            'guru_id' => $guru_id,
            'nim' => $nim,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->Evaluasi_model->insert_evaluasi($data_evaluasi, $data_log)) {
            $this->session->set_flashdata('success', 'Evaluasi anonim berhasil dikirim. Terima kasih atas ulasannya.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan evaluasi.');
        }

        redirect('evaluasi/siswa');
    }
}
