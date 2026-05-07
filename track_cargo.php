<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = mideye_t('track_cargo');

$q = trim((string) ($_GET['q'] ?? ''));
$row = null;
if ($q !== '') {
    $st = mideye_db()->prepare('SELECT tracking_no, from_city, to_city, status, current_location, weight, payment_status, created_at FROM cargo_shipments WHERE tracking_no = ? LIMIT 1');
    $st->execute([$q]);
    $row = $st->fetch();
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container page-title">
    <h1><?= mideye_h(mideye_t('track_cargo')) ?></h1>
    <p class="muted"><?= mideye_lang() === 'so' ? 'Geli lambarka raadraaca (tusaale CG-...).' : 'Enter your tracking number (e.g. CG-...).' ?></p>
</div>
<div class="container" style="max-width:640px">
    <div class="panel">
        <form method="get" class="form-grid">
            <div>
                <label for="q"><?= mideye_h(mideye_t('tracking_no')) ?></label>
                <input id="q" name="q" value="<?= mideye_h($q) ?>" required maxlength="32">
            </div>
            <button class="btn btn-primary" type="submit"><?= mideye_h(mideye_t('nav_track')) ?></button>
        </form>
    </div>
    <?php if ($q !== ''): ?>
        <div class="panel">
            <?php if (!$row): ?>
                <div class="alert alert-error"><?= mideye_h(mideye_t('not_found')) ?></div>
            <?php else: ?>
                <h2 style="margin-top:0"><?= mideye_h(mideye_t('shipment_details')) ?></h2>
                <p><strong><?= mideye_h(mideye_t('tracking_no')) ?>:</strong> <?= mideye_h($row['tracking_no']) ?></p>
                <p><strong><?= mideye_h(mideye_t('from')) ?>:</strong> <?= mideye_h($row['from_city']) ?> → <strong><?= mideye_h($row['to_city']) ?></strong></p>
                <p><strong><?= mideye_h(mideye_t('status')) ?>:</strong> <?= mideye_h($row['status']) ?></p>
                <p><strong><?= mideye_h(mideye_t('current_loc')) ?>:</strong> <?= mideye_h($row['current_location'] ?? '—') ?></p>
                <p><strong><?= mideye_h(mideye_t('weight')) ?>:</strong> <?= mideye_h((string) $row['weight']) ?> kg</p>
                <p class="muted"><?= mideye_lang() === 'so' ? 'Lacag' : 'Payment' ?>: <?= mideye_h($row['payment_status']) ?></p>
                <?php
                $wa = mideye_whatsapp_business_link(
                    mideye_whatsapp_cargo_message([
                        'event' => 'Tracking inquiry',
                        'tracking_no' => $row['tracking_no'],
                        'from_city' => $row['from_city'],
                        'to_city' => $row['to_city'],
                        'weight' => $row['weight'],
                        'price' => '',
                        'currency' => 'USD',
                        'sender_name' => '',
                        'receiver_name' => '',
                        'receiver_phone' => '',
                        'status' => $row['status'],
                        'current_location' => $row['current_location'] ?? '',
                        'payment_method' => '',
                        'payment_status' => $row['payment_status'],
                    ])
                );
                ?>
                <p><a class="btn btn-primary" href="<?= mideye_h($wa) ?>" target="_blank" rel="noopener"><?= mideye_h(mideye_t('wa_chat')) ?></a></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
