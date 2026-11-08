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
}
