<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kuis_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->ensure_kuis_schema();
    }

    private function ensure_kuis_schema()
    {
        if (!$this->db->table_exists('tbl_kuis')) {
            return;
        }

        $this->load->dbforge();

        if (!$this->db->field_exists('tipe_kuis', 'tbl_kuis')) {
            $this->dbforge->add_column('tbl_kuis', [
                'tipe_kuis' => [
                    'type' => 'ENUM',
                    'constraint' => ['reguler', 'susulan'],
                    'default' => 'reguler',
                ],
            ]);
        }

        // Flag untuk menentukan apakah kuis ikut masuk tagihan wali kelas.
        if (!$this->db->field_exists('lapor_walikelas', 'tbl_kuis')) {
            $this->dbforge->add_column('tbl_kuis', [
                'lapor_walikelas' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 1,
                    'null' => FALSE,
                ],
            ]);
        }

        if (!$this->db->field_exists('kuis_referensi_id', 'tbl_kuis')) {
            $this->dbforge->add_column('tbl_kuis', [
                'kuis_referensi_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                ],
            ]);
        }

        if (!$this->db->field_exists('is_koku', 'tbl_kuis')) {
            $this->dbforge->add_column('tbl_kuis', [
                'is_koku' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'null' => FALSE,
                ],
                'koku_tahun_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                ],
                'koku_kategori' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => TRUE,
                ],
            ]);
        }

        if (!$this->db->field_exists('random_soal', 'tbl_kuis')) {
            $this->dbforge->add_column('tbl_kuis', [
                'random_soal' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 1,
                    'null' => FALSE,
                ],
            ]);
        }

        if (!$this->db->field_exists('is_publik', 'tbl_kuis')) {
            $this->dbforge->add_column('tbl_kuis', [
                'is_publik' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'null' => FALSE,
                ],
                'deskripsi_publik' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                ],
            ]);
        }

        if (!$this->db->field_exists('is_komposisi_soal', 'tbl_kuis')) {
            $this->dbforge->add_column('tbl_kuis', [
                'is_komposisi_soal' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'null' => FALSE,
                ],
                'komposisi_soal' => [
                    'type' => 'TEXT',
                    'null' => TRUE,
                ],
            ]);
        }

        if (!$this->db->table_exists('tbl_kuis_peserta_umum')) {
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'kuis_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'nomor_peserta' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                ],
                'nama_lengkap' => [
                    'type' => 'VARCHAR',
                    'constraint' => 150,
                ],
                'asal_sekolah' => [
                    'type' => 'VARCHAR',
                    'constraint' => 150,
                ],
                'no_wa' => [
                    'type' => 'VARCHAR',
                    'constraint' => 30,
                ],
                'email' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => TRUE,
                ],
                'password' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ],
                'last_login' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                ]
            ]);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('kuis_id');
            $this->dbforge->add_key('nomor_peserta');
            $this->dbforge->add_key('no_wa');
            $this->dbforge->create_table('tbl_kuis_peserta_umum', TRUE);
        }

        if ($this->db->table_exists('tbl_kuis_peserta_umum')) {
            // Pastikan collation nomor_peserta seragam dengan tbl_kuis_hasil.siswa_nim (utf8mb4_unicode_ci)
            @$this->db->query("ALTER TABLE `tbl_kuis_peserta_umum` MODIFY `nomor_peserta` VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL");
        }
    }

    /**
     * Susun soal yang ditampilkan ke siswa (acak urutan/pilihan per siswa, optional limit).
     *
     * @param array $all_soal
     * @param object $kuis
     * @param string|null $saved_order_json JSON array id soal dari tbl_kuis_hasil.soal_terpilih
     * @return array{soal: array, saved_order: int[]}
     */
    public function prepare_soal_for_siswa($all_soal, $kuis, $saved_order_json = null)
    {
        $soal = is_array($all_soal) ? $all_soal : [];
        $limit_soal = isset($kuis->limit_soal) ? (int) $kuis->limit_soal : 0;
        $random_soal = true;
        if ($this->db->field_exists('random_soal', 'tbl_kuis')) {
            $random_soal = !isset($kuis->random_soal) || (int) $kuis->random_soal === 1;
        }

        $saved_order = null;
        if (!empty($saved_order_json)) {
            $decoded = json_decode($saved_order_json, true);
            if (is_array($decoded)) {
                $saved_order = $decoded;
            }
        }

        if (!is_array($saved_order) || empty($saved_order)) {
            $is_komposisi = !empty($kuis->is_komposisi_soal) && !empty($kuis->komposisi_soal);
            $komposisi = [];
            if ($is_komposisi) {
                $komposisi = is_string($kuis->komposisi_soal) ? json_decode($kuis->komposisi_soal, true) : (array) $kuis->komposisi_soal;
                if (!is_array($komposisi) || array_sum($komposisi) <= 0) {
                    $is_komposisi = false;
                }
            }

            if ($is_komposisi) {
                // Kelompokkan bank soal kuis berdasarkan tipe soal yang dinormalisasi
                $grouped = [];
                foreach ($soal as $s) {
                    $ts = strtolower(trim((string) $s->tipe_soal));
                    if (empty($ts)) {
                        $ts = (!empty($s->opsi_a) || !empty($s->opsi_b)) ? 'pilihan_ganda' : 'isian';
                    }
                    if ($ts === 'pilihan_ganda' && empty($s->opsi_a) && empty($s->opsi_b)) {
                        $ts = 'isian';
                    }
                    if ($ts === 'essay' || $ts === 'uraian') $ts = 'essai';
                    $grouped[$ts][] = $s;
                }

                $selected_soal = [];
                $urutan_tipe = ['pilihan_ganda', 'ceklis', 'matching', 'benar_salah', 'isian', 'essai'];
                foreach (array_keys($komposisi) as $k_type) {
                    if (!in_array($k_type, $urutan_tipe)) {
                        $urutan_tipe[] = $k_type;
                    }
                }

                // Ambil kuota soal per tipe secara acak
                foreach ($urutan_tipe as $tipe) {
                    $kuota = isset($komposisi[$tipe]) ? (int) $komposisi[$tipe] : 0;
                    if ($kuota <= 0) continue;

                    $pool = $grouped[$tipe] ?? [];
                    if (empty($pool)) continue;

                    if ($random_soal) {
                        shuffle($pool);
                    }
                    $picked = array_slice($pool, 0, $kuota);
                    foreach ($picked as $p) {
                        $selected_soal[] = $p;
                    }
                }

                if (!empty($selected_soal)) {
                    $soal = $selected_soal;
                } else {
                    if ($random_soal) {
                        shuffle($soal);
                    }
                    if ($limit_soal > 0 && count($soal) > $limit_soal) {
                        $soal = array_slice($soal, 0, $limit_soal);
                    }
                }
            } else {
                if ($random_soal) {
                    shuffle($soal);
                }
                if ($limit_soal > 0 && count($soal) > $limit_soal) {
                    $soal = array_slice($soal, 0, $limit_soal);
                }
            }
            $saved_order = array_map(function ($s) {
                return (int) $s->id;
            }, $soal);
        } else {
            $saved_order = array_map('intval', $saved_order);
            $filtered_soal = [];
            foreach ($soal as $s) {
                if (in_array((int) $s->id, $saved_order, true)) {
                    $filtered_soal[] = $s;
                }
            }
            $soal = $filtered_soal;

            $order_map = array_flip(array_map('intval', $saved_order));
            usort($soal, function ($a, $b) use ($order_map) {
                return ($order_map[(int) $a->id] ?? 99999) <=> ($order_map[(int) $b->id] ?? 99999);
            });
        }

        return [
            'soal' => $soal,
            'saved_order' => $saved_order,
        ];
    }

    public function siswa_sudah_ikut_kuis($kuis_id, $nim)
    {
        return $this->db
            ->where('kuis_id', (int) $kuis_id)
            ->where('siswa_nim', $nim)
            ->count_all_results('tbl_kuis_hasil') > 0;
    }

    public function siswa_can_access_kuis($kuis, $nim)
    {
        $tipe = isset($kuis->tipe_kuis) ? $kuis->tipe_kuis : 'reguler';
        if ($tipe === 'susulan') {
            $ref_id = (int) ($kuis->kuis_referensi_id ?? 0);
            if ($ref_id <= 0 || $this->siswa_sudah_ikut_kuis($ref_id, $nim)) {
                return false;
            }
        }

        // Validasi Sesi Ujian (50% Siswa Ganjil/Genap atau Besar/Kecil)
        if (!empty($kuis->is_sesi) && !empty($kuis->tipe_sesi) && $kuis->tipe_sesi !== 'none') {
            $sesi_access = $this->check_siswa_sesi_access($kuis, $nim);
            if (!$sesi_access['allowed']) {
                return false;
            }
        }

        return true;
    }

    /**
     * Helper mengambil rombel_id dari jadwal_id
     */
    public function get_rombel_id_by_jadwal($jadwal_id)
    {
        $j = $this->db->select('rombel_id')->get_where('tbl_jadwal', ['id' => (int)$jadwal_id])->row();
        return $j ? (int)$j->rombel_id : 0;
    }

    /**
     * Hitung nomor urut absen dan tentukan sesi siswa di rombel
     * Berdasarkan standar sekolah: ORDER BY nama ASC untuk siswa aktif
     */
    public function get_siswa_sesi_info($rombel_id, $nim, $tipe_sesi = 'ganjil_genap')
    {
        $rombel_id = (int)$rombel_id;
        $students = $this->db->select('nim, nama')
            ->from('tbl_siswa')
            ->where('rombel_id', $rombel_id)
            ->where('status', '1')
            ->order_by('nama', 'ASC')
            ->get()
            ->result();

        $total_siswa = count($students);
        $no_absen = 0;
        $student_nama = '';

        foreach ($students as $idx => $s) {
            if ($s->nim == $nim) {
                $no_absen = $idx + 1;
                $student_nama = $s->nama;
                break;
            }
        }

        $sesi = 1;
        $label_sesi = 'Sesi 1';

        if ($tipe_sesi === 'ganjil_genap') {
            if ($no_absen % 2 !== 0) {
                $sesi = 1;
                $label_sesi = 'Sesi 1 (Absen Ganjil)';
            } else {
                $sesi = 2;
                $label_sesi = 'Sesi 2 (Absen Genap)';
            }
        } elseif ($tipe_sesi === 'besar_kecil') {
            $half = (int)ceil($total_siswa / 2);
            if ($no_absen <= $half) {
                $sesi = 1;
                $label_sesi = "Sesi 1 (Absen 1 - {$half})";
            } else {
                $sesi = 2;
                $label_sesi = "Sesi 2 (Absen " . ($half + 1) . " - {$total_siswa})";
            }
        }

        return [
            'nim'          => $nim,
            'nama'         => $student_nama,
            'no_absen'     => $no_absen,
            'total_siswa'  => $total_siswa,
            'sesi'         => $sesi,
            'label_sesi'   => $label_sesi,
            'tipe_sesi'    => $tipe_sesi
        ];
    }

    /**
     * Cek apakah siswa diizinkan masuk ke kuis berdasarkan sesi aktif
     */
    public function check_siswa_sesi_access($kuis, $nim)
    {
        if (empty($kuis->is_sesi) || empty($kuis->tipe_sesi) || $kuis->tipe_sesi === 'none') {
            return [
                'allowed'     => true,
                'is_sesi'     => false,
                'message'     => 'OK'
            ];
        }

        $rombel_id = $this->get_rombel_id_by_jadwal($kuis->jadwal_id);
        $sesi_info = $this->get_siswa_sesi_info($rombel_id, $nim, $kuis->tipe_sesi);

        $sesi_aktif = $kuis->sesi_aktif ?? '1';

        // Jika mode 'all', kedua sesi boleh masuk
        if ($sesi_aktif === 'all') {
            return [
                'allowed'     => true,
                'is_sesi'     => true,
                'sesi_siswa'  => $sesi_info['sesi'],
                'no_absen'    => $sesi_info['no_absen'],
                'sesi_aktif'  => 'all',
                'label_sesi'  => $sesi_info['label_sesi'],
                'message'     => 'Semua sesi diizinkan masuk.'
            ];
        }

        // Cek kecocokan sesi siswa dengan sesi aktif
        if ((int)$sesi_info['sesi'] === (int)$sesi_aktif) {
            return [
                'allowed'     => true,
                'is_sesi'     => true,
                'sesi_siswa'  => $sesi_info['sesi'],
                'no_absen'    => $sesi_info['no_absen'],
                'sesi_aktif'  => $sesi_aktif,
                'label_sesi'  => $sesi_info['label_sesi'],
                'message'     => 'OK'
            ];
        } else {
            $pesan = "Akses Ditolak: Anda terdaftar di {$sesi_info['label_sesi']} (No. Absen {$sesi_info['no_absen']}). Saat ini sedang berlangsung Sesi {$sesi_aktif}. Silakan tunggu giliran sesi Anda dibuka oleh guru pengawas.";
            return [
                'allowed'     => false,
                'is_sesi'     => true,
                'sesi_siswa'  => $sesi_info['sesi'],
                'no_absen'    => $sesi_info['no_absen'],
                'sesi_aktif'  => $sesi_aktif,
                'label_sesi'  => $sesi_info['label_sesi'],
                'message'     => $pesan
            ];
        }
    }

    /**
     * Dapatkan token efektif yang harus diinput siswa (Token Sesi 1 atau Token Sesi 2)
     */
    public function get_token_efektif_for_siswa($kuis, $nim)
    {
        if (empty($kuis->token) && empty($kuis->token_sesi_2)) {
            return '';
        }

        if (!empty($kuis->is_sesi) && !empty($kuis->tipe_sesi) && $kuis->tipe_sesi !== 'none') {
            $rombel_id = $this->get_rombel_id_by_jadwal($kuis->jadwal_id);
            $sesi_info = $this->get_siswa_sesi_info($rombel_id, $nim, $kuis->tipe_sesi);
            if ($sesi_info['sesi'] === 2 && !empty($kuis->token_sesi_2)) {
                return trim($kuis->token_sesi_2);
            }
        }

        return trim($kuis->token);
    }

    /**
     * Pratinjau daftar nama siswa per sesi untuk guru di modal pengaturan kuis
     */
    public function get_preview_pembagian_sesi($rombel_id, $tipe_sesi = 'ganjil_genap')
    {
        $rombel_id = (int)$rombel_id;
        $students = $this->db->select('nim, nama')
            ->from('tbl_siswa')
            ->where('rombel_id', $rombel_id)
            ->where('status', '1')
            ->order_by('nama', 'ASC')
            ->get()
            ->result();

        $total = count($students);
        $sesi_1 = [];
        $sesi_2 = [];

        $half = (int)ceil($total / 2);

        foreach ($students as $idx => $s) {
            $no_absen = $idx + 1;
            $data_siswa = [
                'no_absen' => $no_absen,
                'nim'      => $s->nim,
                'nama'     => $s->nama
            ];

            if ($tipe_sesi === 'ganjil_genap') {
                if ($no_absen % 2 !== 0) {
                    $sesi_1[] = $data_siswa;
                } else {
                    $sesi_2[] = $data_siswa;
                }
            } else {
                if ($no_absen <= $half) {
                    $sesi_1[] = $data_siswa;
                } else {
                    $sesi_2[] = $data_siswa;
                }
            }
        }

        return [
            'total_siswa' => $total,
            'tipe_sesi'   => $tipe_sesi,
            'sesi_1'      => $sesi_1,
            'sesi_2'      => $sesi_2,
            'count_1'     => count($sesi_1),
            'count_2'     => count($sesi_2)
        ];
    }

    public function get_kuis_visible_for_siswa($jadwal_id, $nim)
    {
        $all = $this->get_kuis_by_jadwal($jadwal_id);
        $visible = [];
        foreach ($all as $kuis) {
            if ($this->siswa_can_access_kuis($kuis, $nim)) {
                $visible[] = $kuis;
            }
        }
        return $visible;
    }

    public function get_siswa_belum_ikut($kuis_referensi_id, $rombel_id)
    {
        $kuis_referensi_id = (int) $kuis_referensi_id;
        $rombel_id = (int) $rombel_id;

        $this->db->select('s.nim, s.nama');
        $this->db->from('tbl_siswa s');
        $this->db->where('s.rombel_id', $rombel_id);
        $this->db->where('s.status', '1');
        $this->db->where(
            's.nim NOT IN (SELECT h.siswa_nim FROM tbl_kuis_hasil h WHERE h.kuis_id = ' . $kuis_referensi_id . ')',
            null,
            false
        );
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function count_siswa_belum_ikut($kuis_referensi_id, $rombel_id)
    {
        return count($this->get_siswa_belum_ikut($kuis_referensi_id, $rombel_id));
    }

    public function copy_soal_from_kuis($source_kuis_id, $target_kuis_id)
    {
        $soals = $this->get_soal_by_kuis($source_kuis_id);
        foreach ($soals as $s) {
            $new_soal = (array) $s;
            unset($new_soal['id']);
            $new_soal['kuis_id'] = $target_kuis_id;
            $this->insert_soal($new_soal);
        }
        return count($soals);
    }

    public function get_kuis_by_jadwal($jadwal_id) {
        $extra_selects = '';
        if ($this->db->table_exists('tbl_kuis_hasil_arsip')) {
            $extra_selects .= ', (SELECT COUNT(*) FROM tbl_kuis_hasil_arsip a WHERE a.kuis_id = tbl_kuis.id) AS total_arsip';
        } else {
            $extra_selects .= ', 0 AS total_arsip';
        }
        if ($this->db->table_exists('tbl_kuis_remedial')) {
            $extra_selects .= ', (SELECT COUNT(*) FROM tbl_kuis_remedial r WHERE r.kuis_id = tbl_kuis.id) AS total_remedial';
        } else {
            $extra_selects .= ', 0 AS total_remedial';
        }
        if ($this->db->table_exists('tbl_kuis_peserta_umum')) {
            $extra_selects .= ', (SELECT COUNT(*) FROM tbl_kuis_peserta_umum u WHERE u.kuis_id = tbl_kuis.id) AS total_peserta_umum';
        } else {
            $extra_selects .= ', 0 AS total_peserta_umum';
        }
        $this->db->select('tbl_kuis.*, (SELECT COUNT(DISTINCT h.siswa_nim) FROM tbl_kuis_hasil h WHERE h.kuis_id = tbl_kuis.id) AS total_peserta' . $extra_selects, false);
        if (is_array($jadwal_id)) {
            $this->db->where_in('jadwal_id', $jadwal_id);
        } else {
            $this->db->where('jadwal_id', $jadwal_id);
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('tbl_kuis')->result();
    }

    public function get_kuis_by_id($id) {
        $this->load->driver('cache', array('adapter' => 'file'));
        $cache_key = 'kuis_' . $id;
        if (!$kuis = $this->cache->get($cache_key)) {
            $kuis = $this->db->get_where('tbl_kuis', ['id' => $id])->row();
            if ($kuis) $this->cache->save($cache_key, $kuis, 300); // 5 menit
        }
        return $kuis;
    }

    public function insert_kuis($data) {
        $this->db->insert('tbl_kuis', $data);
        return $this->db->insert_id();
    }

    public function update_kuis($id, $data) {
        $this->load->driver('cache', array('adapter' => 'file'));
        $this->cache->delete('kuis_' . $id);
        $this->db->where('id', $id);
        return $this->db->update('tbl_kuis', $data);
    }

    /**
     * Cek apakah kuis sudah memiliki data pengerjaan atau hasil siswa.
     *
     * @param int $id
     * @return bool
     */
    public function has_student_data($id) {
        $id = (int) $id;
        if ($id <= 0) return false;

        if ($this->db->where('kuis_id', $id)->count_all_results('tbl_kuis_hasil') > 0) {
            return true;
        }
        foreach (['tbl_kuis_hasil_arsip', 'tbl_kuis_remedial', 'tbl_kuis_peserta_umum', 'tbl_kuis_peserta'] as $table) {
            if ($this->db->table_exists($table) && $this->db->where('kuis_id', $id)->count_all_results($table) > 0) {
                return true;
            }
        }
        return false;
    }

    public function delete_kuis($id) {
        $id = (int) $id;
        $kuis = $this->db->get_where('tbl_kuis', ['id' => $id])->row();
        if (!$kuis) return false;

        // Never remove quiz metadata or its question bank after a student has started it.
        if ($this->has_student_data($id)) {
            return false;
        }

        $this->db->trans_start();
        $this->db->delete('tbl_kuis_soal', ['kuis_id' => $id]);
        $this->db->delete('tbl_kuis', ['id' => $id]);
        $this->db->trans_complete();
        if (!$this->db->trans_status()) return false;

        $this->load->driver('cache', array('adapter' => 'file'));
        $this->cache->delete('kuis_' . $id);
        $this->cache->delete('soal_kuis_' . $id);
        return true;
    }

    // Questions Management
    public function get_soal_by_kuis($kuis_id) {
        $this->load->driver('cache', array('adapter' => 'file'));
        $cache_key = 'soal_kuis_' . $kuis_id;
        if (!$soal = $this->cache->get($cache_key)) {
            $soal = $this->db->get_where('tbl_kuis_soal', ['kuis_id' => $kuis_id])->result();
            if ($soal) $this->cache->save($cache_key, $soal, 300); // 5 menit
        }
        return $soal;
    }

    /**
     * Hitung ketersediaan butir soal di kuis ini berdasarkan tipe soal yang dinormalisasi.
     *
     * @param int $kuis_id
     * @return array
     */
    public function get_breakdown_soal_by_kuis($kuis_id)
    {
        $all = $this->get_soal_by_kuis($kuis_id);
        $counts = [
            'total'         => is_array($all) ? count($all) : 0,
            'pilihan_ganda' => 0,
            'ceklis'        => 0,
            'matching'      => 0,
            'benar_salah'   => 0,
            'isian'         => 0,
            'essai'         => 0,
        ];
        if (!empty($all)) {
            foreach ($all as $s) {
                $ts = strtolower(trim((string) $s->tipe_soal));
                if (empty($ts)) {
                    $ts = (!empty($s->opsi_a) || !empty($s->opsi_b)) ? 'pilihan_ganda' : 'isian';
                }
                if ($ts === 'pilihan_ganda' && empty($s->opsi_a) && empty($s->opsi_b)) {
                    $ts = 'isian';
                }
                if ($ts === 'essay' || $ts === 'uraian') $ts = 'essai';
                if (!isset($counts[$ts])) {
                    $counts[$ts] = 0;
                }
                $counts[$ts]++;
            }
        }
        return $counts;
    }

    /**
     * Format teks ringkas kuota komposisi soal untuk badge kartu kuis & kelola soal.
     *
     * @param string|array|null $komposisi_json
     * @return string
     */
    public function format_komposisi_label($komposisi_json)
    {
        if (empty($komposisi_json)) return '';
        $komposisi = is_string($komposisi_json) ? json_decode($komposisi_json, true) : (array) $komposisi_json;
        if (!is_array($komposisi)) return '';

        $labels = [
            'pilihan_ganda' => 'PG',
            'ceklis'        => 'MCMA',
            'matching'      => 'Matching',
            'benar_salah'   => 'B/S',
            'isian'         => 'Isian',
            'essai'         => 'Essai',
        ];
        $parts = [];
        $total = 0;
        foreach ($labels as $key => $lbl) {
            $val = isset($komposisi[$key]) ? (int) $komposisi[$key] : 0;
            if ($val > 0) {
                $parts[] = "{$val} {$lbl}";
                $total += $val;
            }
        }
        if (empty($parts)) return '';
        return implode(' • ', $parts) . " (Total: {$total})";
    }

    public function insert_soal($data) {
        $this->load->driver('cache', array('adapter' => 'file'));
        if (isset($data['kuis_id'])) $this->cache->delete('soal_kuis_' . $data['kuis_id']);
        return $this->db->insert('tbl_kuis_soal', $data);
    }

    public function delete_soal($id) {
        $this->load->driver('cache', array('adapter' => 'file'));
        $soal = $this->db->get_where('tbl_kuis_soal', ['id' => $id])->row();
        if ($soal) $this->cache->delete('soal_kuis_' . $soal->kuis_id);
        return $this->db->delete('tbl_kuis_soal', ['id' => $id]);
    }

    public function duplicate_soal($id) {
        $this->load->driver('cache', array('adapter' => 'file'));
        $soal = $this->db->get_where('tbl_kuis_soal', ['id' => $id])->row_array();
        if ($soal) {
            unset($soal['id']); // Remove ID to allow auto-increment
            $soal['created_at'] = date('Y-m-d H:i:s');
            $this->cache->delete('soal_kuis_' . $soal['kuis_id']);
            return $this->db->insert('tbl_kuis_soal', $soal);
        }
        return false;
    }

    // Quiz Results
    public function get_hasil_by_kuis($kuis_id, $rombel_id = null) {
        $this->db->select('h.*, s.nama as nama_siswa, r.rombel_nama as nama_kelas');
        $this->db->from('tbl_kuis_hasil h');
        $this->db->join('tbl_siswa s', 'h.siswa_nim = s.nim');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('h.kuis_id', $kuis_id);
        if ($rombel_id) {
            $this->db->where('s.rombel_id', $rombel_id);
        }
        $this->db->order_by('h.skor', 'DESC');
        return $this->db->get()->result();
    }

    public function check_siswa_quiz_status($kuis_id, $nim) {
        $this->db->where(['kuis_id' => $kuis_id, 'siswa_nim' => $nim]);
        $this->db->order_by("FIELD(status, 'diskualifikasi', 'selesai', 'proses')", '', false);
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tbl_kuis_hasil')->row();
    }

    public function beri_remedial($hasil_id, $waktu_selesai_remedial) {
        $hasil_id = (int) $hasil_id;
        if ($hasil_id < 1 || empty($waktu_selesai_remedial)) return false;

        $this->db->trans_begin();

        $hasil_lama = $this->db->get_where('tbl_kuis_hasil', ['id' => $hasil_id])->row_array();
        if (!$hasil_lama) {
            $this->db->trans_rollback();
            return false;
        }

        // 1. Pindahkan ke arsip
        $arsip_data = $hasil_lama;
        unset($arsip_data['id']);
        if (!$this->db->insert('tbl_kuis_hasil_arsip', $arsip_data)) {
            $this->db->trans_rollback();
            return false;
        }

        // 2. Hapus dari tbl_kuis_hasil agar status siswa menjadi belum mengerjakan
        if (!$this->db->delete('tbl_kuis_hasil', ['id' => $hasil_id])) {
            $this->db->trans_rollback();
            return false;
        }

        // 3. Masukkan ke tbl_kuis_remedial sebagai whitelist batas waktu
        if (!$this->db->insert('tbl_kuis_remedial', [
            'kuis_id' => $hasil_lama['kuis_id'],
            'siswa_nim' => $hasil_lama['siswa_nim'],
            'waktu_selesai_remedial' => $waktu_selesai_remedial
        ])) {
            $this->db->trans_rollback();
            return false;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        return $this->db->trans_commit();
    }

    public function get_remedial_status($kuis_id, $nim) {
        $this->db->where('kuis_id', $kuis_id);
        $this->db->where('siswa_nim', $nim);
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tbl_kuis_remedial')->row();
    }

    public function save_hasil_kuis($data) {
        return $this->db->insert('tbl_kuis_hasil', $data);
    }

    public function get_all_kuis($guru_id = null) {
        $this->db->select('tbl_kuis.*, m.nama_mapel, r.rombel_nama');
        $this->db->from('tbl_kuis');
        $this->db->join('tbl_jadwal j', 'tbl_kuis.jadwal_id = j.id');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        if ($guru_id) {
            $this->db->where('tbl_kuis.guru_id', $guru_id);
        }
        $this->db->order_by('tbl_kuis.created_at', 'DESC');
        return $this->db->get()->result();
    }
    public function get_bank_kuis($mapel_id, $guru_id, $exclude_jadwal_id) {
        $this->db->select('tbl_kuis.*, r.rombel_nama as nama_kelas');
        $this->db->from('tbl_kuis');
        $this->db->join('tbl_jadwal j', 'tbl_kuis.jadwal_id = j.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->where('j.mapel_id', $mapel_id);
        $this->db->where('j.guru_id', $guru_id);
        $this->db->where('tbl_kuis.jadwal_id !=', $exclude_jadwal_id);
        $this->db->order_by('tbl_kuis.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function build_soal_signature($soal) {
        $fields = [
            'pertanyaan', 'tipe_soal', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e',
            'jawaban_benar', 'matching_data', 'materi', 'foto', 'opsi_a_foto', 'opsi_b_foto',
            'opsi_c_foto', 'opsi_d_foto', 'opsi_e_foto'
        ];

        $normalized = [];
        foreach ($fields as $field) {
            $value = is_object($soal) ? ($soal->$field ?? null) : ($soal[$field] ?? null);
            if (is_string($value)) {
                $value = trim(preg_replace('/\s+/', ' ', $value));
            }
            $normalized[$field] = $value;
        }

        return md5(json_encode($normalized));
    }

    public function get_bank_soal($mapel_id, $guru_id) {
        $this->db->select('s.*, k.judul as nama_kuis, r.rombel_nama as nama_kelas, g.guru_namalengkap as pembuat');
        $this->db->from('tbl_kuis_soal s');
        $this->db->join('tbl_kuis k', 's.kuis_id = k.id');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('j.mapel_id', $mapel_id);
        $this->db->where('j.guru_id', $guru_id);
        $this->db->order_by('s.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_active_regular_quizzes_by_guru($guru_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->select('k.id, k.judul as kuis_judul, k.waktu_mulai, k.waktu_selesai, k.token, j.mapel_id, j.rombel_id, m.nama_mapel, r.rombel_nama, g.guru_namalengkap');
        $this->db->select('COUNT(DISTINCT h.siswa_nim) as total_peserta_aktif');
        $this->db->from('tbl_kuis_hasil h');
        $this->db->join('tbl_kuis k', 'h.kuis_id = k.id');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('j.guru_id', $guru_id);
        $this->db->where('h.status', 'proses');
        $this->db->where('k.waktu_mulai <=', $now);
        $this->db->where('k.waktu_selesai >=', $now);
        $this->db->group_by('k.id, k.judul, k.waktu_mulai, k.waktu_selesai, k.token, j.mapel_id, j.rombel_id, m.nama_mapel, r.rombel_nama, g.guru_namalengkap');
        $this->db->order_by('k.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_all_active_regular_quizzes() {
        $now = date('Y-m-d H:i:s');
        $this->db->select('k.id, k.judul as kuis_judul, k.waktu_mulai, k.waktu_selesai, k.token, j.mapel_id, j.rombel_id, m.nama_mapel, r.rombel_nama, g.guru_namalengkap');
        $this->db->select('COUNT(DISTINCT h.siswa_nim) as total_peserta_aktif');
        $this->db->from('tbl_kuis_hasil h');
        $this->db->join('tbl_kuis k', 'h.kuis_id = k.id');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('h.status', 'proses');
        $this->db->where('k.waktu_mulai <=', $now);
        $this->db->where('k.waktu_selesai >=', $now);
        $this->db->group_by('k.id, k.judul, k.waktu_mulai, k.waktu_selesai, k.token, j.mapel_id, j.rombel_id, m.nama_mapel, r.rombel_nama, g.guru_namalengkap');
        $this->db->order_by('k.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_all_koku_quizzes($tahun_id) {
        $this->db->select('k.*, g.guru_namalengkap as pembuat');
        $this->db->select('(SELECT COUNT(id) FROM tbl_kuis_soal WHERE kuis_id = k.id) as total_soal');
        $this->db->select('(SELECT COUNT(DISTINCT siswa_nim) FROM tbl_kuis_hasil WHERE kuis_id = k.id) as total_peserta');
        if ($this->db->table_exists('tbl_kuis_hasil_arsip')) {
            $this->db->select('(SELECT COUNT(*) FROM tbl_kuis_hasil_arsip WHERE kuis_id = k.id) as total_arsip', false);
        } else {
            $this->db->select('0 as total_arsip', false);
        }
        if ($this->db->table_exists('tbl_kuis_remedial')) {
            $this->db->select('(SELECT COUNT(*) FROM tbl_kuis_remedial WHERE kuis_id = k.id) as total_remedial', false);
        } else {
            $this->db->select('0 as total_remedial', false);
        }
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_guru g', 'k.guru_id = g.guru_id', 'left');
        $this->db->where('k.is_koku', 1);
        $this->db->where('k.koku_tahun_id', $tahun_id);
        $this->db->order_by('k.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // ==========================================
    // MODUL KUIS PESERTA UMUM / EKSTERNAL
    // ==========================================
    public function get_peserta_umum($kuis_id, $nomor_or_wa) {
        $this->db->where('kuis_id', (int)$kuis_id);
        $this->db->group_start();
        $this->db->where('nomor_peserta', $nomor_or_wa);
        $this->db->or_where('no_wa', $nomor_or_wa);
        $this->db->group_end();
        return $this->db->get('tbl_kuis_peserta_umum')->row();
    }

    public function get_peserta_umum_by_id($id) {
        return $this->db->get_where('tbl_kuis_peserta_umum', ['id' => (int)$id])->row();
    }

    public function insert_peserta_umum($data) {
        $this->db->insert('tbl_kuis_peserta_umum', $data);
        return $this->db->insert_id();
    }

    public function get_hasil_peserta_umum_by_kuis($kuis_id) {
        $this->db->select('h.*, p.id as peserta_id, p.nomor_peserta, p.nama_lengkap, p.asal_sekolah, p.no_wa, p.email');
        $this->db->from('tbl_kuis_peserta_umum p');
        $this->db->join('tbl_kuis_hasil h', 'h.siswa_nim COLLATE utf8mb4_unicode_ci = p.nomor_peserta COLLATE utf8mb4_unicode_ci AND h.kuis_id = p.kuis_id', 'left', FALSE);
        $this->db->where('p.kuis_id', (int)$kuis_id);
        $this->db->order_by('h.skor', 'DESC');
        $this->db->order_by('h.waktu_selesai', 'ASC');
        $this->db->order_by('p.id', 'ASC');
        return $this->db->get()->result();
    }

    public function count_peserta_umum_by_kuis($kuis_id) {
        return $this->db->where('kuis_id', (int)$kuis_id)->count_all_results('tbl_kuis_peserta_umum');
    }

    public function get_all_kuis_publik() {
        $this->db->select('k.*, m.nama_mapel, g.guru_namalengkap');
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('k.is_publik', 1);
        $this->db->order_by('k.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_kuis_publik_by_code_or_id($code_or_id) {
        $code_or_id = trim((string)$code_or_id);
        if (empty($code_or_id)) {
            return null;
        }

        $this->db->select('k.*, m.nama_mapel, g.guru_namalengkap');
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->group_start();
        if (is_numeric($code_or_id)) {
            $this->db->where('k.id', (int)$code_or_id);
            $this->db->or_where('k.token', $code_or_id);
        } else {
            $this->db->where('k.token', $code_or_id);
            $this->db->or_like('k.judul', $code_or_id);
        }
        $this->db->group_end();
        return $this->db->get()->row();
    }
}
