<?php
declare(strict_types=1);

const ROOT = __DIR__ . '/..';
define('PUBLIC_ROOT', is_file(ROOT.'/public/index.php') ? ROOT.'/public' : ROOT.'/public_html');
require_once __DIR__.'/schema.php';
require_once __DIR__.'/brand-icons.php';

function db(): PDO {
    static $db;
    if (!$db) {
        $file = ROOT.'/config/database.php';
        $config = is_file($file) ? require $file : [];
        $dsn = getenv('CBC_DSN') ?: ($config['dsn'] ?? 'sqlite:'.ROOT.'/storage/studio.sqlite');
        $user = getenv('CBC_DB_USER');
        $password = getenv('CBC_DB_PASSWORD');
        $db = new PDO($dsn, $user === false ? ($config['username'] ?? null) : $user, $password === false ? ($config['password'] ?? null) : $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        try {
            if ($db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') $db->exec('PRAGMA busy_timeout = 5000');
            migrate_studio($db);
        } catch (Throwable $e) {
            $db = null;
            throw $e;
        }
    }
    return $db;
}
function query(string $sql, array $params = []): PDOStatement {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
function settings(): array {
    $values = query('SELECT setting_key, value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    if (!$values && PHP_SAPI !== 'cli') {
        http_response_code(503);
        exit('The studio is being set up. Please check back shortly.');
    }
    return $values;
}
function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . $path, true, 303);
    exit;
}
function start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    session_name('cbc_studio');
    session_set_cookie_params(['httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite'=>'Lax','path'=>'/']);
    session_start();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_input(): string {
    return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}
function csrf_check(): void {
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403);
        exit('This form has expired. Reload the page and try again.');
    }
}
function field(string $key, int $max = 250, bool $required = true): string {
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) throw new DomainException('Enter a valid ' . $key . '.');
    $v = trim($v);
    if ($required && $v === '') throw new DomainException('Please complete the ' . str_replace('_',' ',$key) . ' field.');
    if (mb_strlen($v) > $max) throw new DomainException('Please shorten the ' . $key . ' field.');
    return $v;
}
function local_setup(): bool {
    $host = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true)
        && in_array($host, ['localhost','127.0.0.1','[::1]'], true);
}
function collection(string $type, bool $public = true): array {
    return query('SELECT * FROM entries WHERE kind = ?' . ($public ? ' AND published = 1' : '') . ' ORDER BY position, id', [$type])->fetchAll();
}
function media_options(string $value, bool $required = false): string {
    $out = $required ? '<option value="">Choose an image</option>' : '<option value="">None</option>';
    foreach (query("SELECT path, label FROM media WHERE mime LIKE 'image/%' ORDER BY id DESC") as $m) {
        $out .= '<option value="' . h($m['path']) . '"' . ($value === $m['path'] ? ' selected' : '') . '>' . h($m['label']) . '</option>';
    }
    return $out;
}
function valid_media(string $path, bool $required = false): string {
    if ($path === '' && !$required) return '';
    if (!query("SELECT id FROM media WHERE path=? AND mime LIKE 'image/%'", [$path])->fetchColumn())
        throw new DomainException('Select an image from the media library.');
    return $path;
}

require_once __DIR__.'/routes.php';
legacy_url();
