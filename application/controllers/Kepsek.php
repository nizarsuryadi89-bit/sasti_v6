<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kepsek extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        
        // Cek level (hanya admin/superadmin yang bisa akses laporan ini, 
        // atau jika ada role kepsek, bisa ditambahkan di sini)
        $level = $this->session->userdata('level');
        if (!in_array($level, ['admin', 'superadmin', 'administrator', 'kepsek'])) {
            show_404();
        }

        $this->load->model('Kepsek_model');
    }

    public function index() {
        $data['judul'] = 'Laporan Kepala Sekolah (7 Hari Terakhir)';
        
        // Mengambil data dari model
        $data['pelanggaran'] = $this->Kepsek_model->get_pelanggaran_mingguan();
        $data['reward'] = $this->Kepsek_model->get_reward_mingguan();
        $data['absensi_ppp'] = $this->Kepsek_model->get_absensi_ppp_mingguan();
        $data['kehadiran_siswa'] = $this->Kepsek_model->get_kehadiran_siswa_mingguan();
        $data['kehadiran_guru'] = $this->Kepsek_model->get_ketidakhadiran_guru_mingguan();
        $data['penggunaan_app'] = $this->Kepsek_model->get_penggunaan_aplikasi_guru();

        $this->load->view('head', $data);
        $this->load->view('kepsek/dashboard', $data);
        $this->load->view('footer');
    }
}
