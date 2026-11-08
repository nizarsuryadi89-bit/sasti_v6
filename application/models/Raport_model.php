<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Raport_model extends CI_Model {
    
    private static $_leger_cache = [];

    public function __construct() {
        parent::__construct();
        $this->_ensure_table();
    }

    /**
     * Memastikan tabel tbl_raport_catatan tersedia (auto-migration)
     */
    private function _ensure_table()
    {
        if (!$this->db->table_exists('tbl_raport_catatan')) {
            $this->load->dbforge();
            $fields = [
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ],
                'nim' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                ],
                'tahun_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'tipe_ujian' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 10,
                    'default'    => 'psas', // psas / psat
                ],
                'semester' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 10,
                    'default'    => 'Ganjil',
                ],
                'catatan_walikelas' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                ],
                'sakit' => [
                    'type'       => 'INT',
                    'constraint' => 5,
                    'default'    => 0,
                ],
                'izin' => [
                    'type'       => 'INT',
                    'constraint' => 5,
                    'default'    => 0,
                ],
                'alpa' => [
                    'type'       => 'INT',
                    'constraint' => 5,
                    'default'    => 0,
                ],
                'ekskul_1' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => TRUE,
                ],
                'ekskul_1_predikat' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => TRUE,
                ],
                'ekskul_1_keterangan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                ],
                'ekskul_2' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => TRUE,
                ],
                'ekskul_2_predikat' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => TRUE,
                ],
                'ekskul_2_keterangan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                ],
                'ekskul_3' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => TRUE,
                ],
                'ekskul_3_predikat' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => TRUE,
                ],
                'ekskul_3_keterangan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                ],
                'kenaikan_kelas' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => TRUE,
                ],
                'tanggal_raport' => [
                    'type' => 'DATE',
                    'null' => TRUE,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ]
            ];
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key(['nim', 'tahun_id', 'tipe_ujian']);
            $this->dbforge->create_table('tbl_raport_catatan', TRUE);
        }
    }

    /**
     * Ambil data Tahun Ajaran Aktif
     */
    public function get_tahun_aktif()
    {
        $ta = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        if (!$ta) {
            $ta = $this->db->order_by('tahun_id', 'DESC')->get('tbl_tahunajaran')->row();
        }
        return $ta;
    }

    /**
     * Ambil data rombel yang diampu oleh walikelas (atau seluruh rombel untuk admin)
     */
    public function get_rombel_walikelas($guru_id = null, $is_admin = false)
    {
        $tahun_aktif = $this->get_tahun_aktif();
        $this->db->select('r.*, g.guru_namalengkap as nama_walikelas, g.guru_nip as nip_walikelas, ta.tahun_ajaran');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        if ($tahun_aktif) {
            $this->db->where('r.tahun_id', $tahun_aktif->tahun_id);
        }
        if (!$is_admin) {
            if (!empty($guru_id)) {
                $this->db->where('r.walikelas_id', $guru_id);
            } else {
                // Jika bukan admin dan tidak memiliki id guru valid, jangan berikan akses kelas apapun
                return [];
            }
        }
        $this->db->order_by('r.rombel_nama', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Dapatkan detail 1 rombel
     */
    public function get_detail_rombel($rombel_id)
    {
        $this->db->select('r.*, g.guru_namalengkap as nama_walikelas, g.guru_nip as nip_walikelas, ta.tahun_ajaran');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_guru g', 'r.walikelas_id = g.guru_id', 'left');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('r.rombel_id', $rombel_id);
        return $this->db->get()->row();
    }

    /**
     * Mengambil daftar jadwal / mata pelajaran di sebuah rombel yang valid untuk raport kurikulum.
     * Hanya mengambil mapel dengan is_raport = 1 (bukan Keputrian, Kewalikelasan, PPP, BK, dll),
     * serta mengelompokkan secara unik per mapel_id agar tidak terjadi baris mapel ganda (duplikat).
     */
    public function get_jadwal_rombel($rombel_id)
    {
        $this->db->select('j.*, m.nama_mapel, m.kode_mapel, m.no_urut, m.is_raport, m.kelompok, g.guru_namalengkap as nama_guru, g.guru_nip as nip_guru');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('j.rombel_id', $rombel_id);

        // Filter hanya mapel yang berstatus masuk raport
        $this->db->group_start();
        $this->db->where('m.is_raport', 1);
        $this->db->or_where('m.is_raport IS NULL', null, false);
        $this->db->group_end();

        // Safety exclusion kata kunci untuk kegiatan non-akademik / pembiasaan
        $non_mapel = ['Keputrian', 'Kewalikelasan', 'PPP', 'Pembiasaan', 'Pemetaan Minat', 'Pemataan Minat', 'Bimbingan', 'Konseling'];
        foreach ($non_mapel as $nm) {
            $this->db->not_like('m.nama_mapel', $nm);
        }

        $this->db->order_by('m.no_urut', 'ASC');
        $this->db->order_by('m.nama_mapel', 'ASC');
        $this->db->order_by('j.id', 'ASC');
        $raw_list = $this->db->get()->result();

        // Deduplikasi unik per mapel_id (mencegah duplikat karena jam jadwal ganda)
        $mapel_unique = [];
        foreach ($raw_list as $row) {
            $mid = $row->mapel_id;
            if (!isset($mapel_unique[$mid])) {
                $row->all_jadwal_ids = [(int)$row->id];
                $mapel_unique[$mid] = $row;
            } else {
                $mapel_unique[$mid]->all_jadwal_ids[] = (int)$row->id;
                // Lengkapi data guru jika entri pertama kosong
                if (empty($mapel_unique[$mid]->nama_guru) && !empty($row->nama_guru)) {
                    $mapel_unique[$mid]->nama_guru = $row->nama_guru;
                    $mapel_unique[$mid]->nip_guru  = $row->nip_guru;
                    $mapel_unique[$mid]->guru_id   = $row->guru_id;
                }
            }
        }

        return array_values($mapel_unique);
    }

    /**
     * Status kelengkapan pengisian nilai dari guru pengampu di sebuah rombel
     */
    public function get_status_pengisian_mapel($rombel_id)
    {
        $this->load->model('Siswa_model');
        $siswa_query = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel_id);
        $total_siswa = count($siswa_query);

        $jadwal_list = $this->get_jadwal_rombel($rombel_id);
        $result = [];

        foreach ($jadwal_list as $j) {
            $jids = !empty($j->all_jadwal_ids) ? $j->all_jadwal_ids : [$j->id];

            // Cek jumlah siswa yang sudah dinilai di tbl_nilai_mapel untuk jadwal-jadwal mapel ini
            $this->db->select('COUNT(DISTINCT siswa_nim) as total_dinilai,
                SUM(CASE WHEN (uas > 0 OR uts > 0) THEN 1 ELSE 0 END) as total_ujian,
                SUM(CASE WHEN (tugas1 > 0 OR tugas2 > 0 OR uh1 > 0) THEN 1 ELSE 0 END) as total_harian');
            $this->db->from('tbl_nilai_mapel');
            $this->db->where_in('jadwal_id', $jids);
            $stat = $this->db->get()->row();

            $dinilai = $stat ? (int)$stat->total_dinilai : 0;
            $ada_ujian = $stat ? (int)$stat->total_ujian : 0;
            $ada_harian = $stat ? (int)$stat->total_harian : 0;

            if ($total_siswa == 0) {
                $status_code = 'kosong';
                $status_label = 'Belum Ada Siswa';
                $badge_class = 'secondary';
                $percent = 0;
            } elseif ($dinilai >= $total_siswa && $ada_ujian >= $total_siswa) {
                $status_code = 'lengkap';
                $status_label = 'Nilai Lengkap';
                $badge_class = 'success';
                $percent = 100;
            } elseif ($dinilai > 0) {
                $status_code = 'sebagian';
                $status_label = 'Sebagian Terisi (' . $dinilai . '/' . $total_siswa . ')';
                $badge_class = 'warning';
                $percent = round(($dinilai / $total_siswa) * 100);
            } else {
                $status_code = 'belum';
                $status_label = 'Belum Diinput';
                $badge_class = 'danger';
                $percent = 0;
            }

            $result[] = (object) [
                'jadwal_id'    => $j->id,
                'mapel_id'     => $j->mapel_id,
                'nama_mapel'   => $j->nama_mapel,
                'kode_mapel'   => $j->kode_mapel,
                'nama_guru'    => $j->nama_guru ?: 'Belum Ditentukan',
                'nip_guru'     => $j->nip_guru ?: '-',
                'no_hp'        => isset($j->guru_nohp) ? $j->guru_nohp : '',
                'total_siswa'  => $total_siswa,
                'dinilai'      => $dinilai,
                'ada_ujian'    => $ada_ujian,
                'ada_harian'   => $ada_harian,
                'percent'      => $percent,
                'status_code'  => $status_code,
                'status_label' => $status_label,
                'badge_class'  => $badge_class
            ];
        }

        return $result;
    }

    /**
     * Hitung Nilai Akhir (NA) dari baris nilai siswa berdasarkan konfigurasi bobot jadwal
     */
    public function hitung_na($nilai_row, $jadwal, $tipe_ujian = 'psas')
    {
        $bobot_tugas  = isset($jadwal->bobot_tugas) && $jadwal->bobot_tugas > 0 ? (int)$jadwal->bobot_tugas : 30;
        $bobot_uh     = isset($jadwal->bobot_uh) && $jadwal->bobot_uh > 0 ? (int)$jadwal->bobot_uh : 30;
        $bobot_ujian  = isset($jadwal->bobot_ujian) && $jadwal->bobot_ujian > 0 ? (int)$jadwal->bobot_ujian : 40;
        $bobot_sikap  = isset($jadwal->bobot_sikap) ? (int)$jadwal->bobot_sikap : 0;
        $jumlah_tugas = isset($jadwal->jumlah_tugas) && $jadwal->jumlah_tugas > 0 ? (int)$jadwal->jumlah_tugas : 4;
        $jumlah_uh    = isset($jadwal->jumlah_uh) && $jadwal->jumlah_uh > 0 ? (int)$jadwal->jumlah_uh : 2;

        $total_bobot = $bobot_tugas + $bobot_uh + $bobot_ujian + $bobot_sikap;
        if ($total_bobot <= 0) $total_bobot = 100;

        // Rata-rata Tugas
        $sum_tugas = 0;
        for ($ti = 1; $ti <= $jumlah_tugas; $ti++) {
            $key = 'tugas' . $ti;
            $sum_tugas += isset($nilai_row[$key]) ? (float)$nilai_row[$key] : 0;
        }
        $avg_tugas = $jumlah_tugas > 0 ? ($sum_tugas / $jumlah_tugas) : 0;

        // Rata-rata UH
        $sum_uh = 0;
        for ($ui = 1; $ui <= $jumlah_uh; $ui++) {
            $key = 'uh' . $ui;
            $sum_uh += isset($nilai_row[$key]) ? (float)$nilai_row[$key] : 0;
        }
        $avg_uh = $jumlah_uh > 0 ? ($sum_uh / $jumlah_uh) : 0;

        // Ujian (UTS / Sumatif Tengah Semester & UAS / PSAS atau PSAT)
        $uts = isset($nilai_row['uts']) ? (float)$nilai_row['uts'] : 0;
        $uas = isset($nilai_row['uas']) ? (float)$nilai_row['uas'] : 0;

        // Rata-rata nilai ujian
        if ($uts > 0 && $uas > 0) {
            $avg_ujian = ($uts + $uas) / 2;
        } elseif ($uas > 0) {
            $avg_ujian = $uas;
        } elseif ($uts > 0) {
            $avg_ujian = $uts;
        } else {
            $avg_ujian = 0;
        }

        $sikap = isset($nilai_row['sikap']) ? (float)$nilai_row['sikap'] : 0;

        $na = ($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $avg_ujian * $bobot_ujian + $sikap * $bobot_sikap) / $total_bobot;
        $na_rounded = round($na);

        return [
            'avg_tugas' => round($avg_tugas, 1),
            'avg_uh'    => round($avg_uh, 1),
            'uts'       => $uts,
            'uas'       => $uas,
            'avg_ujian' => round($avg_ujian, 1),
            'sikap'     => $sikap,
            'na_murni'  => $na,
            'na'        => $na_rounded,
            'predikat'  => $this->get_predikat($na_rounded),
            'deskripsi' => $this->get_deskripsi_capaian($na_rounded, $jadwal->nama_mapel ?? '')
        ];
    }

    /**
     * Konversi Nilai ke Predikat
     */
    public function get_predikat($nilai)
    {
        if ($nilai >= 85) return 'A';
        if ($nilai >= 75) return 'B';
        if ($nilai >= 65) return 'C';
        if ($nilai > 0)   return 'D';
        return '-';
    }

    /**
     * Deskripsi Capaian Pembelajaran Kurikulum Merdeka
     */
    public function get_deskripsi_capaian($nilai, $nama_mapel = '')
    {
        if ($nilai >= 88) {
            return "Menunjukkan penguasaan materi yang sangat baik dalam mencapai seluruh tujuan pembelajaran pada capaian kompetensi " . $nama_mapel . ".";
        } elseif ($nilai >= 75) {
            return "Menunjukkan penguasaan materi yang baik dalam memahami konsep dasar dan mampu menyelesaikan tugas pembelajaran pada " . $nama_mapel . ".";
        } elseif ($nilai >= 65) {
            return "Menunjukkan penguasaan materi yang cukup dalam mencapai tujuan pembelajaran, perlu sedikit peningkatan konsistensi belajar pada materi " . $nama_mapel . ".";
        } elseif ($nilai > 0) {
            return "Perlu bimbingan dan pendampingan intensif secara bertahap dalam memahami materi pokok dan tujuan pembelajaran " . $nama_mapel . ".";
        }
        return "Belum ada capaian nilai pembelajaran yang terekam.";
    }

    /**
     * Ambil Leger Nilai Kelas (Matrix seluruh siswa x seluruh mapel)
     */
    public function get_leger_nilai_kelas($rombel_id, $tipe_ujian = 'psas')
    {
        $cache_key = $rombel_id . '_' . strtolower($tipe_ujian);
        if (isset(self::$_leger_cache[$cache_key])) {
            return self::$_leger_cache[$cache_key];
        }

        $this->load->model('Siswa_model');
        $siswa_list = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel_id);
        $jadwal_list = $this->get_jadwal_rombel($rombel_id);

        if (empty($siswa_list) || empty($jadwal_list)) {
            return [
                'siswa' => [],
                'jadwal' => $jadwal_list,
                'mapel_stat' => []
            ];
        }

        // Kumpulkan seluruh jadwal_id dari semua mapel unik
        $all_jadwal_ids = [];
        $jadwal_to_subject_key = [];
        foreach ($jadwal_list as $j) {
            $jids = !empty($j->all_jadwal_ids) ? $j->all_jadwal_ids : [$j->id];
            foreach ($jids as $jid) {
                $all_jadwal_ids[] = (int)$jid;
                $jadwal_to_subject_key[$jid] = $j->id;
            }
        }
        $all_jadwal_ids = array_unique($all_jadwal_ids);

        $nilai_matrix = []; // [nim][subject_j_id] => row
        if (!empty($all_jadwal_ids)) {
            $this->db->where_in('jadwal_id', $all_jadwal_ids);
            $nilai_all = $this->db->get('tbl_nilai_mapel')->result_array();

            foreach ($nilai_all as $n) {
                $subj_key = $jadwal_to_subject_key[$n['jadwal_id']] ?? $n['jadwal_id'];
                $nim = $n['siswa_nim'];

                if (!isset($nilai_matrix[$nim][$subj_key])) {
                    $nilai_matrix[$nim][$subj_key] = $n;
                } else {
                    // Jika ada nilai di beberapa jadwal_id pada mapel yang sama, prioritaskan baris yang memiliki skor lebih lengkap
                    $existing = $nilai_matrix[$nim][$subj_key];
                    $score_exist = ($existing['uas'] ?? 0) + ($existing['uts'] ?? 0) + ($existing['uh1'] ?? 0) + ($existing['tugas1'] ?? 0);
                    $score_new = ($n['uas'] ?? 0) + ($n['uts'] ?? 0) + ($n['uh1'] ?? 0) + ($n['tugas1'] ?? 0);
                    if ($score_new > $score_exist) {
                        $nilai_matrix[$nim][$subj_key] = $n;
                    }
                }
            }
        }

        $leger_data = [];

        foreach ($siswa_list as $s) {
            $total_nilai = 0;
            $mapel_terisi = 0;
            $nilai_per_mapel = [];

            foreach ($jadwal_list as $j) {
                $row_nilai = $nilai_matrix[$s->nim][$j->id] ?? [];
                $kalkulasi = $this->hitung_na($row_nilai, $j, $tipe_ujian);

                $nilai_per_mapel[$j->id] = $kalkulasi;

                if ($kalkulasi['na'] > 0) {
                    $total_nilai += $kalkulasi['na'];
                    $mapel_terisi++;
                }
            }

            $total_mapel = count($jadwal_list);
            $rata_rata = $total_mapel > 0 ? round($total_nilai / $total_mapel, 2) : 0;

            $leger_data[] = [
                'nim'             => $s->nim,
                'nisn'            => $s->nisn,
                'nama'            => $s->nama,
                'jk'              => $s->jenis_kelamin,
                'foto'            => $s->foto,
                'nilai_per_mapel' => $nilai_per_mapel,
                'total_nilai'     => $total_nilai,
                'rata_rata'       => $rata_rata,
                'mapel_terisi'    => $mapel_terisi,
                'total_mapel'     => $total_mapel,
                'ranking'         => 0
            ];
        }

        // Hitung Ranking
        usort($leger_data, function ($a, $b) {
            if ($b['rata_rata'] == $a['rata_rata']) {
                return $b['total_nilai'] <=> $a['total_nilai'];
            }
            return $b['rata_rata'] <=> $a['rata_rata'];
        });

        $rank = 1;
        foreach ($leger_data as &$item) {
            $item['ranking'] = $rank++;
        }
        unset($item);

        // Urutkan kembali sesuai nama siswa untuk tampilan default tabel
        $leger_by_nama = $leger_data;
        usort($leger_by_nama, function ($a, $b) {
            return strnatcasecmp($a['nama'], $b['nama']);
        });

        // Hitung statistik per mapel (Rata-rata, Tertinggi, Terendah)
        $mapel_stat = [];
        foreach ($jadwal_list as $j) {
            $scores = [];
            foreach ($leger_data as $ld) {
                $val = $ld['nilai_per_mapel'][$j->id]['na'] ?? 0;
                if ($val > 0) {
                    $scores[] = $val;
                }
            }
            $mapel_stat[$j->id] = [
                'avg' => count($scores) > 0 ? round(array_sum($scores) / count($scores), 1) : 0,
                'max' => count($scores) > 0 ? max($scores) : 0,
                'min' => count($scores) > 0 ? min($scores) : 0,
            ];
        }

        self::$_leger_cache[$cache_key] = [
            'siswa'       => $leger_by_nama,
            'siswa_rank'  => $leger_data,
            'jadwal'      => $jadwal_list,
            'mapel_stat'  => $mapel_stat
        ];

        return self::$_leger_cache[$cache_key];
    }

    /**
     * Dapatkan data lengkap satu siswa untuk pencetakan Raport PSAS / PSAT
     */
    public function get_raport_siswa($nim, $rombel_id, $tipe_ujian = 'psas')
    {
        $this->load->model('Siswa_model');
        $siswa_raw = $this->Siswa_model->get_siswa_by_nim($nim);
        if (!$siswa_raw) {
            return null;
        }
        $siswa = is_array($siswa_raw) ? (object) $siswa_raw : $siswa_raw;

        $rombel = $this->get_detail_rombel($rombel_id);
        $sekolah = $this->db->get('tbl_sekolah')->row();
        $tahun_aktif = $this->get_tahun_aktif();

        $jadwal_list = $this->get_jadwal_rombel($rombel_id);
        $mapel_raport = [];
        $total_na = 0;
        $count_mapel = 0;

        foreach ($jadwal_list as $j) {
            $jids = !empty($j->all_jadwal_ids) ? $j->all_jadwal_ids : [$j->id];
            $this->db->where_in('jadwal_id', $jids);
            $this->db->where('siswa_nim', $nim);
            $nilai_rows = $this->db->get('tbl_nilai_mapel')->result_array() ?: [];

            $nilai_row = [];
            if (!empty($nilai_rows)) {
                // Prioritaskan baris yang memiliki skor terisi
                foreach ($nilai_rows as $nr) {
                    if (empty($nilai_row)) {
                        $nilai_row = $nr;
                    } else {
                        $score_curr = ($nr['uas'] ?? 0) + ($nr['uts'] ?? 0) + ($nr['uh1'] ?? 0) + ($nr['tugas1'] ?? 0);
                        $score_prev = ($nilai_row['uas'] ?? 0) + ($nilai_row['uts'] ?? 0) + ($nilai_row['uh1'] ?? 0) + ($nilai_row['tugas1'] ?? 0);
                        if ($score_curr > $score_prev) {
                            $nilai_row = $nr;
                        }
                    }
                }
            }

            $kalkulasi = $this->hitung_na($nilai_row, $j, $tipe_ujian);

            $mapel_raport[] = [
                'jadwal_id'       => $j->id,
                'mapel_id'        => $j->mapel_id,
                'nama_mapel'      => $j->nama_mapel,
                'kode_mapel'      => $j->kode_mapel,
                'nama_guru'       => $j->nama_guru,
                'nip_guru'        => $j->nip_guru,
                'nilai_akhir'     => $kalkulasi['na'],
                'predikat'        => $kalkulasi['predikat'],
                'deskripsi'       => $kalkulasi['deskripsi'],
                'rincian'         => $kalkulasi
            ];

            if ($kalkulasi['na'] > 0) {
                $total_na += $kalkulasi['na'];
                $count_mapel++;
            }
        }

        $rata_rata_na = $count_mapel > 0 ? round($total_na / $count_mapel, 1) : 0;

        // Ambil data catatan walikelas, kehadiran, ekstrakurikuler dari tbl_raport_catatan
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : ($rombel ? $rombel->tahun_id : 0);
        $this->db->where('nim', $nim);
        $this->db->where('tahun_id', $tahun_id);
        $this->db->where('tipe_ujian', $tipe_ujian);
        $catatan = $this->db->get('tbl_raport_catatan')->row();

        // Hitung kehadiran otomatis jika belum diset manual di catatan
        $sakit = 0;
        $izin = 0;
        $alpa = 0;

        if ($catatan) {
            $sakit = (int)$catatan->sakit;
            $izin = (int)$catatan->izin;
            $alpa = (int)$catatan->alpa;
        } else {
            // Kalkulasi dari tbl_absensi_mapel
            $this->db->select('status, COUNT(*) as jml');
            $this->db->where('siswa_nim', $nim);
            $this->db->where('rombel_id', $rombel_id);
            $this->db->where_in('status', ['Sakit', 'Izin', 'Alpa']);
            $this->db->group_by('status');
            $absen_q = $this->db->get('tbl_absensi_mapel')->result();
            foreach ($absen_q as $ab) {
                if (strtolower($ab->status) == 'sakit') $sakit = (int)$ab->jml;
                if (strtolower($ab->status) == 'izin')  $izin = (int)$ab->jml;
                if (strtolower($ab->status) == 'alpa')  $alpa = (int)$ab->jml;
            }
        }

        // Tentukan Fase Kurikulum Merdeka berdasarkan nama rombel/tingkat kelas
        $kelas_tingkat = strtoupper($rombel ? $rombel->rombel_nama : '');
        $fase = 'Fase F';
        if (strpos($kelas_tingkat, 'X -') === 0 || strpos($kelas_tingkat, '10') === 0 || (isset($rombel->kelas) && $rombel->kelas == 10)) {
            $fase = 'Fase E';
        }

        // Hitung Ranking Siswa di Kelasnya
        $leger = $this->get_leger_nilai_kelas($rombel_id, $tipe_ujian);
        $rank_siswa = 1;
        $total_siswa = count($leger['siswa_rank']);
        foreach ($leger['siswa_rank'] as $idx => $sr) {
            if ($sr['nim'] == $nim) {
                $rank_siswa = $sr['ranking'];
                break;
            }
        }

        return [
            'siswa'           => $siswa,
            'rombel'          => $rombel,
            'sekolah'         => $sekolah,
            'tahun_aktif'     => $tahun_aktif,
            'tipe_ujian'      => strtolower($tipe_ujian),
            'judul_ujian'     => strtoupper($tipe_ujian) == 'PSAT' ? 'Penilaian Sumatif Akhir Tahun (PSAT)' : 'Penilaian Sumatif Akhir Semester (PSAS)',
            'semester_label'  => strtoupper($tipe_ujian) == 'PSAT' ? 'Genap (2)' : 'Ganjil (1)',
            'fase'            => $fase,
            'mapel_raport'    => $mapel_raport,
            'total_na'        => $total_na,
            'rata_rata_na'    => $rata_rata_na,
            'ranking'         => $rank_siswa,
            'total_siswa'     => $total_siswa,
            'sakit'           => $sakit,
            'izin'            => $izin,
            'alpa'            => $alpa,
            'catatan'         => $catatan,
            'catatan_walikelas' => $catatan && !empty($catatan->catatan_walikelas) ? $catatan->catatan_walikelas : ($siswa->catatan_walikelas ?? 'Pertahankan prestasi belajar dan tingkatkan terus keaktifan serta kedisiplinan dalam setiap kegiatan pembelajaran.'),
            'kenaikan_kelas'  => $catatan ? $catatan->kenaikan_kelas : ''
        ];
    }

    /**
     * Dapatkan data raport massal seluruh siswa dalam 1 rombel dengan optimasi batch query (sangat cepat, anti-timeout)
     */
    public function get_raport_massal($rombel_id, $tipe_ujian = 'psas')
    {
        $tipe_ujian = strtolower($tipe_ujian);
        $rombel = $this->get_detail_rombel($rombel_id);
        if (!$rombel) {
            return [];
        }

        $sekolah = $this->db->get('tbl_sekolah')->row();
        $tahun_aktif = $this->get_tahun_aktif();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : ($rombel ? $rombel->tahun_id : 0);

        // 1. Ambil Leger Nilai Kelas sekaligus (hanya 1x kalkulasi untuk seluruh kelas)
        $leger = $this->get_leger_nilai_kelas($rombel_id, $tipe_ujian);
        if (empty($leger['siswa'])) {
            return [];
        }

        $jadwal_list = $leger['jadwal'];
        $total_siswa = count($leger['siswa']);

        // Peta ranking: [nim] => ranking
        $rank_map = [];
        foreach ($leger['siswa_rank'] as $sr) {
            $rank_map[$sr['nim']] = $sr['ranking'];
        }

        // Peta leger per siswa: [nim] => row leger
        $leger_map = [];
        foreach ($leger['siswa'] as $ls) {
            $leger_map[$ls['nim']] = $ls;
        }

        // 2. Ambil profil lengkap siswa di kelas
        $this->load->model('Siswa_model');
        $siswa_raw_list = $this->Siswa_model->get_siswa_by_kelas_with_history($rombel_id);
        $all_nims = [];
        foreach ($siswa_raw_list as $s) {
            $s_obj = is_array($s) ? (object)$s : $s;
            $all_nims[] = $s_obj->nim;
        }

        // 3. Ambil data catatan walikelas seluruh siswa sekaligus
        $catatan_map = [];
        if (!empty($all_nims)) {
            $this->db->where_in('nim', $all_nims);
            $this->db->where('tahun_id', $tahun_id);
            $this->db->where('tipe_ujian', $tipe_ujian);
            $cat_rows = $this->db->get('tbl_raport_catatan')->result();
            foreach ($cat_rows as $cr) {
                $catatan_map[$cr->nim] = $cr;
            }
        }

        // 4. Ambil absensi mapel seluruh siswa di rombel ini sekaligus
        $absen_map = []; // [nim]['sakit'|'izin'|'alpa'] => jml
        $this->db->select('siswa_nim, status, COUNT(*) as jml');
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where_in('status', ['Sakit', 'Izin', 'Alpa']);
        $this->db->group_by(['siswa_nim', 'status']);
        $ab_rows = $this->db->get('tbl_absensi_mapel')->result();
        foreach ($ab_rows as $ab) {
            $st = strtolower($ab->status);
            $absen_map[$ab->siswa_nim][$st] = (int)$ab->jml;
        }

        // Fase Kurikulum
        $kelas_tingkat = strtoupper($rombel ? $rombel->rombel_nama : '');
        $fase = 'Fase F';
        if (strpos($kelas_tingkat, 'X -') === 0 || strpos($kelas_tingkat, '10') === 0 || (isset($rombel->kelas) && $rombel->kelas == 10)) {
            $fase = 'Fase E';
        }

        $judul_ujian = strtoupper($tipe_ujian) == 'PSAT' ? 'Penilaian Sumatif Akhir Tahun (PSAT)' : 'Penilaian Sumatif Akhir Semester (PSAS)';
        $semester_label = strtoupper($tipe_ujian) == 'PSAT' ? 'Genap (2)' : 'Ganjil (1)';

        // 5. Susun hasil raport untuk setiap siswa secara cepat dalam memori
        $raport_semua = [];
        foreach ($siswa_raw_list as $s_item) {
            $s_obj = is_array($s_item) ? (object)$s_item : $s_item;
            $nim = $s_obj->nim;

            $leger_siswa = $leger_map[$nim] ?? null;
            $catatan = $catatan_map[$nim] ?? null;

            // Presensi
            $sakit = 0; $izin = 0; $alpa = 0;
            if ($catatan) {
                $sakit = (int)$catatan->sakit;
                $izin  = (int)$catatan->izin;
                $alpa  = (int)$catatan->alpa;
            } else {
                $sakit = $absen_map[$nim]['sakit'] ?? 0;
                $izin  = $absen_map[$nim]['izin'] ?? 0;
                $alpa  = $absen_map[$nim]['alpa'] ?? 0;
            }

            // Susun mapel raport siswa
            $mapel_raport = [];
            $total_na = 0;
            $count_mapel = 0;

            foreach ($jadwal_list as $j) {
                $kalkulasi = $leger_siswa['nilai_per_mapel'][$j->id] ?? [
                    'na' => 0,
                    'predikat' => '-',
                    'deskripsi' => $this->get_deskripsi_capaian(0, $j->nama_mapel)
                ];

                $mapel_raport[] = [
                    'jadwal_id'       => $j->id,
                    'mapel_id'        => $j->mapel_id,
                    'nama_mapel'      => $j->nama_mapel,
                    'kode_mapel'      => $j->kode_mapel,
                    'nama_guru'       => $j->nama_guru,
                    'nip_guru'        => $j->nip_guru,
                    'nilai_akhir'     => $kalkulasi['na'],
                    'predikat'        => $kalkulasi['predikat'],
                    'deskripsi'       => $kalkulasi['deskripsi'],
                    'rincian'         => $kalkulasi
                ];

                if ($kalkulasi['na'] > 0) {
                    $total_na += $kalkulasi['na'];
                    $count_mapel++;
                }
            }

            $rata_rata_na = $count_mapel > 0 ? round($total_na / $count_mapel, 1) : 0;
            $rank_siswa = $rank_map[$nim] ?? 1;

            $raport_semua[] = [
                'siswa'             => $s_obj,
                'rombel'            => $rombel,
                'sekolah'           => $sekolah,
                'tahun_aktif'       => $tahun_aktif,
                'tipe_ujian'        => $tipe_ujian,
                'judul_ujian'       => $judul_ujian,
                'semester_label'    => $semester_label,
                'fase'              => $fase,
                'mapel_raport'      => $mapel_raport,
                'total_na'          => $total_na,
                'rata_rata_na'      => $rata_rata_na,
                'ranking'           => $rank_siswa,
                'total_siswa'       => $total_siswa,
                'sakit'             => $sakit,
                'izin'              => $izin,
                'alpa'              => $alpa,
                'catatan'           => $catatan,
                'catatan_walikelas' => $catatan && !empty($catatan->catatan_walikelas) ? $catatan->catatan_walikelas : ($s_obj->catatan_walikelas ?? 'Pertahankan prestasi belajar dan tingkatkan terus keaktifan serta kedisiplinan dalam setiap kegiatan pembelajaran.'),
                'kenaikan_kelas'    => $catatan ? $catatan->kenaikan_kelas : ''
            ];
        }

        return $raport_semua;
    }

    /**
     * Simpan / Perbarui Catatan Raport (Wali Kelas)
     */
    public function simpan_catatan_raport($data)
    {
        $nim        = $data['nim'];
        $tahun_id   = $data['tahun_id'];
        $tipe_ujian = strtolower($data['tipe_ujian']);

        $this->db->where('nim', $nim);
        $this->db->where('tahun_id', $tahun_id);
        $this->db->where('tipe_ujian', $tipe_ujian);
        $existing = $this->db->get('tbl_raport_catatan')->row();

        $data['updated_at'] = date('Y-m-d H:i:s');

        if ($existing) {
            $this->db->where('id', $existing->id);
            return $this->db->update('tbl_raport_catatan', $data);
        } else {
            return $this->db->insert('tbl_raport_catatan', $data);
        }
    }
}
