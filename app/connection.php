<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$envFile = __DIR__ . '/../.env';
$env = [];
if (file_exists($envFile)) {
    $env = @parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if ($env === false) {
        error_log('Unable to parse .env configuration.');
        throw new RuntimeException('Unable to read database configuration.');
    }
}

$dbSetting = static function (string $name, string $default) use ($env): string {
    $value = getenv($name);
    return $value !== false ? $value : ($env[$name] ?? $default);
};

$servername = $dbSetting("DB_HOST", "localhost");
$username = $dbSetting("DB_USER", "root");
$password = $dbSetting("DB_PASSWORD", "");
$db_name = $dbSetting("DB_NAME", "phpcrud");
$port = filter_var($dbSetting("DB_PORT", "3306"), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 65535],
]);
if ($port === false) {
    throw new RuntimeException('DB_PORT must be a valid port number.');
}
$socket = $dbSetting("DB_SOCKET", "");
$conn = new mysqli($servername, $username, $password, $db_name, $port, $socket !== '' ? $socket : null);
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