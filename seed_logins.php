<?php
$host = '145.223.108.230';
$db   = 'u734553104_sasti25';
$user = 'u734553104_sasti25';
$pass = '@Nizar152489';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$pdo = new PDO($dsn, $user, $pass);

// Get some guru
$stmt = $pdo->query("SELECT id FROM users WHERE level = 'guru' LIMIT 10");
$gurus = $stmt->fetchAll(PDO::FETCH_ASSOC);

$counts = [45, 32, 28, 19, 15, 12, 8, 5, 3, 2];

foreach ($gurus as $index => $guru) {
    if (isset($counts[$index])) {
        $count = $counts[$index];
        // randomize last login time
        $days_ago = rand(0, 5);
        $hours_ago = rand(0, 23);
        $last_login = date('Y-m-d H:i:s', strtotime("-$days_ago days -$hours_ago hours"));
        
        $update = $pdo->prepare("UPDATE users SET login_count = ?, last_login = ? WHERE id = ?");
        $update->execute([$count, $last_login, $guru['id']]);
    }
}
echo "Seeded login counts.\n";
