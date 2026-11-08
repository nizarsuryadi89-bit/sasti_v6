<?php
$mysqli = new mysqli("localhost", "root", "", "sasti_v5");

// Check connection
if ($mysqli->connect_error) {
  die("Connection failed: " . $mysqli->connect_error);
}

$tables = ['tbl_jadwal', 'tbl_absensi_mapel', 'tbl_mapel', 'tbl_rombel'];
foreach($tables as $t) {
    echo "TABLE: $t\n";
    if($res = $mysqli->query("DESCRIBE $t")) {
        while($row = $res->fetch_assoc()) {
            echo " - {$row['Field']} ({$row['Type']})\n";
        }
    }
}
$mysqli->close();
