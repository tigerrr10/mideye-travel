<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$user = mideye_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !mideye_csrf_verify($_POST['csrf'] ?? null)) {
    $_SESSION['flash_error'] = 'Invalid request.';
    mideye_redirect('/cargo.php');
}

$from = trim((string) ($_POST['from_city'] ?? ''));
$to = trim((string) ($_POST['to_city'] ?? ''));
$sender = trim((string) ($_POST['sender_name'] ?? ''));
$receiver = trim((string) ($_POST['receiver_name'] ?? ''));
$rphone = trim((string) ($_POST['receiver_phone'] ?? ''));
$weight = (float) ($_POST['weight'] ?? 0);
$dims = trim((string) ($_POST['dimensions'] ?? ''));
$contents = trim((string) ($_POST['contents_description'] ?? ''));
$currency = ($_POST['currency'] ?? 'USD') === 'SOS' ? 'SOS' : 'USD';

if ($from === '' || $to === '' || $sender === '' || $receiver === '' || $rphone === '' || $weight <= 0) {
    $_SESSION['flash_error'] = 'Please fill all required fields.';
    mideye_redirect('/cargo.php');
}

$st = mideye_db()->prepare(
    'SELECT cr.price_per_kg_usd FROM cities c JOIN cargo_rates cr ON cr.city_id = c.id WHERE c.name = ? LIMIT 1'
);
$st->execute([$to]);
$rate = (float) ($st->fetchColumn() ?: 2.5);
$priceUsd = round($weight * $rate, 2);
$price = $priceUsd;
$cur = 'USD';
if ($currency === 'SOS') {
    if (empty($_SESSION['_usd_sos_rate']['r'])) {
        $_SESSION['_usd_sos_rate'] = ['r' => 571.0, 't' => time()];
    }
    $price = round($priceUsd * (float) $_SESSION['_usd_sos_rate']['r'], 2);
    $cur = 'SOS';
}

$track = mideye_generate_tracking_no();
$loc = $from;

$ins = mideye_db()->prepare(
    'INSERT INTO cargo_shipments (
        user_id, from_city, to_city, sender_name, receiver_name, receiver_phone,
        weight, dimensions, contents_description, price, currency, status, tracking_no, payment_status, current_location
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
);
$ins->execute([
    (int) $user['id'],
    $from,
    $to,
    $sender,
    $receiver,
    $rphone,
    $weight,
    $dims === '' ? null : $dims,
    $contents === '' ? null : $contents,
    $price,
    $cur,
    'pending',
    $track,
    'pending',
    $loc,
]);

$_SESSION['pay_target'] = ['type' => 'cargo', 'id' => (int) mideye_db()->lastInsertId()];
mideye_redirect('/payment.php');
