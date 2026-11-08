<?php
// Uses actual subscription objects and a fake transport; never sends to a device.
if (PHP_VERSION_ID < 80200) { fwrite(STDERR, "Gunakan PHP 8.2+.\n"); exit(1); }
define('BASEPATH', __DIR__);
define('APPPATH', dirname(__DIR__, 2) . '/application/');
require APPPATH . 'libraries/Pwa_push.php';
function check($value, $message) { if (!$value) throw new RuntimeException($message); }
function log_message($level, $message) {}
function site_url($path) { return 'https://school.test/sasti_v6/' . $path; }
function &get_instance() { return $GLOBALS['ci']; }
class SenderConfig {
    public function load($name, $section) {}
    public function item($name) { return array('enabled' => true, 'public_key' => 'public', 'private_key' => 'private', 'subject' => 'mailto:test@example.test'); }
}
class SenderLoader { public function model($name) {} }
class SenderModel {
    public $jobs = array(), $completed = array(), $removed = array(), $retried = array();
    public function ready() { return true; }
    public function pending() { return $this->jobs; }
    public function complete($id) { $this->completed[] = $id; }
    public function remove_by_id($id) { $this->removed[] = $id; }
    public function retry($job) { $this->retried[] = $job['id']; }
}
class SenderReport {
    private $state;
    public function __construct($state) { $this->state = $state; }
    public function isSuccess() { return $this->state === 'ok'; }
    public function isSubscriptionExpired() { return $this->state === 'expired'; }
}
class SenderTransport {
    public $sent = array();
    public function setReuseVAPIDHeaders($value) {}
    public function sendOneNotification($subscription, $payload) {
        $this->sent[] = json_decode($payload, true);
        check($subscription->getContentEncoding() === 'aes128gcm', 'Legacy encryption selected');
        $url = $subscription->getEndpoint();
        return new SenderReport(strpos($url, '/expired') !== false ? 'expired' : (strpos($url, '/retry') !== false ? 'retry' : 'ok'));
    }
}
class TestSender extends Pwa_push {
    public $transport;
    protected function create_sender() { return $this->transport; }
}
$model = new SenderModel();
$base = array('pengumuman_id' => 11, 'status' => 'aktif', 'level' => 'siswa', 'target_level' => 'siswa', 'user_active' => 1,
    'attempts' => 0, 'endpoint' => 'https://fcm.googleapis.com/send/ok',
    'p256dh' => rtrim(strtr(base64_encode(chr(4) . str_repeat('x', 64)), '+/', '-_'), '='),
    'auth' => rtrim(strtr(base64_encode(str_repeat('a', 16)), '+/', '-_'), '='));
for ($i = 1; $i <= 7; $i++) $model->jobs[] = array_merge($base, array('id' => $i, 'subscription_id' => $i));
$model->jobs[1]['target_level'] = 'guru';
$model->jobs[2]['status'] = 'nonaktif';
$model->jobs[3]['user_active'] = 0;
$model->jobs[4]['endpoint'] = 'https://fcm.googleapis.com/send/expired';
$model->jobs[5]['endpoint'] = 'https://fcm.googleapis.com/send/retry';
$model->jobs[6]['endpoint'] = 'https://127.0.0.1/send';
$ci = (object) array('config' => new SenderConfig(), 'load' => new SenderLoader(), 'Pwa_model' => $model);
$sender = new TestSender();
$sender->transport = new SenderTransport();
check($sender->send_pending() === 1, 'Incorrect successful delivery count');
check($model->completed === array(1, 2, 3, 4), 'Inactive/wrong-audience jobs not discarded');
check($model->removed === array(5, 7), 'Expired/unsafe endpoints not removed');
check($model->retried === array(6), 'Temporary failure not retried');
check(count($sender->transport->sent) === 3, 'Messages sent to ineligible users');
check($sender->transport->sent[0]['url'] === 'https://school.test/sasti_v6/pwa/pengumuman/11', 'Incorrect click URL');
echo "Sender targeting, inactive accounts, expiry cleanup and retries passed; no message sent.\n";
