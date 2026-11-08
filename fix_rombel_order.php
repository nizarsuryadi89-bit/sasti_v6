<?php
define('BASEPATH', true);
require 'application/config/database.php';
$conn = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$res = $conn->query("SELECT rombel_id, rombel_nama FROM tbl_rombel");
while ($row = $res->fetch_assoc()) {
    $id = $row['rombel_id'];
    $nama = trim($row['rombel_nama']);
    
    $base = 900;
    
    if (preg_match('/^(X|XI|XII)\b.*?\b(\d+)$/i', $nama, $matches)) {
        $prefix = strtoupper($matches[1]);
        $num = (int)$matches[2];
        
        if ($prefix == 'X') $base = 100;
        else if ($prefix == 'XI') $base = 200;
        else if ($prefix == 'XII') $base = 300;
        
        $dept_offset = 0;
        if (stripos($nama, 'MIPA') !== false || stripos($nama, 'IPA') !== false) {
            $dept_offset = 0;
        } else if (stripos($nama, 'IPS') !== false) {
            $dept_offset = 20;
        } else if (stripos($nama, 'BAHASA') !== false) {
            $dept_offset = 40;
        }
        
        $no_urut = $base + $dept_offset + $num;
    } else {
        $no_urut = 999;
    }
    
    $conn->query("UPDATE tbl_rombel SET no_urut = $no_urut WHERE rombel_id = $id");
    echo "Updated $nama to $no_urut\n";
}
echo "Done.\n";
