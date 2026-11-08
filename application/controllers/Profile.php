<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller
{
    public function __construct()
    {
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
        $this->load->model('Emoney_model');
        $this->load->library('session');
    }

    public function index()
    {
        // Ambil data user dari session, misal user_id
        $user_id = $this->session->userdata('user_id');
        $username = $this->session->userdata('username');
        // print_r($user_id);
        // print_r($username);
        // Cek apakah user_id ada
        if (!$user_id) {
            redirect('auth'); // Redirect ke halaman login jika tidak ada user_id
        }

        $data['is_guru'] = $this->session->userdata('level') == 'guru';
        $data['is_siswa'] = $this->session->userdata('level') == 'siswa';
        $data['guru'] = $this->Guru_model->get_guru_by_nip($username);
        $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
        $data['reward'] = $this->Siswa_model->get_reward_by_user($user_id)->num_rows();
        $data['pelanggaran'] = $this->Siswa_model->get_pelanggaran_by_user($user_id)->num_rows();
        $data['absen'] = $this->Siswa_model->get_izin_by_user_username($username)->num_rows();

        // Get saldo emoney untuk siswa
        if ($data['is_siswa'] && !empty($data['siswa'])) {
            $saldo_data = $this->Emoney_model->get_saldo($data['siswa']['nim']);
            $data['saldo_emoney'] = (float) $saldo_data->saldo;
            $data['riwayat_emoney'] = $this->Emoney_model->get_riwayat_transaksi($data['siswa']['nim'], 10)->result();
        } else {
            $data['saldo_emoney'] = 0;
            $data['riwayat_emoney'] = array();
        }

        // Rekap per bulan untuk grafik ringkas
        $tahun = $this->input->get('tahun') ?? date('Y');
        $bulanLabels = [];
        $bulanReward = [];
        $bulanPelanggaran = [];
        $bulanIzin = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulanLabels[] = date('M', mktime(0, 0, 0, $i, 1));
            $bulanReward[] = $this->Siswa_model->count_reward_user_month($user_id, $tahun, $i);
            $bulanPelanggaran[] = $this->Siswa_model->count_pelanggaran_user_month($user_id, $tahun, $i);
            $bulanIzin[] = $this->Siswa_model->count_izin_user_month($user_id, $tahun, $i);
        }
        $data['bulan_labels'] = $bulanLabels;
        $data['bulan_reward'] = $bulanReward;
        $data['bulan_pelanggaran'] = $bulanPelanggaran;
        $data['bulan_izin'] = $bulanIzin;
        $data['tahun'] = $tahun;
        $data['user'] = $user_id;
        $data['username'] = $username;

        // print_r($data['guru']);

        $this->load->view('head', $data);
        $this->load->view('profile', $data);
        $this->load->view('footer', $data);
    }

    // Halaman laporan untuk siswa login: filter periode + daftar detail
    public function laporan_saya()
    {
        $user_id = $this->session->userdata('user_id');
        $username = $this->session->userdata('username');
        if (!$user_id) {
            redirect('auth');
        }

        $start = $this->input->get('start');
        $end = $this->input->get('end');

        // Default: tahun berjalan
        if (empty($start) && empty($end)) {
            $y = date('Y');
            $start = $y . '-01-01';
            $end = $y . '-12-31';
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

    function detail_reward($username)
    {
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

    function detail_pelanggaran($username)
    {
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

    function detail_absen($username)
    {
        try {
            $bulan = $this->input->get('bulan') ?? date('m');
            $start_date = $this->input->get('start_date');
            $end_date = $this->input->get('end_date');

            $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
            if ($data['siswa']) {
                // Jika ada start_date dan end_date, gunakan range tanggal
                if ($start_date && $end_date) {
                    $data['absen'] = $this->Siswa_model->get_absen_by_user_username_range($username, $start_date, $end_date)->result();
                    $data['periode'] = 'custom';
                    $data['start_date'] = $start_date;
                    $data['end_date'] = $end_date;
                } else {
                    // Gunakan filter bulan seperti sebelumnya
                    $data['absen'] = $this->Siswa_model->get_absen_by_user_username($username, $bulan)->result();
                    $data['periode'] = 'bulan';
                    $data['bulan_aktif'] = $bulan;
                    $data['nama_bulan'] = date('F Y', mktime(0, 0, 0, $bulan, 1, date('Y')));
                }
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

    public function nilai_siswa($username = null)
    {
        // Jika tidak ada parameter username, ambil dari session
        if ($username === null) {
            $username = $this->session->userdata('username');
        }
        
        $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
        if ($data['siswa']) {
            $data['nilai'] = $this->Nilai_model->get_nilai_by_user($username)->row_array();
        } else {
            $data['nilai'] = [];
        }

        $data['mapel_list'] = [
            'pai' => 'Pendidikan Agama Islam',
            'ppkn' => 'PPKn',
            'indo' => 'Bahasa Indonesia',
            'mat' => 'Matematika',
            'ing' => 'Bahasa Inggris',
            'sji' => 'Sejarah Indonesia',
            'pkwu' => 'PKWU',
            'pjok' => 'PJOK',
            'inf' => 'Informatika',
            'seni' => 'Seni Budaya',
            'sun' => 'Bahasa Sunda',
            'mam' => 'Matematika (Minat)',
            'bio' => 'Biologi',
            'sos' => 'Sosiologi',
            'kim' => 'Kimia',
            'inglm' => 'Inggris (Lintas Minat)',
            'indl' => 'Indo Lintas Minat',
            'jer' => 'Bahasa Jerman',
            'sejm' => 'Sejarah (Minat)',
            'fis' => 'Fisika',
            'eko' => 'Ekonomi',
            'geo' => 'Geografi'
        ];

        $this->load->view('head', $data);
        $this->load->view('nilai_siswa_v2', $data);
        $this->load->view('footer');
    }

    // Cetak kartu siswa untuk siswa yang sedang login
    public function kartu_siswa()
    {
        $username = $this->session->userdata('username');
        $level = $this->session->userdata('level');

        if (!$username || $level !== 'siswa') {
            redirect('auth');
        }

        $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
        if (!$data['siswa']) {
            show_error('Data siswa tidak ditemukan');
        }

        // Load view khusus untuk cetak kartu
        $this->load->view('cetak_kartu_individual', $data);
    }

    // Halaman edit profil siswa
    public function edit_profil()
    {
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

    public function cetak_kartu($nim = null)
    {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Sekolah_model');

        // Get school data
        $sekolah_result = $this->Sekolah_model->get_sekolah_data();
        $sekolah_data = $sekolah_result->num_rows() > 0 ? $sekolah_result->row_array() : $this->Sekolah_model->get_sekolah_data_default();

        if ($nim) {
            // Cetak kartu individual
            $siswa_data = $this->Pelanggaran_model->get_siswa($nim)->row();
            if (!$siswa_data) {
                show_404();
            }

            $data = array(
                'siswa' => array($siswa_data), // Wrap in array for foreach loop
                'sekolah' => $sekolah_data
            );
        } else {
            // Cetak kartu berdasarkan filter
            $rombel_filter = $this->input->get('rombel');
            $search = $this->input->get('search');

            // Ambil semua data siswa
            $all_siswa = $this->Pelanggaran_model->get_all_siswa()->result();

            // Filter data berdasarkan parameter
            $filtered_siswa = array();
            foreach ($all_siswa as $siswa) {
                $include = true;

                // Filter berdasarkan rombel
                if ($rombel_filter && $siswa->rombel_id != $rombel_filter) {
                    $include = false;
                }

                // Filter berdasarkan pencarian
                if ($search && $include) {
                    $search_lower = strtolower($search);
                    $nama_lower = strtolower($siswa->nama);
                    $nim = $siswa->nim;

                    if (strpos($nama_lower, $search_lower) === false && strpos($nim, $search) === false) {
                        $include = false;
                    }
                }

                if ($include) {
                    $filtered_siswa[] = $siswa;
                }
            }

            // Jika tidak ada filter, tampilkan semua siswa
            if (empty($rombel_filter) && empty($search)) {
                $filtered_siswa = $all_siswa;
            }

            // Validasi jika tidak ada siswa yang ditemukan
            if (empty($filtered_siswa)) {
                $data = array(
                    'siswa' => array(),
                    'sekolah' => $sekolah_data
                );
            } else {
                $data = array(
                    'siswa' => $filtered_siswa,
                    'sekolah' => $sekolah_data
                );
            }
        }

        // Log untuk debugging
        // log_message('info', 'Cetak kartu - Jumlah siswa: ' . count($data['siswa']) . ' - Filter: rombel=' . $this->input->get('rombel') . ', search=' . $this->input->get('search') . ' - Total semua siswa: ' . count($all_siswa));

        $this->load->view('cetak_kartu', $data);
    }

    // Method khusus untuk data Juli 2025 - Sekarang
    public function detail_absen_juli_2025($username)
    {
        try {
            $start_date = '2025-07-01';
            $end_date = date('Y-m-d');

            $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
            if ($data['siswa']) {
                $data['absen'] = $this->Siswa_model->get_absen_by_user_username_range($username, $start_date, $end_date)->result();
                $data['periode'] = 'custom';
                $data['start_date'] = $start_date;
                $data['end_date'] = $end_date;
            } else {
                $data['absen'] = [];
            }

            $this->load->view('head', $data);
            $this->load->view('detail_absen', $data);
            $this->load->view('footer', $data);
        } catch (Exception $e) {
            log_message('error', 'Error in detail_absen_juli_2025: ' . $e->getMessage());
            show_error('Terjadi kesalahan saat memuat data absen');
        }
    }

    public function update_foto_guru()
    {
        $username = $this->session->userdata('username');
        $level = $this->session->userdata('level');

        if (!$username || $level !== 'guru') {
            redirect('auth');
        }

        if (empty($_FILES['foto']['name'])) {
            $this->session->set_flashdata('error_profile', 'Pilih foto terlebih dahulu.');
            redirect('profile');
        }

        $config['upload_path'] = './assets/foto_guru/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size'] = 2048;
        $config['file_name'] = 'guru_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $username) . '_' . time();

        $this->load->library('upload', $config);

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        if (!$this->upload->do_upload('foto')) {
            $this->session->set_flashdata('error_profile', strip_tags($this->upload->display_errors('', '')));
            redirect('profile');
        }

        $upload_data = $this->upload->data();
        $new_foto = $upload_data['file_name'];

        $guru = $this->Guru_model->get_guru_by_nip($username);
        if (!empty($guru['foto']) && $guru['foto'] !== 'default.jpg' && $guru['foto'] !== 'default.png') {
            $old_path = FCPATH . 'assets/foto_guru/' . $guru['foto'];
            if (file_exists($old_path)) {
                @unlink($old_path);
            }
        }

        $result = $this->Guru_model->update_guru_profile($username, ['foto' => $new_foto]);
        if (!$result) {
            $this->session->set_flashdata('error_profile', 'Gagal menyimpan foto profil guru.');
            $uploaded_path = FCPATH . 'assets/foto_guru/' . $new_foto;
            if (file_exists($uploaded_path)) {
                @unlink($uploaded_path);
            }
            redirect('profile');
        }

        $this->session->set_flashdata('success_profile', 'Foto profil berhasil diperbarui.');
        redirect('profile');
    }

    // Proses update profil siswa
    public function update_profil()
    {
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
            $update_data = array_filter($update_data, function ($value) {
                return $value !== '' && $value !== null;
            });

            // Cek jika ada file gambar yang diupload
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './assets/foto_siswa/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = 'profil_' . $username . '_' . time(); // Unique filename

                $this->load->library('upload', $config);

                // Buat folder jika belum ada
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $update_data['foto'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error_profile', $this->upload->display_errors());
                    redirect('profile/edit_profil');
                }
            }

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
