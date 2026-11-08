<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Emoney extends CI_Controller {
    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Emoney_model');
        $this->load->model('Siswa_model');
    }

    /**
     * Halaman utama emoney untuk publik/siswa
     */
    public function index() {
        $level = $this->session->userdata('level');
        $user_id = $this->session->userdata('user_id');

        if ($user_id && $level != 'siswa') {
            redirect('emoney/topup');
            return;
        }

        $siswa = null;
        $saldo = 0;
        $riwayat = array();
        $total_beli_bulan_ini = 0;
        $total_topup_bulan_ini = 0;
        $total_hari_ini = 0;

        if ($user_id && $level == 'siswa') {
            $username = $this->session->userdata('username');
            $siswa = $this->Siswa_model->get_siswa_by_user($username);
            
            if ($siswa) {
                $nim = $siswa['nim'];
                
                // Get saldo
                $saldo_data = $this->Emoney_model->get_saldo($nim);
                $saldo = (float)$saldo_data->saldo;
                
                // Get riwayat transaksi
                $riwayat = $this->Emoney_model->get_riwayat_transaksi($nim, 50)->result();
                
                // Get statistik bulan ini
                $statistik = $this->Emoney_model->get_statistik($nim, date('m'), date('Y'))->result();
                foreach ($statistik as $stat) {
                    if ($stat->jenis == 'beli') {
                        $total_beli_bulan_ini = (float)$stat->total;
                    } elseif ($stat->jenis == 'topup') {
                        $total_topup_bulan_ini = (float)$stat->total;
                    }
                }
                
                // Get total transaksi hari ini
                $total_hari_ini = $this->Emoney_model->get_total_transaksi_hari_ini($nim);
            }
        }

        $data = array(
            'siswa' => $siswa,
            'saldo' => $saldo,
            'riwayat' => $riwayat,
            'total_beli_bulan_ini' => $total_beli_bulan_ini,
            'total_topup_bulan_ini' => $total_topup_bulan_ini,
            'total_hari_ini' => $total_hari_ini
        );

        $this->load->view('head', $data);
        $this->load->view('emoney', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Halaman topup emoney untuk admin/kasir
     */
    public function topup() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'kasir') {
            redirect('home');
            return;
        }

        // Get semua siswa untuk dropdown
        $this->load->model('Siswa_model');
        $data['siswa_list'] = $this->Siswa_model->get_all_siswa()->result();
        
        // Get riwayat topup terakhir
        $data['riwayat_topup'] = $this->Emoney_model->get_riwayat_topup(20)->result();

        $this->load->view('head', $data);
        $this->load->view('emoney_topup', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses topup emoney
     */
    public function proses_topup() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'kasir') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Akses ditolak'
            )));
            return;
        }

        $nim = $this->input->post('nim');
        $jumlah = $this->input->post('jumlah');
        $keterangan = $this->input->post('keterangan') ?: 'Top up saldo oleh ' . $this->session->userdata('nama');

        // Validasi
        if (empty($nim) || empty($jumlah)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'NIM dan jumlah harus diisi'
            )));
            return;
        }

        $jumlah = (float)$jumlah;
        if ($jumlah <= 0) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Jumlah harus lebih dari 0'
            )));
            return;
        }

        // Cek apakah siswa ada
        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        if (!$siswa) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Siswa tidak ditemukan'
            )));
            return;
        }

        // Proses topup
        $result = $this->Emoney_model->topup($nim, $jumlah, $keterangan);
        
        if ($result) {
            // Get saldo baru
            $saldo_data = $this->Emoney_model->get_saldo($nim);
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => true,
                'message' => 'Top up berhasil!',
                'saldo_baru' => (float)$saldo_data->saldo
            )));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal melakukan top up'
            )));
        }
    }

    /**
     * Get data siswa untuk autocomplete
     */
    public function get_siswa() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'kasir') {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Akses ditolak'
            )));
            return;
        }

        $search = $this->input->get('q');
        if (empty($search)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(array(
                'success' => false,
                'message' => 'Query kosong'
            )));
            return;
        }

        $this->load->model('Siswa_model');
        $this->db->select('nim, nama, rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
        $this->db->like('nim', $search);
        $this->db->or_like('nama', $search);
        $this->db->limit(10);
        $query = $this->db->get();

        $results = array();
        foreach ($query->result() as $row) {
            $saldo_data = $this->Emoney_model->get_saldo($row->nim);
            $results[] = array(
                'nim' => $row->nim,
                'nama' => $row->nama,
                'kelas' => $row->rombel_nama,
                'saldo' => (float)$saldo_data->saldo
            );
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'success' => true,
            'data' => $results
        )));
    }
}

