<?php
declare(strict_types=1);

function verify(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
    echo "PASS: {$message}\n";
}
function reject(mysqli $db, string $sql, string $message): void {
    try { $db->query($sql); } catch (mysqli_sql_exception $e) { echo "PASS: {$message}\n"; return; }
    throw new RuntimeException($message);
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = getenv('PATAS_AI_TEST_HOST') ?: 'localhost';
$port = (int) (getenv('PATAS_AI_TEST_PORT') ?: 3306);
$user = getenv('PATAS_AI_TEST_USER') ?: 'root';
$password = getenv('PATAS_AI_TEST_PASSWORD') ?: '';
$socket = getenv('PATAS_AI_TEST_SOCKET') ?: '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
$database = 'test_patas_ai_' . bin2hex(random_bytes(8));
$db = new mysqli($host, $user, $password, '', $port, $socket);
$db->set_charset('utf8mb4');

try {
    $db->query("CREATE DATABASE `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $db->select_db($database);
    $db->query("CREATE TABLE users (id INT NOT NULL AUTO_INCREMENT, username VARCHAR(50) NOT NULL, password VARCHAR(255) NOT NULL DEFAULT '', nama VARCHAR(100) NOT NULL DEFAULT '', level VARCHAR(20) NOT NULL, aktif ENUM('0','1') NOT NULL, PRIMARY KEY(id), UNIQUE KEY(username)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $db->query("CREATE TABLE tbl_menu (id INT NOT NULL AUTO_INCREMENT, kategori VARCHAR(100), title VARCHAR(100), icon VARCHAR(100), url VARCHAR(150), akses_role TEXT, urutan INT NOT NULL DEFAULT 0, is_active TINYINT NOT NULL DEFAULT 1, PRIMARY KEY(id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $db->query("INSERT INTO users (id,username,nama,level,aktif) VALUES (1,'tester','Test User','guru','1'),(2,'other','Other User','siswa','1')");

    $sql = file_get_contents(__DIR__ . '/../../application/migrations/sql/202610300001_patas_ai_foundation.sql');
    verify(is_string($sql) && $sql !== '', 'Migration SQL can be read');
    $db->multi_query($sql);
    do { if ($result = $db->store_result()) $result->free(); } while ($db->more_results() && $db->next_result());

    $tables = [];
    $result = $db->query("SHOW TABLES LIKE 'tbl_ai_%'");
    while ($row = $result->fetch_row()) $tables[] = $row[0];
    sort($tables);
    verify($tables === ['tbl_ai_conversations','tbl_ai_messages','tbl_ai_tool_logs'], 'Three PatasAI foundation tables are created');
    verify((int) $db->query("SELECT COUNT(*) FROM tbl_menu WHERE url='patas-ai' AND is_active=1")->fetch_row()[0] === 1, 'PatasAI menu seed is created once');

    $db->query("INSERT INTO tbl_ai_conversations (conversation_id,user_id,title,context_role,status) VALUES (1,1,'Foundation test','guru','active')");
    foreach (['user','assistant','system','tool'] as $index => $role) {
        $id = $index + 1;
        $db->query("INSERT INTO tbl_ai_messages (message_id,conversation_id,user_id,role,message) VALUES ({$id},1,1,'{$role}','test')");
    }
    verify((int) $db->query('SELECT COUNT(*) FROM tbl_ai_messages')->fetch_row()[0] === 4, 'All four allowed message roles are accepted');
    reject($db, "INSERT INTO tbl_ai_messages (conversation_id,user_id,role,message) VALUES (1,1,'developer','bad')", 'Unknown message role is rejected');
    reject($db, "INSERT INTO tbl_ai_conversations (user_id,title,context_role,status) VALUES (999,'bad','guru','active')", 'Unknown user foreign key is rejected');
    reject($db, 'DELETE FROM users WHERE id=1', 'Referenced user cannot be deleted');

    $db->begin_transaction();
    $db->query("INSERT INTO tbl_ai_tool_logs (conversation_id,user_id,tool_name,status) VALUES (1,1,'foundation_test','success')");
    $db->rollback();
    verify((int) $db->query('SELECT COUNT(*) FROM tbl_ai_tool_logs')->fetch_row()[0] === 0, 'Tool log transaction rollback works');
} finally {
    $db->select_db('mysql');
    $db->query("DROP DATABASE IF EXISTS `{$database}`");
    $db->close();
}

echo "PatasAI schema test completed; temporary database removed.\n";
