<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Otorisasi objek terpusat; tidak mempercayai actor/role dari parameter tool. */
class Patas_ai_authorization
{
    protected $ci;
    public function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->library('Patas_ai_access');
    }

    public function context()
    {
        if (!$this->ci->patas_ai_access->can_access()) return null;
        return $this->ci->patas_ai_access->user_context();
    }

    public function authorize($toolName, array $parameters)
    {
        $context = $this->context();
        if (!$context) return $this->deny('UNAUTHENTICATED', 'Autentikasi diperlukan untuk menggunakan tool PatasAI.');
        if ($toolName === 'get_current_user_context') return ['allowed' => true, 'context' => $context];
        if (!in_array($toolName, ['get_lateness_summary', 'get_class_summary'], true)) {
            return $this->deny('FORBIDDEN', 'Tool tidak diizinkan.');
        }

        $scope = $this->resolve_scope($context);
        if ($context['siswa_id'] !== null) {
            if ($context['kelas_id'] === null) return $this->deny('DATA_NOT_AVAILABLE', 'Kelas siswa belum tersedia.');
            if ($toolName === 'get_class_summary') return $this->deny('FORBIDDEN', 'Ringkasan kelas tidak tersedia untuk akun siswa.');
            $requested = $parameters['student_id'] ?? null;
            if ($requested !== null && (string) $requested !== (string) $context['siswa_id']) {
                return $this->deny('FORBIDDEN', 'Anda tidak memiliki izin untuk mengakses siswa tersebut.');
            }
            if (isset($parameters['kelas_id']) && (int) $parameters['kelas_id'] !== (int) $context['kelas_id']) {
                return $this->deny('FORBIDDEN', 'Anda tidak memiliki izin untuk mengakses kelas tersebut.');
            }
            return ['allowed' => true, 'context' => $context, 'class_ids' => [(int) $context['kelas_id']], 'student_id' => $context['siswa_id']];
        }

        $classIds = $scope['class_ids'];
        $studentId = $parameters['student_id'] ?? null;
        $classId = $parameters['kelas_id'] ?? null;
        if ($studentId !== null) {
            $student = $this->ci->db->select('nim, rombel_id, gurubp_id')->from('tbl_siswa')
                ->where('nim', $studentId)->where('status', '1')->limit(1)->get()->row_array();
            if (!$student) return $this->deny('NOT_FOUND', 'Siswa tidak ditemukan.');
            $studentAllowed = in_array((int) $student['rombel_id'], $classIds, true)
                || ($context['role'] === 'bk' && $context['guru_id'] !== null && (int) $student['gurubp_id'] === (int) $context['guru_id']);
            if (!$studentAllowed) return $this->deny('FORBIDDEN', 'Anda tidak memiliki izin untuk mengakses siswa tersebut.');
            $classId = (int) $student['rombel_id'];
        }
        if ($classId !== null && !in_array((int) $classId, $classIds, true)) {
            return $this->deny('FORBIDDEN', 'Anda tidak memiliki izin untuk mengakses kelas tersebut.');
        }
        if ($toolName === 'get_class_summary' && $classId === null) {
            if (count($classIds) !== 1) return $this->deny('INVALID_PARAMETER', 'kelas_id wajib dipilih untuk scope yang memiliki lebih dari satu kelas.');
            $classId = $classIds[0];
        }
        if ($classId !== null) $classIds = [(int) $classId];
        if (!$classIds) return $this->deny('FORBIDDEN', 'Tidak ada scope kelas yang diizinkan untuk akun ini.');
        return ['allowed' => true, 'context' => $context, 'class_ids' => $classIds, 'student_id' => $studentId];
    }

    protected function resolve_scope(array $context)
    {
        $ids = [];
        if ($context['guru_id'] !== null) {
            $guruId = (int) $context['guru_id'];
            if ($context['role'] === 'walikelas') {
                $this->ci->db->select('r.rombel_id')->from('tbl_rombel r')
                    ->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id')->where('ta.status', 'aktif')
                    ->where('r.walikelas_id', $guruId);
            } elseif ($context['role'] === 'bk') {
                $this->ci->db->select('r.rombel_id')->from('tbl_rombel r')
                    ->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id')->where('ta.status', 'aktif')
                    ->where('r.gurubp_id', $guruId);
            } elseif (in_array($context['role'], ['guru', 'guru_umum'], true)) {
                $this->ci->db->distinct()->select('j.rombel_id')->from('tbl_jadwal j')
                    ->join('tbl_rombel r', 'r.rombel_id = j.rombel_id')
                    ->join('tbl_tahunajaran ta', 'ta.tahun_id = r.tahun_id')->where('ta.status', 'aktif')
                    ->where('j.guru_id', $guruId);
            } else {
                return ['class_ids' => []];
            }
            foreach ($this->ci->db->get()->result_array() as $row) $ids[] = (int) $row['rombel_id'];
        }
        return ['class_ids' => array_values(array_unique($ids))];
    }

    protected function deny($code, $message) { return ['allowed' => false, 'code' => $code, 'message' => $message]; }
}
