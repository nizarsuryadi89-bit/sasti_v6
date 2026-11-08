<?php
declare(strict_types=1);

define('BASEPATH', __DIR__ . '/../../system/');
function verify(bool $condition, string $message): void { if (!$condition) throw new RuntimeException($message); echo "PASS: {$message}\n"; }
function &get_instance() { return $GLOBALS['patas_test_ci']; }
require_once __DIR__ . '/../../application/libraries/Patas_ai_authorization.php';
require_once __DIR__ . '/../../application/libraries/Patas_ai_tool_registry.php';

class FakeResult {
    private $rows; public function __construct(array $rows){$this->rows=$rows;}
    public function result_array(){return $this->rows;} public function row_array(){return $this->rows[0]??null;}
    public function num_rows(){return count($this->rows);} public function free_result(){}
}
class FakeDb {
    public $table=''; public $wheres=[];
    public function select($v){return $this;} public function distinct(){return $this;}
    public function from($v){$this->table=explode(' ',$v)[0];return $this;}
    public function join($a,$b=null,$c=null){return $this;}
    public function where($k,$v=null){$this->wheres[$k]=$v;return $this;}
    public function limit($v){return $this;}
    public function get(){
        $rows=[];
        if($this->table==='tbl_rombel' && isset($this->wheres['r.walikelas_id'])) $rows=[['rombel_id'=>33]];
        if($this->table==='tbl_jadwal' && isset($this->wheres['j.guru_id'])) $rows=[['rombel_id'=>33],['rombel_id'=>34]];
        if($this->table==='tbl_rombel' && isset($this->wheres['r.gurubp_id'])) $rows=[['rombel_id'=>33]];
        if($this->table==='tbl_siswa' && isset($this->wheres['nim'])) {
            $fixtures=['A'=>['nim'=>'A','rombel_id'=>33,'gurubp_id'=>7],'B'=>['nim'=>'B','rombel_id'=>34,'gurubp_id'=>8]];
            $rows=isset($fixtures[$this->wheres['nim']])?[$fixtures[$this->wheres['nim']]]:[];
        }
        $this->table='';$this->wheres=[];return new FakeResult($rows);
    }
}
class FakeLoad { public function library($name){} }
class FakeAccess {
    public $context=null; public function can_access(){return $this->context!==null;}
    public function user_context(){return $this->context;}
}
class TestRegistry extends Patas_ai_tool_registry {
    public function __construct(){}
    public function validateForTest($tool,array $params){return $this->validate_parameters($tool,$params);}
}

$ci=(object)['load'=>new FakeLoad(),'db'=>new FakeDb(),'patas_ai_access'=>new FakeAccess()];
$GLOBALS['patas_test_ci']=$ci;
$auth=new Patas_ai_authorization();

verify($auth->authorize('get_current_user_context',[])['code']==='UNAUTHENTICATED','Guest receives UNAUTHENTICATED');

$ci->patas_ai_access->context=['user_id'=>1,'nama'=>'Student A','role'=>'siswa','guru_id'=>null,'siswa_id'=>'A','kelas_id'=>33,'wali_kelas_id'=>7];
verify($auth->authorize('get_lateness_summary',['student_id'=>'A'])['allowed']===true,'Student A may request own lateness');
verify($auth->authorize('get_lateness_summary',['student_id'=>'B'])['code']==='FORBIDDEN','Student A cannot request Student B');

$ci->patas_ai_access->context=['user_id'=>2,'nama'=>'Wali','role'=>'walikelas','guru_id'=>7,'siswa_id'=>null,'kelas_id'=>33,'wali_kelas_id'=>7];
verify($auth->authorize('get_class_summary',['kelas_id'=>33])['allowed']===true,'Wali kelas may request assigned class');
verify($auth->authorize('get_class_summary',['kelas_id'=>34])['code']==='FORBIDDEN','Wali kelas cannot request another class');

$registry=new TestRegistry();
$invalid=$registry->validateForTest('get_lateness_summary',['kelas_id'=>'1 OR 1=1']);
verify($invalid['valid']===false && strpos($invalid['message'],'kelas_id')!==false,'SQL-like kelas_id is INVALID_PARAMETER');
$unknown=$registry->validateForTest('get_lateness_summary',['where'=>'1=1']);
verify($unknown['valid']===false,'Unknown SQL-style parameter is rejected');
$range=$registry->validateForTest('get_lateness_summary',['date_from'=>'2026-01-01','date_to'=>'2026-03-01']);
verify($range['valid']===false,'Date range over 31 days is rejected');

echo "PatasAI controlled tool authorization test completed.\n";
