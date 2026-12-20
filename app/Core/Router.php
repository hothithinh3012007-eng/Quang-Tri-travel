<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $basePath = base_path();

        if ($basePath !== '' && strpos($requestPath, $basePath) === 0) {
            $requestPath = substr($requestPath, strlen($basePath));
        }

        $requestPath = '/' . trim($requestPath, '/');
        $handler = $this->routes[$method][$requestPath] ?? null;

        if ($handler === null) {
            http_response_code(404);
            render('errors/404', ['title' => 'Không tìm thấy trang']);
            return;
        }

        [$controllerName, $action] = explode('@', $handler, 2);
        $controller = new $controllerName();
        $controller->$action();
    }
}