<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perpus_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->ensure_table_exists();
    }

    private function ensure_table_exists()
    {
        if (!$this->db->table_exists('perpus_kunjungan')) {
            $this->load->dbforge();
            $fields = array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'nim' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '20',
                ),
                'rfid' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '50',
                    'null' => TRUE,
                ),
                'tanggal' => array(
                    'type' => 'DATE',
                ),
                'jam_masuk' => array(
                    'type' => 'TIME',
                ),
                'jam_keluar' => array(
                    'type' => 'TIME',
                    'null' => TRUE,
                ),
                'status' => array(
                    'type' => 'ENUM',
                    'constraint' => ['berkunjung', 'selesai'],
                    'default' => 'berkunjung',
                ),
                'tujuan' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '100',
                    'null' => TRUE,
                ),
                'created_at datetime default current_timestamp',
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('nim');
            $this->dbforge->create_table('perpus_kunjungan');
        } else {
            if (!$this->db->field_exists('tujuan', 'perpus_kunjungan')) {
                $this->load->dbforge();
                $this->dbforge->add_column('perpus_kunjungan', [
                    'tujuan' => [
                        'type' => 'VARCHAR',
                        'constraint' => '100',
                        'null' => TRUE,
                    ]
                ]);
            }
        }
    }

    public function check_rfid($rfid)
    {
        $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->group_start();
        $this->db->where('tbl_siswa.rfid', $rfid);
        $this->db->or_where('tbl_siswa.nim', $rfid);
        $this->db->group_end();
        $this->db->where('tbl_siswa.status', '1');
        return $this->db->get()->row_array();
    }

    public function get_active_visit($nim)
    {
        $this->db->where('nim', $nim);
        $this->db->where('tanggal', date('Y-m-d'));
        $this->db->where('status', 'berkunjung');
        return $this->db->get('perpus_kunjungan')->row_array();
    }

    public function check_in($data)
    {
        return $this->db->insert('perpus_kunjungan', $data);
    }

    public function check_out($id)
    {
        $this->db->where('id', $id);
        return $this->db->update('perpus_kunjungan', [
            'jam_keluar' => date('H:i:s'),
            'status' => 'selesai'
        ]);
    }

    public function get_recent_visits($limit = 10)
    {
        $this->db->select('pk.*, s.nama, r.rombel_nama');
        $this->db->from('perpus_kunjungan pk');
        $this->db->join('tbl_siswa s', 'pk.nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        $this->db->where('pk.tanggal', date('Y-m-d'));
        $this->db->order_by('pk.jam_masuk', 'DESC'); // Show latest entries first
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_daily_stats()
    {
        $date = date('Y-m-d');

        $total = $this->db->where('tanggal', $date)->count_all_results('perpus_kunjungan');

        $active = $this->db->where('tanggal', $date)
            ->where('status', 'berkunjung')
            ->count_all_results('perpus_kunjungan');

        $finished = $this->db->where('tanggal', $date)
            ->where('status', 'selesai')
            ->count_all_results('perpus_kunjungan');

        return [
            'total' => $total,
            'active' => $active,
            'finished' => $finished
        ];
    }
    public function get_top_visitors($limit = 5)
    {
        $this->db->select('pk.nim, s.nama, s.foto, r.rombel_nama, COUNT(DISTINCT pk.tanggal) as total_visits');
        $this->db->from('perpus_kunjungan pk');
        $this->db->join('tbl_siswa s', 'pk.nim = s.nim', 'left');
        $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
        // Hanya menghitung kunjungan unik per hari dalam bulan ini
        $this->db->where('MONTH(pk.tanggal)', date('m'));
        $this->db->where('YEAR(pk.tanggal)', date('Y'));
        $this->db->group_by('pk.nim');
        $this->db->order_by('total_visits', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
}
