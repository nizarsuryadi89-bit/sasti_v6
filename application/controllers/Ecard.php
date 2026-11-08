<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ecard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        
        // Cek apakah user sudah login
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu untuk mengakses E-Card.');
            redirect('auth');
        }
        
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        $this->load->model('Siswa_model');
    }

    public function index() {
        // Ambil data siswa berdasarkan user yang login
        $username = $this->session->userdata('username');
        $level = $this->session->userdata('level');
        
        // Jika user adalah siswa, ambil data siswa
        if ($level == 'siswa') {
            $siswa = $this->Siswa_model->get_siswa_by_user($username);
            
            if (!$siswa) {
                show_error('Data siswa tidak ditemukan.');
                return;
            }
            
            $data = [
                'siswa' => $siswa,
                'level' => $level
            ];
            
            $this->load->view('head', $data);
            $this->load->view('ecard', $data);
            $this->load->view('footer', $data);
        } else {
            // Untuk level lain (guru/admin), bisa ditambahkan logika sesuai kebutuhan
            show_error('Akses E-Card hanya untuk siswa.');
        }
    }
}

