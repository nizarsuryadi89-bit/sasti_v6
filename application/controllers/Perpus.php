<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perpus extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $user_id = $this->session->userdata('user_id');
        $level = $this->session->userdata('level');
        if (!$user_id || !in_array($level, ['administrator', 'admin_perpus', 'guru'])) {
            redirect('auth');
        }
        
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Perpus_model');
    }

    public function index()
    {
        $data['user_level'] = $this->session->userdata('level');
        $data['stats'] = $this->Perpus_model->get_daily_stats();
        $data['recent'] = $this->Perpus_model->get_recent_visits(10);
        $data['top_visitors'] = $this->Perpus_model->get_top_visitors(5);
        
        $this->load->view('head', $data);
        $this->load->view('perpustakaan/perpus', $data);
        $this->load->view('footer', $data);
    }

    public function scan()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $rfid = $this->input->post('rfid');
        if (empty($rfid)) {
            echo json_encode(['success' => false, 'message' => 'RFID kosong']);
            return;
        }

        $siswa = $this->Perpus_model->check_rfid($rfid);
        if (!$siswa) {
            echo json_encode(['success' => false, 'message' => 'Kartu tidak terdaftar']);
            return;
        }

        $active_visit = $this->Perpus_model->get_active_visit($siswa['nim']);

        if ($active_visit) {
            // Check Out
            $this->Perpus_model->check_out($active_visit['id']);
            $message = 'Selamat jalan, hati-hati di jalan!';
            $type = 'checkout';
        } else {
            // Ask for Tujuan
            $message = 'Silakan pilih tujuan kunjungan Anda.';
            $type = 'prompt_tujuan';
        }

        echo json_encode([
            'success' => true,
            'message' => $message,
            'type' => $type,
            'rfid' => $rfid,
            'siswa' => [
                'nama' => $siswa['nama'],
                'nim' => $siswa['nim'],
                'kelas' => $siswa['rombel_nama']
            ],
            'waktu' => date('H:i:s')
        ]);
    }

    public function submit_kunjungan()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $rfid = $this->input->post('rfid');
        $tujuan = $this->input->post('tujuan');

        if (empty($rfid) || empty($tujuan)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $siswa = $this->Perpus_model->check_rfid($rfid);
        if (!$siswa) {
            echo json_encode(['success' => false, 'message' => 'Kartu tidak terdaftar']);
            return;
        }

        $active_visit = $this->Perpus_model->get_active_visit($siswa['nim']);
        if ($active_visit) {
            echo json_encode(['success' => false, 'message' => 'Siswa sudah melakukan check-in sebelumnya']);
            return;
        }

        $data = [
            'nim' => $siswa['nim'],
            'rfid' => $rfid,
            'tanggal' => date('Y-m-d'),
            'jam_masuk' => date('H:i:s'),
            'status' => 'berkunjung',
            'tujuan' => $tujuan
        ];
        $this->Perpus_model->check_in($data);

        echo json_encode([
            'success' => true,
            'message' => 'Selamat datang di E-Perpus!',
            'type' => 'checkin',
            'siswa' => [
                'nama' => $siswa['nama'],
                'nim' => $siswa['nim'],
                'kelas' => $siswa['rombel_nama']
            ],
            'waktu' => date('H:i:s')
        ]);
    }

    public function refresh_data()
    {
        if (!$this->input->is_ajax_request())
            return;

        $data['stats'] = $this->Perpus_model->get_daily_stats();
        $data['recent'] = $this->Perpus_model->get_recent_visits(10);

        echo json_encode([
            'stats' => $data['stats'],
            'recent' => $data['recent']
        ]);
    }
}
