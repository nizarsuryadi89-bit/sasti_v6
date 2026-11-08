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

echo "=== DESCRIBE tbl_siswa ===\n";
print_r(q($mysqli, "DESCRIBE tbl_siswa"));

echo "\n=== DESCRIBE tbl_reward ===\n";
print_r(q($mysqli, "DESCRIBE tbl_reward"));

echo "\n=== DESCRIBE tbl_reward_siswa ===\n";
print_r(q($mysqli, "DESCRIBE tbl_reward_siswa"));

echo "\n=== DESCRIBE tbl_pelanggaran ===\n";
print_r(q($mysqli, "DESCRIBE tbl_pelanggaran"));

$mysqli->close();

