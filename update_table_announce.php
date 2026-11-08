<?php
$conn = new mysqli("localhost", "root", "", "sasti_v5");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE tbl_pengumuman ADD COLUMN tipe ENUM('keagamaan', 'akademik', 'kesiswa', 'sistem') DEFAULT 'akademik' AFTER isi";

if ($conn->query($sql) === TRUE) {
    echo "Column 'tipe' added successfully to tbl_pengumuman";
} else {
    echo "Error updating table: " . $conn->error;
}

$conn->close();
?>