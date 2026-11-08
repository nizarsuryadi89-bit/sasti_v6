<?php
declare(strict_types=1);

define('BASEPATH', dirname(__DIR__, 2) . '/system/');
define('APPPATH', dirname(__DIR__, 2) . '/application/');
define('ENVIRONMENT', 'development');

require_once APPPATH . 'config/database.php';
$config = $db[$active_group];

echo "Database config: host={$config['hostname']}, db={$config['database']}, user={$config['username']}\n";

try {
    $mysqli = new mysqli(
        $config['hostname'],
        $config['username'],
        $config['password'],
        $config['database'],
        (int)($config['port'] ?? 3306)
    );
    echo "Connected successfully! Server version: " . $mysqli->server_info . "\n";
    
    // Check if tables already exist
    $tables = [];
    $res = $mysqli->query("SHOW TABLES LIKE 'tbl_ai_%'");
    while ($row = $res->fetch_row()) {
        $tables[] = $row[0];
    }
    echo "Existing tbl_ai_* tables: " . json_encode($tables) . "\n";
    
    // Check menu
    $res = $mysqli->query("SELECT id, title, url, akses_role, is_active FROM tbl_menu WHERE url = 'patas-ai'");
    if ($row = $res->fetch_assoc()) {
        echo "Menu patas-ai found: " . json_encode($row) . "\n";
    } else {
        echo "Menu patas-ai NOT found.\n";
    }
    
    // Check users table structure
    $res = $mysqli->query("DESCRIBE users");
    $has_id = false;
    while ($row = $res->fetch_assoc()) {
        if ($row['Field'] === 'id') {
            echo "users.id field: " . json_encode($row) . "\n";
            $has_id = true;
        }
    }
    
    $mysqli->close();
} catch (Throwable $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}

