<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler, array $middlewares = []): void
    {
        $this->add('GET', $pattern, $handler, $middlewares);
    }

    public function post(string $pattern, array $handler, array $middlewares = []): void
    {
        $this->add('POST', $pattern, $handler, $middlewares);
    }

    private function add(string $method, string $pattern, array $handler, array $middlewares): void
    {
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#u';
        $this->routes[] = [
            'method'      => $method,
            'pattern'     => $pattern,
            'regex'       => $regex,
            'handler'     => $handler,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        if ($method === 'POST' && !CSRF::verify($request->csrfSubmitted())) {
            if ($request->isAjax()) {
                http_response_code(419);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => __('msg_session_expired')]);
                return;
            }
            Session::flash('error', __('msg_csrf_error'));
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('/')));
            return;
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            foreach ($route['middlewares'] as $mw) {
                if ($mw === 'auth' && !Auth::check()) {
                    Session::set('intended_url', $path);
                    Session::flash('error', __('msg_login_required'));
                    header('Location: ' . url('/login'));
                    return;
                }
                if ($mw === 'admin' && !Auth::isAdmin()) {
                    if (!Auth::check()) {
                        Session::set('intended_url', $path);
                        Session::flash('error', __('msg_admin_required'));
                        header('Location: ' . url('/login'));
                        return;
                    }
                    http_response_code(403);
                    require BASE_PATH . '/app/Views/errors/403.php';
                    return;
                }
                if ($mw === 'guest' && Auth::check()) {
                    header('Location: ' . url('/'));
                    return;
                }
            }

            $params = [];
            foreach ($matches as $key => $val) {
                if (is_string($key)) {
                    $params[$key] = urldecode($val);
                }
            }

            [$class, $action] = $route['handler'];
            $controller = new $class();
            $controller->$action($request, $params);
            return;
        }

        http_response_code(404);
        require BASE_PATH . '/app/Views/errors/404.php';
    }
}
