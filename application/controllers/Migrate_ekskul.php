<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate_ekskul extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function index() {
        $sqls = [
            "CREATE TABLE IF NOT EXISTS `tbl_sesi_ekskul` (
              `sesi_id` int(11) NOT NULL AUTO_INCREMENT,
              `ekskul_id` int(11) NOT NULL,
              `token` varchar(64) NOT NULL,
              `dibuka_oleh` int(11) NOT NULL,
              `waktu_buka` datetime NOT NULL,
              `waktu_tutup` datetime NOT NULL,
              `status` enum('aktif','tutup') NOT NULL DEFAULT 'aktif',
              PRIMARY KEY (`sesi_id`),
              UNIQUE KEY `token` (`token`),
              KEY `ekskul_status` (`ekskul_id`,`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Sesi QR Absensi Ekskul'",
            
            "ALTER TABLE `tbl_absen_ekskul` ADD COLUMN IF NOT EXISTS `sesi_id` int(11) NULL AFTER `ekskul_id`",
            "ALTER TABLE `tbl_absen_ekskul` ADD COLUMN IF NOT EXISTS `metode` varchar(20) NOT NULL DEFAULT 'manual' AFTER `status`",
            "ALTER TABLE `tbl_absen_ekskul` ADD COLUMN IF NOT EXISTS `ip_address` varchar(45) NULL AFTER `metode`"
        ];

        foreach ($sqls as $sql) {
            if ($this->db->query($sql)) {
                echo "Success: " . substr($sql, 0, 50) . "...<br>\n";
            } else {
                echo "Error: " . $this->db->error()['message'] . "<br>\n";
            }
        }
        echo "Migration completed.";
    }
}
