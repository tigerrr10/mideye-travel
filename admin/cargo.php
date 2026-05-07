<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$adminPageTitle = mideye_t('admin_cargo');

$waLink = $_SESSION['admin_cargo_wa'] ?? null;
unset($_SESSION['admin_cargo_wa']);

$rows = mideye_db()->query(
    'SELECT c.*, u.email FROM cargo_shipments c JOIN users u ON u.id = c.user_id ORDER BY c.created_at DESC LIMIT 200'
)->fetchAll();

require_once __DIR__ . '/includes/a_header.php';
?>
<div class="container">
    <h1><?= mideye_h(mideye_t('admin_cargo')) ?></h1>
    <?php if ($waLink): ?>
        <div class="alert alert-success">
            Customer WhatsApp (prefilled status update):
            <a href="<?= mideye_h($waLink) ?>" target="_blank" rel="noopener">Open chat</a>
        </div>
    <?php endif; ?>
    <?php if (!$rows): ?>
        <div class="panel"><p class="muted">No cargo yet.</p></div>
    <?php endif; ?>
    <?php foreach ($rows as $r): ?>
        <div class="panel">
            <p><strong><?= mideye_h($r['tracking_no']) ?></strong> — <?= mideye_h($r['from_city']) ?> → <?= mideye_h($r['to_city']) ?> · <?= mideye_h($r['receiver_name']) ?> (<?= mideye_h($r['receiver_phone']) ?>)</p>
            <p class="muted">Owner: <?= mideye_h($r['email']) ?> · Pay: <?= mideye_h($r['payment_status']) ?></p>
            <form method="post" action="<?= mideye_h(mideye_url('/admin/action_cargo_update.php')) ?>" class="form-grid cols-2">
                <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                <div>
                    <label>Status</label>
                    <select name="status">
                        <?php foreach (['pending', 'in_transit', 'arrived', 'delivered'] as $s): ?>
                            <option value="<?= mideye_h($s) ?>" <?= ($r['status'] ?? '') === $s ? 'selected' : '' ?>><?= mideye_h($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Current location</label>
                    <input name="current_location" maxlength="160" value="<?= mideye_h((string) ($r['current_location'] ?? '')) ?>">
                </div>
                <div style="grid-column:1/-1">
                    <button class="btn btn-primary" type="submit">Update &amp; prepare WhatsApp</button>
                </div>
            </form>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/a_footer.php'; ?>
