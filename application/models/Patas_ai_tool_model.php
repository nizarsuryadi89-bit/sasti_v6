<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Query read-only terproyeksi untuk controlled tools PatasAI. */
class Patas_ai_tool_model extends CI_Model
{
    private $lateness_ids = [53, 111, 112];

    public function get_lateness_summary($dateFrom, $dateTo, array $classIds, $studentId = null, $includeStudents = false)
    {
        $this->db->select('COUNT(ps.id) AS total_late', false)
            ->from('tbl_pelanggaran_siswa ps')
            ->join('tbl_siswa s', 's.nim = ps.nim')
            ->where_in('ps.pelanggaran_id', $this->lateness_ids)
            ->where('ps.pelanggaran_tgl >=', $dateFrom)
            ->where('ps.pelanggaran_tgl <=', $dateTo)
            ->where('s.status', '1');
        if ($studentId !== null) $this->db->where('s.nim', $studentId);
        else $this->db->where_in('s.rombel_id', $classIds);
        $totalRow = $this->db->get()->row_array();

        $students = [];
        if ($includeStudents) {
            $this->db->select('s.nim AS student_id, s.nama AS name, r.rombel_id AS kelas_id, r.rombel_nama AS kelas, COUNT(ps.id) AS late_count', false)
                ->from('tbl_pelanggaran_siswa ps')
                ->join('tbl_siswa s', 's.nim = ps.nim')
                ->join('tbl_rombel r', 'r.rombel_id = s.rombel_id')
                ->where_in('ps.pelanggaran_id', $this->lateness_ids)
                ->where('ps.pelanggaran_tgl >=', $dateFrom)
                ->where('ps.pelanggaran_tgl <=', $dateTo)
                ->where('s.status', '1');
            if ($studentId !== null) $this->db->where('s.nim', $studentId);
            else $this->db->where_in('s.rombel_id', $classIds);
            $this->db->group_by(['s.nim', 's.nama', 'r.rombel_id', 'r.rombel_nama'])
                ->order_by('late_count', 'DESC')->order_by('s.nama', 'ASC')->limit(200);
            foreach ($this->db->get()->result_array() as $row) {
                $students[] = [
                    'student_id' => $row['student_id'], 'name' => $row['name'],
                    'kelas_id' => (int) $row['kelas_id'], 'kelas' => $row['kelas'],
                    'late_count' => (int) $row['late_count']
                ];
            }
        }
        return ['total_late' => (int) ($totalRow['total_late'] ?? 0), 'students' => $students];
    }

    public function get_class_identity($classId)
    {
        $row = $this->db->select('r.rombel_id, r.rombel_nama, r.tahun_id, ta.tahun_ajaran')
            ->from('tbl_rombel r')->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id', 'left')
            ->where('r.rombel_id', $classId)->limit(1)->get()->row_array();
        if (!$row) return null;
        return [
            'kelas_id' => (int) $row['rombel_id'], 'kelas' => $row['rombel_nama'],
            'tahun_id' => $row['tahun_id'] !== null ? (int) $row['tahun_id'] : null,
            'tahun_ajaran' => $row['tahun_ajaran']
        ];
    }

    public function count_active_students($classId)
    {
        return (int) $this->db->from('tbl_siswa')->where('rombel_id', $classId)
            ->where('status', '1')->count_all_results();
    }

    public function insert_tool_log(array $data)
    {
        if (!$this->db->table_exists('tbl_ai_tool_logs')) return false;
        return $this->db->insert('tbl_ai_tool_logs', $data);
    }
}
