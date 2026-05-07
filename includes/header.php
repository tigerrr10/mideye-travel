<?php
declare(strict_types=1);
/** @var string $pageTitle */
$user = mideye_current_user();
$lang = mideye_lang();
?>
<!DOCTYPE html>
<html lang="<?= $lang === 'so' ? 'so' : 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= mideye_h($pageTitle ?? '') ?> — <?= mideye_h(mideye_t('site_name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= mideye_h(mideye_url('/assets/css/style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#main"><?= mideye_lang() === 'so' ? 'U gudub waxyaabaha' : 'Skip to content' ?></a>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= mideye_h(mideye_url('/index.php')) ?>">
            <span class="logo-mark">ME</span>
            <span class="logo-text">MidEye</span>
        </a>
        <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" id="navToggle"><?= mideye_lang() === 'so' ? 'Menu' : 'Menu' ?></button>
        <nav class="primary-nav" id="primary-nav">
            <a href="<?= mideye_h(mideye_url('/index.php')) ?>"><?= mideye_t('nav_home') ?></a>
            <a href="<?= mideye_h(mideye_url('/travel.php')) ?>"><?= mideye_t('nav_travel') ?></a>
            <a href="<?= mideye_h(mideye_url('/cargo.php')) ?>"><?= mideye_t('nav_cargo') ?></a>
            <a href="<?= mideye_h(mideye_url('/payment.php')) ?>"><?= mideye_t('nav_payment') ?></a>
            <a href="<?= mideye_h(mideye_url('/my_bookings.php')) ?>"><?= mideye_t('nav_my_bookings') ?></a>
            <a href="<?= mideye_h(mideye_url('/track_cargo.php')) ?>"><?= mideye_t('nav_track') ?></a>
            <a href="<?= mideye_h(mideye_url('/contact.php')) ?>"><?= mideye_t('nav_contact') ?></a>
            <?php if ($user): ?>
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                    <a href="<?= mideye_h(mideye_url('/admin/index.php')) ?>" class="nav-admin"><?= mideye_t('nav_admin') ?></a>
                <?php endif; ?>
                <a href="<?= mideye_h(mideye_url('/logout.php')) ?>"><?= mideye_t('nav_logout') ?></a>
            <?php else: ?>
                <a href="<?= mideye_h(mideye_url('/login.php')) ?>"><?= mideye_t('nav_login') ?></a>
                <a class="btn btn-sm btn-gold" href="<?= mideye_h(mideye_url('/register.php')) ?>"><?= mideye_t('nav_register') ?></a>
            <?php endif; ?>
        </nav>
        <div class="header-tools">
            <a class="lang-toggle" href="<?= mideye_h(mideye_url('/set_lang.php?lang=' . ($lang === 'en' ? 'so' : 'en') . '&next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/'))) ?>"><?= $lang === 'en' ? 'Soomaali' : 'English' ?></a>
        </div>
    </div>
</header>
<main id="main" class="site-main">
