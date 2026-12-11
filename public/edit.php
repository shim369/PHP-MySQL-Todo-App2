<?php
require __DIR__ . '/../app/connection.php';

$categories = ['Frontend', 'Backend', 'Design', 'Planning'];
$priorities = ['high', 'medium', 'low'];
$id = filter_var($_POST['id'] ?? $_GET['id'] ?? null, FILTER_VALIDATE_INT);
$error = '';
$notFound = $id === false || $id === null || $id < 1;
$values = [
    'name' => '',
    'url' => '',
    'deadline' => '',
    'category' => 'Planning',
    'priority' => 'medium',
    'memo' => '',
];

if (!$notFound) {
    $stmt = $conn->prepare("SELECT name, url, deadline, category, priority, memo FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $task = $result->fetch_assoc();
    $stmt->close();
    if ($task === null) {
        $notFound = true;
    } else {
        foreach ($values as $field => $_) {
            $values[$field] = (string) ($task[$field] ?? '');
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$notFound) {
    require_csrf_token();
    foreach ($values as $field => $_) {
        $values[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if ($values['name'] === '') {
        $error = 'タスク名を入力してください。';
    } elseif (text_length($values['name']) > 80) {
        $error = 'タスク名は80文字以内で入力してください。';
    } elseif ($values['url'] !== '' && (!valid_url($values['url']) || text_length($values['url']) > 255)) {
        $error = 'URLはhttpまたはhttpsから始まる有効なURLを255文字以内で入力してください。';
    } elseif ($values['deadline'] !== '' && !valid_date($values['deadline'])) {
        $error = '期限日を正しく入力してください。';
    } elseif (!in_array($values['category'], $categories, true)) {
        $error = 'カテゴリの選択が正しくありません。';
    } elseif (!in_array($values['priority'], $priorities, true)) {
        $error = '優先度の選択が正しくありません。';
    } elseif (text_length($values['memo']) > 140) {
        $error = 'メモは140文字以内で入力してください。';
    } else {
        $stmt = $conn->prepare(
            "UPDATE tasks
             SET name = ?, url = NULLIF(?, ''), deadline = NULLIF(?, ''), category = ?, priority = ?, memo = ?
             WHERE id = ?"
        );
        $stmt->bind_param(
            "ssssssi",
            $values['name'],
            $values['url'],
            $values['deadline'],
            $values['category'],
            $values['priority'],
            $values['memo'],
            $id
        );
        $stmt->execute();
        $stmt->close();
        header("Location: index.php", true, 303);
        exit;
    }
}

if ($notFound) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $notFound ? 'タスクが見つかりません' : 'タスクを編集' ?> — TaskFlow</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
    <?php require __DIR__ . '/../app/header.php'; ?>
    <main class="container">
        <section>
            <?php if ($notFound): ?>
                <div class="card not-found">
                    <h1 class="section-title">タスクが見つかりません</h1>
                    <p class="section-subtitle">一覧に戻って、別のタスクを選択してください。</p>
                    <p><a class="btn-secondary" href="index.php">一覧へ戻る</a></p>
                </div>
            <?php else: ?>
                <div class="page-heading">
                    <div class="section-eyebrow">Update Task</div>
                    <h1 class="hero-title">タスクを編集</h1>
                    <p class="hero-desc">内容を更新して、タスクの進行状況を整理します。</p>
                </div>
                <div class="card form-card">
                    <div class="card-body">
                        <?php if ($error !== ''): ?>
                            <div class="form-error" role="alert"><?= h($error) ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $id ?>">
                            <div class="form-group">
                                <label class="form-label" for="name">タスク名 *</label>
                                <input class="form-control" id="name" name="name" type="text" value="<?= h($values['name']) ?>" required maxlength="80">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="category">カテゴリ</label>
                                    <select class="form-control" id="category" name="category">
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= h($category) ?>" <?= $values['category'] === $category ? 'selected' : '' ?>><?= h($category) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="priority">優先度</label>
                                    <select class="form-control" id="priority" name="priority">
                                        <option value="high" <?= $values['priority'] === 'high' ? 'selected' : '' ?>>High（高）</option>
                                        <option value="medium" <?= $values['priority'] === 'medium' ? 'selected' : '' ?>>Medium（中）</option>
                                        <option value="low" <?= $values['priority'] === 'low' ? 'selected' : '' ?>>Low（低）</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="deadline">期限日</label>
                                    <input class="form-control" id="deadline" name="deadline" type="date" value="<?= h($values['deadline']) ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="url">関連URL（任意）</label>
                                    <input class="form-control" id="url" name="url" type="url" value="<?= h($values['url']) ?>" maxlength="255">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="memo">メモ（任意）</label>
                                <textarea class="form-control" id="memo" name="memo" maxlength="140"><?= h($values['memo']) ?></textarea>
                            </div>
                            <div class="form-actions">
                                <a class="btn-secondary" href="index.php">キャンセル</a>
                                <button class="btn-save" type="submit">変更を保存</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <footer><div class="container footer-inner"><span>TaskFlow — Clean Slate &amp; Subtle Mesh Grain UI</span><a class="footer-link" href="index.php#tasks">タスク一覧へ</a></div></footer>
</body>
</html>
