<?php
$servername = getenv("DB_HOST") ?: "localhost";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";
$db_name = getenv("DB_NAME") ?: "phpcrud";
$port = (int) (getenv("DB_PORT") ?: 3306);
$conn = new mysqli($servername, $username, $password, $db_name, $port);
if($conn->connect_error) {
    die("Connection failed".$conn->connect_error);
}

// Escape a value for HTML output.
function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>