<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function base_path(): string
{
    $directory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    if (substr($directory, -7) === '/public') {
        $directory = substr($directory, 0, -7);
    }

    return $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
}

function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('/public/' . ltrim($path, '/'));
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require ROOT_PATH . '/app/Views/layouts/header.php';

    $phpView = ROOT_PATH . '/app/Views/' . $view . '.php';
    $htmlView = ROOT_PATH . '/app/Views/' . $view . '.html';
    if (is_file($phpView)) {
        require $phpView;
    } elseif (is_file($htmlView)) {
        require $htmlView;
    } else {
        throw new RuntimeException('View not found: ' . $view);
    }

    require ROOT_PATH . '/app/Views/layouts/footer.php';
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}
