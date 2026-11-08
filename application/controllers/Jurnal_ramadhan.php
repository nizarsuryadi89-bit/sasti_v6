<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Upload $upload
 * @property CI_Image_lib $image_lib
 * @property CI_DB_query_builder $db
 * @property Jurnal_ramadhan_model $Jurnal_ramadhan_model
 * @property Guru_model $Guru_model
 * @property Siswa_model $Siswa_model
 */
class Jurnal_ramadhan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('auth');
        }
        $this->load->model('Jurnal_ramadhan_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
        $this->load->library('upload');
        $this->load->library('image_lib');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        $data['jurnal_list'] = $this->Jurnal_ramadhan_model->get_all($user_id);
        $data['stats'] = $this->Jurnal_ramadhan_model->get_stats($user_id);

        // Grading logic for Dashboard (Accumulated with Attendance)
        $total_isi = isset($data['stats']['total_jurnal']) ? $data['stats']['total_jurnal'] : 0;
        $jumlah_hadir = $this->Jurnal_ramadhan_model->get_kehadiran_siswa($this->session->userdata('username'));
        
        // Jurnal Points
        $pj = 1; // C
        if ($total_isi >= 13) $pj = 3; // A
        elseif ($total_isi >= 5) $pj = 2; // B

        // Luring Points
        $pl = 0;
        if ($jumlah_hadir >= 4) $pl = 3; // A
        elseif ($jumlah_hadir >= 2) $pl = 2; // B
        elseif ($jumlah_hadir >= 1) $pl = 1; // C

        $avg = ($pj + $pl) / 2;
        $grade = 'C';
        if ($avg == 3) $grade = 'A+';
        elseif ($avg >= 2.5) $grade = 'A';
        elseif ($avg >= 1.5) $grade = 'B';
        
        $data['grade'] = $grade;
        $data['jumlah_hadir'] = $jumlah_hadir;
        $data['punishment'] = max(0, 5 - $jumlah_hadir);
        $data['nim'] = $this->session->userdata('username'); // Used for certificate link

        // Scan assets/modul for PDF files
        $modul_path = FCPATH . 'assets/modul';
        $data['modul_files'] = [];
        if (is_dir($modul_path)) {
            $files = scandir($modul_path);
            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) == 'pdf') {
                    $data['modul_files'][] = $file;
                }
            }
        }

        $this->load->view('head');
        $this->load->view('jurnal_ramadhan/index', $data);
        $this->load->view('footer');
    }

    public function tambah()
    {
        $user_id = $this->session->userdata('user_id');
        
        // Ambil daftar tanggal yang sudah diisi untuk referensi siswa
        $data['existing_dates'] = array_column($this->Jurnal_ramadhan_model->get_all($user_id), 'tanggal');
        
        // Scan assets/modul for PDF files (Educational content)
        $modul_path = FCPATH . 'assets/modul';
        $data['modul_files'] = [];
        if (is_dir($modul_path)) {
            $files = scandir($modul_path);
            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) == 'pdf') {
                    $data['modul_files'][] = $file;
                }
            }
        }

        $this->load->view('head');
        $this->load->view('jurnal_ramadhan/form', $data);
        $this->load->view('footer');
    }

    public function simpan()
    {
        $user_id = $this->session->userdata('user_id');
        $tanggal = $this->input->post('tanggal') ?: date('Y-m-d');

        // Validasi Tanggal: Siswa hanya bisa input jurnal per hari yg sama
        $deadline_susulan = '2026-03-12';
        $today = date('Y-m-d');

        // Validasi Tanggal: Jika melewati masa susulan, hanya bisa input hari ini
        if ($today > $deadline_susulan) {
            if ($tanggal !== $today) {
                $this->session->set_flashdata('error', 'Masa pengisian susulan sudah berakhir. Anda hanya dapat mengisi jurnal untuk hari ini!');
                redirect('jurnal_ramadhan/tambah');
            }
        }
        
        // Prevent Future Dating
        if ($tanggal > $today) {
            $this->session->set_flashdata('error', 'Gagal: Tidak dapat mengisi jurnal untuk tanggal di masa depan!');
            redirect('jurnal_ramadhan/tambah');
        }

        // Validasi Unique Date per User
        if ($this->Jurnal_ramadhan_model->check_duplicate($user_id, $tanggal)) {
            $this->session->set_flashdata('error', 'Jurnal untuk tanggal ' . $tanggal . ' sudah ada!');
            redirect('jurnal_ramadhan/tambah');
        }

        // Validasi Nominal Infak (POE IBU) harus kelipatan 1000
        $infak = (int) $this->input->post('infak');
        if ($infak < 0 || ($infak > 0 && $infak % 1000 !== 0)) {
            $this->session->set_flashdata('error', 'Nominal Infak (POE IBU) harus kelipatan Rp 1.000!');
            redirect('jurnal_ramadhan/tambah');
        }

        // Checklist 12 kegiatan + 3 aksi ekologi spesifik
        $data = [
            'user_id' => $user_id,
            'tanggal' => $tanggal,
            'infak' => $this->input->post('infak'),
            'refleksi_cageur' => $this->input->post('refleksi_cageur'),
            'refleksi_bageur' => $this->input->post('refleksi_bageur'),
            'refleksi_bener' => $this->input->post('refleksi_bener'),
            'refleksi_pinter' => $this->input->post('refleksi_pinter'),
            'refleksi_singer' => $this->input->post('refleksi_singer'),
            'link_sosmed' => $this->input->post('link_sosmed'),
            'ekologi_menanam' => $this->input->post('ekologi_menanam') ? 1 : 0,
            'ekologi_bersih_lingkungan' => $this->input->post('ekologi_bersih_lingkungan') ? 1 : 0,
            'ekologi_hemat_energi' => $this->input->post('ekologi_hemat_energi') ? 1 : 0,
        ];

        for ($i = 1; $i <= 12; $i++) {
            $data['kegiatan_' . $i] = $this->input->post('kegiatan_' . $i) ? 1 : 0;
        }

        // Upload Foto Infak
        if (!empty($_FILES['foto_infak']['name'])) {
            $config['upload_path'] = './assets/uploads/jurnal/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|heic|heif';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = 'infak_' . $user_id . '_' . time();

            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_infak')) {
                $upload_data = $this->upload->data();
                $data['foto_infak'] = $upload_data['file_name'];
                $this->_resize_image($upload_data['full_path']);
            } else {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Gagal Upload Foto Infak: ' . $error);
                redirect('jurnal_ramadhan/tambah');
            }
        }

        // Upload Foto Ekologi
        if (!empty($_FILES['foto_ekologi']['name'])) {
            $config['upload_path'] = './assets/uploads/jurnal/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|heic|heif';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = 'ekologi_' . $user_id . '_' . time();

            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_ekologi')) {
                $upload_data = $this->upload->data();
                $data['foto_ekologi'] = $upload_data['file_name'];
                $this->_resize_image($upload_data['full_path']);
            } else {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Gagal Upload Foto Ekologi: ' . $error);
                redirect('jurnal_ramadhan/tambah');
            }
        }

        if ($this->Jurnal_ramadhan_model->insert($data)) {
            $this->session->set_flashdata('success', 'Jurnal Ramadhan berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan jurnal!');
        }

        redirect('jurnal_ramadhan');
    }

    public function statistik()
    {
        $tanggal_start = $this->input->get('start_date');
        $tanggal_end = $this->input->get('end_date');
        $pekan = $this->input->get('pekan');

        // Logic Pekan (Contoh: Ramadhan 2025/2026 estimasi)
        if ($pekan) {
            // Sederhananya, kita asumsikan pekan 1 dimulai dari tanggal tertentu
            // Di sini kita bisa menambahkan mapping pekan ke range tanggal jika diperlukan
        }

        $data['summary'] = $this->Jurnal_ramadhan_model->get_dashboard_stats($tanggal_start, $tanggal_end);
        $class_stats = $this->Jurnal_ramadhan_model->get_class_comparison($tanggal_start, $tanggal_end);

        // Process Participation Percentages and Angkatan Stats
        $angkatan_stats = [];
        foreach ($class_stats as &$c) {
            $c['persen_partisipasi'] = ($c['total_siswa'] > 0) ? ($c['jumlah_mengisi'] / $c['total_siswa']) * 100 : 0;

            // Extract Angkatan (X, XI, XII) from rombel_nama
            $parts = explode(' ', $c['rombel_nama']);
            $angkatan = $parts[0];

            if (!isset($angkatan_stats[$angkatan])) {
                $angkatan_stats[$angkatan] = [
                    'nama' => $angkatan,
                    'total_siswa' => 0,
                    'jumlah_mengisi' => 0,
                    'total_aksi' => 0,
                    'total_infak' => 0
                ];
            }

            $angkatan_stats[$angkatan]['total_siswa'] += $c['total_siswa'];
            $angkatan_stats[$angkatan]['jumlah_mengisi'] += $c['jumlah_mengisi'];
            $angkatan_stats[$angkatan]['total_aksi'] += $c['total_aksi'];
            $angkatan_stats[$angkatan]['total_infak'] += $c['total_infak'];
        }

        // Calculate Angkatan Percentages
        foreach ($angkatan_stats as &$a) {
            $a['persen_partisipasi'] = ($a['total_siswa'] > 0) ? ($a['jumlah_mengisi'] / $a['total_siswa']) * 100 : 0;
        }

        $data['class_stats'] = $class_stats;
        $data['angkatan_stats'] = $angkatan_stats;
        $data['leaderboard'] = $this->Jurnal_ramadhan_model->get_top_contributors();
        // $data['photos'] = $this->Jurnal_ramadhan_model->get_recent_photos($tanggal_start, $tanggal_end); // Digantikan dengan AJAX agar tidak berat

        $data['filter'] = [
            'start_date' => $tanggal_start,
            'end_date' => $tanggal_end,
            'pekan' => $pekan
        ];

        $this->load->view('head');
        $this->load->view('jurnal_ramadhan/statistik', $data);
        $this->load->view('footer');
    }

    private function _resize_image($file_path)
    {
        $config['image_library'] = 'gd2';
        $config['source_image'] = $file_path;
        $config['maintain_ratio'] = TRUE;
        $config['width'] = 1000;
        $config['height'] = 1000;
        $config['quality'] = 70;

        $this->image_lib->initialize($config);
        $this->image_lib->resize();
        $this->image_lib->clear();
    }

    public function detail($id)
    {
        $jurnal = $this->Jurnal_ramadhan_model->get_by_id($id);
        if (!$jurnal || ($jurnal['user_id'] != $this->session->userdata('user_id') && !in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator']))) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan.');
            redirect('jurnal_ramadhan');
        }

        $data['jurnal'] = $jurnal;
        $this->load->view('head');
        $this->load->view('jurnal_ramadhan/detail', $data);
        $this->load->view('footer');
    }

    /**
     * Teacher Level: Recap Dashboard
     */
    public function rekap()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');

        $data['is_admin'] = ($level == 'administrator' || $level == 'operator');
        $data['rombel_list'] = [];
        $data['selected_rombel'] = $this->input->get('rombel_id');
        $data['selected_status'] = $this->input->get('status_isi');
        $data['start_date'] = $this->input->get('start_date');
        $data['end_date'] = $this->input->get('end_date');

        if ($data['is_admin']) {
            $data['rombel_list'] = $this->Guru_model->rombel_aktif()->result_array();
        } else {
            // Find Guru ID from Username
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            if ($guru) {
                // Get Rombel where this Guru is Wali Kelas for ACTIVE year
                $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
                $this->db->where('tbl_rombel.walikelas_id', $guru['guru_id']);
                $this->db->where('tbl_tahunajaran.status', 'Aktif');
                $data['rombel_list'] = $this->db->get('tbl_rombel')->result_array();

                if (empty($data['selected_rombel']) && !empty($data['rombel_list'])) {
                    $data['selected_rombel'] = $data['rombel_list'][0]['rombel_id'];
                }
            }
        }

        $data['students'] = [];
        if ($data['selected_rombel'] && $data['selected_rombel'] != 'all') {
            $data['students'] = $this->Jurnal_ramadhan_model->get_rekap_siswa($data['selected_rombel'], $data['selected_status'], $data['start_date'], $data['end_date']);
        } elseif ($data['is_admin']) {
            // Global recap for admins if 'all' is selected or no rombel selected yet
            $data['students'] = $this->Jurnal_ramadhan_model->get_rekap_siswa(null, $data['selected_status'], $data['start_date'], $data['end_date']);
            if (empty($data['selected_rombel'])) {
                $data['selected_rombel'] = 'all';
            }
        }

        $this->load->view('head');
        $this->load->view('jurnal_ramadhan/rekap', $data);
        $this->load->view('footer');
    }

    /**
     * Teacher Level: Daily Recap Grid
     */
    public function rekap_harian()
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');

        $data['is_admin'] = ($level == 'administrator' || $level == 'operator');
        $data['rombel_list'] = [];
        $data['selected_rombel'] = $this->input->get('rombel_id');
        $data['start_date'] = $this->input->get('start_date');
        $data['end_date'] = $this->input->get('end_date');

        if ($data['is_admin']) {
            $data['rombel_list'] = $this->Guru_model->rombel_aktif()->result_array();
        } else {
            // Find Guru ID from Username
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            if ($guru) {
                // Get Rombel where this Guru is Wali Kelas
                $this->db->where('walikelas_id', $guru['guru_id']);
                $data['rombel_list'] = $this->db->get('tbl_rombel')->result_array();

                if (empty($data['selected_rombel']) && !empty($data['rombel_list'])) {
                    $data['selected_rombel'] = $data['rombel_list'][0]['rombel_id'];
                }
            }
        }

        $data['rekap'] = ['students' => [], 'dates' => [], 'entries' => []];
        if ($data['selected_rombel']) {
            $data['rekap'] = $this->Jurnal_ramadhan_model->get_rekap_harian($data['selected_rombel'], $data['start_date'], $data['end_date']);
        }

        $this->load->view('head');
        $this->load->view('jurnal_ramadhan/rekap_harian', $data);
        $this->load->view('footer');
    }

    /**
     * Teacher Level: Specific Student Review
     */
    public function rekap_siswa($nim)
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $this->load->model('Siswa_model');
        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        if (!$siswa) {
            $this->session->set_flashdata('error', 'Siswa tidak ditemukan.');
            redirect('jurnal_ramadhan/rekap');
        }

        // Find user_id from NIM
        $user = $this->db->where('username', $nim)->get('users')->row();
        if (!$user) {
            $this->session->set_flashdata('error', 'User account not found.');
            redirect('jurnal_ramadhan/rekap');
        }

        $data['siswa'] = $siswa;
        $data['jurnals'] = $this->Jurnal_ramadhan_model->get_jurnal_siswa_detailed($user->id);

        $this->load->view('head');
        $this->load->view('jurnal_ramadhan/rekap_siswa', $data);
        $this->load->view('footer');
    }

    public function sertifikat($nim)
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        if (!in_array($level, ['administrator', 'guru', 'operator']) && $username != $nim) {
            redirect('home');
        }

        $this->load->model('Siswa_model');
        $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
        if (!$siswa) {
            $this->session->set_flashdata('error', 'Siswa tidak ditemukan.');
            redirect('jurnal_ramadhan/rekap');
        }

        // Find user_id from NIM
        $user = $this->db->where('username', $nim)->get('users')->row();
        if (!$user) {
            $this->session->set_flashdata('error', 'User account not found.');
            redirect('jurnal_ramadhan/rekap');
        }

        // Get total entries
        $this->db->where('user_id', $user->id);
        $total_isi = $this->db->count_all_results('jurnal_ramadhan_ekologi');

        // Grading logic (Accumulated with Offline Attendance)
        $jumlah_hadir = $this->Jurnal_ramadhan_model->get_kehadiran_siswa($nim);
        
        // Jurnal Points
        $pj = 1; // C
        if ($total_isi >= 13) $pj = 3; // A
        elseif ($total_isi >= 5) $pj = 2; // B

        // Luring Points
        $pl = 0;
        if ($jumlah_hadir >= 4) $pl = 3; // A
        elseif ($jumlah_hadir >= 2) $pl = 2; // B
        elseif ($jumlah_hadir >= 1) $pl = 1; // C

        $avg = ($pj + $pl) / 2;
        $grade = 'C';
        if ($avg == 3) $grade = 'A+';
        elseif ($avg >= 2.5) $grade = 'A';
        elseif ($avg >= 1.5) $grade = 'B';

        $data['siswa'] = $siswa;
        $data['total_isi'] = $total_isi;
        $data['grade'] = $grade;
        $data['tanggal_cetak'] = date('d F Y');

        $this->load->view('jurnal_ramadhan/sertifikat', $data);
    }

    public function sertifikat_masal($rombel_id = null)
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $this->load->model('Siswa_model');

        // Get all students who filled the journal
        // Reuse get_rekap_siswa with status_isi = 'sudah'
        $students = $this->Jurnal_ramadhan_model->get_rekap_siswa($rombel_id, 'sudah');

        if (empty($students)) {
            $this->session->set_flashdata('error', 'Tidak ada data siswa yang telah mengisi jurnal.');
            redirect('jurnal_ramadhan/rekap');
        }

        // Prepare data for each student (Accumulated Grade)
        foreach ($students as &$s) {
            $total_isi = $s['total_isi'];
            $jumlah_hadir = $s['jumlah_hadir'];

            // Jurnal Points
            $pj = 1;
            if ($total_isi >= 13) $pj = 3;
            elseif ($total_isi >= 5) $pj = 2;

            // Luring Points
            $pl = 0;
            if ($jumlah_hadir >= 4) $pl = 3;
            elseif ($jumlah_hadir >= 2) $pl = 2;
            elseif ($jumlah_hadir >= 1) $pl = 1;

            $avg = ($pj + $pl) / 2;
            $grade = 'C';
            if ($avg == 3) $grade = 'A+';
            elseif ($avg >= 2.5) $grade = 'A';
            elseif ($avg >= 1.5) $grade = 'B';
            
            $s['grade'] = $grade;
        }

        $data['students'] = $students;
        $data['tanggal_cetak'] = date('d F Y');

        $this->load->view('jurnal_ramadhan/sertifikat_masal', $data);
    }

    /**
     * AJAX Approval & Grading
     */
    public function update_approval_ajax()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $id = $this->input->post('id');
        $nilai = $this->input->post('nilai');
        $keterangan = $this->input->post('keterangan');
        $is_approved = $this->input->post('is_approved');

        $data = [
            'nilai' => $nilai,
            'keterangan_guru' => $keterangan,
            'is_approved' => $is_approved,
            'approver_id' => $this->session->userdata('user_id'),
            'approval_tanggal' => date('Y-m-d H:i:s')
        ];

        if ($this->Jurnal_ramadhan_model->update_approval($id, $data)) {
            echo json_encode(['status' => true, 'message' => 'Berhasil diperbarui']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal memperbarui']);
        }
    }

    public function update_foto()
    {
        $id = $this->input->post('id');
        $user_id = $this->session->userdata('user_id');

        $jurnal = $this->Jurnal_ramadhan_model->get_by_id($id);
        if (!$jurnal || $jurnal['user_id'] != $user_id) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan.']);
                return;
            }
            $this->session->set_flashdata('error', 'Data tidak ditemukan.');
            redirect('jurnal_ramadhan');
        }

        $update_data = [
            'infak' => $this->input->post('infak'),
            'refleksi_cageur' => $this->input->post('refleksi_cageur')
        ];

        // Validasi Nominal Infak (POE IBU) harus kelipatan 1000
        $infak = (int) $update_data['infak'];
        if ($infak < 0 || ($infak > 0 && $infak % 1000 !== 0)) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['status' => false, 'message' => 'Nominal Infak (POE IBU) harus kelipatan Rp 1.000!']);
                return;
            }
            $this->session->set_flashdata('error', 'Nominal Infak (POE IBU) harus kelipatan Rp 1.000!');
            redirect('jurnal_ramadhan');
        }

        // Upload Foto Infak
        if (!empty($_FILES['foto_infak']['name'])) {
            $config['upload_path'] = './assets/uploads/jurnal/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = 'infak_' . $user_id . '_' . time();

            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_infak')) {
                // Delete old file if exists
                if ($jurnal['foto_infak']) {
                    @unlink('./assets/uploads/jurnal/' . $jurnal['foto_infak']);
                }
                $upload_data = $this->upload->data();
                $update_data['foto_infak'] = $upload_data['file_name'];
                $this->_resize_image($upload_data['full_path']);
            } else {
                $error = $this->upload->display_errors('', '');
                if ($this->input->is_ajax_request()) {
                    echo json_encode(['status' => false, 'message' => 'Gagal Update Foto Infak: ' . $error]);
                    return;
                }
                $this->session->set_flashdata('error', 'Gagal Update Foto Infak: ' . $error);
                redirect('jurnal_ramadhan');
            }
        }

        // Upload Foto Ekologi
        if (!empty($_FILES['foto_ekologi']['name'])) {
            $config['upload_path'] = './assets/uploads/jurnal/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 5120; // 5MB
            $config['file_name'] = 'ekologi_' . $user_id . '_' . time();

            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_ekologi')) {
                // Delete old file if exists
                if ($jurnal['foto_ekologi']) {
                    @unlink('./assets/uploads/jurnal/' . $jurnal['foto_ekologi']);
                }
                $upload_data = $this->upload->data();
                $update_data['foto_ekologi'] = $upload_data['file_name'];
                $this->_resize_image($upload_data['full_path']);
            } else {
                $error = $this->upload->display_errors('', '');
                if ($this->input->is_ajax_request()) {
                    echo json_encode(['status' => false, 'message' => 'Gagal Update Foto Ekologi: ' . $error]);
                    return;
                }
                $this->session->set_flashdata('error', 'Gagal Update Foto Ekologi: ' . $error);
                redirect('jurnal_ramadhan');
            }
        }

        if ($this->input->is_ajax_request()) {
            if ($this->Jurnal_ramadhan_model->update_approval($id, $update_data)) {
                echo json_encode(['status' => true, 'message' => 'Berhasil diperbarui']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal memperbarui']);
            }
            return;
        }

        redirect('jurnal_ramadhan');
    }

    public function get_jurnal_siswa_ajax($nim)
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        // Find user_id from NIM
        $user = $this->db->where('username', $nim)->get('users')->row();
        if (!$user) {
            echo json_encode(['status' => false, 'message' => 'User not found']);
            return;
        }

        $jurnals = $this->Jurnal_ramadhan_model->get_jurnal_siswa_detailed($user->id);

        echo json_encode([
            'status' => true,
            'data' => $jurnals
        ]);
    }

    public function approve_bulk_ajax()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $nims = $this->input->post('nims');
        if (empty($nims)) {
            echo json_encode(['status' => false, 'message' => 'Tidak ada siswa yang dipilih']);
            return;
        }

        $data = [
            'nilai' => 100, // Default bulk score
            'is_approved' => 1,
            'approver_id' => $this->session->userdata('user_id'),
            'approval_tanggal' => date('Y-m-d H:i:s'),
            'keterangan_guru' => 'Approved via Bulk System'
        ];

        if ($this->Jurnal_ramadhan_model->bulk_approve_by_nims($nims, $data)) {
            echo json_encode(['status' => true, 'message' => 'Berhasil menyetujui jurnal terpilih']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menyetujui atau tidak ada jurnal pending']);
        }
    }

    public function print_rekap_harian($rombel_id)
    {
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'guru', 'operator'])) {
            redirect('home');
        }

        $tanggal_start = $this->input->get('start_date');
        $tanggal_end = $this->input->get('end_date');

        if ($rombel_id == 'all') {
            $data['rombel'] = ['rombel_nama' => 'Semua Kelas'];
        } else {
            $this->db->where('rombel_id', $rombel_id);
            $data['rombel'] = $this->db->get('tbl_rombel')->row_array();

            if (empty($data['rombel'])) {
                show_404();
            }
        }

        // Ambil data grid seperti di halaman rekap_harian
        $data['rekap'] = $this->Jurnal_ramadhan_model->get_rekap_harian($rombel_id, $tanggal_start, $tanggal_end);
        $data['start_date'] = $tanggal_start;
        $data['end_date'] = $tanggal_end;

        // Ambil data wali kelas jika rombel tertentu dipilih
        $data['walikelas'] = null;
        if ($rombel_id != 'all' && !empty($data['rombel']['walikelas_id'])) {
            $this->db->where('guru_id', $data['rombel']['walikelas_id']);
            $data['walikelas'] = $this->db->get('tbl_guru')->row_array();
        }

        $this->load->view('jurnal_ramadhan/print_rekap_harian', $data);
    }

    public function print_rekap_global()
    {
        if ($this->session->userdata('level') != 'administrator' && $this->session->userdata('level') != 'operator') {
            redirect('home');
        }

        $tanggal_start = $this->input->get('start_date');
        $tanggal_end = $this->input->get('end_date');

        $data['summary'] = $this->Jurnal_ramadhan_model->get_class_comparison($tanggal_start, $tanggal_end);
        $data['stats'] = $this->Jurnal_ramadhan_model->get_participation_stats('all');
        $data['filter'] = [
            'start_date' => $tanggal_start,
            'end_date' => $tanggal_end
        ];

        $this->load->view('jurnal_ramadhan/print_rekap_global', $data);
    }
    public function delete_ajax($id)
    {
        if ($this->session->userdata('level') != 'administrator') {
            echo json_encode(['status' => false, 'message' => 'Hanya Administrator yang dapat menghapus data.']);
            return;
        }

        if ($this->Jurnal_ramadhan_model->delete_entry($id)) {
            echo json_encode(['status' => true, 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus data.']);
        }
    }

    public function get_gallery_ajax()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $rombel_id = $this->input->get('rombel_id');
        $photos = $this->Jurnal_ramadhan_model->get_recent_photos($tanggal, $tanggal, $rombel_id);

        $html = '';

        if (empty($photos)) {
            $html .= '<div class="text-center py-5">
                        <i class="bi bi-camera-fill text-muted display-1 opacity-25"></i>
                        <p class="text-muted fw-bold mt-3">Belum ada foto kegiatan pada tanggal ' . date('d/m/Y', strtotime($tanggal)) . '.</p>
                      </div>';
        } else {
            $html .= '<div class="row g-3">';
            $remote_base = 'https://siaga.sman4-tsm.sch.id/assets/uploads/jurnal/';
            foreach ($photos as $p) {
                if ($p['foto_infak']) {
                    $fn = $p['foto_infak'];
                    $url = file_exists(FCPATH . 'assets/uploads/jurnal/' . $fn) ? base_url('assets/uploads/jurnal/' . $fn) : $remote_base . $fn;
                    $fallback = $remote_base . $fn;
                    $title = 'Infak Poe Ibu - ' . htmlspecialchars($p['nama']) . ' (' . htmlspecialchars($p['rombel_nama']) . ')';
                    $nama = htmlspecialchars($p['nama']);
                    $rombel = htmlspecialchars($p['rombel_nama']);
                    $html .= '<div class="col-6 col-md-3 col-lg-2">
                                <div class="collage-item" onclick="viewPhoto(\'' . $url . '\', \'' . addslashes($title) . '\')">
                                    <img src="' . $url . '" loading="lazy" onerror="if(this.src!=\'' . $fallback . '\'){this.src=\'' . $fallback . '\';}">
                                    <div class="collage-overlay">
                                        <p class="extra-small fw-bold mb-0">' . $nama . '</p>
                                        <small class="extra-small opacity-75">Infak &bull; ' . $rombel . '</small>
                                    </div>
                                </div>
                              </div>';
                }
                if ($p['foto_ekologi']) {
                    $fn = $p['foto_ekologi'];
                    $url = file_exists(FCPATH . 'assets/uploads/jurnal/' . $fn) ? base_url('assets/uploads/jurnal/' . $fn) : $remote_base . $fn;
                    $fallback = $remote_base . $fn;
                    $title = 'Aksi Ekologi - ' . htmlspecialchars($p['nama']) . ' (' . htmlspecialchars($p['rombel_nama']) . ')';
                    $nama = htmlspecialchars($p['nama']);
                    $rombel = htmlspecialchars($p['rombel_nama']);
                    $html .= '<div class="col-6 col-md-3 col-lg-2">
                                <div class="collage-item" onclick="viewPhoto(\'' . $url . '\', \'' . addslashes($title) . '\')">
                                    <img src="' . $url . '" loading="lazy" onerror="if(this.src!=\'' . $fallback . '\'){this.src=\'' . $fallback . '\';}">
                                    <div class="collage-overlay">
                                        <p class="extra-small fw-bold mb-0">' . $nama . '</p>
                                        <small class="extra-small opacity-75">Ekologi &bull; ' . $rombel . '</small>
                                    </div>
                                </div>
                              </div>';
                }
            }
            $html .= '</div>';
        }

        echo json_encode(['status' => true, 'html' => $html]);
    }
    public function get_kehadiran_ajax($nim)
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $jumlah_hadir = $this->Jurnal_ramadhan_model->get_kehadiran_siswa($nim);
        echo json_encode(['status' => true, 'jumlah_hadir' => $jumlah_hadir]);
    }

    public function save_kehadiran_ajax()
    {
        if (!in_array($this->session->userdata('level'), ['administrator', 'guru', 'operator'])) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $nim = $this->input->post('nim');
        $jumlah_hadir = (int)$this->input->post('jumlah_hadir');

        if (empty($nim)) {
            echo json_encode(['status' => false, 'message' => 'NIM tidak ditemukan!']);
            return;
        }

        $result = $this->Jurnal_ramadhan_model->update_kehadiran($nim, $jumlah_hadir);
        if ($result) {
            echo json_encode(['status' => true, 'message' => 'Kehadiran berhasil diupdate']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal mengupdate data']);
        }
    }


}
