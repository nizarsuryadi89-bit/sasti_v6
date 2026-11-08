<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property Galeri_model $Galeri_model
 */
class Galeri extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model('Galeri_model');
    }

    public function index() {
        $data = array(
            'galeri' => $this->Galeri_model->get_all_galeri()->result()
        );

        $this->load->view('head', $data);
        $this->load->view('galeri', $data);
        $this->load->view('footer', $data);
    }

    public function tambah() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'operator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk menambah galeri!');
            redirect('galeri');
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('judul', 'Judul Galeri', 'required|trim');
        $this->form_validation->set_rules('tanggal_kegiatan', 'Tanggal Kegiatan', 'required|trim');
        $this->form_validation->set_rules('link', 'Link Google Photos', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('galeri');
            return;
        }

        $data_insert = array(
            'judul'            => $this->input->post('judul'),
            'tanggal_kegiatan' => $this->input->post('tanggal_kegiatan'),
            'link'             => $this->input->post('link'),
            'created_at'       => date('Y-m-d H:i:s'),
            'created_by'       => $this->session->userdata('nama') ?: 'Staf Sekolah'
        );

        if ($this->Galeri_model->insert_galeri($data_insert)) {
            $this->session->set_flashdata('success', 'Galeri berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan galeri.');
        }

        redirect('galeri');
    }

    public function edit() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'operator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk mengubah galeri!');
            redirect('galeri');
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('id', 'ID Galeri', 'required|numeric');
        $this->form_validation->set_rules('judul', 'Judul Galeri', 'required|trim');
        $this->form_validation->set_rules('tanggal_kegiatan', 'Tanggal Kegiatan', 'required|trim');
        $this->form_validation->set_rules('link', 'Link Google Photos', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('galeri');
            return;
        }

        $id = $this->input->post('id');
        $data_update = array(
            'judul'            => $this->input->post('judul'),
            'tanggal_kegiatan' => $this->input->post('tanggal_kegiatan'),
            'link'             => $this->input->post('link')
        );

        if ($this->Galeri_model->update_galeri($id, $data_update)) {
            $this->session->set_flashdata('success', 'Galeri berhasil diubah!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengubah galeri.');
        }

        redirect('galeri');
    }

    public function hapus($id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk menghapus galeri!');
            redirect('galeri');
            return;
        }

        if ($this->Galeri_model->delete_galeri($id)) {
            $this->session->set_flashdata('success', 'Galeri berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus galeri.');
        }

        redirect('galeri');
    }
}
