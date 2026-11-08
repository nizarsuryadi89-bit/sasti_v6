<?php
$mysqli = new mysqli("localhost", "root", "", "sasti_v5");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}
$res = $mysqli->query("DESCRIBE absensi_siswa");
while ($row = $res->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
echo "\n--- Data ---\n";
$res = $mysqli->query("SELECT * FROM absensi_siswa ORDER BY id DESC LIMIT 5");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo $mysqli->error;
}
