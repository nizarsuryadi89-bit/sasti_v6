<?php
define('BASEPATH', '');
require_once 'application/config/database.php';
$db = $db['default'];
$mysqli = new mysqli($db['hostname'], $db['username'], $db['password'], $db['database']);
if ($mysqli->connect_error) die('Connect Error');

function get_columns($mysqli, $table) {
    $res = $mysqli->query("DESCRIBE $table");
    if (!$res) return "Table $table not found.\n";
    $cols = [];
    while ($row = $res->fetch_assoc()) $cols[] = $row['Field'];
    return "$table: " . implode(", ", $cols) . "\n";
}

echo get_columns($mysqli, 'tbl_reward_siswa');
echo get_columns($mysqli, 'tbl_pelanggaran_siswa');
echo get_columns($mysqli, 'tbl_izin_siswa'); // Not sure if this is the exact table name
echo get_columns($mysqli, 'tbl_pengajuan_izin'); // Another guess
?>
