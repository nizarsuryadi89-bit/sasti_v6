<?php
$conn = new mysqli('localhost', 'root', '', 'sasti_v5');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$nim = '242510213';
$result = $conn->query("SELECT rombel_id FROM tbl_siswa WHERE nim = '$nim'");
if ($row = $result->fetch_assoc()) {
    $rombel_id = $row['rombel_id'];
    echo "Rombel ID for $nim: $rombel_id\n";
    
    $mapel_q = $conn->query("
        SELECT m.id, m.nama_mapel 
        FROM tbl_jadwal j 
        JOIN tbl_mapel m ON j.mapel_id = m.id 
        WHERE j.rombel_id = '$rombel_id' 
        GROUP BY m.id
    ");
    
    if ($mapel_q->num_rows > 0) {
        while($m = $mapel_q->fetch_assoc()) {
            echo "- " . $m['nama_mapel'] . "\n";
        }
    } else {
        echo "No mapel found for rombel_id $rombel_id in tbl_jadwal\n";
    }
} else {
    echo "Student not found\n";
}
?>
