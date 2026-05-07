<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$user = mideye_require_login();

$ref = trim((string) ($_GET['ref'] ?? ''));
if ($ref === '') {
    http_response_code(400);
    echo 'Missing ref';
    exit;
}

$st = mideye_db()->prepare('SELECT * FROM bookings WHERE booking_ref = ? AND user_id = ? LIMIT 1');
$st->execute([$ref, (int) $user['id']]);
$b = $st->fetch();
if (!$b || ($b['payment_status'] ?? '') !== 'paid') {
    http_response_code(404);
    echo 'Ticket not found or not paid.';
    exit;
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Ticket <?= htmlspecialchars($b['booking_ref'], ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 24px; color: #0a2342; }
        .box { max-width: 520px; margin: auto; border: 2px solid #c9a227; padding: 24px; border-radius: 12px; }
        h1 { margin: 0 0 8px; font-size: 1.25rem; }
        .ref { font-size: 1.4rem; font-weight: 800; letter-spacing: .05em; }
        table { width: 100%; margin-top: 16px; }
        td { padding: 6px 0; border-bottom: 1px solid #e8f1fb; }
        .muted { color: #4a5568; font-size: .9rem; margin-top: 20px; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
<div class="box">
    <h1>MidEye Travel — E-Ticket</h1>
    <p class="ref"><?= htmlspecialchars($b['booking_ref'], ENT_QUOTES, 'UTF-8') ?></p>
    <table>
        <tr><td>Passenger</td><td><strong><?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?></strong></td></tr>
        <tr><td>Route</td><td><strong><?= htmlspecialchars($b['from_city'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars($b['to_city'], ENT_QUOTES, 'UTF-8') ?></strong></td></tr>
        <tr><td>Date</td><td><?= htmlspecialchars($b['travel_date'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><td>Mode</td><td><?= htmlspecialchars($b['transport_type'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><td>Seat</td><td><?= htmlspecialchars($b['seat_no'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><td>Fare</td><td><?= htmlspecialchars($b['currency'] . ' ' . number_format((float) $b['price'], 2), ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><td>Payment</td><td><?= htmlspecialchars((string) $b['payment_method'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    </table>
    <p class="muted">Present this reference at the MidEye counter or to the driver. Safe travels.</p>
    <p class="no-print"><button onclick="window.print()">Print / Save PDF</button></p>
</div>
</body>
</html>
