<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>G-Shoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand fw-bold" href="index.php?controller=home" style="font-size:1.5em;letter-spacing:2px;">GSHOES</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php?controller=home">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=product">Sản phẩm</a></li>
                <?php if (is_admin()): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?controller=category">Danh mục</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?controller=order">Đơn hàng</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?controller=member">Thành viên</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?controller=admin">Quản trị</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item">
                        <span class="nav-link">Xin chào, <?= htmlspecialchars($_SESSION['user']['tentv'] ?? '') ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=user&action=logout">Đăng xuất</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=user&action=login">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=user&action=register">Đăng ký</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=home&action=cart">Giỏ hàng</a></li>
            </ul>
        </div>
    </nav>
    <div class="container mt-3"></div>