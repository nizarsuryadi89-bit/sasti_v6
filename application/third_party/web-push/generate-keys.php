<?php
// CLI only; key contents are written to the protected application directory.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
if (PHP_VERSION_ID < 80200) { fwrite(STDERR, "Gunakan PHP CLI 8.2+.\n"); exit(1); }
require __DIR__ . '/vendor/autoload.php';
$target = dirname(__DIR__, 2) . '/config/pwa_keys.php';
$keys = \Minishlink\WebPush\VAPID::createVapidKeys();
umask(0077);
$file = fopen($target, 'x');
if (!$file) { fwrite(STDERR, "Kunci sudah ada atau lokasi tidak dapat ditulis. Kunci tidak diubah.\n"); exit(1); }
chmod($target, 0600);
fwrite($file, "<?php\ndefined('BASEPATH') OR exit('No direct script access allowed');\nreturn " . var_export($keys, true) . ";\n");
fclose($file);
echo "Kunci tersimpan di application/config/pwa_keys.php. Jangan bagikan file ini.\n";
