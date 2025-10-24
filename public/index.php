<?php
declare(strict_types=1);
session_start();

spl_autoload_register(function (string $class): void {
    $prefixes = [
        'App\\Controllers\\' => __DIR__ . '/../controllers/',
        'App\\Models\\'      => __DIR__ . '/../models/',
    ];
    foreach ($prefixes as $prefix => $baseDir) {
        if (str_starts_with($class, $prefix)) {
            $relative = substr($class, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
            if (is_file($file)) { require_once $file; }
            return;
        }
    }
});

define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_NAME', getenv('DB_NAME') ?: 'techco_db');
define('DB_USER', getenv('DB_USER') ?: 'db');
define('DB_PASS', getenv('DB_PASS') ?: 'db');

function render(string $view, array $data = []): void {
    extract($data);
    $viewFile = __DIR__ . '/../views/' . $view . '.php';
    $layout   = __DIR__ . '/../views/layout.php';
    if (!is_file($viewFile)) { http_response_code(404); echo "View not found"; return; }
    include $layout;
}

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\AdminResourceController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';

switch (true) {
    case $uri === '/':
        (new HomeController)->index();
        break;

    case $uri === '/login':
        (new AuthController)->login();
        break;
    case $uri === '/logout':
        (new AuthController)->logout();
        break;

    case preg_match('#^/page/([\w-]+)$#u', $uri, $m):
        (new HomeController)->page($m[1]);
        break;

    case $uri === '/services':
        (new HomeController)->services();
        break;
    case preg_match('#^/service/([\w-]+)$#u', $uri, $m):
        (new HomeController)->service($m[1]);
        break;

    case $uri === '/server-plans':
    case $uri === '/plans':
        (new HomeController)->plans();
        break;

    case $uri === '/news':
        (new HomeController)->newsList();
        break;
    case preg_match('#^/news/([\w-]+)$#u', $uri, $m):
        (new HomeController)->newsShow($m[1]);
        break;

    case $uri === '/contact':
        (new HomeController)->contact();
        break;

    case $uri === '/admin' || $uri === '/admin/dashboard':
        (new AdminController)->dashboard();
        break;

    case preg_match('#^/admin/([\w-]+)/?(create|edit/(\d+)|delete/(\d+))?$#', $uri, $m):
        $resource = $m[1];
        $action   = $m[2] ?? 'index';
        $id       = $m[3] ?? $m[4] ?? null;
        (new AdminResourceController)->handle($resource, $action, $id);
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
}
