<?php
$conn = new mysqli('localhost', 'root', '', 'sasti_v5');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$nim = '242510213';
$result = $conn->query("SELECT rombel_id FROM tbl_siswa WHERE nim = '$nim'");
if ($row = $result->fetch_assoc()) {
    $rombel_id = $row['rombel_id'];
    
    $mapel_q = $conn->query("
        SELECT m.id, m.nama_mapel, GROUP_CONCAT(j.id) as jadwal_ids
        FROM tbl_jadwal j 
        JOIN tbl_mapel m ON j.mapel_id = m.id 
        WHERE j.rombel_id = '$rombel_id' 
        GROUP BY m.id, m.nama_mapel
    ");
    
    while($m = $mapel_q->fetch_assoc()) {
        $j_ids = $m['jadwal_ids'];
        
        $m_res = $conn->query("SELECT COUNT(id) as total FROM tbl_materi WHERE jadwal_id IN ($j_ids) AND id NOT IN (SELECT materi_id FROM tbl_materi_selesai WHERE siswa_nim = '$nim')");
        $materi_c = $m_res->fetch_assoc()['total'];
        
        $k_res = $conn->query("SELECT COUNT(id) as total FROM tbl_kuis WHERE jadwal_id IN ($j_ids) AND id NOT IN (SELECT kuis_id FROM tbl_kuis_hasil WHERE siswa_nim = '$nim' AND status = 'selesai')");
        $kuis_c = $k_res->fetch_assoc()['total'];
        
        echo "- " . $m['nama_mapel'] . " | Materi: $materi_c | Kuis: $kuis_c\n";
    }
}
?>
