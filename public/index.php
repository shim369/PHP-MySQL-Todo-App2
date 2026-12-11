<?php
require __DIR__ . '/../app/connection.php';

$result = $conn->query(
    "SELECT id, name, url, deadline, category, priority, memo, completed, created_at
     FROM tasks
     ORDER BY created_at DESC, id DESC"
);
$tasks = $result->fetch_all(MYSQLI_ASSOC);
$total = count($tasks);
$completedCount = count(array_filter($tasks, static fn($task) => (int) $task['completed'] === 1));
$activeCount = $total - $completedCount;
$completionRate = $total === 0 ? 0 : (int) round($completedCount / $total * 100);
$highPriorityCount = count(array_filter(
    $tasks,
    static fn($task) => (int) $task['completed'] === 0 && $task['priority'] === 'high'
));
$categoryCounts = [];
foreach ($tasks as $task) {
    $categoryCounts[$task['category']] = ($categoryCounts[$task['category']] ?? 0) + 1;
}
arsort($categoryCounts);
$topCategory = $categoryCounts === []
    ? '—'
    : array_key_first($categoryCounts) . ' (' . reset($categoryCounts) . ')';
$categoryBreakdown = $categoryCounts === []
    ? 'タスクを追加すると内訳を表示します'
    : implode(' / ', array_map(
        static fn($category, $count) => $category . ': ' . $count,
        array_keys($categoryCounts),
        array_values($categoryCounts)
    ));

function category_theme(string $category): string
{
    return match ($category) {
        'Frontend' => 'theme-nuxt',
        'Backend' => 'theme-django',
        'Design' => 'theme-indigo',
        default => 'theme-warm',
    };
}

$priorityLabels = ['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TaskFlow — Todo ワークスペース</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
    <?php require __DIR__ . '/../app/header.php'; ?>
    <main class="container">
        <section id="overview" class="hero-grid">
            <div class="hero-copy">
                <div class="status-pill"><span class="pulse"></span>MySQL 同期・フル CRUD ワークスペース</div>
                <h1 class="hero-title">思考を整理し、<br>静かにタスクを前進させる。</h1>
                <p class="hero-desc">やることをひとつずつ。優先度や期限を見渡しながら、今日のタスクを着実に進めましょう。</p>
                <div class="hero-metrics">
                    <div class="metric-item"><strong><?= $total ?></strong><span>総タスク数</span></div>
                    <div class="metric-item"><strong><?= $activeCount ?></strong><span>進行中</span></div>
                    <div class="metric-item"><strong><?= $completionRate ?>%</strong><span>達成率</span></div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="create-card-title"><span>新規タスクを追加</span><span class="eyebrow-tag">CREATE</span></div>
                    <p class="create-card-sub">タイトル・カテゴリ・優先度を指定してリストへ登録します。</p>
                    <form action="create.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <div class="form-group">
                            <label class="form-label" for="taskName">タスク名 *</label>
                            <input class="form-control" id="taskName" name="name" type="text" placeholder="例: API エンドポイントのバリデーション実装" required maxlength="80">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="taskCategory">カテゴリ</label>
                                <select class="form-control" id="taskCategory" name="category">
                                    <option value="Frontend">Frontend</option>
                                    <option value="Backend">Backend</option>
                                    <option value="Design">Design</option>
                                    <option value="Planning" selected>Planning</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="taskPriority">優先度</label>
                                <select class="form-control" id="taskPriority" name="priority">
                                    <option value="high">High（高）</option>
                                    <option value="medium" selected>Medium（中）</option>
                                    <option value="low">Low（低）</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="taskDue">期限日</label>
                                <input class="form-control" id="taskDue" name="deadline" type="date">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="taskUrl">関連URL（任意）</label>
                                <input class="form-control" id="taskUrl" name="url" type="url" placeholder="https://example.com" maxlength="255">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="taskMemo">メモ（任意）</label>
                            <input class="form-control" id="taskMemo" name="memo" type="text" placeholder="補足や完了条件など" maxlength="140">
                        </div>
                        <button class="btn-primary" type="submit"><span>＋ タスクを作成する</span></button>
                    </form>
                </div>
            </div>
        </section>

        <section id="summary">
            <div class="section-header">
                <div>
                    <div class="section-eyebrow">Workspace Metrics</div>
                    <h2 class="section-title">ステータスサマリー</h2>
                </div>
                <p class="section-subtitle">現在の進捗と優先度バランス</p>
            </div>
            <div class="three-col-grid">
                <article class="card stat-card accent-emerald">
                    <div class="stat-header"><span class="stat-badge">Progress</span><span class="stat-accent emerald-text">完了状況</span></div>
                    <div class="stat-value"><?= $completedCount ?> / <?= $total ?></div>
                    <div class="stat-desc">完了済みタスクと全体の進捗</div>
                    <div class="progress-track"><div class="progress-fill" style="width: <?= $completionRate ?>%"></div></div>
                </article>
                <article class="card stat-card accent-indigo">
                    <div class="stat-header"><span class="stat-badge">Focus</span><span class="stat-accent indigo-text">要対応</span></div>
                    <div class="stat-value"><?= $highPriorityCount ?> 件</div>
                    <div class="stat-desc">未完了かつ優先度 High のタスク</div>
                </article>
                <article class="card stat-card accent-warm">
                    <div class="stat-header"><span class="stat-badge">Categories</span><span class="stat-accent amber-text">領域分布</span></div>
                    <div class="stat-value category-stat"><?= h($topCategory) ?></div>
                    <div class="stat-desc"><?= h($categoryBreakdown) ?></div>
                </article>
            </div>
        </section>

        <section id="tasks">
            <div class="section-header">
                <div>
                    <div class="section-eyebrow">Task Board</div>
                    <h2 class="section-title">タスク一覧</h2>
                </div>
                <p class="section-subtitle">チェックで完了切替、編集から内容を更新できます。</p>
            </div>
            <div class="toolbar">
                <div class="filter-tabs" role="group" aria-label="ステータス絞り込み">
                    <button type="button" class="tab-btn active" data-filter="all">すべて</button>
                    <button type="button" class="tab-btn" data-filter="active">未完了</button>
                    <button type="button" class="tab-btn" data-filter="completed">完了済み</button>
                    <button type="button" class="tab-btn" data-filter="high">優先度: 高</button>
                </div>
                <div class="toolbar-right">
                    <input type="search" id="searchInput" class="form-control search-input" placeholder="キーワード検索..." aria-label="タスク検索">
                    <select id="sortSelect" class="form-control sort-select" aria-label="並び替え">
                        <option value="newest">新しい順</option>
                        <option value="priority">優先度順</option>
                        <option value="due">期限日が近い順</option>
                    </select>
                </div>
            </div>

            <div class="task-grid" id="taskGrid">
                <?php if ($tasks === []): ?>
                    <div class="empty-state" id="emptyState">
                        <h3>タスクはまだありません</h3>
                        <p>新しいタスクを追加して、ここから進捗を管理しましょう。</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <?php
                        $completed = (int) $task['completed'] === 1;
                        $priority = $task['priority'];
                        $searchText = implode(' ', [$task['name'], $task['memo'], $task['category'], $task['url']]);
                        $isOverdue = !$completed && $task['deadline'] !== null && $task['deadline'] < date('Y-m-d');
                        ?>
                        <article
                            class="card task-card<?= $completed ? ' is-completed' : '' ?>"
                            data-search="<?= h($searchText) ?>"
                            data-completed="<?= $completed ? '1' : '0' ?>"
                            data-priority="<?= h($priority) ?>"
                            data-created="<?= h($task['created_at']) ?>"
                            data-due="<?= h($task['deadline'] ?: '9999-12-31') ?>"
                        >
                            <div>
                                <div class="task-banner <?= h(category_theme($task['category'])) ?>">
                                    <span class="task-category"><?= h($task['category']) ?></span>
                                    <span class="priority-tag priority-<?= h($priority) ?>"><?= h($priorityLabels[$priority] ?? 'Medium') ?></span>
                                </div>
                                <div class="task-content">
                                    <div class="task-title-row">
                                        <form action="toggle.php" method="post" class="toggle-form">
                                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                                            <input type="checkbox" class="task-checkbox" name="completed" value="1" <?= $completed ? 'checked' : '' ?> aria-label="<?= h($task['name']) ?> を<?= $completed ? '未完了' : '完了' ?>にする">
                                        </form>
                                        <h3 class="task-title"><?= h($task['name']) ?></h3>
                                    </div>
                                    <?php if ($task['memo'] !== ''): ?>
                                        <p class="task-desc"><?= h($task['memo']) ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($task['url']) && valid_url((string) $task['url'])): ?>
                                        <p class="task-link"><a href="<?= h($task['url']) ?>" target="_blank" rel="noopener noreferrer">関連リンク ↗</a></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="task-footer">
                                <div class="task-meta">
                                    <span class="<?= $isOverdue ? 'overdue' : '' ?>">
                                        <?= $task['deadline'] ? '期限: ' . h(date('Y.m.d', strtotime($task['deadline']))) : '期限なし' ?>
                                        <?= $isOverdue ? '・期限超過' : '' ?>
                                    </span>
                                </div>
                                <div class="task-actions">
                                    <a class="icon-btn" href="edit.php?id=<?= (int) $task['id'] ?>">編集</a>
                                    <form action="delete.php" method="post" data-confirm="このタスクを削除しますか？">
                                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                                        <button class="icon-btn delete" type="submit">削除</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <div class="empty-state" id="emptyState" hidden>
                        <h3>該当するタスクがありません</h3>
                        <p>検索語やフィルター条件を変更してください。</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <footer>
        <div class="container footer-inner">
            <span>TaskFlow — Clean Slate &amp; Subtle Mesh Grain UI</span>
            <a class="footer-link" href="create.php">タスクを追加</a>
        </div>
    </footer>
</body>
</html>
