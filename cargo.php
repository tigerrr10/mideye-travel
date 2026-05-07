<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = mideye_t('cargo_title');

$cities = mideye_db()->query('SELECT name, country FROM cities ORDER BY country, name')->fetchAll();

$quote = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'quote') {
    if (!mideye_csrf_verify($_POST['csrf'] ?? null)) {
        $quote = ['error' => 'Invalid session.'];
    } else {
        $to = trim((string) ($_POST['to_city'] ?? ''));
        $w = (float) ($_POST['weight'] ?? 0);
        if ($w <= 0 || $to === '') {
            $quote = ['error' => 'Enter destination and weight.'];
        } else {
            $st = mideye_db()->prepare(
                'SELECT cr.price_per_kg_usd FROM cities c JOIN cargo_rates cr ON cr.city_id = c.id WHERE c.name = ? LIMIT 1'
            );
            $st->execute([$to]);
            $rate = (float) ($st->fetchColumn() ?: 2.5);
            $quote = ['usd' => round($w * $rate, 2), 'rate' => $rate, 'weight' => $w, 'to' => $to];
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container page-title">
    <h1><?= mideye_h(mideye_t('cargo_title')) ?></h1>
    <p class="muted"><?= mideye_lang() === 'so' ? 'Qiime waa ku saleysan yahay miisaanka iyo meesha loo dirayo.' : 'Pricing is based on weight and destination.' ?></p>
</div>
<div class="container" style="max-width:720px">
    <div class="panel">
        <h2 style="margin-top:0"><?= mideye_lang() === 'so' ? 'Qiime degdeg ah' : 'Quick quote' ?></h2>
        <form method="post" class="form-grid cols-2">
            <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
            <input type="hidden" name="action" value="quote">
            <div>
                <label for="to_q"><?= mideye_h(mideye_t('to')) ?></label>
                <select id="to_q" name="to_city" required>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= mideye_h($c['name']) ?>"><?= mideye_h($c['name'] . ' — ' . $c['country']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="w_q"><?= mideye_h(mideye_t('weight')) ?></label>
                <input id="w_q" name="weight" type="number" step="0.01" min="0.1" required>
            </div>
            <div style="grid-column:1/-1">
                <button class="btn btn-gold" type="submit"><?= mideye_h(mideye_t('quote')) ?></button>
            </div>
        </form>
        <?php if (is_array($quote)): ?>
            <?php if (!empty($quote['error'])): ?>
                <div class="alert alert-error" style="margin-top:16px"><?= mideye_h($quote['error']) ?></div>
            <?php else: ?>
                <div class="alert alert-success" style="margin-top:16px">
                    <?= mideye_lang() === 'so' ? 'Qiime qiyaasteed' : 'Estimated total' ?>:
                    <strong>$<?= mideye_h((string) $quote['usd']) ?> USD</strong>
                    (<?= mideye_h((string) $quote['weight']) ?> kg × $<?= mideye_h((string) $quote['rate']) ?>/kg <?= mideye_lang() === 'so' ? 'ilaa' : 'to' ?> <?= mideye_h($quote['to']) ?>)
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="panel">
        <h2 style="margin-top:0"><?= mideye_lang() === 'so' ? 'Samee diritaan' : 'Create shipment' ?></h2>
        <?php if (!mideye_current_user()): ?>
            <div class="alert alert-info"><?= mideye_h(mideye_t('login_required')) ?>
                <a href="<?= mideye_h(mideye_url('/login.php?next=' . rawurlencode(mideye_url('/cargo.php')))) ?>"><?= mideye_h(mideye_t('nav_login')) ?></a></div>
        <?php else: ?>
            <form method="post" action="<?= mideye_h(mideye_url('/action_cargo.php')) ?>" class="form-grid">
                <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
                <div>
                    <label for="from_c"><?= mideye_h(mideye_t('from')) ?></label>
                    <select id="from_c" name="from_city" required>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= mideye_h($c['name']) ?>"><?= mideye_h($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="to_c"><?= mideye_h(mideye_t('to')) ?></label>
                    <select id="to_c" name="to_city" required>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= mideye_h($c['name']) ?>"><?= mideye_h($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="sender"><?= mideye_h(mideye_t('sender')) ?></label>
                    <input id="sender" name="sender_name" required maxlength="160">
                </div>
                <div>
                    <label for="receiver"><?= mideye_h(mideye_t('receiver')) ?></label>
                    <input id="receiver" name="receiver_name" required maxlength="160">
                </div>
                <div>
                    <label for="rphone"><?= mideye_h(mideye_t('receiver_phone')) ?></label>
                    <input id="rphone" name="receiver_phone" required maxlength="32" placeholder="252...">
                </div>
                <div>
                    <label for="weight"><?= mideye_h(mideye_t('weight')) ?></label>
                    <input id="weight" name="weight" type="number" step="0.01" min="0.1" required>
                </div>
                <div>
                    <label for="dims"><?= mideye_h(mideye_t('dims')) ?></label>
                    <input id="dims" name="dimensions" maxlength="120" placeholder="40×30×20">
                </div>
                <div style="grid-column:1/-1">
                    <label for="contents"><?= mideye_h(mideye_t('contents')) ?></label>
                    <textarea id="contents" name="contents_description" rows="3" maxlength="255"></textarea>
                </div>
                <div>
                    <label for="cur"><?= mideye_h(mideye_t('currency')) ?></label>
                    <select id="cur" name="currency">
                        <option value="USD"><?= mideye_h(mideye_t('usd')) ?></option>
                        <option value="SOS"><?= mideye_h(mideye_t('sos')) ?></option>
                    </select>
                </div>
                <div style="grid-column:1/-1">
                    <button class="btn btn-primary btn-block" type="submit"><?= mideye_lang() === 'so' ? 'Samee oo u gudub lacag bixinta' : 'Create & go to payment' ?></button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
