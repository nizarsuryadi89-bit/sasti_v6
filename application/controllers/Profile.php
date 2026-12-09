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
            $bulan = $this->input->get('bulan');
            $start_date = $this->input->get('start_date');
            $end_date = $this->input->get('end_date');

            $data['siswa'] = $this->Siswa_model->get_siswa_by_user($username);
            if ($data['siswa']) {
                // Jika ada start_date dan end_date, gunakan range tanggal
                if ($start_date && $end_date) {
                    $data['absen'] = $this->Siswa_model->get_absen_by_user_username_range($username, $start_date, $end_date)->result();
                    $data['absen_ppp'] = $this->_get_absen_ppp($username, null, $start_date, $end_date);
                    $data['periode'] = 'custom';
                    $data['start_date'] = $start_date;
                    $data['end_date'] = $end_date;
                } elseif (!empty($bulan)) {
                    // Gunakan filter bulan jika dipilih
                    $data['absen'] = $this->Siswa_model->get_absen_by_user_username($username, $bulan)->result();
                    $data['absen_ppp'] = $this->_get_absen_ppp($username, $bulan, null, null);
                    $data['periode'] = 'bulan';
                    $data['bulan_aktif'] = $bulan;
                    $data['nama_bulan'] = date('F Y', mktime(0, 0, 0, (int) $bulan, 1, date('Y')));
                } else {
                    // Default / Semua Riwayat: tampilkan seluruh data absensi & PPP siswa
                    $data['absen'] = $this->Siswa_model->get_absen_by_user_username($username, null)->result();
                    $data['absen_ppp'] = $this->_get_absen_ppp($username, null, null, null);
                    $data['periode'] = 'semua';
                }
            } else {
                $data['absen'] = [];
                $data['absen_ppp'] = [];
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

        if ($this->input->get('nomenu') == '1') {
            $this->load->view('nilai_siswa_ringkas', $data);
            return;
        }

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
                $data['absen_ppp'] = $this->_get_absen_ppp($username, null, $start_date, $end_date);
                $data['periode'] = 'custom';
                $data['start_date'] = $start_date;
                $data['end_date'] = $end_date;
            } else {
                $data['absen'] = [];
                $data['absen_ppp'] = [];
            }

            $this->load->view('head', $data);
            $this->load->view('detail_absen', $data);
            $this->load->view('footer', $data);
        } catch (Exception $e) {
            log_message('error', 'Error in detail_absen_juli_2025: ' . $e->getMessage());
            show_error('Terjadi kesalahan saat memuat data absen');
        }
    }

    private function _get_absen_ppp($nim, $bulan = null, $start_date = null, $end_date = null)
    {
        if (!$this->db->table_exists('tbl_absensi_ppp')) {
            return [];
        }

        $this->db->select('ap.*, g.guru_namalengkap as pendamping');
        $this->db->from('tbl_absensi_ppp ap');
        if ($this->db->table_exists('tbl_jadwal') && $this->db->table_exists('tbl_guru')) {
            $this->db->join('tbl_jadwal j', 'j.id = ap.jadwal_id', 'left');
            $this->db->join('tbl_guru g', 'g.guru_id = j.guru_id', 'left');
        }
        $this->db->where('ap.siswa_nim', $nim);
        $this->db->where_not_in('UPPER(ap.status)', ['H', 'HADIR']);

        if ($start_date && $end_date) {
            $this->db->where('ap.tanggal >=', $start_date);
            $this->db->where('ap.tanggal <=', $end_date);
        } elseif (!empty($bulan)) {
            $this->db->where('MONTH(ap.tanggal)', (int) $bulan);
            $this->db->where('YEAR(ap.tanggal)', (int) date('Y'));
        }

        $this->db->order_by('ap.tanggal', 'DESC');
        return $this->db->get()->result();
    }

    public function update_foto_guru()
    {
        $username = $this->session->userdata('username');
        if (!$username) {
            redirect('auth');
            return;
        }

        $this->load->model('Guru_model');
        $guru = $this->Guru_model->get_guru_by_nip($username);
        if (!$guru) {
            $this->session->set_flashdata('error_profile', 'Data akun guru tidak ditemukan.');
            redirect('profile');
            return;
        }

        if (empty($_FILES['foto']['name'])) {
            $this->session->set_flashdata('error_profile', 'Pilih foto terlebih dahulu.');
            redirect('profile');
            return;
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
            return;
        }

        $upload_data = $this->upload->data();
        $new_foto = $upload_data['file_name'];

        $result = $this->Guru_model->update_guru_profile($username, ['foto' => $new_foto]);
        if (!$result) {
            $this->session->set_flashdata('error_profile', 'Gagal menyimpan foto profil guru.');
            $uploaded_path = FCPATH . 'assets/foto_guru/' . $new_foto;
            if (file_exists($uploaded_path)) {
                @unlink($uploaded_path);
            }
            redirect('profile');
            return;
        }

        // Keep the existing photo until the database has successfully switched to the new one.
        if (!empty($guru['foto']) && $guru['foto'] !== 'default.jpg' && $guru['foto'] !== 'default.png') {
            $old_path = FCPATH . 'assets/foto_guru/' . $guru['foto'];
            if (file_exists($old_path)) {
                @unlink($old_path);
            }
        }

        $this->session->set_flashdata('success_profile', 'Foto profil berhasil diperbarui.');
        redirect('profile');
    }

    /**
     * Memperbarui informasi pribadi guru secara mandiri
     */
    public function update_info_guru()
    {
        $username = $this->session->userdata('username');
        if (!$username) {
            redirect('auth');
            return;
        }

        $this->load->model('Guru_model');
        $guru = $this->Guru_model->get_guru_by_nip($username);
        if (!$guru) {
            $this->session->set_flashdata('error_profile', 'Data profil guru tidak ditemukan.');
            redirect('profile');
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('guru_namalengkap', 'Nama Lengkap', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('guru_nohp', 'Nomor WhatsApp / HP', 'trim');
        $this->form_validation->set_rules('guru_email', 'Email', 'trim|valid_email');
        $this->form_validation->set_rules('guru_jk', 'Jenis Kelamin', 'required|trim');
        $this->form_validation->set_rules('guru_mapel', 'Mata Pelajaran', 'trim');
        $this->form_validation->set_rules('guru_tgl_lahir', 'Tanggal Lahir', 'trim');
        $this->form_validation->set_rules('guru_alamat', 'Alamat', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error_profile', strip_tags(validation_errors('', ' ')));
            redirect('profile');
            return;
        }

        $nama_lengkap = trim($this->input->post('guru_namalengkap', TRUE));
        $nohp = trim($this->input->post('guru_nohp', TRUE) ?: '');
        $email = trim($this->input->post('guru_email', TRUE) ?: '');
        $jk = trim($this->input->post('guru_jk', TRUE));
        $mapel = trim($this->input->post('guru_mapel', TRUE) ?: '');
        $tgl_lahir = trim($this->input->post('guru_tgl_lahir', TRUE) ?: '');
        $alamat = trim($this->input->post('guru_alamat', TRUE) ?: '');

        if (!in_array($jk, ['Laki-laki', 'Perempuan'], true)) {
            $this->session->set_flashdata('error_profile', 'Pilih jenis kelamin yang valid.');
            redirect('profile');
            return;
        }

        if ($tgl_lahir !== '') {
            $tanggal_parts = explode('-', $tgl_lahir);
            if (count($tanggal_parts) !== 3 || !checkdate((int) $tanggal_parts[1], (int) $tanggal_parts[2], (int) $tanggal_parts[0])) {
                $this->session->set_flashdata('error_profile', 'Tanggal lahir tidak valid.');
                redirect('profile');
                return;
            }
        }

        $data_update = [
            'guru_namalengkap' => $nama_lengkap,
            'guru_nohp' => $nohp,
            'guru_email' => $email,
            'guru_jk' => $jk,
            'guru_mapel' => $mapel,
            'guru_alamat' => $alamat
        ];

        if (!empty($tgl_lahir) && $tgl_lahir !== '0000-00-00') {
            $data_update['guru_tgl_lahir'] = $tgl_lahir;
        } else {
            $data_update['guru_tgl_lahir'] = null;
        }

        $result = $this->Guru_model->update_guru_profile($username, $data_update);

        if ($result) {
            $this->session->set_userdata('nama', $nama_lengkap);
            $this->session->set_flashdata('success_profile', 'Informasi pribadi guru berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error_profile', 'Gagal memperbarui informasi pribadi guru.');
        }

        redirect('profile');
    }

    /**
     * API Proxy Wilayah Indonesia (Provinsi, Kota/Kabupaten, Kecamatan, Kelurahan/Desa)
     * Terintegrasi dengan cache lokal assets/data_wilayah/ dan fallback online ke emsifa
     */
    public function get_wilayah()
    {
        $type = $this->input->get('type', TRUE);
        $id = preg_replace('/[^0-9]/', '', $this->input->get('id', TRUE) ?: '');

        $allowed_types = ['provinces', 'regencies', 'districts', 'villages'];
        if (!in_array($type, $allowed_types)) {
            $this->output->set_content_type('application/json')->set_output(json_encode([]));
            return;
        }

        $cache_dir = FCPATH . 'assets/data_wilayah/';
        if (!is_dir($cache_dir)) {
            mkdir($cache_dir, 0777, true);
        }

        $cache_file = '';
        $remote_url = '';
        if ($type === 'provinces') {
            $cache_file = $cache_dir . 'provinces.json';
            $remote_url = 'https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json';
        } elseif ($type === 'regencies' && !empty($id)) {
            if (!is_dir($cache_dir . 'regencies')) mkdir($cache_dir . 'regencies', 0777, true);
            $cache_file = $cache_dir . 'regencies/' . $id . '.json';
            $remote_url = "https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$id}.json";
        } elseif ($type === 'districts' && !empty($id)) {
            if (!is_dir($cache_dir . 'districts')) mkdir($cache_dir . 'districts', 0777, true);
            $cache_file = $cache_dir . 'districts/' . $id . '.json';
            $remote_url = "https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$id}.json";
        } elseif ($type === 'villages' && !empty($id)) {
            if (!is_dir($cache_dir . 'villages')) mkdir($cache_dir . 'villages', 0777, true);
            $cache_file = $cache_dir . 'villages/' . $id . '.json';
            $remote_url = "https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$id}.json";
        }

        // 1. Cek file cache lokal
        if (!empty($cache_file) && file_exists($cache_file)) {
            $content = file_get_contents($cache_file);
            if (!empty($content)) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_header('Cache-Control: public, max-age=86400')
                    ->set_output($content);
                return;
            }
        }

        // 2. Ambil dari remote jika belum tercache
        if (!empty($remote_url)) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $remote_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($http_code === 200 && !empty($response)) {
                if (!empty($cache_file)) {
                    @file_put_contents($cache_file, $response);
                }
                $this->output
                    ->set_content_type('application/json')
                    ->set_header('Cache-Control: public, max-age=86400')
                    ->set_output($response);
                return;
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode([]));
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
