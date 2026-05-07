<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
mideye_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !mideye_csrf_verify($_POST['csrf'] ?? null)) {
    mideye_redirect('/admin/cargo.php');
}

$id = (int) ($_POST['id'] ?? 0);
$status = (string) ($_POST['status'] ?? '');
$loc = trim((string) ($_POST['current_location'] ?? ''));
$allowed = ['pending', 'in_transit', 'arrived', 'delivered'];

if ($id < 1 || !in_array($status, $allowed, true)) {
    mideye_redirect('/admin/cargo.php');
}

$st = mideye_db()->prepare('SELECT * FROM cargo_shipments WHERE id = ? LIMIT 1');
$st->execute([$id]);
$row = $st->fetch();
if (!$row) {
    mideye_redirect('/admin/cargo.php');
}

mideye_db()->prepare('UPDATE cargo_shipments SET status = ?, current_location = ? WHERE id = ?')->execute([
    $status,
    $loc === '' ? $row['current_location'] : $loc,
    $id,
]);

$msg = mideye_whatsapp_cargo_message([
    'event' => 'Status update',
    'tracking_no' => $row['tracking_no'],
    'from_city' => $row['from_city'],
    'to_city' => $row['to_city'],
    'weight' => $row['weight'],
    'price' => $row['price'],
    'currency' => $row['currency'],
    'sender_name' => $row['sender_name'],
    'receiver_name' => $row['receiver_name'],
    'receiver_phone' => $row['receiver_phone'],
    'status' => $status,
    'current_location' => $loc === '' ? (string) $row['current_location'] : $loc,
    'payment_method' => (string) ($row['payment_method'] ?? ''),
    'payment_status' => (string) ($row['payment_status'] ?? ''),
]);

$rp = preg_replace('/\D/', '', (string) $row['receiver_phone']);
if ($rp !== '') {
    $_SESSION['admin_cargo_wa'] = mideye_whatsapp_link($rp, $msg);
} else {
    $_SESSION['admin_cargo_wa'] = mideye_whatsapp_business_link($msg);
}

mideye_redirect('/admin/cargo.php');
