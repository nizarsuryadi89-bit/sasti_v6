<?php
declare(strict_types=1);

define('BASEPATH', dirname(__DIR__, 2) . '/system/');
define('APPPATH', dirname(__DIR__, 2) . '/application/');
define('ENVIRONMENT', 'development');

require_once APPPATH . 'config/database.php';
$config = $db[$active_group];

$mysqli = new mysqli($config['hostname'], $config['username'], $config['password'], $config['database']);

function q($mysqli, $sql) {
    $res = $mysqli->query($sql);
    if (!$res) return ["error" => $mysqli->error];
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    return $rows;
}

echo "=== DESCRIBE tbl_absensi_mapel ===\n";
print_r(q($mysqli, "DESCRIBE tbl_absensi_mapel"));
echo "Sample tbl_absensi_mapel:\n";
print_r(q($mysqli, "SELECT COUNT(*) as cnt, MIN(tanggal) as min_tgl, MAX(tanggal) as max_tgl FROM tbl_absensi_mapel"));

echo "\n=== DESCRIBE tbl_absensi_ppp ===\n";
print_r(q($mysqli, "DESCRIBE tbl_absensi_ppp"));
echo "Sample tbl_absensi_ppp:\n";
print_r(q($mysqli, "SELECT COUNT(*) as cnt, MIN(tanggal) as min_tgl, MAX(tanggal) as max_tgl FROM tbl_absensi_ppp"));

echo "\n=== CHECK absensi_siswa DATE RANGE AND ACTIVITY ===\n";
print_r(q($mysqli, "SELECT COUNT(*) as cnt, MIN(tanggal) as min_tgl, MAX(tanggal) as max_tgl FROM absensi_siswa"));
print_r(q($mysqli, "SELECT COUNT(*) as cnt_today FROM absensi_siswa WHERE tanggal = CURDATE()"));

$mysqli->close();

