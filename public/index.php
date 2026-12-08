<?php
session_start();

require __DIR__ . '/../vendor/autoload.php';
Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->load();

require __DIR__ . '/../src/models/db.php';
require __DIR__ . '/../src/models/auth.php';
require __DIR__ . '/../src/models/library.php';
require __DIR__ . '/../src/controllers/ControllerLibrary.php';

$_SESSION['user_id'] = 1; 


$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');   
define('BASE_PATH', $base);

function url(string $p): string {
    return BASE_PATH . $p;
}


$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}
$path   = rtrim($path, '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];


if ($path === '/') {
    header('Location: ' . url('/library'));
    exit;
} elseif ($path === '/library' && $method === 'GET') {
    library_index();
} elseif ($path === '/library/rate' && $method === 'POST') {
    library_rate_action();
} elseif ($path === '/library/remove' && $method === 'POST') {
    library_remove_action();
} else {
    http_response_code(404);
    echo 'Page introuvable';
}