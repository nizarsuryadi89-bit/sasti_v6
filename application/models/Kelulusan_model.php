<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelulusan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->ensure_table_exists();
    }

    private function ensure_table_exists() {
        $this->load->dbforge();
        
        // Update column if exists to add new ENUM values
        if ($this->db->table_exists('tbl_kelulusan')) {
            $this->dbforge->modify_column('tbl_kelulusan', [
                'status' => [
                    'name' => 'status',
                    'type' => 'ENUM',
                    'constraint' => ['LULUS', 'TIDAK LULUS', 'DITANGGUHKAN'],
                    'default' => 'LULUS'
                ]
            ]);
        }

        if (!$this->db->table_exists('tbl_kelulusan')) {
            $fields = [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'nim' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => FALSE
                ],
                'status' => [
                    'type' => 'ENUM',
                    'constraint' => ['LULUS', 'TIDAK LULUS', 'DITANGGUHKAN'],
                    'default' => 'LULUS'
                ],
                'pesan' => [
                    'type' => 'TEXT',
                    'null' => TRUE
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => TRUE
                ]
            ];
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('nim');
            $this->dbforge->create_table('tbl_kelulusan');
        }
    }

    public function get_status($nim) {
        return $this->db->get_where('tbl_kelulusan', ['nim' => $nim])->row();
    }

    public function get_all_data() {
        $this->db->select('tbl_kelulusan.*, tbl_siswa.nama, tbl_rombel.rombel_nama');
        $this->db->from('tbl_kelulusan');
        $this->db->join('tbl_siswa', 'tbl_kelulusan.nim = tbl_siswa.nim');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id');
        $this->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
        $this->db->like('tbl_rombel.rombel_nama', 'XII', 'after');
        $this->db->where('tbl_siswa.status', '1');
        $this->db->where('tbl_tahunajaran.status', 'Aktif');
        return $this->db->get()->result();
    }

    public function upsert_status($data) {
        $check = $this->db->get_where('tbl_kelulusan', ['nim' => $data['nim']])->row();
        if ($check) {
            $this->db->where('nim', $data['nim']);
            return $this->db->update('tbl_kelulusan', $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert('tbl_kelulusan', $data);
        }
    }

    public function delete_all() {
        return $this->db->empty_table('tbl_kelulusan');
    }

    public function is_open() {
        $sekolah = $this->db->get('tbl_sekolah')->row();
        if (!$sekolah || empty($sekolah->kelulusan_buka)) {
            return false;
        }
        
        $now = new DateTime();
        $opening = new DateTime($sekolah->kelulusan_buka);
        
        return $now >= $opening;
    }

    public function get_opening_time() {
        $sekolah = $this->db->get('tbl_sekolah')->row();
        return $sekolah ? $sekolah->kelulusan_buka : null;
    }

    public function get_login_stats_today() {
        $today = date('Y-m-d');
        $start_time = $today . ' 18:00:00';
        
        $this->db->where('level', 'siswa');
        $this->db->where('last_login >=', $start_time);
        return $this->db->count_all_results('users');
    }
}
