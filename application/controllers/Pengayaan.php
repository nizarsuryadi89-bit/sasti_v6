<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengayaan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Pengayaan_model');
        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');
        
        // Cek login
        if (!$this->session->userdata('level')) {
            redirect('login');
        }
    }

    // ==========================================
    // BAGIAN ADMIN: KELOLA KELAS
    // ==========================================
    public function index() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $data['kelas'] = $this->Pengayaan_model->get_all_kelas();
        $data['guru'] = $this->Guru_model->get_all_guru()->result();

        $this->load->view('head', $data);
        $this->load->view('pengayaan/kelola_kelas', $data);
        $this->load->view('footer', $data);
    }

    public function simpan_kelas() {
        $id = $this->input->post('id_pengayaan_kelas');
        $id_guru = $this->input->post('id_guru');
        $data = [
            'nama_kelas' => $this->input->post('nama_kelas'),
            'id_guru' => !empty($id_guru) ? $id_guru : null
        ];

        if (empty($id)) {
            $this->Pengayaan_model->insert_kelas($data);
            $this->session->set_flashdata('success', 'Kelas Pengayaan berhasil ditambahkan.');
        } else {
            $this->Pengayaan_model->update_kelas($id, $data);
            $this->session->set_flashdata('success', 'Kelas Pengayaan berhasil diperbarui.');
        }
        redirect('pengayaan');
    }

    public function hapus_kelas($id) {
        // Hapus peserta dan jadwal terkait dulu
        $this->Pengayaan_model->delete_peserta_by_kelas($id);
        $this->Pengayaan_model->delete_jadwal_by_kelas($id);
        
        $this->Pengayaan_model->delete_kelas($id);
        $this->session->set_flashdata('success', 'Kelas Pengayaan berhasil dihapus.');
        redirect('pengayaan');
    }

    // ==========================================
    // BAGIAN ADMIN: KELOLA PESERTA & JADWAL
    // ==========================================
    public function kelola($id_kelas) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $data['kelas'] = $this->Pengayaan_model->get_kelas_by_id($id_kelas);
        if (!$data['kelas']) {
            redirect('pengayaan');
        }

        $data['peserta'] = $this->Pengayaan_model->get_peserta_by_kelas($id_kelas);
        $data['siswa_tersedia'] = $this->Pengayaan_model->get_siswa_not_in_kelas($id_kelas);
        $data['jadwal'] = $this->Pengayaan_model->get_jadwal_by_kelas($id_kelas);

        $this->load->view('head', $data);
        $this->load->view('pengayaan/kelola_peserta', $data); // We'll combine participants and schedule in one view
        $this->load->view('footer', $data);
    }

    public function tambah_peserta() {
        $id_kelas = $this->input->post('id_pengayaan_kelas');
        $siswa_ids = $this->input->post('id_siswa'); // array of ids

        if (!empty($siswa_ids)) {
            foreach ($siswa_ids as $id_siswa) {
                $this->Pengayaan_model->insert_peserta([
                    'id_pengayaan_kelas' => $id_kelas,
                    'id_siswa' => $id_siswa
                ]);
            }
            $this->session->set_flashdata('success', count($siswa_ids) . ' siswa berhasil ditambahkan.');
        }
        redirect('pengayaan/kelola/' . $id_kelas);
    }

    public function hapus_peserta($id_peserta, $id_kelas) {
        $this->Pengayaan_model->delete_peserta($id_peserta);
        $this->session->set_flashdata('success', 'Siswa berhasil dikeluarkan dari kelas.');
        redirect('pengayaan/kelola/' . $id_kelas);
    }

    public function tambah_jadwal() {
        $id_kelas = $this->input->post('id_pengayaan_kelas');
        $data = [
            'id_pengayaan_kelas' => $id_kelas,
            'tanggal' => $this->input->post('tanggal'),
            'jam_mulai' => $this->input->post('jam_mulai'),
            'jam_selesai' => $this->input->post('jam_selesai'),
            'qr_token' => md5(uniqid(rand(), true))
        ];

        $this->Pengayaan_model->insert_jadwal($data);
        $this->session->set_flashdata('success', 'Jadwal pertemuan berhasil ditambahkan.');
        redirect('pengayaan/kelola/' . $id_kelas);
    }

    public function hapus_jadwal($id_jadwal, $id_kelas) {
        $this->Pengayaan_model->delete_jadwal($id_jadwal);
        // Bisa tambahkan logic hapus absensi juga disini kalau mau cascade
        $this->session->set_flashdata('success', 'Jadwal pertemuan berhasil dihapus.');
        redirect('pengayaan/kelola/' . $id_kelas);
    }

    // ==========================================
    // BAGIAN GURU: JADWAL & SCANNER
    // ==========================================
    public function jadwal_guru() {
        $level = $this->session->userdata('level');
        if ($level != 'guru') {
            $this->session->set_flashdata('error', 'Hanya untuk Guru!');
            redirect('home');
            return;
        }

        $nip = $this->session->userdata('username');
        $guru = $this->Guru_model->get_guru_by_nip($nip);
        $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;

        // Ambil jadwal hari ini
        $data['jadwal_hari_ini'] = $this->Pengayaan_model->get_jadwal_by_guru_today($guru_id);

        $this->load->view('head', $data);
        $this->load->view('pengayaan/jadwal_guru', $data);
        $this->load->view('footer', $data);
    }

    public function scanner($id_jadwal) {
        $level = $this->session->userdata('level');
        if ($level != 'guru' && $level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $data['jadwal'] = $this->Pengayaan_model->get_jadwal_by_id($id_jadwal);
        if (!$data['jadwal']) {
            $this->session->set_flashdata('error', 'Jadwal tidak ditemukan!');
            redirect('pengayaan/jadwal_guru');
            return;
        }

        // Ambil riwayat absen di jadwal ini
        $data['riwayat_absen'] = $this->Pengayaan_model->get_absensi_by_jadwal($id_jadwal);

        $this->load->view('head', $data);
        $this->load->view('pengayaan/scanner_qr', $data);
        $this->load->view('footer', $data);
    }

    public function proses_scan_qr() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $id_jadwal = $this->input->post('id_jadwal');
        $nisn = $this->input->post('qr_data'); // Anggap QR code berisi NISN atau ID siswa

        // Cari siswa by NISN
        $siswa = $this->db->get_where('tbl_siswa', ['nisn' => $nisn])->row();
        
        if (!$siswa) {
            echo json_encode(['status' => 'error', 'message' => 'QR Code tidak dikenali / Siswa tidak ditemukan di database.']);
            return;
        }

        $id_siswa = $siswa->nim;
        
        // Cek apakah siswa terdaftar di kelas pengayaan ini
        $jadwal = $this->Pengayaan_model->get_jadwal_by_id($id_jadwal);
        $cek_peserta = $this->db->get_where('tbl_pengayaan_peserta', [
            'id_pengayaan_kelas' => $jadwal->id_pengayaan_kelas,
            'id_siswa' => $id_siswa
        ])->row();

        if (!$cek_peserta) {
            echo json_encode([
                'status' => 'error', 
                'message' => 'Siswa <b>' . $siswa->nama . '</b> tidak terdaftar di kelas pengayaan ini.'
            ]);
            return;
        }

        // Cek apakah sudah absen
        $cek_absen = $this->Pengayaan_model->cek_absen_siswa($id_jadwal, $id_siswa);
        if ($cek_absen) {
            echo json_encode([
                'status' => 'warning', 
                'message' => 'Siswa <b>' . $siswa->nama . '</b> sudah melakukan absensi sebelumnya.'
            ]);
            return;
        }

        // Catat absen
        $data_absen = [
            'id_jadwal' => $id_jadwal,
            'id_siswa' => $id_siswa,
            'waktu_scan' => date('Y-m-d H:i:s'),
            'status_hadir' => 'Hadir'
        ];
        
        $this->Pengayaan_model->catat_absen($data_absen);

        // Fetch rombel name for display
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $siswa->rombel_id])->row();
        $nama_rombel = $rombel ? $rombel->rombel_nama : '-';

        echo json_encode([
            'status' => 'success', 
            'message' => 'Absensi berhasil untuk <b>' . $siswa->nama . '</b> (' . $nama_rombel . ').',
            'data' => [
                'nama' => $siswa->nama,
                'kelas' => $nama_rombel,
                'waktu' => date('H:i:s')
            ]
        ]);
    }
}
