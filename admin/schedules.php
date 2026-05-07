<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$adminPageTitle = mideye_t('admin_schedules');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && mideye_csrf_verify($_POST['csrf'] ?? null)) {
    $sid = (int) ($_POST['schedule_id'] ?? 0);
    if ($sid > 0 && isset($_POST['price_usd'], $_POST['total_seats'], $_POST['active'])) {
        mideye_db()->prepare('UPDATE schedules SET price_usd = ?, total_seats = ?, active = ? WHERE id = ?')->execute([
            max(0, (float) $_POST['price_usd']),
            max(1, (int) $_POST['total_seats']),
            (int) ($_POST['active'] ?? 0) ? 1 : 0,
            $sid,
        ]);
        $_SESSION['flash_admin'] = 'Schedule updated.';
    }
    mideye_redirect('/admin/schedules.php');
}

$flash = $_SESSION['flash_admin'] ?? null;
unset($_SESSION['flash_admin']);

$rows = mideye_db()->query(
    'SELECT s.*, cf.name AS from_name, ct.name AS to_name
     FROM schedules s
     JOIN cities cf ON cf.id = s.from_city_id
     JOIN cities ct ON ct.id = s.to_city_id
     ORDER BY s.id DESC'
)->fetchAll();

require_once __DIR__ . '/includes/a_header.php';
?>
<div class="container">
    <h1><?= mideye_h(mideye_t('admin_schedules')) ?></h1>
    <?php if ($flash): ?><div class="alert alert-info"><?= mideye_h($flash) ?></div><?php endif; ?>
    <?php foreach ($rows as $r): ?>
        <div class="panel">
            <form method="post" class="form-grid cols-2">
                <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
                <input type="hidden" name="schedule_id" value="<?= (int) $r['id'] ?>">
                <div><strong>#<?= (int) $r['id'] ?></strong> <?= mideye_h($r['transport_type']) ?> · <?= mideye_h($r['from_name']) ?> → <?= mideye_h($r['to_name']) ?> · <?= mideye_h(substr($r['departure_time'], 0, 5)) ?></div>
                <div></div>
                <div>
                    <label>Price USD</label>
                    <input name="price_usd" type="number" step="0.01" value="<?= mideye_h((string) $r['price_usd']) ?>">
                </div>
                <div>
                    <label>Total seats</label>
                    <input name="total_seats" type="number" value="<?= (int) $r['total_seats'] ?>">
                </div>
                <div>
                    <label><input type="checkbox" name="active" value="1" <?= (int) $r['active'] ? 'checked' : '' ?>> Active</label>
                </div>
                <div style="align-self:end">
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/a_footer.php'; ?>
