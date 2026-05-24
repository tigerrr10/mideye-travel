<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$user = mideye_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !mideye_csrf_verify($_POST['csrf'] ?? null)) {
    $_SESSION['flash_error'] = 'Invalid request.';
    mideye_redirect('/travel.php');
}

$scheduleId = (int) ($_POST['schedule_id'] ?? 0);
$travelDate = (string) ($_POST['travel_date'] ?? '');
$seatNo = strtoupper(trim((string) ($_POST['seat_no'] ?? '')));
$currency = ($_POST['currency'] ?? 'USD') === 'SOS' ? 'SOS' : 'USD';

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $travelDate) || $scheduleId < 1 || $seatNo === '') {
    $_SESSION['flash_error'] = 'Please check your booking details.';
    mideye_redirect('/travel.php');
}

$pdo = mideye_db();
$pdo->beginTransaction();
try {
    $st = $pdo->prepare(
        'SELECT s.id, s.transport_type, s.price_usd, s.total_seats, cf.name AS from_name, ct.name AS to_name
         FROM schedules s
         JOIN cities cf ON cf.id = s.from_city_id
         JOIN cities ct ON ct.id = s.to_city_id
         WHERE s.id = ? AND s.active = 1 FOR UPDATE'
    );
    $st->execute([$scheduleId]);
    $sched = $st->fetch();
    if (!$sched) {
        throw new RuntimeException('no_schedule');
    }

    $c = $pdo->prepare(
        'SELECT COUNT(*) FROM bookings WHERE schedule_id = ? AND travel_date = ? AND payment_status IN (\'pending\',\'paid\')'
    );
    $c->execute([$scheduleId, $travelDate]);
    $used = (int) $c->fetchColumn();
    if ($used >= (int) $sched['total_seats']) {
        throw new RuntimeException('full');
    }

    $dup = $pdo->prepare(
        'SELECT id FROM bookings WHERE schedule_id = ? AND travel_date = ? AND seat_no = ? AND payment_status IN (\'pending\',\'paid\') LIMIT 1'
    );
    $dup->execute([$scheduleId, $travelDate, $seatNo]);
    if ($dup->fetch()) {
        throw new RuntimeException('seat');
    }

    $priceUsd = (float) $sched['price_usd'];
    $price = $priceUsd;
    if ($currency === 'SOS') {
        if (empty($_SESSION['_usd_sos_rate']['r'])) {
            $_SESSION['_usd_sos_rate'] = ['r' => 571.0, 't' => time()];
        }
        $rate = (float) $_SESSION['_usd_sos_rate']['r'];
        $price = round($priceUsd * $rate, 2);
    }

    $ref = mideye_generate_booking_ref();
    $finalAmount = $currency === 'SOS' ? $price : $priceUsd;
    $curCode = $currency === 'SOS' ? 'SOS' : 'USD';
    $ins = $pdo->prepare(
        'INSERT INTO bookings (user_id, schedule_id, from_city, to_city, travel_date, transport_type, seat_no, price, currency, payment_method, payment_status, booking_ref)
         VALUES (?,?,?,?,?,?,?,?,?,NULL,\'pending\',?)'
    );
    $ins->execute([
        (int) $user['id'],
        $scheduleId,
        $sched['from_name'],
        $sched['to_name'],
        $travelDate,
        $sched['transport_type'],
        $seatNo,
        $finalAmount,
        $curCode,
        $ref,
    ]);

    $pdo->commit();
    $bookingId = (int) $pdo->lastInsertId();
} catch (RuntimeException $e) {
    $pdo->rollBack();
    if ($e->getMessage() === 'full') {
        $_SESSION['flash_error'] = 'This trip is fully booked for that date.';
    } elseif ($e->getMessage() === 'seat') {
        $_SESSION['flash_error'] = 'That seat is already taken.';
    } else {
        $_SESSION['flash_error'] = 'Could not complete booking.';
    }
    mideye_redirect('/travel.php');
} catch (Throwable $e) {
    $pdo->rollBack();
    $_SESSION['flash_error'] = 'Could not complete booking.';
    mideye_redirect('/travel.php');
}

$_SESSION['pay_target'] = ['type' => 'booking', 'id' => $bookingId];
mideye_redirect('/payment.php');
