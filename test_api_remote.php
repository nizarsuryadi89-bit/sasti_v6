<?php
$conn = new mysqli('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$nim = '242510213';
$mapel_id = 9;
$siswa = $conn->query("SELECT * FROM tbl_siswa WHERE nim='$nim'")->fetch_assoc();
echo "Rombel: " . $siswa['rombel_id'] . "\n";
$jadwals = $conn->query("SELECT id FROM tbl_jadwal WHERE rombel_id={$siswa['rombel_id']} AND mapel_id=$mapel_id")->fetch_all(MYSQLI_ASSOC);
if(!empty($jadwals)) {
    $jadwal_ids = array_column($jadwals, 'id');
    $ids = implode(',', $jadwal_ids);
    echo "Jadwal IDs: $ids\n";
    $materis = $conn->query("SELECT id, judul FROM tbl_materi WHERE jadwal_id IN ($ids)")->fetch_all(MYSQLI_ASSOC);
    echo "Materis: " . count($materis) . "\n";
    foreach($materis as $m) {
        echo "- " . $m['judul'] . "\n";
    }
}
