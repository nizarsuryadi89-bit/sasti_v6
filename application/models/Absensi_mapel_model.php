<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi_mapel_model extends CI_Model
{
    private static $_schema_checked = false;

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('semester');
        $this->ensure_semester_schema();
    }

    /**
     * Memastikan kolom semester tersedia di tbl_absensi_mapel agar pertemuan Ganjil & Genap tidak bercampur.
     */
    public function ensure_semester_schema()
    {
        if (self::$_schema_checked) {
            return;
        }
        self::$_schema_checked = true;

        if (!$this->db->table_exists('tbl_absensi_mapel')) {
            return;
        }

        if (!$this->db->field_exists('semester', 'tbl_absensi_mapel')) {
            $this->db->query("ALTER TABLE tbl_absensi_mapel ADD COLUMN semester VARCHAR(10) NOT NULL DEFAULT 'Ganjil' AFTER rombel_id");

            // Lepas unique index lama yang belum menyertakan kolom semester
            $indexes = $this->db->query("SHOW INDEX FROM tbl_absensi_mapel")->result_array();
            $unique_groups = [];
            foreach ($indexes as $idx) {
                $key_name = $idx['Key_name'] ?? '';
                if ($key_name === '' || $key_name === 'PRIMARY') {
                    continue;
                }
                if ((int) ($idx['Non_unique'] ?? 1) === 0) {
                    $unique_groups[$key_name][] = strtolower((string) ($idx['Column_name'] ?? ''));
                }
            }
            foreach ($unique_groups as $key_name => $cols) {
                if (!in_array('semester', $cols, true)) {
                    @$this->db->query("ALTER TABLE tbl_absensi_mapel DROP INDEX `{$key_name}`");
                }
            }

            @$this->db->query("ALTER TABLE tbl_absensi_mapel ADD INDEX idx_absensi_mapel_sem (mapel_id, rombel_id, semester, pertemuan_ke)");
        }
    }

    private function _resolve_semester($semester = null)
    {
        return normalize_semester_name($semester, get_semester_aktif($this));
    }

    public function get_absensi($mapel_id, $rombel_id, $tanggal, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->select('am.*, s.nama, s.nis, s.nim');
        $this->db->from('tbl_absensi_mapel am');
        $this->db->join('tbl_siswa s', 'am.siswa_nim = s.nim', 'left');
        $this->db->where('am.mapel_id', $mapel_id);
        $this->db->where('am.rombel_id', $rombel_id);
        $this->db->where('am.semester', $sem);
        $this->db->where('am.tanggal', $tanggal);
        return $this->db->get()->result();
    }

    public function simpan_absensi($data_batch, $semester = null)
    {
        if (empty($data_batch)) {
            return false;
        }

        $default_sem = $this->_resolve_semester($semester);
        $count = 0;

        foreach ($data_batch as $row) {
            $row_sem = normalize_semester_name($row['semester'] ?? null, $default_sem);
            $row['semester'] = $row_sem;

            $where = [
                'mapel_id'  => $row['mapel_id'],
                'rombel_id' => $row['rombel_id'],
                'siswa_nim' => $row['siswa_nim'],
                'semester'  => $row_sem,
            ];
            if (isset($row['pertemuan_ke']) && $row['pertemuan_ke'] !== '' && $row['pertemuan_ke'] !== null) {
                $where['pertemuan_ke'] = $row['pertemuan_ke'];
            } else {
                $where['tanggal'] = $row['tanggal'];
            }

            $exists = $this->db->where($where)->limit(1)->get('tbl_absensi_mapel')->row();
            if ($exists) {
                $this->db->where($where)->update('tbl_absensi_mapel', $row);
            } else {
                $this->db->insert('tbl_absensi_mapel', $row);
            }
            $count++;
        }
        return $count;
    }

    public function get_siswa_with_absensi($rombel_id, $mapel_id, $tanggal, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->select('s.nama, s.nim, s.foto, am.status as status_absen, am.keterangan');
        $this->load->model('Siswa_model');
        $subquery = $this->Siswa_model->get_history_subquery($rombel_id);
        $this->db->from("$subquery as s");
        $this->db->join(
            'tbl_absensi_mapel am',
            's.nim = am.siswa_nim AND am.mapel_id = ' . $this->db->escape($mapel_id)
            . ' AND am.rombel_id = ' . $this->db->escape($rombel_id)
            . ' AND am.semester = ' . $this->db->escape($sem)
            . ' AND am.tanggal = ' . $this->db->escape($tanggal),
            'left'
        );
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_siswa_with_absensi_by_meeting($rombel_id, $mapel_id, $pertemuan_ke, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->select('s.nama, s.nim, s.foto, am.status as status_absen, am.keterangan');
        $this->load->model('Siswa_model');
        $subquery = $this->Siswa_model->get_history_subquery($rombel_id);
        $this->db->from("$subquery as s");
        $this->db->join(
            'tbl_absensi_mapel am',
            's.nim = am.siswa_nim AND am.mapel_id = ' . $this->db->escape($mapel_id)
            . ' AND am.rombel_id = ' . $this->db->escape($rombel_id)
            . ' AND am.semester = ' . $this->db->escape($sem)
            . ' AND am.pertemuan_ke = ' . $this->db->escape($pertemuan_ke),
            'left'
        );
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_meeting_info_by_number($mapel_id, $rombel_id, $pertemuan_ke, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->select('pertemuan_ke, materi, tanggal');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('semester', $sem);
        $this->db->where('pertemuan_ke', $pertemuan_ke);
        $this->db->limit(1);
        return $this->db->get('tbl_absensi_mapel')->row();
    }

    public function get_attendance_dates($mapel_id, $rombel_id, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->distinct();
        $this->db->select('tanggal');
        $this->db->from('tbl_absensi_mapel');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('semester', $sem);
        $this->db->order_by('tanggal', 'ASC');
        $query = $this->db->get();

        $dates = [];
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $dates[] = $row->tanggal;
            }
        }
        return $dates;
    }

    public function get_rekap_kehadiran($mapel_id, $rombel_id, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->select('COUNT(DISTINCT pertemuan_ke) AS total_pertemuan', false);
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('semester', $sem);
        $total_pertemuan = (int) $this->db->get('tbl_absensi_mapel')->row()->total_pertemuan;

        $this->db->select("siswa_nim, COUNT(DISTINCT CASE WHEN status = 'Hadir' THEN pertemuan_ke END) AS total_hadir", false);
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('semester', $sem);
        $this->db->group_by('siswa_nim');
        $rows = $this->db->get('tbl_absensi_mapel')->result();

        $total_hadir = [];
        foreach ($rows as $row) {
            $total_hadir[$row->siswa_nim] = (int) $row->total_hadir;
        }

        return [
            'total_pertemuan' => $total_pertemuan,
            'total_hadir' => $total_hadir,
        ];
    }

    public function get_last_meeting_number($mapel_id, $rombel_id, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->select_max('pertemuan_ke');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('semester', $sem);
        $query = $this->db->get('tbl_absensi_mapel');
        return $query->row()->pertemuan_ke;
    }

    public function get_meeting_info_by_date($mapel_id, $rombel_id, $tanggal, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->select('pertemuan_ke, materi');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('semester', $sem);
        $this->db->where('tanggal', $tanggal);
        $this->db->limit(1);
        return $this->db->get('tbl_absensi_mapel')->row();
    }

    public function get_rekap_absensi($jadwal_id, $rombel_id, $mapel_id, $semester = null)
    {
        $sem = $this->_resolve_semester($semester);
        $this->db->select('s.nama, s.nim, s.jenis_kelamin as jk, r.rombel_nama as kelas');

        $this->load->model('Siswa_model');
        $subquery = $this->Siswa_model->get_history_subquery($rombel_id);
        $this->db->from("($subquery) as s");

        $this->db->join('tbl_rombel r', 'r.rombel_id = ' . $this->db->escape($rombel_id), 'left');
        $this->db->order_by('s.nama', 'ASC');
        $students = $this->db->get()->result_array();

        if (empty($students)) {
            return [];
        }

        $this->db->select('siswa_nim, tanggal, status, pertemuan_ke');
        $this->db->from('tbl_absensi_mapel');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('semester', $sem);
        $attendance = $this->db->get()->result_array();

        $data = [];
        foreach ($students as $s) {
            $row = $s;
            $row['absensi'] = [];
            foreach ($attendance as $a) {
                if ($a['siswa_nim'] == $s['nim'] && !empty($a['pertemuan_ke'])) {
                    $row['absensi'][$a['pertemuan_ke']] = $a['status'];
                }
            }
            $data[] = $row;
        }

        return $data;
    }
}
