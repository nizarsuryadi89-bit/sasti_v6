<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jurnal_ramadhan_model extends CI_Model
{
    protected $table = 'jurnal_ramadhan_ekologi';

    public function __construct()
    {
        parent::__construct();
        $this->ensure_columns_exist();
    }

    private function ensure_columns_exist()
    {
        if ($this->db->table_exists($this->table)) {
            $fields_to_add = [];

            if (!$this->db->field_exists('nilai', $this->table)) {
                $fields_to_add['nilai'] = ['type' => 'INT', 'constraint' => 11, 'null' => TRUE, 'default' => NULL];
            }
            if (!$this->db->field_exists('is_approved', $this->table)) {
                $fields_to_add['is_approved'] = ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0];
            }
            if (!$this->db->field_exists('approver_id', $this->table)) {
                $fields_to_add['approver_id'] = ['type' => 'INT', 'constraint' => 11, 'null' => TRUE, 'default' => NULL];
            }
            if (!$this->db->field_exists('approval_tanggal', $this->table)) {
                $fields_to_add['approval_tanggal'] = ['type' => 'DATETIME', 'null' => TRUE, 'default' => NULL];
            }
            if (!$this->db->field_exists('keterangan_guru', $this->table)) {
                $fields_to_add['keterangan_guru'] = ['type' => 'TEXT', 'null' => TRUE];
            }

            if (!empty($fields_to_add)) {
                $this->load->dbforge();
                $this->dbforge->add_column($this->table, $fields_to_add);
            }
        }
    }

    public function get_all($user_id = null, $tanggal_start = null, $tanggal_end = null)
    {
        $this->db->select($this->table . '.*, users.username, tbl_siswa.nama, tbl_rombel.rombel_nama');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = ' . $this->table . '.user_id');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim', 'left');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');

        if ($user_id) {
            $this->db->where($this->table . '.user_id', $user_id);
        }

        if ($tanggal_start) {
            $this->db->where('tanggal >=', $tanggal_start);
        }
        if ($tanggal_end) {
            $this->db->where('tanggal <=', $tanggal_end);
        }

        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    public function check_duplicate($user_id, $tanggal)
    {
        return $this->db->get_where($this->table, [
            'user_id' => $user_id,
            'tanggal' => $tanggal
        ])->num_rows() > 0;
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Dashboard Data Aggregation
     */
    public function get_dashboard_stats($tanggal_start = null, $tanggal_end = null)
    {
        $this->db->select('
            SUM(ekologi_menanam) as total_menanam,
            SUM(ekologi_bersih_lingkungan) as total_bersih,
            SUM(ekologi_hemat_energi) as total_hemat,
            SUM(infak) as total_infak,
            COUNT(DISTINCT user_id) as total_siswa_ikut
        ');

        if ($tanggal_start)
            $this->db->where('tanggal >=', $tanggal_start);
        if ($tanggal_end)
            $this->db->where('tanggal <=', $tanggal_end);

        return $this->db->get($this->table)->row_array();
    }

    /**
     * Comparison by Class
     */
    public function get_class_comparison($tanggal_start = null, $tanggal_end = null)
    {
        $this->db->select('tbl_rombel.rombel_id, tbl_rombel.rombel_nama');

        // Count Total Siswa per Rombel
        $this->db->select('(SELECT COUNT(*) FROM tbl_siswa s WHERE s.rombel_id = tbl_rombel.rombel_id AND s.status = "1") as total_siswa');

        // Count Students who filled entries (Distinct)
        $filled_sql = "SELECT COUNT(DISTINCT s2.nim) FROM tbl_siswa s2 
                       JOIN users u2 ON s2.nim = u2.username 
                       JOIN " . $this->table . " j2 ON u2.id = j2.user_id 
                       WHERE s2.rombel_id = tbl_rombel.rombel_id AND s2.status = '1'";
        if ($tanggal_start)
            $filled_sql .= " AND j2.tanggal >= " . $this->db->escape($tanggal_start);
        if ($tanggal_end)
            $filled_sql .= " AND j2.tanggal <= " . $this->db->escape($tanggal_end);

        $this->db->select("($filled_sql) as jumlah_mengisi");

        $this->db->select('
            SUM(IF(infak >= 1000, infak, 0)) as total_infak,
            SUM(ekologi_menanam) as menanam,
            SUM(ekologi_bersih_lingkungan) as bersih,
            SUM(ekologi_hemat_energi) as hemat,
            SUM(ekologi_menanam + ekologi_bersih_lingkungan + ekologi_hemat_energi) as total_aksi');

        $this->db->from('tbl_rombel');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->join('tbl_siswa', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id AND tbl_siswa.status = "1"', 'left');
        $this->db->join('users', 'tbl_siswa.nim = users.username', 'left');
        $this->db->join($this->table, 'users.id = ' . $this->table . '.user_id', 'left');

        $this->db->where('tbl_tahunajaran.status', 'Aktif');

        if ($tanggal_start)
            $this->db->where($this->table . '.tanggal >=', $tanggal_start);
        if ($tanggal_end)
            $this->db->where($this->table . '.tanggal <=', $tanggal_end);

        $this->db->group_by('tbl_rombel.rombel_id');
        $this->db->order_by('LENGTH(tbl_rombel.rombel_nama)', 'ASC');
        $this->db->order_by('tbl_rombel.rombel_nama', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Top Contributors (Leaderboard)
     */
    public function get_top_contributors($limit = 5)
    {
        $this->db->select('tbl_siswa.nama, tbl_rombel.rombel_nama, 
            SUM(ekologi_menanam + ekologi_bersih_lingkungan + ekologi_hemat_energi) as point_ekologi');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = ' . $this->table . '.user_id');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');

        $this->db->where('tbl_tahunajaran.status', 'Aktif');

        $this->db->group_by('tbl_siswa.nim');
        $this->db->order_by('point_ekologi', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    public function get_stats($user_id)
    {
        $this->db->select('COUNT(*) as total_jurnal, SUM(infak) as total_infak');
        $this->db->where('user_id', $user_id);
        return $this->db->get($this->table)->row_array();
    }

    /**
     * Teacher Level: Get Student Recap in Class
     */
    public function get_rekap_siswa($rombel_id = null, $status_isi = null, $tanggal_start = null, $tanggal_end = null)
    {
        // Aggregated subquery for journal stats
        $subquery_where = "";
        if ($tanggal_start && $tanggal_end) {
            $subquery_where = " WHERE tanggal >= " . $this->db->escape($tanggal_start) . " AND tanggal <= " . $this->db->escape($tanggal_end);
        } elseif ($tanggal_start) {
            $subquery_where = " WHERE tanggal >= " . $this->db->escape($tanggal_start);
        } elseif ($tanggal_end) {
            $subquery_where = " WHERE tanggal <= " . $this->db->escape($tanggal_end);
        }

        $subquery = "(SELECT 
            user_id, 
            COUNT(*) as total_isi, 
            AVG(nilai) as rata_rata_nilai, 
            SUM(infak) as total_infak,
            SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as pending_approval 
            FROM " . $this->table . $subquery_where . " 
            GROUP BY user_id) as stats";

        // Subquery for absences (S, I, A)
        $absen_subquery = "(SELECT nim, jumlah_hadir FROM jurnal_ramadhan_absensi) as absen_stats";

        $this->db->select('tbl_siswa.nim, tbl_siswa.nama, tbl_rombel.rombel_nama, 
            COALESCE(stats.total_isi, 0) as total_isi, 
            stats.rata_rata_nilai, 
            COALESCE(stats.total_infak, 0) as total_infak,
            COALESCE(stats.pending_approval, 0) as pending_approval,
            COALESCE(absen_stats.jumlah_hadir, 5) as jumlah_hadir');
        $this->db->from('tbl_siswa');
        $this->db->join('users', 'tbl_siswa.nim = users.username', 'left');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id', 'left');
        $this->db->join($subquery, 'stats.user_id = users.id', 'left');
        $this->db->join($absen_subquery, 'absen_stats.nim = tbl_siswa.nim', 'left');

        $this->db->where('tbl_tahunajaran.status', 'Aktif');

        if ($rombel_id && $rombel_id != 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }

        if ($status_isi == 'sudah') {
            $this->db->where('stats.total_isi >', 0);
        } elseif ($status_isi == 'belum') {
            $this->db->where('(stats.total_isi IS NULL OR stats.total_isi = 0)');
        }

        $this->db->where('tbl_siswa.status', '1');
        $this->db->order_by('LENGTH(tbl_rombel.rombel_nama)', 'ASC');
        $this->db->order_by('tbl_rombel.rombel_nama', 'ASC');
        $this->db->order_by('tbl_siswa.nama', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Teacher Level: Get One Student's Journals
     */
    public function get_kehadiran_siswa($nim)
    {
        $this->db->where('nim', $nim);
        $row = $this->db->get('jurnal_ramadhan_absensi')->row_array();
        return $row ? $row['jumlah_hadir'] : 5;
    }

    public function update_kehadiran($nim, $jumlah_hadir)
    {
        $data = [
            'nim' => $nim,
            'jumlah_hadir' => $jumlah_hadir
        ];
        return $this->db->replace('jurnal_ramadhan_absensi', $data);
    }

    public function get_jurnal_siswa_detailed($user_id)
    {
        $this->db->select($this->table . '.*, users.username, tbl_siswa.nama');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = ' . $this->table . '.user_id');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim', 'left');
        $this->db->where($this->table . '.user_id', $user_id);
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Update Approval Status
     */
    public function update_approval($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Get Recent Photos for Gallery
     */
    public function get_recent_photos($tanggal_start = null, $tanggal_end = null, $rombel_id = null, $limit = null)
    {
        $this->db->select($this->table . '.id, ' . $this->table . '.foto_infak, ' . $this->table . '.foto_ekologi, ' . $this->table . '.tanggal, tbl_siswa.nama, tbl_rombel.rombel_nama');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = ' . $this->table . '.user_id');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');

        $this->db->group_start();
        $this->db->where('foto_infak IS NOT NULL', null, false);
        $this->db->where('foto_infak !=', '');
        $this->db->or_where('foto_ekologi IS NOT NULL', null, false);
        $this->db->where('foto_ekologi !=', '');
        $this->db->group_end();

        if ($tanggal_start)
            $this->db->where('tanggal >=', $tanggal_start);
        if ($tanggal_end)
            $this->db->where('tanggal <=', $tanggal_end);
        
        if ($rombel_id && $rombel_id != 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }

        $this->db->order_by('tanggal', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result_array();
    }

    /**
     * Get Daily Recap Grid Data
     */
    public function get_rekap_harian($rombel_id = null, $tanggal_start = null, $tanggal_end = null)
    {
        // Calculate total infak within the date range
        $infak_subquery = "(SELECT SUM(infak) FROM " . $this->table . " j3 WHERE j3.user_id = users.id";
        if ($tanggal_start) $infak_subquery .= " AND j3.tanggal >= " . $this->db->escape($tanggal_start);
        if ($tanggal_end) $infak_subquery .= " AND j3.tanggal <= " . $this->db->escape($tanggal_end);
        $infak_subquery .= ") as total_infak";

        $this->db->select('tbl_siswa.nim, tbl_siswa.nama, users.id as user_id, tbl_rombel.rombel_nama, ' . $infak_subquery);
        $this->db->from('tbl_siswa');
        $this->db->join('users', 'users.username = tbl_siswa.nim');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id', 'left');

        $this->db->where('tbl_tahunajaran.status', 'Aktif');

        if ($rombel_id && $rombel_id != 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }

        $this->db->where('tbl_siswa.status', '1');
        $this->db->order_by('LENGTH(tbl_rombel.rombel_nama)', 'ASC');
        $this->db->order_by('tbl_rombel.rombel_nama', 'ASC');
        $this->db->order_by('tbl_siswa.nama', 'ASC');
        $students = $this->db->get()->result_array();

        if (empty($students))
            return ['students' => [], 'dates' => [], 'entries' => []];

        $student_ids = array_column($students, 'user_id');

        // Get all dates where there is at least one entry in this rombel
        $this->db->select('DISTINCT(tanggal)');
        $this->db->from($this->table);
        $this->db->where_in('user_id', $student_ids);
        if ($tanggal_start) {
            $this->db->where('tanggal >=', $tanggal_start);
        }
        if ($tanggal_end) {
            $this->db->where('tanggal <=', $tanggal_end);
        }
        $this->db->order_by('tanggal', 'ASC');
        $dates_raw = $this->db->get()->result_array();
        $dates = array_column($dates_raw, 'tanggal');

        // Get all journal entries for these students
        $this->db->select('user_id, tanggal');
        $this->db->from($this->table);
        $this->db->where_in('user_id', $student_ids);
        if ($tanggal_start) {
            $this->db->where('tanggal >=', $tanggal_start);
        }
        if ($tanggal_end) {
            $this->db->where('tanggal <=', $tanggal_end);
        }
        $entries_raw = $this->db->get()->result_array();

        // Map entries: [user_id][tanggal] = true
        $entries = [];
        foreach ($entries_raw as $e) {
            $entries[$e['user_id']][$e['tanggal']] = true;
        }

        return [
            'students' => $students,
            'dates' => $dates,
            'entries' => $entries
        ];
    }

    /**
     * Get Detailed Recap for Printing
     */
    public function get_rekap_detail_by_rombel($rombel_id, $tanggal_start = null, $tanggal_end = null)
    {
        $this->db->select($this->table . '.*, users.username as nim, tbl_siswa.nama, tbl_rombel.rombel_nama');
        $this->db->select('IF(infak >= 1000, infak, 0) as infak', false);
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = ' . $this->table . '.user_id');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim', 'left');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');

        if ($rombel_id && $rombel_id != 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }

        if ($tanggal_start) {
            $this->db->where($this->table . '.tanggal >=', $tanggal_start);
        }
        if ($tanggal_end) {
            $this->db->where($this->table . '.tanggal <=', $tanggal_end);
        }

        $this->db->order_by('LENGTH(tbl_rombel.rombel_nama)', 'ASC');
        $this->db->order_by('tbl_rombel.rombel_nama', 'ASC');
        $this->db->order_by('tbl_siswa.nama', 'ASC');
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Bulk Update Approval for multiple students
     */
    public function bulk_approve_by_nims($nims, $data)
    {
        if (empty($nims))
            return false;

        // Find user_ids for these NIMs
        $this->db->select('id');
        $this->db->where_in('username', $nims);
        $users = $this->db->get('users')->result_array();
        $user_ids = array_column($users, 'id');

        if (empty($user_ids))
            return false;

        $this->db->where_in('user_id', $user_ids);
        $this->db->where('is_approved', 0); // Only pending
        return $this->db->update($this->table, $data);
    }
    /**
     * Delete Journal Entry
     */
    public function delete_entry($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Get Participation Statistics (Counts)
     */
    public function get_participation_stats($rombel_id = null)
    {
        // Total active students
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->where('tbl_siswa.status', '1');
        $this->db->where('tbl_tahunajaran.status', 'Aktif');
        if ($rombel_id && $rombel_id != 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }
        $total_siswa = $this->db->count_all_results();

        // Count students who have filled at least one entry
        $this->db->select('COUNT(DISTINCT users.username) as filled');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = ' . $this->table . '.user_id');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->where('tbl_siswa.status', '1');
        $this->db->where('tbl_tahunajaran.status', 'Aktif');
        if ($rombel_id && $rombel_id != 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }
        $res = $this->db->get()->row_array();
        $jumlah_mengisi = $res ? (int) $res['filled'] : 0;

        $belum_mengisi = $total_siswa - $jumlah_mengisi;

        return [
            'total_siswa' => $total_siswa,
            'jumlah_mengisi' => $jumlah_mengisi,
            'belum_mengisi' => $belum_mengisi
        ];
    }
}
