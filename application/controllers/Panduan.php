<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Panduan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

    public function index() {
        // Ambil data panduan dari database
        $this->db->order_by('updated_at', 'DESC');
        $data['manuals'] = $this->db->get('tbl_panduan')->result_array();
        
        $this->load->view('head');
        $this->load->view('panduan/index', $data);
    }

    public function simpan() {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('panduan');
        }

        $id = $this->input->post('id');
        $data = [
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'link' => $this->input->post('link')
        ];

        if (empty($id)) {
            // Insert
            $this->db->insert('tbl_panduan', $data);
            $this->session->set_flashdata('success', 'Panduan berhasil ditambahkan.');
        } else {
            // Update
            $this->db->where('id', $id);
            $this->db->update('tbl_panduan', $data);
            $this->session->set_flashdata('success', 'Panduan berhasil diperbarui.');
        }

        redirect('panduan');
    }

    public function hapus($id) {
        if ($this->session->userdata('level') !== 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('panduan');
        }

        $this->db->where('id', $id);
        $this->db->delete('tbl_panduan');
        $this->session->set_flashdata('success', 'Panduan berhasil dihapus.');
        redirect('panduan');
    }
}
