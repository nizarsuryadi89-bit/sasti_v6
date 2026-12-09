<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi_mapel_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_absensi($mapel_id, $rombel_id, $tanggal)
    {
        $this->db->select('am.*, s.nama, s.nis, s.nim');
        $this->db->from('tbl_absensi_mapel am');
        $this->db->join('tbl_siswa s', 'am.siswa_nim = s.nim', 'left');
        $this->db->where('am.mapel_id', $mapel_id);
        $this->db->where('am.rombel_id', $rombel_id);
        $this->db->where('am.tanggal', $tanggal);
        return $this->db->get()->result();
    }

    public function simpan_absensi($data_batch)
    {
        if (empty($data_batch))
            return false;

        // Use loop with replace() for compatibility (since replace_batch might be missing)
        $count = 0;
        foreach ($data_batch as $row) {
            $this->db->replace('tbl_absensi_mapel', $row);
            $count++;
        }
        return $count;
    }
    public function get_siswa_with_absensi($rombel_id, $mapel_id, $tanggal)
    {
        $this->db->select('s.nama, s.nim, s.foto, am.status as status_absen, am.keterangan');
        $this->load->model('Siswa_model');
        $subquery = $this->Siswa_model->get_history_subquery($rombel_id);
        $this->db->from("$subquery as s");
        $this->db->join('tbl_absensi_mapel am', 's.nim = am.siswa_nim AND am.mapel_id = ' . $this->db->escape($mapel_id) . ' AND am.tanggal = ' . $this->db->escape($tanggal), 'left');
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_siswa_with_absensi_by_meeting($rombel_id, $mapel_id, $pertemuan_ke)
    {
        $this->db->select('s.nama, s.nim, s.foto, am.status as status_absen, am.keterangan');
        $this->load->model('Siswa_model');
        $subquery = $this->Siswa_model->get_history_subquery($rombel_id);
        $this->db->from("$subquery as s");
        // Join based on MEETING NUMBER, not DATE
        $this->db->join('tbl_absensi_mapel am', 's.nim = am.siswa_nim AND am.mapel_id = ' . $this->db->escape($mapel_id) . ' AND am.pertemuan_ke = ' . $this->db->escape($pertemuan_ke), 'left');
        $this->db->order_by('s.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_meeting_info_by_number($mapel_id, $rombel_id, $pertemuan_ke)
    {
        $this->db->select('pertemuan_ke, materi, tanggal');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('pertemuan_ke', $pertemuan_ke);
        $this->db->limit(1);
        return $this->db->get('tbl_absensi_mapel')->row();
    }

    public function get_attendance_dates($mapel_id, $rombel_id)
    {
        $this->db->distinct();
        $this->db->select('tanggal');
        $this->db->from('tbl_absensi_mapel');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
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

    public function get_rekap_kehadiran($mapel_id, $rombel_id)
    {
        $this->db->select('COUNT(DISTINCT pertemuan_ke) AS total_pertemuan', false);
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $total_pertemuan = (int) $this->db->get('tbl_absensi_mapel')->row()->total_pertemuan;

        $this->db->select("siswa_nim, COUNT(DISTINCT CASE WHEN status = 'Hadir' THEN pertemuan_ke END) AS total_hadir", false);
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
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

    public function get_last_meeting_number($mapel_id, $rombel_id)
    {
        $this->db->select_max('pertemuan_ke');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $query = $this->db->get('tbl_absensi_mapel');
        return $query->row()->pertemuan_ke; // Returns null if no records
    }

    public function get_meeting_info_by_date($mapel_id, $rombel_id, $tanggal)
    {
        $this->db->select('pertemuan_ke, materi');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        $this->db->where('tanggal', $tanggal);
        $this->db->limit(1); // Just need one row since it's same for all students
        return $this->db->get('tbl_absensi_mapel')->row();
    }

    public function get_rekap_absensi($jadwal_id, $rombel_id, $mapel_id)
    {
        // 1. Get List of Students for this Schedule
        $this->db->select('s.nama, s.nim, s.jenis_kelamin as jk, r.rombel_nama as kelas');
        
        $this->load->model('Siswa_model');
        $subquery = $this->Siswa_model->get_history_subquery($rombel_id);
        $this->db->from("($subquery) as s");
        
        $this->db->join('tbl_rombel r', 'r.rombel_id = ' . $this->db->escape($rombel_id), 'left');
        $this->db->order_by('s.nama', 'ASC');
        $students = $this->db->get()->result_array();

        if (empty($students))
            return [];

        // 2. Get Matches Attendance Data (All history for this class/subject)
        $this->db->select('siswa_nim, tanggal, status, pertemuan_ke');
        $this->db->from('tbl_absensi_mapel');
        $this->db->where('mapel_id', $mapel_id);
        $this->db->where('rombel_id', $rombel_id);
        // Removed Month/Year filters to show full history
        $attendance = $this->db->get()->result_array();

        // 3. Map Attendance to Student by Date Key
        $data = [];
        foreach ($students as $s) {
            $row = $s;
            $row['absensi'] = [];
            foreach ($attendance as $a) {
                if ($a['siswa_nim'] == $s['nim']) {
                    // Use Meeting Number as key (1, 2, 3...)
                    if (!empty($a['pertemuan_ke'])) {
                        $row['absensi'][$a['pertemuan_ke']] = $a['status'];
                    } else {
                        // Fallback for old data if any (though we auto-default 1 usually)
                        // Or maybe we should ignore? Let's try to map by date if meeting is null?
                        // For now, let's assume valid data since we just added the column.
                        // Actually, let's just use meeting number.
                    }
                }
            }
            $data[] = $row;
        }

        return $data;
    }
}
