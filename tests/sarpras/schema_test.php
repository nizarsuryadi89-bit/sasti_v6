<?php
/**
 * Integration test SQL Sarpras pada database sementara lokal.
 * Tidak memuat CodeIgniter atau konfigurasi database aplikasi.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = getenv('SARPRAS_TEST_HOST') ?: 'localhost';
if (!in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
    fwrite(STDERR, "Test hanya diizinkan pada server lokal.\n");
    exit(1);
}
$socket = getenv('SARPRAS_TEST_SOCKET') ?: '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
$user = getenv('SARPRAS_TEST_USER') ?: 'root';
$password = getenv('SARPRAS_TEST_PASSWORD') ?: '';
$port = (int) (getenv('SARPRAS_TEST_PORT') ?: 3306);
$database = 'test_sarpras_' . bin2hex(random_bytes(8));
$connection = null;
$created = false;
$checks = 0;
$exitCode = 0;

function verify($condition, $message)
{
    global $checks;
    if (!$condition) {
        throw new RuntimeException($message);
    }
    $checks++;
}

function scalar($connection, $sql)
{
    $result = $connection->query($sql);
    $row = $result->fetch_row();
    $result->free();
    return $row[0];
}

function reject($connection, $sql, $expectedCodes, $message)
{
    try {
        $connection->query($sql);
    } catch (mysqli_sql_exception $exception) {
        verify(in_array((int) $exception->getCode(), $expectedCodes, true),
            $message . ': unexpected error code ' . $exception->getCode());
        return;
    }
    throw new RuntimeException($message . ': invalid operation was accepted');
}

try {
    $connection = mysqli_init();
    $connection->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    $connection->real_connect($host, $user, $password, '', $port, $socket);
    $connection->set_charset('utf8mb4');
    // Simulasikan server permisif; file migration harus menyalakan strict sendiri.
    $connection->query("SET SESSION sql_mode = 'NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");
    $connection->query('SET SESSION foreign_key_checks = 1');
    $connection->query("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $created = true;
    $connection->select_db($database);

    // Hanya meniru PK/engine tabel existing yang menjadi target FK.
    // Tidak menyalin akun, data personal, atau password dari database SASTI.
    foreach (['users' => 'id', 'tbl_guru' => 'guru_id', 'tbl_sekolah' => 'id'] as $table => $key) {
        $connection->query("CREATE TABLE `$table` (`$key` INT NOT NULL AUTO_INCREMENT, PRIMARY KEY (`$key`)) ENGINE=InnoDB");
        $connection->query("INSERT INTO `$table` (`$key`) VALUES (1), (2)");
    }
    // ID khusus membedakan akun, personel, dan sekolah agar FK salah target terdeteksi.
    $connection->query('INSERT INTO users (id) VALUES (101)');
    $connection->query('INSERT INTO tbl_guru (guru_id) VALUES (202)');
    $connection->query('INSERT INTO tbl_sekolah (id) VALUES (303)');

    $path = dirname(__DIR__, 2) . '/application/migrations/sql/202610030001_sarpras_foundation.sql';
    $sql = file_get_contents($path);
    verify($sql !== false, 'SQL migration readable');
    $photoMigrationPath = dirname(__DIR__, 2) . '/application/migrations/sql/202612070001_sarpras_barang_foto.sql';
    $photoMigrationSql = file_get_contents($photoMigrationPath);
    verify($photoMigrationSql !== false, 'Master goods photo migration readable');
    $quantityMigrationPath = dirname(__DIR__, 2) . '/application/migrations/sql/202612070002_sarpras_aset_jumlah.sql';
    $quantityMigrationSql = file_get_contents($quantityMigrationPath);
    verify($quantityMigrationSql !== false, 'Inventory quantity migration readable');
    $connection->multi_query($sql . "\n" . $photoMigrationSql . "\n" . $quantityMigrationSql);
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

    $migrationMode = scalar($connection, 'SELECT @@SESSION.sql_mode');
    verify(strpos($migrationMode, 'STRICT_ALL_TABLES') !== false && strpos($migrationMode, 'NO_ZERO_DATE') !== false,
        'Migration enables strict import mode and preserves existing session modes');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND LEFT(TABLE_NAME,8)='sarpras_' AND ENGINE='InnoDB' AND TABLE_COLLATION='utf8mb4_general_ci'") === 9, 'Nine InnoDB tables created');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sarpras_barang' AND COLUMN_NAME='foto' AND DATA_TYPE='varchar' AND CHARACTER_MAXIMUM_LENGTH=255 AND IS_NULLABLE='YES'") === 1, 'Master goods photo path is optional and bounded');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sarpras_aset' AND COLUMN_NAME='jumlah' AND DATA_TYPE='int' AND COLUMN_TYPE LIKE '%unsigned%' AND IS_NULLABLE='NO' AND COLUMN_DEFAULT='1'") === 1, 'Asset quantity is unsigned, required and defaults to one');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE()") === 32, 'All 32 foreign keys created');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND (DELETE_RULE <> 'RESTRICT' OR UPDATE_RULE <> 'RESTRICT')") === 0, 'No cascading foreign keys');
    verify(scalar($connection, "SELECT GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sarpras_riwayat_kondisi' AND INDEX_NAME='idx_sarpras_riwayat_tanggal'") === 'tanggal_pemeriksaan,id', 'Global condition history index matches deterministic ordering');
    verify(scalar($connection, "SELECT GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sarpras_mutasi' AND INDEX_NAME='idx_sarpras_mutasi_tanggal'") === 'tanggal_mutasi,id', 'Global movement history index matches deterministic ordering');
    reject($connection, "CREATE TABLE sarpras_area (id INT)", [1050], 'Reapplying migration must not silently accept existing tables');

    $connection->begin_transaction();
    $connection->query("INSERT INTO sarpras_area (id,sekolah_id,kode_area,nama_area,created_by,updated_by) VALUES (1,1,'A01','Area Akademik',1,1)");
    $connection->query("INSERT INTO sarpras_gedung (id,area_id,kode_gedung,nama_gedung,jumlah_lantai,created_by) VALUES (1,1,'G01','Gedung A',2,1),(2,1,'G02','Gedung B',1,1)");
    $connection->query("INSERT INTO sarpras_lantai (id,gedung_id,kode_lantai,nama_lantai,nomor_lantai) VALUES (1,1,'L01','Lantai 1',1),(2,1,'B01','Basement',-1),(3,2,'L01','Lantai 1',1),(4,1,'L00','Lantai Dasar',0)");
    $connection->query("INSERT INTO sarpras_ruangan (id,lantai_id,kode_ruangan,nama_ruangan,jenis_ruangan,penanggung_jawab_id,luas_ruangan) VALUES (1,1,'R01','Lab Komputer','Laboratorium',1,72.50),(2,3,'R02','Ruang Guru','Ruang Guru',NULL,NULL)");
    $connection->query("INSERT INTO sarpras_kategori_barang (id,kode_kategori,nama_kategori) VALUES (1,'K01','Komputer')");
    $connection->query("INSERT INTO sarpras_barang (id,kategori_id,kode_barang,nama_barang) VALUES (1,1,'B01','Desktop PC')");
    $connection->query("INSERT INTO sarpras_aset (id,barang_id,ruangan_id,kode_aset,kondisi,status_aset,tahun_perolehan,tanggal_perolehan,harga_perolehan,created_by) VALUES (1,1,1,'PC-001','RUSAK_RINGAN','DIPERBAIKI',2026,'2026-01-01',7500000.25,1),(2,1,NULL,'PC-002','BAIK','AKTIF',NULL,NULL,NULL,NULL)");

    verify(scalar($connection, "SELECT kondisi FROM sarpras_aset WHERE id=1") === 'RUSAK_RINGAN' && scalar($connection, "SELECT status_aset FROM sarpras_aset WHERE id=1") === 'DIPERBAIKI', 'Condition and lifecycle status remain independent');
    verify(scalar($connection, "SELECT harga_perolehan FROM sarpras_aset WHERE id=1") === '7500000.25', 'Acquisition cost preserves exact decimals');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM sarpras_aset WHERE id=2 AND ruangan_id IS NULL AND harga_perolehan IS NULL AND qr_code IS NULL") === 1, 'Unassigned location and unknown cost are nullable');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM sarpras_lantai WHERE kode_lantai='L01'") === 2, 'Floor code may repeat across different buildings');

    $duplicates = [
        "INSERT INTO sarpras_area (sekolah_id,kode_area,nama_area) VALUES (1,'A01','Duplicate')",
        "INSERT INTO sarpras_gedung (area_id,kode_gedung,nama_gedung) VALUES (1,'G01','Duplicate')",
        "INSERT INTO sarpras_lantai (gedung_id,kode_lantai,nama_lantai,nomor_lantai) VALUES (1,'L01','Duplicate',9)",
        "INSERT INTO sarpras_lantai (gedung_id,kode_lantai,nama_lantai,nomor_lantai) VALUES (1,'L09','Duplicate',1)",
        "INSERT INTO sarpras_ruangan (lantai_id,kode_ruangan,nama_ruangan,jenis_ruangan) VALUES (1,'R01','Duplicate','Kelas')",
        "INSERT INTO sarpras_kategori_barang (kode_kategori,nama_kategori) VALUES ('K01','Duplicate')",
        "INSERT INTO sarpras_barang (kategori_id,kode_barang,nama_barang) VALUES (1,'B01','Duplicate')",
        "INSERT INTO sarpras_aset (barang_id,kode_aset,kondisi) VALUES (1,'PC-001','BAIK')",
        "INSERT INTO sarpras_aset (barang_id,kode_aset,kondisi) VALUES (1,'pc-001','BAIK')"
    ];
    foreach ($duplicates as $query) {
        reject($connection, $query, [1062], 'Duplicate code/floor rejected');
    }

    foreach ([
        'sarpras_gedung' => 'area_id', 'sarpras_lantai' => 'gedung_id',
        'sarpras_ruangan' => 'lantai_id', 'sarpras_barang' => 'kategori_id',
        'sarpras_aset' => 'barang_id'
    ] as $table => $field) {
        reject($connection, "UPDATE `$table` SET `$field`=NULL WHERE id=1", [1048], 'Required hierarchy relation');
        reject($connection, "UPDATE `$table` SET `$field`=999999 WHERE id=1", [1452], 'Unknown parent rejected');
    }
    foreach ([
        "UPDATE sarpras_area SET sekolah_id=999999 WHERE id=1",
        "UPDATE sarpras_ruangan SET penanggung_jawab_id=999999 WHERE id=1",
        "UPDATE sarpras_aset SET ruangan_id=999999 WHERE id=1",
        "UPDATE sarpras_aset SET created_by=999999 WHERE id=1",
        "UPDATE sarpras_aset SET updated_by=999999 WHERE id=1"
    ] as $query) {
        reject($connection, $query, [1452], 'Unknown school/GTK/user/location rejected');
    }

    $checkErrors = [4025, 3819];
    foreach ([
        "UPDATE sarpras_area SET kode_area='   ' WHERE id=1",
        "UPDATE sarpras_barang SET nama_barang='' WHERE id=1",
        "UPDATE sarpras_gedung SET jumlah_lantai=0 WHERE id=1",
        "UPDATE sarpras_ruangan SET luas_ruangan=-1 WHERE id=1",
        "UPDATE sarpras_aset SET jumlah=0 WHERE id=1",
        "UPDATE sarpras_aset SET harga_perolehan=-1 WHERE id=1",
        "UPDATE sarpras_aset SET tahun_perolehan=99 WHERE id=1",
        "UPDATE sarpras_aset SET tahun_perolehan=2025 WHERE id=1"
    ] as $query) {
        reject($connection, $query, $checkErrors, 'Invalid blank/numeric/date consistency value');
    }
    $masterTables = ['sarpras_area','sarpras_gedung','sarpras_lantai','sarpras_ruangan','sarpras_kategori_barang','sarpras_barang'];
    foreach ($masterTables as $table) {
        foreach (['AKTIF','NONAKTIF'] as $status) {
            $connection->query("UPDATE `$table` SET status='$status' WHERE id=1");
            verify(scalar($connection, "SELECT status FROM `$table` WHERE id=1") === $status, 'Valid master status accepted');
        }
        $connection->query("UPDATE `$table` SET status='AKTIF' WHERE id=1");
    }
    // Koneksi aplikasi lama dapat memakai mode permisif; ENUM tidak boleh menjadi ''.
    $strictMode = scalar($connection, 'SELECT @@SESSION.sql_mode');
    try {
        $connection->query("SET SESSION sql_mode = ''");
        foreach ($masterTables as $table) {
            foreach (["'UNKNOWN'", "''", '0'] as $value) {
                reject($connection, "UPDATE `$table` SET status=$value WHERE id=1", $checkErrors, 'Invalid master status rejected in permissive mode');
            }
        }
        reject($connection, "UPDATE sarpras_aset SET kondisi='' WHERE id=1", $checkErrors, 'Invalid asset condition rejected in permissive mode');
        reject($connection, "UPDATE sarpras_aset SET status_aset='' WHERE id=1", $checkErrors, 'Invalid asset status rejected in permissive mode');
    } finally {
        $connection->query("SET SESSION sql_mode = '" . $connection->real_escape_string($strictMode) . "'");
    }
    reject($connection, "UPDATE sarpras_aset SET kondisi='UNKNOWN' WHERE id=1", [1265, 4025, 3819], 'Invalid condition rejected');
    reject($connection, "UPDATE sarpras_aset SET status_aset='BAIK' WHERE id=1", [1265, 4025, 3819], 'Condition cannot be used as asset status');
    reject($connection, "UPDATE sarpras_aset SET tanggal_perolehan='2026-02-30' WHERE id=1", [1292], 'Invalid calendar date rejected');

    // Semua kombinasi kondisi/status sah; kedua konsep tidak saling membatasi.
    foreach (['SANGAT_BAIK','BAIK','PERLU_PERAWATAN','RUSAK_RINGAN','RUSAK_BERAT','TIDAK_DIGUNAKAN'] as $condition) {
        foreach (['AKTIF','DIPINJAM','DIPERBAIKI','HILANG','DIHAPUSKAN'] as $status) {
            $connection->query("UPDATE sarpras_aset SET kondisi='$condition',status_aset='$status' WHERE id=1");
            verify(scalar($connection, 'SELECT kondisi FROM sarpras_aset WHERE id=1') === $condition && scalar($connection, 'SELECT status_aset FROM sarpras_aset WHERE id=1') === $status, 'All condition/status combinations accepted');
        }
    }
    $connection->query("UPDATE sarpras_aset SET kondisi='BAIK',status_aset='AKTIF' WHERE id=1");
    $connection->query("INSERT INTO sarpras_riwayat_kondisi (aset_id,kondisi,tanggal_pemeriksaan,pemeriksa_id,created_by) VALUES (1,'BAIK','2026-01-01 08:00:00',1,1),(1,'RUSAK_RINGAN','2026-02-01 08:00:00',2,2)");
    $connection->query("INSERT INTO sarpras_mutasi (aset_id,ruangan_asal_id,ruangan_tujuan_id,tanggal_mutasi,petugas_id) VALUES (1,NULL,1,'2026-01-01 08:00:00',1),(1,1,2,'2026-02-01 08:00:00',2),(2,2,NULL,'2026-02-02 08:00:00',NULL)");
    reject($connection, "INSERT INTO sarpras_mutasi (aset_id,ruangan_asal_id,ruangan_tujuan_id,tanggal_mutasi) VALUES (1,1,1,'2026-03-01')", $checkErrors, 'Same-room movement rejected');
    reject($connection, "INSERT INTO sarpras_mutasi (aset_id,tanggal_mutasi) VALUES (1,'2026-03-01')", $checkErrors, 'Null-to-null movement rejected');
    reject($connection, "UPDATE sarpras_riwayat_kondisi SET pemeriksa_id=999999 WHERE id=1", [1452], 'Unknown examiner rejected');
    reject($connection, "UPDATE sarpras_mutasi SET petugas_id=999999 WHERE id=1", [1452], 'Unknown movement operator rejected');
    reject($connection, "UPDATE sarpras_mutasi SET ruangan_asal_id=999999 WHERE id=1", [1452], 'Unknown movement source rejected');
    reject($connection, "UPDATE sarpras_mutasi SET ruangan_tujuan_id=999999 WHERE id=1", [1452], 'Unknown movement destination rejected');

    $connection->query('UPDATE sarpras_ruangan SET penanggung_jawab_id=202 WHERE id=1');
    verify((int) scalar($connection, 'SELECT penanggung_jawab_id FROM sarpras_ruangan WHERE id=1') === 202, 'Person without login account can be responsible for room');
    reject($connection, 'UPDATE sarpras_ruangan SET penanggung_jawab_id=101 WHERE id=1', [1452], 'Account without GTK record cannot be room responsible person');
    $connection->query('UPDATE sarpras_ruangan SET penanggung_jawab_id=1 WHERE id=1');
    foreach (['sarpras_riwayat_kondisi'=>'pemeriksa_id','sarpras_mutasi'=>'petugas_id'] as $table=>$field) {
        $connection->query("UPDATE `$table` SET `$field`=101 WHERE id=1");
        verify((int) scalar($connection, "SELECT `$field` FROM `$table` WHERE id=1") === 101, 'Account without GTK can act as examiner/operator');
        reject($connection, "UPDATE `$table` SET `$field`=202 WHERE id=1", [1452], 'GTK identity cannot replace transaction account');
        $connection->query("UPDATE `$table` SET `$field`=1 WHERE id=1");
    }
    $connection->query('UPDATE sarpras_area SET sekolah_id=303 WHERE id=1');
    verify((int) scalar($connection, 'SELECT sekolah_id FROM sarpras_area WHERE id=1') === 303, 'Area references existing school identity');
    reject($connection, 'UPDATE sarpras_area SET sekolah_id=101 WHERE id=1', [1452], 'Account identity cannot replace school identity');
    $connection->query('UPDATE sarpras_area SET sekolah_id=1 WHERE id=1');
    foreach (array_merge($masterTables, ['sarpras_aset','sarpras_riwayat_kondisi','sarpras_mutasi']) as $table) {
        $connection->query("UPDATE `$table` SET created_by=101,updated_by=101 WHERE id=1");
        verify((int) scalar($connection, "SELECT COUNT(*) FROM `$table` WHERE id=1 AND created_by=101 AND updated_by=101") === 1, 'Audit references account without GTK');
        foreach (['created_by','updated_by'] as $field) {
            reject($connection, "UPDATE `$table` SET `$field`=202 WHERE id=1", [1452], 'Audit must use account identity');
        }
        $connection->query("UPDATE `$table` SET created_by=1,updated_by=1 WHERE id=1");
    }

    foreach (['sarpras_area','sarpras_gedung','sarpras_lantai','sarpras_ruangan','sarpras_kategori_barang','sarpras_barang','sarpras_aset','users','tbl_guru','tbl_sekolah'] as $table) {
        $key = $table === 'tbl_guru' ? 'guru_id' : 'id';
        reject($connection, "DELETE FROM `$table` WHERE `$key`=1", [1451], 'Referenced master/asset/actor cannot be deleted');
    }

    // Ruangan tanpa aset aktif tetap dilindungi jika tercatat dalam histori mutasi.
    reject($connection, 'DELETE FROM sarpras_ruangan WHERE id=2', [1451], 'Historical destination preserved');
    reject($connection, 'DELETE FROM users WHERE id=2', [1451], 'Historical examiner/operator preserved');
    $connection->query("UPDATE sarpras_ruangan SET status='NONAKTIF' WHERE id=1");
    $connection->query("UPDATE sarpras_aset SET kondisi='RUSAK_BERAT',status_aset='DIHAPUSKAN',ruangan_id=2,updated_by=2 WHERE id=1");
    verify((int) scalar($connection, 'SELECT COUNT(*) FROM sarpras_riwayat_kondisi WHERE aset_id=1') === 2, 'Condition history survives current-state changes');
    verify((int) scalar($connection, 'SELECT COUNT(*) FROM sarpras_mutasi WHERE aset_id=1') === 2, 'Location history survives current-state changes');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM sarpras_aset WHERE ruangan_id=1") === 0, 'Asset current location can change');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM sarpras_ruangan WHERE id=1 AND status='NONAKTIF'") === 1, 'Nonactivation preserves location record');

    $connection->query("UPDATE sarpras_ruangan SET svg_id='Lab-Komputer-1' WHERE id=1");
    verify((int) scalar($connection, "SELECT COUNT(*) FROM sarpras_ruangan WHERE svg_id='lab-komputer-1'") === 0, 'SVG mapping respects case');
    verify((int) scalar($connection, "SELECT COUNT(*) FROM sarpras_ruangan WHERE svg_id='Lab-Komputer-1'") === 1, 'SVG mapping field available');

    // Sekolah -> area -> gedung -> lantai -> ruangan -> aset dapat dijoin.
    verify((int) scalar($connection, "SELECT COUNT(*) FROM sarpras_aset a JOIN sarpras_ruangan r ON r.id=a.ruangan_id JOIN sarpras_lantai l ON l.id=r.lantai_id JOIN sarpras_gedung g ON g.id=l.gedung_id JOIN sarpras_area ar ON ar.id=g.area_id JOIN tbl_sekolah s ON s.id=ar.sekolah_id WHERE s.id=1") === 1, 'Full location hierarchy joins correctly');
    $connection->rollback();
    verify((int) scalar($connection, 'SELECT COUNT(*) FROM sarpras_aset') === 0, 'Inventory transaction rollback works');
    verify((int) scalar($connection, 'SELECT COUNT(*) FROM sarpras_mutasi') === 0, 'History transaction rollback works');
    fwrite(STDOUT, "PASS: $checks checks on " . $connection->server_info . ".\n");
} catch (Throwable $exception) {
    $exitCode = 1;
    // Jangan mencetak kredensial atau pesan koneksi yang memuat nama host/user.
    if (!$created) {
        fwrite(STDERR, 'FAIL: cannot initialize local disposable database; error code ' . $exception->getCode() . ".\n");
    } else {
        fwrite(STDERR, 'FAIL: ' . $exception->getMessage() . "\n");
    }
} finally {
    if ($created && $connection instanceof mysqli) {
        try {
            $connection->rollback();
            $connection->query("DROP DATABASE `$database`");
            fwrite(STDOUT, "Disposable database removed.\n");
        } catch (Throwable $exception) {
            $exitCode = 1;
            fwrite(STDERR, "Cleanup failed; remove disposable database $database manually.\n");
        }
    }
    if ($connection instanceof mysqli) {
        $connection->close();
    }
}
exit($exitCode);
