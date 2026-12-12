<?php
require __DIR__ . '/../app/task_validation.php';

$categories = ['Frontend', 'Backend', 'Design', 'Planning'];
$priorities = ['high', 'medium', 'low'];
$valid = [
    'name' => 'タスク',
    'url' => 'https://example.com',
    'deadline' => '2024-02-29',
    'category' => 'Planning',
    'priority' => 'medium',
    'memo' => str_repeat('あ', 140),
];

$cases = [
    ['valid task', $valid, true],
    ['empty optional values', array_replace($valid, ['url' => '', 'deadline' => '', 'memo' => '']), true],
    ['memo too long', array_replace($valid, ['memo' => str_repeat('あ', 141)]), false],
    ['invalid UTF-8', array_replace($valid, ['memo' => "\xff"]), false],
    ['disallowed URL scheme', array_replace($valid, ['url' => 'javascript:alert(1)']), false],
    ['invalid URL', array_replace($valid, ['url' => 'https://']), false],
    ['invalid leap day', array_replace($valid, ['deadline' => '2023-02-29']), false],
    ['date below MySQL range', array_replace($valid, ['deadline' => '0999-12-31']), false],
    ['invalid priority', array_replace($valid, ['priority' => 'urgent']), false],
    ['invalid category', array_replace($valid, ['category' => 'Other']), false],
    ['empty name', array_replace($valid, ['name' => '']), false],
    ['name too long', array_replace($valid, ['name' => str_repeat('a', 81)]), false],
];

foreach ($cases as [$name, $values, $expected]) {
    $actual = validate_task($values, $categories, $priorities) === '';
    if ($actual !== $expected) {
        fwrite(STDERR, "Failed: $name\n");
        exit(1);
    }
}
echo "Task validation tests passed.\n";
