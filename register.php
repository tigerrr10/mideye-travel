<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if (mideye_current_user()) {
    mideye_redirect('/index.php');
}

$pageTitle = mideye_t('register_title');
$err = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
require_once __DIR__ . '/includes/header.php';

$citiesStmt = mideye_db()->query('SELECT name, country FROM cities ORDER BY country, name');
$cities = $citiesStmt->fetchAll();
?>
<div class="container page-title">
    <h1><?= mideye_h(mideye_t('register_title')) ?></h1>
</div>
<div class="container" style="max-width:560px">
    <?php if ($err): ?>
        <div class="alert alert-error"><?= mideye_h($err) ?></div>
    <?php endif; ?>
    <div class="panel">
        <form method="post" action="<?= mideye_h(mideye_url('/action_register.php')) ?>" class="form-grid">
            <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
            <div>
                <label for="full_name"><?= mideye_h(mideye_t('full_name')) ?></label>
                <input id="full_name" name="full_name" required maxlength="160">
            </div>
            <div>
                <label for="email"><?= mideye_h(mideye_t('email')) ?></label>
                <input id="email" name="email" type="email" required maxlength="190">
            </div>
            <div>
                <label for="phone"><?= mideye_h(mideye_t('phone_field')) ?></label>
                <input id="phone" name="phone" required maxlength="32" placeholder="252...">
            </div>
            <div>
                <label for="city"><?= mideye_h(mideye_t('city')) ?></label>
                <select id="city" name="city" required>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= mideye_h($c['name']) ?>"><?= mideye_h($c['name'] . ' — ' . $c['country']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="password"><?= mideye_h(mideye_t('password')) ?></label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            </div>
            <button class="btn btn-primary btn-block" type="submit"><?= mideye_h(mideye_t('nav_register')) ?></button>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
