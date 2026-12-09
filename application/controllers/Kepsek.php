<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kepsek extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        
        // Cek level (admin/superadmin/kepsek/wakasek, atau user yang berstatus/bertugas sebagai Kepala Sekolah)
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role');
        $is_allowed = in_array($level, ['admin', 'superadmin', 'administrator', 'kepsek', 'wakasek'])
                      || in_array($current_role, ['kepsek', 'wakasek', 'admin', 'administrator'])
                      || (bool)$this->session->userdata('is_kepsek');
        
        if (!$is_allowed && ($level == 'guru' || $current_role == 'guru' || $current_role == 'guru_umum')) {
            $guru_nip = $this->session->userdata('username');
            $guru = $this->db->get_where('tbl_guru', ['guru_nip' => $guru_nip])->row();
            if ($guru && (stripos($guru->guru_mapel ?? '', 'kepala sekolah') !== false || stripos($guru->guru_mapel ?? '', 'kepsek') !== false || stripos($guru->guru_jabatan ?? '', 'kepala sekolah') !== false || stripos($guru->guru_jabatan ?? '', 'kepsek') !== false)) {
                $is_allowed = true;
            }
        }

        if (!$is_allowed) {
            show_404();
        }

        $this->load->model('Kepsek_model');

        // Pastikan sesi Kepala Sekolah bersih dari peran guru_umum jika kepsek tidak mengajar
        $username = $this->session->userdata('username');
        $roles = (array)$this->session->userdata('roles');
        if (in_array('guru_umum', $roles) || in_array('guru', $roles)) {
            $this->load->model('Guru_model');
            $guru_check = $this->Guru_model->get_guru_by_nip($username);
            $has_teaching = !empty($guru_check['guru_mapel']) && strtolower(trim($guru_check['guru_mapel'])) !== 'kepala sekolah';
            if (!$has_teaching) {
                $roles = array_diff($roles, ['guru_umum', 'guru']);
                $roles = array_values(array_unique($roles));
                if (empty($roles)) {
                    $roles = ['kepsek'];
                }
                $this->session->set_userdata('roles', $roles);
                $this->session->set_userdata('current_role', 'kepsek');
                $this->session->set_userdata('is_kepsek', true);
            }
        }
    }

    public function index() {
        $data['judul'] = 'Dashboard Laporan Kepala Sekolah';
        $data['periode_awal'] = date('d M Y', strtotime('-7 days'));
        $data['periode_akhir'] = date('d M Y');
        
        // Mengambil data dari model
        $data['pelanggaran'] = $this->Kepsek_model->get_pelanggaran_mingguan();
        $data['reward'] = $this->Kepsek_model->get_reward_mingguan();
        $data['absensi_ppp'] = $this->Kepsek_model->get_absensi_ppp_mingguan();
        $data['kehadiran_siswa'] = $this->Kepsek_model->get_kehadiran_siswa_mingguan();
        $data['kehadiran_guru'] = $this->Kepsek_model->get_ketidakhadiran_guru_mingguan();
        $data['penggunaan_app'] = $this->Kepsek_model->get_penggunaan_aplikasi_guru();
        $data['status_ppp_today'] = $this->Kepsek_model->get_status_ppp_hari_ini();
        $data['status_kbm_today'] = $this->Kepsek_model->get_status_kbm_hari_ini();
        $data['laporan_kebersihan'] = $this->Kepsek_model->get_laporan_kebersihan();
        $data['guru_ultah_hari_ini'] = $this->Kepsek_model->get_guru_ultah_hari_ini();
        $data['siswa_ultah_hari_ini'] = $this->Kepsek_model->get_siswa_ultah_hari_ini();
        // Live guru sedang mengajar beserta foto & kelas untuk Kepala Sekolah
        $data['live_guru_mengajar'] = $this->Kepsek_model->get_guru_live_mengajar();

        $this->load->view('head', $data);
        $this->load->view('kepsek/dashboard', $data);
        $this->load->view('footer');
    }

    /**
     * Endpoint AJAX untuk Live Real-Time Polling & Refresh Jadwal Guru Mengajar
     */
    public function ajax_live_guru() {
        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
        $jam = $this->input->get('jam') ?: date('H:i');
        $data = $this->Kepsek_model->get_guru_live_mengajar($tanggal, $jam);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function update_status_lapor_kebersihan() {
        $id = (int)$this->input->post('id');
        $status = $this->input->post('status');
        if (!$id || !in_array($status, ['menunggu', 'proses', 'selesai'])) {
            echo json_encode(['status' => false, 'message' => 'Data tidak valid']);
            return;
        }

        $res = $this->Kepsek_model->update_status_kebersihan($id, $status);
        echo json_encode(['status' => $res, 'message' => $res ? 'Status laporan berhasil diperbarui' : 'Gagal memperbarui status']);
    }
}
