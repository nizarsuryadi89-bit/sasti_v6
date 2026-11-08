<?php
$mysqli = new mysqli("localhost", "root", "", "sasti_v5");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

echo "--- tbl_piket_siswa_absen Data ---\n";
$res = $mysqli->query("SELECT * FROM tbl_piket_siswa_absen ORDER BY id DESC LIMIT 5");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo $mysqli->error;
}
