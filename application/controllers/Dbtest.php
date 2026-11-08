<?php
class Dbtest extends CI_Controller {
    public function __construct() { parent::__construct(); $this->load->database(); }
    public function index() {
        $q = $this->db->query("SELECT * FROM tbl_pelanggaran_siswa LIMIT 1");
        print_r($q->result_array());
    }
}
