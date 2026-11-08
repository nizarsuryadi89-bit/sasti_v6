<?php
define('BASEPATH', __DIR__ . '/system/');
require 'application/config/database.php';

$mysqli = new mysqli($db['default']['hostname'], $db['default']['username'], $db['default']['password'], $db['default']['database']);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// 1. Create table if not exists
$q1 = "CREATE TABLE IF NOT EXISTS `tbl_numerasi_hafalan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(50) NOT NULL,
  `perkalian` int(11) NOT NULL,
  `tuntas` int(11) DEFAULT 0,
  `status_lancar` varchar(10) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `paraf_guru` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (!$mysqli->query($q1)) echo "Error q1: " . $mysqli->error . "\n";

// 2. Add column if it doesn't exist (using a workaround for ADD COLUMN IF NOT EXISTS since MySQL 5.7 doesn't support it directly)
$q2 = "SHOW COLUMNS FROM `tbl_numerasi_hafalan` LIKE 'status_lancar'";
$res = $mysqli->query($q2);
if ($res->num_rows == 0) {
    $mysqli->query("ALTER TABLE `tbl_numerasi_hafalan` ADD COLUMN `status_lancar` varchar(10) DEFAULT NULL");
}

// 3. Create catatan table
$q3 = "CREATE TABLE IF NOT EXISTS `tbl_numerasi_catatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(50) NOT NULL,
  `catatan` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_nim` (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (!$mysqli->query($q3)) echo "Error q3: " . $mysqli->error . "\n";

echo "Remote database patched successfully!\n";
