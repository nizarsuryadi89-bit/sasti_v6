<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setup_nilai_check extends CI_Controller
{
    public function index()
    {
        if ($this->db->table_exists('tbl_nilai_mapel')) {
            echo "TABLE_EXISTS";
        } else {
            echo "TABLE_NOT_FOUND";
        }
    }
}
