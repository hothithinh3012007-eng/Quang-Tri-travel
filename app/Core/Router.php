<?php
declare(strict_types=1);

class Router
{
    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $basePath = rtrim(url('/'), '/');

        if ($basePath !== '' && strpos($requestPath, $basePath) === 0) {
            $requestPath = substr($requestPath, strlen($basePath));
        }

        $requestPath = '/' . trim($requestPath, '/');
        $controller = new HomeController();

        if ($method === 'GET' && $requestPath === '/') {
            $controller->index();
            return;
        }

        if ($method === 'GET' && $requestPath === '/locations') {
            $controller->locations();
            return;
        }

        http_response_code(404);
        render('errors/404', ['title' => 'Không tìm thấy trang']);
    }
}