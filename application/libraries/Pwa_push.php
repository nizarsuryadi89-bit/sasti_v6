<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pwa_push
{
    private $ci;
    private $settings;

    public function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->config->load('pwa', true);
        $this->settings = $this->ci->config->item('pwa');
    }

    public function enabled()
    {
        if (empty($this->settings['enabled']) || empty($this->settings['public_key']) ||
            empty($this->settings['private_key']) || empty($this->settings['subject']) ||
            !is_file(APPPATH . 'third_party/web-push/vendor/autoload.php')) return false;
        $this->ci->load->model('Pwa_model');
        return $this->ci->Pwa_model->ready();
    }

    public function public_key()
    {
        return $this->settings['public_key'];
    }

    // Defend the sender against arbitrary outbound URLs supplied as subscriptions.
    public static function valid_subscription($data)
    {
        if (!is_array($data) || !isset($data['endpoint'], $data['keys']['p256dh'], $data['keys']['auth']) ||
            !is_string($data['endpoint']) || strlen($data['endpoint']) > 2048) return false;
        $url = parse_url($data['endpoint']);
        if (!$url || ($url['scheme'] ?? '') !== 'https' || isset($url['user']) || isset($url['pass']) ||
            isset($url['fragment']) || (isset($url['port']) && $url['port'] !== 443)) return false;
        $host = strtolower($url['host'] ?? '');
        if (!preg_match('/^(fcm\.googleapis\.com|updates\.push\.services\.mozilla\.com|[a-z0-9-]+\.notify\.windows\.com|(?:[a-z0-9-]+\.)*push\.apple\.com)$/D', $host)) return false;
        foreach (array('p256dh' => 65, 'auth' => 16) as $key => $length) {
            $value = $data['keys'][$key];
            if (!is_string($value) || !preg_match('/^[A-Za-z0-9_-]+={0,2}$/D', $value)) return false;
            $decoded = base64_decode(strtr($value, '-_', '+/'), true);
            if ($decoded === false || strlen($decoded) !== $length || ($key === 'p256dh' && ord($decoded[0]) !== 4)) return false;
        }
        return true;
    }

    public function enqueue($id, $target)
    {
        if (!$this->enabled()) return;
        $this->ci->Pwa_model->enqueue($id, $target);
    }

    protected function create_sender()
    {
        return new \Minishlink\WebPush\WebPush(array('VAPID' => array(
            'subject' => $this->settings['subject'],
            'publicKey' => $this->settings['public_key'],
            'privateKey' => $this->settings['private_key']
        )), array('TTL' => 3600, 'urgency' => 'normal'), 10,
            array('allow_redirects' => false, 'connect_timeout' => 5));
    }

    public function send_pending()
    {
        if (PHP_VERSION_ID < 80200) throw new RuntimeException('Pengirim Web Push membutuhkan PHP CLI 8.2+.');
        if (!$this->enabled()) throw new RuntimeException('Web Push belum dikonfigurasi; lihat docs/PWA.md.');
        require_once APPPATH . 'third_party/web-push/vendor/autoload.php';
        $push = $this->create_sender();
        $push->setReuseVAPIDHeaders(true);
        $sent = 0;
        foreach ($this->ci->Pwa_model->pending() as $job) {
            if (!(int) $job['user_active'] || $job['status'] !== 'aktif' || ($job['target_level'] !== 'semua' && $job['target_level'] !== $job['level'])) {
                $this->ci->Pwa_model->complete($job['id']);
                continue;
            }
            $subscription = array('endpoint' => $job['endpoint'], 'contentEncoding' => 'aes128gcm',
                'keys' => array('p256dh' => $job['p256dh'], 'auth' => $job['auth']));
            if (!self::valid_subscription($subscription)) {
                $this->ci->Pwa_model->remove_by_id($job['subscription_id']);
                continue;
            }
            try {
                $report = $push->sendOneNotification(\Minishlink\WebPush\Subscription::create($subscription), json_encode(array(
                    'url' => site_url('pwa/pengumuman/' . (int) $job['pengumuman_id']),
                    'tag' => 'pengumuman-' . (int) $job['pengumuman_id']
                )));
                if ($report->isSuccess()) {
                    $this->ci->Pwa_model->complete($job['id']);
                    $sent++;
                } elseif ($report->isSubscriptionExpired()) {
                    $this->ci->Pwa_model->remove_by_id($job['subscription_id']);
                } else {
                    $this->ci->Pwa_model->retry($job);
                    log_message('error', 'PWA push gagal untuk antrean #' . (int) $job['id']);
                }
            } catch (Throwable $error) {
                $this->ci->Pwa_model->retry($job);
                // Endpoints and keys must not appear in application logs.
                log_message('error', 'PWA push belum terkirim untuk antrean #' . (int) $job['id']);
            }
        }
        return $sent;
    }
}
