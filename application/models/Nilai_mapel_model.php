<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nilai_mapel_model extends CI_Model
{
    private static $_schema_checked = false;

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('semester');
        $this->ensure_semester_schema();
    }

    /**
     * Memastikan kolom semester tersedia di tbl_nilai_mapel tanpa menimpa data Ganjil lama.
     */
    public function ensure_semester_schema()
    {
        if (self::$_schema_checked) {
            return;
        }
        self::$_schema_checked = true;

        if (!$this->db->table_exists('tbl_nilai_mapel')) {
            return;
        }

        if (!$this->db->field_exists('semester', 'tbl_nilai_mapel')) {
            $this->db->query("ALTER TABLE tbl_nilai_mapel ADD COLUMN semester VARCHAR(10) NOT NULL DEFAULT 'Ganjil' AFTER siswa_nim");

            // Lepas unique index lama yang hanya mengikat (jadwal_id, siswa_nim) tanpa semester agar Ganjil & Genap bisa berdampingan
            $indexes = $this->db->query("SHOW INDEX FROM tbl_nilai_mapel")->result_array();
            $unique_groups = [];
            foreach ($indexes as $idx) {
                $key_name = $idx['Key_name'] ?? '';
                if ($key_name === '' || $key_name === 'PRIMARY') {
                    continue;
                }
                if ((int) ($idx['Non_unique'] ?? 1) === 0) {
                    $unique_groups[$key_name][(int) ($idx['Seq_in_index'] ?? 0)] = strtolower((string) ($idx['Column_name'] ?? ''));
                }
            }

            foreach ($unique_groups as $key_name => $cols) {
                ksort($cols);
                $col_vals = array_values($cols);
                if ($col_vals === ['jadwal_id', 'siswa_nim'] || $col_vals === ['siswa_nim', 'jadwal_id']) {
                    @$this->db->query("ALTER TABLE tbl_nilai_mapel DROP INDEX `{$key_name}`");
                }
            }

            @$this->db->query("ALTER TABLE tbl_nilai_mapel ADD INDEX idx_nilai_mapel_jadwal_siswa_sem (jadwal_id, siswa_nim, semester)");
        }
    }

    public function get_siswa_with_nilai($jadwal_id, $rombel_id, $semester = null)
    {
        $sem = normalize_semester_name($semester, get_semester_aktif($this));
        // Cek apakah kolom sikap ada di tabel
        $sikap_exists = $this->db->field_exists('sikap', 'tbl_nilai_mapel');
        
        if ($sikap_exists) {
            $this->db->select('s.nim, s.nama, s.foto, s.jenis_kelamin as jk, nm.uh1, nm.uh2, nm.uts, nm.uas, nm.tugas1, nm.tugas2, nm.tugas3, nm.tugas4, nm.tugas5, nm.tugas6, nm.tugas7, nm.tugas8, nm.tugas9, nm.tugas10, nm.tugas11, nm.tugas12, nm.tugas13, nm.tugas14, nm.tugas15, nm.sikap');
        } else {
            // Fallback: gunakan 0 sebagai default jika kolom belum ada
            $this->db->select('s.nim, s.nama, s.foto, s.jenis_kelamin as jk, nm.uh1, nm.uh2, nm.uts, nm.uas, nm.tugas1, nm.tugas2, nm.tugas3, nm.tugas4, nm.tugas5, nm.tugas6, nm.tugas7, nm.tugas8, nm.tugas9, nm.tugas10, nm.tugas11, nm.tugas12, nm.tugas13, nm.tugas14, nm.tugas15, 0 as sikap');
        }
        
        $this->load->model('Siswa_model');
        $subquery = $this->Siswa_model->get_history_subquery($rombel_id);
        $this->db->from("$subquery as s");
        $this->db->join(
            'tbl_nilai_mapel nm',
            's.nim = nm.siswa_nim AND nm.jadwal_id = ' . $this->db->escape($jadwal_id) . ' AND nm.semester = ' . $this->db->escape($sem),
            'left'
        );
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result_array();
    }

    public function simpan_nilai($data_batch, $semester = null)
    {
        $default_sem = normalize_semester_name($semester, get_semester_aktif($this));
        // Cek apakah kolom sikap ada di tabel
        $sikap_exists = $this->db->field_exists('sikap', 'tbl_nilai_mapel');
        
        $count = 0;
        foreach ($data_batch as $row) {
            // Hapus sikap dari data jika kolom belum ada
            if (!$sikap_exists && isset($row['sikap'])) {
                unset($row['sikap']);
            }
            $row_sem = normalize_semester_name($row['semester'] ?? null, $default_sem);
            $row['semester'] = $row_sem;
            
            // Check if exists for this exact semester
            $this->db->where('jadwal_id', $row['jadwal_id']);
            $this->db->where('siswa_nim', $row['siswa_nim']);
            $this->db->where('semester', $row_sem);
            $q = $this->db->get('tbl_nilai_mapel');

            if ($q->num_rows() > 0) {
                $this->db->where('jadwal_id', $row['jadwal_id']);
                $this->db->where('siswa_nim', $row['siswa_nim']);
                $this->db->where('semester', $row_sem);
                $this->db->update('tbl_nilai_mapel', $row);
            } else {
                $this->db->insert('tbl_nilai_mapel', $row);
            }
            $count++;
        }
        return $count;
    }

    public function get_subject_grades_by_siswa($nim, $rombel_id, $semester = null)
    {
        $sem = normalize_semester_name($semester, get_semester_aktif($this));
        $this->db->select('j.id as jadwal_id, j.mapel_id, m.nama_mapel, nm.uh1, nm.uh2, nm.uts, nm.uas, nm.tugas1, nm.tugas2, nm.tugas3, nm.tugas4, nm.tugas5, nm.tugas6, nm.tugas7, nm.tugas8, nm.tugas9, nm.tugas10, nm.tugas11, nm.tugas12, nm.tugas13, nm.tugas14, nm.tugas15');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $safe_nim = $nim ? $this->db->escape_str($nim) : '';
        $this->db->join('tbl_nilai_mapel nm', "j.id = nm.jadwal_id AND nm.siswa_nim = '{$safe_nim}' AND nm.semester = " . $this->db->escape($sem), 'left');
        $this->db->where('j.rombel_id', $rombel_id);
        $this->db->not_like('m.nama_mapel', 'PPP');
        $this->db->not_like('m.nama_mapel', 'Pembiasaan');
        $this->db->order_by('m.no_urut', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_ssp_summary_by_guru($guru_id, $semester = null)
    {
        $sem = normalize_semester_name($semester, get_semester_aktif($this));
        // 1. Ambil semua jadwal untuk guru ini
        $this->db->select('j.*, m.nama_mapel, r.rombel_nama');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');
        $this->db->where('ta.status', 'aktif');
        $this->db->where('j.guru_id', $guru_id);
        $this->db->order_by('r.rombel_nama', 'ASC');
        $jadwals = $this->db->get()->result();

        $summary = [];

        foreach ($jadwals as $j) {
            // Setup bobot dan jumlah, gunakan default jika kosong/0
            $bobot_tugas  = isset($j->bobot_tugas) && $j->bobot_tugas > 0 ? (int)$j->bobot_tugas : 30;
            $bobot_uh     = isset($j->bobot_uh) && $j->bobot_uh > 0 ? (int)$j->bobot_uh : 30;
            $bobot_ujian  = isset($j->bobot_ujian) && $j->bobot_ujian > 0 ? (int)$j->bobot_ujian : 40;
            $bobot_sikap  = isset($j->bobot_sikap) ? (int)$j->bobot_sikap : 0;
            $jumlah_tugas = isset($j->jumlah_tugas) && $j->jumlah_tugas > 0 ? (int)$j->jumlah_tugas : 4;
            $jumlah_uh    = isset($j->jumlah_uh) && $j->jumlah_uh > 0 ? (int)$j->jumlah_uh : 2;

            // 2. Ambil nilai siswa untuk jadwal ini pada semester aktif
            $siswa_nilai = $this->get_siswa_with_nilai($j->id, $j->rombel_id, $sem);

            $nilai_90_keatas = 0;
            $total_na = 0;
            $jumlah_siswa = 0;

            foreach ($siswa_nilai as $sn) {
                // Rata-rata tugas
                $sum_tugas = 0;
                for ($ti = 1; $ti <= $jumlah_tugas; $ti++) {
                    $key = 'tugas' . $ti;
                    $sum_tugas += isset($sn[$key]) ? (float)$sn[$key] : 0;
                }
                $avg_tugas = $sum_tugas / $jumlah_tugas;

                // Rata-rata UH
                $sum_uh = 0;
                for ($ui = 1; $ui <= $jumlah_uh; $ui++) {
                    $key = 'uh' . $ui;
                    $sum_uh += isset($sn[$key]) ? (float)$sn[$key] : 0;
                }
                $avg_uh = $sum_uh / $jumlah_uh;

                // Rata-rata Ujian
                $uts = isset($sn['uts']) ? (float)$sn['uts'] : 0;
                $uas = isset($sn['uas']) ? (float)$sn['uas'] : 0;
                $avg_ujian = ($uts + $uas) / 2;

                // Nilai Sikap
                $sikap = isset($sn['sikap']) ? (float)$sn['sikap'] : 0;

                // Nilai Akhir
                $na = ($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $avg_ujian * $bobot_ujian + $sikap * $bobot_sikap) / 100;

                if ($na > 0) { // Hanya hitung siswa yang sudah ada nilai / dikerjakan
                    $total_na += $na;
                    $jumlah_siswa++;

                    if ($na >= 90) {
                        $nilai_90_keatas++;
                    }
                }
            }

            // Hitung rerata kelas
            $rerata = $jumlah_siswa > 0 ? ($total_na / $jumlah_siswa) : 0;

            // Evaluasi SSP: Nilai 90 keatas minimal 10 DAN Rerata minimal 83
            $is_sesuai = ($nilai_90_keatas >= 10 && $rerata >= 83);

            $summary[] = [
                'kelas' => $j->rombel_nama,
                'mapel' => $j->nama_mapel,
                'nilai_90_keatas' => $nilai_90_keatas,
                'rerata' => $rerata,
                'is_sesuai' => $is_sesuai,
                'jumlah_siswa' => $jumlah_siswa
            ];
        }

        return $summary;
    }
}
