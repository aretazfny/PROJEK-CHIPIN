<?php

class router
{
    private array $routes = [];

    // ── Registrasi route ────────────────────────────────────────────────────

    public function get(string $path, string $action, string $middleware = ''): void
    {
        $this->routes[] = [
            'method'     => 'GET',
            'path'       => $path,
            'action'     => $action,
            'middleware' => $middleware,
        ];
    }

    public function post(string $path, string $action, string $middleware = ''): void
    {
        $this->routes[] = [
            'method'     => 'POST',
            'path'       => $path,
            'action'     => $action,
            'middleware' => $middleware,
        ];
    }

    // ── Dispatch request ────────────────────────────────────────────────────

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $url    = trim($_GET['url'] ?? '/', '/');
        $url    = '/' . $url;

        foreach ($this->routes as $route) {
            $pattern = $this->toRegex($route['path']);

            if ($route['method'] === $method && preg_match($pattern, $url, $params)) {
                array_shift($params); // hapus full match

                // Jalankan middleware jika ada
                if (!empty($route['middleware'])) {
                    $this->runMiddleware($route['middleware']);
                }

                // Panggil controller@method
                $this->callAction($route['action'], $params);
                return;
            }
        }

        // Route tidak ditemukan
        $this->abort(404);
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function toRegex(string $path): string
    {
        // Ubah {param} menjadi regex capture group
        $pattern = preg_replace('/\{[a-zA-Z_]+\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function callAction(string $action, array $params): void
    {
        [$controllerName, $method] = explode('@', $action);

        $file = APP_PATH . '/Controllers/' . $controllerName . '.php';

        if (!file_exists($file)) {
            $this->abort(500, "Controller {$controllerName} tidak ditemukan.");
        }

        require_once $file;

        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            $this->abort(500, "Method {$method} tidak ditemukan di {$controllerName}.");
        }

        call_user_func_array([$controller, $method], $params);
    }

    private function runMiddleware(string $name): void
    {
        require_once APP_PATH . '/Core/Middleware.php';
        Middleware::run($name);
    }

    private function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        $msg = $message ?: match($code) {
            404 => 'Halaman tidak ditemukan.',
            500 => 'Terjadi kesalahan server.',
            default => 'Error.'
        };
        echo "<h2>Error {$code}</h2><p>{$msg}</p>";
        exit;
    }
}