<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    public function add(string $method, string $pattern, array $handler, array $middleware = []): void
    {
        $normalized = '/' . trim($pattern, '/');
        if ($normalized === '//') {
            $normalized = '/';
        }
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $normalized,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $method = strtoupper($method);
        $path = $this->resolvePath($requestUri);

        if ($method === 'POST') {
            $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            if (!Security::verifyCsrf(is_string($token) ? $token : null)) {
                http_response_code(419);
                $this->renderError(419, 'Sesi formulir kedaluwarsa atau token CSRF tidak valid. Silakan muat ulang halaman dan coba lagi.');
                return;
            }
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $params = $this->matchPattern($route['pattern'], $path);
            if ($params === null) {
                continue;
            }

            foreach ($route['middleware'] as $mwClass) {
                $mw = new $mwClass();
                if ($mw->handle() === false) {
                    return;
                }
            }

            [$controllerClass, $action] = $route['handler'];
            $controller = new $controllerClass();
            call_user_func_array([$controller, $action], $params);
            return;
        }

        http_response_code(404);
        $this->renderError(404, 'Halaman yang kamu cari tidak ditemukan.');
    }

    private function resolvePath(string $requestUri): string
    {
        $rawPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        $baseUrl = ks_base_url();

        if ($baseUrl !== '' && str_starts_with($rawPath, $baseUrl)) {
            $rawPath = substr($rawPath, strlen($baseUrl));
        }

        $path = '/' . trim((string) $rawPath, '/');
        if ($path === '/index.php') {
            return '/';
        }
        if (str_starts_with($path, '/index.php/')) {
            $path = substr($path, strlen('/index.php'));
        }
        return $path === '' ? '/' : $path;
    }

    private function matchPattern(string $pattern, string $path): ?array
    {
        if ($pattern === $path) {
            return [];
        }
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '([^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        if (preg_match($regex, $path, $matches)) {
            array_shift($matches);
            return array_map('urldecode', $matches);
        }
        return null;
    }

    private function renderError(int $code, string $message): void
    {
        $viewPath = ks_base_path('app/views/errors/error.php');
        if (is_file($viewPath)) {
            $pageTitle = 'Kesalahan ' . $code;
            $errorCode = $code;
            $errorMessage = $message;
            require $viewPath;
            return;
        }
        echo e((string) $code . ' - ' . $message);
    }
}
