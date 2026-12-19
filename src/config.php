<?php
const SPECIES = ['dog', 'cat', 'rabbit'];
function db(): PDO {
  static $pdo;
  return $pdo ??= new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: 'mysqldb', getenv('DB_PORT') ?: '3306', getenv('DB_NAME') ?: 'pawhome'),
    getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
// Stateless CSRF (cookie + hidden field): safe behind a load balancer with many pods.
function csrf(): string {
  if (empty($_COOKIE['t'])) { $_COOKIE['t'] = bin2hex(random_bytes(16)); setcookie('t', $_COOKIE['t'], ['httponly' => true, 'samesite' => 'Lax']); }
  return $_COOKIE['t'];
}
function csrf_ok(): bool { return !empty($_COOKIE['t']) && hash_equals($_COOKIE['t'], $_POST['t'] ?? ''); }
function tag(array $p): string {
  return '<a class="tag ' . e($p['species']) . '" href="/adopt.php?id=' . (int)$p['id'] . '"><i>' . e(strtoupper($p['name'][0])) . '</i><b>' . e($p['name']) . '</b><span>' . e($p['breed']) . ', ' . (int)$p['age_years'] . ' yr</span></a>';
}
