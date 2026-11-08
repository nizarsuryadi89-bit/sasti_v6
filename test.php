<?php
define('BASEPATH', 1);
require 'application/config/database.php';
$conn = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);
$res = $conn->query("SELECT guru_nip, guru_namalengkap, guru_mapel, kepegawaian_id FROM tbl_guru WHERE guru_mapel LIKE '%Kepala Sekolah%'");
while($row = $res->fetch_assoc()) { print_r($row); }
