<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggaran_kelas extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pelanggaran_kelas_model');
        // Simple migration check
        if (!$this->db->table_exists('tbl_pelanggaran_kelas')) {
            $this->_auto_migrate();
        }
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

    private function _auto_migrate() {
        $sql = "CREATE TABLE IF NOT EXISTS tbl_pelanggaran_kelas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            rombel_id INT NOT NULL,
            tipe ENUM('pelanggaran', 'reward') NOT NULL,
            point INT NOT NULL,
            keterangan TEXT,
            tanggal DATE NOT NULL,
            guru_nip VARCHAR(50),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $this->db->query($sql);
    }

    public function index() {
        $data['rombel'] = $this->Pelanggaran_kelas_model->get_all_rombel()->result();
        $data['history'] = $this->Pelanggaran_kelas_model->get_history_kelas()->result();
        $data['judul'] = "Poin Kedisiplinan Kelas";

        $this->load->view('head', $data);
        $this->load->view('pelanggaran_kelas/index', $data);
        $this->load->view('footer', $data);
    }

    public function input() {
        $data['rombel'] = $this->Pelanggaran_kelas_model->get_all_rombel()->result();
        $data['judul'] = "Input Poin Kelas";

        $this->load->view('head', $data);
        $this->load->view('pelanggaran_kelas/input', $data);
        $this->load->view('footer', $data);
    }

    public function simpan() {
        $rombel_id = $this->input->post('rombel_id');
        $tipe = $this->input->post('tipe');
        $point = $this->input->post('point');
        $keterangan = $this->input->post('keterangan');
        $tanggal = $this->input->post('tanggal') ?: date('Y-m-d');

        if (!$rombel_id || !$tipe || !$point) {
            $this->session->set_flashdata('error', 'Data tidak lengkap.');
            redirect('pelanggaran_kelas/input');
            return;
        }

        $insert_data = [
            'rombel_id' => $rombel_id,
            'tipe' => $tipe,
            'point' => $point,
            'keterangan' => $keterangan,
            'tanggal' => $tanggal,
            'guru_nip' => $this->session->userdata('username'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->Pelanggaran_kelas_model->insert_poin_kelas($insert_data)) {
            $this->session->set_flashdata('success', 'Poin kelas berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data.');
        }
        redirect('pelanggaran_kelas');
    }
}
