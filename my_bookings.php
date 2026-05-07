<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$user = mideye_require_login();
$pageTitle = mideye_t('my_bookings');

$st = mideye_db()->prepare('SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC');
$st->execute([(int) $user['id']]);
$rows = $st->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="container page-title">
    <h1><?= mideye_h(mideye_t('my_bookings')) ?></h1>
</div>
<div class="container">
    <div class="panel">
        <?php if (!$rows): ?>
            <p class="muted"><?= mideye_lang() === 'so' ? 'Weli ma jirto tigidho.' : 'No bookings yet.' ?></p>
            <a class="btn btn-primary" href="<?= mideye_h(mideye_url('/travel.php')) ?>"><?= mideye_h(mideye_t('nav_travel')) ?></a>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><?= mideye_h(mideye_t('booking_ref')) ?></th>
                            <th><?= mideye_h(mideye_t('from')) ?></th>
                            <th><?= mideye_h(mideye_t('to')) ?></th>
                            <th><?= mideye_h(mideye_t('date')) ?></th>
                            <th><?= mideye_h(mideye_t('type')) ?></th>
                            <th><?= mideye_h(mideye_t('seat_number')) ?></th>
                            <th><?= mideye_lang() === 'so' ? 'Lacag' : 'Amount' ?></th>
                            <th><?= mideye_h(mideye_t('status')) ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td><?= mideye_h($r['booking_ref']) ?></td>
                                <td><?= mideye_h($r['from_city']) ?></td>
                                <td><?= mideye_h($r['to_city']) ?></td>
                                <td><?= mideye_h($r['travel_date']) ?></td>
                                <td><?= mideye_h($r['transport_type']) ?></td>
                                <td><?= mideye_h($r['seat_no']) ?></td>
                                <td><?= mideye_h($r['currency'] . ' ' . number_format((float) $r['price'], 2)) ?></td>
                                <td><?= mideye_h($r['payment_status']) ?></td>
                                <td>
                                    <?php if (($r['payment_status'] ?? '') === 'paid'): ?>
                                        <a href="<?= mideye_h(mideye_url('/eticket.php?ref=' . rawurlencode($r['booking_ref']))) ?>" target="_blank"><?= mideye_h(mideye_t('print_ticket')) ?></a>
                                    <?php elseif (($r['payment_status'] ?? '') === 'pending'): ?>
                                        <a href="<?= mideye_h(mideye_url('/payment.php?resume=booking&id=' . (int) $r['id'])) ?>"><?= mideye_h(mideye_t('nav_payment')) ?></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <?php
    $cargo = mideye_db()->prepare('SELECT * FROM cargo_shipments WHERE user_id = ? ORDER BY created_at DESC LIMIT 50');
    $cargo->execute([(int) $user['id']]);
    $crows = $cargo->fetchAll();
    ?>
    <div class="panel" style="margin-top:24px">
        <h2 style="margin-top:0"><?= mideye_lang() === 'so' ? 'Xamuulkayga' : 'My cargo' ?></h2>
        <?php if (!$crows): ?>
            <p class="muted"><?= mideye_lang() === 'so' ? 'Weli ma jiro xamuul.' : 'No shipments yet.' ?></p>
            <a class="btn btn-gold" href="<?= mideye_h(mideye_url('/cargo.php')) ?>"><?= mideye_h(mideye_t('nav_cargo')) ?></a>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><?= mideye_h(mideye_t('tracking_no')) ?></th>
                            <th><?= mideye_h(mideye_t('from')) ?></th>
                            <th><?= mideye_h(mideye_t('to')) ?></th>
                            <th><?= mideye_h(mideye_t('status')) ?></th>
                            <th><?= mideye_h(mideye_t('nav_payment')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($crows as $c): ?>
                            <tr>
                                <td><?= mideye_h($c['tracking_no']) ?></td>
                                <td><?= mideye_h($c['from_city']) ?></td>
                                <td><?= mideye_h($c['to_city']) ?></td>
                                <td><?= mideye_h($c['status']) ?></td>
                                <td>
                                    <?php if (($c['payment_status'] ?? '') === 'pending'): ?>
                                        <a href="<?= mideye_h(mideye_url('/payment.php?resume=cargo&id=' . (int) $c['id'])) ?>"><?= mideye_h(mideye_t('nav_payment')) ?></a>
                                    <?php else: ?>
                                        <?= mideye_h($c['payment_status']) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
