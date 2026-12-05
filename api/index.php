<?php
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = ltrim($uri, '/');

if ($uri === '' || $uri === 'index.php') {
    require __DIR__ . '/../index.php';
    exit;
}

$target = __DIR__ . '/../' . $uri;
if (is_file($target) && pathinfo($target, PATHINFO_EXTENSION) === 'php') {
    require $target;
    exit;
}

http_response_code(404);
echo 'Página no encontrada.';
