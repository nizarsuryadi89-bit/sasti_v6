<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TahunAjaran extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        $this->load->database();
    }

    public function index() {
        $data['tahunajaran'] = $this->db->order_by('tahun_id', 'desc')->get('tbl_tahunajaran')->result();
        $this->load->view('head');
        $this->load->view('tahunajaran', $data);
        $this->load->view('footer');
    }

    public function aktifkan($id) {
        // Set semua tahun ajaran menjadi Tidak Aktif
        $this->db->update('tbl_tahunajaran', ['status' => 'non aktif']);
        // Set tahun ajaran terpilih menjadi Aktif
        $this->db->where('tahun_id', $id)->update('tbl_tahunajaran', ['status' => 'aktif']);
        $this->session->set_flashdata('success', 'Tahun ajaran berhasil diaktifkan.');
        redirect('tahunajaran');
    }

    public function tambah() {
        $tahun_ajaran = $this->input->post('tahun_ajaran');
        if ($tahun_ajaran) {
            $this->db->insert('tbl_tahunajaran', [
                'tahun_ajaran' => $tahun_ajaran,
                'status' => 'non aktif'
            ]);
            $this->session->set_flashdata('success', 'Tahun ajaran berhasil ditambahkan.');
        }
        redirect('tahunajaran');
    }
} 