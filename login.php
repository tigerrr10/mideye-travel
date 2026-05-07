<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if (mideye_current_user()) {
    mideye_redirect('/index.php');
}

$pageTitle = mideye_t('login_title');
$err = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
require_once __DIR__ . '/includes/header.php';
?>
<div class="container page-title">
    <h1><?= mideye_h(mideye_t('login_title')) ?></h1>
    <p class="muted"><?= mideye_lang() === 'so' ? 'Gal akoonkaaga MidEye.' : 'Sign in to your MidEye account.' ?></p>
</div>
<div class="container" style="max-width:480px">
    <?php if ($err): ?>
        <div class="alert alert-error"><?= mideye_h($err) ?></div>
    <?php endif; ?>
    <div class="panel">
        <form method="post" action="<?= mideye_h(mideye_url('/action_login.php')) ?>" class="form-grid">
            <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
            <input type="hidden" name="next" value="<?= mideye_h(is_string($_GET['next'] ?? null) ? ($_GET['next'] ?? '') : '') ?>">
            <div>
                <label for="email"><?= mideye_h(mideye_t('email')) ?></label>
                <input id="email" name="email" type="email" required autocomplete="username">
            </div>
            <div>
                <label for="password"><?= mideye_h(mideye_t('password')) ?></label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <button class="btn btn-primary btn-block" type="submit"><?= mideye_h(mideye_t('nav_login')) ?></button>
        </form>
        <p class="muted" style="margin-top:16px"><?= mideye_lang() === 'so' ? 'Ma haysatid akoon?' : 'No account yet?' ?>
            <a href="<?= mideye_h(mideye_url('/register.php')) ?>"><?= mideye_h(mideye_t('nav_register')) ?></a></p>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
