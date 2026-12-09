<?php
/** Integrasi permission/controller dengan DB lokal dan Loader/Query Builder asli. */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', dirname(__DIR__, 2) . '/system/');
define('APPPATH', dirname(__DIR__, 2) . '/application/');
define('VIEWPATH', APPPATH . 'views/');
define('ENVIRONMENT', 'testing');
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['HTTP_USER_AGENT'] = 'Sarpras local integration test';

class TestHttpException extends RuntimeException {}
class TestRedirectException extends RuntimeException {}
function &get_instance() { return $GLOBALS['sarpras_access_test_ci']; }
function log_message($level, $message) {}
function show_error($message, $status = 500, $heading = '') { throw new TestHttpException($message, $status); }
function show_404($page = '', $log = true) { throw new TestHttpException('Not found', 404); }
function redirect($uri = '', $method = 'auto', $code = null) { throw new TestRedirectException($uri); }
require_once BASEPATH . 'core/Common.php';
require_once BASEPATH . 'core/Controller.php';
require_once BASEPATH . 'core/Config.php';
require_once BASEPATH . 'core/Loader.php';
require_once BASEPATH . 'database/DB.php';
require_once APPPATH . 'controllers/User.php';
require_once APPPATH . 'controllers/Sarpras.php';
require_once APPPATH . 'controllers/sarpras/Module.php';
require_once APPPATH . 'controllers/Sarpras_module.php';

class TestSession
{
    public $data = [];
    public $flash = [];
    public function userdata($key) { return $this->data[$key] ?? null; }
    public function set_userdata($key, $value) { $this->data[$key] = $value; }
    public function unset_userdata($keys) { foreach ((array) $keys as $key) unset($this->data[$key]); }
    public function set_flashdata($key, $value) { $this->flash[$key] = $value; }
}
class TestInput
{
    public $verb = 'get';
    public $fields = [];
    public $ajax = true;
    public function method() { return $this->verb; }
    public function post($key) { return $this->fields[$key] ?? null; }
    public function is_ajax_request() { return $this->ajax; }
    public function ip_address() { return '127.0.0.1'; }
}
class TestOutput
{
    public $status = 200;
    public $content = '';
    public $headers = [];
    public function set_status_header($value) { $this->status=$value; return $this; }
    public function set_content_type($value) { $this->headers['type']=$value; return $this; }
    public function set_header($value) { $this->headers[]=$value; return $this; }
    public function set_output($value) { $this->content=$value; return $this; }
}
class TestUri
{
    public function segment($index) { return [1=>'sarpras',2=>'area'][$index] ?? null; }
    public function segment_array() { return ['user', 'guru']; }
}
class TestLoader extends CI_Loader
{
    public $views = [];
    public function view($view, $vars = [], $return = false) { $this->views[] = [$view,$vars]; return $this; }
}
function verify($condition, $message)
{
    global $checks;
    if (!$condition) { throw new RuntimeException($message); }
    $checks++;
}
function execute($db, $sql, $bindings = [])
{
    $result = $db->query($sql, $bindings ?: false);
    if ($result === false) { throw new RuntimeException('Fixture SQL error: ' . $db->error()['code']); }
    return $result;
}
function scalar($db, $sql)
{
    return array_values(execute($db,$sql)->row_array())[0];
}
function roles_for($ci, $username)
{
    $roles=$ci->User_model->get_user_roles($username);
    sort($roles);
    return $roles;
}
function request_as($ci, $id, $verb = 'get', $fields = [])
{
    $ci->session->data['user_id'] = $id;
    // Session sengaja berisi privilege tinggi yang belum tentu benar.
    $ci->session->data['level'] = 'administrator';
    $ci->session->data['roles'] = ['administrator','admin_sarpras'];
    $ci->session->data['username'] = 'stale_session_username';
    $ci->input->verb = $verb;
    $ci->input->fields = $fields;
    $ci->input->ajax = true;
    $ci->output = new TestOutput();
    $ci->session->flash = [];
    $ci->sarpras_access->refresh();
}

$host = getenv('SARPRAS_TEST_HOST') ?: 'localhost';
if (!in_array($host,['localhost','127.0.0.1','::1'],true)) { fwrite(STDERR,"Local host required.\n"); exit(1); }
$socket = getenv('SARPRAS_TEST_SOCKET') ?: '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
$user = getenv('SARPRAS_TEST_USER') ?: 'root';
$password = getenv('SARPRAS_TEST_PASSWORD') ?: '';
$port = (int) (getenv('SARPRAS_TEST_PORT') ?: 3306);
$database = 'test_sarpras_access_' . bin2hex(random_bytes(8));
$admin = null;
$db = null;
$created = false;
$checks = 0;
$exitCode = 0;

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $admin=mysqli_init();
    $admin->options(MYSQLI_OPT_CONNECT_TIMEOUT,5);
    $admin->real_connect($host,$user,$password,'',$port,$socket);
    $admin->query("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $created=true;
    $admin->select_db($database);
    $admin->query("CREATE TABLE users (id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL DEFAULT '',nama VARCHAR(100) NOT NULL DEFAULT '',level ENUM('administrator','guru','siswa','operator','kantin','orangtua') NOT NULL,aktif ENUM('0','1') NOT NULL,last_login DATETIME NULL,login_count INT NULL DEFAULT 0) ENGINE=InnoDB");
    $admin->query("CREATE TABLE tbl_role_akses (id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50) NOT NULL,role VARCHAR(50) NOT NULL,UNIQUE KEY user_role(username,role)) ENGINE=InnoDB");
    $admin->query("CREATE TABLE tbl_guru (guru_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,guru_nip VARCHAR(32) NOT NULL UNIQUE,guru_namalengkap VARCHAR(100) NULL,guru_mapel VARCHAR(100) NOT NULL DEFAULT '',status TINYINT NOT NULL DEFAULT 1) ENGINE=InnoDB");
    $admin->query("CREATE TABLE tbl_hakakases (hak_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,hak_nama VARCHAR(100) NOT NULL) ENGINE=InnoDB");
    $admin->query("INSERT INTO tbl_hakakases (hak_nama) VALUES ('guru'),('perpustakaan'),('koordinator'),('master'),('Kepala Sekolah'),('BP/BK'),('Pelatih'),('Wakasek'),('Pembina'),('Wakasek Kesiswaan')");
    $admin->query("CREATE TABLE tbl_activity_logs (id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,user_id VARCHAR(50),username VARCHAR(100),nama_user VARCHAR(150),role VARCHAR(50),action VARCHAR(100) NOT NULL,description TEXT,ip_address VARCHAR(45),user_agent TEXT,created_at DATETIME) ENGINE=InnoDB");
    mysqli_report(MYSQLI_REPORT_OFF);
    $params=['dbdriver'=>'mysqli','hostname'=>$host==='localhost'?$socket:$host,'username'=>$user,'password'=>$password,'database'=>$database,'port'=>$port,'dbprefix'=>'','pconnect'=>false,'db_debug'=>false,'cache_on'=>false,'char_set'=>'utf8mb4','dbcollat'=>'utf8mb4_general_ci','stricton'=>true,'save_queries'=>true];
    $db=DB($params,true);
    verify($db->conn_id instanceof mysqli,'CI adapter connected');
    $ci=(new ReflectionClass('User'))->newInstanceWithoutConstructor();
    $GLOBALS['sarpras_access_test_ci']=$ci;
    $ci->config=new CI_Config();
    $ci->session=new TestSession();
    $ci->input=new TestInput();
    $ci->output=new TestOutput();
    $ci->uri=new TestUri();
    $ci->db=$db;
    $ci->load=new TestLoader();
    $ci->load->helper('url');
    $ci->load->library('Sarpras_access');
    $ci->load->model('User_model');

    execute($db,"INSERT INTO users (id,username,nama,level,aktif) VALUES (1,'super','Super Test','administrator','1'),(2,'sarpras_admin','Admin Test','guru','1'),(3,'petugas','Petugas Test','guru','1'),(4,'viewer','Viewer Test','guru','1'),(5,'guru_biasa','Guru Test','guru','1'),(6,'nonaktif','Nonaktif','administrator','0'),(7,'siswa','Siswa','siswa','1'),(8,'operator','Operator','operator','1'),(9,'ortu','Ortu','orangtua','1'),(10,'kantin','Kantin','kantin','1'),(11,'edit_target','Target','guru','1')");
    execute($db,"INSERT INTO tbl_role_akses (username,role) VALUES ('sarpras_admin','admin_sarpras'),('petugas','petugas_sarpras'),('viewer','viewer_sarpras'),('siswa','admin_sarpras'),('operator','viewer_sarpras'),('ortu','admin_sarpras'),('kantin','admin_sarpras'),('edit_target','guru_umum'),('edit_target','bk'),('orphan','admin_sarpras')");
    $matrix=[
        1=>['view','manage_master','create_asset','update_asset','update_condition','move_asset','manage_roles'],
        2=>['view','manage_master','create_asset','update_asset','update_condition','move_asset'],
        3=>['view','create_asset','update_condition'],4=>['view'],5=>[],6=>[],7=>[],8=>['view'],9=>[],10=>[]
    ];
    foreach($matrix as $id=>$permissions){
        request_as($ci,$id);
        foreach($ci->config->item('permissions','sarpras') as $permission){
            verify($ci->sarpras_access->can($permission)===in_array($permission,$permissions,true),'Permission matrix '.$id.' / '.$permission);
        }
        verify(count($ci->sarpras_access->menu_items())===(in_array('view',$permissions,true)?8:0),'Menu visibility matches access');
        verify(!$ci->sarpras_access->can('unknown_permission'),'Unknown permission denied');
    }
    foreach([null,0,'1 OR 1=1',[],true,99999] as $invalid){request_as($ci,$invalid);verify($ci->sarpras_access->decision()===401,'Invalid/missing session identity denied');}
    request_as($ci,4);
    verify($ci->sarpras_access->current_user()['username']==='viewer','DB identity overrides stale session');
    verify(!array_key_exists('password',$ci->sarpras_access->current_user()),'Guard never returns credentials');
    execute($db,"DELETE FROM tbl_role_akses WHERE username='viewer'");
    request_as($ci,4);
    verify($ci->sarpras_access->decision()===403 && $ci->sarpras_access->menu_items()===[],'Revoked role applies on next request');
    execute($db,"INSERT INTO tbl_role_akses (username,role) VALUES ('viewer','viewer_sarpras')");
    execute($db,"UPDATE users SET aktif='0' WHERE id=4");
    request_as($ci,4);
    verify($ci->sarpras_access->decision()===403,'Nonactivation applies despite stale session');
    execute($db,"UPDATE users SET aktif='1',username='viewer_new' WHERE id=4");
    execute($db,"UPDATE tbl_role_akses SET username='viewer_new' WHERE username='viewer'");
    request_as($ci,4);
    verify($ci->sarpras_access->can('view') && $ci->sarpras_access->current_user()['username']==='viewer_new','Mutable username resolved via stable user ID');
    request_as($ci,1);
    $token=$ci->sarpras_access->form_token();
    verify(strlen($token)===64 && $token===$ci->sarpras_access->form_token(),'Stable cryptographic session form token');
    verify($ci->sarpras_access->valid_form_token($token),'Valid token accepted');
    foreach([null,[],str_repeat('0',64),substr($token,0,63)] as $bad){verify(!$ci->sarpras_access->valid_form_token($bad),'Invalid token rejected');}
    verify($ci->sarpras_access->validate_roles(null)===['guru_umum'],'Empty form retains default role');
    verify($ci->sarpras_access->validate_roles(['guru_umum','viewer_sarpras','viewer_sarpras'])===['guru_umum','viewer_sarpras'],'Duplicate role submission deduplicated');
    verify($ci->sarpras_access->validate_roles(['perpustakaan','koordinator','master','pelatih','wakasek_kesiswaan','viewer_sarpras'])===['perpustakaan','koordinator','master','pelatih','wakasek_kesiswaan','viewer_sarpras'],'Dynamic existing roles remain compatible with Sarpras form');
    foreach(['admin_sarpras',[[]],['UNKNOWN'],['ADMIN_SARPRAS']] as $bad){
        try{$ci->sarpras_access->validate_roles($bad);throw new LogicException('Invalid roles accepted');}
        catch(InvalidArgumentException $exception){verify(true,'Malformed/unknown roles rejected');}
    }

    // Controller form existing: tidak boleh berubah pada request yang ditolak.
    foreach(['update_guru','simpan_guru'] as $method){
        request_as($ci,1,'post',['username'=>'edit_target','roles'=>['admin_sarpras']]);
        $ci->$method();
        verify($ci->output->status===403 && roles_for($ci,'edit_target')===['bk','guru_umum'],'Missing CSRF token blocks '.$method);
        request_as($ci,4,'post',['username'=>'edit_target','roles'=>['admin_sarpras'],'sarpras_form_token'=>$token]);
        $ci->$method();
        verify($ci->output->status===403,'Viewer cannot submit role form '.$method);
        request_as($ci,6,'post',['username'=>'edit_target','roles'=>['admin_sarpras'],'sarpras_form_token'=>$token]);
        $ci->$method();
        verify($ci->output->status===403,'Inactive administrator cannot submit '.$method);
        request_as($ci,1,'get',['sarpras_form_token'=>$token]);
        $ci->$method();
        verify($ci->output->status===405 && in_array('Allow: POST',$ci->output->headers,true),'Role form GET rejected '.$method);
    }
    request_as($ci,1,'post',['username'=>'edit_target','roles'=>['guru_umum','bk','viewer_sarpras'],'aktif'=>'on','sarpras_form_token'=>$token]);
    try{$ci->update_guru();}catch(TestRedirectException $exception){verify($exception->getMessage()==='user/guru','Update returns to existing account page');}
    verify(roles_for($ci,'edit_target')===['bk','guru_umum','viewer_sarpras'],'Existing and new roles persist together');
    verify(scalar($db,"SELECT level FROM users WHERE username='edit_target'")==='guru','Sarpras role does not create new account level');
    $audit=execute($db,"SELECT * FROM tbl_activity_logs WHERE action='SARPRAS_ROLE_UPDATED'")->row_array();
    $description=json_decode($audit['description'],true);
    verify($audit['user_id']==='1' && $audit['username']==='super' && $description['after']===['viewer_sarpras'],'Audit records authoritative actor and grants');
    request_as($ci,11);
    verify($ci->sarpras_access->can('view') && !$ci->sarpras_access->can('create_asset'),'Saved role affects next request');
    request_as($ci,1,'post',['username'=>'edit_target','roles'=>['guru_umum','bk','viewer_sarpras'],'aktif'=>'on','sarpras_form_token'=>$token]);
    try{$ci->update_guru();}catch(TestRedirectException $exception){}
    verify((int)scalar($db,'SELECT COUNT(*) FROM tbl_activity_logs')===1,'Unchanged Sarpras grants do not create duplicate audit');
    request_as($ci,1,'post',['username'=>'edit_target','roles'=>['admin','petugas_sarpras'],'aktif'=>'on','sarpras_form_token'=>$token]);
    try{$ci->update_guru();}catch(TestRedirectException $exception){}
    verify(scalar($db,"SELECT level FROM users WHERE username='edit_target'")==='guru','Legacy admin role remains compatible with actual users.level enum');
    request_as($ci,11);
    verify($ci->sarpras_access->can('create_asset') && !$ci->sarpras_access->can('update_asset'),'Petugas cannot edit general asset metadata');
    request_as($ci,1,'post',['username'=>'edit_target','roles'=>['guru_umum'],'aktif'=>'on','sarpras_form_token'=>$token]);
    try{$ci->update_guru();}catch(TestRedirectException $exception){}
    request_as($ci,11);
    verify(!$ci->sarpras_access->can('view'),'Role removal takes effect without relogin');
    request_as($ci,1,'post',['username'=>'missing_account','roles'=>['viewer_sarpras'],'aktif'=>'on','sarpras_form_token'=>$token]);
    try{$ci->update_guru();throw new LogicException('Missing target accepted');}
    catch(TestHttpException $exception){verify($exception->getCode()===404,'Nonexistent target cannot create orphan roles');}
    request_as($ci,1,'post',['username'=>'edit_target','roles'=>'viewer_sarpras','aktif'=>'on','sarpras_form_token'=>$token]);
    try{$ci->update_guru();throw new LogicException('Malformed role accepted');}
    catch(TestHttpException $exception){verify($exception->getCode()===400,'Malformed role form rejected');}

    // Log gagal harus membatalkan assignment dalam transaksi yang sama.
    execute($db,'RENAME TABLE tbl_activity_logs TO tbl_activity_logs_hidden');
    request_as($ci,1,'post',['username'=>'edit_target','roles'=>['admin_sarpras'],'aktif'=>'on','sarpras_form_token'=>$token]);
    try{$ci->update_guru();}catch(TestRedirectException $exception){}
    verify($ci->User_model->get_user_roles('edit_target')===['guru_umum'],'Audit failure rolls back role update');
    verify(isset($ci->session->flash['error']) && !isset($ci->session->flash['success']),'Failed transaction reports error');
    execute($db,'RENAME TABLE tbl_activity_logs_hidden TO tbl_activity_logs');
    // Request baru memakai adapter baru setelah transaksi gagal dalam strict mode.
    $db->close();$db=DB($params,true);$ci->db=$db;

    $legacy_sarpras=(new ReflectionClass('Sarpras'))->newInstanceWithoutConstructor();
    try{$legacy_sarpras->module();throw new LogicException('Legacy module route did not redirect');}
    catch(TestRedirectException $exception){verify($exception->getMessage()==='sarpras/dashboard','Legacy Sarpras URL redirects to dashboard instead of itself');}

    request_as($ci,99999);$ci->input->ajax=false;
    try{$ci->sarpras_access->require_permission('view');throw new LogicException('Stale session identity accepted');}
    catch(TestRedirectException $exception){verify($exception->getMessage()==='auth','Stale identity returns to login');}
    foreach(['user_id','level','username','roles','current_role'] as $key){
        verify(!array_key_exists($key,$ci->session->data),'Stale session key cleared: '.$key);
    }

    // Halaman menu dan direct controller menggunakan guard yang sama.
    $module=(new ReflectionClass('Sarpras_module'))->newInstanceWithoutConstructor();
    foreach(['load','input','output','sarpras_access'] as $property){$module->$property =& $ci->$property;}
    request_as($ci,4);
    foreach($ci->config->item('menu','sarpras') as $section=>$item){
        $ci->load->views=[];$module->index($section);
        verify(array_column($ci->load->views,0)===['head','sarpras/module','footer'],'Authorized route renders existing template '.$section);
        verify($ci->load->views[1][1]['title']===$item['label'],'Route labels match menu');
    }
    request_as($ci,5);$ci->load->views=[];$module->index('area');
    verify($ci->output->status===403 && $ci->load->views===[],'Direct controller cannot bypass permissions');
    request_as($ci,null);$module->index('dashboard');
    verify($ci->output->status===401 && json_decode($ci->output->content,true)['success']===false,'AJAX guest returns JSON 401');
    request_as($ci,null);$ci->input->ajax=false;
    try{$module->index('dashboard');throw new LogicException('Guest HTML accepted');}
    catch(TestRedirectException $exception){verify($exception->getMessage()==='auth','HTML guest goes to existing login');}
    request_as($ci,4);
    try{$module->index('unrecognized');throw new LogicException('Unknown section accepted');}
    catch(TestHttpException $exception){verify($exception->getCode()===404,'Unknown section returns 404');}
    request_as($ci,4,'post');
    try{$module->index('area');throw new LogicException('POST page accepted');}
    catch(TestHttpException $exception){verify($exception->getCode()===405,'Placeholder cannot accept write requests');}

    $renderer=new CI_Loader();
    request_as($ci,4);
    $html=$renderer->view('sarpras/partials/sidebar',['sarpras_menu'=>$ci->sarpras_access->menu_items()],true);
    verify(strpos($html,'SARANA PRASARANA')!==false && substr_count($html,'aria-current="page"')===1 && substr_count($html,'class="sidebar-link ')===9,'Sidebar renders all links with active state');
    request_as($ci,5);
    verify(trim($renderer->view('sarpras/partials/sidebar',['sarpras_menu'=>$ci->sarpras_access->menu_items()],true))==='','Unauthorized menu renders nothing');
    $html=$renderer->view('sarpras/partials/role_options',['sarpras_role_options'=>$ci->sarpras_access->role_options(),'sarpras_selected_roles'=>['viewer_sarpras'],'sarpras_role_prefix'=>'test-edit'],true);
    verify(substr_count($html,'name="roles[]"')===3 && substr_count($html,'checked')===1,'Role form renders all options and saved selection');

    // Uji halaman akun lengkap agar partial tidak hanya lulus saat dipanggil sendiri.
    execute($db,"INSERT INTO tbl_guru (guru_nip,guru_namalengkap) VALUES ('edit_target','Target Guru')");
    execute($db,"INSERT INTO tbl_hakakases (hak_nama) VALUES ('Admin Sarpras')");
    request_as($ci,1,'post',['username'=>'edit_target','roles'=>['guru_umum','perpustakaan','wakasek_kesiswaan','viewer_sarpras'],'aktif'=>'on','sarpras_form_token'=>$token]);
    try{$ci->update_guru();}catch(TestRedirectException $exception){}
    verify(roles_for($ci,'edit_target')===['guru_umum','perpustakaan','viewer_sarpras','wakasek_kesiswaan'],'Saving Sarpras role retains selected dynamic existing roles');
    verify(scalar($db,"SELECT aktif FROM users WHERE username='edit_target'")==='1','Saving role retains active account status');
    request_as($ci,1);
    $ci->load->views=[];
    $ci->guru();
    $accountData=$ci->load->views[1][1];
    verify(isset($accountData['sarpras_role_options']['admin_sarpras']) && $accountData['sarpras_form_token']===$token,'Account controller passes Sarpras role options and token to actual view');
    $originalLoader=$ci->load;
    $ci->load=$renderer;
    $html=$renderer->view('list_pengguna_guru',$accountData,true);
    $ci->load=$originalLoader;
    $dom=new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    $xpath=new DOMXPath($dom);
    foreach(['simpan_guru','update_guru'] as $endpoint){
        $forms=$xpath->query('//form[contains(@action,"user/'.$endpoint.'")]');
        verify($forms->length===1,'Full page contains account form '.$endpoint);
        foreach($forms as $form){
            verify($xpath->query('ancestor::div[contains(@class,"modal-dialog")][1][contains(@class,"modal-dialog-scrollable")]',$form)->length===1,'Account dialog scrolls '.$endpoint);
            verify($xpath->query('.//input[@name="sarpras_form_token" and @value="'.$token.'"]',$form)->length===1,'Actual account form has token '.$endpoint);
            foreach(['admin_sarpras','petugas_sarpras','viewer_sarpras','perpustakaan','wakasek_kesiswaan'] as $role){
                verify($xpath->query('.//input[@name="roles[]" and @value="'.$role.'"]',$form)->length===1,'Actual account form offers role '.$endpoint.' / '.$role);
            }
            verify($xpath->query('.//input[@value="viewer_sarpras" and @checked]',$form)->length===($endpoint==='update_guru'?1:0),'Saved Sarpras selection appears only in edit form '.$endpoint);
        }
    }
    $sidebarSource=file_get_contents(APPPATH.'views/head.php');
    verify(strpos($sidebarSource,"view('sarpras/partials/sidebar'")!==false,'Active dynamic sidebar includes guarded Sarpras menu');
    include APPPATH.'config/routes.php';
    foreach($ci->config->item('menu','sarpras') as $section=>$item){verify($route[$item['url']]==='sarpras_module/index/'.$section,'Every menu URL resolves to guarded controller');}
    verify($route['sarpras']==='sarpras_module/index/dashboard','Short root URL resolves');
    execute($db,'RENAME TABLE tbl_role_akses TO tbl_role_akses_hidden');
    $db->db_debug=true;
    request_as($ci,4);$ci->load->views=[];$module->index('area');
    verify($ci->output->status===503 && $ci->load->views===[],'Role storage failure closes access');
    verify($db->db_debug===true,'Guard restores database debug setting');
    $db->db_debug=false;
    execute($db,'RENAME TABLE tbl_role_akses_hidden TO tbl_role_akses');
    request_as($ci,4);verify($ci->sarpras_access->can('view'),'Access recovers after storage restoration');
    verify((int)scalar($db,"SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND LEFT(TABLE_NAME,8)='sarpras_'")===0,'Menu/permission work before Sarpras migration is applied');
    fwrite(STDOUT,"PASS: $checks access/controller integration checks.\n");
} catch (Throwable $exception) {
    $exitCode=1;
    fwrite(STDERR,$created?'FAIL: '.$exception->getMessage()."\n":'FAIL: cannot initialize local database; code '.$exception->getCode()."\n");
} finally {
    if($db){$db->trans_rollback();$db->close();}
    if($created&&$admin){
        if($admin->query("DROP DATABASE `$database`")){fwrite(STDOUT,"Disposable database removed.\n");}
        else{$exitCode=1;fwrite(STDERR,"Cleanup failed: remove $database manually.\n");}
    }
    if($admin){$admin->close();}
}
exit($exitCode);
