<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = mideye_t('contact_title');
$wa = mideye_whatsapp_business_link(
    mideye_lang() === 'so'
        ? 'Salaan MidEye, waxaan rabaa caawimaad.'
        : 'Hello MidEye, I need assistance with travel or cargo.'
);
require_once __DIR__ . '/includes/header.php';
?>
<div class="container page-title">
    <h1><?= mideye_h(mideye_t('contact_title')) ?></h1>
</div>
<div class="container" style="max-width:640px">
    <div class="panel">
        <p><?= mideye_h(mideye_t('address')) ?></p>
        <p><strong><?= mideye_h(mideye_t('phone')) ?>:</strong> +<?= mideye_h(MIDYEYE_WHATSAPP_BUSINESS) ?></p>
        <p><strong>Email:</strong> info@mideye.so</p>
        <a class="btn btn-primary btn-block" href="<?= mideye_h($wa) ?>" target="_blank" rel="noopener"><?= mideye_h(mideye_t('wa_chat')) ?></a>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
