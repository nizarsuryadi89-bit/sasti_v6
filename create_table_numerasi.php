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
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tbl_numerasi_hafalan (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nim VARCHAR(50) NOT NULL,
            perkalian INT NOT NULL,
            tuntas TINYINT(1) DEFAULT 0,
            tanggal DATE DEFAULT NULL,
            paraf_guru VARCHAR(100) DEFAULT NULL,
            keterangan VARCHAR(255) DEFAULT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_siswa_perkalian (nim, perkalian)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Table tbl_numerasi_hafalan created successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
