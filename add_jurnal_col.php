<?php
$host = '145.223.108.230';
$db   = 'u734553104_sasti25';
$user = 'u734553104_sasti25';
$pass = '@Nizar152489';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$pdo = new PDO($dsn, $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    $pdo->exec("ALTER TABLE tbl_kokurikuler_nilai ADD COLUMN jurnal_mingguan TEXT NULL AFTER tahun_id");
    echo "Column added successfully.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column already exists.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
