<?php
declare(strict_types=1);

define('BASEPATH', dirname(__DIR__, 2) . '/system/');
define('APPPATH', dirname(__DIR__, 2) . '/application/');

require_once APPPATH . 'config/database.php';
$config = $db[$active_group];

$mysqli = new mysqli(
    $config['hostname'],
    $config['username'],
    $config['password'],
    $config['database'],
    (int)($config['port'] ?? 3306)
);

function q($mysqli, $sql) {
    $res = $mysqli->query($sql);
    if (!$res) return null;
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    return $rows;
}

echo "=== TABLES MATCHING absensi, pelanggaran, prestasi, reward, nilai, orangtua, ortu ===\n";
$tables = q($mysqli, "SHOW TABLES WHERE `Tables_in_{$config['database']}` REGEXP 'absensi|presensi|pelanggaran|prestasi|reward|nilai|kuis|ujian|orangtua|ortu|walimurid'");
foreach ($tables as $t) {
    echo array_values($t)[0] . "\n";
}

echo "\n=== DESCRIBE absensi_siswa ===\n";
print_r(q($mysqli, "DESCRIBE absensi_siswa"));

echo "\n=== DESCRIBE tbl_pelanggaran_siswa ===\n";
print_r(q($mysqli, "DESCRIBE tbl_pelanggaran_siswa"));

echo "\n=== DESCRIBE tbl_master_pelanggaran (sample) ===\n";
print_r(q($mysqli, "SELECT * FROM tbl_master_pelanggaran LIMIT 5"));

echo "\n=== DESCRIBE tbl_prestasi_siswa ===\n";
print_r(q($mysqli, "DESCRIBE tbl_prestasi_siswa"));

echo "\n=== DESCRIBE tbl_master_prestasi (or similar) ===\n";
print_r(q($mysqli, "SHOW TABLES LIKE '%prestasi%'"));

echo "\n=== PARENT RELATIONS ===\n";
print_r(q($mysqli, "SHOW TABLES LIKE '%ortu%'"));
print_r(q($mysqli, "SHOW TABLES LIKE '%orangtua%'"));
print_r(q($mysqli, "SHOW TABLES LIKE '%wali%'"));

$mysqli->close();

