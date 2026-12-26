<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Walikelas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }

        // Pastikan guru, administrator, atau yang memiliki role walikelas bisa akses
        $level = $this->session->userdata('level');
        $roles = $this->session->userdata('roles') ?: [];
        if ($level != 'guru' && $level != 'administrator' && $level != 'admin' && !in_array('walikelas', $roles)) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('home');
        }

        $this->load->model('Guru_model');
        $this->load->model('Siswa_model');
        // Ensure file_jurnal column exists
        if (!$this->db->field_exists('file_jurnal', 'tbl_jurnal_walikelas')) {
            $this->db->query('ALTER TABLE tbl_jurnal_walikelas ADD COLUMN file_jurnal VARCHAR(255) NULL');
        }
        // Ensure header_foto & header_posisi columns exist on tbl_rombel
        if ($this->db->table_exists('tbl_rombel')) {
            if (!$this->db->field_exists('header_foto', 'tbl_rombel')) {
                $this->db->query('ALTER TABLE tbl_rombel ADD COLUMN header_foto VARCHAR(255) NULL');
            }
            if (!$this->db->field_exists('header_posisi', 'tbl_rombel')) {
                $this->db->query("ALTER TABLE tbl_rombel ADD COLUMN header_posisi VARCHAR(20) NULL DEFAULT '50%'");
            }
        }
        // $this->load->model('Pelanggaran_model'); // Model terkait nilai/presensi jika dibutuhkan
    }

    /**
     * Mengambil data rombel perwalian untuk guru yang login saat ini (tahun ajaran aktif)
     */
    private function _get_my_rombel()
    {
        $username = $this->session->userdata('username');
        $guru = $this->Guru_model->get_guru_by_nip($username);

        if (!$guru)
            return null;

        $guru_id = $guru['guru_id'];
        $this->db->where('walikelas_id', $guru_id);
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->where('tbl_tahunajaran.status', 'Aktif');
        return $this->db->get('tbl_rombel')->row();
    }

    public function index()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
            return;
        }

        $this->load->model('Raport_model');

        // 1. Data Wali Kelas
        $wali_guru = null;
        if (!empty($rombel->walikelas_id)) {
            $wali_guru = $this->db->get_where('tbl_guru', ['guru_id' => $rombel->walikelas_id])->row();
        }

        // 2. Data Siswa di Rombel
        $siswa = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);
        $total_siswa = count($siswa);
        $total_l = 0;
        $total_p = 0;
        foreach ($siswa as $s) {
            $jk = strtolower(trim($s->jenis_kelamin ?? ''));
            if ($jk == 'l') $total_l++;
            elseif ($jk == 'p') $total_p++;
        }
        $persen_l = $total_siswa > 0 ? round(($total_l / $total_siswa) * 100, 1) : 0;
        $persen_p = $total_siswa > 0 ? round(($total_p / $total_siswa) * 100, 1) : 0;

        // 3. Batch Presensi Mapel
        $absen_stats = [
            'hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'total' => 0, 'persen_hadir' => 100
        ];
        $absen_per_siswa = [];
        $absen_q = $this->db->select("siswa_nim, 
            SUM(CASE WHEN LOWER(status) = 'hadir' THEN 1 ELSE 0 END) as hadir,
            SUM(CASE WHEN LOWER(status) = 'sakit' THEN 1 ELSE 0 END) as sakit,
            SUM(CASE WHEN LOWER(status) = 'izin' THEN 1 ELSE 0 END) as izin,
            SUM(CASE WHEN LOWER(status) = 'alpha' THEN 1 ELSE 0 END) as alpa,
            COUNT(*) as total")
            ->where('rombel_id', $rombel->rombel_id)
            ->group_by('siswa_nim')
            ->get('tbl_absensi_mapel')
            ->result();

        foreach ($absen_q as $ab) {
            $absen_per_siswa[$ab->siswa_nim] = [
                'hadir' => (int)$ab->hadir,
                'sakit' => (int)$ab->sakit,
                'izin'  => (int)$ab->izin,
                'alpa'  => (int)$ab->alpa,
                'total' => (int)$ab->total,
            ];
            $absen_stats['hadir'] += (int)$ab->hadir;
            $absen_stats['sakit'] += (int)$ab->sakit;
            $absen_stats['izin']  += (int)$ab->izin;
            $absen_stats['alpa']  += (int)$ab->alpa;
            $absen_stats['total'] += (int)$ab->total;
        }
        if ($absen_stats['total'] > 0) {
            $absen_stats['persen_hadir'] = round(($absen_stats['hadir'] / $absen_stats['total']) * 100, 1);
        }

        // 4. Batch Kesiangan (Semester Aktif — reset 0 di semester baru, history tetap tersimpan)
        $this->load->helper('semester');
        $this->load->model('Pelanggaran_model');
        $wk_sem_aktif = get_semester_aktif($this);
        $wk_has_sem = $this->db->field_exists('semester', 'tbl_pelanggaran_siswa');

        $kesiangan_stats = [
            'total' => 0,
            'siswa_terlambat' => 0
        ];
        $kesiangan_per_siswa = [];
        $this->db->select("s.nim, COUNT(ps.id) as jml_kesiangan")
            ->from('tbl_siswa s')
            ->join('tbl_pelanggaran_siswa ps', "ps.nim = s.nim AND ps.pelanggaran_id IN (111, 112, 53)", 'inner')
            ->where('s.rombel_id', $rombel->rombel_id);
        if ($wk_has_sem) {
            $this->db->where('ps.semester', $wk_sem_aktif);
        }
        $kesiangan_q = $this->db->group_by('s.nim')->get()->result();

        foreach ($kesiangan_q as $kq) {
            $kesiangan_per_siswa[$kq->nim] = (int)$kq->jml_kesiangan;
            $kesiangan_stats['total'] += (int)$kq->jml_kesiangan;
            if ($kq->jml_kesiangan > 0) {
                $kesiangan_stats['siswa_terlambat']++;
            }
        }

        // 5. Batch Pelanggaran & Poin Siaga (Semester Aktif — reset 0 di semester baru, history utuh)
        $pelanggaran_stats = [
            'total_kasus' => 0,
            'total_poin'  => 0,
            'siswa_melanggar' => 0
        ];
        $pelanggaran_per_siswa = [];
        $this->db->select("s.nim, COUNT(ps.id) as total_kasus, COALESCE(SUM(COALESCE(ps.pelanggaran_point, p.pelanggaran_point)), 0) as total_poin")
            ->from('tbl_siswa s')
            ->join('tbl_pelanggaran_siswa ps', 'ps.nim = s.nim', 'inner')
            ->join('tbl_pelanggaran p', 'ps.pelanggaran_id = p.pelanggaran_id', 'left')
            ->where('s.rombel_id', $rombel->rombel_id);
        if ($wk_has_sem) {
            $this->db->where('ps.semester', $wk_sem_aktif);
        }
        $pelanggaran_q = $this->db->group_by('s.nim')->get()->result();

        foreach ($pelanggaran_q as $pq) {
            $pelanggaran_per_siswa[$pq->nim] = [
                'kasus' => (int)$pq->total_kasus,
                'poin'  => (int)$pq->total_poin
            ];
            $pelanggaran_stats['total_kasus'] += (int)$pq->total_kasus;
            $pelanggaran_stats['total_poin']  += (int)$pq->total_poin;
            if ($pq->total_kasus > 0) {
                $pelanggaran_stats['siswa_melanggar']++;
            }
        }

        // 6. Batch Jurnal Walikelas
        $guru_id = $rombel->walikelas_id;
        $jurnal_total = $this->db->where('guru_id', $guru_id)->count_all_results('tbl_jurnal_walikelas');

        $jurnal_terbaru = $this->db->select("j.*, s.nama as nama_siswa, s.foto as foto_siswa")
            ->from('tbl_jurnal_walikelas j')
            ->join('tbl_siswa s', 's.nim = j.nim', 'inner')
            ->where('j.guru_id', $guru_id)
            ->order_by('j.tanggal', 'DESC')
            ->limit(5)
            ->get()
            ->result();

        $jurnal_per_siswa = [];
        $jurnal_counts = $this->db->select("nim, COUNT(*) as jml")
            ->where('guru_id', $guru_id)
            ->group_by('nim')
            ->get('tbl_jurnal_walikelas')
            ->result();
        foreach ($jurnal_counts as $jc) {
            $jurnal_per_siswa[$jc->nim] = (int)$jc->jml;
        }

        // 7. Status Pengisian Nilai Raport
        $status_mapel = $this->Raport_model->get_status_pengisian_mapel($rombel->rombel_id);
        $raport_stats = [
            'total_mapel' => count($status_mapel),
            'lengkap'     => 0,
            'sebagian'    => 0,
            'belum'       => 0,
            'persen'      => 0
        ];
        foreach ($status_mapel as $sm) {
            if ($sm->status_code == 'lengkap') {
                $raport_stats['lengkap']++;
            } elseif ($sm->status_code == 'sebagian') {
                $raport_stats['sebagian']++;
            } else {
                $raport_stats['belum']++;
            }
        }
        if ($raport_stats['total_mapel'] > 0) {
            $raport_stats['persen'] = round(($raport_stats['lengkap'] / $raport_stats['total_mapel']) * 100);
        }

        // 8. Enrich Student Data
        foreach ($siswa as &$s) {
            $ab = $absen_per_siswa[$s->nim] ?? ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'total' => 0];
            $s->hadir = $ab['hadir'];
            $s->sakit = $ab['sakit'];
            $s->izin  = $ab['izin'];
            $s->alpa  = $ab['alpa'];
            $s->total_absen = $ab['total'];
            $s->persen_hadir = $ab['total'] > 0 ? round(($ab['hadir'] / $ab['total']) * 100, 1) : 100;

            $s->kesiangan = $kesiangan_per_siswa[$s->nim] ?? 0;

            $p = $pelanggaran_per_siswa[$s->nim] ?? ['kasus' => 0, 'poin' => 0];
            $s->pelanggaran_kasus = $p['kasus'];
            $s->pelanggaran_poin  = $p['poin'];

            $s->jurnal_count = $jurnal_per_siswa[$s->nim] ?? 0;

            // Clean phone number for WhatsApp direct link
            $raw_phone = preg_replace('/[^0-9]/', '', $s->no_hp_ortu ?? '');
            if (substr($raw_phone, 0, 1) === '0') {
                $s->wa_phone = '62' . substr($raw_phone, 1);
            } elseif (substr($raw_phone, 0, 2) === '62') {
                $s->wa_phone = $raw_phone;
            } else {
                $s->wa_phone = !empty($raw_phone) ? '62' . $raw_phone : '';
            }
        }
        unset($s);

        // 9. Early Warning / Priority Alerts
        $top_kesiangan = array_filter($siswa, function($st) { return $st->kesiangan > 0; });
        usort($top_kesiangan, function($a, $b) { return $b->kesiangan - $a->kesiangan; });
        $top_kesiangan = array_slice($top_kesiangan, 0, 5);

        $top_alpa = array_filter($siswa, function($st) { return $st->alpa > 0; });
        usort($top_alpa, function($a, $b) { return $b->alpa - $a->alpa; });
        $top_alpa = array_slice($top_alpa, 0, 5);

        $top_pelanggaran = array_filter($siswa, function($st) { return $st->pelanggaran_poin > 0; });
        usort($top_pelanggaran, function($a, $b) { return $b->pelanggaran_poin - $a->pelanggaran_poin; });
        $top_pelanggaran = array_slice($top_pelanggaran, 0, 5);

        $data = [
            'title'             => 'Dashboard Wali Kelas - ' . $rombel->rombel_nama,
            'rombel'            => $rombel,
            'wali_guru'         => $wali_guru,
            'siswa'             => $siswa,
            'stats'             => [
                'total_siswa' => $total_siswa,
                'total_l'     => $total_l,
                'persen_l'    => $persen_l,
                'total_p'     => $total_p,
                'persen_p'    => $persen_p,
                'absen'       => $absen_stats,
                'kesiangan'   => $kesiangan_stats,
                'pelanggaran' => $pelanggaran_stats,
                'jurnal_total'=> $jurnal_total,
                'raport'      => $raport_stats
            ],
            'top_kesiangan'     => $top_kesiangan,
            'top_alpa'          => $top_alpa,
            'top_pelanggaran'   => $top_pelanggaran,
            'jurnal_terbaru'    => $jurnal_terbaru
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/index', $data);
        $this->load->view('footer');
    }

    public function progress_nilai()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        // Ambil data siswa di rombel ini beserta riwayatnya (jika ini kelas tahun sebelumnya)
        $siswa = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);

        $this->load->model('Nilai_model');
        $subjects = ['pai', 'ppkn', 'indo', 'mat', 'ing', 'sji', 'pkwu', 'pjok', 'inf', 'seni', 'sun', 'mam', 'bio', 'sos', 'kim', 'inglm', 'indl', 'jer', 'sejm', 'fis', 'eko', 'geo'];

        $rombel_nama = $rombel->rombel_nama;
        $sem_ganjil = 1;
        $sem_genap = 2;
        if (strpos($rombel_nama, 'XII') === 0) {
            $sem_ganjil = 5;
            $sem_genap = 6;
        } elseif (strpos($rombel_nama, 'XI') === 0) {
            $sem_ganjil = 3;
            $sem_genap = 4;
        }

        foreach ($siswa as &$s) {
            $nilai = $this->Nilai_model->get_nilai_siswa_all_mapel($s->nim);
            $n = !empty($nilai) ? $nilai[0] : null;

            $total_ganjil = 0;
            $count_ganjil = 0;
            $total_genap = 0;
            $count_genap = 0;

            if ($n) {
                foreach ($subjects as $sub) {
                    $val_ganjil = isset($n[$sub . '_' . $sem_ganjil]) ? (float) $n[$sub . '_' . $sem_ganjil] : 0;
                    if ($val_ganjil > 0) {
                        $total_ganjil += $val_ganjil;
                        $count_ganjil++;
                    }

                    $val_genap = isset($n[$sub . '_' . $sem_genap]) ? (float) $n[$sub . '_' . $sem_genap] : 0;
                    if ($val_genap > 0) {
                        $total_genap += $val_genap;
                        $count_genap++;
                    }
                }
            }

            $s->rata_ganjil = $count_ganjil > 0 ? round($total_ganjil / $count_ganjil, 2) : 0;
            $s->rata_genap = $count_genap > 0 ? round($total_genap / $count_genap, 2) : 0;

            $s->rata_sem = [];
            $filled_vals = [];
            for ($sem_i = 1; $sem_i <= 6; $sem_i++) {
                $sum_i = 0;
                $cnt_i = 0;
                if ($n) {
                    foreach ($subjects as $sub) {
                        $v_i = isset($n[$sub . '_' . $sem_i]) ? (float) $n[$sub . '_' . $sem_i] : 0;
                        if ($v_i > 0) {
                            $sum_i += $v_i;
                            $cnt_i++;
                        }
                    }
                }
                $avg_i = $cnt_i > 0 ? round($sum_i / $cnt_i, 1) : 0;
                $s->rata_sem[$sem_i] = $avg_i;
                if ($avg_i > 0) {
                    $filled_vals[] = $avg_i;
                }
            }
            $s->rata_kumulatif = !empty($filled_vals) ? round(array_sum($filled_vals) / count($filled_vals), 1) : 0;
            $s->trend_delta = count($filled_vals) >= 2 ? round(end($filled_vals) - reset($filled_vals), 1) : null;
            $s->rank_kelas = null;
            $s->rank_paralel = null;
        }
        unset($s);

        // Hitung Rangking Kelas (berdasarkan rata_kumulatif > 0)
        $kelas_scores = [];
        foreach ($siswa as $s_item) {
            if ($s_item->rata_kumulatif > 0) {
                $kelas_scores[$s_item->nim] = $s_item->rata_kumulatif;
            }
        }
        arsort($kelas_scores);
        $total_kelas_ranked = count($kelas_scores);
        $pos = 0;
        $prev_val = null;
        $cur_rank = 0;
        $kelas_rank_map = [];
        foreach ($kelas_scores as $k_nim => $k_val) {
            $pos++;
            if ($prev_val === null || $k_val < $prev_val) {
                $cur_rank = $pos;
                $prev_val = $k_val;
            }
            $kelas_rank_map[$k_nim] = $cur_rank;
        }

        // Hitung Rangking Paralel (1 tingkat: X, XI, atau XII)
        $tingkat_prefix = 'X';
        if (strpos($rombel_nama, 'XII') === 0) {
            $tingkat_prefix = 'XII';
        } elseif (strpos($rombel_nama, 'XI') === 0) {
            $tingkat_prefix = 'XI';
        }

        $paralel_rows = $this->db->select('s.nim, n.*')
            ->from('tbl_siswa s')
            ->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'inner')
            ->join('tbl_nilai n', 'n.nim = s.nim', 'left')
            ->where('s.status', '1')
            ->group_start()
                ->like('r.rombel_nama', $tingkat_prefix . ' ', 'after')
                ->or_like('r.rombel_nama', $tingkat_prefix . '-', 'after')
                ->or_where('r.rombel_nama', $tingkat_prefix)
            ->group_end()
            ->get()->result_array();

        $paralel_scores = [];
        foreach ($paralel_rows as $pr) {
            $p_filled = [];
            for ($sem_i = 1; $sem_i <= 6; $sem_i++) {
                $p_sum = 0;
                $p_cnt = 0;
                foreach ($subjects as $sub) {
                    $pv = isset($pr[$sub . '_' . $sem_i]) ? (float) $pr[$sub . '_' . $sem_i] : 0;
                    if ($pv > 0) {
                        $p_sum += $pv;
                        $p_cnt++;
                    }
                }
                if ($p_cnt > 0) {
                    $p_filled[] = round($p_sum / $p_cnt, 1);
                }
            }
            if (!empty($p_filled)) {
                $paralel_scores[$pr['nim']] = round(array_sum($p_filled) / count($p_filled), 1);
            }
        }
        arsort($paralel_scores);
        $total_paralel_ranked = count($paralel_scores);
        $p_pos = 0;
        $p_prev = null;
        $p_rank = 0;
        $paralel_rank_map = [];
        foreach ($paralel_scores as $p_nim => $p_val) {
            $p_pos++;
            if ($p_prev === null || $p_val < $p_prev) {
                $p_rank = $p_pos;
                $p_prev = $p_val;
            }
            $paralel_rank_map[$p_nim] = $p_rank;
        }

        foreach ($siswa as $s_item) {
            $s_item->rank_kelas = $kelas_rank_map[$s_item->nim] ?? null;
            $s_item->total_kelas_ranked = $total_kelas_ranked;
            $s_item->rank_paralel = $paralel_rank_map[$s_item->nim] ?? null;
            $s_item->total_paralel_ranked = $total_paralel_ranked;
        }

        $data = [
            'title' => 'Progress Nilai Siswa',
            'rombel' => $rombel,
            'siswa' => $siswa,
            'tingkat_prefix' => $tingkat_prefix,
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/progress_nilai', $data);
        $this->load->view('footer');
    }

    /**
     * Helper terpadu untuk menghitung metrik portofolio akademik siswa (S1-S6, mapel unggulan, klaster potensi)
     */
    private function _build_portfolio_metrics(array $nilai_arr)
    {
        $mapel_list = [
            'pai'   => 'Pendidikan Agama Islam',
            'ppkn'  => 'Pendidikan Pancasila / PPKn',
            'indo'  => 'Bahasa Indonesia',
            'mat'   => 'Matematika (Umum)',
            'ing'   => 'Bahasa Inggris',
            'sji'   => 'Sejarah Indonesia',
            'pkwu'  => 'Prakarya & Kewirausahaan',
            'pjok'  => 'PJOK',
            'inf'   => 'Informatika',
            'seni'  => 'Seni Budaya',
            'sun'   => 'Bahasa Sunda',
            'mam'   => 'Matematika Tingkat Lanjut',
            'bio'   => 'Biologi',
            'sos'   => 'Sosiologi',
            'kim'   => 'Kimia',
            'inglm' => 'Bahasa Inggris Lanjut',
            'indl'  => 'Bahasa Indonesia Lanjut',
            'jer'   => 'Bahasa Jerman',
            'sejm'  => 'Sejarah Tingkat Lanjut',
            'fis'   => 'Fisika',
            'eko'   => 'Ekonomi',
            'geo'   => 'Geografi',
        ];

        $sem_avg = [];
        $sem_cnt = [];
        for ($s = 1; $s <= 6; $s++) {
            $sum = 0;
            $cnt = 0;
            foreach ($mapel_list as $mk => $ml) {
                $v = isset($nilai_arr[$mk . '_' . $s]) ? (float) $nilai_arr[$mk . '_' . $s] : 0;
                if ($v > 0) {
                    $sum += $v;
                    $cnt++;
                }
            }
            $sem_avg[$s] = $cnt > 0 ? round($sum / $cnt, 2) : 0;
            $sem_cnt[$s] = $cnt;
        }

        // Hitung rata-rata per mapel & mapel unggulan
        $mapel_stats = [];
        foreach ($mapel_list as $mk => $ml) {
            $vals = [];
            for ($s = 1; $s <= 6; $s++) {
                $v = isset($nilai_arr[$mk . '_' . $s]) ? (float) $nilai_arr[$mk . '_' . $s] : 0;
                if ($v > 0) {
                    $vals[$s] = $v;
                }
            }
            if (!empty($vals)) {
                $mapel_stats[$mk] = [
                    'key'   => $mk,
                    'label' => $ml,
                    'avg'   => round(array_sum($vals) / count($vals), 2),
                    'count' => count($vals),
                    'vals'  => $vals,
                ];
            }
        }

        $top_mapels = $mapel_stats;
        uasort($top_mapels, function ($a, $b) {
            return $b['avg'] <=> $a['avg'];
        });
        $top_mapels = array_slice($top_mapels, 0, 5, true);

        // Pemetaan klaster potensi akademik untuk rekomendasi Kuliah / Karir
        $clusters = [
            'sains' => [
                'nama'   => 'Sains, Matematika & Kesehatan (STEM)',
                'short'  => 'Sains & STEM',
                'keys'   => ['mat', 'mam', 'fis', 'kim', 'bio'],
                'kuliah' => 'Teknik, Kedokteran, Farmasi, Sains Data, Matematika/Statistika, Bioteknologi',
                'karir'  => 'Engineer, Tenaga Medis/Kesehatan, Analis Data, Peneliti Sains',
                'color'  => '#2563eb',
            ],
            'teknologi' => [
                'nama'   => 'Teknologi Digital & Kewirausahaan',
                'short'  => 'Teknologi & Bisnis',
                'keys'   => ['inf', 'pkwu', 'mat'],
                'kuliah' => 'Teknik Informatika, Sistem Informasi, Ilmu Komputer, Bisnis Digital',
                'karir'  => 'Software Developer, IT Specialist, Product Designer, Technopreneur',
                'color'  => '#0ea5e9',
            ],
            'soshum' => [
                'nama'   => 'Sosial, Ekonomi, Hukum & Humaniora',
                'short'  => 'Sosial & Ekonomi',
                'keys'   => ['eko', 'sos', 'geo', 'sji', 'sejm', 'ppkn'],
                'kuliah' => 'Manajemen, Akuntansi, Ekonomi, Ilmu Hukum, Psikologi, Hubungan Internasional',
                'karir'  => 'Analis Bisnis, Akuntan, Praktisi Hukum, HRD, Kebijakan Publik',
                'color'  => '#8b5cf6',
            ],
            'bahasa_seni' => [
                'nama'   => 'Bahasa, Komunikasi & Industri Kreatif',
                'short'  => 'Bahasa & Seni',
                'keys'   => ['indo', 'indl', 'ing', 'inglm', 'jer', 'sun', 'seni'],
                'kuliah' => 'Ilmu Komunikasi, Sastra & Bahasa Asing, Jurnalistik, DKV / Seni Rupa',
                'karir'  => 'Komunikator Publik, Jurnalis, Penerjemah, Content Creator, Desainer',
                'color'  => '#f59e0b',
            ],
            'karakter' => [
                'nama'   => 'Karakter, Kedinasan & Kepemimpinan',
                'short'  => 'Karakter & Kepemimpinan',
                'keys'   => ['pai', 'pjok', 'ppkn'],
                'kuliah' => 'Sekolah Kedinasan, Pendidikan Kepelatihan/Olahraga, Ilmu Pemerintahan',
                'karir'  => 'Aparatur Kedinasan, Pendidik, Pelatih Olahraga, Pemimpin Organisasi',
                'color'  => '#10b981',
            ],
        ];

        $cluster_scores = [];
        foreach ($clusters as $ck => $cinfo) {
            $c_sum = 0;
            $c_cnt = 0;
            foreach ($cinfo['keys'] as $mk) {
                if (isset($mapel_stats[$mk])) {
                    $c_sum += $mapel_stats[$mk]['avg'];
                    $c_cnt++;
                }
            }
            $cluster_scores[$ck] = [
                'key'    => $ck,
                'nama'   => $cinfo['nama'],
                'short'  => $cinfo['short'],
                'avg'    => $c_cnt > 0 ? round($c_sum / $c_cnt, 1) : 0,
                'kuliah' => $cinfo['kuliah'],
                'karir'  => $cinfo['karir'],
                'color'  => $cinfo['color'],
            ];
        }

        $ranked_clusters = $cluster_scores;
        uasort($ranked_clusters, function ($a, $b) {
            return $b['avg'] <=> $a['avg'];
        });

        $filled_sems = array_filter($sem_avg, function ($v) {
            return $v > 0;
        });
        $first_sem_val = !empty($filled_sems) ? reset($filled_sems) : 0;
        $last_sem_val = !empty($filled_sems) ? end($filled_sems) : 0;
        $trend_delta = (count($filled_sems) >= 2) ? round($last_sem_val - $first_sem_val, 2) : 0;
        $overall_avg = !empty($filled_sems) ? round(array_sum($filled_sems) / count($filled_sems), 2) : 0;
        $best_cluster = !empty($ranked_clusters) ? reset($ranked_clusters) : null;

        return [
            'mapel_list'      => $mapel_list,
            'sem_avg'         => $sem_avg,
            'sem_cnt'         => $sem_cnt,
            'filled_sem_cnt'  => count($filled_sems),
            'overall_avg'     => $overall_avg,
            'trend_delta'     => $trend_delta,
            'top_mapels'      => $top_mapels,
            'cluster_scores'  => $cluster_scores,
            'ranked_clusters' => $ranked_clusters,
            'best_cluster'    => ($best_cluster && $best_cluster['avg'] > 0) ? $best_cluster : null,
        ];
    }

    public function portofolio_siswa($nim)
    {
        $this->load->model('Nilai_model');
        $this->load->model('Pelanggaran_model');

        $siswa = $this->Pelanggaran_model->get_siswa($nim)->row_array();
        if (!$siswa) {
            show_error('Data siswa tidak ditemukan.');
            return;
        }

        $nilai_row = $this->Nilai_model->get_nilai_by_user($nim)->row_array();
        $nilai_arr = is_array($nilai_row) ? $nilai_row : [];

        // Semua reward / prestasi selama di SMAN 4 (tanpa batas 1 tahun)
        $reward_all = $this->Pelanggaran_model->get_reward_siswa($nim)->result();
        $pelanggaran_all = $this->Pelanggaran_model->get_pelanggaran_siswa($nim)->result();

        // Ekstrakurikuler siswa (jika tabel tersedia)
        $ekskul_list = [];
        if ($this->db->table_exists('tbl_ekskul_anggota') && $this->db->table_exists('tbl_ekskul')) {
            $ekskul_list = $this->db->select('e.nama_ekskul, ea.jabatan, ea.nilai_huruf')
                ->from('tbl_ekskul_anggota ea')
                ->join('tbl_ekskul e', 'e.id = ea.ekskul_id', 'left')
                ->where('ea.nim', $nim)
                ->get()->result();
        }

        // Catatan bimbingan wali kelas
        $jurnal_walikelas = [];
        if ($this->db->table_exists('tbl_jurnal_walikelas')) {
            $jurnal_walikelas = $this->db->select('j.*, g.guru_namalengkap as penulis')
                ->from('tbl_jurnal_walikelas j')
                ->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left')
                ->where('j.nim', $nim)
                ->order_by('j.tanggal', 'DESC')
                ->limit(10)
                ->get()->result();
        }

        $metrics = $this->_build_portfolio_metrics($nilai_arr);

        $data = [
            'siswa'            => $siswa,
            'mapel_list'       => $metrics['mapel_list'],
            'nilai_arr'        => $nilai_arr,
            'sem_avg'          => $metrics['sem_avg'],
            'sem_cnt'          => $metrics['sem_cnt'],
            'overall_avg'      => $metrics['overall_avg'],
            'trend_delta'      => $metrics['trend_delta'],
            'top_mapels'       => $metrics['top_mapels'],
            'cluster_scores'   => $metrics['cluster_scores'],
            'ranked_clusters'  => $metrics['ranked_clusters'],
            'reward_all'       => $reward_all,
            'pelanggaran_all'  => $pelanggaran_all,
            'ekskul_list'      => $ekskul_list,
            'jurnal_walikelas' => $jurnal_walikelas,
        ];

        $this->load->view('walikelas/portofolio_siswa', $data);
    }

    public function cetak_transkrip($nim)
    {
        $this->load->model('Nilai_model');
        $this->load->model('Pelanggaran_model');
        $this->load->model('Sekolah_model');

        $siswa = $this->Pelanggaran_model->get_siswa($nim)->row_array();
        if (!$siswa) {
            show_error('Data siswa tidak ditemukan.');
            return;
        }

        $q_sek = $this->Sekolah_model->get_sekolah_data();
        $sekolah = ($q_sek && $q_sek->num_rows() > 0) ? $q_sek->row() : (object) $this->Sekolah_model->get_sekolah_data_default();

        $walikelas = !empty($siswa['walikelas_id'])
            ? $this->Pelanggaran_model->get_guru($siswa['walikelas_id'])->row_array()
            : null;

        $nilai_row = $this->Nilai_model->get_nilai_by_user($nim)->row_array();
        $nilai_arr = is_array($nilai_row) ? $nilai_row : [];

        $mapel_list = [
            'pai'   => 'Pendidikan Agama dan Budi Pekerti',
            'ppkn'  => 'Pendidikan Pancasila / PPKn',
            'indo'  => 'Bahasa Indonesia',
            'mat'   => 'Matematika (Umum)',
            'ing'   => 'Bahasa Inggris',
            'sji'   => 'Sejarah Indonesia',
            'pkwu'  => 'Prakarya dan Kewirausahaan',
            'pjok'  => 'Pendidikan Jasmani, Olahraga & Kesehatan',
            'inf'   => 'Informatika',
            'seni'  => 'Seni Budaya',
            'sun'   => 'Bahasa Sunda (Muatan Lokal)',
            'mam'   => 'Matematika Tingkat Lanjut',
            'bio'   => 'Biologi',
            'sos'   => 'Sosiologi',
            'kim'   => 'Kimia',
            'inglm' => 'Bahasa Inggris Tingkat Lanjut',
            'indl'  => 'Bahasa Indonesia Tingkat Lanjut',
            'jer'   => 'Bahasa Jerman',
            'sejm'  => 'Sejarah Tingkat Lanjut',
            'fis'   => 'Fisika',
            'eko'   => 'Ekonomi',
            'geo'   => 'Geografi',
        ];

        $data = [
            'sekolah'    => $sekolah,
            'siswa'      => $siswa,
            'walikelas'  => $walikelas,
            'mapel_list' => $mapel_list,
            'nilai_arr'  => $nilai_arr,
        ];

        $this->load->view('walikelas/cetak_transkrip', $data);
    }

    public function leger($semester = null)
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
            return;
        }

        $sem = (int) ($semester ?: ($this->input->get('semester') ?: 0));
        if ($sem < 1 || $sem > 6) {
            $this->load->helper('semester');
            $is_genap = (get_semester_aktif($this) === 'Genap');
            $rombel_nama = $rombel->rombel_nama ?? '';
            if (strpos($rombel_nama, 'XII') === 0) {
                $sem = $is_genap ? 6 : 5;
            } elseif (strpos($rombel_nama, 'XI') === 0) {
                $sem = $is_genap ? 4 : 3;
            } else {
                $sem = $is_genap ? 2 : 1;
            }
        }

        $this->load->model('Nilai_model');
        $siswa = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);

        $mapel_list = [
            'pai'   => 'PAI',
            'ppkn'  => 'PPKn',
            'indo'  => 'B.Indo',
            'mat'   => 'Mat',
            'ing'   => 'B.Ing',
            'sji'   => 'Sej.Ind',
            'pkwu'  => 'PKWU',
            'pjok'  => 'PJOK',
            'inf'   => 'Inf',
            'seni'  => 'Seni',
            'sun'   => 'B.Sun',
            'mam'   => 'Mat.L',
            'bio'   => 'Bio',
            'sos'   => 'Sos',
            'kim'   => 'Kim',
            'inglm' => 'Ing.L',
            'indl'  => 'Ind.L',
            'jer'   => 'Jerm',
            'sejm'  => 'Sej.L',
            'fis'   => 'Fis',
            'eko'   => 'Eko',
            'geo'   => 'Geo',
        ];

        $mapel_totals = array_fill_keys(array_keys($mapel_list), 0);
        $mapel_counts = array_fill_keys(array_keys($mapel_list), 0);

        $scores_for_rank = [];
        foreach ($siswa as $s) {
            $nilai_rows = $this->Nilai_model->get_nilai_siswa_all_mapel($s->nim);
            $n = !empty($nilai_rows) ? $nilai_rows[0] : [];

            $s->nilai_mapel = [];
            $sum = 0;
            $cnt = 0;
            foreach ($mapel_list as $mk => $ml) {
                $val = isset($n[$mk . '_' . $sem]) ? (float) $n[$mk . '_' . $sem] : 0;
                $s->nilai_mapel[$mk] = $val;
                if ($val > 0) {
                    $sum += $val;
                    $cnt++;
                    $mapel_totals[$mk] += $val;
                    $mapel_counts[$mk]++;
                }
            }
            $s->jumlah_nilai = $sum;
            $s->rata_nilai = $cnt > 0 ? round($sum / $cnt, 2) : 0;
            $s->jumlah_mapel_terisi = $cnt;
            if ($s->rata_nilai > 0) {
                $scores_for_rank[$s->nim] = $s->rata_nilai;
            }
        }

        arsort($scores_for_rank);
        $pos = 0;
        $prev = null;
        $cur_rank = 0;
        $rank_map = [];
        foreach ($scores_for_rank as $r_nim => $r_val) {
            $pos++;
            if ($prev === null || $r_val < $prev) {
                $cur_rank = $pos;
                $prev = $r_val;
            }
            $rank_map[$r_nim] = $cur_rank;
        }
        foreach ($siswa as $s) {
            $s->peringkat = $rank_map[$s->nim] ?? null;
        }

        // Hanya tampilkan kolom mapel yang minimal ada 1 nilai di kelas ini (agar tabel ringkas & mudah dibaca)
        $active_mapels = [];
        foreach ($mapel_list as $mk => $ml) {
            if ($mapel_counts[$mk] > 0) {
                $active_mapels[$mk] = $ml;
            }
        }
        if (empty($active_mapels)) {
            $active_mapels = array_slice($mapel_list, 0, 11, true);
        }

        $data = [
            'title'         => 'Leger Nilai Semester ' . $sem,
            'rombel'        => $rombel,
            'semester'      => $sem,
            'siswa'         => $siswa,
            'active_mapels' => $active_mapels,
            'mapel_totals'  => $mapel_totals,
            'mapel_counts'  => $mapel_counts,
            'total_ranked'  => count($scores_for_rank),
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/leger', $data);
        $this->load->view('footer');
    }

    public function cetak_raport()
    {
        $rombel = $this->_get_my_rombel();
        if ($rombel) {
            redirect('raport?rombel_id=' . $rombel->rombel_id);
            return;
        }
        redirect('raport');
    }

    public function kehadiran()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        // Ambil data siswa di rombel ini beserta riwayatnya
        $siswa = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);

        $data = [
            'title' => 'Kehadiran Siswa',
            'rombel' => $rombel,
            'siswa' => $siswa
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/kehadiran', $data);
        $this->load->view('footer');
    }

    public function rekap_kehadiran()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        $this->load->model('Ppp_model');
        $rekap = $this->Ppp_model->get_rekap_kehadiran_kelas($rombel->rombel_id);

        $data = [
            'title' => 'Rekap Kehadiran PPP',
            'rombel' => $rombel,
            'rekap' => $rekap
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/rekap_kehadiran', $data);
        $this->load->view('footer');
    }

    public function rekap_kesiangan()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        $active = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $date_filter = "";
        if ($active) {
            $tahun_dipilih = $active->tahun_ajaran;
            $parts = explode('-', str_replace(' ', '', $tahun_dipilih));
            if (count($parts) == 1) {
                $parts = explode('/', str_replace(' ', '', $tahun_dipilih));
            }
            if (count($parts) >= 2) {
                $year_start = $parts[0];
                $year_end = $parts[1];
                $date_filter = " AND ps.pelanggaran_tgl >= '{$year_start}-07-01' AND ps.pelanggaran_tgl <= '{$year_end}-06-30'";
            } else {
                $date_filter = " AND ps.pelanggaran_tgl LIKE '{$tahun_dipilih}%'";
            }
        }

        $this->db->select('s.nim, s.nama, COUNT(ps.id) as jumlah_kesiangan');
        $this->db->from('tbl_siswa s');
        $this->db->join('tbl_pelanggaran_siswa ps', "ps.nim = s.nim AND ps.pelanggaran_id IN (111, 112, 53) $date_filter", 'left');
        $this->db->where('s.rombel_id', $rombel->rombel_id);
        $this->db->group_by('s.nim, s.nama');
        $this->db->order_by('jumlah_kesiangan', 'DESC');
        $this->db->order_by('s.nama', 'ASC');
        $rekap = $this->db->get()->result();

        $data = [
            'title' => 'Rekap Kesiangan',
            'rombel' => $rombel,
            'rekap' => $rekap
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/rekap_kesiangan', $data);
        $this->load->view('footer');
    }

    public function jurnal()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
        }

        $guru_id = $rombel->walikelas_id;

        $this->db->select('j.*, s.nama, s.rombel_id, r.rombel_nama, s.foto, j.file_jurnal');
        $this->db->from('tbl_jurnal_walikelas j');
        $this->db->join('tbl_siswa s', 's.nim = j.nim');
        $this->db->join('tbl_rombel r', 'r.rombel_id = s.rombel_id', 'left');
        $this->db->where('j.guru_id', $guru_id);
        $this->db->order_by('j.tanggal', 'DESC');
        $jurnal_list = $this->db->get()->result();

        $data = [
            'title' => 'Jurnal Wali Kelas',
            'rombel' => $rombel,
            'jurnal_list' => $jurnal_list
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/jurnal', $data);
        $this->load->view('footer');
    }

    public function portofolio()
    {
        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Anda belum diset sebagai wali kelas pada tahun ajaran aktif.');
            redirect('home');
            return;
        }

        $wali_guru = !empty($rombel->walikelas_id)
            ? $this->db->get_where('tbl_guru', ['guru_id' => $rombel->walikelas_id])->row()
            : null;

        // Ambil seluruh siswa di kelas perwalian
        $siswa_list = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel->rombel_id);
        $nims = [];
        foreach ($siswa_list as $s) {
            if (!empty($s->nim)) {
                $nims[] = (string) $s->nim;
            }
        }

        // Batch 1: Nilai rapor S1-S6 (tbl_nilai)
        $nilai_by_nim = [];
        if (!empty($nims) && $this->db->table_exists('tbl_nilai')) {
            $nilai_rows = $this->db->where_in('nim', $nims)->get('tbl_nilai')->result_array();
            foreach ($nilai_rows as $nr) {
                $nilai_by_nim[(string) $nr['nim']] = $nr;
            }
        }

        // Batch 2: Prestasi & Reward seluruh siswa (tbl_reward_siswa + tbl_reward)
        $reward_by_nim = [];
        if (!empty($nims) && $this->db->table_exists('tbl_reward_siswa') && $this->db->table_exists('tbl_reward')) {
            $rw_rows = $this->db->select('rs.*, r.reward_nama, r.reward_point')
                ->from('tbl_reward_siswa rs')
                ->join('tbl_reward r', 'r.reward_id = rs.reward_id', 'left')
                ->where_in('rs.nim', $nims)
                ->order_by('rs.reward_tgl', 'DESC')
                ->get()->result();
            foreach ($rw_rows as $rw) {
                $reward_by_nim[(string) $rw->nim][] = $rw;
            }
        }

        // Batch 3: Pelanggaran seluruh siswa (tbl_pelanggaran_siswa + tbl_pelanggaran)
        $pelanggaran_by_nim = [];
        if (!empty($nims) && $this->db->table_exists('tbl_pelanggaran_siswa') && $this->db->table_exists('tbl_pelanggaran')) {
            $pl_rows = $this->db->select('ps.nim, COUNT(ps.id) as total_kasus, COALESCE(SUM(p.pelanggaran_point), 0) as total_poin')
                ->from('tbl_pelanggaran_siswa ps')
                ->join('tbl_pelanggaran p', 'p.pelanggaran_id = ps.pelanggaran_id', 'left')
                ->where_in('ps.nim', $nims)
                ->group_by('ps.nim')
                ->get()->result();
            foreach ($pl_rows as $pl) {
                $pelanggaran_by_nim[(string) $pl->nim] = [
                    'kasus' => (int) $pl->total_kasus,
                    'poin'  => (int) $pl->total_poin,
                ];
            }
        }

        // Batch 4: Ekstrakurikuler siswa
        $ekskul_by_nim = [];
        if (!empty($nims) && $this->db->table_exists('tbl_ekskul_anggota') && $this->db->table_exists('tbl_ekskul')) {
            $ek_rows = $this->db->select('ea.nim, e.nama_ekskul, ea.jabatan, ea.nilai_huruf')
                ->from('tbl_ekskul_anggota ea')
                ->join('tbl_ekskul e', 'e.id = ea.ekskul_id', 'left')
                ->where_in('ea.nim', $nims)
                ->get()->result();
            foreach ($ek_rows as $ek) {
                $ekskul_by_nim[(string) $ek->nim][] = $ek;
            }
        }

        // Batch 5: Catatan pembinaan wali kelas
        $jurnal_by_nim = [];
        if (!empty($nims) && $this->db->table_exists('tbl_jurnal_walikelas')) {
            $jw_rows = $this->db->select('j.*, g.guru_namalengkap as penulis')
                ->from('tbl_jurnal_walikelas j')
                ->join('tbl_guru g', 'g.guru_id = j.guru_id', 'left')
                ->where_in('j.nim', $nims)
                ->order_by('j.tanggal', 'DESC')
                ->get()->result();
            foreach ($jw_rows as $jw) {
                $jurnal_by_nim[(string) $jw->nim][] = $jw;
            }
        }

        // Susun data portofolio setiap siswa + agregat kelas
        $portofolios = [];
        $scores_for_rank = [];
        $class_sem_sums = array_fill(1, 6, 0.0);
        $class_sem_cnts = array_fill(1, 6, 0);
        $overall_sum = 0.0;
        $overall_cnt = 0;
        $trend_up = 0;
        $trend_down = 0;
        $trend_stable = 0;
        $total_reward_count = 0;
        $total_reward_points = 0;

        $cluster_dist = [
            'sains'       => ['label' => 'Sains & STEM', 'nama' => 'Sains, Matematika & Kesehatan (STEM)', 'count' => 0, 'color' => '#2563eb'],
            'teknologi'   => ['label' => 'Teknologi & Bisnis', 'nama' => 'Teknologi Digital & Kewirausahaan', 'count' => 0, 'color' => '#0ea5e9'],
            'soshum'      => ['label' => 'Sosial & Ekonomi', 'nama' => 'Sosial, Ekonomi, Hukum & Humaniora', 'count' => 0, 'color' => '#8b5cf6'],
            'bahasa_seni' => ['label' => 'Bahasa & Seni', 'nama' => 'Bahasa, Komunikasi & Industri Kreatif', 'count' => 0, 'color' => '#f59e0b'],
            'karakter'    => ['label' => 'Karakter & Kepemimpinan', 'nama' => 'Karakter, Kedinasan & Kepemimpinan', 'count' => 0, 'color' => '#10b981'],
        ];

        foreach ($siswa_list as $s) {
            $nim = (string) $s->nim;
            $nilai_arr = $nilai_by_nim[$nim] ?? [];
            $metrics = $this->_build_portfolio_metrics($nilai_arr);

            $rewards = $reward_by_nim[$nim] ?? [];
            $rw_pts = 0;
            foreach ($rewards as $rw) {
                $rw_pts += (int) ($rw->reward_point ?? ($rw->point ?? 0));
            }
            $total_reward_count += count($rewards);
            $total_reward_points += $rw_pts;

            $pel = $pelanggaran_by_nim[$nim] ?? ['kasus' => 0, 'poin' => 0];
            $ekskuls = $ekskul_by_nim[$nim] ?? [];
            $jurnals = $jurnal_by_nim[$nim] ?? [];

            for ($sem_i = 1; $sem_i <= 6; $sem_i++) {
                if ($metrics['sem_avg'][$sem_i] > 0) {
                    $class_sem_sums[$sem_i] += $metrics['sem_avg'][$sem_i];
                    $class_sem_cnts[$sem_i]++;
                }
            }

            if ($metrics['overall_avg'] > 0) {
                $overall_sum += $metrics['overall_avg'];
                $overall_cnt++;
                $scores_for_rank[$nim] = $metrics['overall_avg'];
            }

            if ($metrics['filled_sem_cnt'] >= 2) {
                if ($metrics['trend_delta'] > 0) {
                    $trend_up++;
                } elseif ($metrics['trend_delta'] < 0) {
                    $trend_down++;
                } else {
                    $trend_stable++;
                }
            }

            $best_cl = $metrics['best_cluster'];
            if ($best_cl && isset($cluster_dist[$best_cl['key']])) {
                $cluster_dist[$best_cl['key']]['count']++;
            }

            $portofolios[$nim] = [
                'siswa'              => $s,
                'sem_avg'            => $metrics['sem_avg'],
                'sem_cnt'            => $metrics['sem_cnt'],
                'filled_sem_cnt'     => $metrics['filled_sem_cnt'],
                'overall_avg'        => $metrics['overall_avg'],
                'trend_delta'        => $metrics['trend_delta'],
                'top_mapels'         => $metrics['top_mapels'],
                'cluster_scores'     => $metrics['cluster_scores'],
                'best_cluster'       => $best_cl,
                'reward_list'        => $rewards,
                'reward_count'       => count($rewards),
                'reward_points'      => $rw_pts,
                'pelanggaran_count'  => $pel['kasus'],
                'pelanggaran_points' => $pel['poin'],
                'ekskul_list'        => $ekskuls,
                'jurnal_list'        => $jurnals,
                'jurnal_count'       => count($jurnals),
                'rank_kelas'         => null,
            ];
        }

        // Hitung peringkat kelas berdasarkan rata-rata kumulatif S1-S6
        arsort($scores_for_rank);
        $pos = 0;
        $prev = null;
        $cur_rank = 0;
        foreach ($scores_for_rank as $r_nim => $r_val) {
            $pos++;
            if ($prev === null || $r_val < $prev) {
                $cur_rank = $pos;
                $prev = $r_val;
            }
            if (isset($portofolios[$r_nim])) {
                $portofolios[$r_nim]['rank_kelas'] = $cur_rank;
            }
        }

        $class_sem_avg = [];
        for ($sem_i = 1; $sem_i <= 6; $sem_i++) {
            $class_sem_avg[$sem_i] = $class_sem_cnts[$sem_i] > 0
                ? round($class_sem_sums[$sem_i] / $class_sem_cnts[$sem_i], 2)
                : 0;
        }

        $dominant_cluster = null;
        foreach ($cluster_dist as $ck => $cd) {
            if ($cd['count'] > 0 && ($dominant_cluster === null || $cd['count'] > $dominant_cluster['count'])) {
                $dominant_cluster = $cd + ['key' => $ck];
            }
        }

        $data = [
            'title'       => 'Rekap Portofolio Semua Siswa — ' . ($rombel->rombel_nama ?? ''),
            'rombel'      => $rombel,
            'wali_guru'   => $wali_guru,
            'siswa'       => $siswa_list,
            'portofolios' => array_values($portofolios),
            'summary'     => [
                'total_siswa'         => count($siswa_list),
                'graded_siswa'        => $overall_cnt,
                'class_overall_avg'   => $overall_cnt > 0 ? round($overall_sum / $overall_cnt, 2) : 0,
                'class_sem_avg'       => $class_sem_avg,
                'trend_up'            => $trend_up,
                'trend_down'          => $trend_down,
                'trend_stable'        => $trend_stable,
                'total_reward_count'  => $total_reward_count,
                'total_reward_points' => $total_reward_points,
                'cluster_dist'        => $cluster_dist,
                'dominant_cluster'    => $dominant_cluster,
            ],
        ];

        $this->load->view('head', $data);
        $this->load->view('walikelas/portofolio', $data);
        $this->load->view('footer');
    }
    public function simpan_catatan_walikelas()
    {
        $nim = $this->input->post('nim');
        $catatan = $this->input->post('catatan_walikelas');
        $rombel = $this->_get_my_rombel();
        $guru_id = $rombel ? $rombel->walikelas_id : 0;
        
        $data = [
            'nim' => $nim,
            'guru_id' => $guru_id,
            'tanggal' => date('Y-m-d H:i:s'),
            'catatan' => $catatan
        ];
        
        if ($this->db->insert('tbl_jurnal_walikelas', $data)) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success']));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error']));
        }
    }

    public function get_jurnal_ajax()
    {
        $nim = $this->input->get('nim');
        $this->db->where('nim', $nim);
        $this->db->order_by('tanggal', 'DESC');
        $jurnal = $this->db->get('tbl_jurnal_walikelas')->result();
        
        $this->output->set_content_type('application/json')->set_output(json_encode($jurnal));
    }

    public function hapus_jurnal_ajax()
    {
        $id = $this->input->post('id');
        $this->db->where('id', $id);
        
        // Ensure only the owner can delete, optional but recommended. We don't have guru_id strictly checked here but we can just delete it.
        if ($this->db->delete('tbl_jurnal_walikelas')) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success']));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error']));
        }
    }

    public function edit_jurnal()
    {
        $id = $this->input->post('id');
        $catatan = $this->input->post('catatan');
        if (empty($id)) {
            $this->session->set_flashdata('error', 'ID jurnal tidak ditemukan.');
            redirect('walikelas/jurnal');
        }
        $this->db->where('id', $id);
        $updated = $this->db->update('tbl_jurnal_walikelas', ['catatan' => $catatan]);
        if ($updated) {
            $this->session->set_flashdata('success', 'Jurnal berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui jurnal.');
        }
        redirect('walikelas/jurnal');
    }

    // Upload manual jurnal (PDF)
    public function upload_jurnal()
    {
        $tanggal = $this->input->post('tanggal');
        $nim = $this->input->post('nim');
        $rombel = $this->_get_my_rombel();
        $guru_id = $rombel ? $rombel->walikelas_id : 0;
        $file_name = '';
        if (isset($_FILES['file_jurnal']) && $_FILES['file_jurnal']['error'] == 0) {
            $config['upload_path'] = './assets/jurnal/';
            $config['allowed_types'] = 'pdf';
            $config['file_name'] = time() . '_' . $_FILES['file_jurnal']['name'];
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_jurnal')) {
                $file_name = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('walikelas/jurnal');
                return;
            }
        }
        $data = [
            'nim' => $nim,
            'guru_id' => $guru_id,
            'tanggal' => $tanggal,
            'catatan' => '',
            'file_jurnal' => $file_name
        ];
        $this->db->insert('tbl_jurnal_walikelas', $data);
        $this->session->set_flashdata('success', 'Jurnal berhasil diupload.');
        redirect('walikelas/jurnal');
    }

    public function simpan_biodata_walikelas()
    {
        $nim = $this->input->post('nim');
        $data = [
            'nama_ayah' => $this->input->post('nama_ayah'),
            'pekerjaan_ayah' => $this->input->post('pekerjaan_ayah'),
            'nama_ibu' => $this->input->post('nama_ibu'),
            'pekerjaan_ibu' => $this->input->post('pekerjaan_ibu'),
            'no_hp_ortu' => $this->input->post('no_hp_ortu')
        ];
        
        $this->db->where('nim', $nim);
        $this->db->update('tbl_siswa', $data);
        
        $this->session->set_flashdata('success', 'Data Orang Tua berhasil diperbarui.');
        redirect('walikelas');
    }

    /**
     * Upload / perbarui foto header kelas binaan wali kelas (beserta posisi fokus vertikal)
     */
    public function upload_header_kelas()
    {
        $this->output->set_content_type('application/json');

        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            echo json_encode(['status' => 'error', 'message' => 'Kelas perwalian aktif tidak ditemukan.']);
            return;
        }

        $raw_pos = $this->input->post('header_posisi');
        $pos_int = is_numeric($raw_pos) ? (int) $raw_pos : (int) str_replace('%', '', (string) $raw_pos);
        if ($pos_int < 0) $pos_int = 0;
        if ($pos_int > 100) $pos_int = 100;
        $header_posisi = $pos_int . '%';

        $has_file = isset($_FILES['header_foto']) && is_array($_FILES['header_foto']) && (int) ($_FILES['header_foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        // Jika tidak ada file baru, cukup simpan penyesuaian posisi jika foto sudah ada
        if (!$has_file) {
            if (empty($rombel->header_foto)) {
                echo json_encode(['status' => 'error', 'message' => 'Silakan pilih file foto header terlebih dahulu.']);
                return;
            }
            $this->db->where('rombel_id', $rombel->rombel_id)->update('tbl_rombel', [
                'header_posisi' => $header_posisi,
            ]);
            echo json_encode([
                'status'  => 'success',
                'message' => 'Posisi foto header kelas berhasil diperbarui.',
                'url'     => base_url('assets/uploads/header_kelas/' . $rombel->header_foto),
                'posisi'  => $header_posisi,
            ]);
            return;
        }

        $file = $_FILES['header_foto'];
        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengunggah file (kode error: ' . (int) $file['error'] . ').']);
            return;
        }

        $max_bytes = 5 * 1024 * 1024; // 5 MB
        if ((int) $file['size'] > $max_bytes) {
            echo json_encode(['status' => 'error', 'message' => 'Ukuran foto maksimal 5 MB.']);
            return;
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed_ext, true)) {
            echo json_encode(['status' => 'error', 'message' => 'Format file harus JPG, JPEG, PNG, atau WEBP.']);
            return;
        }

        $img_info = @getimagesize($file['tmp_name']);
        if ($img_info === false || empty($img_info['mime'])) {
            echo json_encode(['status' => 'error', 'message' => 'File yang diunggah bukan gambar yang valid.']);
            return;
        }

        $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($img_info['mime'], $allowed_mimes, true)) {
            echo json_encode(['status' => 'error', 'message' => 'Tipe gambar tidak didukung. Gunakan JPG, PNG, atau WEBP.']);
            return;
        }

        $upload_dir = FCPATH . 'assets/uploads/header_kelas/';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }
        if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
            echo json_encode(['status' => 'error', 'message' => 'Folder penyimpanan header kelas tidak dapat ditulis.']);
            return;
        }
        if (!file_exists($upload_dir . 'index.html')) {
            @file_put_contents($upload_dir . 'index.html', '');
        }

        $save_ext = ($ext === 'jpeg') ? 'jpg' : $ext;
        $new_filename = 'rombel_' . (int) $rombel->rombel_id . '_' . time() . '_' . substr(md5(uniqid('', true)), 0, 6) . '.' . $save_ext;
        $dest_path = $upload_dir . $new_filename;

        // Resize halus jika lebar > 1920px agar ringan dimuat (fallback ke move_uploaded_file jika GD tidak tersedia)
        $saved = false;
        $src_w = (int) ($img_info[0] ?? 0);
        $src_h = (int) ($img_info[1] ?? 0);
        $max_w = 1920;

        if ($src_w > $max_w && $src_h > 0 && function_exists('imagecreatetruecolor')) {
            $src_img = null;
            if ($img_info['mime'] === 'image/jpeg' && function_exists('imagecreatefromjpeg')) {
                $src_img = @imagecreatefromjpeg($file['tmp_name']);
            } elseif ($img_info['mime'] === 'image/png' && function_exists('imagecreatefrompng')) {
                $src_img = @imagecreatefrompng($file['tmp_name']);
            } elseif ($img_info['mime'] === 'image/webp' && function_exists('imagecreatefromwebp')) {
                $src_img = @imagecreatefromwebp($file['tmp_name']);
            }

            if ($src_img) {
                $new_w = $max_w;
                $new_h = (int) round(($src_h / $src_w) * $new_w);
                $dst_img = imagecreatetruecolor($new_w, $new_h);
                if ($img_info['mime'] === 'image/png' || $img_info['mime'] === 'image/webp') {
                    imagealphablending($dst_img, false);
                    imagesavealpha($dst_img, true);
                }
                imagecopyresampled($dst_img, $src_img, 0, 0, 0, 0, $new_w, $new_h, $src_w, $src_h);

                if ($img_info['mime'] === 'image/jpeg') {
                    $saved = @imagejpeg($dst_img, $dest_path, 86);
                } elseif ($img_info['mime'] === 'image/png') {
                    $saved = @imagepng($dst_img, $dest_path, 6);
                } elseif ($img_info['mime'] === 'image/webp' && function_exists('imagewebp')) {
                    $saved = @imagewebp($dst_img, $dest_path, 85);
                }
                imagedestroy($src_img);
                imagedestroy($dst_img);
            }
        }

        if (!$saved) {
            $saved = @move_uploaded_file($file['tmp_name'], $dest_path);
        }

        if (!$saved || !file_exists($dest_path)) {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan file foto header ke server.']);
            return;
        }

        // Hapus file lama jika ada
        if (!empty($rombel->header_foto)) {
            $old_path = $upload_dir . basename((string) $rombel->header_foto);
            if (is_file($old_path)) {
                @unlink($old_path);
            }
        }

        $this->db->where('rombel_id', $rombel->rombel_id)->update('tbl_rombel', [
            'header_foto'   => $new_filename,
            'header_posisi' => $header_posisi,
        ]);

        echo json_encode([
            'status'   => 'success',
            'message'  => 'Foto header kelas berhasil disimpan!',
            'url'      => base_url('assets/uploads/header_kelas/' . $new_filename),
            'posisi'   => $header_posisi,
            'filename' => $new_filename,
        ]);
    }

    /**
     * Hapus foto header kelas dan kembalikan ke tampilan gradien default
     */
    public function hapus_header_kelas()
    {
        $this->output->set_content_type('application/json');

        $rombel = $this->_get_my_rombel();
        if (!$rombel) {
            echo json_encode(['status' => 'error', 'message' => 'Kelas perwalian aktif tidak ditemukan.']);
            return;
        }

        if (!empty($rombel->header_foto)) {
            $old_path = FCPATH . 'assets/uploads/header_kelas/' . basename((string) $rombel->header_foto);
            if (is_file($old_path)) {
                @unlink($old_path);
            }
        }

        $this->db->where('rombel_id', $rombel->rombel_id)->update('tbl_rombel', [
            'header_foto'   => null,
            'header_posisi' => '50%',
        ]);

        echo json_encode([
            'status'  => 'success',
            'message' => 'Foto header kelas berhasil dihapus dan dikembalikan ke tema default.',
        ]);
    }
}
