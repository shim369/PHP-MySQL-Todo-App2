<?php
function text_length(string $value): int
{
    $matched = preg_match_all('/./us', $value, $characters);
    return $matched === false ? PHP_INT_MAX : $matched;
}

function valid_date(string $value): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) || $value < '1000-01-01') {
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

function task_input(array $defaults): array
{
    $values = [];
    foreach ($defaults as $field => $_) {
        $value = $_POST[$field] ?? '';
        if (!is_string($value)) {
            http_response_code(400);
            exit('入力値が正しくありません。');
        }
        $values[$field] = trim($value);
    }
    return $values;
}

function validate_task(array $values, array $categories, array $priorities): string
{
    if ($values['name'] === '') {
        return 'タスク名を入力してください。';
    } elseif (text_length($values['name']) > 80) {
        return 'タスク名は80文字以内で入力してください。';
    } elseif ($values['url'] !== '' && (!valid_url($values['url']) || text_length($values['url']) > 255)) {
        return 'URLはhttpまたはhttpsから始まる有効なURLを255文字以内で入力してください。';
    } elseif ($values['deadline'] !== '' && !valid_date($values['deadline'])) {
        return '期限日は1000年から9999年までの有効な日付を入力してください。';
    } elseif (!in_array($values['category'], $categories, true)) {
        return 'カテゴリの選択が正しくありません。';
    } elseif (!in_array($values['priority'], $priorities, true)) {
        return '優先度の選択が正しくありません。';
    } elseif (text_length($values['memo']) > 140) {
        return 'メモは140文字以内で入力してください。';
    }
    return '';
}
