<?php
$conn = new mysqli('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SHOW TABLES LIKE '%absen%'");
if($result) {
    while($row = $result->fetch_row()) {
        echo $row[0] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}
