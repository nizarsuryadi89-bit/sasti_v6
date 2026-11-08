<?php
// Exercises the actual Web Push library with an in-memory HTTP mock. No push is sent.
if (PHP_VERSION_ID < 80200) { fwrite(STDERR, "Gunakan PHP 8.2+ untuk pengujian pengirim.\n"); exit(1); }
require dirname(__DIR__, 2) . '/application/third_party/web-push/vendor/autoload.php';
$vapid = \Minishlink\WebPush\VAPID::createVapidKeys();
$browser = \Minishlink\WebPush\VAPID::createVapidKeys();
$history = array();
$mock = new \GuzzleHttp\Handler\MockHandler(array(new \GuzzleHttp\Psr7\Response(201)));
$stack = \GuzzleHttp\HandlerStack::create($mock);
$stack->push(\GuzzleHttp\Middleware::history($history));
$push = new \Minishlink\WebPush\WebPush(array('VAPID' => array(
    'subject' => 'mailto:test@example.test', 'publicKey' => $vapid['publicKey'], 'privateKey' => $vapid['privateKey']
)), array('TTL' => 3600, 'urgency' => 'normal'), 10, array('handler' => $stack, 'allow_redirects' => false));
$subscription = \Minishlink\WebPush\Subscription::create(array(
    'endpoint' => 'https://web.push.apple.com/mock-only', 'contentEncoding' => 'aes128gcm',
    'keys' => array('p256dh' => $browser['publicKey'], 'auth' => rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '='))
));
$report = $push->sendOneNotification($subscription, json_encode(array('url' => 'https://example.test/pwa/pengumuman/1')));
if (!$report->isSuccess() || count($history) !== 1 ||
    $history[0]['request']->getHeaderLine('Content-Encoding') !== 'aes128gcm' ||
    strpos($history[0]['request']->getHeaderLine('Authorization'), 'vapid t=') !== 0 ||
    strpos((string) $history[0]['request']->getBody(), 'pengumuman') !== false) {
    throw new RuntimeException('Web Push encryption/authentication smoke test failed.');
}
echo "Actual Web Push encryption and VAPID authentication passed with mocked HTTP; no message sent.\n";
