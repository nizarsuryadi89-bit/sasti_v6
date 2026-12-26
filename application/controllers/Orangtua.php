<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orangtua extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Cek login
        if ($this->session->userdata('level') != 'orangtua') {
            redirect('auth');
        }

        $this->load->model('Siswa_model');
        $this->load->model('Absensi_model');
        $this->load->model('Pelanggaran_model');
        $this->load->model('Reward_model');
        // $this->load->model('Nilai_model'); 
    }

    public function index()
    {
        $username = $this->session->userdata('username');
        
        // Ambil NIM dari session yang diset saat login (lebih aman)
        $nim = $this->session->userdata('nis_siswa');
        
        if (empty($nim)) {
            // Fallback: Jika login pakai akun 'ortu_NIM' atau 'oNIM'
            if (strpos($username, 'ortu_') === 0) {
                $nim = str_replace('ortu_', '', $username);
            } elseif (substr($username, 0, 1) == 'o') {
                $nim = substr($username, 1);
            } else {
                $nim = $username;
            }
        }

        // Gunakan get_siswa (by NIM) bukan get_siswa_by_nisn
        $data['siswa'] = $this->Siswa_model->get_siswa($nim)->row_array();

        if (!$data['siswa']) {
            show_error("Data siswa tidak ditemukan (Debug NIM: {$nim}, Username: {$username})", 404);
        }

        // $nim sudah diset diatas

        // Statistik (Poin pelanggaran aktif per semester berjalan — history tetap tampil di recent_pelanggaran)
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $ortu_sem_aktif = get_semester_aktif($this);
        $data['total_poin'] = 0; // Default 0 jika tidak ada pelanggaran pada semester aktif
        $poin_data = $this->Siswa_model->get_point($nim);
        if ($poin_data && $poin_data->num_rows() > 0) {
            foreach ($poin_data->result() as $p) {
                if (!isset($p->semester) || $p->semester === $ortu_sem_aktif) {
                    $data['total_poin'] += (int) $p->pelanggaran_point;
                }
            }
        }

        $data['hadir_bulan_ini'] = $this->Siswa_model->get_absen_by_user_username($nim, date('Y-m'))->num_rows();

        // Data Terbaru
        $data['recent_absen'] = $this->Siswa_model->get_absen_by_user_username($nim)->result();
        $data['recent_pelanggaran'] = $this->Siswa_model->get_pelanggaran_by_user_username($nim)->result();
        $data['recent_reward'] = $this->Siswa_model->get_reward_by_user_username($nim)->result();

        $this->load->view('head');
        $this->load->view('orangtua_dashboard', $data);
        $this->load->view('footer');
    }
}
