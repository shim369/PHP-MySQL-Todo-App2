<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$servername = getenv("DB_HOST") ?: "localhost";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";
$db_name = getenv("DB_NAME") ?: "phpcrud";
$port = (int) (getenv("DB_PORT") ?: 3306);
$conn = new mysqli($servername, $username, $password, $db_name, $port);
if($conn->connect_error) {
    die("Connection failed".$conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Escape a value for HTML output.
function h($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function require_csrf_token(): void
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (!is_string($submittedToken) || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(403);
        exit('不正なリクエストです。ページを再読み込みして、もう一度お試しください。');
    }
}

function text_length(string $value): int
{
    $matched = preg_match_all('/./us', $value, $characters);
    return $matched === false ? PHP_INT_MAX : $matched;
}

function valid_date(string $value): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return false;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

function valid_url(string $value): bool
{
    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
    return filter_var($value, FILTER_VALIDATE_URL) !== false && in_array($scheme, ['http', 'https'], true);
}
?>