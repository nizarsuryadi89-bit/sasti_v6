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
            if ($random_soal) {
                shuffle($soal);
            }
            if ($limit_soal > 0 && count($soal) > $limit_soal) {
                $soal = array_slice($soal, 0, $limit_soal);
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
        if ($tipe !== 'susulan') {
            return true;
        }

        $ref_id = (int) ($kuis->kuis_referensi_id ?? 0);
        if ($ref_id <= 0) {
            return false;
        }

        return !$this->siswa_sudah_ikut_kuis($ref_id, $nim);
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
        $this->db->where('jadwal_id', $jadwal_id);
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

    public function delete_kuis($id) {
        $this->load->driver('cache', array('adapter' => 'file'));
        $this->cache->delete('kuis_' . $id);
        $this->cache->delete('soal_kuis_' . $id);
        // Delete related questions first (optional depending on FK, but safer)
        $this->db->delete('tbl_kuis_soal', ['kuis_id' => $id]);
        return $this->db->delete('tbl_kuis', ['id' => $id]);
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
        // Ambil data hasil lama
        $hasil_lama = $this->db->get_where('tbl_kuis_hasil', ['id' => $hasil_id])->row_array();
        if (!$hasil_lama) return false;

        $this->db->trans_start();

        // 1. Pindahkan ke arsip
        // hapus id agar auto increment di arsip bisa jalan sendiri (opsional tapi aman)
        $arsip_data = $hasil_lama;
        $this->db->insert('tbl_kuis_hasil_arsip', $arsip_data);

        // 2. Hapus dari tbl_kuis_hasil agar status siswa menjadi belum mengerjakan
        $this->db->delete('tbl_kuis_hasil', ['id' => $hasil_id]);

        // 3. Masukkan ke tbl_kuis_remedial sebagai whitelist batas waktu
        $this->db->insert('tbl_kuis_remedial', [
            'kuis_id' => $hasil_lama['kuis_id'],
            'siswa_nim' => $hasil_lama['siswa_nim'],
            'waktu_selesai_remedial' => $waktu_selesai_remedial
        ]);

        $this->db->trans_complete();

        return $this->db->trans_status();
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
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_guru g', 'k.guru_id = g.guru_id', 'left');
        $this->db->where('k.is_koku', 1);
        $this->db->where('k.koku_tahun_id', $tahun_id);
        $this->db->order_by('k.created_at', 'DESC');
        return $this->db->get()->result();
    }
}
