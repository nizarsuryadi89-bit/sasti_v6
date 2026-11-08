<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }
        $this->load->model(['Guru_model', 'Siswa_model', 'Laporan_model']);
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index(){
        $this->load->view('laporan/raport_k13');
    }

    public function penggunaan_aplikasi()
    {
        $bulan = $this->input->get('bulan') ?: null;
        $tahun = $this->input->get('tahun') ?: null;

        $data['title'] = 'Laporan Penggunaan Aplikasi';
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['penggunaan'] = $this->Laporan_model->get_penggunaan_aplikasi_guru($bulan, $tahun);

        $this->load->view('head', $data);
        $this->load->view('laporan/penggunaan_aplikasi', $data);
        $this->load->view('footer');
    }

    public function kinerja_siswa()
    {
        $bulan = $this->input->get('bulan') ?: null;
        $tahun = $this->input->get('tahun') ?: null;
        $rombel_id = $this->input->get('rombel_id') ?: null;

        $data['title'] = 'Laporan Kinerja Bulanan Siswa';
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;
        $data['rombel_id'] = $rombel_id;
        
        $this->db->join('tbl_tahunajaran ta', 'tbl_rombel.tahun_id = ta.tahun_id', 'left');
        $this->db->where('ta.status', 'aktif');
        $data['rombels'] = $this->db->get('tbl_rombel')->result();
        
        $data['kinerja'] = $this->Laporan_model->get_kinerja_bulanan_siswa($bulan, $tahun, $rombel_id);

        $this->load->view('head', $data);
        $this->load->view('laporan/kinerja_siswa', $data);
        $this->load->view('footer');
    }
}
