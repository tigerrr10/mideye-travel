<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$adminPageTitle = mideye_t('admin_bookings');

$rows = mideye_db()->query(
    'SELECT b.*, u.full_name, u.email FROM bookings b JOIN users u ON u.id = b.user_id ORDER BY b.created_at DESC LIMIT 200'
)->fetchAll();

require_once __DIR__ . '/includes/a_header.php';
?>
<div class="container">
    <h1><?= mideye_h(mideye_t('admin_bookings')) ?></h1>
    <div class="panel" style="margin-top:16px">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ref</th>
                        <th>Customer</th>
                        <th>Route</th>
                        <th>Date</th>
                        <th>Seat</th>
                        <th>Amount</th>
                        <th>Pay</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= mideye_h($r['booking_ref']) ?></td>
                            <td><?= mideye_h($r['full_name']) ?><br><span class="muted"><?= mideye_h($r['email']) ?></span></td>
                            <td><?= mideye_h($r['from_city']) ?> → <?= mideye_h($r['to_city']) ?></td>
                            <td><?= mideye_h($r['travel_date']) ?></td>
                            <td><?= mideye_h($r['seat_no']) ?></td>
                            <td><?= mideye_h($r['currency'] . ' ' . number_format((float) $r['price'], 2)) ?></td>
                            <td><?= mideye_h($r['payment_status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/a_footer.php'; ?>
