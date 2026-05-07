<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = mideye_t('travel_title');

$travelErr = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

$cities = mideye_db()->query('SELECT id, name, country FROM cities ORDER BY country, name')->fetchAll();

$fromId = isset($_GET['from']) ? (int) $_GET['from'] : 0;
$toId = isset($_GET['to']) ? (int) $_GET['to'] : 0;
$type = ($_GET['type'] ?? '') === 'flight' ? 'flight' : 'bus';
$travelDate = $_GET['date'] ?? date('Y-m-d', strtotime('+1 day'));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $travelDate)) {
    $travelDate = date('Y-m-d', strtotime('+1 day'));
}

$results = [];
if ($fromId > 0 && $toId > 0 && $fromId !== $toId) {
    $st = mideye_db()->prepare(
        'SELECT s.id, s.transport_type, s.departure_time, s.price_usd, s.total_seats,
                cf.name AS from_name, ct.name AS to_name
         FROM schedules s
         JOIN cities cf ON cf.id = s.from_city_id
         JOIN cities ct ON ct.id = s.to_city_id
         WHERE s.active = 1 AND s.from_city_id = ? AND s.to_city_id = ? AND s.transport_type = ?'
    );
    $st->execute([$fromId, $toId, $type]);
    $results = $st->fetchAll();
    foreach ($results as &$r) {
        $c = mideye_db()->prepare(
            'SELECT COUNT(*) FROM bookings WHERE schedule_id = ? AND travel_date = ? AND payment_status IN (\'pending\',\'paid\')'
        );
        $c->execute([(int) $r['id'], $travelDate]);
        $used = (int) $c->fetchColumn();
        $r['seats_left'] = max(0, (int) $r['total_seats'] - $used);
    }
    unset($r);
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container page-title">
    <h1><?= mideye_h(mideye_t('travel_title')) ?></h1>
    <p class="muted"><?= mideye_lang() === 'so' ? 'Raadi bas ama duulimaad, dooro kursi, ka dibna bixi lacagta.' : 'Search bus or flight, pick a seat, then complete payment.' ?></p>
</div>
<div class="container">
    <?php if ($travelErr): ?>
        <div class="alert alert-error"><?= mideye_h($travelErr) ?></div>
    <?php endif; ?>
    <div class="panel">
        <form method="get" class="form-grid cols-2" action="">
            <div>
                <label for="from"><?= mideye_h(mideye_t('from')) ?></label>
                <select id="from" name="from" required>
                    <option value=""><?= mideye_lang() === 'so' ? 'Dooro' : 'Select' ?></option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= $fromId === (int) $c['id'] ? 'selected' : '' ?>><?= mideye_h($c['name'] . ' (' . $c['country'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="to"><?= mideye_h(mideye_t('to')) ?></label>
                <select id="to" name="to" required>
                    <option value=""><?= mideye_lang() === 'so' ? 'Dooro' : 'Select' ?></option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= $toId === (int) $c['id'] ? 'selected' : '' ?>><?= mideye_h($c['name'] . ' (' . $c['country'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="type"><?= mideye_h(mideye_t('type')) ?></label>
                <select id="type" name="type">
                    <option value="bus" <?= $type === 'bus' ? 'selected' : '' ?>><?= mideye_h(mideye_t('bus')) ?></option>
                    <option value="flight" <?= $type === 'flight' ? 'selected' : '' ?>><?= mideye_h(mideye_t('flight')) ?></option>
                </select>
            </div>
            <div>
                <label for="date"><?= mideye_h(mideye_t('date')) ?></label>
                <input id="date" type="date" name="date" value="<?= mideye_h($travelDate) ?>" required>
            </div>
            <div style="grid-column:1/-1">
                <button class="btn btn-primary" type="submit"><?= mideye_h(mideye_t('search')) ?></button>
            </div>
        </form>
    </div>

    <?php if ($fromId && $toId && $fromId === $toId): ?>
        <div class="alert alert-error"><?= mideye_lang() === 'so' ? 'Magalada lama dooran karo isku mid.' : 'Origin and destination must differ.' ?></div>
    <?php elseif ($fromId && $toId && !$results): ?>
        <div class="alert alert-info"><?= mideye_h(mideye_t('no_trips')) ?></div>
    <?php elseif ($results): ?>
        <div class="panel">
            <h2><?= mideye_lang() === 'so' ? 'Natiijooyinka' : 'Results' ?></h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><?= mideye_h(mideye_t('type')) ?></th>
                            <th><?= mideye_h(mideye_t('from')) ?></th>
                            <th><?= mideye_h(mideye_t('to')) ?></th>
                            <th><?= mideye_lang() === 'so' ? 'Waqtiga' : 'Departure' ?></th>
                            <th><?= mideye_h(mideye_t('seats_avail')) ?></th>
                            <th><?= mideye_h(mideye_t('price_from')) ?> (USD)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row): ?>
                            <tr>
                                <td><?= mideye_h($row['transport_type']) ?></td>
                                <td><?= mideye_h($row['from_name']) ?></td>
                                <td><?= mideye_h($row['to_name']) ?></td>
                                <td><?= mideye_h(substr($row['departure_time'], 0, 5)) ?></td>
                                <td><?= (int) $row['seats_left'] ?></td>
                                <td><?= mideye_h(number_format((float) $row['price_usd'], 2)) ?></td>
                                <td>
                                    <?php if ((int) $row['seats_left'] < 1): ?>
                                        <span class="muted"><?= mideye_lang() === 'so' ? 'Buuxa' : 'Full' ?></span>
                                    <?php else: ?>
                                        <?php $user = mideye_current_user(); ?>
                                        <?php if (!$user): ?>
                                            <a class="btn btn-sm btn-gold" href="<?= mideye_h(mideye_url('/login.php?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/travel.php'))) ?>"><?= mideye_h(mideye_t('nav_login')) ?></a>
                                        <?php else: ?>
                                            <form method="post" action="<?= mideye_h(mideye_url('/action_book_travel.php')) ?>" class="form-grid" style="gap:8px;min-width:220px">
                                                <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
                                                <input type="hidden" name="schedule_id" value="<?= (int) $row['id'] ?>">
                                                <input type="hidden" name="travel_date" value="<?= mideye_h($travelDate) ?>">
                                                <label class="muted" style="font-size:.8rem"><?= mideye_h(mideye_t('currency')) ?></label>
                                                <select name="currency">
                                                    <option value="USD"><?= mideye_h(mideye_t('usd')) ?></option>
                                                    <option value="SOS"><?= mideye_h(mideye_t('sos')) ?></option>
                                                </select>
                                                <label class="muted" style="font-size:.8rem"><?= mideye_h(mideye_t('seat_number')) ?></label>
                                                <input name="seat_no" required placeholder="12A" maxlength="16" pattern="[0-9A-Za-z\-]{1,16}">
                                                <button class="btn btn-sm btn-primary" type="submit"><?= mideye_h(mideye_t('book_seat')) ?></button>
                                            </form>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="muted" style="margin-top:12px"><?= mideye_lang() === 'so' ? 'Ka dib dalbashada, waxaad u gudbi doontaa bogga lacag bixinta.' : 'After booking, you will continue to the payment page.' ?></p>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
