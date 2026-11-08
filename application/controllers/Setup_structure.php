<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setup_structure extends CI_Controller
{
    public function index()
    {
        $this->load->dbforge();

        if (!$this->db->table_exists('tbl_nilai_mapel')) {
            $fields = [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ],
                'jadwal_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'siswa_nim' => [
                    'type' => 'VARCHAR',
                    'constraint' => '20',
                ],
                'uh1' => ['type' => 'INT', 'default' => 0],
                'uh2' => ['type' => 'INT', 'default' => 0],
                'uh3' => ['type' => 'INT', 'default' => 0],
                'uts' => ['type' => 'INT', 'default' => 0],
                'uas' => ['type' => 'INT', 'default' => 0],
                'tugas' => ['type' => 'INT', 'default' => 0],
            ];
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('tbl_nilai_mapel');
            echo "TABLE_CREATED";
        } else {
            echo "TABLE_EXISTS";
        }
    }
}
