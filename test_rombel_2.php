<?php
define('BASEPATH', true);
require 'application/config/database.php';
$conn = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

$res = $conn->query("SELECT tahun_id FROM tbl_tahunajaran WHERE status = 'aktif'");
$tahun_aktif = $res->fetch_assoc();
$tahun_id = $tahun_aktif['tahun_id'];

$res = $conn->query("SELECT rombel_nama, no_urut FROM tbl_rombel WHERE tahun_id = $tahun_id ORDER BY no_urut ASC");
while ($row = $res->fetch_assoc()) {
    echo $row['rombel_nama'] . " (" . $row['no_urut'] . ")\n";
}
