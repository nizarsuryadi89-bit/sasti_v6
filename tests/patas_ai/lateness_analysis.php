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

echo "=== COUNT tbl_pelanggaran_siswa WITH LATENESS (53, 111, 112) ===\n";
print_r(q($mysqli, "SELECT COUNT(*) as total_late_pelanggaran, MIN(pelanggaran_tgl) as min_tgl, MAX(pelanggaran_tgl) as max_tgl FROM tbl_pelanggaran_siswa WHERE pelanggaran_id IN (53, 111, 112)"));

echo "\n=== COUNT absensi_siswa WITH KESIANGAN ===\n";
print_r(q($mysqli, "SELECT COUNT(*) as total_kesiangan_absensi, MIN(tanggal) as min_tgl, MAX(tanggal) as max_tgl FROM absensi_siswa WHERE keterangan = 'kesiangan'"));

echo "\n=== ALL DISTINCT KETERANGAN IN absensi_siswa ===\n";
print_r(q($mysqli, "SELECT keterangan, COUNT(*) as cnt FROM absensi_siswa GROUP BY keterangan"));

echo "\n=== OVERLAP CHECK (SAME NIM AND SAME DATE) ===\n";
$sql_overlap = "
SELECT 
    p.nim, 
    p.pelanggaran_tgl as tgl, 
    p.pelanggaran_id, 
    a.keterangan as absensi_ket, 
    a.jam as absensi_jam
FROM tbl_pelanggaran_siswa p
JOIN absensi_siswa a ON p.nim = a.nim AND p.pelanggaran_tgl = a.tanggal
WHERE p.pelanggaran_id IN (53, 111, 112) AND a.keterangan = 'kesiangan'
LIMIT 10
";
print_r(q($mysqli, $sql_overlap));

echo "\n=== OVERLAP COUNT ===\n";
$sql_overlap_cnt = "
SELECT COUNT(*) as overlap_count
FROM tbl_pelanggaran_siswa p
JOIN absensi_siswa a ON p.nim = a.nim AND p.pelanggaran_tgl = a.tanggal
WHERE p.pelanggaran_id IN (53, 111, 112) AND a.keterangan = 'kesiangan'
";
print_r(q($mysqli, $sql_overlap_cnt));

echo "\n=== PELANGGARAN LATENESS BUT NO KESIANGAN IN ABSENSI ===\n";
$sql_only_p = "
SELECT COUNT(*) as only_pelanggaran
FROM tbl_pelanggaran_siswa p
LEFT JOIN absensi_siswa a ON p.nim = a.nim AND p.pelanggaran_tgl = a.tanggal AND a.keterangan = 'kesiangan'
WHERE p.pelanggaran_id IN (53, 111, 112) AND a.id IS NULL
";
print_r(q($mysqli, $sql_only_p));

echo "\n=== KESIANGAN IN ABSENSI BUT NO PELANGGARAN ===\n";
$sql_only_a = "
SELECT COUNT(*) as only_absensi
FROM absensi_siswa a
LEFT JOIN tbl_pelanggaran_siswa p ON a.nim = p.nim AND a.tanggal = p.pelanggaran_tgl AND p.pelanggaran_id IN (53, 111, 112)
WHERE a.keterangan = 'kesiangan' AND p.id IS NULL
";
print_r(q($mysqli, $sql_only_a));

echo "\n=== CHECK IF absensi_siswa HAS REFERENCE TO pelanggaran_id OR VICE VERSA ===\n";
print_r(q($mysqli, "SHOW COLUMNS FROM absensi_siswa LIKE '%pelanggaran%'"));
print_r(q($mysqli, "SHOW COLUMNS FROM tbl_pelanggaran_siswa LIKE '%absensi%'"));

$mysqli->close();

