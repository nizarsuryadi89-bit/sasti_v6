<?php
define('BASEPATH', '1');
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['REQUEST_METHOD'] = 'GET';
require 'index.php';
$CI =& get_instance();
$CI->load->model('Ppp_model');
$res = $CI->Ppp_model->get_absensi_by_nim('12345')->result_array();
echo "Success: " . count($res);
