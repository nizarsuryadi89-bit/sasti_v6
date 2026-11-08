<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jurnal_harian_model extends CI_Model
{
    protected $table = 'jurnal_harian_kebiasaan';

    public function __construct()
    {
        parent::__construct();
        $this->ensure_table_exists();
    }

    private function ensure_table_exists()
    {
        if (!$this->db->table_exists($this->table)) {
            $this->load->dbforge();
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'user_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => FALSE,
                ],
                'tanggal' => [
                    'type' => 'DATE',
                ],
                'kebiasaan_1' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'comment' => 'Bangun Pagi Tepat Waktu'
                ],
                'kebiasaan_2' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'comment' => 'Beribadah Tepat Waktu'
                ],
                'kebiasaan_3' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'comment' => 'Berolahraga & Aktivitas Fisik'
                ],
                'kebiasaan_4' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'comment' => 'Makan Sehat & Bergizi'
                ],
                'kebiasaan_5' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'comment' => 'Gemar Membaca & Belajar'
                ],
                'kebiasaan_6' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'comment' => 'Membantu Orang Tua & Berbuat Kebaikan'
                ],
                'kebiasaan_7' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'comment' => 'Tidur Tepat Waktu'
                ],
                'catatan_refleksi' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'foto_kegiatan' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => TRUE
                ],
                'nilai' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ],
                'is_approved' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0
                ],
                'approver_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ],
                'approval_tanggal' => [
                    'type' => 'DATETIME',
                    'null' => TRUE,
                    'default' => NULL
                ],
                'keterangan_guru' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ]
            ]);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key(['user_id', 'tanggal']);
            $this->dbforge->create_table($this->table, TRUE);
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
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        return $this->db->insert($this->table, $data);
    }

    public function get_stats($user_id)
    {
        $this->db->select('
            COUNT(*) as total_jurnal,
            SUM(kebiasaan_1 + kebiasaan_2 + kebiasaan_3 + kebiasaan_4 + kebiasaan_5 + kebiasaan_6 + kebiasaan_7) as total_kebiasaan,
            SUM(kebiasaan_1) as total_k1,
            SUM(kebiasaan_2) as total_k2,
            SUM(kebiasaan_3) as total_k3,
            SUM(kebiasaan_4) as total_k4,
            SUM(kebiasaan_5) as total_k5,
            SUM(kebiasaan_6) as total_k6,
            SUM(kebiasaan_7) as total_k7
        ');
        $this->db->where('user_id', $user_id);
        return $this->db->get($this->table)->row_array();
    }

    public function get_dashboard_stats($tanggal_start = null, $tanggal_end = null)
    {
        $this->db->select('
            SUM(kebiasaan_1) as total_k1,
            SUM(kebiasaan_2) as total_k2,
            SUM(kebiasaan_3) as total_k3,
            SUM(kebiasaan_4) as total_k4,
            SUM(kebiasaan_5) as total_k5,
            SUM(kebiasaan_6) as total_k6,
            SUM(kebiasaan_7) as total_k7,
            SUM(kebiasaan_1 + kebiasaan_2 + kebiasaan_3 + kebiasaan_4 + kebiasaan_5 + kebiasaan_6 + kebiasaan_7) as total_aksi,
            COUNT(DISTINCT user_id) as total_siswa_ikut
        ');

        if ($tanggal_start)
            $this->db->where('tanggal >=', $tanggal_start);
        if ($tanggal_end)
            $this->db->where('tanggal <=', $tanggal_end);

        return $this->db->get($this->table)->row_array();
    }

    public function get_class_comparison($tanggal_start = null, $tanggal_end = null)
    {
        $this->db->select('tbl_rombel.rombel_id, tbl_rombel.rombel_nama');

        $this->db->select('(SELECT COUNT(*) FROM tbl_siswa s WHERE s.rombel_id = tbl_rombel.rombel_id AND s.status = "1") as total_siswa');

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
            SUM(kebiasaan_1) as total_k1,
            SUM(kebiasaan_2) as total_k2,
            SUM(kebiasaan_3) as total_k3,
            SUM(kebiasaan_4) as total_k4,
            SUM(kebiasaan_5) as total_k5,
            SUM(kebiasaan_6) as total_k6,
            SUM(kebiasaan_7) as total_k7,
            SUM(kebiasaan_1 + kebiasaan_2 + kebiasaan_3 + kebiasaan_4 + kebiasaan_5 + kebiasaan_6 + kebiasaan_7) as total_aksi');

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

    public function get_top_contributors($limit = 10)
    {
        $this->db->select('tbl_siswa.nama, tbl_rombel.rombel_nama, 
            COUNT(' . $this->table . '.id) as total_jurnal,
            SUM(kebiasaan_1 + kebiasaan_2 + kebiasaan_3 + kebiasaan_4 + kebiasaan_5 + kebiasaan_6 + kebiasaan_7) as point_kebiasaan');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = ' . $this->table . '.user_id');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');

        $this->db->where('tbl_tahunajaran.status', 'Aktif');

        $this->db->group_by('tbl_siswa.nim');
        $this->db->order_by('point_kebiasaan', 'DESC');
        $this->db->order_by('total_jurnal', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    public function get_rekap_siswa($rombel_id = null, $status_isi = null, $tanggal_start = null, $tanggal_end = null)
    {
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
            SUM(kebiasaan_1 + kebiasaan_2 + kebiasaan_3 + kebiasaan_4 + kebiasaan_5 + kebiasaan_6 + kebiasaan_7) as total_kebiasaan,
            SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as pending_approval 
            FROM " . $this->table . $subquery_where . " 
            GROUP BY user_id) as stats";

        $this->db->select('tbl_siswa.nim, tbl_siswa.nama, tbl_rombel.rombel_nama, 
            COALESCE(stats.total_isi, 0) as total_isi, 
            stats.rata_rata_nilai, 
            COALESCE(stats.total_kebiasaan, 0) as total_kebiasaan,
            COALESCE(stats.pending_approval, 0) as pending_approval');
        $this->db->from('tbl_siswa');
        $this->db->join('users', 'tbl_siswa.nim = users.username', 'left');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id', 'left');
        $this->db->join($subquery, 'stats.user_id = users.id', 'left');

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

    public function update_approval($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function get_recent_photos($tanggal_start = null, $tanggal_end = null, $rombel_id = null, $limit = null)
    {
        $this->db->select($this->table . '.id, ' . $this->table . '.foto_kegiatan, ' . $this->table . '.tanggal, tbl_siswa.nama, tbl_rombel.rombel_nama');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = ' . $this->table . '.user_id');
        $this->db->join('tbl_siswa', 'users.username = tbl_siswa.nim');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');

        $this->db->where('foto_kegiatan IS NOT NULL', null, false);
        $this->db->where('foto_kegiatan !=', '');

        if ($tanggal_start)
            $this->db->where('tanggal >=', $tanggal_start);
        if ($tanggal_end)
            $this->db->where('tanggal <=', $tanggal_end);
        
        if ($rombel_id && $rombel_id != 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }

        $this->db->order_by('tanggal', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result_array();
    }

    public function get_rekap_harian($rombel_id = null, $tanggal_start = null, $tanggal_end = null)
    {
        $this->db->select('tbl_siswa.nim, tbl_siswa.nama, users.id as user_id, tbl_rombel.rombel_nama');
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

        $this->db->select('user_id, tanggal, (kebiasaan_1 + kebiasaan_2 + kebiasaan_3 + kebiasaan_4 + kebiasaan_5 + kebiasaan_6 + kebiasaan_7) as total_centang');
        $this->db->from($this->table);
        $this->db->where_in('user_id', $student_ids);
        if ($tanggal_start) {
            $this->db->where('tanggal >=', $tanggal_start);
        }
        if ($tanggal_end) {
            $this->db->where('tanggal <=', $tanggal_end);
        }
        $entries_raw = $this->db->get()->result_array();

        $entries = [];
        foreach ($entries_raw as $e) {
            $entries[$e['user_id']][$e['tanggal']] = $e['total_centang'];
        }

        return [
            'students' => $students,
            'dates' => $dates,
            'entries' => $entries
        ];
    }

    public function bulk_approve_by_nims($nims, $data)
    {
        if (empty($nims))
            return false;

        $this->db->select('id');
        $this->db->where_in('username', $nims);
        $users = $this->db->get('users')->result_array();
        $user_ids = array_column($users, 'id');

        if (empty($user_ids))
            return false;

        $this->db->where_in('user_id', $user_ids);
        $this->db->where('is_approved', 0);
        return $this->db->update($this->table, $data);
    }

    public function delete_entry($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function get_participation_stats($rombel_id = null)
    {
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->where('tbl_siswa.status', '1');
        $this->db->where('tbl_tahunajaran.status', 'Aktif');
        if ($rombel_id && $rombel_id != 'all') {
            $this->db->where('tbl_siswa.rombel_id', $rombel_id);
        }
        $total_siswa = $this->db->count_all_results();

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
