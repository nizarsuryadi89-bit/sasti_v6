<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_jadwal($guru_id = null, $rombel_id = null)
    {
        $this->db->select('j.*, m.nama_mapel, m.kode_mapel, m.jp, r.rombel_nama, r.no_urut as rombel_no_urut, g.guru_namalengkap as nama_guru, g.foto as guru_foto, g.no_urut');
        $this->db->select('w.guru_namalengkap as wali_nama, w.foto as wali_foto');
        $this->db->select('bk.guru_namalengkap as bk_nama, bk.foto as bk_foto');
        
        // Add progress indicators
        $this->db->select('(SELECT COUNT(DISTINCT pertemuan_ke) FROM tbl_absensi_mapel am WHERE am.mapel_id = j.mapel_id AND am.rombel_id = j.rombel_id) as jml_absen');
        $this->db->select('(SELECT COUNT(*) FROM tbl_nilai_mapel nm WHERE nm.jadwal_id = j.id LIMIT 1) as has_nilai');

        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->join('tbl_guru w', 'r.walikelas_id = w.guru_id', 'left');
        $this->db->join('tbl_guru bk', 'r.gurubp_id = bk.guru_id', 'left');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('ta.status', 'aktif');

        if ($guru_id) {
            $this->db->where('j.guru_id', $guru_id);
        }

        if ($rombel_id) {
            $this->db->where('j.rombel_id', $rombel_id);
        }

        $this->db->order_by('r.no_urut', 'ASC');
        // Letakkan PPP (Pembiasaan Positif Pagi) paling bawah dalam list rombel
        $this->db->order_by("CASE WHEN m.nama_mapel LIKE '%Pembiasaan Positif Pagi%' OR m.nama_mapel LIKE '%PPP%' THEN 1 ELSE 0 END", 'ASC');
        // Urutan e-raport (kolom no_urut di tbl_mapel)
        $this->db->order_by('m.no_urut', 'ASC');
        $this->db->order_by('m.nama_mapel', 'ASC');
        return $this->db->get()->result();
    }

    public function get_jadwal_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('tbl_jadwal')->row();
    }

    // Helper to get students in a specific Jadwal
    public function get_students_by_jadwal($jadwal_id)
    {
        // First, check if there are explicitly enrolled students
        $this->db->select('s.*, r.rombel_nama, sj.id as enrollment_id');
        $this->db->from('tbl_siswa_jadwal sj');
        $this->db->join('tbl_siswa s', 'sj.siswa_nim = s.nim');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id');
        $this->db->where('sj.jadwal_id', $jadwal_id);
        $this->db->order_by('s.nama', 'ASC');
        $students = $this->db->get()->result();

        if (empty($students)) {
            return []; // Return empty trigger "Generate" button in view
        }
        return $students;
    }

    public function generate_students_from_rombel($jadwal_id)
    {
        $jadwal = $this->get_jadwal_by_id($jadwal_id);
        if (!$jadwal) {
            return ['status' => false, 'message' => 'Jadwal tidak ditemukan'];
        }

        // 1. Get current students in the Rombel (Source of Truth)
        $this->db->select('nim');
        $this->db->where('rombel_id', $jadwal->rombel_id);
        $this->db->where('status', '1'); // Active only
        $rombel_students = $this->db->get('tbl_siswa')->result_array();

        $rombel_nims = array_column($rombel_students, 'nim');

        // 2. Get current students in the Jadwal (Existing)
        $this->db->select('siswa_nim');
        $this->db->where('jadwal_id', $jadwal_id);
        $existing_enrollments = $this->db->get('tbl_siswa_jadwal')->result_array();

        $enrolled_nims = array_column($existing_enrollments, 'siswa_nim');

        // 3. Calculate Differences
        $to_add = array_diff($rombel_nims, $enrolled_nims);
        $to_remove = array_diff($enrolled_nims, $rombel_nims);

        $added_count = 0;
        $removed_count = 0;

        // 4. Perform Insertions
        if (!empty($to_add)) {
            $batch_data = [];
            foreach ($to_add as $nim) {
                $batch_data[] = [
                    'jadwal_id' => $jadwal_id,
                    'siswa_nim' => $nim
                ];
            }
            if ($this->db->insert_batch('tbl_siswa_jadwal', $batch_data)) {
                $added_count = count($batch_data);
            }
        }

        // 5. Perform Deletions
        if (!empty($to_remove)) {
            $this->db->where('jadwal_id', $jadwal_id);
            $this->db->where_in('siswa_nim', $to_remove);
            $this->db->delete('tbl_siswa_jadwal');
            $removed_count = count($to_remove);
        }

        // Return detailed stats
        return [
            'status' => true,
            'added' => $added_count,
            'removed' => $removed_count,
            'total_current' => count($rombel_nims)
        ];
    }

    /**
     * Pastikan tabel pengaturan waktu pembelajaran tersedia & terisi default.
     */
    public function ensure_waktu_table()
    {
        if (!$this->db->table_exists('tbl_waktu_pembelajaran')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `tbl_waktu_pembelajaran` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `hari_tipe` VARCHAR(20) NOT NULL DEFAULT 'reguler',
                    `urutan` INT(11) NOT NULL DEFAULT 1,
                    `tipe` VARCHAR(20) NOT NULL DEFAULT 'jam',
                    `jam_ke` INT(11) NULL,
                    `label` VARCHAR(100) NOT NULL,
                    `jam_mulai` VARCHAR(5) NOT NULL,
                    `jam_selesai` VARCHAR(5) NOT NULL,
                    `synced_at` DATETIME NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_hari_urutan` (`hari_tipe`, `urutan`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        } elseif (!$this->db->field_exists('synced_at', 'tbl_waktu_pembelajaran')) {
            $this->db->query("ALTER TABLE `tbl_waktu_pembelajaran` ADD COLUMN `synced_at` DATETIME NULL");
        }

        if ($this->db->count_all('tbl_waktu_pembelajaran') == 0) {
            $this->seed_default_waktu(false);
        }

        // Jalankan sinkronisasi jadwal lama (sekali saja) jika belum pernah disinkronkan
        $first = $this->db->order_by('id', 'ASC')->limit(1)->get('tbl_waktu_pembelajaran')->row();
        if ($first && empty($first->synced_at)) {
            $legacy_slots = [
                1  => ['start_colon' => '06:30', 'end_colon' => '07:15', 'j_start_colon' => '06:30', 'j_end_colon' => '07:10'],
                2  => ['start_colon' => '07:15', 'end_colon' => '08:00', 'j_start_colon' => '07:10', 'j_end_colon' => '07:50'],
                3  => ['start_colon' => '08:00', 'end_colon' => '08:45', 'j_start_colon' => '07:50', 'j_end_colon' => '08:30'],
                4  => ['start_colon' => '08:45', 'end_colon' => '09:30', 'j_start_colon' => '08:30', 'j_end_colon' => '09:10'],
                5  => ['start_colon' => '09:45', 'end_colon' => '10:30', 'j_start_colon' => '09:25', 'j_end_colon' => '10:05'],
                6  => ['start_colon' => '10:30', 'end_colon' => '11:15', 'j_start_colon' => '10:05', 'j_end_colon' => '10:45'],
                7  => ['start_colon' => '12:00', 'end_colon' => '12:45', 'j_start_colon' => '11:00', 'j_end_colon' => '11:40'],
                8  => ['start_colon' => '12:45', 'end_colon' => '13:30', 'j_start_colon' => '13:00', 'j_end_colon' => '13:40'],
                9  => ['start_colon' => '13:30', 'end_colon' => '14:15', 'j_start_colon' => '13:40', 'j_end_colon' => '14:20'],
                10 => ['start_colon' => '14:15', 'end_colon' => '15:00', 'j_start_colon' => '14:20', 'j_end_colon' => '15:00'],
            ];
            $new_slots = $this->_build_slots_from_db();
            $this->sync_jadwal_times($legacy_slots, $new_slots);
            $this->db->update('tbl_waktu_pembelajaran', ['synced_at' => date('Y-m-d H:i:s')]);
        }
    }

    public function get_default_waktu_rows()
    {
        return [
            // SENIN - KAMIS (reguler)
            ['hari_tipe' => 'reguler', 'urutan' => 1,  'tipe' => 'jam',       'jam_ke' => 1,    'label' => 'Jam 1 (PPP)',           'jam_mulai' => '06:30', 'jam_selesai' => '07:00'],
            ['hari_tipe' => 'reguler', 'urutan' => 2,  'tipe' => 'jam',       'jam_ke' => 2,    'label' => 'Jam 2 (PPP)',           'jam_mulai' => '07:00', 'jam_selesai' => '07:30'],
            ['hari_tipe' => 'reguler', 'urutan' => 3,  'tipe' => 'jam',       'jam_ke' => 3,    'label' => 'Jam 3',                 'jam_mulai' => '07:30', 'jam_selesai' => '08:15'],
            ['hari_tipe' => 'reguler', 'urutan' => 4,  'tipe' => 'jam',       'jam_ke' => 4,    'label' => 'Jam 4',                 'jam_mulai' => '08:15', 'jam_selesai' => '09:00'],
            ['hari_tipe' => 'reguler', 'urutan' => 5,  'tipe' => 'istirahat', 'jam_ke' => null, 'label' => 'Istirahat 1 (30 mnt)',  'jam_mulai' => '09:00', 'jam_selesai' => '09:30'],
            ['hari_tipe' => 'reguler', 'urutan' => 6,  'tipe' => 'jam',       'jam_ke' => 5,    'label' => 'Jam 5',                 'jam_mulai' => '09:30', 'jam_selesai' => '10:15'],
            ['hari_tipe' => 'reguler', 'urutan' => 7,  'tipe' => 'jam',       'jam_ke' => 6,    'label' => 'Jam 6',                 'jam_mulai' => '10:15', 'jam_selesai' => '11:00'],
            ['hari_tipe' => 'reguler', 'urutan' => 8,  'tipe' => 'istirahat', 'jam_ke' => null, 'label' => 'Istirahat 2 (60 mnt)',  'jam_mulai' => '11:00', 'jam_selesai' => '12:00'],
            ['hari_tipe' => 'reguler', 'urutan' => 9,  'tipe' => 'jam',       'jam_ke' => 7,    'label' => 'Jam 7',                 'jam_mulai' => '12:00', 'jam_selesai' => '12:45'],
            ['hari_tipe' => 'reguler', 'urutan' => 10, 'tipe' => 'jam',       'jam_ke' => 8,    'label' => 'Jam 8',                 'jam_mulai' => '12:45', 'jam_selesai' => '13:30'],
            ['hari_tipe' => 'reguler', 'urutan' => 11, 'tipe' => 'jam',       'jam_ke' => 9,    'label' => 'Jam 9',                 'jam_mulai' => '13:30', 'jam_selesai' => '14:15'],
            ['hari_tipe' => 'reguler', 'urutan' => 12, 'tipe' => 'jam',       'jam_ke' => 10,   'label' => 'Jam 10',                'jam_mulai' => '14:15', 'jam_selesai' => '15:00'],

            // JUMAT (jumat)
            ['hari_tipe' => 'jumat', 'urutan' => 1,  'tipe' => 'jam',       'jam_ke' => 1,    'label' => 'Jam 1 (PPP)',           'jam_mulai' => '06:30', 'jam_selesai' => '06:55'],
            ['hari_tipe' => 'jumat', 'urutan' => 2,  'tipe' => 'jam',       'jam_ke' => 2,    'label' => 'Jam 2 (PPP)',           'jam_mulai' => '06:55', 'jam_selesai' => '07:20'],
            ['hari_tipe' => 'jumat', 'urutan' => 3,  'tipe' => 'jam',       'jam_ke' => 3,    'label' => 'Jam 3',                 'jam_mulai' => '07:20', 'jam_selesai' => '08:00'],
            ['hari_tipe' => 'jumat', 'urutan' => 4,  'tipe' => 'jam',       'jam_ke' => 4,    'label' => 'Jam 4',                 'jam_mulai' => '08:00', 'jam_selesai' => '08:40'],
            ['hari_tipe' => 'jumat', 'urutan' => 5,  'tipe' => 'istirahat', 'jam_ke' => null, 'label' => 'Istirahat 1 (10 mnt)',  'jam_mulai' => '08:40', 'jam_selesai' => '08:50'],
            ['hari_tipe' => 'jumat', 'urutan' => 6,  'tipe' => 'jam',       'jam_ke' => 5,    'label' => 'Jam 5',                 'jam_mulai' => '08:50', 'jam_selesai' => '09:30'],
            ['hari_tipe' => 'jumat', 'urutan' => 7,  'tipe' => 'jam',       'jam_ke' => 6,    'label' => 'Jam 6',                 'jam_mulai' => '09:30', 'jam_selesai' => '10:10'],
            ['hari_tipe' => 'jumat', 'urutan' => 8,  'tipe' => 'jam',       'jam_ke' => 7,    'label' => 'Jam 7',                 'jam_mulai' => '10:10', 'jam_selesai' => '10:50'],
            ['hari_tipe' => 'jumat', 'urutan' => 9,  'tipe' => 'jam',       'jam_ke' => 8,    'label' => 'Jam 8',                 'jam_mulai' => '10:50', 'jam_selesai' => '11:30'],
            ['hari_tipe' => 'jumat', 'urutan' => 10, 'tipe' => 'istirahat', 'jam_ke' => null, 'label' => 'Istirahat 2 (80 mnt)',  'jam_mulai' => '11:30', 'jam_selesai' => '12:40'],
            ['hari_tipe' => 'jumat', 'urutan' => 11, 'tipe' => 'jam',       'jam_ke' => 9,    'label' => 'Jam 9',                 'jam_mulai' => '12:40', 'jam_selesai' => '13:20'],
            ['hari_tipe' => 'jumat', 'urutan' => 12, 'tipe' => 'jam',       'jam_ke' => 10,   'label' => 'Jam 10',                'jam_mulai' => '13:20', 'jam_selesai' => '14:00'],
        ];
    }

    public function seed_default_waktu($sync_existing = true)
    {
        $old_slots = $sync_existing && $this->db->count_all('tbl_waktu_pembelajaran') > 0
            ? $this->_build_slots_from_db()
            : null;

        $this->db->empty_table('tbl_waktu_pembelajaran');
        $ok = $this->db->insert_batch('tbl_waktu_pembelajaran', $this->get_default_waktu_rows());

        if ($ok && $sync_existing) {
            $new_slots = $this->_build_slots_from_db();
            if ($old_slots) {
                $this->sync_jadwal_times($old_slots, $new_slots);
            }
            $this->db->update('tbl_waktu_pembelajaran', ['synced_at' => date('Y-m-d H:i:s')]);
        }
        return $ok;
    }

    private function _build_slots_from_db()
    {
        $rows = $this->db
            ->where('tipe', 'jam')
            ->order_by('jam_ke', 'ASC')
            ->get('tbl_waktu_pembelajaran')
            ->result();

        $slots = [];
        foreach ($rows as $r) {
            $j = (int) $r->jam_ke;
            if (!isset($slots[$j])) {
                $slots[$j] = [
                    'start_colon'   => $r->jam_mulai,
                    'end_colon'     => $r->jam_selesai,
                    'j_start_colon' => $r->jam_mulai,
                    'j_end_colon'   => $r->jam_selesai,
                ];
            }
            if ($r->hari_tipe === 'jumat') {
                $slots[$j]['j_start_colon'] = $r->jam_mulai;
                $slots[$j]['j_end_colon']   = $r->jam_selesai;
            } else {
                $slots[$j]['start_colon'] = $r->jam_mulai;
                $slots[$j]['end_colon']   = $r->jam_selesai;
            }
        }
        ksort($slots);
        return $slots;
    }

    /**
     * Sinkronkan jam_mulai & jam_selesai pada tbl_jadwal mengikuti perubahan slot waktu.
     */
    public function sync_jadwal_times($old_slots, $new_slots)
    {
        if (empty($old_slots) || empty($new_slots)) {
            return 0;
        }

        $jadwal_rows = $this->db->get('tbl_jadwal')->result();
        $updated = 0;

        $find_jam_idx = function ($time_str, $is_jumat, $is_end) use ($old_slots) {
            $hm = substr((string) $time_str, 0, 5);
            $key = ($is_jumat ? 'j_' : '') . ($is_end ? 'end_colon' : 'start_colon');
            foreach ($old_slots as $idx => $slot) {
                if (isset($slot[$key]) && $slot[$key] === $hm) {
                    return $idx;
                }
            }
            return null;
        };

        foreach ($jadwal_rows as $j) {
            $upd = [];

            if (!empty($j->hari) && !empty($j->jam_mulai) && !empty($j->jam_selesai)) {
                $is_jumat = (strcasecmp(trim($j->hari), 'Jumat') === 0);
                $idx_start = $find_jam_idx($j->jam_mulai, $is_jumat, false);
                $idx_end   = $find_jam_idx($j->jam_selesai, $is_jumat, true);

                if ($idx_start !== null && $idx_end !== null && isset($new_slots[$idx_start], $new_slots[$idx_end])) {
                    $new_start = $new_slots[$idx_start][$is_jumat ? 'j_start_colon' : 'start_colon'] . ':00';
                    $new_end   = $new_slots[$idx_end][$is_jumat ? 'j_end_colon' : 'end_colon'] . ':00';
                    if ($new_start !== $j->jam_mulai || $new_end !== $j->jam_selesai) {
                        $upd['jam_mulai']   = $new_start;
                        $upd['jam_selesai'] = $new_end;
                    }
                }
            }

            if (!empty($j->hari_2) && !empty($j->jam_mulai_2) && !empty($j->jam_selesai_2)) {
                $is_jumat2 = (strcasecmp(trim($j->hari_2), 'Jumat') === 0);
                $idx_start2 = $find_jam_idx($j->jam_mulai_2, $is_jumat2, false);
                $idx_end2   = $find_jam_idx($j->jam_selesai_2, $is_jumat2, true);

                if ($idx_start2 !== null && $idx_end2 !== null && isset($new_slots[$idx_start2], $new_slots[$idx_end2])) {
                    $new_start2 = $new_slots[$idx_start2][$is_jumat2 ? 'j_start_colon' : 'start_colon'] . ':00';
                    $new_end2   = $new_slots[$idx_end2][$is_jumat2 ? 'j_end_colon' : 'end_colon'] . ':00';
                    if ($new_start2 !== $j->jam_mulai_2 || $new_end2 !== $j->jam_selesai_2) {
                        $upd['jam_mulai_2']   = $new_start2;
                        $upd['jam_selesai_2'] = $new_end2;
                    }
                }
            }

            if (!empty($upd)) {
                $this->db->where('id', $j->id)->update('tbl_jadwal', $upd);
                $updated++;
            }
        }

        return $updated;
    }

    /**
     * Ambil konfigurasi waktu pembelajaran dalam format terstruktur untuk grid, modal, dan JS.
     */
    public function get_waktu_pembelajaran()
    {
        $this->ensure_waktu_table();

        $rows = $this->db
            ->order_by('hari_tipe', 'ASC')
            ->order_by('urutan', 'ASC')
            ->get('tbl_waktu_pembelajaran')
            ->result();

        $raw = ['reguler' => [], 'jumat' => []];
        $slots = [];
        $breaks = ['reguler' => [], 'jumat' => []];

        foreach ($rows as $r) {
            $ht = $r->hari_tipe === 'jumat' ? 'jumat' : 'reguler';
            $raw[$ht][] = $r;
        }

        foreach (['reguler', 'jumat'] as $ht) {
            $pending_breaks = [];
            foreach ($raw[$ht] as $r) {
                $mulai_dot = str_replace(':', '.', $r->jam_mulai);
                $selesai_dot = str_replace(':', '.', $r->jam_selesai);

                if ($r->tipe === 'istirahat') {
                    $pending_breaks[] = [
                        'label' => $r->label,
                        'waktu' => $mulai_dot . ' - ' . $selesai_dot,
                    ];
                } else {
                    $j = (int) $r->jam_ke;
                    if (!isset($slots[$j])) {
                        $slots[$j] = [
                            'start'         => $mulai_dot,
                            'end'           => $selesai_dot,
                            'j_start'       => $mulai_dot,
                            'j_end'         => $selesai_dot,
                            'start_colon'   => $r->jam_mulai,
                            'end_colon'     => $r->jam_selesai,
                            'j_start_colon' => $r->jam_mulai,
                            'j_end_colon'   => $r->jam_selesai,
                            'label'         => $r->label,
                        ];
                    }
                    if ($ht === 'reguler') {
                        $slots[$j]['start'] = $mulai_dot;
                        $slots[$j]['end'] = $selesai_dot;
                        $slots[$j]['start_colon'] = $r->jam_mulai;
                        $slots[$j]['end_colon'] = $r->jam_selesai;
                        $slots[$j]['label'] = $r->label;
                    } else {
                        $slots[$j]['j_start'] = $mulai_dot;
                        $slots[$j]['j_end'] = $selesai_dot;
                        $slots[$j]['j_start_colon'] = $r->jam_mulai;
                        $slots[$j]['j_end_colon'] = $r->jam_selesai;
                    }

                    if (!empty($pending_breaks)) {
                        $breaks[$ht][$j] = $pending_breaks;
                        $pending_breaks = [];
                    }
                }
            }
        }

        ksort($slots);

        return [
            'slots'  => $slots,
            'breaks' => $breaks,
            'raw'    => $raw,
        ];
    }

    public function save_waktu_pembelajaran($updates)
    {
        $this->ensure_waktu_table();
        $old_slots = $this->_build_slots_from_db();

        $this->db->trans_start();
        foreach ($updates as $id => $row) {
            $this->db->where('id', (int) $id)->update('tbl_waktu_pembelajaran', [
                'label'       => $row['label'],
                'jam_mulai'   => $row['jam_mulai'],
                'jam_selesai' => $row['jam_selesai'],
                'synced_at'   => date('Y-m-d H:i:s'),
            ]);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            $new_slots = $this->_build_slots_from_db();
            $this->sync_jadwal_times($old_slots, $new_slots);
            return true;
        }
        return false;
    }
}
