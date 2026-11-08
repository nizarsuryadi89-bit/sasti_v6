<?php
declare(strict_types=1);

function verify(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
    echo "PASS: {$message}\n";
}

$root = dirname(__DIR__, 2);
$controller = file_get_contents($root . '/application/controllers/PatasAI.php');
$view = file_get_contents($root . '/application/views/ai_chat.php');
$routes = file_get_contents($root . '/application/config/routes.php');
$access = file_get_contents($root . '/application/libraries/Patas_ai_access.php');
$migration = file_get_contents($root . '/application/migrations/sql/202610300001_patas_ai_foundation.sql');

verify(strpos($routes, "\$route['patas-ai'] = 'PatasAI/index';") !== false, 'Named PatasAI route exists');
verify(strpos($controller, 'require_access()') !== false, 'Controller requires authenticated permission guard');
verify(strpos($controller, "method() !== 'get'") !== false, 'Controller only renders through GET');
verify(strpos($access, "from('users')") !== false && strpos($access, "where('aktif', 1)") === false, 'Access guard resolves authoritative active account without hardcoded actor');
verify(strpos($access, "from('tbl_menu')") !== false && strpos($access, "from('tbl_role_akses')") !== false, 'Permission uses existing menu and role tables');
verify(strpos($view, 'textContent') !== false && strpos($view, 'innerHTML') === false, 'Placeholder does not inject chat input as HTML');
verify(strpos($view, "fetch('<?= base_url('patas-ai/tools/run') ?>'") !== false, 'Quick action only calls controlled tool route');
verify(strpos($view, 'Controlled Tool') !== false && strpos($view, 'Segera Hadir') !== false && substr_count($view, "['bi-") >= 6, 'Six quick actions include one controlled-tool action');
verify(strpos($migration, 'FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)') !== false, 'AI tables reference existing users table');

$combined = $controller . $view . $access;
foreach (['generativelanguage.googleapis.com', 'curl_init', 'api_key', 'run_sql', '_get_erp_context', 'PatasAI/ask'] as $forbidden) {
    verify(stripos($combined, $forbidden) === false, "Forbidden STEP 2 integration absent: {$forbidden}");
}

echo "PatasAI foundation static test completed.\n";
