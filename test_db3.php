<?php
$mysqli = new mysqli("localhost", "root", "", "sasti_v5");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}
$res = $mysqli->query("DESCRIBE tbl_siswa");
while ($row = $res->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
echo "--- Data ---\n";
$res = $mysqli->query("SELECT * FROM tbl_siswa LIMIT 3");
while ($row = $res->fetch_assoc()) {
    print_r($row);
}
