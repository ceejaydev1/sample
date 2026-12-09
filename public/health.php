<?php
// TEMPORARY test page. Delete it from GitHub after you use it.
header('Content-Type: text/plain; charset=utf-8');

$host = getenv('DB_HOST') ?: '(not set)';
$port = getenv('DB_PORT') ?: '(not set)';
$name = getenv('DB_NAME') ?: '(not set)';
$user = getenv('DB_USER') ?: '(not set)';
$pass = getenv('DB_PASS');

echo "DB_HOST     : $host\n";
echo "DB_PORT     : $port\n";
echo "DB_NAME     : $name\n";
echo "DB_USER     : $user\n";
echo "DB_PASS     : " . ($pass ? 'set' : '(not set)') . "\n";
echo "DB_SESSIONS : " . (getenv('DB_SESSIONS') ?: '(not set)') . "\n\n";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
        $user,
        $pass ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 8]
    );
    echo "CONNECTION  : OK, the database is online\n";

    foreach (['users', 'sessions'] as $table) {
        try {
            $n = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
            echo "TABLE $table : exists ($n rows)\n";
        } catch (PDOException $e) {
            echo "TABLE $table : MISSING (run install_online.php again)\n";
        }
    }
} catch (PDOException $e) {
    echo "CONNECTION  : FAILED\n";
    echo "REASON      : " . $e->getMessage() . "\n";
}
