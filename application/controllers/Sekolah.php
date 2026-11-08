<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sekolah extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sekolah_model');

        // Only allow admin
        if ($this->session->userdata('level') != 'administrator') {
            redirect('auth');
        }
    }

    public function index()
    {
        redirect('pengaturan?tab=sekolah');
    }

    public function update()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $data = array(
            'lembaga' => $this->input->post('lembaga'),
            'domisili' => $this->input->post('domisili'),
            'sekolah' => $this->input->post('sekolah'),
            'lokasi' => $this->input->post('lokasi'),
            'alamat' => $this->input->post('alamat'),
            'kode_pos' => $this->input->post('kode_pos'),
            'email' => $this->input->post('email'),
            'telepon' => $this->input->post('telepon'),
            'website' => $this->input->post('website'),
            'kota' => $this->input->post('kota'),
            'kepsek' => $this->input->post('kepsek'),
            'nip' => $this->input->post('nip'),
            'visi_misi' => $this->input->post('visi_misi'),
            'dashboard_mode' => $this->input->post('dashboard_mode'),
            'ramadhan_start' => $this->input->post('ramadhan_start'),
            'ramadhan_end' => $this->input->post('ramadhan_end'),
            'dash_admin' => $this->input->post('dash_admin'),
            'dash_guru' => $this->input->post('dash_guru'),
            'dash_siswa' => $this->input->post('dash_siswa'),
            'dash_operator' => $this->input->post('dash_operator')
        );

        // Handle File Uploads
        $config['upload_path'] = './assets/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png|webp|svg|jfif|avif';
        $config['max_size'] = 5120; // 5MB
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        $files = array('logo', 'dinas', 'tanda_tangan', 'stempel', 'desain', 'kop_surat', 'bg_login');
        $upload_errors = array();

        foreach ($files as $field) {
            if (isset($_FILES[$field]) && !empty($_FILES[$field]['name'])) {
                if ($this->upload->do_upload($field)) {
                    $upload_data = $this->upload->data();
                    $data[$field] = $upload_data['file_name'];
                } else {
                    $upload_errors[] = ucfirst($field) . ': ' . strip_tags($this->upload->display_errors()) . ' (MIME: ' . (isset($_FILES[$field]['type']) ? $_FILES[$field]['type'] : 'unknown') . ')';
                }
            }
        }

        if (!empty($upload_errors)) {
            echo json_encode(['success' => false, 'message' => 'Gagal upload file: ' . implode(', ', $upload_errors)]);
            return;
        }

        if ($this->Sekolah_model->update_sekolah($data)) {
            echo json_encode(['success' => true, 'message' => 'Data sekolah berhasil diperbarui']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data']);
        }
    }
}
