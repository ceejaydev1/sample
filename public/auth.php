<?php
require_once __DIR__ . '/db.php';

// Sessions stored in MySQL (needed on Vercel, where files are not shared/durable)
class DbSessionHandler implements SessionHandlerInterface {
    public function __construct(private PDO $pdo) {}
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }
    public function read(string $id): string|false {
        $s = $this->pdo->prepare('SELECT data FROM sessions WHERE id = ?');
        $s->execute([$id]);
        $d = $s->fetchColumn();
        return $d === false ? '' : $d;
    }
    public function write(string $id, string $data): bool {
        $s = $this->pdo->prepare('REPLACE INTO sessions (id, data) VALUES (?, ?)');
        return $s->execute([$id, $data]);
    }
    public function destroy(string $id): bool {
        $this->pdo->prepare('DELETE FROM sessions WHERE id = ?')->execute([$id]);
        return true;
    }
    public function gc(int $max_lifetime): int|false {
        $s = $this->pdo->prepare('DELETE FROM sessions WHERE updated_at < (NOW() - INTERVAL ' . (int)$max_lifetime . ' SECOND)');
        $s->execute();
        return $s->rowCount();
    }
}

if (getenv('DB_SESSIONS')) {
    session_set_save_handler(new DbSessionHandler($pdo), true);
}
session_start();

function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
