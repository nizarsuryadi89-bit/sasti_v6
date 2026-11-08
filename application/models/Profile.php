<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }
        date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
        // Load model and session library
        $this->load->model('Siswa_model');
        $this->load->model('Nilai_model');
        $this->load->model('Guru_model');
        $this->load->library('session');
    }

    public function index() {
        // Ambil data user dari session, misal user_id
        $user_id    = $this->session->userdata('user_id');
        $username   = $this->session->userdata('username');
        // print_r($user_id);
        // print_r($username);
        // Cek apakah user_id ada
        if (!$user_id) {
            redirect('auth'); // Redirect ke halaman login jika tidak ada user_id
        }

        $data['is_guru']        = $this->session->userdata('level') == 'guru';
        $data['is_siswa']       = $this->session->userdata('level') == 'siswa';
        $data['guru']           = $this->Guru_model->get_guru_by_nip($username);
        $data['siswa']          = $this->Siswa_model->get_siswa_by_user($username);
        $data['reward']         = $this->Siswa_model->get_reward_by_user($user_id)->num_rows();
        $data['pelanggaran']    = $this->Siswa_model->get_pelanggaran_by_user($user_id)->num_rows();
        $data['absen']          = $this->Siswa_model->get_absen_by_user($user_id)->num_rows();

        // Rekap per bulan untuk grafik ringkas
        $tahun = $this->input->get('tahun') ?? date('Y');
        $bulanLabels = [];
        $bulanReward = [];
        $bulanPelanggaran = [];
        $bulanIzin = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulanLabels[] = date('M', mktime(0,0,0,$i,1));
            $bulanReward[] = $this->Siswa_model->count_reward_user_month($user_id, $tahun, $i);
            $bulanPelanggaran[] = $this->Siswa_model->count_pelanggaran_user_month($user_id, $tahun, $i);
            $bulanIzin[] = $this->Siswa_model->count_izin_user_month($user_id, $tahun, $i);
        }
        $data['bulan_labels']       = $bulanLabels;
        $data['bulan_reward']       = $bulanReward;
        $data['bulan_pelanggaran']  = $bulanPelanggaran;
        $data['bulan_izin']         = $bulanIzin;
        $data['tahun']              = $tahun;
        $data['user']               = $user_id;
        $data['username']           = $username;

        // print_r($data['guru']);

        $this->load->view('head', $data);
        $this->load->view('profile', $data);
        $this->load->view('footer', $data);
    }

    // Halaman laporan untuk siswa login: filter periode + daftar detail
    public function laporan_saya() {
        $user_id  = $this->session->userdata('user_id');
        $username = $this->session->userdata('username');
        if (!$user_id) { redirect('auth'); }

        $start = $this->input->get('start');
        $end   = $this->input->get('end');

        // Default: tahun berjalan
        if (empty($start) && empty($end)) {
            $y = date('Y');
            $start = $y.'-01-01';
            $end   = $y.'-12-31';
        }

        $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
        if ($data['siswa']) {
            $data['reward_rows'] = $this->Siswa_model->get_reward_by_user_range($user_id, $start, $end)->result();
            $data['pelanggaran_rows'] = $this->Siswa_model->get_pelanggaran_by_user_range($user_id, $start, $end)->result();
            $data['izin_rows'] = $this->Siswa_model->get_izin_by_user_range($user_id, $start, $end)->result();
        } else {
            $data['reward_rows'] = [];
            $data['pelanggaran_rows'] = [];
            $data['izin_rows'] = [];
        }
        $data['start'] = $start; 
        $data['end'] = $end;

        $this->load->view('head', $data);
        $this->load->view('laporan_saya', $data);
        $this->load->view('footer', $data);
    }

    function detail_reward($username) {
        try {
            $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
            if ($data['siswa']) {
                $data['reward'] = $this->Siswa_model->get_reward_by_user_username($username)->result();
            } else {
                $data['reward'] = [];
            }

            $this->load->view('head', $data);
            $this->load->view('detail_reward', $data);
            $this->load->view('footer', $data);
        } catch (Exception $e) {
            log_message('error', 'Error in detail_reward: ' . $e->getMessage());
            show_error('Terjadi kesalahan saat memuat data reward');
        }
    }
    
    function detail_pelanggaran($username) {
        try {
            $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
            if ($data['siswa']) {
                $data['pelanggaran'] = $this->Siswa_model->get_pelanggaran_by_user_username($username)->result();
            } else {
                $data['pelanggaran'] = [];
            }

            $this->load->view('head', $data);
            $this->load->view('detail_pelanggaran', $data);
            $this->load->view('footer', $data);
        } catch (Exception $e) {
            log_message('error', 'Error in detail_pelanggaran: ' . $e->getMessage());
            show_error('Terjadi kesalahan saat memuat data pelanggaran');
        }
    }
    
    function detail_absen($username) {
        try {
            $bulan = $this->input->get('bulan') ?? date('m');
            $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
            if ($data['siswa']) {
                $data['absen'] = $this->Siswa_model->get_absen_by_user_username($username, $bulan)->result();
            } else {
                $data['absen'] = [];
            }
            
            $this->load->view('head', $data);
            $this->load->view('detail_absen', $data);
            $this->load->view('footer', $data);
        } catch (Exception $e) {
            log_message('error', 'Error in detail_absen: ' . $e->getMessage());
            show_error('Terjadi kesalahan saat memuat data absen');
        }
    }

    public function nilai_siswa() {
        // Ambil data user dari session, misal user_id
        $username    = $this->session->userdata('username');
        $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
        if ($data['siswa']) {
            $data['nilai'] = $this->Nilai_model->get_nilai_by_user($username)->row_array();
        } else {
            $data['nilai'] = [];
        }

        $data['mapel'] = [
            "Pendidikan Agama" => ["pai_1", "pai_2"],
            "PPKn" => ["ppkn_1", "ppkn_2"],
            "B. Indonesia" => ["indo_1", "indo_2"],
            "Matematika" => ["mat_1", "mat_2"],
            "B. Inggris" => ["ing_1", "ing_2"],
            "Sejarah Indonesia" => ["sji_1", "sji_2"],
            "PKWU" => ["pkwu_1", "pkwu_2"],
            "PJOK" => ["pjok_1", "pjok_2"],
            "Informatika" => ["inf_1", "inf_2"],
            "Seni Budaya" => ["seni_1", "seni_2"],
            "Bahasa Sunda" => ["sun_1", "sun_2"],
            "Matematika Minat" => ["mam_1", "mam_2"],
            "Biologi" => ["bio_1", "bio_2"],
            "Sosiologi" => ["sos_1", "sos_2"]
        ];

       

        $this->load->view('head');
        $this->load->view('raport_cetak', $data);
        $this->load->view('footer');
    }

    // Halaman edit profil siswa
    public function edit_profil() {
        $username = $this->session->userdata('username');
        $level = $this->session->userdata('level');
        
        if (!$username || $level !== 'siswa') {
            redirect('auth');
        }

        $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
        if (!$data['siswa']) {
            show_error('Data siswa tidak ditemukan');
        }

        $this->load->view('head', $data);
        $this->load->view('edit_profil', $data);
        $this->load->view('footer', $data);
    }

    // Proses update profil siswa
    public function update_profil() {
        $username = $this->session->userdata('username');
        $level = $this->session->userdata('level');
        
        if (!$username || $level !== 'siswa') {
            redirect('auth');
        }

        // Load library form validation
        $this->load->library('form_validation');
        
        // Set rules validasi
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required|trim');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required|trim');
        $this->form_validation->set_rules('alamat_lengkap', 'Alamat', 'required|trim|min_length[10]');
        $this->form_validation->set_rules('nama_ayah', 'Nama Ayah Kandung', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('nama_ibu', 'Nama Ibu Kandung', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('agama', 'Agama', 'required|trim|in_list[Islam,Katolik,Protestan,Hindu,Budha]');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required|trim|in_list[l,p]');
        
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembali ke form edit
            $this->edit_profil();
        } else {
            // Data yang diizinkan untuk diupdate
            $update_data = array(
                'nama' => $this->input->post('nama'),
                'tempat_lahir' => $this->input->post('tempat_lahir'),
                'tgl_lahir' => $this->input->post('tgl_lahir'),
                'alamat_lengkap' => $this->input->post('alamat_lengkap'),
                'nama_ayah' => $this->input->post('nama_ayah'),
                'nama_ibu' => $this->input->post('nama_ibu'),
                'agama' => $this->input->post('agama'),
                'jenis_kelamin' => $this->input->post('jenis_kelamin')
            );

            // Hapus data kosong
            $update_data = array_filter($update_data, function($value) {
                return $value !== '' && $value !== null;
            });

            // Update data
            $result = $this->Siswa_model->update_siswa_profile($username, $update_data);
            
            if ($result) {
                $this->session->set_flashdata('success_profile', 'Profil berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error_profile', 'Gagal memperbarui profil!');
            }
            
            redirect('profile/edit_profil');
        }
    }


    
}
