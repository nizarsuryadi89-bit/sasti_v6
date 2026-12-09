<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property CI_Upload $upload
 * @property Pelanggaran_model $Pelanggaran_model
 * @property Reward_model $Reward_model
 * @property Siswa_model $Siswa_model
 * @property Sekolah_model $Sekolah_model
 */
class Reward extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }
		date_default_timezone_set('Asia/Jakarta'); // Set timezone to Jakarta
        $this->load->helper('wa');
	}

	public function index()
	{
		$user_id = $this->session->userdata('user_id');
		$this->load->model('Pelanggaran_model');

		$data = array(
			'reward' => $this->Pelanggaran_model->get_all_reward()->result(),
			'user' 	=> $user_id,
		);

		$this->load->view('head', $data);
		$this->load->view('reward', $data);
		$this->load->view('footer', $data);
	}

    public function input_reward() {
        $this->load->model('Pelanggaran_model');
        $data['siswa'] = $this->Pelanggaran_model->get_all_siswa()->result();
        $this->load->view('head', $data);
        $this->load->view('input_reward', $data);
        $this->load->view('footer', $data);
    }

    public function pilih_reward() {
        $siswa_ids = $this->input->post('siswa_id'); // Now an array
        if (empty($siswa_ids)) {
            $this->session->set_flashdata('error', 'Siswa belum dipilih.');
            redirect('reward/input_reward');
            return;
        }

        // Pastikan formatnya array
        if (!is_array($siswa_ids)) {
            $siswa_ids = [$siswa_ids];
        }

        $this->load->model('Pelanggaran_model');
        $this->load->model('Reward_model');
        
        $siswa_list = $this->Pelanggaran_model->get_siswa_by_nim($siswa_ids);
        if (empty($siswa_list)) {
            $this->session->set_flashdata('error', 'Data siswa tidak ditemukan.');
            redirect('reward/input_reward');
            return;
        }

        $data['siswa_list'] = $siswa_list;
        $data['siswa_ids_json'] = json_encode($siswa_ids);
        $data['reward_types'] = $this->Reward_model->get_all_reward()->result();
        
        $this->load->view('head', $data);
        $this->load->view('pilih_reward', $data);
        $this->load->view('footer');
    }

    public function simpan_reward() {
        $siswa_ids = $this->input->post('siswa_id'); // Array of IDs
        $reward_ids = $this->input->post('reward_ids'); // Array of IDs
        $reward_tgl = $this->input->post('reward_tgl');
        $keterangan = $this->input->post('keterangan');
        $guru_nip = $this->session->userdata('username');
        
        if (empty($siswa_ids) || empty($reward_ids) || !$reward_tgl) {
            $this->session->set_flashdata('error', 'Data tidak lengkap. Silakan pilih minimal satu reward.');
            redirect('reward/input_reward');
            return;
        }

        // Pastikan format array
        if (!is_array($siswa_ids)) {
            $siswa_ids = [$siswa_ids];
        }

        $this->load->model('Reward_model');
        $total_success_count = 0;

        // Start Transaction
        $this->db->trans_start();

        foreach ($siswa_ids as $siswa_id) {
            $total_points = 0;
            $success_count = 0;
            $reward_names = []; // Array to store reward names for WA for this student

            foreach ($reward_ids as $r_id) {
                $data = [
                    'nim' => $siswa_id,
                    'reward_id' => $r_id,
                    'reward_tgl' => $reward_tgl,
                    'keterangan' => $keterangan,
                    'guru_nip' => $guru_nip,
                    'update_data' => date('Y-m-d H:i:s')
                ];
                
                if ($this->Reward_model->insert_reward_siswa($data)) {
                    // Fetch point for success message tracking
                    $this->db->where('reward_id', $r_id);
                    $type = $this->db->get('tbl_reward')->row();
                    if ($type) {
                        $total_points += (int)$type->reward_point;
                        $reward_names[] = $type->reward_nama . " (Poin: " . $type->reward_point . ")";
                    }
                    $success_count++;
                    $total_success_count++;
                }
            }

            // Send WA Notification for Reward for this student
            if (!empty($reward_names)) {
                $siswa = $this->db->get_where('tbl_siswa', ['nim' => $siswa_id])->row();
                if ($siswa && !empty($siswa->no_hp_ortu)) {
                    $pesan = "KABAR GEMBIRA - PRESTASI SISWA SMAN 4 TASIKMALAYA\n\n";
                    $pesan .= "Yth. Orang Tua / Wali dari:\n";
                    $pesan .= "Nama : " . $siswa->nama . "\n";
                    $pesan .= "NIS : " . $siswa->nim . "\n\n";
                    $pesan .= "Dengan bangga kami menginformasikan bahwa ananda telah meraih prestasi/penghargaan pada tanggal " . date('d-m-Y', strtotime($reward_tgl)) . " dengan rincian:\n";
                    
                    foreach ($reward_names as $index => $r_name) {
                        $pesan .= ($index + 1) . ". " . $r_name . "\n";
                    }
                    
                    $pesan .= "\nMari kita terus dukung dan motivasi ananda untuk mempertahankan dan meningkatkan prestasinya.\n\n";
                    $pesan .= "Hormat kami,\nSekolah SMAN 4 Tasikmalaya";
                    
                    // Fire and forget WA message
                    send_wa($siswa->no_hp_ortu, $pesan, null, 'Poin Reward');
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE || $total_success_count === 0) {
            $this->session->set_flashdata('error', 'Gagal menyimpan data reward.');
        } else {
            $this->session->set_flashdata('success', "Berhasil mencatat $total_success_count reward ke siswa yang dipilih!");
        }

        redirect('reward/input_reward');
    }

    function rekap_reward(){
        $this->load->model('Pelanggaran_model');
        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : date('Y');
        $data = array(
            'tanggal' => $tanggal,
            'rekap' => $this->Pelanggaran_model->get_rekap_reward($tanggal)->result(),
        );
        $this->load->view('head', $data);
        $this->load->view('rekap_reward', $data);
        $this->load->view('footer', $data);
    }
    public function detail_reward_siswa($nim) {
        $this->load->model('Pelanggaran_model');
        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : date('Y');

        $data = array(
            'tanggal' => $tanggal,
            'siswa' => $this->Pelanggaran_model->get_siswa_by_nim($nim),
            'reward' => $this->Pelanggaran_model->get_reward_siswa($nim, $tanggal)->result(),
        );

        $this->load->view('head', $data);
        $this->load->view('detail_reward_siswa', $data);
        $this->load->view('footer', $data);
    }

    public function hapus_reward_siswa($id, $nim) {
        if ($this->session->userdata('level') != 'administrator') {
            redirect('auth/login');
        }

        $tanggal = $this->input->get('tanggal');
        
        $this->db->where('id', $id);
        $this->db->delete('tbl_reward_siswa');

        $this->session->set_flashdata('success', 'Data reward berhasil dihapus.');
        
        $url = 'reward/detail_reward_siswa/' . $nim;
        if (!empty($tanggal)) {
            $url .= '?tanggal=' . $tanggal;
        }
        
        redirect($url);
    }

    /**
     * Cetak Sertifikat Penghargaan untuk siswa dengan poin reward > 100
     */
    public function cetak_sertifikat($nim) {
        $this->load->model('Pelanggaran_model');
        $this->load->model('Sekolah_model');
        $get_tanggal = $this->input->get('tanggal');
        $tanggal = ($get_tanggal !== NULL) ? $get_tanggal : date('Y');

        // Ambil data siswa
        $siswa_data = $this->Pelanggaran_model->get_siswa_by_nim($nim);
        if (!$siswa_data) {
            show_404();
        }

        // Hitung total poin reward
        $reward_siswa = $this->Pelanggaran_model->get_reward_siswa($nim, $tanggal)->result();
        $total_poin = 0;
        foreach ($reward_siswa as $r) {
            $total_poin += isset($r->reward_point) ? (int)$r->reward_point : 0;
        }

        // Validasi: hanya siswa dengan poin > 100 yang bisa cetak sertifikat
        if ($total_poin <= 100) {
            $this->session->set_flashdata('error', 'Sertifikat hanya dapat dicetak untuk siswa dengan poin reward di atas 100.');
            redirect('reward/rekap_reward?tanggal=' . $tanggal);
            return;
        }

        // Ambil data sekolah
        $sekolah_result = $this->Sekolah_model->get_sekolah_data();
        $sekolah_data = $sekolah_result->num_rows() > 0 ? $sekolah_result->row_array() : $this->Sekolah_model->get_sekolah_data_default();

        // Tentukan level penghargaan berdasarkan poin
        $level_penghargaan = '';
        $deskripsi = '';
        if ($total_poin >= 200) {
            $level_penghargaan = 'EMAS';
            $deskripsi = 'Siswa Teladan dengan Prestasi Luar Biasa';
        } elseif ($total_poin >= 150) {
            $level_penghargaan = 'PERAK';
            $deskripsi = 'Siswa Berprestasi dengan Dedikasi Tinggi';
        } else {
            $level_penghargaan = 'PERUNGGU';
            $deskripsi = 'Siswa Berprestasi dengan Komitmen Baik';
        }

        $data = array(
            'siswa' => $siswa_data,
            'total_poin' => $total_poin,
            'tanggal' => $tanggal,
            'sekolah' => $sekolah_data,
            'level_penghargaan' => $level_penghargaan,
            'deskripsi' => $deskripsi,
            'jumlah_reward' => count($reward_siswa)
        );

        $this->load->view('sertifikat_penghargaan', $data);
    }

    /**
     * Pengajuan Reward oleh Siswa
     */
    
    /**
     * Halaman pengajuan reward untuk siswa
     */
    public function pengajuan() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            redirect('reward');
            return;
        }

        $username = $this->session->userdata('username');
        $this->load->model('Siswa_model');
        $this->load->model('Reward_model');
        
        $siswa = $this->Siswa_model->get_siswa_by_user($username);
        if (!$siswa) {
            show_error('Data siswa tidak ditemukan.');
            return;
        }

        // Ambil pengajuan siswa
        $pengajuan = $this->Reward_model->get_pengajuan_by_siswa($username)->result();
        
        // Ambil semua jenis reward yang tersedia
        $reward_types = $this->Reward_model->get_all_reward()->result();

        $data = array(
            'siswa' => $siswa,
            'pengajuan' => $pengajuan,
            'reward_types' => $reward_types
        );

        $this->load->view('head', $data);
        $this->load->view('reward_pengajuan', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses pengajuan reward oleh siswa
     */
    public function ajukan_reward() {
        $level = $this->session->userdata('level');
        if ($level != 'siswa') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('reward');
            return;
        }

        $username = $this->session->userdata('username');
        $this->load->model('Reward_model');
        
        $reward_id = $this->input->post('reward_id');
        $deskripsi_prestasi = $this->input->post('deskripsi_prestasi');
        $tanggal_prestasi = $this->input->post('tanggal_prestasi');

        // Validasi
        if (!$reward_id || !$deskripsi_prestasi || !$tanggal_prestasi) {
            $this->session->set_flashdata('error', 'Semua field harus diisi!');
            redirect('reward/pengajuan');
            return;
        }

        // Upload bukti jika ada
        $bukti = null;
        if (!empty($_FILES['bukti']['name'])) {
            $config['upload_path'] = './assets/bukti_reward/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 2048; // 2MB
            $config['encrypt_name'] = TRUE;

            // Buat folder jika belum ada
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }

            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload('bukti')) {
                $upload_data = $this->upload->data();
                $bukti = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal upload bukti: ' . $this->upload->display_errors());
                redirect('reward/pengajuan');
                return;
            }
        }

        // Simpan pengajuan
        $data = array(
            'nim' => $username,
            'reward_id' => $reward_id,
            'deskripsi_prestasi' => $deskripsi_prestasi,
            'tanggal_prestasi' => $tanggal_prestasi,
            'bukti' => $bukti,
            'status' => 'pending',
            'tanggal_pengajuan' => date('Y-m-d H:i:s')
        );

        if ($this->Reward_model->insert_pengajuan_reward($data)) {
            $this->session->set_flashdata('success', 'Pengajuan reward berhasil dikirim! Menunggu persetujuan dari guru.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengirim pengajuan. Silakan coba lagi.');
        }

        redirect('reward/pengajuan');
    }

    /**
     * Halaman approval pengajuan reward (untuk guru/admin)
     */
    public function approval() {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('reward');
            return;
        }

        $this->load->model('Reward_model');
        
        $status = $this->input->get('status');
        $nim = $this->input->get('nim');
        $pengajuan = $this->Reward_model->get_all_pengajuan($status, $nim)->result();
        
        // Statistik (dengan defensive fallback jika model ter-cache oleh OPcache)
        if (method_exists($this->Reward_model, 'count_pengajuan_by_status')) {
            $statistik = array(
                'pending' => $this->Reward_model->count_pengajuan_by_status('pending', $nim),
                'approved' => $this->Reward_model->count_pengajuan_by_status('approved', $nim),
                'rejected' => $this->Reward_model->count_pengajuan_by_status('rejected', $nim)
            );
        } else {
            $this->db->where('status', 'pending');
            if ($nim !== null) $this->db->where('nim', $nim);
            $count_pending = $this->db->count_all_results('tbl_pengajuan_reward');

            $this->db->where('status', 'approved');
            if ($nim !== null) $this->db->where('nim', $nim);
            $count_approved = $this->db->count_all_results('tbl_pengajuan_reward');

            $this->db->where('status', 'rejected');
            if ($nim !== null) $this->db->where('nim', $nim);
            $count_rejected = $this->db->count_all_results('tbl_pengajuan_reward');

            $statistik = array(
                'pending' => $count_pending,
                'approved' => $count_approved,
                'rejected' => $count_rejected
            );
        }

        $data = array(
            'title' => 'Approval Pengajuan Reward',
            'pengajuan' => $pengajuan,
            'status_filter' => $status,
            'nim_filter' => $nim,
            'statistik' => $statistik
        );

        $this->load->view('head', $data);
        $this->load->view('reward_approval', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Proses approve pengajuan reward
     */
    public function approve_pengajuan($id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('reward');
            return;
        }

        $this->load->model('Reward_model');
        $guru_nip = $this->session->userdata('username');

        // Ambil data pengajuan
        $pengajuan = $this->Reward_model->get_pengajuan_by_id($id);
        if (!$pengajuan) {
            $this->session->set_flashdata('error', 'Pengajuan tidak ditemukan.');
            redirect('reward/approval');
            return;
        }

        if ($pengajuan->status != 'pending') {
            $this->session->set_flashdata('error', 'Pengajuan ini sudah diproses sebelumnya.');
            redirect('reward/approval');
            return;
        }

        // Update status pengajuan menjadi approved
        $update_data = array(
            'status' => 'approved',
            'guru_nip' => $guru_nip,
            'tanggal_approve' => date('Y-m-d H:i:s')
        );

        if ($this->Reward_model->update_pengajuan($id, $update_data)) {
            // Insert ke tbl_reward_siswa
            $reward_data = array(
                'nim' => $pengajuan->nim,
                'reward_id' => $pengajuan->reward_id,
                'reward_tgl' => $pengajuan->tanggal_prestasi,
                'keterangan' => $pengajuan->deskripsi_prestasi,
                'guru_nip' => $guru_nip,
                'update_data' => date('Y-m-d H:i:s')
            );

            if ($this->Reward_model->insert_reward_siswa($reward_data)) {
                $this->session->set_flashdata('success', 'Pengajuan reward disetujui dan telah ditambahkan ke data reward!');
            } else {
                $this->session->set_flashdata('error', 'Pengajuan disetujui tapi gagal menambahkan ke data reward.');
            }
        } else {
            $this->session->set_flashdata('error', 'Gagal menyetujui pengajuan.');
        }

        redirect('reward/approval');
    }

    /**
     * Proses reject pengajuan reward
     */
    public function reject_pengajuan($id) {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('reward');
            return;
        }

        $this->load->model('Reward_model');
        $guru_nip = $this->session->userdata('username');
        $alasan_reject = $this->input->post('alasan_reject');

        // Ambil data pengajuan
        $pengajuan = $this->Reward_model->get_pengajuan_by_id($id);
        if (!$pengajuan) {
            $this->session->set_flashdata('error', 'Pengajuan tidak ditemukan.');
            redirect('reward/approval');
            return;
        }

        if ($pengajuan->status != 'pending') {
            $this->session->set_flashdata('error', 'Pengajuan ini sudah diproses sebelumnya.');
            redirect('reward/approval');
            return;
        }

        // Update status pengajuan menjadi rejected
        $update_data = array(
            'status' => 'rejected',
            'guru_nip' => $guru_nip,
            'alasan_reject' => $alasan_reject,
            'tanggal_approve' => date('Y-m-d H:i:s')
        );

        if ($this->Reward_model->update_pengajuan($id, $update_data)) {
            $this->session->set_flashdata('success', 'Pengajuan reward ditolak.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menolak pengajuan.');
        }

        redirect('reward/approval');
    }

    /**
     * Detail pengajuan reward
     */
    public function detail_pengajuan($id) {
        $this->load->model('Reward_model');
        
        $pengajuan = $this->Reward_model->get_pengajuan_by_id($id);
        if (!$pengajuan) {
            show_404();
            return;
        }

        $data = array(
            'pengajuan' => $pengajuan
        );

        $this->load->view('head', $data);
        $this->load->view('reward_detail_pengajuan', $data);
        $this->load->view('footer', $data);
    }
    /**
     * Master Data Management (Admin Only)
     */
    public function tambah() {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('reward');
        }

        $data = [
            'reward_kode' => $this->input->post('reward_kode'),
            'reward_nama' => $this->input->post('reward_nama'),
            'reward_point' => $this->input->post('reward_point')
        ];

        $this->load->model('Reward_model');
        if ($this->Reward_model->insert_reward($data)) {
            $this->session->set_flashdata('success', 'Data reward berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan data reward.');
        }
        redirect('reward');
    }

    public function update() {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('reward');
        }

        $id = $this->input->post('reward_id');
        $data = [
            'reward_kode' => $this->input->post('reward_kode'),
            'reward_nama' => $this->input->post('reward_nama'),
            'reward_point' => $this->input->post('reward_point')
        ];

        $this->load->model('Reward_model');
        if ($this->Reward_model->update_reward($id, $data)) {
            $this->session->set_flashdata('success', 'Data reward berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data reward.');
        }
        redirect('reward');
    }

    public function delete($id) {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('reward');
        }

        $this->load->model('Reward_model');
        if ($this->Reward_model->delete_reward($id)) {
            $this->session->set_flashdata('success', 'Data reward berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data reward.');
        }
        redirect('reward');
    }
}