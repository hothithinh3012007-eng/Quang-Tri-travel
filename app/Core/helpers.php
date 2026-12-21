<?php
declare(strict_types=1);

// Chuyển ký tự đặc biệt để chữ không bị hiểu nhầm là mã HTML.
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Tạo đường dẫn đến trang trong dự án.
function url(string $path = ''): string
{
    $folder = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/');
    return $folder . '/' . ltrim($path, '/');
}

// Tạo đường dẫn đến ảnh, CSS hoặc file trong thư mục public.
function asset(string $path): string
{
    return url('/public/' . ltrim($path, '/'));
}

// Nạp phần đầu trang, nội dung trang và phần cuối trang.
function render(string $view, array $data = []): void
{
    // Chuyển dữ liệu từ controller thành biến để trang sử dụng.
    $title = $data['title'] ?? '';
    $searchQuery = $data['searchQuery'] ?? '';
    $activePage = $data['activePage'] ?? '';
    $featuredTours = $data['featuredTours'] ?? [];
    $searchResults = $data['searchResults'] ?? [];

    $viewPath = ROOT_PATH . '/app/Views/' . $view . '.php';

    if (!is_file($viewPath)) {
        $viewPath = ROOT_PATH . '/app/Views/' . $view . '.html';
    }

    if (!is_file($viewPath)) {
        throw new RuntimeException('View not found: ' . $view);
    }

    require ROOT_PATH . '/app/Views/layouts/header.php';
    require $viewPath;
    require ROOT_PATH . '/app/Views/layouts/footer.php';
}

