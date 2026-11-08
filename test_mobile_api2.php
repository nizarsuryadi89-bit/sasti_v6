<?php
$conn = new mysqli('145.223.108.230', 'u734553104_sasti25', '@Nizar152489', 'u734553104_sasti25');
$res = $conn->query("SHOW TABLES LIKE 'tbl_materi_selesai'");
if ($res->num_rows > 0) {
    echo "tbl_materi_selesai exists\n";
} else {
    echo "tbl_materi_selesai DOES NOT EXIST\n";
}
