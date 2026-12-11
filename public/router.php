<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$decodedPath = is_string($path) ? rawurldecode($path) : '';
$target = $decodedPath !== '' && !str_contains($decodedPath, "\0")
    ? realpath(__DIR__ . $decodedPath)
    : false;
if (
    $target === false
    || preg_match('~(?:^|/)\.~', $decodedPath)
    || ($target !== __DIR__ && !str_starts_with($target, __DIR__ . DIRECTORY_SEPARATOR))
) {
    http_response_code(404);
    exit('Not found');
}

return false;
