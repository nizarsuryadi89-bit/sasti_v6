<?php
define('BASEPATH', __DIR__ . '/system/');
define('APPPATH', __DIR__ . '/application/');
define('ENVIRONMENT', 'development');

require_once APPPATH . 'config/database.php';

$mysqli = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Simulate insert
$query = "INSERT INTO tbl_kuis_hasil (kuis_id, siswa_nim, jawaban_json, status, skor, waktu_mulai, waktu_selesai) VALUES (1, 'siswa01', '[]', 'selesai', 100.00, '2026-08-05 12:00:00', '2026-08-05 12:30:00')";
if (!$mysqli->query($query)) {
    echo "Insert error: " . $mysqli->error . "\n";
} else {
    echo "Insert OK\n";
}
