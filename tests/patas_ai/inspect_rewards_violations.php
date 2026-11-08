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

echo "=== CHECK tbl_reward_siswa RECORDS ===\n";
print_r(q($mysqli, "SELECT COUNT(*) as total_rewards, MIN(reward_tgl) as min_tgl, MAX(reward_tgl) as max_tgl FROM tbl_reward_siswa"));

echo "\n=== SAMPLE tbl_reward_siswa JOINED WITH tbl_siswa AND tbl_rombel ===\n";
$sql_reward = "
SELECT r.rombel_id, COUNT(rs.id) as total_reward
FROM tbl_reward_siswa rs
JOIN tbl_siswa s ON rs.nim = s.nim
JOIN tbl_rombel r ON s.rombel_id = r.rombel_id
WHERE s.status = '1'
GROUP BY r.rombel_id
LIMIT 5
";
print_r(q($mysqli, $sql_reward));

echo "\n=== CHECK ALL VIOLATIONS (tbl_pelanggaran_siswa) BY CLASS ===\n";
$sql_violation = "
SELECT r.rombel_id, COUNT(ps.id) as total_violation
FROM tbl_pelanggaran_siswa ps
JOIN tbl_siswa s ON ps.nim = s.nim
JOIN tbl_rombel r ON s.rombel_id = r.rombel_id
WHERE s.status = '1'
GROUP BY r.rombel_id
LIMIT 5
";
print_r(q($mysqli, $sql_violation));

$mysqli->close();

