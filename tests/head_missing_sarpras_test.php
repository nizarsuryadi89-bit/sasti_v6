<?php
// Render the actual shared header with CodeIgniter's Loader and no Sarpras files.
// No database connection or application credentials are used.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$project = dirname(__DIR__) . '/';
define('BASEPATH', $project . 'system/');
define('APPPATH', __DIR__ . '/fixtures/without-sarpras/');
define('VIEWPATH', $project . 'application/views/');
function &get_instance() { return $GLOBALS['header_test_ci']; }
function log_message($level, $message) {}
function base_url($path = '') { return 'https://example.test/' . $path; }
function site_url($path = '') { return base_url($path); }
function html_escape($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
require BASEPATH . 'core/Common.php';
require BASEPATH . 'core/Loader.php';
class HeaderTestSession {
    public function userdata($key) {
        return ['user_id' => 1, 'level' => 'administrator', 'current_role' => 'administrator',
            'nama' => 'Test Admin', 'username' => 'test', 'roles' => ['administrator']][$key] ?? null;
    }
    public function flashdata($key) { return null; }
}
class HeaderTestUri {
    public function segment_array() { return ['akademik']; }
}
class HeaderTestDb {
    public function select($fields) { return $this; }
    public function get($table) { return $this; }
    public function query($sql) { return $this; }
    public function row() { return (object) ['sekolah' => 'Test School']; }
    public function result() { return []; }
}
class HeaderTestLoader extends CI_Loader {
    public function library($library, $params = null, $object_name = null) {
        throw new RuntimeException('Attempted to load an unavailable library: ' . $library);
    }
}
$header_test_ci = (object) ['session' => new HeaderTestSession(), 'uri' => new HeaderTestUri(), 'db' => new HeaderTestDb()];
$header_test_ci->load = new HeaderTestLoader();
$html = $header_test_ci->load->view('head', [], true);
foreach (['rel="manifest"', 'Lihat Profile', 'btnLogout', 'SIDEBAR DESKTOP TOGGLE'] as $expected) {
    if (strpos($html, $expected) === false) throw new RuntimeException('Header did not finish rendering: ' . $expected);
}
if (strpos($html, 'collapseSarpras') !== false) throw new RuntimeException('Unavailable Sarpras menu rendered');
echo "Shared header renders completely without the optional Sarpras module.\n";
