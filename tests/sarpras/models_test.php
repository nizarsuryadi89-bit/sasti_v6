<?php
/** Test relasi memakai Loader, CI_Model, dan Query Builder CI3 yang sebenarnya. */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('BASEPATH', dirname(__DIR__, 2) . '/system/');
define('APPPATH', dirname(__DIR__, 2) . '/application/');
define('VIEWPATH', APPPATH . 'views/');
define('ENVIRONMENT', 'testing');
// Config CI existing membaca HTTP_HOST; sediakan konteks lokal untuk CLI.
$_SERVER['HTTP_HOST'] = 'localhost';

// Hanya superobject minimal; tidak memuat autoload, login, atau DB aplikasi.
$GLOBALS['sarpras_model_test_ci'] = new stdClass();
function &get_instance() { return $GLOBALS['sarpras_model_test_ci']; }
function log_message($level, $message) { /* Tidak menulis log aplikasi dari test. */ }
require_once BASEPATH . 'core/Common.php';
require_once BASEPATH . 'core/Loader.php';
require_once BASEPATH . 'database/DB.php';
require_once BASEPATH . 'core/Controller.php';
require_once APPPATH . 'controllers/Live.php';

class SarprasLiveInputStub
{
    private $query;

    public function __construct(array $query)
    {
        $this->query = $query;
    }

    public function get($key)
    {
        return $this->query[$key] ?? null;
    }
}

class SarprasLiveSessionStub
{
    public function userdata($key)
    {
        return ['user_id' => 1, 'level' => 'administrator'][$key] ?? null;
    }
}

class SarprasLiveTestController extends Live
{
    public $db;
    public $input;
    public $session;

    public function __construct()
    {
    }
}

$host = getenv('SARPRAS_TEST_HOST') ?: 'localhost';
if (!in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
    fwrite(STDERR, "Test hanya diizinkan pada server lokal.\n");
    exit(1);
}
$socket = getenv('SARPRAS_TEST_SOCKET') ?: '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
$user = getenv('SARPRAS_TEST_USER') ?: 'root';
$password = getenv('SARPRAS_TEST_PASSWORD') ?: '';
$port = (int) (getenv('SARPRAS_TEST_PORT') ?: 3306);
$database = 'test_sarpras_models_' . bin2hex(random_bytes(8));
$admin = null;
$db = null;
$created = false;
$checks = 0;
$exitCode = 0;

function verify($condition, $message)
{
    global $checks;
    if (!$condition) { throw new RuntimeException($message); }
    $checks++;
}
function reject_argument($callback, $message)
{
    try { $callback(); }
    catch (InvalidArgumentException $exception) { verify(true, $message); return; }
    throw new RuntimeException($message . ': invalid input accepted');
}
function execute($db, $query, $bindings = [])
{
    $result = $db->query($query, $bindings ?: false);
    if ($result === false) { throw new RuntimeException('Fixture query failed: ' . $db->error()['code']); }
    return $result;
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $admin = mysqli_init();
    $admin->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    $admin->real_connect($host, $user, $password, '', $port, $socket);
    $admin->query("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $created = true;
    $admin->select_db($database);
    $admin->query('CREATE TABLE users (id INT NOT NULL PRIMARY KEY, username VARCHAR(50) NOT NULL, nama VARCHAR(100) NOT NULL, aktif ENUM(\'0\',\'1\') NOT NULL, password VARCHAR(255) NOT NULL) ENGINE=InnoDB');
    $admin->query('CREATE TABLE tbl_guru (guru_id INT NOT NULL PRIMARY KEY, guru_nip VARCHAR(32) NOT NULL, guru_namalengkap VARCHAR(100) NULL, status TINYINT NOT NULL, guru_password VARCHAR(100) NOT NULL) ENGINE=InnoDB');
    $admin->query('CREATE TABLE tbl_sekolah (id INT NOT NULL PRIMARY KEY, sekolah VARCHAR(50) NOT NULL) ENGINE=InnoDB');
    $sql = file_get_contents(APPPATH . 'migrations/sql/202610030001_sarpras_foundation.sql');
    $photoMigrationSql = file_get_contents(APPPATH . 'migrations/sql/202612070001_sarpras_barang_foto.sql');
    $quantityMigrationSql = file_get_contents(APPPATH . 'migrations/sql/202612070002_sarpras_aset_jumlah.sql');
    $admin->multi_query($sql . "\n" . $photoMigrationSql . "\n" . $quantityMigrationSql);
    do {
        $result = $admin->store_result();
        if ($result instanceof mysqli_result) { $result->free(); }
        if (!$admin->more_results()) { break; }
        $admin->next_result();
    } while (true);

    mysqli_report(MYSQLI_REPORT_OFF);
    $db = DB([
        'dbdriver' => 'mysqli', 'hostname' => $host === 'localhost' ? $socket : $host,
        'username' => $user, 'password' => $password, 'database' => $database, 'port' => $port,
        'dbprefix' => '', 'pconnect' => false, 'db_debug' => false, 'cache_on' => false,
        'char_set' => 'utf8mb4', 'dbcollat' => 'utf8mb4_general_ci', 'stricton' => true,
        'save_queries' => true
    ], true);
    verify($db->conn_id instanceof mysqli, 'Actual CI mysqli adapter connected');
    $ci =& get_instance();
    $ci->db = $db;
    $ci->load = new CI_Loader();
    foreach (['area','gedung','lantai','ruangan','kategori_barang','barang','aset','riwayat_kondisi','mutasi'] as $entity) {
        $class = 'Sarpras_' . $entity . '_model';
        $ci->load->model('sarpras/' . $class, $entity);
        verify($ci->$entity instanceof CI_Model, 'CI Loader loads ' . $entity);
        verify($ci->$entity->get_list() === [], 'Empty list for ' . $entity);
        verify($ci->$entity->get_by_id(999) === null, 'Missing detail for ' . $entity);
        verify($ci->$entity->count_list() === 0, 'Empty count for ' . $entity);
    }

    execute($db, "INSERT INTO users VALUES (1,'petugas_test','Petugas Test','1','fixture-not-a-password'),(2,'petugas_lama','Petugas Lama','0','fixture-not-a-password')");
    execute($db, "INSERT INTO tbl_guru VALUES (101,'GTK-TEST-1','GTK Aktif',1,'fixture'),(102,'GTK-TEST-2','GTK Nonaktif',0,'fixture')");
    execute($db, "INSERT INTO tbl_sekolah VALUES (201,'Sekolah Test 1'),(202,'Sekolah Test 2')");
    execute($db, "INSERT INTO sarpras_area (id,sekolah_id,kode_area,nama_area,created_by,updated_by) VALUES (1,201,'A01','Akademik',1,2),(2,202,'A02','Area Sekolah 2',1,1),(3,201,'A03','Area Kosong',NULL,NULL)");
    execute($db, "INSERT INTO sarpras_gedung (id,area_id,kode_gedung,nama_gedung,jumlah_lantai) VALUES (1,1,'G01','Gedung A',3),(2,1,'G02','Gedung B',1),(3,2,'G03','Gedung Sekolah 2',1)");
    execute($db, "INSERT INTO sarpras_lantai (id,gedung_id,kode_lantai,nama_lantai,nomor_lantai) VALUES (1,1,'L01','Lantai 1',1),(2,1,'B01','Basement',-1),(3,3,'L01','Lantai 1',1),(4,2,'L01','Lantai Kosong',1)");
    execute($db, "INSERT INTO sarpras_ruangan (id,lantai_id,kode_ruangan,nama_ruangan,jenis_ruangan,penanggung_jawab_id,status) VALUES (1,1,'R01','Lab Komputer','Laboratorium',101,'AKTIF'),(2,2,'R02','Gudang Lama','Gudang',102,'NONAKTIF'),(3,3,'R03','Ruang Sekolah 2','Kelas',NULL,'AKTIF'),(4,1,'R04','Ruang Sumber','Kelas',NULL,'AKTIF')");
    execute($db, "INSERT INTO sarpras_kategori_barang (id,kode_kategori,nama_kategori) VALUES (1,'K01','Komputer'),(2,'K02','Furniture'),(3,'K03','Kosong')");
    execute($db, "INSERT INTO sarpras_barang (id,kategori_id,kode_barang,nama_barang,merk,tipe) VALUES (1,1,'B01','Desktop PC','Dell','Optiplex'),(2,2,'B02','Meja','Merk Test','Tipe Test'),(3,1,'B03','Barang Kosong',NULL,NULL)");
    execute($db, "UPDATE sarpras_barang SET foto='desktop.webp' WHERE id=1");
    execute($db, "INSERT INTO sarpras_aset (id,barang_id,ruangan_id,kode_aset,nomor_inventaris,nomor_seri,kondisi,status_aset,tahun_perolehan,created_by,updated_by) VALUES (1,1,1,'PC-001','INV-001','SERIAL-001','BAIK','AKTIF',2026,1,2),(2,1,NULL,'PC-002','INV-002','SERIAL-002','RUSAK_RINGAN','DIPERBAIKI',2025,1,1),(3,2,1,'MEJA-001',NULL,NULL,'PERLU_PERAWATAN','AKTIF',2024,NULL,NULL),(4,1,2,'PC-003',NULL,NULL,'RUSAK_BERAT','DIHAPUSKAN',2025,2,2)");
    execute($db, "INSERT INTO sarpras_riwayat_kondisi (id,aset_id,kondisi,tanggal_pemeriksaan,pemeriksa_id,created_by) VALUES (1,1,'BAIK','2026-01-01',1,1),(2,1,'PERLU_PERAWATAN','2026-02-01',2,2),(3,1,'RUSAK_RINGAN','2026-02-01',NULL,NULL),(4,2,'BAIK','2025-01-01',1,1)");
    execute($db, "INSERT INTO sarpras_mutasi (id,aset_id,ruangan_asal_id,ruangan_tujuan_id,tanggal_mutasi,petugas_id) VALUES (1,1,4,3,'2026-01-01',1),(2,1,3,1,'2026-02-01',2),(3,2,2,NULL,'2026-02-01',NULL),(4,2,NULL,2,'2026-02-01',1)");

    verify($ci->area->get_by_id(1)['nama_sekolah'] === 'Sekolah Test 1', 'Area belongs to existing school');
    verify((int) $ci->area->get_by_id(1)['jumlah_gedung'] === 2, 'Area count includes each building once');
    verify((int) $ci->area->get_by_id(3)['jumlah_gedung'] === 0, 'Empty parent counts zero');
    $building = $ci->gedung->get_by_id(1);
    verify($building['nama_area'] === 'Akademik' && $building['nama_sekolah'] === 'Sekolah Test 1', 'Building parent hierarchy');
    verify((int) $building['jumlah_lantai'] === 3 && (int) $building['jumlah_lantai_terdaftar'] === 2 && (int) $building['jumlah_ruangan'] === 3, 'Declared floor count distinct from actual relational counts');
    verify($ci->lantai->get_by_id(2)['nama_gedung'] === 'Gedung A', 'Floor building relationship');
    verify((int) $ci->lantai->get_list(['gedung_id' => 1])[0]['nomor_lantai'] === -1, 'Floor ordering supports basement');
    $room = $ci->ruangan->get_by_id(1);
    verify((int) $room['penanggung_jawab_id'] === 101 && $room['nama_penanggung_jawab'] === 'GTK Aktif' && $room['nama_sekolah'] === 'Sekolah Test 1', 'Room uses GTK identity and complete hierarchy');
    verify($ci->ruangan->get_by_id(2)['nama_penanggung_jawab'] === 'GTK Nonaktif', 'Inactive GTK remains visible in detail');
    verify($ci->ruangan->get_by_id(3)['nama_penanggung_jawab'] === null, 'Nullable GTK does not hide room');
    verify((int) $room['jumlah_aset'] === 2, 'Room inventory count');
    $summary = $ci->ruangan->get_condition_summary(1);
    verify($summary['BAIK'] === 1 && $summary['PERLU_PERAWATAN'] === 1 && $summary['RUSAK_BERAT'] === 0 && count($summary) === 6, 'Actual room condition summary includes zero buckets');
    verify(array_sum($ci->ruangan->get_condition_summary(3)) === 0, 'Empty room summary');
    verify((int) $ci->kategori_barang->get_by_id(1)['jumlah_barang'] === 2 && (int) $ci->kategori_barang->get_by_id(1)['jumlah_aset'] === 3, 'Category counts do not multiply inventory by item count');
    verify((int) $ci->kategori_barang->get_by_id(3)['jumlah_aset'] === 0, 'Empty category remains visible');
    verify($ci->barang->get_by_id(1)['nama_kategori'] === 'Komputer' && (int) $ci->barang->get_by_id(1)['jumlah_aset'] === 3, 'Item category and asset relation');
    verify($ci->barang->get_by_id(1)['foto'] === 'desktop.webp', 'Master goods photo path is returned for the catalog view');
    $asset = $ci->aset->get_by_id(1);
    verify($asset['nama_barang'] === 'Desktop PC' && $asset['nama_kategori'] === 'Komputer' && $asset['nama_ruangan'] === 'Lab Komputer' && $asset['nama_lantai'] === 'Lantai 1' && $asset['nama_gedung'] === 'Gedung A' && $asset['nama_area'] === 'Akademik', 'Asset complete hierarchy');
    verify($ci->aset->get_by_id(2)['nama_ruangan'] === null && $ci->aset->count_list() === 4, 'LEFT JOIN preserves unassigned inventory');
    verify((int) $ci->aset->get_by_id(2)['jumlah_barang_di_ruangan'] === 0, 'Unassigned inventory has no room quantity');
    execute($db, "INSERT INTO sarpras_aset (id,barang_id,ruangan_id,kode_aset,jumlah,kondisi,status_aset,tahun_perolehan) VALUES (5,1,1,'PC-004',44,'BAIK','AKTIF',2026)");
    $room_assets = $ci->aset->get_list(['ruangan_id' => 1]);
    $room_asset_counts = [];
    foreach ($room_assets as $room_asset) {
        $room_asset_counts[(int) $room_asset['id']] = (int) $room_asset['jumlah_barang_di_ruangan'];
    }
    verify($room_asset_counts[1] === 45 && $room_asset_counts[3] === 1 && $room_asset_counts[5] === 45, 'Inventory rows show summed quantity for the same item and room');
    verify((int) $ci->ruangan->get_by_id(1)['jumlah_aset'] === 46, 'Room asset total sums grouped quantities');
    verify((int) $ci->barang->get_by_id(1)['jumlah_aset'] === 47, 'Catalog asset total sums grouped quantities');
    verify((int) $ci->kategori_barang->get_by_id(1)['jumlah_aset'] === 47, 'Category asset total sums grouped quantities');
    $room_quantity_summary = $ci->ruangan->get_condition_summary(1);
    verify($room_quantity_summary['BAIK'] === 45 && $room_quantity_summary['PERLU_PERAWATAN'] === 1, 'Room condition summary sums grouped quantities');

    execute($db, "UPDATE sarpras_aset SET foto='pc-asset.webp' WHERE id=5");
    execute($db, 'CREATE TABLE tbl_sarpras (id INT NOT NULL PRIMARY KEY, nama_sarpras VARCHAR(100) NOT NULL) ENGINE=InnoDB');
    execute($db, "CREATE TABLE tbl_sarana (id INT NOT NULL PRIMARY KEY, prasarana_id INT NOT NULL, nama_barang VARCHAR(100) NOT NULL, jumlah INT NOT NULL, kondisi VARCHAR(30) NOT NULL) ENGINE=InnoDB");
    execute($db, "INSERT INTO tbl_sarpras VALUES (1,'Lab Komputer')");
    execute($db, "INSERT INTO tbl_sarana VALUES (1,1,'Data Legacy',99,'Baik')");

    $live = new SarprasLiveTestController();
    $live->db = $db;
    $live->input = new SarprasLiveInputStub(['nama' => 'Lab Komputer', 'rombel_id' => 0]);
    $live->session = new SarprasLiveSessionStub();
    ob_start();
    $live->api_room_sarana();
    $live_response = json_decode(ob_get_clean(), true);
    verify(($live_response['status'] ?? '') === 'ok', 'Live room API returns a valid response');
    verify($live_response['data']['counts']['total'] === 46
        && $live_response['data']['counts']['baik'] === 45
        && $live_response['data']['counts']['perawatan'] === 1,
        'Live room API sums asset quantities and prefers the modern room data');
    $live_items = [];
    $live_item_photos = [];
    foreach ($live_response['data']['items'] as $live_item) {
        $live_items[$live_item['nama_barang']] = (int) $live_item['qty'];
        $live_item_photos[$live_item['nama_barang']] = [$live_item['foto'] ?? null, $live_item['foto_barang'] ?? null];
    }
    verify(($live_items['Desktop PC'] ?? 0) === 45 && ($live_items['Meja'] ?? 0) === 1,
        'Live room API returns grouped quantities per item and condition');
    verify(($live_item_photos['Desktop PC'][0] ?? null) === 'pc-asset.webp'
        && ($live_item_photos['Desktop PC'][1] ?? null) === 'desktop.webp',
        'Live room API returns asset and catalog photo filenames');
    $summary_method = new ReflectionMethod(Live::class, '_get_sarana_summary_map');
    $summary_method->setAccessible(true);
    $live_summary = $summary_method->invoke($live);
    verify(($live_summary['LABKOMPUTER']['total'] ?? 0) === 46
        && ($live_summary['LABKOMPUTER']['baik'] ?? 0) === 45,
        'Live room summary prefers modern quantities over legacy counts');

    execute($db, 'DELETE FROM sarpras_aset WHERE id=5');
    verify($asset['created_by_username'] === 'petugas_test' && $asset['updated_by_username'] === 'petugas_lama', 'Audit actor relationships');

    foreach (['area','gedung','lantai','ruangan','kategori_barang','barang','aset','riwayat_kondisi','mutasi'] as $entity) {
        verify(!array_key_exists('password', $ci->$entity->get_by_id(1)) && !array_key_exists('guru_password', $ci->$entity->get_by_id(1)), 'Related credentials never selected: ' . $entity);
    }
    $history = $ci->riwayat_kondisi->get_list(['aset_id' => 1]);
    verify(array_column($history, 'id') === ['3','2','1'], 'Same-time history sorted by id deterministically');
    verify($history[0]['nama_pemeriksa'] === null && $history[1]['nama_pemeriksa'] === 'Petugas Lama', 'Nullable/inactive examiner preserved');
    verify($ci->riwayat_kondisi->count_list(['aset_id' => 1]) === 3, 'Condition history scoped to asset');
    verify($ci->riwayat_kondisi->count_list(['pemeriksa_id' => null]) === 1, 'Nullable examiner filter');
    $movement = $ci->mutasi->get_by_id(1);
    verify($movement['nama_ruangan_asal'] === 'Ruang Sumber' && $movement['nama_gedung_tujuan'] === 'Gedung Sekolah 2'
        && $movement['nama_area_asal'] === 'Akademik' && $movement['nama_sekolah_asal'] === 'Sekolah Test 1'
        && $movement['nama_area_tujuan'] === 'Area Sekolah 2' && $movement['nama_sekolah_tujuan'] === 'Sekolah Test 2',
        'Movement resolves both location hierarchies through school');
    verify($ci->mutasi->get_by_id(3)['nama_ruangan_tujuan'] === null && $ci->mutasi->get_by_id(3)['nama_petugas'] === null, 'Nullable destination/operator preserved');
    verify($ci->mutasi->get_list(['aset_id' => 1])[0]['nama_petugas'] === 'Petugas Lama', 'Inactive operator available in history');
    verify(array_column($ci->mutasi->get_list(['aset_id' => 2]), 'id') === ['4','3'], 'Same-time movements sorted by id deterministically');
    verify($ci->mutasi->count_list(['ruangan_asal_id' => null]) === 1
        && $ci->mutasi->count_list(['ruangan_tujuan_id' => null]) === 1
        && $ci->mutasi->count_list(['petugas_id' => null]) === 1, 'Nullable movement filters');
    verify($ci->mutasi->count_list(['sekolah_asal_id' => 201]) === 2
        && $ci->mutasi->count_list(['sekolah_tujuan_id' => 202]) === 1
        && $ci->mutasi->count_list(['search' => 'Area Sekolah 2']) === 2, 'Movement hierarchy filters and search');

    $assetFilters = [
        [['gedung_id'=>1],3], [['lantai_id'=>1],2], [['ruangan_id'=>1],2],
        [['ruangan_id'=>null],1], [['kategori_id'=>1],3], [['barang_id'=>2],1],
        [['kondisi'=>'RUSAK_RINGAN'],1], [['status_aset'=>'DIHAPUSKAN'],1],
        [['tahun_perolehan'=>2025],2], [['sekolah_id'=>201],3],
        [['gedung_id'=>1,'kategori_id'=>1,'tahun_perolehan'=>2026],1],
        [['gedung_id'=>3],0]
    ];
    foreach ($assetFilters as $case) {
        verify($ci->aset->count_list($case[0]) === $case[1] && count($ci->aset->get_list($case[0])) === $case[1], 'Inventory count and filter list agree');
    }
    foreach (['PC-001','INV-001','SERIAL-001'] as $search) {
        verify($ci->aset->count_list(['search'=>$search]) === 1, 'Search asset/inventory/serial');
    }
    verify($ci->aset->count_list(['search'=>'Desktop']) === 3, 'Search item name');
    verify($ci->aset->count_list(['search'=>"' OR 1=1 --"]) === 0, 'Search cannot inject SQL');
    verify($ci->aset->count_list(['search'=>'%']) === 0 && $ci->aset->count_list(['search'=>'_']) === 0, 'LIKE wildcard input treated literally');
    verify($ci->aset->get_list([],1,1,'kode_aset','ASC')[0]['kode_aset'] === 'PC-001', 'Pagination and whitelisted sorting');
    verify($ci->ruangan->count_list(['status'=>'NONAKTIF']) === 1 && $ci->ruangan->count_list() === 4, 'Inactive records retained unless explicitly filtered');
    verify($ci->ruangan->count_list(['penanggung_jawab_id'=>null]) === 2, 'Nullable responsibility filter');
    verify($ci->area->count_list(['sekolah_id'=>201]) === 2, 'Area relation uses signed school identity');
    verify($ci->kategori_barang->get_list([],25,0,'jumlah_aset','DESC')[0]['kode_kategori'] === 'K01', 'Sorting derived aggregate');

    foreach (['area'=>'A01','gedung'=>'G01','ruangan'=>'R01','kategori_barang'=>'K01','barang'=>'B01','aset'=>'PC-001'] as $entity=>$code) {
        verify($ci->$entity->code_exists(strtolower($code)) && !$ci->$entity->code_exists($code,1), 'Code uniqueness and edit exclusion: ' . $entity);
    }
    verify($ci->lantai->code_exists('L01',null,1) && !$ci->lantai->code_exists('L01',null,99), 'Floor uniqueness uses building scope');
    verify(!$ci->lantai->code_exists('L01',1,1), 'Floor edit excludes itself');
    reject_argument(function() use ($ci) { $ci->lantai->code_exists('L01'); }, 'Floor scope required');
    foreach (['area','gedung','lantai','ruangan','kategori_barang','barang','aset'] as $entity) {
        verify($ci->$entity->has_dependents(1), 'Referenced master recognized: ' . $entity);
    }
    verify(!$ci->area->has_dependents(3) && !$ci->barang->has_dependents(3), 'Unused master correctly recognized');
    verify($ci->ruangan->has_dependents(4), 'Source-only historical location remains in use');

    foreach ([['gedung_id'=>'1 OR 1=1'], ['unknown'=>1], ['kondisi'=>'UNKNOWN'], ['status_aset'=>'BAIK'], ['tahun_perolehan'=>99], ['ruangan_id'=>0], ['search'=>[]]] as $filters) {
        reject_argument(function() use ($ci,$filters) { $ci->aset->get_list($filters); }, 'Invalid filter rejected');
    }
    foreach ([
        [$ci->area, 'sekolah_id'], [$ci->gedung, 'sekolah_id'], [$ci->lantai, 'sekolah_id'],
        [$ci->ruangan, 'sekolah_id'], [$ci->ruangan, 'penanggung_jawab_id'], [$ci->aset, 'sekolah_id'],
        [$ci->riwayat_kondisi, 'pemeriksa_id'], [$ci->mutasi, 'petugas_id'],
        [$ci->mutasi, 'sekolah_asal_id'], [$ci->mutasi, 'sekolah_tujuan_id']
    ] as $case) {
        verify($case[0]->count_list([$case[1] => '2147483647']) === 0, 'Maximum signed relationship ID accepted: ' . $case[1]);
        reject_argument(function() use ($case) { $case[0]->count_list([$case[1] => '2147483648']); }, 'Overflow signed relationship ID rejected: ' . $case[1]);
    }
    verify($ci->aset->count_list(['gedung_id' => '2147483648']) === 0, 'Internal unsigned Sarpras ID remains valid above signed range');
    foreach ([0,-1,101,'2.5',false,[]] as $limit) {
        reject_argument(function() use ($ci,$limit) { $ci->aset->get_list([],$limit); }, 'Invalid page size rejected');
    }
    reject_argument(function() use ($ci) { $ci->aset->get_list([],25,-1); }, 'Invalid offset rejected');
    reject_argument(function() use ($ci) { $ci->aset->get_list([],25,0,'id; DROP TABLE users'); }, 'Sorting injection rejected');
    reject_argument(function() use ($ci) { $ci->aset->get_list([],25,0,'id','DESC; SELECT 1'); }, 'Direction injection rejected');
    reject_argument(function() use ($ci) { $ci->aset->get_by_id('1 OR 1=1'); }, 'ID injection rejected');
    verify($ci->aset->count_list() === 4, 'Invalid calls leave later query clean');
    $db->where('id',999999); // Model harus mengisolasi Query Builder dari query lain.
    verify($ci->aset->count_list() === 4, 'Stale Query Builder state reset');
    verify(count($ci->aset->get_list([],1)) === 1 && $ci->aset->count_list() === 4, 'COUNT unaffected by pagination');

    execute($db, "UPDATE sarpras_ruangan SET svg_id='Lab-Test' WHERE id=1");
    verify($ci->ruangan->count_list(['svg_id'=>'Lab-Test']) === 1 && $ci->ruangan->count_list(['svg_id'=>'lab-test']) === 0, 'SVG relation key is case-sensitive');
    verify($db->trans_begin(), 'Begin actual CI transaction');
    execute($db, "UPDATE sarpras_gedung SET status='NONAKTIF' WHERE id=1");
    verify($ci->ruangan->count_list(['status'=>'AKTIF','status_gedung'=>'AKTIF','status_lantai'=>'AKTIF','status_area'=>'AKTIF']) === 1, 'Selectors can require active ancestor chain');
    verify($ci->aset->get_by_id(1)['nama_gedung'] === 'Gedung A', 'Historical detail retains inactive parent');
    execute($db, 'DELETE FROM sarpras_mutasi WHERE id=2');
    verify($ci->ruangan->has_dependents(3), 'Destination-only historic room remains in use');
    for ($index=0;$index<130;$index++) {
        execute($db, "INSERT INTO sarpras_aset (barang_id,kode_aset,kondisi) VALUES (1,?,'BAIK')", ['PAGING-' . $index]);
    }
    verify($ci->aset->count_list() === 134 && count($ci->aset->get_list()) === 25 && count($ci->aset->get_list([],100)) === 100, 'Large inventory remains paginated');
    verify($db->trans_rollback(), 'Rollback actual CI transaction');
    verify($ci->aset->count_list() === 4 && $ci->mutasi->count_list() === 4 && $ci->gedung->get_by_id(1)['status'] === 'AKTIF', 'Model reads reflect rollback without deleting committed history');
    // Simulasikan migration belum tersedia; kegagalan SQL bukan inventaris kosong.
    execute($db, 'RENAME TABLE sarpras_aset TO sarpras_aset_test_hidden');
    try {
        $ci->aset->get_list();
        throw new LogicException('Missing inventory table was accepted');
    } catch (RuntimeException $exception) {
        verify(strpos($exception->getMessage(), 'Query Sarpras gagal') !== false, 'Missing schema reported as failure');
    } finally {
        execute($db, 'RENAME TABLE sarpras_aset_test_hidden TO sarpras_aset');
    }
    verify($ci->aset->count_list() === 4, 'Model recovers after schema/query failure');
    verify($db->trans_begin(), 'Begin bulk inventory integration test transaction');
    $bulk_existing = $ci->aset->add_quantity_to_room([
        'barang_id' => 1,
        'ruangan_id' => 1,
        'kode_aset' => 'BULK-EXISTING-TEST',
        'jumlah' => 2,
        'tahun_perolehan' => 2026,
        'kondisi' => 'BAIK',
        'status_aset' => 'AKTIF',
    ], 2);
    verify($bulk_existing['success'] && !$bulk_existing['created']
        && (int) $ci->aset->get_by_id(1)['jumlah'] === 3,
        'Bulk inventory adds quantity to matching room, item, condition, and status');
    $bulk_new = $ci->aset->add_quantity_to_room([
        'barang_id' => 2,
        'ruangan_id' => 1,
        'kode_aset' => 'BULK-NEW-TEST',
        'jumlah' => 4,
        'tahun_perolehan' => 2026,
        'kondisi' => 'BAIK',
        'status_aset' => 'AKTIF',
    ], 4);
    verify($bulk_new['success'] && $bulk_new['created']
        && (int) $ci->aset->get_by_id($bulk_new['id'])['jumlah'] === 4,
        'Bulk inventory keeps a different-condition item in a separate row');
    $bulk_match = $ci->aset->add_quantity_to_room([
        'barang_id' => 2,
        'ruangan_id' => 1,
        'kode_aset' => 'BULK-SECOND-CODE-TEST',
        'jumlah' => 2,
        'tahun_perolehan' => 2026,
        'kondisi' => 'BAIK',
        'status_aset' => 'AKTIF',
    ], 2);
    verify($bulk_match['success'] && !$bulk_match['created']
        && $bulk_match['id'] === $bulk_new['id']
        && (int) $ci->aset->get_by_id($bulk_new['id'])['jumlah'] === 6,
        'Repeated bulk addition reuses the existing matching row');
    execute($db, 'UPDATE sarpras_aset SET jumlah=4294967294 WHERE id=1');
    $bulk_overflow = $ci->aset->add_quantity_to_room([
        'barang_id' => 1,
        'ruangan_id' => 1,
        'kode_aset' => 'BULK-OVERFLOW-TEST',
        'jumlah' => 2,
        'tahun_perolehan' => 2026,
        'kondisi' => 'BAIK',
        'status_aset' => 'AKTIF',
    ], 2);
    verify(!$bulk_overflow['success'] && $bulk_overflow['reason'] === 'quantity_limit'
        && (int) $ci->aset->get_by_id(1)['jumlah'] === 4294967294,
        'Bulk inventory rejects quantity overflow without mutating existing data');
    verify($db->trans_rollback(), 'Rollback bulk inventory integration test transaction');
    verify($db->trans_begin(), 'Begin checked-row deletion integration test transaction');
    $blocked_delete = $ci->aset->delete_many([1, 3]);
    verify(!$blocked_delete['success'] && $blocked_delete['reason'] === 'has_history'
        && $ci->aset->get_by_id(3) !== null,
        'Checked-row deletion blocks the entire batch when an asset has history');
    $allowed_delete = $ci->aset->delete_many([3]);
    verify($allowed_delete['success'] && $allowed_delete['deleted'] === 1
        && $ci->aset->get_by_id(3) === null,
        'Checked-row deletion removes assets without history');
    verify($db->trans_rollback() && $ci->aset->get_by_id(3) !== null,
        'Checked-row deletion transaction can be rolled back atomically');
    fwrite(STDOUT, "PASS: $checks model integration checks with actual CI3 Loader/Query Builder.\n");
} catch (Throwable $exception) {
    $exitCode = 1;
    fwrite(STDERR, $created ? 'FAIL: ' . $exception->getMessage() . "\n" : 'FAIL: cannot initialize local test database; code ' . $exception->getCode() . "\n");
} finally {
    if ($db) { $db->trans_rollback(); $db->close(); }
    if ($created && $admin) {
        try {
            if (!$admin->query("DROP DATABASE `$database`")) {
                throw new RuntimeException('Database cleanup failed');
            }
            fwrite(STDOUT, "Disposable database removed.\n");
        }
        catch (Throwable $exception) { $exitCode=1; fwrite(STDERR, "Cleanup failed: remove $database manually.\n"); }
    }
    if ($admin) { $admin->close(); }
}
exit($exitCode);
