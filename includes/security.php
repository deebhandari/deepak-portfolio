<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_valid($t): bool {
    return is_string($t) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t);
}
// Input sanitization: trim, strip tags and control characters, limit length.
function clean($s, int $max = 1000): string {
    $s = strip_tags(trim((string)$s));
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $s);
    return mb_substr($s, 0, $max);
}
// Output escaping.
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function valid_email(string $v): bool {
    return strlen($v) <= 254 && filter_var($v, FILTER_VALIDATE_EMAIL) !== false && !preg_match('/[\r\n]/', $v);
}
function rate_limit(string $key, int $max, int $seconds): bool {
    $now = time();
    $hits = array_filter($_SESSION['rl'][$key] ?? [], fn($t) => $t > $now - $seconds);
    if (count($hits) >= $max) return false;
    $hits[] = $now; $_SESSION['rl'][$key] = $hits;
    return true;
}
function json_out(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
// Every API request must be POST + carry a valid CSRF token.
function require_post_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['success' => false, 'message' => 'Method not allowed.'], 405);
    $t = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? '');
    if (!csrf_valid($t)) json_out(['success' => false, 'message' => 'Security check failed. Please refresh the page.'], 403);
}
