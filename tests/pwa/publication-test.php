<?php
define('BASEPATH', __DIR__);
define('APPPATH', dirname(__DIR__, 2) . '/application/');
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }
function redirect($url) {}
function show_404() { throw new RuntimeException('404'); }
function show_error($text, $status) { throw new RuntimeException((string) $status); }
class PublicationSession {
    public function userdata($key) { return array('user_id' => 1, 'level' => 'admin', 'nama' => 'Admin', 'pengumuman_csrf' => 'token')[$key] ?? null; }
    public function set_flashdata($key, $text) {}
}
class PublicationInput {
    public $values = array();
    public function method() { return 'post'; }
    public function post($key) { return $this->values[$key] ?? null; }
}
class PublicationModel {
    public $previous = null;
    public function get_by_id($id) { return $this->previous; }
    public function insert($data) { return true; }
    public function update($id, $data) { return true; }
}
class PublicationPush {
    public $jobs = array();
    public function enqueue($id, $target) { $this->jobs[] = array($id, $target); }
}
class PublicationDB { public function insert_id() { return 17; } }
class PublicationLoader { public function model($name) {} public function library($name) {} }
#[AllowDynamicProperties]
class CI_Controller {
    public function __construct() {
        $this->session = new PublicationSession(); $this->input = new PublicationInput();
        $this->load = new PublicationLoader(); $this->Pengumuman_model = new PublicationModel();
        $this->pwa_push = new PublicationPush(); $this->db = new PublicationDB();
    }
}
require APPPATH . 'controllers/Pengumuman.php';
$cases = array(
    array(null, 'aktif', true), array(null, 'nonaktif', false),
    array(array('status' => 'nonaktif'), 'aktif', true),
    array(array('status' => 'aktif'), 'aktif', false),
    array(array('status' => 'aktif'), 'nonaktif', false)
);
foreach ($cases as $case) {
    $controller = new Pengumuman();
    $controller->Pengumuman_model->previous = $case[0];
    $controller->input->values = array('id' => $case[0] ? 9 : null, 'judul' => 'Test', 'isi' => 'Test',
        'tipe' => 'akademik', 'status' => $case[1], 'target_level' => 'siswa', 'pengumuman_csrf' => 'token');
    $controller->simpan();
    check((bool) $controller->pwa_push->jobs === $case[2], 'Incorrect publication trigger');
    if ($case[2]) check($controller->pwa_push->jobs[0] === array($case[0] ? 9 : 17, 'siswa'), 'Wrong publication/target queued');
}
$controller = new Pengumuman();
try { $controller->simpan(); throw new RuntimeException('Missing CSRF accepted'); }
catch (RuntimeException $error) { check($error->getMessage() === '403', 'Missing CSRF did not fail closed'); }
echo "Publication lifecycle and CSRF checks passed; no database writes.\n";
