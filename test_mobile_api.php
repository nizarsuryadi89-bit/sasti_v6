<?php
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['mapel_id'] = 9;
// Need to simulate codeigniter execution, but we can just require the API file? No, it's a CI controller.
// We can just write the logic.
$conn = new mysqli('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');
$username = '242510213';
$mapel_id = 9;
$siswa = $conn->query("SELECT * FROM tbl_siswa WHERE nim='$username'")->fetch_assoc();
$rombel_id = $siswa['rombel_id'];

$jadwals = $conn->query("SELECT id FROM tbl_jadwal WHERE mapel_id=$mapel_id AND rombel_id=$rombel_id")->fetch_all(MYSQLI_ASSOC);

if(empty($jadwals)) {
    echo "jadwals empty\n";
    exit;
}

$jadwal_ids = array_column($jadwals, 'id');
$ids_str = implode(',', $jadwal_ids);

$materi_list = $conn->query("SELECT * FROM tbl_materi WHERE jadwal_id IN ($ids_str) ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

echo "Total materi: " . count($materi_list) . "\n";
echo json_encode($materi_list);
