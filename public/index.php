<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// Static file passthrough for PHP built-in server
if (PHP_SAPI === 'cli-server') {
    $urlPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $file = __DIR__ . $urlPath;
    if ($urlPath !== '/' && is_file($file)) {
        return false;
    }
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

require_once BASE_PATH . '/app/Core/Helpers.php';

\App\Core\Env::load(BASE_PATH . '/.env');
\App\Core\Session::start();
\App\Core\Lang::init($_GET['lang'] ?? null);

try {
    $router = new \App\Core\Router();
    $registerRoutes = require BASE_PATH . '/config/routes.php';
    $registerRoutes($router);
    $router->dispatch(new \App\Core\Request());
} catch (\Throwable $e) {
    $logDir = BASE_PATH . '/storage/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0775, true);
    }
    error_log(sprintf("[%s] %s in %s:%d\n", date('Y-m-d H:i:s'), $e->getMessage(), $e->getFile(), $e->getLine()), 3, $logDir . '/app.log');
    http_response_code(500);
    if (config('app', 'debug', false)) {
        echo '<pre style="direction:ltr;padding:20px;background:#1e2328;color:#f87171;">' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>';
    } else {
        echo 'حدث خطأ غير متوقع في الخادم.';
    }
}
