<?php
declare(strict_types=1);
$mAdmin = mideye_require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= mideye_h($adminPageTitle ?? 'Admin') ?> — MidEye</title>
    <link rel="stylesheet" href="<?= mideye_h(mideye_url('/assets/css/style.css')) ?>">
    <style>
        .admin-bar { background: #0a2342; color: #fff; padding: 12px 0; margin-bottom: 24px; }
        .admin-bar .container { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
        .admin-bar a { color: #e3c565; font-weight: 700; text-decoration: none; margin-right: 14px; }
    </style>
</head>
<body>
<div class="admin-bar">
    <div class="container">
        <strong>MidEye Admin</strong>
        <nav>
            <a href="<?= mideye_h(mideye_url('/admin/index.php')) ?>"><?= mideye_t('admin_dashboard') ?></a>
            <a href="<?= mideye_h(mideye_url('/admin/cities.php')) ?>"><?= mideye_t('admin_cities') ?></a>
            <a href="<?= mideye_h(mideye_url('/admin/schedules.php')) ?>"><?= mideye_t('admin_schedules') ?></a>
            <a href="<?= mideye_h(mideye_url('/admin/bookings.php')) ?>"><?= mideye_t('admin_bookings') ?></a>
            <a href="<?= mideye_h(mideye_url('/admin/cargo.php')) ?>"><?= mideye_t('admin_cargo') ?></a>
            <a href="<?= mideye_h(mideye_url('/index.php')) ?>">Site</a>
            <a href="<?= mideye_h(mideye_url('/logout.php')) ?>"><?= mideye_t('nav_logout') ?></a>
        </nav>
    </div>
</div>
<main class="site-main">
