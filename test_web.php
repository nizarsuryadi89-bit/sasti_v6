<?php
$conn = new mysqli('localhost', 'root', '', 'sasti_v5');
// Mimic Home.php dashboard for siswa NIM 242510213
$nim = '242510213';
$siswa = $conn->query("SELECT * FROM tbl_siswa WHERE nim='$nim'")->fetch_assoc();
$rombel_id = $siswa['rombel_id'];
$jadwal_result = $conn->query("SELECT j.id as jadwal_id, m.nama_mapel FROM tbl_jadwal j JOIN tbl_mapel m ON j.mapel_id = m.id WHERE j.rombel_id = '$rombel_id'")->fetch_all(MYSQLI_ASSOC);
echo "Jadwals for this rombel:\n";
foreach($jadwal_result as $row) {
    echo "jadwal_id: " . $row['jadwal_id'] . ", mapel: " . $row['nama_mapel'] . "\n";
}
