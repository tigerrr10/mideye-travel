<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = mideye_lang() === 'so' ? 'Bogga hore' : 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-card">
        <h1><?= mideye_h(mideye_t('hero_title')) ?></h1>
        <p><?= mideye_h(mideye_t('hero_sub')) ?></p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="<?= mideye_h(mideye_url('/travel.php')) ?>"><?= mideye_h(mideye_t('btn_book')) ?></a>
            <a class="btn btn-outline" href="<?= mideye_h(mideye_url('/cargo.php')) ?>"><?= mideye_h(mideye_t('btn_cargo')) ?></a>
        </div>
        <p style="margin-top:22px;margin-bottom:0;opacity:.95">
            <span class="rate-pill" id="liveRate" data-base="USD" data-quote="SOS" aria-live="polite"><?= mideye_h(mideye_t('rates_title')) ?>…</span>
        </p>
    </div>
</section>
<div class="container" style="margin-top:28px">
    <div class="panel">
        <h2><?= mideye_lang() === 'so' ? 'Adeegyada' : 'Services' ?></h2>
        <p class="muted"><?= mideye_lang() === 'so'
            ? 'Dalbashada basaska iyo duulimaadyada gudaha Soomaaliya iyo xadka Addis Ababa & Nairobi. Xamuul miisaanka iyo raadraaca tooska ah.'
            : 'Domestic bus and flight seats across Somalia, plus Addis Ababa and Nairobi. Cargo by weight with live tracking.' ?></p>
        <div class="form-grid cols-2" style="margin-top:16px">
            <div class="panel" style="margin:0;box-shadow:none;border-style:dashed">
                <h3 style="margin-top:0;color:var(--blue-700)"><?= mideye_t('nav_travel') ?></h3>
                <p class="muted"><?= mideye_lang() === 'so' ? 'Muqdisho, Hargeysa, Boosaaso, Kismaayo, Garowe, Baydhabo, iyo magaalooyin kale.' : 'Mogadishu, Hargeisa, Bosaso, Kismayo, Garowe, Baidoa, and more.' ?></p>
                <a class="btn btn-primary btn-block" href="<?= mideye_h(mideye_url('/travel.php')) ?>"><?= mideye_t('btn_book') ?></a>
            </div>
            <div class="panel" style="margin:0;box-shadow:none;border-style:dashed">
                <h3 style="margin-top:0;color:var(--blue-700)"><?= mideye_t('nav_cargo') ?></h3>
                <p class="muted"><?= mideye_lang() === 'so' ? 'Xamuul magaalo kasta ilaa magaalo kale ama caalamiga ah.' : 'Shipments city-to-city or to Addis Ababa / Nairobi.' ?></p>
                <a class="btn btn-gold btn-block" href="<?= mideye_h(mideye_url('/cargo.php')) ?>"><?= mideye_t('btn_cargo') ?></a>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
