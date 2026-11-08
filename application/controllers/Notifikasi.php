<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }
        $this->load->model('Notifikasi_model');
        $this->load->model('Siswa_model');
    }

    /**
     * Halaman notifikasi untuk siswa
     */
    public function index() {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        
        if ($level == 'siswa') {
            $siswa = $this->Siswa_model->get_siswa_by_user($username);
            if (!$siswa) {
                show_error('Data siswa tidak ditemukan.');
                return;
            }
            
            $notifikasi = $this->Notifikasi_model->get_all_notifikasi($siswa['nim'], 'siswa');
            $unread_count = $this->Notifikasi_model->count_unread($siswa['nim'], 'siswa');
            
            $data = array(
                'notifikasi' => $notifikasi,
                'unread_count' => $unread_count,
                'siswa' => $siswa
            );
            
            $this->load->view('head', $data);
            $this->load->view('notifikasi', $data);
            $this->load->view('footer', $data);
        } else {
            redirect('home');
        }
    }

    /**
     * Mark notifikasi as read
     */
    public function mark_read($id) {
        $level = $this->session->userdata('level');
        $tipe = ($level == 'siswa') ? 'siswa' : 'ortu';
        
        if ($this->Notifikasi_model->mark_as_read($id, $tipe)) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode(array('success' => true));
                return;
            }
            $this->session->set_flashdata('success', 'Notifikasi ditandai sebagai sudah dibaca');
        } else {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode(array('success' => false));
                return;
            }
            $this->session->set_flashdata('error', 'Gagal menandai notifikasi');
        }
        
        if (!$this->input->is_ajax_request()) {
            redirect('notifikasi');
        }
    }

    /**
     * Mark all as read
     */
    public function mark_all_read() {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        
        if ($level == 'siswa') {
            $siswa = $this->Siswa_model->get_siswa_by_user($username);
            if ($siswa) {
                $this->Notifikasi_model->mark_all_as_read($siswa['nim'], 'siswa');
                $this->session->set_flashdata('success', 'Semua notifikasi ditandai sebagai sudah dibaca');
            }
        }
        
        redirect('notifikasi');
    }

    /**
     * API untuk get notifikasi real-time (AJAX)
     */
    public function get_realtime() {
        header('Content-Type: application/json');
        
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        
        if ($level != 'siswa') {
            echo json_encode(array('success' => false, 'message' => 'Akses ditolak'));
            return;
        }
        
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        if (!$siswa) {
            echo json_encode(array('success' => false, 'message' => 'Data siswa tidak ditemukan'));
            return;
        }
        
        $notifikasi = $this->Notifikasi_model->get_notifikasi_unread($siswa['nim'], 'siswa');
        $unread_count = $this->Notifikasi_model->count_unread($siswa['nim'], 'siswa');
        
        echo json_encode(array(
            'success' => true,
            'notifikasi' => $notifikasi,
            'unread_count' => $unread_count
        ));
    }
}

