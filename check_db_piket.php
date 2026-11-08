<?php
$conn = new mysqli('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');
$res = $conn->query("SHOW COLUMNS FROM tbl_piket_guru_absen");
while ($row = $res->fetch_assoc()) echo $row['Field'] . ", ";
echo "\n";
$res = $conn->query("SHOW COLUMNS FROM tbl_piket_siswa_absen");
while ($row = $res->fetch_assoc()) echo $row['Field'] . ", ";
echo "\n";
$res = $conn->query("SHOW COLUMNS FROM tbl_pelanggaran_siswa");
while ($row = $res->fetch_assoc()) echo $row['Field'] . ", ";
echo "\n";
