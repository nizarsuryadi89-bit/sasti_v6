<?php
define('BASEPATH', __DIR__ . '/system/');
define('APPPATH', __DIR__ . '/application/');
define('ENVIRONMENT', 'development');

require_once APPPATH . 'config/database.php';

$mysqli = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Simulate update
$query = "UPDATE tbl_kuis_hasil SET jawaban_json = '[]', status = 'selesai', skor = 100, waktu_selesai = '2026-08-05 12:00:00' WHERE id = 1";
if (!$mysqli->query($query)) {
    echo "Update error: " . $mysqli->error . "\n";
} else {
    echo "Update OK\n";
}
