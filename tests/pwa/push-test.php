<?php
// No database, credentials or external network needed.
define('BASEPATH', __DIR__);
define('APPPATH', dirname(__DIR__, 2) . '/application/');
require APPPATH . 'libraries/Pwa_push.php';
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }
function encoded($value) { return rtrim(strtr(base64_encode($value), '+/', '-_'), '='); }
$valid = array('endpoint' => 'https://fcm.googleapis.com/fcm/send/example', 'keys' => array(
    'p256dh' => encoded(chr(4) . str_repeat('x', 64)), 'auth' => encoded(str_repeat('a', 16))
));
check(Pwa_push::valid_subscription($valid), 'Valid subscription rejected');
foreach (array('https://localhost/a', 'http://fcm.googleapis.com/a', 'https://fcm.googleapis.com.evil.test/a',
    'https://user@fcm.googleapis.com/a', 'https://fcm.googleapis.com:444/a', 'https://127.0.0.1/a',
    'https://fcm.googleapis.com/a#fragment', 'https://evilpush.apple.com/a') as $url) {
    $data = $valid; $data['endpoint'] = $url;
    check(!Pwa_push::valid_subscription($data), 'Unsafe endpoint accepted: ' . $url);
}
foreach (array('https://updates.push.services.mozilla.com/wpush/v2/id', 'https://web.push.apple.com/id', 'https://wns2.notify.windows.com/id') as $url) {
    $data = $valid; $data['endpoint'] = $url;
    check(Pwa_push::valid_subscription($data), 'Browser endpoint rejected');
}
$data = $valid; $data['keys']['p256dh'] = encoded(str_repeat('x', 65));
check(!Pwa_push::valid_subscription($data), 'Invalid EC point accepted');
$data = $valid; $data['keys']['auth'] = encoded(str_repeat('a', 15));
check(!Pwa_push::valid_subscription($data), 'Invalid auth key length accepted');
check(!Pwa_push::valid_subscription(null), 'Null subscription accepted');

class TestSession {
    public $data = array();
    public function userdata($key) { return $this->data[$key] ?? null; }
    public function set_userdata($key, $value) { $this->data[$key] = $value; }
    public function unset_userdata($key) { unset($this->data[$key]); }
}
class TestInput {
    public $verb = 'post', $token = '', $raw_input_stream = '';
    public function method() { return $this->verb; }
    public function get_request_header($key) { return $this->token; }
}
class TestOutput {
    public $status = 200, $body;
    public function set_status_header($status) { $this->status = $status; return $this; }
    public function set_content_type($type) { return $this; }
    public function set_header($header) { return $this; }
    public function set_output($body) { $this->body = json_decode($body, true); return $this; }
}
class TestPush extends Pwa_push {
    public function __construct() {}
    public function enabled() { return true; }
    public function public_key() { return 'PUBLIC'; }
}
class TestModel {
    public $saved = array(), $removed = array();
    public function ready() { return true; }
    public function save_subscription($id, $data) { $this->saved[] = $id; return hash('sha256', $data['endpoint']); }
    public function remove_subscription($id, $hash) { $this->removed[] = array($id, $hash); }
}
class TestLoader {
    private $controller;
    public function __construct($controller) { $this->controller = $controller; }
    public function library($name) { $this->controller->pwa_push = new TestPush(); }
    public function model($name) {}
}
#[AllowDynamicProperties]
class CI_Controller {
    public function __construct() {
        $this->session = new TestSession(); $this->input = new TestInput(); $this->output = new TestOutput();
        $this->load = new TestLoader($this); $this->Pwa_model = new TestModel();
    }
}
require APPPATH . 'controllers/Pwa.php';
$controller = new Pwa();
$controller->subscribe();
check($controller->output->status === 401, 'Anonymous subscription accepted');
$controller = new Pwa();
$controller->session->data = array('user_id' => 42, 'pwa_csrf' => 'session-token');
$controller->input->raw_input_stream = json_encode($valid);
$controller->subscribe();
check($controller->output->status === 403, 'Subscription without CSRF accepted');
$controller->input->token = 'session-token';
$controller->input->verb = 'get';
$controller->subscribe();
check($controller->output->status === 403 && !$controller->Pwa_model->saved, 'GET changed subscription');
$controller->input->verb = 'post';
$controller->subscribe();
check($controller->output->status === 200 && $controller->Pwa_model->saved === array(42), 'Subscription not bound to authenticated account');
$controller->unsubscribe();
check($controller->Pwa_model->removed[0][0] === 42, 'Unsubscribe not scoped to authenticated account');
$controller->input->raw_input_stream = str_repeat('x', 5000);
$controller->subscribe();
check($controller->output->status === 422, 'Oversize subscription accepted');
echo "Push endpoint validation, authentication and CSRF checks passed.\n";
