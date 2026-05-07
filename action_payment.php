<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$user = mideye_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !mideye_csrf_verify($_POST['csrf'] ?? null)) {
    $_SESSION['flash_pay_err'] = 'Invalid session.';
    mideye_redirect('/payment.php');
}

$type = ($_POST['pay_type'] ?? '') === 'cargo' ? 'cargo' : 'booking';
$id = (int) ($_POST['pay_id'] ?? 0);
$method = (string) ($_POST['method'] ?? '');
$wallet = trim((string) ($_POST['wallet_phone'] ?? ''));
$card = trim((string) ($_POST['card_number'] ?? ''));

$allowed = ['hormuud_evc', 'golis', 'somtel_edahab', 'card_visa_master', 'cash_on_delivery'];
if (!in_array($method, $allowed, true) || $id < 1) {
    $_SESSION['flash_pay_err'] = 'Invalid payment selection.';
    mideye_redirect('/payment.php');
}

$pdo = mideye_db();
if ($type === 'booking') {
    $st = $pdo->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
    $st->execute([$id, (int) $user['id']]);
    $row = $st->fetch();
    if (!$row) {
        $_SESSION['flash_pay_err'] = 'Booking not found.';
        mideye_redirect('/payment.php');
    }
    if ($method === 'cash_on_delivery') {
        $_SESSION['flash_pay_err'] = 'Cash on delivery is only available for cargo.';
        mideye_redirect('/payment.php');
    }
    if (($row['payment_status'] ?? '') === 'paid') {
        $_SESSION['flash_pay_err'] = 'Already paid.';
        mideye_redirect('/payment.php');
    }
} else {
    $st = $pdo->prepare('SELECT * FROM cargo_shipments WHERE id = ? AND user_id = ? LIMIT 1');
    $st->execute([$id, (int) $user['id']]);
    $row = $st->fetch();
    if (!$row) {
        $_SESSION['flash_pay_err'] = 'Shipment not found.';
        mideye_redirect('/payment.php');
    }
}

$needsWallet = !in_array($method, ['card_visa_master', 'cash_on_delivery'], true);
if ($needsWallet && $wallet === '') {
    $_SESSION['flash_pay_err'] = 'Enter your mobile money number.';
    mideye_redirect('/payment.php');
}
if ($method === 'card_visa_master' && strlen(preg_replace('/\D/', '', $card)) < 12) {
    $_SESSION['flash_pay_err'] = 'Enter a valid-looking card number for the demo.';
    mideye_redirect('/payment.php');
}

$labels = [
    'hormuud_evc' => 'Hormuud EVC Plus',
    'golis' => 'Golis',
    'somtel_edahab' => 'Somtel E-Dahab',
    'card_visa_master' => 'Mastercard / Visa',
    'cash_on_delivery' => 'Cash on delivery',
];
$methodLabel = $labels[$method] ?? $method;

if ($method === 'cash_on_delivery') {
    $ok = true;
    $txn = 'COD-' . mideye_generate_txn_id('cod');
    $payStatus = 'cod_pending';
} else {
    $failRoll = random_int(1, 100);
    $ok = $failRoll > (int) MIDYEYE_PAYMENT_FAIL_PERCENT;
    $txn = mideye_generate_txn_id($method);
    $payStatus = $ok ? 'paid' : 'failed';
}

$pdo->beginTransaction();
try {
    if ($type === 'booking') {
        $bookPay = $ok ? 'paid' : 'failed';
        $pdo->prepare('UPDATE bookings SET payment_method = ?, payment_status = ? WHERE id = ?')->execute([
            $methodLabel,
            $bookPay,
            $id,
        ]);
        $amount = (float) $row['price'];
        $cur = $row['currency'];
        $pdo->prepare(
            'INSERT INTO payments (user_id, amount, currency, method, transaction_id, status, related_type, related_id)
             VALUES (?,?,?,?,?,?,?,?)'
        )->execute([
            (int) $user['id'],
            $amount,
            $cur,
            $methodLabel,
            $txn,
            $ok ? 'success' : 'failed',
            'booking',
            $id,
        ]);
    } else {
        if ($method === 'cash_on_delivery') {
            $pdo->prepare(
                'UPDATE cargo_shipments SET payment_method = ?, payment_status = ? WHERE id = ?'
            )->execute([$methodLabel, 'cod_pending', $id]);
            $pdo->prepare(
                'INSERT INTO payments (user_id, amount, currency, method, transaction_id, status, related_type, related_id)
                 VALUES (?,?,?,?,?,?,?,?)'
            )->execute([
                (int) $user['id'],
                (float) $row['price'],
                $row['currency'],
                $methodLabel,
                $txn,
                'success',
                'cargo',
                $id,
            ]);
        } else {
            $pdo->prepare(
                'UPDATE cargo_shipments SET payment_method = ?, payment_status = ? WHERE id = ?'
            )->execute([$methodLabel, $ok ? 'paid' : 'failed', $id]);
            $pdo->prepare(
                'INSERT INTO payments (user_id, amount, currency, method, transaction_id, status, related_type, related_id)
                 VALUES (?,?,?,?,?,?,?,?)'
            )->execute([
                (int) $user['id'],
                (float) $row['price'],
                $row['currency'],
                $methodLabel,
                $txn,
                $ok ? 'success' : 'failed',
                'cargo',
                $id,
            ]);
        }
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    $_SESSION['flash_pay_err'] = 'Payment could not be recorded.';
    mideye_redirect('/payment.php');
}

$fresh = null;
if ($type === 'booking') {
    $st2 = $pdo->prepare('SELECT b.*, u.phone FROM bookings b JOIN users u ON u.id = b.user_id WHERE b.id = ? AND b.user_id = ?');
    $st2->execute([$id, (int) $user['id']]);
    $fresh = $st2->fetch();
} else {
    $st2 = $pdo->prepare('SELECT * FROM cargo_shipments WHERE id = ? AND user_id = ?');
    $st2->execute([$id, (int) $user['id']]);
    $fresh = $st2->fetch();
}

if ($method === 'cash_on_delivery') {
    $_SESSION['flash_pay_ok'] = mideye_lang() === 'so'
        ? 'Xamuulka waa la diiwaangeliyey. Lacagta waad bixin doontaa marka la gaarsiiyo.'
        : 'Shipment registered. You will pay cash on delivery.';
} elseif ($ok) {
    $_SESSION['flash_pay_ok'] = mideye_lang() === 'so'
        ? 'Lacag bixinta waa guulaysatay. Transaction: ' . $txn
        : 'Payment successful. Transaction: ' . $txn;
} else {
    $_SESSION['flash_pay_err'] = mideye_lang() === 'so'
        ? 'Lacag bixinta waa fashilantay (demo). Fadlan mar kale isku day.'
        : 'Payment failed (simulated). Please try again.';
}

if ($fresh && ($ok || $method === 'cash_on_delivery')) {
    if ($type === 'booking') {
        $msg = mideye_whatsapp_booking_message([
            'booking_ref' => $fresh['booking_ref'],
            'from_city' => $fresh['from_city'],
            'to_city' => $fresh['to_city'],
            'travel_date' => $fresh['travel_date'],
            'seat_no' => $fresh['seat_no'],
            'transport_type' => $fresh['transport_type'],
            'price' => $fresh['price'],
            'currency' => $fresh['currency'],
            'payment_method' => $methodLabel,
            'payment_status' => (string) ($fresh['payment_status'] ?? ''),
            'phone' => $fresh['phone'] ?? $user['phone'],
        ]);
        $_SESSION['wa_admin'] = mideye_whatsapp_business_link($msg);
        $custDigits = preg_replace('/\D/', '', (string) ($fresh['phone'] ?? $user['phone']));
        if ($custDigits !== '') {
            $_SESSION['wa_customer'] = mideye_whatsapp_link(
                $custDigits,
                mideye_lang() === 'so'
                    ? ('Waad ku mahadsan tahay dalbashadayda ' . $fresh['booking_ref'])
                    : ('Thank you — my booking ref is ' . $fresh['booking_ref'])
            );
        }
    } else {
        $msg = mideye_whatsapp_cargo_message([
            'event' => $method === 'cash_on_delivery' ? 'New COD shipment' : 'Cargo paid',
            'tracking_no' => $fresh['tracking_no'],
            'from_city' => $fresh['from_city'],
            'to_city' => $fresh['to_city'],
            'weight' => $fresh['weight'],
            'price' => $fresh['price'],
            'currency' => $fresh['currency'],
            'sender_name' => $fresh['sender_name'],
            'receiver_name' => $fresh['receiver_name'],
            'receiver_phone' => $fresh['receiver_phone'],
            'status' => $fresh['status'],
            'current_location' => $fresh['current_location'],
            'payment_method' => $methodLabel,
            'payment_status' => $fresh['payment_status'],
        ]);
        $_SESSION['wa_admin'] = mideye_whatsapp_business_link($msg);
        $rp = preg_replace('/\D/', '', (string) $fresh['receiver_phone']);
        if ($rp !== '') {
            $_SESSION['wa_customer'] = mideye_whatsapp_link(
                $rp,
                mideye_lang() === 'so'
                    ? ('MidEye: hawlaha xamuulka ' . $fresh['tracking_no'])
                    : ('MidEye: update for shipment ' . $fresh['tracking_no'])
            );
        }
    }
}

if ($ok || $method === 'cash_on_delivery') {
    unset($_SESSION['pay_target']);
    mideye_redirect('/payment.php?receipt=1&type=' . rawurlencode($type) . '&id=' . $id);
}

mideye_redirect('/payment.php');
