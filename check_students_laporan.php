<?php
$conn = mysqli_connect('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT s.nim, s.nama, s.status, r.rombel_nama FROM tbl_siswa s JOIN tbl_rombel r ON s.rombel_id = r.rombel_id WHERE s.nama LIKE '%ANGGITA RAMADANI%'";
$res = mysqli_query($conn, $query);

if (!$res) {
    echo "Error: " . mysqli_error($conn) . "\n";
} else {
    while($row = mysqli_fetch_assoc($res)) {
        print_r($row);
    }
}
