<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property Dokumen_model $Dokumen_model
 */
class Dokumen extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model('Dokumen_model');
        $this->load->helper('download');
    }

    public function index() {
        $kategori = $this->input->get('kategori') ?: 'Semua';
        $search   = $this->input->get('search') ?: '';

        $data = array(
            'dokumen'   => $this->Dokumen_model->get_all_dokumen($kategori, $search)->result(),
            'kategori'  => $kategori,
            'search'    => $search,
        );

        $this->load->view('head', $data);
        $this->load->view('dokumen', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses Tambah/Upload Dokumen (Admin & Operator/Tata Usaha Only)
     */
    public function tambah() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'operator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk menambah dokumen!');
            redirect('dokumen');
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('judul', 'Judul Dokumen', 'required|trim');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('dokumen');
            return;
        }

        // Konfigurasi upload CodeIgniter
        $upload_dir = FCPATH . 'uploads/dokumen/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $config['upload_path']   = $upload_dir;
        $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|ppt|pptx|jpg|jpeg|png|webp|zip|rar';
        $config['max_size']      = 102400; // Max 100MB
        $config['encrypt_name']  = TRUE; // Ganti nama acak demi menghindari tabrakan nama file

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_dokumen')) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect('dokumen');
            return;
        }

        $upload_data = $this->upload->data();
        $file_path = 'uploads/dokumen/' . $upload_data['file_name'];
        $full_path = $upload_data['full_path'];

        // Hitung SHA-256 hash dari file yang baru saja diupload
        $file_hash = hash_file('sha256', $full_path);

        // Cek apakah ada file lain dengan hash yang sama di database
        $duplicate = $this->Dokumen_model->get_dokumen_by_hash($file_hash)->row();

        if ($duplicate) {
            // Jika ada duplikasi file fisik:
            // 1. Hapus file fisik yang baru diunggah untuk menghemat ruang penyimpanan
            if (file_exists($full_path)) {
                unlink($full_path);
            }
            // 2. Set path database menggunakan file fisik yang sudah ada
            $file_path = $duplicate->file_path;
        }

        // Ambil data uploader
        $uploader_username = $this->session->userdata('username');
        $uploader_nama     = $this->session->userdata('nama') ?: 'Staf Sekolah';

        $data_insert = array(
            'nomor_sk'              => $this->input->post('nomor_sk') ?: null,
            'judul'                 => $this->input->post('judul'),
            'kategori'              => $this->input->post('kategori'),
            'file_name'             => $upload_data['client_name'],
            'file_path'             => $file_path,
            'file_hash'             => $file_hash,
            'file_size'             => (int) $upload_data['file_size'] * 1024, // simpan dalam bytes
            'file_type'             => $upload_data['file_type'],
            'uploaded_by_username'  => $uploader_username,
            'uploaded_by_nama'      => $uploader_nama
        );

        if ($this->Dokumen_model->insert_dokumen($data_insert)) {
            $this->session->set_flashdata('success', 'Dokumen berhasil diunggah!');
        } else {
            // Bersihkan file fisik jika insert DB gagal dan itu file baru
            if (!$duplicate && file_exists($full_path)) {
                unlink($full_path);
            }
            $this->session->set_flashdata('error', 'Gagal mengunggah dokumen ke database.');
        }

        redirect('dokumen');
    }

    /**
     * Download dokumen secara aman (Semua User Terautentikasi)
     */
    public function download($id) {
        $dokumen = $this->Dokumen_model->get_dokumen_by_id($id)->row();
        if (!$dokumen) {
            $this->session->set_flashdata('error', 'Dokumen tidak ditemukan!');
            redirect('dokumen');
            return;
        }

        $full_path = FCPATH . $dokumen->file_path;

        if (file_exists($full_path)) {
            // Dorong file download dengan nama asli yang diunggah user
            force_download($dokumen->file_name, file_get_contents($full_path));
        } else {
            $this->session->set_flashdata('error', 'File fisik dokumen tidak ditemukan di server.');
            redirect('dokumen');
        }
    }

    /**
     * Hapus Dokumen (Admin Only)
     */
    public function hapus($id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk menghapus dokumen!');
            redirect('dokumen');
            return;
        }

        $dokumen = $this->Dokumen_model->get_dokumen_by_id($id)->row();
        if (!$dokumen) {
            $this->session->set_flashdata('error', 'Dokumen tidak ditemukan!');
            redirect('dokumen');
            return;
        }

        $file_path = $dokumen->file_path;
        $full_path = FCPATH . $file_path;

        // Cek berapa banyak referensi yang mengarah ke file ini
        $ref_count = $this->Dokumen_model->get_references_count_by_path($file_path);

        // Hapus dari DB
        if ($this->Dokumen_model->delete_dokumen($id)) {
            // Jika ini adalah referensi satu-satunya, hapus file fisiknya
            if ($ref_count <= 1) {
                if (file_exists($full_path)) {
                    unlink($full_path);
                }
            }
            $this->session->set_flashdata('success', 'Dokumen berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus dokumen.');
        }

        redirect('dokumen');
    }
}
