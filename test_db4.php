<?php
$mysqli = new mysqli("localhost", "root", "", "sasti_v5");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}
$tanggal = date('Y-m-d');
$jam = date('H:i:s');
$mysqli->query("INSERT INTO tbl_piket_siswa_absen (tanggal, nim, keterangan, guru_pencatat) VALUES ('$tanggal', '181910209', 'Sakit', '1')");
$mysqli->query("INSERT INTO absensi_siswa (nim, tanggal, jam, keterangan, alasan, foto) VALUES ('181910209', '$tanggal', '$jam', 'sakit', 'Input Jurnal Piket', 'piket.jpg')");

echo "Inserted test records for $tanggal.\n";
