<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelulusan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model(['Kelulusan_model', 'Siswa_model', 'Sekolah_model']);
        date_default_timezone_set('Asia/Jakarta');
    }

    // --- STUDENT VIEW ---
    public function index() {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        // Check if student is class XII
        $siswa = $this->Siswa_model->get_siswa_by_nim($username);
        if ($level === 'siswa') {
            $this->load->model('Guru_model');
            $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $siswa['rombel_id']])->row();
            
            // Basic check for Class XII (assuming name starts with XII)
            if (!$rombel || strpos($rombel->rombel_nama, 'XII') === false) {
                $this->session->set_flashdata('error', 'Fitur ini hanya tersedia untuk kelas XII.');
                redirect('home');
            }
        }

        $is_open = $this->Kelulusan_model->is_open();
        $opening_time = $this->Kelulusan_model->get_opening_time();
        $status = $this->Kelulusan_model->get_status($username);

        $data = [
            'judul' => 'Pengumuman Kelulusan',
            'is_open' => $is_open,
            'opening_time' => $opening_time,
            'status' => $status,
            'siswa' => $siswa
        ];

        $this->load->view('head', $data);
        $this->load->view('kelulusan/index', $data);
        $this->load->view('footer', $data);
    }

    // --- ADMIN VIEW ---
    public function admin() {
        if ($this->session->userdata('level') !== 'administrator') {
            redirect('home');
        }

        $data = [
            'judul' => 'Manajemen Kelulusan',
            'config' => $this->Sekolah_model->get_sekolah_data()->row(),
            'list_kelulusan' => $this->Kelulusan_model->get_all_data(),
            'list_siswa_xii' => $this->_get_siswa_xii(),
            'login_today' => $this->Kelulusan_model->get_login_stats_today()
        ];

        $this->load->view('head', $data);
        $this->load->view('kelulusan/admin', $data);
        $this->load->view('footer', $data);
    }

    private function _get_siswa_xii() {
        // Fetch active students from rombels starting with XII in the active academic year
        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->like('tbl_rombel.rombel_nama', 'XII', 'after');
        $this->db->where('tbl_siswa.status', '1'); // Hanya siswa aktif
        $this->db->where('tbl_tahunajaran.status', 'Aktif'); // Hanya tahun ajaran aktif
        return $this->db->get()->result();
    }

    public function simpan_konfigurasi() {
        if ($this->session->userdata('level') !== 'administrator') return;
        
        $waktu = $this->input->post('waktu_buka');
        $this->Sekolah_model->update_sekolah(['kelulusan_buka' => $waktu]);
        
        $this->session->set_flashdata('success', 'Jadwal pembukaan kelulusan berhasil disimpan.');
        redirect('kelulusan/admin');
    }

    public function simpan_individu() {
        if ($this->session->userdata('level') !== 'administrator') return;

        $data = [
            'nim' => $this->input->post('nim'),
            'status' => $this->input->post('status'),
            'pesan' => $this->input->post('pesan')
        ];

        $this->Kelulusan_model->upsert_status($data);
        $this->session->set_flashdata('success', 'Status kelulusan siswa berhasil diperbarui.');
        redirect('kelulusan/admin');
    }

    public function simpan_bulk() {
        if ($this->session->userdata('level') !== 'administrator') return;

        $nims = $this->input->post('nims');
        $pesan = $this->input->post('pesan');

        if (empty($nims)) {
            $this->session->set_flashdata('error', 'Tidak ada siswa yang dipilih.');
            redirect('kelulusan/admin');
        }

        $count = 0;
        foreach ($nims as $nim) {
            $data = [
                'nim' => $nim,
                'status' => 'LULUS',
                'pesan' => $pesan
            ];
            if ($this->Kelulusan_model->upsert_status($data)) {
                $count++;
            }
        }

        $this->session->set_flashdata('success', "$count siswa berhasil dinyatakan LULUS.");
        redirect('kelulusan/admin');
    }

    public function hapus($id) {
        if ($this->session->userdata('level') !== 'administrator') return;
        $this->db->where('id', $id)->delete('tbl_kelulusan');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect('kelulusan/admin');
    }

    public function cetak($nim = null) {
        if (!$nim) $nim = $this->session->userdata('username');
        
        // Security check: only student themselves or admin can print
        if ($this->session->userdata('level') === 'siswa' && $this->session->userdata('username') !== $nim) {
            redirect('home');
        }

        // Time check: cannot print before open
        if (!$this->Kelulusan_model->is_open() && $this->session->userdata('level') !== 'administrator') {
            redirect('kelulusan');
        }

        $data = [
            'config' => $this->Sekolah_model->get_sekolah_data()->row(),
            'siswa' => $this->Siswa_model->get_siswa_by_nim($nim),
            'status' => $this->Kelulusan_model->get_status($nim)
        ];

        if (!$data['status'] || $data['status']->status !== 'LULUS') {
            if ($this->session->userdata('level') !== 'administrator') {
                redirect('kelulusan');
            }
        }

        $this->load->view('kelulusan/cetak', $data);
    }
}
