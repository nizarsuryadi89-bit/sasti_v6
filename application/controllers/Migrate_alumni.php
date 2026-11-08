<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate_alumni extends CI_Controller {

    public function index() {
        if ($this->session->userdata('level') != 'administrator') {
            die('Unauthorized');
        }

        $this->load->dbforge();

        $fields = array(
            'status_alumni' => array(
                'type' => 'ENUM("kuliah", "kerja", "wirausaha", "mencari_kerja", "lainnya")',
                'default' => 'mencari_kerja',
                'null' => TRUE,
                'after' => 'is_alumni'
            ),
            'detail_alumni' => array(
                'type' => 'TEXT',
                'null' => TRUE,
                'after' => 'status_alumni'
            )
        );

        // Check if columns exist
        if (!$this->db->field_exists('status_alumni', 'tbl_siswa')) {
            $this->dbforge->add_column('tbl_siswa', $fields);
            echo "Kolom status_alumni dan detail_alumni berhasil ditambahkan.<br>";
        } else {
            echo "Kolom sudah ada.<br>";
        }
        
        // Ensure is_alumni column exists just in case
        if (!$this->db->field_exists('is_alumni', 'tbl_siswa')) {
             $this->dbforge->add_column('tbl_siswa', ['is_alumni' => ['type' => 'INT', 'default' => 0]]);
             echo "Kolom is_alumni ditambahkan.<br>";
        }
    }
}
