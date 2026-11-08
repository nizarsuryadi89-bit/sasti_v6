<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pengumuman_model');
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $level = $this->session->userdata('level');
        if ($level == 'siswa') {
            redirect('home');
        }

        $data['pengumuman'] = $this->Pengumuman_model->get_all();
        $data['judul'] = 'Manajemen Pengumuman';

        $this->load->view('head', $data);
        $this->load->view('pengumuman/index', $data);
        $this->load->view('footer', $data);
    }

    public function tambah()
    {
        $level = $this->session->userdata('level');
        if ($level == 'siswa') {
            redirect('home');
        }

        $data['judul'] = 'Tambah Pengumuman';
        $this->load->view('head', $data);
        $this->load->view('pengumuman/form', $data);
        $this->load->view('footer', $data);
    }

    public function edit($id)
    {
        $level = $this->session->userdata('level');
        if ($level == 'siswa') {
            redirect('home');
        }

        $data['pengumuman'] = $this->Pengumuman_model->get_by_id($id);
        if (!$data['pengumuman']) {
            show_404();
        }

        $data['judul'] = 'Edit Pengumuman';
        $this->load->view('head', $data);
        $this->load->view('pengumuman/form', $data);
        $this->load->view('footer', $data);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post' || !is_string($this->session->userdata('pengumuman_csrf')) ||
            !hash_equals($this->session->userdata('pengumuman_csrf'), (string) $this->input->post('pengumuman_csrf'))) {
            show_error('Permintaan tidak valid. Buka ulang formulir pengumuman.', 403);
            return;
        }
        $level = $this->session->userdata('level');
        if ($level == 'siswa') {
            $this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'Akses ditolak']));
            return;
        }

        $id = $this->input->post('id');
        $previous = $id ? $this->Pengumuman_model->get_by_id($id) : null;
        if ($id && !$previous) { show_404(); return; }
        $data = [
            'judul' => $this->input->post('judul'),
            'isi' => $this->input->post('isi'),
            'tipe' => $this->input->post('tipe'),
            'status' => $this->input->post('status'),
            'target_level' => $this->input->post('target_level'),
            'created_by' => $this->session->userdata('nama')
        ];

        if ($id) {
            $result = $this->Pengumuman_model->update($id, $data);
            $msg = 'Pengumuman berhasil diupdate!';
        } else {
            $result = $this->Pengumuman_model->insert($data);
            $id = $this->db->insert_id();
            $msg = 'Pengumuman berhasil ditambahkan!';
        }

        if ($result) {
            // Draft -> active, or a new active announcement. Edits do not resend.
            if ($data['status'] === 'aktif' && (!$previous || $previous['status'] !== 'aktif')) {
                $this->load->library('Pwa_push');
                $this->pwa_push->enqueue($id, $data['target_level']);
            }
            $this->session->set_flashdata('success', $msg);
            redirect('pengumuman');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan pengumuman.');
            redirect('pengumuman');
        }
    }

    public function hapus($id)
    {
        $level = $this->session->userdata('level');
        if ($level == 'siswa') {
            redirect('home');
        }

        if ($this->Pengumuman_model->delete($id)) {
            $this->session->set_flashdata('success', 'Pengumuman berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pengumuman.');
        }
        redirect('pengumuman');
    }

    public function toggle_status($id = null)
    {
        $level = $this->session->userdata('level');
        if ($level == 'siswa') {
            if ($this->input->is_ajax_request()) {
                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode(['success' => false, 'message' => 'Akses ditolak']));
            }
            redirect('home');
            return;
        }

        $id = $id ? $id : $this->input->post('id');
        if (!$id) {
            if ($this->input->is_ajax_request()) {
                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode(['success' => false, 'message' => 'ID pengumuman tidak valid']));
            }
            show_404();
            return;
        }

        $pengumuman = $this->Pengumuman_model->get_by_id($id);
        if (!$pengumuman) {
            if ($this->input->is_ajax_request()) {
                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode(['success' => false, 'message' => 'Data pengumuman tidak ditemukan']));
            }
            show_404();
            return;
        }

        $requested_status = $this->input->post('status');
        if ($requested_status && in_array(strtolower($requested_status), ['aktif', 'nonaktif'])) {
            $new_status = strtolower($requested_status);
        } else {
            $new_status = ($pengumuman['status'] === 'aktif') ? 'nonaktif' : 'aktif';
        }

        $result = $this->Pengumuman_model->update($id, ['status' => $new_status]);

        if ($result) {
            // When transitioning to aktif, enqueue PWA push notification safely
            if ($new_status === 'aktif' && $pengumuman['status'] !== 'aktif') {
                try {
                    $this->load->library('Pwa_push');
                    $this->pwa_push->enqueue($id, $pengumuman['target_level']);
                } catch (\Throwable $e) {
                    log_message('error', 'PWA Push error on toggle: ' . $e->getMessage());
                }
            }

            if ($this->input->is_ajax_request()) {
                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode([
                        'success' => true,
                        'id' => (int) $id,
                        'new_status' => $new_status,
                        'label' => strtoupper($new_status),
                        'message' => 'Status pengumuman berhasil diubah menjadi ' . strtoupper($new_status)
                    ]));
            }

            $this->session->set_flashdata('success', 'Status pengumuman berhasil diubah menjadi ' . strtoupper($new_status));
            redirect('pengumuman');
        } else {
            if ($this->input->is_ajax_request()) {
                return $this->output->set_content_type('application/json')
                    ->set_output(json_encode(['success' => false, 'message' => 'Gagal mengubah status pengumuman']));
            }

            $this->session->set_flashdata('error', 'Gagal mengubah status pengumuman.');
            redirect('pengumuman');
        }
    }
}
