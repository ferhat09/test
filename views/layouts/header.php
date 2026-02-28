<?php require_once __DIR__ . '/../../config/bootstrap.php'; ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة نقل الأثاث</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="/views/admin/dashboard.php">Furniture Transport</a>
        <?php if (is_logged_in()): ?>
            <div class="navbar-nav">
                <a class="nav-link" href="/views/orders/index.php">الطلبات</a>
                <a class="nav-link" href="/views/trips/index.php">الرحلات</a>
                <a class="nav-link" href="/views/wallets/index.php">المحافظ</a>
                <a class="nav-link" href="/views/admin/masters.php">الإدارة</a>
                <a class="nav-link" href="/views/reports/index.php">التقارير</a>
                <a class="nav-link text-warning" href="/scripts/logout.php">خروج</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
