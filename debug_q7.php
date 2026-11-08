<?php
define('ENVIRONMENT', 'development');
require 'index.php';
$CI =& get_instance();
$kuis_id = 9; // based on the URL in screenshot
$soal = $CI->db->where('kuis_id', $kuis_id)->get('tbl_kuis_soal')->result();
if(isset($soal[6])) {
    echo json_encode($soal[6], JSON_PRETTY_PRINT);
} else {
    echo "Soal #7 not found.";
}
