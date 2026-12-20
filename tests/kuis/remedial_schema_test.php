<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = getenv('KUIS_TEST_HOST') ?: 'localhost';
if (!in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
    fwrite(STDERR, "Test hanya diizinkan pada server lokal.\n");
    exit(1);
}
$socket = getenv('KUIS_TEST_SOCKET') ?: '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
$user = getenv('KUIS_TEST_USER') ?: 'root';
$password = getenv('KUIS_TEST_PASSWORD') ?: '';
$port = (int) (getenv('KUIS_TEST_PORT') ?: 3306);
$database = 'test_kuis_remedial_' . bin2hex(random_bytes(8));
$connection = null;
$created = false;

function verify(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
    echo "PASS: {$message}\n";
}

try {
    $connection = mysqli_init();
    $connection->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    $connection->real_connect($host, $user, $password, '', $port, $socket);
    $connection->set_charset('utf8mb4');
    $connection->query("CREATE DATABASE `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $created = true;
    $connection->select_db($database);
    $connection->query(
        "CREATE TABLE `tbl_kuis_hasil` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `kuis_id` int(11) NOT NULL,
            `siswa_nim` varchar(50) NOT NULL,
            `skor` decimal(5,2) DEFAULT 0.00,
            `jawaban_json` longtext DEFAULT NULL,
            `status` enum('proses','selesai') DEFAULT 'proses',
            `waktu_mulai` datetime DEFAULT NULL,
            `waktu_selesai` datetime DEFAULT NULL,
            `created_at` timestamp NULL DEFAULT current_timestamp(),
            `jumlah_pelanggaran` int(4) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    foreach ([
        '202612100001_kuis_hasil_arsip.sql',
        '202612100002_kuis_remedial.sql'
    ] as $migrationFile) {
        $migrationPath = dirname(__DIR__, 2) . '/application/migrations/sql/' . $migrationFile;
        $migration = file_get_contents($migrationPath);
        verify(is_string($migration) && $migration !== '', "{$migrationFile} can be read");
        $connection->multi_query($migration);
        do {
            $result = $connection->store_result();
            if ($result instanceof mysqli_result) {
                $result->free();
            }
            if (!$connection->more_results()) {
                break;
            }
            $connection->next_result();
        } while (true);
    }

    verify((int) $connection->query(
        "SELECT COUNT(*) FROM information_schema.TABLES
         WHERE TABLE_SCHEMA=DATABASE()
           AND TABLE_NAME IN ('tbl_kuis_hasil_arsip','tbl_kuis_remedial')"
    )->fetch_row()[0] === 2, 'Both remedial tables are created');
    verify((int) $connection->query(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='tbl_kuis_hasil_arsip'
           AND COLUMN_NAME IN ('jumlah_pelanggaran','jawaban_json')"
    )->fetch_row()[0] === 2, 'Archive table follows the current quiz result structure');

    $connection->query(
        "INSERT INTO tbl_kuis_hasil (kuis_id, siswa_nim, skor, status, jumlah_pelanggaran)
         VALUES (1, 'TEST001', 55.00, 'selesai', 2)"
    );
    $resultId = $connection->insert_id;
    $connection->begin_transaction();
    $connection->query(
        "INSERT INTO tbl_kuis_hasil_arsip
            (kuis_id, siswa_nim, skor, jawaban_json, status, waktu_mulai, waktu_selesai, created_at, jumlah_pelanggaran)
         SELECT kuis_id, siswa_nim, skor, jawaban_json, status, waktu_mulai, waktu_selesai, created_at, jumlah_pelanggaran
         FROM tbl_kuis_hasil WHERE id={$resultId}"
    );
    $connection->query("DELETE FROM tbl_kuis_hasil WHERE id={$resultId}");
    $connection->query(
        "INSERT INTO tbl_kuis_remedial (kuis_id, siswa_nim, waktu_selesai_remedial)
         VALUES (1, 'TEST001', '2026-12-11 12:00:00')"
    );
    $connection->commit();

    verify((int) $connection->query('SELECT COUNT(*) FROM tbl_kuis_hasil')->fetch_row()[0] === 0, 'Previous quiz result is removed');
    verify((int) $connection->query('SELECT COUNT(*) FROM tbl_kuis_hasil_arsip')->fetch_row()[0] === 1, 'Previous quiz result is archived');
    verify((int) $connection->query('SELECT COUNT(*) FROM tbl_kuis_remedial')->fetch_row()[0] === 1, 'Remedial deadline is saved');
} finally {
    if ($connection instanceof mysqli) {
        if ($created) {
            $connection->select_db('mysql');
            $connection->query("DROP DATABASE IF EXISTS `{$database}`");
        }
        $connection->close();
    }
}

echo "Remedial schema test completed; temporary database removed.\n";
