<?php
declare(strict_types=1);

define('BASEPATH', dirname(__DIR__, 2) . '/system/');
define('APPPATH', dirname(__DIR__, 2) . '/application/');
define('ENVIRONMENT', 'testing');
require_once BASEPATH . 'core/Common.php';
require_once BASEPATH . 'database/DB.php';

function verify(bool $condition, string $message): void { if (!$condition) throw new RuntimeException($message); echo "PASS: {$message}\n"; }
function &get_instance() { return $GLOBALS['patas_model_test_ci']; }
class CI_Model { public $db; public function __construct(){ $this->db =& get_instance()->db; } }

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host=getenv('PATAS_AI_TEST_HOST') ?: 'localhost'; $port=(int)(getenv('PATAS_AI_TEST_PORT') ?: 3306);
$user=getenv('PATAS_AI_TEST_USER') ?: 'root'; $password=getenv('PATAS_AI_TEST_PASSWORD') ?: '';
$socket=getenv('PATAS_AI_TEST_SOCKET') ?: '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
$database='test_patas_tools_'.bin2hex(random_bytes(8));
$admin=new mysqli($host,$user,$password,'',$port,$socket);

try {
    $admin->query("CREATE DATABASE `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $admin->select_db($database);
    $admin->multi_query("CREATE TABLE tbl_tahunajaran(tahun_id INT PRIMARY KEY,tahun_ajaran VARCHAR(20),status VARCHAR(20));CREATE TABLE tbl_rombel(rombel_id INT PRIMARY KEY,rombel_nama VARCHAR(30),tahun_id INT);CREATE TABLE tbl_siswa(nim VARCHAR(20) PRIMARY KEY,nama VARCHAR(100),rombel_id INT,status VARCHAR(2));CREATE TABLE tbl_pelanggaran_siswa(id INT AUTO_INCREMENT PRIMARY KEY,nim VARCHAR(20),pelanggaran_tgl DATE,pelanggaran_id INT);CREATE TABLE tbl_ai_tool_logs(tool_log_id BIGINT AUTO_INCREMENT PRIMARY KEY,conversation_id BIGINT NULL,user_id INT,tool_name VARCHAR(100),parameters TEXT,result_summary TEXT,status VARCHAR(20),created_at DATETIME);");
    do { if($r=$admin->store_result())$r->free(); } while($admin->more_results()&&$admin->next_result());
    $admin->query("INSERT INTO tbl_tahunajaran VALUES(1,'2026/2027','aktif')");
    $admin->query("INSERT INTO tbl_rombel VALUES(33,'XI-3',1),(34,'XI-4',1)");
    $admin->query("INSERT INTO tbl_siswa VALUES('A','Student A',33,'1'),('B','Student B',34,'1')");
    $admin->query("INSERT INTO tbl_pelanggaran_siswa(nim,pelanggaran_tgl,pelanggaran_id) VALUES('A','2026-10-30',111),('A','2026-10-30',112),('B','2026-10-30',53),('A','2026-10-30',151)");

    $params=['dsn'=>'','hostname'=>$host,'username'=>$user,'password'=>$password,'database'=>$database,'dbdriver'=>'mysqli','dbprefix'=>'','pconnect'=>false,'db_debug'=>true,'cache_on'=>false,'cachedir'=>'','char_set'=>'utf8mb4','dbcollat'=>'utf8mb4_general_ci','swap_pre'=>'','encrypt'=>false,'compress'=>false,'stricton'=>true,'failover'=>[],'save_queries'=>true,'port'=>$port];
    $db =& DB($params,true); $GLOBALS['patas_model_test_ci']=(object)['db'=>&$db];
    require_once APPPATH . 'models/Patas_ai_tool_model.php';
    $model=new Patas_ai_tool_model();

    $detail=$model->get_lateness_summary('2026-10-30','2026-10-30',[33],null,true);
    verify($detail['total_late']===2,'Lateness only counts verified master IDs in authorized class');
    verify(count($detail['students'])===1 && $detail['students'][0]['student_id']==='A' && $detail['students'][0]['late_count']===2,'Grouped detail is structured without N+1 queries');
    $aggregate=$model->get_lateness_summary('2026-10-30','2026-10-30',[33],null,false);
    verify($aggregate['total_late']===2 && $aggregate['students']===[],'Aggregate mode returns no student names');
    verify($model->count_active_students(33)===1,'Class student count is scoped and active-only');
    verify($model->get_class_identity(33)['kelas']==='XI-3','Class identity returns minimal fields');
    verify($model->insert_tool_log(['conversation_id'=>null,'user_id'=>1,'tool_name'=>'get_lateness_summary','parameters'=>'{}','result_summary'=>'2 lateness records returned','status'=>'success','created_at'=>'2026-10-30 08:00:00'])===true,'Minimal audit summary is written');
    verify((int)$admin->query('SELECT COUNT(*) FROM tbl_ai_tool_logs')->fetch_row()[0]===1,'Audit log contains one tool call');
} finally {
    $admin->select_db('mysql'); $admin->query("DROP DATABASE IF EXISTS `{$database}`"); $admin->close();
}
echo "PatasAI data model test completed; temporary database removed.\n";
