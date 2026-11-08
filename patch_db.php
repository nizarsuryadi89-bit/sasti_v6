<?php
$conn = new mysqli('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE tbl_siswa ADD COLUMN nik VARCHAR(16) NULL AFTER nisn";
if ($conn->query($sql) === TRUE) {
    echo "Column nik added successfully";
} else {
    echo "Error adding column: " . $conn->error;
}

$conn->close();
?>
