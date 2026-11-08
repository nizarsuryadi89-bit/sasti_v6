<?php
$conn = new mysqli('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "ALTER TABLE tbl_piket_guru_absen ADD COLUMN rombel_id INT(11) NULL AFTER guru_id_absen, ADD COLUMN jam_ke VARCHAR(50) NULL AFTER rombel_id;";
if ($conn->query($sql) === TRUE) {
    echo "Table altered successfully\n";
} else {
    echo "Error altering table: " . $conn->error;
}
