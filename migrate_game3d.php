<?php
/**
 * Script Migrasi Database Modul Simulasi Pembelajaran Game 3D (EduQuest 3D) - SASTI v6
 * Aman dijalankan berulang kali (menggunakan CREATE TABLE IF NOT EXISTS).
 * Dapat dijalankan via CLI: php migrate_game3d.php
 */

if (php_sapi_name() !== 'cli' && !defined('BASEPATH')) {
    http_response_code(403);
    exit('Forbidden: jalankan melalui CLI atau otomatis melalui aplikasi.');
}

// Load konfigurasi DB CodeIgniter secara aman
if (!defined('BASEPATH')) {
    define('BASEPATH', __DIR__ . '/system/');
    $db = [];
    require __DIR__ . '/application/config/database.php';
    $cfg = $db['default'];

    $mysqli = @new mysqli($cfg['hostname'], $cfg['username'], $cfg['password'], $cfg['database']);
    if ($mysqli->connect_error) {
        fwrite(STDERR, "Gagal koneksi database: " . $mysqli->connect_error . PHP_EOL);
        exit(1);
    }
    $mysqli->set_charset('utf8mb4');

    $queries = get_game3d_schema_queries();
    foreach ($queries as $name => $sql) {
        if ($mysqli->query($sql)) {
            echo "[OK] Tabel {$name} siap.\n";
        } else {
            fwrite(STDERR, "[ERROR] Gagal membuat tabel {$name}: " . $mysqli->error . "\n");
            exit(1);
        }
    }
    // Pastikan kolom mode_game tersedia jika tabel sudah dibuat sebelumnya
    $colCheck = $mysqli->query("SHOW COLUMNS FROM `tbl_game3d_misi` LIKE 'mode_game'");
    if ($colCheck && $colCheck->num_rows === 0) {
        $mysqli->query("ALTER TABLE `tbl_game3d_misi` ADD COLUMN `mode_game` VARCHAR(30) NOT NULL DEFAULT 'diorama' AFTER `tema_dunia`");
        echo "[OK] Kolom mode_game ditambahkan ke tbl_game3d_misi.\n";
    }
    echo "Migrasi modul Simulasi Pembelajaran 3D selesai.\n";
    $mysqli->close();
}

function get_game3d_schema_queries()
{
    return [
        'tbl_game3d_misi' => "
            CREATE TABLE IF NOT EXISTS `tbl_game3d_misi` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `kode_misi` VARCHAR(20) NOT NULL,
                `judul` VARCHAR(200) NOT NULL,
                `deskripsi` TEXT NULL,
                `tema_dunia` VARCHAR(40) NOT NULL DEFAULT 'kampus',
                `mode_game` VARCHAR(30) NOT NULL DEFAULT 'diorama',
                `jadwal_id` INT(11) NULL DEFAULT NULL,
                `mapel_id` INT(11) NULL DEFAULT NULL,
                `rombel_id` INT(11) NULL DEFAULT NULL,
                `guru_id` INT(11) NULL DEFAULT NULL,
                `guru_nama` VARCHAR(150) NULL DEFAULT NULL,
                `kkm` INT(11) NOT NULL DEFAULT 75,
                `target_slot_nilai` VARCHAR(20) NOT NULL DEFAULT 'tugas1',
                `waktu_menit` INT(11) NOT NULL DEFAULT 30,
                `max_percobaan` INT(11) NOT NULL DEFAULT 3,
                `urutan_ketat` TINYINT(1) NOT NULL DEFAULT 0,
                `status` ENUM('draft','aktif','selesai') NOT NULL DEFAULT 'aktif',
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_kode_misi` (`kode_misi`),
                KEY `idx_guru` (`guru_id`),
                KEY `idx_jadwal` (`jadwal_id`),
                KEY `idx_rombel_status` (`rombel_id`, `status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ",
        'tbl_game3d_pos' => "
            CREATE TABLE IF NOT EXISTS `tbl_game3d_pos` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `misi_id` INT(11) NOT NULL,
                `urutan` INT(11) NOT NULL DEFAULT 1,
                `judul_target` VARCHAR(200) NOT NULL,
                `kompetensi` VARCHAR(255) NULL DEFAULT NULL,
                `tipe_tantangan` ENUM('pilihan_ganda','isian_singkat','eksplorasi_materi','studi_kasus') NOT NULL DEFAULT 'pilihan_ganda',
                `materi_ringkas` TEXT NULL,
                `pertanyaan` TEXT NULL,
                `opsi_a` VARCHAR(255) NULL DEFAULT NULL,
                `opsi_b` VARCHAR(255) NULL DEFAULT NULL,
                `opsi_c` VARCHAR(255) NULL DEFAULT NULL,
                `opsi_d` VARCHAR(255) NULL DEFAULT NULL,
                `jawaban_benar` VARCHAR(255) NULL DEFAULT NULL,
                `pembahasan` TEXT NULL,
                `bobot_skor` INT(11) NOT NULL DEFAULT 25,
                `pos_x` FLOAT NOT NULL DEFAULT 0,
                `pos_z` FLOAT NOT NULL DEFAULT 0,
                `warna_marker` VARCHAR(20) NOT NULL DEFAULT '#3b82f6',
                `ikon_objek` VARCHAR(30) NOT NULL DEFAULT 'kristal',
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_misi_urutan` (`misi_id`, `urutan`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ",
        'tbl_game3d_sesi' => "
            CREATE TABLE IF NOT EXISTS `tbl_game3d_sesi` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `misi_id` INT(11) NOT NULL,
                `siswa_nim` VARCHAR(50) NOT NULL,
                `siswa_nama` VARCHAR(150) NULL DEFAULT NULL,
                `rombel_id` INT(11) NULL DEFAULT NULL,
                `rombel_nama` VARCHAR(100) NULL DEFAULT NULL,
                `percobaan_ke` INT(11) NOT NULL DEFAULT 1,
                `target_selesai` INT(11) NOT NULL DEFAULT 0,
                `total_target` INT(11) NOT NULL DEFAULT 0,
                `skor_otomatis` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
                `nilai_guru` DECIMAL(5,2) NULL DEFAULT NULL,
                `nilai_akhir` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
                `catatan_guru` TEXT NULL,
                `status` ENUM('berjalan','selesai') NOT NULL DEFAULT 'berjalan',
                `waktu_mulai` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `waktu_selesai` DATETIME NULL DEFAULT NULL,
                `durasi_detik` INT(11) NOT NULL DEFAULT 0,
                `synced_to_nilai` TINYINT(1) NOT NULL DEFAULT 0,
                `synced_at` DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_misi_siswa` (`misi_id`, `siswa_nim`),
                KEY `idx_siswa` (`siswa_nim`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ",
        'tbl_game3d_jawaban' => "
            CREATE TABLE IF NOT EXISTS `tbl_game3d_jawaban` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `sesi_id` INT(11) NOT NULL,
                `misi_id` INT(11) NOT NULL,
                `pos_id` INT(11) NOT NULL,
                `siswa_nim` VARCHAR(50) NOT NULL,
                `jawaban_siswa` TEXT NULL,
                `is_benar` TINYINT(1) NOT NULL DEFAULT 0,
                `skor_diperoleh` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
                `skor_maks` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
                `waktu_jawab` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_sesi_pos` (`sesi_id`, `pos_id`),
                KEY `idx_misi_pos` (`misi_id`, `pos_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ",
    ];
}
