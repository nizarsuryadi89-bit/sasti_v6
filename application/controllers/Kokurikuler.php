<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kokurikuler extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $user_id = $this->session->userdata('user_id');
        if (!$user_id && !is_cli()) {
            redirect('auth');
        }
        $this->load->model(['Guru_model', 'Siswa_model']);
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        redirect('kokurikuler/nilai');
    }

    /**
     * Penugasan Koordinator & Fasilitator (Admin Only)
     */
    public function penugasan()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        // Active Academic Year
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        // Get active rombels
        $this->db->where('tahun_id', $tahun_id);
        $this->db->order_by('no_urut', 'ASC');
        $data['rombels'] = $this->db->get('tbl_rombel')->result();

        // Get all teachers
        $data['gurus'] = $this->Guru_model->get_all_guru()->result();

        // Get all active assignments
        $this->db->select('t.*, r.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_kokurikuler_tugas t');
        $this->db->join('tbl_rombel r', 't.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
        $this->db->where('r.tahun_id', $tahun_id);
        $this->db->order_by('r.no_urut', 'ASC');
        $this->db->order_by('t.peran', 'ASC');
        $data['penugasan'] = $this->db->get()->result();

        $this->load->view('head', $data);
        $this->load->view('kokurikuler/penugasan', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Save Assignment (Admin Only)
     */
    public function simpan_penugasan()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $rombel_id = $this->input->post('rombel_id');
        $guru_id = $this->input->post('guru_id');
        $peran = $this->input->post('peran');

        if (empty($rombel_id) || empty($guru_id) || empty($peran)) {
            $this->session->set_flashdata('error', 'Semua kolom wajib diisi!');
            redirect('kokurikuler/penugasan');
            return;
        }

        $data = [
            'rombel_id' => $rombel_id,
            'guru_id' => $guru_id,
            'peran' => $peran
        ];

        // Check duplicates
        $check = $this->db->get_where('tbl_kokurikuler_tugas', $data)->row();
        if ($check) {
            $this->session->set_flashdata('error', 'Penugasan tersebut sudah ada.');
            redirect('kokurikuler/penugasan');
            return;
        }

        if ($this->db->insert('tbl_kokurikuler_tugas', $data)) {
            $this->session->set_flashdata('success', 'Penugasan berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan penugasan.');
        }

        redirect('kokurikuler/penugasan');
    }

    /**
     * Delete Assignment (Admin Only)
     */
    public function delete_penugasan($id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        if ($this->db->delete('tbl_kokurikuler_tugas', ['id' => $id])) {
            $this->session->set_flashdata('success', 'Penugasan berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus penugasan.');
        }

        redirect('kokurikuler/penugasan');
    }

    /**
     * List of Classes for Grading (Teacher / Admin)
     */
    public function nilai()
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        // Active Academic Year
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        $rombels = [];

        if ($level == 'administrator') {
            // Admin can see all classes and their assignments
            $this->db->select('r.rombel_id, r.rombel_nama');
            $this->db->from('tbl_rombel r');
            $this->db->where('r.tahun_id', $tahun_id);
            $this->db->order_by("CASE WHEN r.kelas = 'X' THEN 1 WHEN r.kelas = 'XI' THEN 2 WHEN r.kelas = 'XII' THEN 3 ELSE 4 END", 'ASC');
            $this->db->order_by('r.no_urut', 'ASC');
            $this->db->order_by('r.rombel_nama', 'ASC');
            $classes = $this->db->get()->result();

            foreach ($classes as $c) {
                // Get coordinators
                $this->db->select('g.guru_namalengkap');
                $this->db->from('tbl_kokurikuler_tugas t');
                $this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
                $this->db->where(['t.rombel_id' => $c->rombel_id, 't.peran' => 'koordinator']);
                $coors = $this->db->get()->result_array();

                // Get facilitators
                $this->db->select('g.guru_namalengkap');
                $this->db->from('tbl_kokurikuler_tugas t');
                $this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
                $this->db->where(['t.rombel_id' => $c->rombel_id, 't.peran' => 'fasilitator']);
                $facs = $this->db->get()->result_array();

                $rombels[] = (object) [
                    'rombel_id' => $c->rombel_id,
                    'rombel_name' => $c->rombel_nama,
                    'is_coordinator' => true,
                    'is_facilitator' => true,
                    'coordinators' => implode('|', array_column($coors, 'guru_namalengkap')),
                    'facilitators' => implode('|', array_column($facs, 'guru_namalengkap'))
                ];
            }
        } elseif ($level == 'guru') {
            // Find teacher ID
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if (!$guru) {
                $this->session->set_flashdata('error', 'Data guru tidak ditemukan!');
                redirect('home');
                return;
            }
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;

            // Get classes assigned to this guru
            $this->db->select('t.*, r.rombel_nama');
            $this->db->from('tbl_kokurikuler_tugas t');
            $this->db->join('tbl_rombel r', 't.rombel_id = r.rombel_id');
            $this->db->where('t.guru_id', $guru_id);
            $this->db->where('r.tahun_id', $tahun_id);
            $this->db->order_by("CASE WHEN r.kelas = 'X' THEN 1 WHEN r.kelas = 'XI' THEN 2 WHEN r.kelas = 'XII' THEN 3 ELSE 4 END", 'ASC');
            $this->db->order_by('r.no_urut', 'ASC');
            $this->db->order_by('r.rombel_nama', 'ASC');
            $assignments = $this->db->get()->result();

            // Group by rombel
            $rombel_map = [];
            foreach ($assignments as $a) {
                if (!isset($rombel_map[$a->rombel_id])) {
                    $rombel_map[$a->rombel_id] = [
                        'rombel_id' => $a->rombel_id,
                        'rombel_name' => $a->rombel_nama,
                        'is_coordinator' => false,
                        'is_facilitator' => false
                    ];
                }
                if ($a->peran == 'koordinator') {
                    $rombel_map[$a->rombel_id]['is_coordinator'] = true;
                }
                if ($a->peran == 'fasilitator') {
                    $rombel_map[$a->rombel_id]['is_facilitator'] = true;
                }
            }

            foreach ($rombel_map as $r_id => $info) {
                // Get coordinators
                $this->db->select('g.guru_namalengkap');
                $this->db->from('tbl_kokurikuler_tugas t');
                $this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
                $this->db->where(['t.rombel_id' => $r_id, 't.peran' => 'koordinator']);
                $coors = $this->db->get()->result_array();

                // Get facilitators
                $this->db->select('g.guru_namalengkap');
                $this->db->from('tbl_kokurikuler_tugas t');
                $this->db->join('tbl_guru g', 't.guru_id = g.guru_id');
                $this->db->where(['t.rombel_id' => $r_id, 't.peran' => 'fasilitator']);
                $facs = $this->db->get()->result_array();

                $rombels[] = (object) [
                    'rombel_id' => $r_id,
                    'rombel_name' => $info['rombel_name'],
                    'is_coordinator' => $info['is_coordinator'],
                    'is_facilitator' => $info['is_facilitator'],
                    'coordinators' => implode('|', array_column($coors, 'guru_namalengkap')),
                    'facilitators' => implode('|', array_column($facs, 'guru_namalengkap'))
                ];
            }
        }

        $data['rombels'] = $rombels;
        $data['is_koordinator_any'] = $this->_is_koordinator_any();

        $this->load->view('head', $data);
        $this->load->view('kokurikuler/nilai', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Input descriptive grades for a class
     */
    public function input_nilai($rombel_id)
    {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        // Active Academic Year
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        // Verify class exists
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Rombel tidak ditemukan!');
            redirect('kokurikuler/nilai');
            return;
        }

        // Verify permission if teacher
        if ($level == 'guru') {
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if (!$guru) {
                $this->session->set_flashdata('error', 'Data guru tidak ditemukan!');
                redirect('home');
                return;
            }
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;

            $check = $this->db->get_where('tbl_kokurikuler_tugas', [
                'rombel_id' => $rombel_id,
                'guru_id' => $guru_id
            ])->row();

            if (!$check) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses ke kelas ini!');
                redirect('kokurikuler/nilai');
                return;
            }
        }

        // Get students in this rombel
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'ASC');
        $students = $this->db->get('tbl_siswa')->result();

        // Get existing jurnal mingguan
        $jurnal_mingguan = [];
        $existing = $this->db->get_where('tbl_kokurikuler_jurnal_mingguan', [
            'rombel_id' => $rombel_id,
            'tahun_id' => $tahun_id
        ])->result();

        foreach ($existing as $e) {
            $jurnal_mingguan[$e->nim][$e->minggu_ke] = $e;
        }

        // Get hafalan count
        $hafalan_raw = $this->db->query("
            SELECT nim, 
                   COUNT(*) as filled_count,
                   SUM(CASE WHEN status_lancar = 'L' THEN 1 ELSE 0 END) as lancar_count
            FROM tbl_numerasi_hafalan
            WHERE status_lancar IS NOT NULL AND status_lancar != ''
            GROUP BY nim
        ")->result();
        
        $hafalan_status = [];
        foreach ($hafalan_raw as $h) {
            $hafalan_status[$h->nim] = [
                'filled' => $h->filled_count,
                'lancar' => $h->lancar_count
            ];
        }

        $data['rombel'] = $rombel;
        $data['students'] = $students;
        $data['jurnal_mingguan'] = $jurnal_mingguan;
        $data['hafalan_status'] = $hafalan_status;
        $data['tahun_id'] = $tahun_id;

        $this->_ensure_nilai_rapor_table();
        $data['laporan_rapor'] = $this->db->get_where('tbl_kokurikuler_nilai_rapor', [
            'rombel_id' => $rombel_id,
            'tahun_id' => $tahun_id
        ])->result();
        $report_sources = $this->_get_koku_report_sources($tahun_id, $rombel_id);
        $data['report_scores'] = $this->_calculate_report_scores($students, $report_sources);

        $this->load->view('head', $data);
        $this->load->view('kokurikuler/input_nilai', $data);
        $this->load->view('footer', $data);
    }

    private function _ensure_nilai_rapor_table()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS tbl_kokurikuler_nilai_rapor (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            tahun_id INT NOT NULL,
            rombel_id INT NOT NULL,
            nim VARCHAR(30) NOT NULL,
            kategori VARCHAR(30) NOT NULL DEFAULT '',
            literasi_skor TINYINT NULL,
            numerasi_skor TINYINT NULL,
            dimensi_lulusan TEXT NULL,
            tema_kegiatan VARCHAR(255) NULL,
            deskripsi TEXT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY uq_kokurikuler_rapor_siswa (tahun_id, rombel_id, nim)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Upgrade rows created by earlier versions of the report form.
        if (!$this->db->field_exists('literasi_skor', 'tbl_kokurikuler_nilai_rapor')) {
            $this->db->query('ALTER TABLE tbl_kokurikuler_nilai_rapor ADD literasi_skor TINYINT NULL AFTER kategori');
        }
        if (!$this->db->field_exists('numerasi_skor', 'tbl_kokurikuler_nilai_rapor')) {
            $this->db->query('ALTER TABLE tbl_kokurikuler_nilai_rapor ADD numerasi_skor TINYINT NULL AFTER literasi_skor');
        }
    }

    /** Convert every entered meeting observation to the 3–5 report rubric. */
    private function _get_koku_quiz_details($tahun_id, $rombel_id = null)
    {
        $rows = $this->db->select('h.siswa_nim, h.skor, k.id AS kuis_id, k.judul, k.koku_kategori')
            ->from('tbl_kuis_hasil h')
            ->join('tbl_kuis k', 'k.id = h.kuis_id')
            ->join('tbl_siswa s', 's.nim = h.siswa_nim')
            ->join('tbl_rombel r', 'r.rombel_id = s.rombel_id')
            ->where('k.is_koku', 1)
            ->where('k.koku_tahun_id', (int) $tahun_id)
            ->where('r.tahun_id', (int) $tahun_id)
            ->where('s.status', '1')
            ->where('h.status', 'selesai')
            ->where('h.skor >=', 0)
            ->where('h.skor <=', 100);
        if ($rombel_id !== null) {
            $this->db->where('s.rombel_id', (int) $rombel_id);
        }
        $this->db->group_start()
            ->where('k.koku_rombel IS NULL', null, false)
            ->or_where('k.koku_rombel', '');
        if ($rombel_id !== null) {
            $this->db->or_where('FIND_IN_SET(' . (int) $rombel_id . ', k.koku_rombel) >', 0, false);
        } else {
            $this->db->or_where('FIND_IN_SET(s.rombel_id, k.koku_rombel) >', 0, false);
        }
        $rows = $this->db->group_end()->get()->result();

        $details = [];
        foreach ($rows as $row) {
            $category = strtolower(trim((string) $row->koku_kategori));
            if ($category !== 'literasi' && $category !== 'numerasi') continue;
            $details[$row->siswa_nim][$category][] = [
                'kuis_id' => (int) $row->kuis_id,
                'judul' => (string) $row->judul,
                'skor' => (float) $row->skor,
                'arsip' => false
            ];
        }

        // Keep the recovered Numerasi Quis 1 results visible even though its parent quiz row was deleted.
        if (!$this->db->get_where('tbl_kuis', ['id' => 250])->row()) {
            $archived_rows = $this->db->select('h.siswa_nim, h.skor')
                ->from('tbl_kuis_hasil h')
                ->join('tbl_siswa s', 's.nim = h.siswa_nim')
                ->join('tbl_rombel r', 'r.rombel_id = s.rombel_id')
                ->where('h.kuis_id', 250)
                ->where('h.status', 'selesai')
                ->where('h.skor >=', 0)
                ->where('h.skor <=', 100)
                ->where('s.status', '1')
                ->where('r.tahun_id', (int) $tahun_id);
            if ($rombel_id !== null) {
                $this->db->where('s.rombel_id', (int) $rombel_id);
            }
            foreach ($this->db->get()->result() as $row) {
                $details[$row->siswa_nim]['numerasi'][] = [
                    'kuis_id' => 250,
                    'judul' => 'Numerasi Quis 1',
                    'skor' => (float) $row->skor,
                    'arsip' => true
                ];
            }
        }
        return $details;
    }

    private function _get_koku_report_sources($tahun_id, $rombel_id = null)
    {
        $this->load->model('Numerasi_model');
        $allowed_rombels = $rombel_id === null ? [] : [(int) $rombel_id];
        $literasi_rows = $this->Numerasi_model->get_rekap_literasi_all_siswa($allowed_rombels);
        $numerasi_rows = $this->Numerasi_model->get_rekap_all_siswa($allowed_rombels);
        $literasi = [];
        $numerasi = [];
        foreach ($literasi_rows as $row) {
            $literasi[$row->nim] = $row->literasi_data;
        }
        foreach ($numerasi_rows as $row) {
            $numerasi[$row->nim] = [
                'tuntas_count' => (int) $row->tuntas_count,
                'observed' => !empty($row->numerasi_observed)
            ];
        }

        $quiz_details = $this->_get_koku_quiz_details($tahun_id, $rombel_id);
        $quiz_scores = [];
        foreach ($quiz_details as $nim => $categories) {
            foreach ($categories as $category => $items) {
                foreach ($items as $item) $quiz_scores[$nim][$category][] = (float) $item['skor'];
            }
        }

        return [
            'literasi' => $literasi,
            'numerasi' => $numerasi,
            'quizzes' => $quiz_scores,
            'quiz_details' => $quiz_details
        ];
    }

    public function rekap_nilai_rapor()
    {
        if ($this->session->userdata('level') !== 'administrator') {
            show_error('Halaman rekap seluruh kelas hanya dapat diakses administrator.', 403);
            return;
        }

        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? (int) $tahun_aktif->tahun_id : 0;
        $students = $this->db->select('s.nim, s.nisn, s.nama, s.jenis_kelamin, s.rombel_id, r.rombel_nama')
            ->from('tbl_siswa s')
            ->join('tbl_rombel r', 'r.rombel_id = s.rombel_id')
            ->where('s.status', '1')
            ->where('r.tahun_id', $tahun_id)
            ->order_by("CASE WHEN r.kelas = 'X' THEN 1 WHEN r.kelas = 'XI' THEN 2 WHEN r.kelas = 'XII' THEN 3 ELSE 4 END", 'ASC')
            ->order_by('r.no_urut', 'ASC')
            ->order_by('s.nama', 'ASC')
            ->get()->result();

        $this->_ensure_nilai_rapor_table();
        $saved_rows = $this->db->get_where('tbl_kokurikuler_nilai_rapor', ['tahun_id' => $tahun_id])->result();
        $saved_map = [];
        foreach ($saved_rows as $row) {
            $saved_map[$row->nim] = $row;
        }

        $data['tahun_aktif'] = $tahun_aktif;
        $data['students'] = $students;
        $report_sources = $this->_get_koku_report_sources($tahun_id);
        $data['report_scores'] = $this->_calculate_report_scores($students, $report_sources);
        $data['literasi_rekap'] = $report_sources['literasi'];
        $data['numerasi_rekap'] = $report_sources['numerasi'];
        $data['quiz_details'] = $report_sources['quiz_details'];
        $data['saved_reports'] = $saved_map;
        $this->load->view('head', $data);
        $this->load->view('kokurikuler/rekap_nilai_rapor', $data);
        $this->load->view('footer', $data);
    }

    private function _calculate_report_scores($students, $sources)
    {
        $literasi_map = $sources['literasi'] ?? [];
        $numerasi_map = $sources['numerasi'] ?? [];
        $quiz_scores = $sources['quizzes'] ?? [];
        $scores = [];
        foreach ($students as $student) {
            $literasi_raw = [];
            $literasi_rekap = $literasi_map[$student->nim] ?? null;
            if (is_array($literasi_rekap) && isset($literasi_rekap['skor_akhir']) && is_numeric($literasi_rekap['skor_akhir'])) {
                $literasi_raw[] = (float) $literasi_rekap['skor_akhir'];
            }
            $numerasi_rekap = $numerasi_map[$student->nim] ?? null;
            $numerasi_rekap_scores = [];
            if (!empty($numerasi_rekap['observed'])) {
                $tuntas = (int) ($numerasi_rekap['tuntas_count'] ?? 0);
                $numerasi_rekap_scores[] = $tuntas >= 7 ? 5 : ($tuntas >= 4 ? 4 : 3);
            }
            $student_quizzes = $quiz_scores[$student->nim] ?? [];
            foreach (($student_quizzes['literasi'] ?? []) as $quiz_score) {
                $literasi_raw[] = (float) $quiz_score;
            }
            foreach (($student_quizzes['numerasi'] ?? []) as $quiz_score) {
                $quiz_score = (float) $quiz_score;
                $numerasi_rekap_scores[] = $quiz_score >= 85 ? 5 : ($quiz_score >= 70 ? 4 : 3);
            }

            $literasi_average = count($literasi_raw) ? array_sum($literasi_raw) / count($literasi_raw) : null;
            $numerasi_average = count($numerasi_rekap_scores) ? array_sum($numerasi_rekap_scores) / count($numerasi_rekap_scores) : null;
            $literasi_level = $literasi_average === null ? null : ($literasi_average >= 85 ? 5 : ($literasi_average >= 70 ? 4 : 3));
            $numerasi_level = $numerasi_average === null ? null : (int) round($numerasi_average, 0, PHP_ROUND_HALF_UP);

            $final_level = null;
            $needs_review = false;
            if ($literasi_level !== null && $numerasi_level !== null) {
                if ($literasi_level === 5 && $numerasi_level === 5) {
                    $final_level = 5;
                } elseif ($literasi_level >= 4 && $numerasi_level >= 4) {
                    $final_level = 4;
                } elseif (($literasi_level === 5 && $numerasi_level === 3) || ($literasi_level === 3 && $numerasi_level === 5)) {
                    $final_level = 4;
                    $needs_review = true;
                } else {
                    $final_level = 3;
                }
            }

            $scores[$student->nim] = [
                'literasi_raw' => $literasi_average,
                'numerasi_raw' => $numerasi_average,
                'literasi_skor' => $literasi_level,
                'numerasi_skor' => $numerasi_level,
                'kategori' => $final_level === null ? '' : ($final_level === 5 ? 'Sangat Baik' : ($final_level === 4 ? 'Baik' : 'Cukup Baik')),
                'needs_review' => $needs_review,
                'literasi_rekap_count' => isset($literasi_rekap['skor_akhir']) ? 1 : 0,
                'literasi_quiz_count' => count($student_quizzes['literasi'] ?? []),
                'numerasi_rekap_count' => !empty($numerasi_rekap['observed']) ? 1 : 0,
                'numerasi_quiz_count' => count($student_quizzes['numerasi'] ?? [])
            ];
        }
        return $scores;
    }

    public function ajax_simpan_nilai_rapor()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $rombel_id = (int) $this->input->post('rombel_id');
        $tahun_id = (int) $this->input->post('tahun_id');
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        if (!$rombel || !$tahun_aktif || (int) $tahun_aktif->tahun_id !== $tahun_id) {
            show_error('Data kelas atau tahun ajaran tidak valid.', 400);
            return;
        }

        $user_roles = [
            strtolower((string) $this->session->userdata('level')),
            strtolower((string) $this->session->userdata('current_role'))
        ];
        if (array_intersect($user_roles, ['admin', 'superadmin', 'administrator'])) {
            // Administrators may save reports for every class.
        } elseif (in_array('guru', $user_roles, true) || in_array('guru_umum', $user_roles, true)) {
            $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
            $guru_id = $guru ? (is_array($guru) ? $guru['guru_id'] : $guru->guru_id) : 0;
            $assigned = $guru_id ? $this->db->get_where('tbl_kokurikuler_tugas', [
                'rombel_id' => $rombel_id,
                'guru_id' => $guru_id
            ])->row() : null;
            if (!$assigned) {
                show_error('Anda tidak memiliki hak akses ke kelas ini.', 403);
                return;
            }
        } else {
            show_error('Akses ditolak.', 403);
            return;
        }

        $rows = json_decode((string) $this->input->post('rows'), true);
        if (!is_array($rows)) {
            show_error('Data laporan tidak valid.', 400);
            return;
        }

        $allowed = ['Sangat Baik', 'Baik', 'Cukup Baik'];
        $students = $this->db->where(['rombel_id' => $rombel_id, 'status' => '1'])->get('tbl_siswa')->result();
        $journal_rows = $this->db->get_where('tbl_kokurikuler_jurnal_mingguan', [
            'rombel_id' => $rombel_id,
            'tahun_id' => $tahun_id
        ])->result();
        $journal_map = [];
        foreach ($journal_rows as $journal_row) {
            $journal_map[$journal_row->nim][$journal_row->minggu_ke] = $journal_row;
        }
        $report_sources = $this->_get_koku_report_sources($tahun_id, $rombel_id);
        $score_map = $this->_calculate_report_scores($students, $report_sources);
        $this->_ensure_nilai_rapor_table();
        $this->db->trans_start();
        foreach ($rows as $item) {
            if (!is_array($item) || empty($item['nim'])) {
                continue;
            }
            $student = $this->db->get_where('tbl_siswa', [
                'nim' => (string) $item['nim'],
                'rombel_id' => $rombel_id,
                'status' => '1'
            ])->row();
            if (!$student) {
                continue;
            }

            $score = $score_map[$student->nim] ?? null;
            $kategori = $score && in_array($score['kategori'], $allowed, true) ? $score['kategori'] : '';
            $dimensi = trim(strip_tags((string) ($item['dimensi'] ?? '')));
            $tema = trim(strip_tags((string) ($item['tema'] ?? '')));
            $deskripsi = '';
            if ($kategori !== '' && $dimensi !== '' && $tema !== '') {
                $deskripsi = 'Ananda ' . trim((string) $student->nama)
                    . ' menunjukkan perkembangan perilaku yang ' . $kategori
                    . ', terutama pada dimensi lulusan: ' . $dimensi
                    . ', yang diamati selama kegiatan kokurikuler dengan tema kegiatan: "' . $tema
                    . '". Terus lanjutkan dedikasi dan inisiatif positif ini untuk mencapai potensi terbaik!';
            }

            $this->db->replace('tbl_kokurikuler_nilai_rapor', [
                'tahun_id' => $tahun_id,
                'rombel_id' => $rombel_id,
                'nim' => (string) $student->nim,
                'kategori' => $kategori,
                'literasi_skor' => $score['literasi_skor'] ?? null,
                'numerasi_skor' => $score['numerasi_skor'] ?? null,
                'dimensi_lulusan' => $dimensi,
                'tema_kegiatan' => $tema,
                'deskripsi' => $deskripsi,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        $this->db->trans_complete();

        $ok = $this->db->trans_status();
        $this->output->set_content_type('application/json')->set_output(json_encode([
            'status' => $ok ? 'success' : 'error',
            'message' => $ok ? 'Laporan nilai rapor berhasil disimpan.' : 'Gagal menyimpan laporan nilai rapor.'
        ]));
    }

    /**
     * AJAX save jurnal mingguan
     */
    public function ajax_simpan_jurnal_mingguan()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');

        $nim = $this->input->post('nim');
        $rombel_id = $this->input->post('rombel_id');
        $minggu_ke = $this->input->post('minggu_ke');
        $type = $this->input->post('type'); // 'literasi' or 'numerasi'
        $value = $this->input->post('value'); // 1 or 0

        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        // Check if exists
        $exist = $this->db->get_where('tbl_kokurikuler_jurnal_mingguan', [
            'nim' => $nim,
            'tahun_id' => $tahun_id,
            'minggu_ke' => $minggu_ke
        ])->row();

        if ($exist) {
            $this->db->where('id', $exist->id);
            $this->db->update('tbl_kokurikuler_jurnal_mingguan', [
                $type => $value
            ]);
        } else {
            $this->db->insert('tbl_kokurikuler_jurnal_mingguan', [
                'nim' => $nim,
                'rombel_id' => $rombel_id,
                'tahun_id' => $tahun_id,
                'minggu_ke' => $minggu_ke,
                $type => $value
            ]);
        }

        echo json_encode(['status' => 'success']);
    }

    /**
     * Attendance entry workspace for co-curricular activities
     */
    public function proses_absen($rombel_id) {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Rombel tidak ditemukan!');
            redirect('kokurikuler/nilai');
            return;
        }

        // Verify permission if teacher
        if ($level == 'guru') {
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if (!$guru) {
                $this->session->set_flashdata('error', 'Data guru tidak ditemukan!');
                redirect('home');
                return;
            }
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;

            $check = $this->db->get_where('tbl_kokurikuler_tugas', [
                'rombel_id' => $rombel_id,
                'guru_id' => $guru_id
            ])->row();

            if (!$check) {
                $this->session->set_flashdata('error', 'Akses ditolak!');
                redirect('kokurikuler/nilai');
                return;
            }
        }

        $pertemuan_ke = $this->input->get('pertemuan') ?: 1;
        $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');

        // Get students in this rombel
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'ASC');
        $students = $this->db->get('tbl_siswa')->result();

        // Get existing attendance logs for this pertemuan_ke
        $attendance = [];
        $existing = $this->db->get_where('tbl_kokurikuler_absensi', [
            'rombel_id' => $rombel_id,
            'pertemuan_ke' => $pertemuan_ke
        ])->result();

        foreach ($existing as $e) {
            $attendance[$e->siswa_nim] = $e;
        }

        $data['rombel'] = $rombel;
        $data['students'] = $students;
        $data['attendance'] = $attendance;
        $data['pertemuan_ke'] = $pertemuan_ke;
        $data['tanggal'] = $tanggal;

        $this->load->view('head', $data);
        $this->load->view('kokurikuler/proses_absen', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Save Attendance logs
     */
    public function simpan_absen() {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        $rombel_id = $this->input->post('rombel_id');
        $pertemuan_ke = $this->input->post('pertemuan_ke');
        $tanggal = $this->input->post('tanggal');
        $status = $this->input->post('status'); // array keyed by nim
        $keterangan = $this->input->post('keterangan'); // array keyed by nim

        if (empty($rombel_id) || empty($pertemuan_ke) || empty($tanggal)) {
            $this->session->set_flashdata('error', 'Parameter input tidak lengkap!');
            redirect('kokurikuler/nilai');
            return;
        }

        // Get guru_id
        $guru_id = 0;
        if ($level == 'guru') {
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if ($guru) {
                $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
            }
        } else {
            // Admin fallback
            $guru_id = 1;
        }

        if (!empty($status)) {
            foreach ($status as $nim => $stat_val) {
                $ket_val = isset($keterangan[$nim]) ? $keterangan[$nim] : '';

                // Check if exists
                $exist = $this->db->get_where('tbl_kokurikuler_absensi', [
                    'rombel_id' => $rombel_id,
                    'siswa_nim' => $nim,
                    'pertemuan_ke' => $pertemuan_ke
                ])->row();

                $data = [
                    'guru_id' => $guru_id,
                    'tanggal' => $tanggal,
                    'status' => $stat_val,
                    'keterangan' => $ket_val
                ];

                if ($exist) {
                    $this->db->where('id', $exist->id);
                    $this->db->update('tbl_kokurikuler_absensi', $data);
                } else {
                    $data['rombel_id'] = $rombel_id;
                    $data['siswa_nim'] = $nim;
                    $data['pertemuan_ke'] = $pertemuan_ke;
                    $this->db->insert('tbl_kokurikuler_absensi', $data);
                }
            }
            $this->session->set_flashdata('success', 'Presensi kehadiran Ko-Kurikuler berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Data presensi kosong.');
        }

        redirect("kokurikuler/proses_absen/{$rombel_id}?pertemuan={$pertemuan_ke}&tanggal={$tanggal}");
    }

    /**
     * Attendance matrix recap for co-curricular activities
     */
    public function rekap_absen($rombel_id) {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Rombel tidak ditemukan!');
            redirect('kokurikuler/nilai');
            return;
        }

        // Verify permission if teacher
        if ($level == 'guru') {
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if (!$guru) {
                $this->session->set_flashdata('error', 'Data guru tidak ditemukan!');
                redirect('home');
                return;
            }
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;

            $check = $this->db->get_where('tbl_kokurikuler_tugas', [
                'rombel_id' => $rombel_id,
                'guru_id' => $guru_id
            ])->row();

            if (!$check) {
                $this->session->set_flashdata('error', 'Akses ditolak!');
                redirect('kokurikuler/nilai');
                return;
            }
        }

        // Get students in this rombel
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('status', '1');
        $this->db->order_by('nama', 'ASC');
        $students_raw = $this->db->get('tbl_siswa')->result();

        // Get all co-curricular attendance logs for this rombel
        $attendance_raw = $this->db->get_where('tbl_kokurikuler_absensi', [
            'rombel_id' => $rombel_id
        ])->result();

        // Build attendance map: [nim][pertemuan_ke] = status
        $attendance_map = [];
        foreach ($attendance_raw as $a) {
            if (!isset($attendance_map[$a->siswa_nim])) {
                $attendance_map[$a->siswa_nim] = [];
            }
            $attendance_map[$a->siswa_nim][$a->pertemuan_ke] = $a->status;
        }

        $students = [];
        foreach ($students_raw as $s) {
            $record = [
                'nim' => $s->nim,
                'nama' => $s->nama,
                'jenis_kelamin' => $s->jenis_kelamin,
                'absensi' => []
            ];

            for ($i = 1; $i <= 20; $i++) {
                $record['absensi'][$i] = isset($attendance_map[$s->nim][$i]) ? $attendance_map[$s->nim][$i] : '-';
            }

            $students[] = $record;
        }

        $data['rombel'] = $rombel;
        $data['students'] = $students;

        $this->load->view('head', $data);
        $this->load->view('kokurikuler/rekap_absen', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Daily journal dashboard for co-curricular activities
     */
    public function jurnal($rombel_id) {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Rombel tidak ditemukan!');
            redirect('kokurikuler/nilai');
            return;
        }

        // Verify permission if teacher
        if ($level == 'guru') {
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if (!$guru) {
                $this->session->set_flashdata('error', 'Data guru tidak ditemukan!');
                redirect('home');
                return;
            }
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;

            $check = $this->db->get_where('tbl_kokurikuler_tugas', [
                'rombel_id' => $rombel_id,
                'guru_id' => $guru_id
            ])->row();

            if (!$check) {
                $this->session->set_flashdata('error', 'Akses ditolak!');
                redirect('kokurikuler/nilai');
                return;
            }
        }

        // Get all journal logs for this rombel
        $this->db->select('j.*, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_kokurikuler_jurnal j');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('j.rombel_id', $rombel_id);
        $this->db->order_by('j.pertemuan_ke', 'ASC');
        $journals = $this->db->get()->result();

        $data['rombel'] = $rombel;
        $data['journals'] = $journals;

        $this->load->view('head', $data);
        $this->load->view('kokurikuler/jurnal', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Save/Update daily journal log
     */
    public function simpan_jurnal() {
        $level = $this->session->userdata('level');
        $username = $this->session->userdata('username');

        $id = $this->input->post('id');
        $rombel_id = $this->input->post('rombel_id');
        $pertemuan_ke = $this->input->post('pertemuan_ke');
        $tanggal = $this->input->post('tanggal');
        $tema = $this->input->post('tema');
        $kegiatan = $this->input->post('kegiatan');
        $catatan = $this->input->post('catatan');
        $hambatan_solusi = $this->input->post('hambatan_solusi');

        if (empty($rombel_id) || empty($pertemuan_ke) || empty($tanggal) || empty($tema) || empty($kegiatan)) {
            $this->session->set_flashdata('error', 'Kolom wajib diisi!');
            redirect('kokurikuler/nilai');
            return;
        }

        // Get guru_id
        $guru_id = 0;
        if ($level == 'guru') {
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if ($guru) {
                $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
            }
        } else {
            // Admin fallback
            $guru_id = 1;
        }

        // Check unique constraint if new entry (no ID provided)
        if (empty($id)) {
            $exist = $this->db->get_where('tbl_kokurikuler_jurnal', [
                'rombel_id' => $rombel_id,
                'pertemuan_ke' => $pertemuan_ke
            ])->row();

            if ($exist) {
                $this->session->set_flashdata('error', "Jurnal untuk Pertemuan Ke-{$pertemuan_ke} sudah ada!");
                redirect('kokurikuler/jurnal/' . $rombel_id);
                return;
            }
        }

        $data = [
            'rombel_id' => $rombel_id,
            'guru_id' => $guru_id,
            'tanggal' => $tanggal,
            'pertemuan_ke' => $pertemuan_ke,
            'tema' => $tema,
            'kegiatan' => $kegiatan,
            'catatan' => $catatan,
            'hambatan_solusi' => $hambatan_solusi
        ];

        if (!empty($id)) {
            $this->db->where('id', $id);
            $this->db->update('tbl_kokurikuler_jurnal', $data);
            $this->session->set_flashdata('success', 'Jurnal harian berhasil diperbarui!');
        } else {
            $this->db->insert('tbl_kokurikuler_jurnal', $data);
            $this->session->set_flashdata('success', 'Jurnal harian baru berhasil ditambahkan!');
        }

        redirect('kokurikuler/jurnal/' . $rombel_id);
    }

    /**
     * Delete daily journal log
     */
    public function delete_jurnal($id) {
        $level = $this->session->userdata('level');
        
        $exist = $this->db->get_where('tbl_kokurikuler_jurnal', ['id' => $id])->row();
        if (!$exist) {
            $this->session->set_flashdata('error', 'Data jurnal tidak ditemukan.');
            redirect('kokurikuler/nilai');
            return;
        }

        $rombel_id = $exist->rombel_id;

        if ($this->db->delete('tbl_kokurikuler_jurnal', ['id' => $id])) {
            $this->session->set_flashdata('success', 'Jurnal harian berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus jurnal harian.');
        }

        redirect('kokurikuler/jurnal/' . $rombel_id);
    }

    // ==========================================
    // NUMERASI HAFALAN AJAX ENDPOINTS & REKAP
    // ==========================================
    private function _is_koordinator_any() {
        $level = $this->session->userdata('level');
        if ($level == 'administrator') return true;
        if ($level == 'guru') {
            $username = $this->session->userdata('username');
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if (!$guru) return false;
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
            
            $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
            $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;
            
            $this->db->join('tbl_rombel r', 'tbl_kokurikuler_tugas.rombel_id = r.rombel_id');
            $this->db->where('tbl_kokurikuler_tugas.guru_id', $guru_id);
            $this->db->where('r.tahun_id', $tahun_id);
            $count = $this->db->count_all_results('tbl_kokurikuler_tugas');
            return $count > 0;
        }
        return false;
    }

    private function _get_assigned_rombels() {
        $level = $this->session->userdata('level');
        if ($level == 'administrator') {
            return []; // Empty means all allowed
        }
        if ($level == 'guru') {
            $username = $this->session->userdata('username');
            $this->load->model('Guru_model');
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if (!$guru) return [-1];
            $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
            
            $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
            $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;
            
            $this->db->select('t.rombel_id');
            $this->db->from('tbl_kokurikuler_tugas t');
            $this->db->join('tbl_rombel r', 't.rombel_id = r.rombel_id');
            $this->db->where('t.guru_id', $guru_id);
            $this->db->where('r.tahun_id', $tahun_id);
            $result = $this->db->get()->result();
            
            $allowed = [];
            foreach ($result as $row) {
                $allowed[] = $row->rombel_id;
            }
            return empty($allowed) ? [-1] : array_unique($allowed);
        }
        return [-1];
    }

    public function rekap_numerasi() {
        if (!$this->_is_koordinator_any()) {
            $this->session->set_flashdata('error', 'Akses ditolak! Hanya koordinator yang dapat melihat rekap.');
            redirect('kokurikuler/nilai');
        }
        $data['judul'] = 'Rekap Hafalan Numerasi';
        $this->load->model('Numerasi_model');
        $allowed_rombels = $this->_get_assigned_rombels();
        $data['rekap'] = $this->Numerasi_model->get_rekap_all_siswa($allowed_rombels);
        
        $this->load->view('head', $data);
        $this->load->view('kokurikuler/rekap_numerasi', $data);
        $this->load->view('footer');
    }

    public function export_pdf_numerasi() {
        if (!$this->_is_koordinator_any()) {
            $this->session->set_flashdata('error', 'Akses ditolak! Hanya koordinator yang dapat melihat rekap.');
            redirect('kokurikuler/nilai');
        }
        
        $kelas = $this->input->get('kelas');
        $data['judul'] = 'Rekap Hafalan Numerasi' . ($kelas ? ' - Kelas ' . $kelas : '');
        $data['kelas_filter'] = $kelas;
        
        $this->load->model('Numerasi_model');
        $allowed_rombels = $this->_get_assigned_rombels();
        $semua_rekap = $this->Numerasi_model->get_rekap_all_siswa($allowed_rombels);
        
        if (!empty($kelas)) {
            $filtered_rekap = [];
            foreach ($semua_rekap as $r) {
                if ($r->kelas === $kelas) {
                    $filtered_rekap[] = $r;
                }
            }
            $data['rekap'] = $filtered_rekap;
        } else {
            $data['rekap'] = $semua_rekap;
        }
        
        // Load Dompdf wrapper
        $this->load->library('pdf');
        $html = $this->load->view('kokurikuler/export_pdf_numerasi', $data, true);
        
        $filename = 'Rekap_Numerasi' . ($kelas ? '_' . $kelas : '_Semua_Kelas') . '_' . date('Ymd_His');
        $this->pdf->createPDF($html, $filename, false);
    }

    public function rekap_literasi() {
        if (!$this->_is_koordinator_any()) {
            $this->session->set_flashdata('error', 'Akses ditolak! Hanya koordinator yang dapat melihat rekap.');
            redirect('kokurikuler/nilai');
        }
        $data['judul'] = 'Rekap Penilaian Literasi';
        $this->load->model('Numerasi_model');
        $allowed_rombels = $this->_get_assigned_rombels();
        $data['rekap'] = $this->Numerasi_model->get_rekap_literasi_all_siswa($allowed_rombels);
        
        $this->load->view('head', $data);
        $this->load->view('kokurikuler/rekap_literasi', $data);
        $this->load->view('footer');
    }

    public function get_hafalan_siswa() {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $nim = $this->input->post('nim');
        
        $this->load->model('Numerasi_model');
        $data = $this->Numerasi_model->get_hafalan_by_nim($nim);
        
        echo json_encode(['status' => 'success', 'data' => $data]);
    }

    public function simpan_hafalan_siswa() {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        
        $nim = $this->input->post('nim');
        $perkalian = $this->input->post('perkalian');
        $status_lancar = $this->input->post('status_lancar');
        $keterangan = $this->input->post('keterangan');
        $paraf_guru = $this->session->userdata('nama') ?: 'Guru';

        $this->load->model('Numerasi_model');
        $result = $this->Numerasi_model->save_hafalan($nim, $perkalian, $status_lancar, $keterangan, $paraf_guru);

        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Berhasil disimpan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan']);
        }
    }

    public function simpan_catatan_numerasi() {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $nim = $this->input->post('nim');
        $catatan = $this->input->post('catatan');
        $this->load->model('Numerasi_model');
        $result = $this->Numerasi_model->save_catatan($nim, $catatan);
        echo json_encode(['status' => $result ? 'success' : 'error']);
    }

    // ==========================================
    // MANAJEMEN KUIS KO-KURIKULER (CBT)
    // ==========================================
    public function kelola_quiz() {
        if (!$this->_is_koordinator_any() && !is_cli()) {
            $this->session->set_flashdata('error', 'Akses ditolak! Hanya koordinator yang dapat mengelola quiz.');
            redirect('kokurikuler/nilai');
            return;
        }

        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        $this->load->model('Kuis_model');
        $data['quizzes'] = $this->Kuis_model->get_all_koku_quizzes($tahun_id);
        if ($this->session->userdata('level') === 'administrator') {
            $quiz_250_exists = false;
            foreach ($data['quizzes'] as $quiz) {
                if ((int) $quiz->id === 250) $quiz_250_exists = true;
            }
            if (!$quiz_250_exists) {
                $archive = $this->db->select("COUNT(DISTINCT h.siswa_nim) AS total_peserta, COUNT(DISTINCT IF(h.status = 'selesai', h.siswa_nim, NULL)) AS peserta_selesai, COUNT(DISTINCT s.rombel_id) AS total_kelas, MIN(h.created_at) AS pengerjaan_pertama, MAX(h.created_at) AS pengerjaan_terakhir", false)
                    ->from('tbl_kuis_hasil h')
                    ->join('tbl_siswa s', 's.nim = h.siswa_nim', 'left')
                    ->where('h.kuis_id', 250)
                    ->get()->row();
                if ($archive && (int) $archive->total_peserta > 0) {
                    $archive->id = 250;
                    $archive->judul = 'Numerasi Quis 1';
                    $archive->koku_kategori = 'Numerasi';
                    $archive->pembuat = 'Arsip kuis terhapus';
                    $archive->total_soal = 0;
                    $archive->arsip_terhapus = true;
                    array_unshift($data['quizzes'], $archive);
                }
            }
        }
        $data['tahun_id'] = $tahun_id;
        $data['rombel_list'] = $this->db->get_where('tbl_rombel', ['tahun_id' => $tahun_id])->result();

        error_reporting(E_ALL);
        ini_set('display_errors', '1');

        $this->load->view('head', $data);
        $this->load->view('kokurikuler/kelola_quiz', $data);
        $this->load->view('footer', $data);
    }

    public function ubah_status_kuis($id, $aksi) {
        if (!$this->_is_koordinator_any()) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('kokurikuler/nilai');
            return;
        }

        $this->load->model('Kuis_model');
        $kuis = $this->Kuis_model->get_kuis_by_id($id);
        if (!$kuis || $kuis->is_koku != 1) {
            $this->session->set_flashdata('error', 'Quiz tidak ditemukan.');
            redirect('kokurikuler/kelola_quiz');
            return;
        }

        $now = date('Y-m-d H:i:s');
        $data = [];
        
        if ($aksi == 'mulai') {
            $data['waktu_mulai'] = $now;
            // Jika waktu selesai sebelumnya sudah terlewat atau terlalu dekat, set waktu selesai ke (sekarang + durasi)
            if (strtotime($kuis->waktu_selesai) <= strtotime($now)) {
                $durasi_menit = (int)$kuis->durasi_menit;
                $data['waktu_selesai'] = date('Y-m-d H:i:s', strtotime("+$durasi_menit minutes"));
            }
            $msg = 'Quiz berhasil dimulai sekarang!';
        } elseif ($aksi == 'selesai') {
            $data['waktu_selesai'] = $now;
            if ($kuis->waktu_mulai > $now) {
                $data['waktu_mulai'] = $now;
            }
            $msg = 'Quiz berhasil diakhiri sekarang!';
        } else {
            redirect('kokurikuler/kelola_quiz');
            return;
        }

        $this->Kuis_model->update_kuis($id, $data);
        $this->session->set_flashdata('success', $msg);
        redirect('kokurikuler/kelola_quiz');
    }

    public function simpan_quiz() {
        if (!$this->_is_koordinator_any()) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('kokurikuler/nilai');
            return;
        }

        $id = $this->input->post('id');
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : 0;

        $guru_id = 0;
        $username = $this->session->userdata('username');
        if ($this->session->userdata('level') == 'guru') {
            $guru = $this->Guru_model->get_guru_by_nip($username);
            if ($guru) $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
        } else {
            $guru_id = 1;
        }

        $data = [
            'jadwal_id' => 0, // Dummy
            'is_koku' => 1,
            'koku_tahun_id' => $tahun_id,
            'koku_kategori' => $this->input->post('koku_kategori'),
            'judul' => $this->input->post('judul'),
            'durasi_menit' => $this->input->post('durasi_menit'),
            'waktu_mulai' => str_replace('T', ' ', $this->input->post('waktu_mulai')),
            'waktu_selesai' => str_replace('T', ' ', $this->input->post('waktu_selesai')),
            'deskripsi' => '',
            'limit_soal' => $this->input->post('limit_soal') ? (int) $this->input->post('limit_soal') : 0,
            'random_soal' => $this->input->post('random_soal') ? 1 : 0,
            'random_opsi' => $this->input->post('random_opsi') ? 1 : 0,
            'tampilkan_nilai' => $this->input->post('tampilkan_nilai') ? 1 : 0,
            'require_guru_izin' => $this->input->post('require_guru_izin') ? 1 : 0,
            'tipe_kuis' => 'reguler',
            'token' => $this->input->post('token') ?: '',
            'koku_rombel' => $this->input->post('koku_rombel') ? implode(',', $this->input->post('koku_rombel')) : NULL,
            'guru_id' => $guru_id
        ];

        $this->load->model('Kuis_model');
        if (empty($id)) {
            $this->Kuis_model->insert_kuis($data);
            $this->session->set_flashdata('success', 'Quiz Ko-kurikuler berhasil dibuat.');
        } else {
            $this->Kuis_model->update_kuis($id, $data);
            $this->session->set_flashdata('success', 'Quiz Ko-kurikuler berhasil diperbarui.');
        }
        redirect('kokurikuler/kelola_quiz');
    }

    public function delete_quiz($id) {
        if (!$this->_is_koordinator_any()) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('kokurikuler/nilai');
            return;
        }

        $id = (int) $id;
        $this->load->model('Kuis_model');
        $kuis = $this->Kuis_model->get_kuis_by_id($id);
        if (!$kuis) {
            $this->session->set_flashdata('error', 'Quiz tidak ditemukan.');
            redirect('kokurikuler/kelola_quiz');
            return;
        }

        if ($this->Kuis_model->has_student_data($id)) {
            $this->session->set_flashdata('error', 'Kuis tidak dapat dihapus karena sudah terdapat isi data pengerjaan/hasil kuis siswa.');
            redirect('kokurikuler/kelola_quiz');
            return;
        }

        if ($this->Kuis_model->delete_kuis($id)) {
            $this->session->set_flashdata('success', 'Quiz Ko-kurikuler berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Kuis tidak dapat dihapus karena sudah terdapat isi data pengerjaan/hasil kuis siswa atau gagal diproses.');
        }
        redirect('kokurikuler/kelola_quiz');
    }

    public function detail_kuis($id) {
        if (!$this->_is_koordinator_any()) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('kokurikuler/nilai');
            return;
        }

        $this->load->model('Kuis_model');
        $kuis = $this->Kuis_model->get_kuis_by_id($id);
        if (!$kuis || $kuis->is_koku != 1) {
            $this->session->set_flashdata('error', 'Quiz tidak ditemukan.');
            redirect('kokurikuler/kelola_quiz');
            return;
        }

        $data['kuis'] = $kuis;
        $data['soal'] = $this->Kuis_model->get_soal_by_kuis($id);
        
        $this->load->view('head', $data);
        $this->load->view('kokurikuler/kelola_soal_quiz', $data);
        $this->load->view('footer', $data);
    }

    public function preview_kuis($id) {
        if (!$this->_is_koordinator_any()) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('kokurikuler/nilai');
            return;
        }

        $this->load->model('Kuis_model');
        $kuis = $this->Kuis_model->get_kuis_by_id($id);
        if (!$kuis) {
            $this->session->set_flashdata('error', 'Quiz tidak ditemukan.');
            redirect('kokurikuler/kelola_quiz');
            return;
        }

        $all_soal = $this->Kuis_model->get_soal_by_kuis($id);
        if (empty($all_soal)) {
            $this->session->set_flashdata('error', 'Belum ada soal pada kuis ini untuk di-preview. Silakan tambahkan soal terlebih dahulu.');
            redirect('kokurikuler/detail_kuis/' . $id);
            return;
        }

        // Simulasi pengacakan & limit soal persis seperti yang dialami siswa saat mulai ujian
        $prepared = $this->Kuis_model->prepare_soal_for_siswa($all_soal, $kuis, null);

        $dummy_status = (object) [
            'id' => 0,
            'status' => 'proses',
            'waktu_mulai' => date('Y-m-d H:i:s'),
            'soal_terpilih' => json_encode($prepared['saved_order']),
            'jawaban_json' => '{}'
        ];

        $data['kuis'] = $kuis;
        $data['soal'] = $prepared['soal'];
        $data['hasil'] = $dummy_status;
        $data['remaining_seconds'] = ((int) $kuis->durasi_menit) * 60;
        $data['is_preview'] = true;

        $this->load->view('head', $data);
        $this->load->view('siswa/kerjakan_kuis', $data);
        $this->load->view('footer', $data);
    }

    public function simpan_soal()
    {
        if (!$this->_is_koordinator_any()) {
            redirect('kokurikuler/nilai');
            return;
        }

        $soal_id = $this->input->post('soal_id');
        $kuis_id = $this->input->post('kuis_id');
        $tipe = $this->input->post('tipe_soal');

        $data = [
            'kuis_id' => $kuis_id,
            'tipe_soal' => $tipe,
            'pertanyaan' => $this->input->post('pertanyaan'),
            'bobot' => (int) $this->input->post('bobot') ?: 1,
            'kd' => $this->input->post('kd'),
            'materi' => $this->input->post('materi'),
            'indikator' => $this->input->post('indikator'),
            'buku_sumber' => $this->input->post('buku_sumber'),
        ];

        if ($tipe == 'pilihan_ganda' || $tipe == 'ceklis') {
            foreach (['a', 'b', 'c', 'd', 'e'] as $l)
                $data['opsi_' . $l] = $this->input->post('opsi_' . $l);
            $data['jawaban_benar'] = ($tipe == 'pilihan_ganda') ? $this->input->post('jawaban_benar_tunggal') : implode(',', $this->input->post('jawaban_benar_multi') ?: []);
        } elseif ($tipe == 'matching') {
            $left = $this->input->post('match_left');
            $right = $this->input->post('match_right');
            $pairs = [];
            if ($left)
                for ($i = 0; $i < count($left); $i++)
                    if (!empty($left[$i]))
                        $pairs[] = ['left' => $left[$i], 'right' => $right[$i]];
            $data['matching_data'] = json_encode(['pairs' => $pairs]);
        } elseif ($tipe == 'isian' || $tipe == 'essai') {
            $data['jawaban_benar'] = $this->input->post('jawaban_isian');
        }

        if (!empty($_FILES['foto']['name'])) {
            $uploaded = $this->_upload_option_image('foto');
            if ($uploaded) {
                $data['foto'] = $uploaded;
            }
        }

        $optionImages = ['opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e'];
        foreach ($optionImages as $opt) {
            $field = $opt . '_foto';
            if (!empty($_FILES[$field]['name'])) {
                $uploaded = $this->_upload_option_image($field);
                if ($uploaded) {
                    $data[$field] = $uploaded;
                }
            }
        }

        $this->load->model('Kuis_model');
        if ($soal_id) {
            $this->db->where('id', $soal_id)->update('tbl_kuis_soal', $data);
        } else {
            $this->Kuis_model->insert_soal($data);
        }

        $this->session->set_flashdata('success', 'Soal berhasil disimpan');
        redirect('kokurikuler/detail_kuis/' . $kuis_id);
    }

    public function delete_soal($soal_id, $kuis_id)
    {
        if (!$this->_is_koordinator_any()) {
            redirect('kokurikuler/nilai');
            return;
        }

        $this->load->model('Kuis_model');
        $this->Kuis_model->delete_soal($soal_id);
        $this->session->set_flashdata('success', 'Soal berhasil dihapus.');
        redirect('kokurikuler/detail_kuis/' . $kuis_id);
    }

    public function get_soal_json($id)
    {
        $soal = $this->db->get_where('tbl_kuis_soal', ['id' => $id])->row();
        if (empty(trim($soal->tipe_soal))) {
            $soal->tipe_soal = (!empty($soal->opsi_a) || !empty($soal->opsi_b)) ? 'pilihan_ganda' : 'isian';
        }
        echo json_encode($soal);
    }

    public function upload_summernote_image()
    {
        if (isset($_FILES["image"]["name"])) {
            $config['upload_path'] = './assets/kuis/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config);
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }
            if (!$this->upload->do_upload('image')) {
                $this->output->set_status_header(400);
                echo $this->upload->display_errors('', '');
            } else {
                $data = $this->upload->data();
                $fullPath = $data['full_path'];
                
                $this->load->library('image_lib');
                $resizeCfg = [
                    'image_library'  => 'gd2',
                    'source_image'   => $fullPath,
                    'maintain_ratio' => TRUE,
                    'width'          => 800,
                    'height'         => 800,
                    'quality'        => '75%',
                ];
                $this->image_lib->clear();
                $this->image_lib->initialize($resizeCfg);
                $this->image_lib->resize();
                $this->image_lib->clear();
                
                echo base_url('assets/kuis/' . $data['file_name']);
            }
        }
    }

    private function _upload_option_image(string $field)
    {
        $config = [
            'upload_path'   => './assets/kuis/',
            'allowed_types' => 'jpg|jpeg|png|gif',
            'max_size'      => 2000, // KB
            'encrypt_name'  => TRUE,
        ];
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload($field)) {
            return NULL;
        }
        $uploadData = $this->upload->data();
        $fullPath   = $uploadData['full_path'];
        $this->load->library('image_lib');
        $resizeCfg = [
            'image_library'  => 'gd2',
            'source_image'   => $fullPath,
            'maintain_ratio' => TRUE,
            'width'          => 800,
            'height'         => 800,
            'quality'        => '75%',
        ];
        $this->image_lib->clear();
        $this->image_lib->initialize($resizeCfg);
        $this->image_lib->resize();
        $this->image_lib->clear();
        return $uploadData['file_name'];
    }

    public function delete_soal_ajax($id)
    {
        $this->load->model('Kuis_model');
        if ($this->Kuis_model->delete_soal($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    public function duplicate_soal_ajax($id)
    {
        $this->load->model('Kuis_model');
        if ($this->Kuis_model->duplicate_soal($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    public function download_template_soal()
    {
        require_once APPPATH . 'third_party/SimpleXLSXGen.php';
        
        $data = [
            ['tipe_soal','pertanyaan','opsi_a','opsi_b','opsi_c','opsi_d','opsi_e','jawaban_benar','bobot','kd','materi','indikator','buku_sumber'],
            ['pilihan_ganda','Sebutkan ibukota Indonesia?','Jakarta','Bandung','Surabaya','Medan','Bali','A',1,'','','',''],
            ['ceklis','Pilih warna bendera Indonesia?','Merah','Kuning','Hijau','Putih','Biru','A,C',2,'','','',''],
            ['isian','Berapakah hasil dari 5 + 5?','','','','','','10',1,'','','',''],
            ['essai','Jelaskan proses fotosintesis!','','','','','','Fotosintesis adalah...',5,'','','','']
        ];
        
        $xlsx = Shuchkin\SimpleXLSXGen::fromArray( $data );
        $xlsx->downloadAs('template_soal_kuis.xlsx');
    }

    public function import_soal_csv()
    {
        $kuis_id = $this->input->post('kuis_id');
        if (!empty($_FILES['file_csv']['name'])) {
            $file = $_FILES['file_csv']['tmp_name'];
            $ext = pathinfo($_FILES['file_csv']['name'], PATHINFO_EXTENSION);
            
            $this->load->model('Kuis_model');
            if (strtolower($ext) == 'xlsx') {
                require_once APPPATH . 'third_party/SimpleXLSX.php';
                if ( $xlsx = Shuchkin\SimpleXLSX::parse($file) ) {
                    $rows = $xlsx->rows();
                    $count = 0;
                    foreach ($rows as $index => $row) {
                        if ($index == 0) continue; // skip header
                        if (count($row) < 8) continue;
                        
                        $tipe = trim($row[0] ?? '');
                        if (empty($tipe) || $tipe == 'pilihan_ganda') {
                            $tipe = (!empty($row[2]) || !empty($row[3])) ? 'pilihan_ganda' : 'isian';
                        }

                        $data = [
                            'kuis_id' => $kuis_id,
                            'tipe_soal' => $tipe,
                            'pertanyaan' => $row[1] ?: '',
                            'opsi_a' => $row[2] ?: '',
                            'opsi_b' => $row[3] ?: '',
                            'opsi_c' => $row[4] ?: '',
                            'opsi_d' => $row[5] ?: '',
                            'opsi_e' => $row[6] ?: '',
                            'jawaban_benar' => $row[7] ?: '',
                            'bobot' => (isset($row[8]) && $row[8] !== '') ? (int)$row[8] : 1,
                            'kd' => $row[9] ?? '',
                            'materi' => $row[10] ?? '',
                            'indikator' => $row[11] ?? '',
                            'buku_sumber' => $row[12] ?? ''
                        ];
                        $this->Kuis_model->insert_soal($data);
                        $count++;
                    }
                    $this->session->set_flashdata('success', $count . ' Soal berhasil diimport via Excel (.xlsx)');
                } else {
                    $this->session->set_flashdata('error', 'Gagal membaca file Excel: ' . Shuchkin\SimpleXLSX::parseError());
                }
            } else {
                $handle = fopen($file, "r");
                $header = fgets($handle);
                $delimiter = (strpos($header, ';') !== false) ? ';' : ',';
                rewind($handle);
                fgetcsv($handle, 1000, $delimiter); // skip header
                
                $count = 0;
                while (($row = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                    if (count($row) < 8) continue;
                    $tipe = trim($row[0] ?? '');
                    if (empty($tipe) || $tipe == 'pilihan_ganda') {
                        $tipe = (!empty($row[2]) || !empty($row[3])) ? 'pilihan_ganda' : 'isian';
                    }

                    $data = [
                        'kuis_id' => $kuis_id,
                        'tipe_soal' => $tipe,
                        'pertanyaan' => $row[1] ?? '',
                        'opsi_a' => $row[2] ?? '',
                        'opsi_b' => $row[3] ?? '',
                        'opsi_c' => $row[4] ?? '',
                        'opsi_d' => $row[5] ?? '',
                        'opsi_e' => $row[6] ?? '',
                        'jawaban_benar' => $row[7] ?? '',
                        'bobot' => (isset($row[8]) && $row[8] !== '') ? (int)$row[8] : 1,
                        'kd' => $row[9] ?? '',
                        'materi' => $row[10] ?? '',
                        'indikator' => $row[11] ?? '',
                        'buku_sumber' => $row[12] ?? ''
                    ];
                    $this->Kuis_model->insert_soal($data);
                    $count++;
                }
                fclose($handle);
                $this->session->set_flashdata('success', $count . ' Soal berhasil diimport via CSV');
            }
        }
        redirect('kokurikuler/detail_kuis/' . $kuis_id);
    }
}
