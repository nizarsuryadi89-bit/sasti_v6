<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekonseling extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        // Allow Superadmin (administrator)
        if ($level === 'administrator') {
            // OK
        } 
        // For Guru, check if they are BK (Bimbingan Konseling)
        elseif ($level === 'guru') {
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($username);
            
            // Check if guru_mapel contains 'BK' or 'Konseling'
            $is_bk = false;
            if ($guru) {
                $mapel = strtolower($guru['guru_mapel']);
                if (strpos($mapel, 'bk') !== false || strpos($mapel, 'konseling') !== false || strpos($mapel, 'bimbingan') !== false) {
                    $is_bk = true;
                }
            }

            if (!$is_bk) {
                $this->session->set_flashdata('error', 'Akses ditolak! Modul e-Konseling hanya untuk Guru BK.');
                redirect('home');
            }
        } 
        else {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
        }

        $this->load->model(['Ekonseling_model', 'Pelanggaran_model', 'Guru_model']);
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index() {
        $data = [
            'judul' => 'Dashboard Bimbingan & Konseling (BK)',
            'stats_status' => $this->Ekonseling_model->get_stats_by_status(),
            'stats_kategori' => $this->Ekonseling_model->get_stats_by_kategori(),
            'total_kasus' => $this->db->count_all('tbl_konseling_kasus')
        ];

        $this->_load_bk_data($data);

        $this->load->view('head', $data);
        $this->load->view('dashboard/bk', $data);
        $this->load->view('footer', $data);
    }

    private function _load_bk_data(&$data)
    {
        $username = $this->session->userdata('username');
        $level = $this->session->userdata('level');
        $this->load->model(['Guru_model', 'Ekonseling_model', 'Pelanggaran_model']);

        // Get Guru BK Info
        $guru = $this->Guru_model->get_guru_by_nip($username);
        $guru_id = $guru ? (int)$guru['guru_id'] : 0;
        $data['guru_bk'] = $guru;

        // Tahun ajaran aktif untuk memastikan hanya siswa di rombel aktif
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $tahun_aktif_id = $tahun_aktif ? (int) $tahun_aktif->tahun_id : 0;

        // 1. Siswa Binaan BK (hanya siswa aktif & berada di rombel aktif)
        $this->db->select('s.nim, s.nama, s.rombel_id, s.foto, r.rombel_nama');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner');
        $this->db->where('s.status', '1');
        $this->db->where('s.rombel_id >', 0);
        if ($tahun_aktif_id > 0) {
            $this->db->where('r.tahun_id', $tahun_aktif_id);
        }
        if ($guru_id > 0 && $level !== 'administrator') {
            $this->db->group_start();
            $this->db->where('s.gurubp_id', $guru_id);
            $this->db->or_where('r.gurubp_id', $guru_id);
            $this->db->group_end();
        }
        $binaan_list = $this->db->get()->result_array();
        $binaan_nims = array_column($binaan_list, 'nim');
        $data['total_siswa_binaan'] = count($binaan_list);

        // Unique Rombel Binaan
        $rombel_binaan = [];
        foreach ($binaan_list as $bl) {
            if (!empty($bl['rombel_nama']) && !in_array($bl['rombel_nama'], $rombel_binaan)) {
                $rombel_binaan[] = $bl['rombel_nama'];
            }
        }
        sort($rombel_binaan);
        $data['total_rombel_binaan'] = count($rombel_binaan);
        $data['rombel_binaan_list'] = $rombel_binaan;

        // 2. Kasus Konseling Counts
        $this->db->from('tbl_konseling_kasus');
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('nim', $binaan_nims);
        }
        $this->db->where('status_tahap !=', 'Selesai');
        $data['total_kasus_aktif'] = $this->db->count_all_results();

        $this->db->from('tbl_konseling_kasus');
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('nim', $binaan_nims);
        }
        $this->db->where('status_tahap', 'Selesai');
        $data['total_kasus_selesai'] = $this->db->count_all_results();

        $data['total_kasus'] = $data['total_kasus_aktif'] + $data['total_kasus_selesai'];

        // 3. Siswa Prioritas Bimbingan (Watchlist) - Highest Violation Points (Semester Aktif)
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $ek_sem_aktif = get_semester_aktif($this);
        $ek_has_sem = $this->Pelanggaran_model->has_semester_column();

        $this->db->select("s.nim, s.nama, s.foto, r.rombel_nama, 
            COALESCE(SUM(COALESCE(ps.pelanggaran_point, p.pelanggaran_point)), 0) as total_pelanggaran_poin,
            (SELECT COALESCE(SUM(r2.reward_point), 0) FROM tbl_reward_siswa rs JOIN tbl_reward r2 ON rs.reward_id = r2.reward_id WHERE rs.nim = s.nim) as total_reward_poin,
            (SELECT status_tahap FROM tbl_konseling_kasus kk WHERE kk.nim = s.nim ORDER BY kk.kasus_id DESC LIMIT 1) as status_konseling,
            (SELECT kasus_id FROM tbl_konseling_kasus kk WHERE kk.nim = s.nim ORDER BY kk.kasus_id DESC LIMIT 1) as latest_kasus_id
        ");
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner');
        $this->db->join('tbl_pelanggaran_siswa ps', 'ps.nim = s.nim', 'inner');
        $this->db->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id', 'left');
        $this->db->where('s.status', '1');
        $this->db->where('s.rombel_id >', 0);
        if ($ek_has_sem) {
            $this->db->where('ps.semester', $ek_sem_aktif);
        }
        if ($tahun_aktif_id > 0) {
            $this->db->where('r.tahun_id', $tahun_aktif_id);
        }
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('s.nim', $binaan_nims);
        }
        $this->db->group_by('s.nim, s.nama, s.foto, r.rombel_nama');
        $this->db->order_by('total_pelanggaran_poin', 'DESC');
        $this->db->limit(10);
        $data['siswa_prioritas'] = $this->db->get()->result();

        // Count students needing urgent attention (points >= 50)
        $high_alert_count = 0;
        foreach ($data['siswa_prioritas'] as $sp) {
            if ((int)$sp->total_pelanggaran_poin >= 50) {
                $high_alert_count++;
            }
        }
        $data['total_siswa_perhatian'] = $high_alert_count;

        // 4. Kasus Konseling Terkini (hanya siswa aktif di rombel aktif)
        $this->db->select('k.*, s.nama as nama_siswa, s.foto as foto_siswa, r.rombel_nama');
        $this->db->from('tbl_konseling_kasus k');
        $this->db->join('tbl_siswa s', 'k.nim = s.nim', 'inner');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner');
        $this->db->where('s.status', '1');
        $this->db->where('s.rombel_id >', 0);
        if ($tahun_aktif_id > 0) {
            $this->db->where('r.tahun_id', $tahun_aktif_id);
        }
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('k.nim', $binaan_nims);
        }
        $this->db->order_by('k.kasus_id', 'DESC');
        $this->db->limit(6);
        $data['kasus_terbaru'] = $this->db->get()->result();

        // 5. Kategori Kasus Breakdown
        $this->db->select('kategori, COUNT(*) as jumlah');
        $this->db->from('tbl_konseling_kasus');
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('nim', $binaan_nims);
        }
        $this->db->group_by('kategori');
        $kat_res = $this->db->get()->result_array();
        $data['stats_kategori'] = array_column($kat_res, 'jumlah', 'kategori');

        // 6. Status Tahapan Breakdown
        $this->db->select('status_tahap, COUNT(*) as jumlah');
        $this->db->from('tbl_konseling_kasus');
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('nim', $binaan_nims);
        }
        $this->db->group_by('status_tahap');
        $tahap_res = $this->db->get()->result_array();
        $data['stats_tahap'] = array_column($tahap_res, 'jumlah', 'status_tahap');

        // 7. Tren Pelanggaran & Kasus 6 Bulan Terakhir
        $start_6mo = date('Y-m-01', strtotime('-5 months'));
        $data['grafik_bk_bulan'] = [];
        $data['grafik_bk_pelanggaran'] = [];
        $data['grafik_bk_kasus'] = [];

        $p_counts = [];
        $this->db->select("DATE_FORMAT(pelanggaran_tgl, '%Y-%m') as ym, COUNT(id) as total");
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('nim', $binaan_nims);
        }
        if ($ek_has_sem) {
            $this->db->where('semester', $ek_sem_aktif);
        }
        $this->db->where('pelanggaran_tgl >=', $start_6mo);
        $this->db->group_by("DATE_FORMAT(pelanggaran_tgl, '%Y-%m')");
        $p_res = $this->db->get('tbl_pelanggaran_siswa')->result();
        foreach ($p_res as $pr) {
            $p_counts[$pr->ym] = (int)$pr->total;
        }

        $k_counts = [];
        $this->db->select("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(kasus_id) as total");
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('nim', $binaan_nims);
        }
        $this->db->where('created_at >=', $start_6mo);
        $this->db->group_by("DATE_FORMAT(created_at, '%Y-%m')");
        $k_res = $this->db->get('tbl_konseling_kasus')->result();
        foreach ($k_res as $kr) {
            $k_counts[$kr->ym] = (int)$kr->total;
        }

        for ($i = 5; $i >= 0; $i--) {
            $month_ts = strtotime("-$i months");
            $ym = date('Y-m', $month_ts);
            $data['grafik_bk_bulan'][] = date('M Y', $month_ts);
            $data['grafik_bk_pelanggaran'][] = $p_counts[$ym] ?? 0;
            $data['grafik_bk_kasus'][] = $k_counts[$ym] ?? 0;
        }

        // 8. Pelanggaran & Absensi Piket Hari Ini
        $today = date('Y-m-d');
        $data['pelanggaran_hari_ini'] = $this->db->where('pelanggaran_tgl', $today)->count_all_results('tbl_pelanggaran_siswa');
        
        $this->db->select('ps.*, s.nama, s.foto, r.rombel_nama, p.pelanggaran_nama');
        $this->db->from('tbl_pelanggaran_siswa ps');
        $this->db->join('tbl_siswa s', 'ps.nim = s.nim');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner');
        $this->db->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id', 'left');
        $this->db->where('s.status', '1');
        $this->db->where('s.rombel_id >', 0);
        if ($tahun_aktif_id > 0) {
            $this->db->where('r.tahun_id', $tahun_aktif_id);
        }
        $this->db->where('ps.pelanggaran_tgl', $today);
        if (!empty($binaan_nims) && $level !== 'administrator') {
            $this->db->where_in('ps.nim', $binaan_nims);
        }
        $this->db->order_by('ps.id', 'DESC');
        $this->db->limit(5);
        $data['pelanggaran_terkini_list'] = $this->db->get()->result();
    }

    public function kasus() {
        $data = [
            'judul' => 'Daftar Kasus Siswa',
            'kasus' => $this->Ekonseling_model->get_all_kasus()->result()
        ];

        $this->load->view('head', $data);
        $this->load->view('ekonseling/kasus_list', $data);
        $this->load->view('footer', $data);
    }

    public function tambah_kasus() {
        $data = [
            'judul' => 'Input Kasus Baru',
            'siswa' => $this->Pelanggaran_model->get_all_siswa()->result()
        ];

        $this->load->view('head', $data);
        $this->load->view('ekonseling/kasus_form', $data);
        $this->load->view('footer', $data);
    }

    public function simpan_kasus() {
        $data = [
            'nim' => $this->input->post('nim'),
            'judul_kasus' => $this->input->post('judul_kasus'),
            'deskripsi' => $this->input->post('deskripsi'),
            'kategori' => $this->input->post('kategori'),
            'guru_nip' => $this->session->userdata('username'),
            'status_tahap' => 'Teguran'
        ];

        if ($this->Ekonseling_model->insert_kasus($data)) {
            $kasus_id = $this->db->insert_id();
            // Create initial timeline entry
            $this->Ekonseling_model->insert_timeline([
                'kasus_id' => $kasus_id,
                'tahapan' => 'Teguran',
                'keterangan' => 'Kasus pertama kali diinput.',
                'tanggal' => date('Y-m-d')
            ]);
            $this->session->set_flashdata('success', 'Kasus berhasil dicatat.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mencatat kasus.');
        }
        redirect('ekonseling/kasus');
    }

    public function detail($id) {
        $kasus = $this->Ekonseling_model->get_kasus_by_id($id);
        if (!$kasus) show_404();

        $data = [
            'judul' => 'Timeline Penanganan Kasus',
            'kasus' => $kasus,
            'timeline' => $this->Ekonseling_model->get_timeline($id)
        ];

        $this->load->view('head', $data);
        $this->load->view('ekonseling/kasus_detail', $data);
        $this->load->view('footer', $data);
    }

    public function update_tahap() {
        $data = [
            'kasus_id' => $this->input->post('kasus_id'),
            'tahapan' => $this->input->post('tahapan'),
            'keterangan' => $this->input->post('keterangan'),
            'tanggal' => $this->input->post('tanggal')
        ];

        if ($this->Ekonseling_model->insert_timeline($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Tahapan berhasil diupdate.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal update tahapan.']);
        }
    }

    public function import_pelanggaran() {
        $tahun = $this->input->get('tahun') ?: date('Y');
        $data = [
            'judul' => 'Import Kasus dari Pelanggaran',
            'summary' => $this->Ekonseling_model->get_pelanggaran_summary($tahun)->result(),
            'tahun' => $tahun
        ];

        $this->load->view('head', $data);
        $this->load->view('ekonseling/import_list', $data);
        $this->load->view('footer', $data);
    }

    public function bulk_import() {
        $students = $this->input->post('students');
        if (empty($students)) {
            echo json_encode(['status' => 'error', 'message' => 'Tidak ada siswa yang dipilih.']);
            return;
        }

        $success_count = 0;
        $this->db->trans_start();

        foreach ($students as $s) {
            $data = [
                'nim' => $s['nim'],
                'judul_kasus' => 'Akumulasi Poin Pelanggaran',
                'deskripsi' => $s['summary'],
                'kategori' => 'Sedang',
                'guru_nip' => $this->session->userdata('username'),
                'status_tahap' => 'Teguran'
            ];

            if ($this->Ekonseling_model->insert_kasus($data)) {
                $kasus_id = $this->db->insert_id();
                $this->Ekonseling_model->insert_timeline([
                    'kasus_id' => $kasus_id,
                    'tahapan' => 'Teguran',
                    'keterangan' => 'Kasus otomatis dibuat dari import rekap pelanggaran.',
                    'tanggal' => date('Y-m-d')
                ]);
                $success_count++;
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memproses bulk import.']);
        } else {
            echo json_encode(['status' => 'success', 'message' => "$success_count kasus berhasil dibuat."]);
        }
    }

    public function siswa_binaan() {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');
        $this->load->model('Guru_model');
        $guru = $this->Guru_model->get_guru_by_nip($username);
        
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $tahun_aktif_id = $tahun_aktif ? (int) $tahun_aktif->tahun_id : 0;

        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $sb_sem_cond = '';
        if ($this->Pelanggaran_model->has_semester_column()) {
            $sb_sem_cond = ' AND ps.semester = ' . $this->db->escape(get_semester_aktif($this));
        }

        if ($level === 'administrator') {
            $this->db->select("s.*, r.rombel_nama,
                (SELECT COALESCE(SUM(COALESCE(ps.pelanggaran_point, p.pelanggaran_point)), 0) FROM tbl_pelanggaran_siswa ps JOIN tbl_pelanggaran p ON ps.pelanggaran_id = p.pelanggaran_id WHERE ps.nim = s.nim{$sb_sem_cond}) as total_poin_pelanggaran,
                (SELECT COALESCE(SUM(r2.reward_point), 0) FROM tbl_reward_siswa rs JOIN tbl_reward r2 ON rs.reward_id = r2.reward_id WHERE rs.nim = s.nim) as total_poin_reward");
            $this->db->from('tbl_siswa s');
            $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner');
            $this->db->where('s.status', '1');
            $this->db->where('s.rombel_id >', 0);
            if ($tahun_aktif_id > 0) {
                $this->db->where('r.tahun_id', $tahun_aktif_id);
            }
            $this->db->order_by('r.rombel_nama', 'asc');
            $this->db->order_by('s.nama', 'asc');
            $siswa = $this->db->get()->result();
        } else {
            $this->db->select("s.*, r.rombel_nama,
                (SELECT COALESCE(SUM(COALESCE(ps.pelanggaran_point, p.pelanggaran_point)), 0) FROM tbl_pelanggaran_siswa ps JOIN tbl_pelanggaran p ON ps.pelanggaran_id = p.pelanggaran_id WHERE ps.nim = s.nim{$sb_sem_cond}) as total_poin_pelanggaran,
                (SELECT COALESCE(SUM(r2.reward_point), 0) FROM tbl_reward_siswa rs JOIN tbl_reward r2 ON rs.reward_id = r2.reward_id WHERE rs.nim = s.nim) as total_poin_reward");
            $this->db->from('tbl_siswa s');
            $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'inner');
            $this->db->where('s.status', '1');
            $this->db->where('s.rombel_id >', 0);
            if ($tahun_aktif_id > 0) {
                $this->db->where('r.tahun_id', $tahun_aktif_id);
            }
            $this->db->group_start();
            $this->db->where('s.gurubp_id', $guru['guru_id']);
            $this->db->or_where('r.gurubp_id', $guru['guru_id']);
            $this->db->group_end();
            $this->db->order_by('r.rombel_nama', 'asc');
            $this->db->order_by('s.nama', 'asc');
            $siswa = $this->db->get()->result();
        }

        $data = [
            'judul' => 'Daftar Siswa Binaan BK',
            'siswa' => $siswa
        ];

        $this->load->view('head', $data);
        $this->load->view('ekonseling/siswa_binaan_list', $data);
        $this->load->view('footer', $data);
    }
}
