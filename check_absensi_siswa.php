<?php
$conn = new mysqli('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("DESCRIBE absensi_siswa");
if($result) {
    while($row = $result->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Error: " . $conn->error;
}
