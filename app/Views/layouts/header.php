<?php
$pageTitle = 'Quảng Trị Travel';
if (isset($title)) {
    $pageTitle = $title;
}
$searchText = '';
if (isset($searchQuery) && is_string($searchQuery)) {
    $searchText = $searchQuery;
}
$activePage = isset($activePage) && is_string($activePage) ? $activePage : '';
$successMessage = flash('success');
$errorMessage = flash('error');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?> | Quảng Trị Travel</title>
    <link rel="stylesheet" href="<?php echo e(asset('/css/style.css') . '?v=' . filemtime(ROOT_PATH . '/public/css/style.css')); ?>">
</head>
<body>

<header class="header">
    <div class="container header-inner">
        <a href="<?php echo e(url('/')); ?>" class="logo" aria-label="Quảng Trị Travel - Trang chủ">
            <img src="<?php echo e(asset('/images/images%20(1).jpg')); ?>" alt="Rừng lá phong - Quảng Trị Travel">
        </a>

        <form class="search-box" action="<?php echo e(url('/')); ?>" method="get" role="search">
            <label class="visually-hidden" for="site-search">Tìm kiếm tour hoặc địa điểm</label>
            <input
                id="site-search"
                name="q"
                type="search"
                value="<?php echo e($searchText); ?>"
                placeholder="Tìm kiếm..."
            >
            <button class="search-submit" type="submit" aria-label="Tìm kiếm">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <circle cx="10.8" cy="10.8" r="6.8"></circle>
                    <path d="m16 16 4.5 4.5"></path>
                </svg>
            </button>
        </form>

        <nav class="nav" aria-label="Điều hướng chính">
            <a href="<?php echo e(url('/')); ?>" class="<?php echo $activePage === 'home' ? 'active' : ''; ?>">Trang chủ</a>
            <a href="<?php echo e(url('/locations')); ?>" class="<?php echo $activePage === 'locations' ? 'active' : ''; ?>">Địa điểm nổi bật</a>
             <a href="<?php echo e(url('/register')); ?>">Tour</a>
            <a href="<?php echo e(url('/login.php')); ?>">Đăng Ký </a>
            <a href="<?php echo e(url('/register')); ?>">Đăng Nhập</a>
           
        </nav>
    </div>
</header>

<main class="container page-content">
    <?php if ($successMessage !== null): ?>
        <div class="alert alert-success" role="status">
            <?php echo e($successMessage); ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage !== null): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e($errorMessage); ?>
        </div>
    <?php endif; ?>