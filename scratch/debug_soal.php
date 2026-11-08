<?php
define('BASEPATH', true);
require_once 'index.php';
$CI =& get_instance();
$CI->load->database();

$nip = 'YOUR_NIP_HERE'; // I need to know the NIP
// Or just check all questions
$res = $CI->db->query("SELECT COUNT(*) as total FROM tbl_kuis_soal")->row();
echo "Total Soal: " . $res->total . "\n";

$res2 = $CI->db->query("SELECT s.id, j.mapel_id, j.guru_id FROM tbl_kuis_soal s 
                       JOIN tbl_kuis k ON s.kuis_id = k.id 
                       JOIN tbl_jadwal j ON k.jadwal_id = j.id")->result();
echo "Soal with Jadwal: " . count($res2) . "\n";
foreach($res2 as $r) {
    echo "ID: {$r->id} | Mapel: {$r->mapel_id} | Guru: {$r->guru_id}\n";
}
