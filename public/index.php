<?php
declare(strict_types=1);
session_start();

/* ================= Autoload ================= */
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

/* ================= DB Consts ================= */
define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_NAME', getenv('DB_NAME') ?: 'techco_db');
define('DB_USER', getenv('DB_USER') ?: 'db');
define('DB_PASS', getenv('DB_PASS') ?: 'db');

/* ================= View Renderer ================= */
function render(string $view, array $data = []): void {
    extract($data);
    $viewFile = __DIR__ . '/../views/' . $view . '.php';
    $layout   = __DIR__ . '/../views/layout.php';
    if (!is_file($viewFile)) { http_response_code(404); echo "View not found"; return; }
    include $layout;
}

/* ================= Uses ================= */
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\AdminResourceController;
use App\Controllers\RolePermissionController;
use App\Models\Auth;

/* ================= Request Basics ================= */
$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri    = rtrim($path, '/') ?: '/';


if (str_starts_with($uri, '/admin')) {
  
    Auth::requirePermission('view_admin');
}

/* ============== Routes ============== */
switch (true) {

    /* ---------- Public ---------- */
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

    /* ---------- Admin: Dashboard ---------- */
    case $uri === '/admin':
    case $uri === '/admin/dashboard':
        (new AdminController)->dashboard();
        break;

    /* ---------- Admin: Roles ⇄ Permissions ---------- */
    case $method === 'GET'  && $uri === '/admin/roles/perms':
        (new RolePermissionController())->index();
        break;

    case $method === 'POST' && $uri === '/admin/roles/perms/save':
        (new RolePermissionController())->save();
        break;

    /* ---------- Admin: Generic Resource CRUD ---------- */
    case preg_match('#^/admin/([\w-]+)(?:/(create|edit|delete)(?:/(\d+))?)?$#', $uri, $m):
        $resource = $m[1];
        $action   = $m[2] ?? 'index';
        $id       = $m[3] ?? null;
        (new AdminResourceController)->handle($resource, $action, $id);
        break;

    /* ---------- 404 ---------- */
    default:
        http_response_code(404);
        echo "404 Not Found";
}
