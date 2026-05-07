<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$adminPageTitle = mideye_t('admin_dashboard');

$counts = [
    'bookings' => (int) mideye_db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    'cargo' => (int) mideye_db()->query('SELECT COUNT(*) FROM cargo_shipments')->fetchColumn(),
    'users' => (int) mideye_db()->query('SELECT COUNT(*) FROM users WHERE role = \'user\'')->fetchColumn(),
];

require_once __DIR__ . '/includes/a_header.php';
?>
<div class="container">
    <h1><?= mideye_h(mideye_t('admin_dashboard')) ?></h1>
    <div class="form-grid cols-2" style="margin-top:20px">
        <div class="panel">
            <h2 style="margin-top:0"><?= mideye_lang() === 'so' ? 'Tigidhada' : 'Bookings' ?></h2>
            <p style="font-size:2rem;font-weight:800"><?= (int) $counts['bookings'] ?></p>
            <a href="<?= mideye_h(mideye_url('/admin/bookings.php')) ?>"><?= mideye_t('admin_bookings') ?></a>
        </div>
        <div class="panel">
            <h2 style="margin-top:0"><?= mideye_lang() === 'so' ? 'Xamuulka' : 'Cargo' ?></h2>
            <p style="font-size:2rem;font-weight:800"><?= (int) $counts['cargo'] ?></p>
            <a href="<?= mideye_h(mideye_url('/admin/cargo.php')) ?>"><?= mideye_t('admin_cargo') ?></a>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/a_footer.php'; ?>
