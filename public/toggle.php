<?php
require __DIR__ . '/../app/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php", true, 303);
    exit;
}

require_csrf_token();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    http_response_code(400);
    exit('タスクIDが正しくありません。');
}

$completed = isset($_POST['completed']) ? 1 : 0;
$stmt = $conn->prepare("UPDATE tasks SET completed = ? WHERE id = ?");
$stmt->bind_param("ii", $completed, $id);
$stmt->execute();
$stmt->close();
header("Location: index.php", true, 303);
exit;
