<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$user = mideye_require_login();

if (isset($_GET['resume'], $_GET['id']) && ($_GET['resume'] === 'booking' || $_GET['resume'] === 'cargo')) {
    $rid = (int) $_GET['id'];
    if ($rid > 0) {
        if ($_GET['resume'] === 'booking') {
            $chk = mideye_db()->prepare('SELECT id FROM bookings WHERE id = ? AND user_id = ? AND payment_status = ? LIMIT 1');
            $chk->execute([$rid, (int) $user['id'], 'pending']);
        } else {
            $chk = mideye_db()->prepare('SELECT id FROM cargo_shipments WHERE id = ? AND user_id = ? AND payment_status = ? LIMIT 1');
            $chk->execute([$rid, (int) $user['id'], 'pending']);
        }
        if ($chk->fetch()) {
            $_SESSION['pay_target'] = ['type' => $_GET['resume'] === 'cargo' ? 'cargo' : 'booking', 'id' => $rid];
        }
    }
    mideye_redirect('/payment.php');
}

$pageTitle = mideye_t('payment_title');

$receipt = null;
if (isset($_GET['receipt']) && (string) $_GET['receipt'] === '1') {
    $rtype = ($_GET['type'] ?? '') === 'cargo' ? 'cargo' : 'booking';
    $rid = (int) ($_GET['id'] ?? 0);
    if ($rid > 0 && $rtype === 'booking') {
        $st = mideye_db()->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
        $st->execute([$rid, (int) $user['id']]);
        $b = $st->fetch();
        if ($b && ($b['payment_status'] ?? '') === 'paid') {
            $receipt = ['type' => 'booking', 'row' => $b];
        }
    } elseif ($rid > 0) {
        $st = mideye_db()->prepare('SELECT * FROM cargo_shipments WHERE id = ? AND user_id = ? LIMIT 1');
        $st->execute([$rid, (int) $user['id']]);
        $c = $st->fetch();
        if ($c && in_array($c['payment_status'] ?? '', ['paid', 'cod_pending'], true)) {
            $receipt = ['type' => 'cargo', 'row' => $c];
        }
    }
}

$target = $_SESSION['pay_target'] ?? null;
$entity = null;
$etype = '';

if (is_array($target) && isset($target['type'], $target['id'])) {
    $etype = $target['type'] === 'cargo' ? 'cargo' : 'booking';
    $id = (int) $target['id'];
    if ($etype === 'booking') {
        $st = mideye_db()->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
        $st->execute([$id, (int) $user['id']]);
        $entity = $st->fetch();
    } else {
        $st = mideye_db()->prepare('SELECT * FROM cargo_shipments WHERE id = ? AND user_id = ? LIMIT 1');
        $st->execute([$id, (int) $user['id']]);
        $entity = $st->fetch();
    }
}

$flashOk = $_SESSION['flash_pay_ok'] ?? null;
$flashErr = $_SESSION['flash_pay_err'] ?? null;
$waAdmin = $_SESSION['wa_admin'] ?? null;
$waCustomer = $_SESSION['wa_customer'] ?? null;
unset($_SESSION['flash_pay_ok'], $_SESSION['flash_pay_err'], $_SESSION['wa_admin'], $_SESSION['wa_customer']);

require_once __DIR__ . '/includes/header.php';
?>
<div class="container page-title">
    <h1><?= mideye_h(mideye_t('payment_title')) ?></h1>
    <p class="muted"><?= mideye_lang() === 'so' ? 'Lacag bixinta waa lagu jili doonaa (demo).' : 'Payments are simulated for this demo build.' ?></p>
</div>
<div class="container" style="max-width:800px">
    <?php if ($flashOk): ?>
        <div class="alert alert-success"><?= mideye_h($flashOk) ?></div>
    <?php endif; ?>
    <?php if ($flashErr): ?>
        <div class="alert alert-error"><?= mideye_h($flashErr) ?></div>
    <?php endif; ?>

    <?php if ($receipt): ?>
        <?php $r = $receipt['row']; ?>
        <div class="panel" style="border:2px solid var(--gold-400)">
            <h2 style="margin-top:0"><?= mideye_h(mideye_t('payment_result')) ?> — <?= mideye_h(mideye_t('success')) ?></h2>
            <?php if ($receipt['type'] === 'booking'): ?>
                <p><strong><?= mideye_h(mideye_t('booking_ref')) ?>:</strong> <?= mideye_h($r['booking_ref']) ?></p>
                <p><?= mideye_h($r['from_city']) ?> → <?= mideye_h($r['to_city']) ?> · <?= mideye_h($r['travel_date']) ?></p>
                <p><a class="btn btn-primary" href="<?= mideye_h(mideye_url('/eticket.php?ref=' . rawurlencode($r['booking_ref']))) ?>" target="_blank"><?= mideye_h(mideye_t('print_ticket')) ?></a>
                    <a class="btn btn-gold" href="<?= mideye_h(mideye_url('/my_bookings.php')) ?>"><?= mideye_h(mideye_t('nav_my_bookings')) ?></a></p>
            <?php else: ?>
                <p><strong><?= mideye_h(mideye_t('tracking_no')) ?>:</strong> <?= mideye_h($r['tracking_no']) ?></p>
                <p><?= mideye_h(mideye_t('status')) ?>: <?= mideye_h($r['status']) ?> · <?= mideye_h($r['payment_status']) ?></p>
                <p><a class="btn btn-primary" href="<?= mideye_h(mideye_url('/track_cargo.php?q=' . rawurlencode($r['tracking_no']))) ?>"><?= mideye_h(mideye_t('nav_track')) ?></a></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($waAdmin || $waCustomer): ?>
        <div class="panel">
            <h2 style="margin-top:0">WhatsApp</h2>
            <p class="muted"><?= mideye_lang() === 'so' ? 'Fur farriinta MidEye (xafiiska) si aad u xaqiijiso dalbashada.' : 'Open the MidEye office chat to confirm the order.' ?></p>
            <?php if ($waAdmin): ?>
                <p><a class="btn btn-primary" href="<?= mideye_h($waAdmin) ?>" target="_blank" rel="noopener"><?= mideye_lang() === 'so' ? 'U dir MidEye (252907562038)' : 'Notify MidEye (+252907562038)' ?></a></p>
            <?php endif; ?>
            <?php if ($waCustomer): ?>
                <p><a class="btn btn-outline" style="border-color:var(--blue-500);color:var(--blue-700)" href="<?= mideye_h($waCustomer) ?>" target="_blank" rel="noopener"><?= mideye_lang() === 'so' ? 'U dir macmiilka' : 'Message customer' ?></a></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (!$entity): ?>
        <div class="panel">
            <p class="muted"><?= mideye_lang() === 'so'
                ? 'Wali ma jirto lacag bixin sugaysa. Bilow dalbashada safarka ama xamuulka.'
                : 'No pending payment. Start a travel booking or cargo shipment first.' ?></p>
            <p><a class="btn btn-primary" href="<?= mideye_h(mideye_url('/travel.php')) ?>"><?= mideye_h(mideye_t('nav_travel')) ?></a>
                <a class="btn btn-gold" href="<?= mideye_h(mideye_url('/cargo.php')) ?>"><?= mideye_h(mideye_t('nav_cargo')) ?></a></p>
        </div>
    <?php elseif (($entity['payment_status'] ?? '') === 'paid' || ($entity['payment_status'] ?? '') === 'cod_pending'): ?>
        <div class="panel">
            <h2 style="margin-top:0"><?= mideye_h(mideye_t('payment_result')) ?></h2>
            <?php if ($etype === 'booking'): ?>
                <p><strong><?= mideye_h(mideye_t('booking_ref')) ?>:</strong> <?= mideye_h($entity['booking_ref']) ?></p>
                <p><a class="btn btn-primary" href="<?= mideye_h(mideye_url('/eticket.php?ref=' . rawurlencode($entity['booking_ref']))) ?>" target="_blank"><?= mideye_h(mideye_t('print_ticket')) ?></a></p>
            <?php else: ?>
                <p><strong><?= mideye_h(mideye_t('tracking_no')) ?>:</strong> <?= mideye_h($entity['tracking_no']) ?></p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="panel">
            <h2 style="margin-top:0"><?= mideye_lang() === 'so' ? 'Faahfaahin lacag bixin' : 'Payment details' ?></h2>
            <?php if ($etype === 'booking'): ?>
                <p><?= mideye_h($entity['from_city']) ?> → <?= mideye_h($entity['to_city']) ?> · <?= mideye_h($entity['travel_date']) ?> · <?= mideye_h($entity['transport_type']) ?> · <?= mideye_lang() === 'so' ? 'Kursi' : 'Seat' ?> <?= mideye_h($entity['seat_no']) ?></p>
                <p><strong><?= mideye_h($entity['currency']) ?></strong> <?= mideye_h(number_format((float) $entity['price'], 2)) ?></p>
                <p class="muted"><?= mideye_h(mideye_t('booking_ref')) ?>: <?= mideye_h($entity['booking_ref']) ?></p>
            <?php else: ?>
                <p><?= mideye_h($entity['from_city']) ?> → <?= mideye_h($entity['to_city']) ?> · <?= mideye_lang() === 'so' ? 'Miisaanka' : 'Weight' ?>: <?= mideye_h((string) $entity['weight']) ?> kg</p>
                <p><strong><?= mideye_h($entity['currency']) ?></strong> <?= mideye_h(number_format((float) $entity['price'], 2)) ?></p>
                <p class="muted"><?= mideye_h(mideye_t('tracking_no')) ?>: <?= mideye_h($entity['tracking_no']) ?></p>
            <?php endif; ?>
        </div>

        <div class="panel">
            <form method="post" action="<?= mideye_h(mideye_url('/action_payment.php')) ?>" class="form-grid" id="payForm">
                <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
                <input type="hidden" name="pay_type" value="<?= mideye_h($etype) ?>">
                <input type="hidden" name="pay_id" value="<?= (int) $entity['id'] ?>">

                <div class="payment-methods">
                    <label class="pay-card">
                        <h3><?= mideye_h(mideye_t('pay_hormuud')) ?></h3>
                        <p>EVC Plus</p>
                        <div><input type="radio" name="method" value="hormuud_evc" required> <?= mideye_lang() === 'so' ? 'Dooro' : 'Select' ?></div>
                    </label>
                    <label class="pay-card">
                        <h3><?= mideye_h(mideye_t('pay_golis')) ?></h3>
                        <p>Sahal / Golis Wallet</p>
                        <div><input type="radio" name="method" value="golis"> <?= mideye_lang() === 'so' ? 'Dooro' : 'Select' ?></div>
                    </label>
                    <label class="pay-card">
                        <h3><?= mideye_h(mideye_t('pay_somtel')) ?></h3>
                        <p>E-Dahab</p>
                        <div><input type="radio" name="method" value="somtel_edahab"> <?= mideye_lang() === 'so' ? 'Dooro' : 'Select' ?></div>
                    </label>
                    <label class="pay-card">
                        <h3><?= mideye_h(mideye_t('pay_card')) ?></h3>
                        <p>Visa / Mastercard (processor placeholder)</p>
                        <div><input type="radio" name="method" value="card_visa_master"> <?= mideye_lang() === 'so' ? 'Dooro' : 'Select' ?></div>
                    </label>
                    <?php if ($etype === 'cargo'): ?>
                        <label class="pay-card">
                            <h3><?= mideye_h(mideye_t('pay_cod')) ?></h3>
                            <p><?= mideye_lang() === 'so' ? 'Lacag marka alaabta la gaarsiiyo.' : 'Pay when cargo is delivered.' ?></p>
                            <div><input type="radio" name="method" value="cash_on_delivery"> <?= mideye_lang() === 'so' ? 'Dooro' : 'Select' ?></div>
                        </label>
                    <?php endif; ?>
                </div>

                <div id="walletFields">
                    <label for="wallet_phone"><?= mideye_h(mideye_t('wallet_phone')) ?></label>
                    <input id="wallet_phone" name="wallet_phone" placeholder="2526XXXXXXX" maxlength="32">
                </div>
                <div id="cardFields" style="display:none">
                    <label for="card_number"><?= mideye_h(mideye_t('card_number')) ?></label>
                    <input id="card_number" name="card_number" placeholder="4111 1111 1111 1111" maxlength="32" inputmode="numeric">
                </div>

                <button class="btn btn-primary btn-block" type="submit"><?= mideye_h(mideye_t('pay_now')) ?></button>
            </form>
        </div>
        <script>
            (function () {
                var form = document.getElementById("payForm");
                if (!form) return;
                var methods = form.querySelectorAll('input[name="method"]');
                var wallet = document.getElementById("walletFields");
                var cardF = document.getElementById("cardFields");
                function sync() {
                    var m = "";
                    methods.forEach(function (r) { if (r.checked) m = r.value; });
                    var card = m === "card_visa_master";
                    var cod = m === "cash_on_delivery";
                    wallet.style.display = card || cod ? "none" : "block";
                    cardF.style.display = card ? "block" : "none";
                }
                methods.forEach(function (r) { r.addEventListener("change", sync); });
                sync();
            })();
        </script>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
