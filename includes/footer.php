<?php
declare(strict_types=1);
$waDefault = mideye_whatsapp_business_link(
    mideye_lang() === 'so'
        ? 'Salaan MidEye, waxaan rabaa inaan weydiisto safarka / xamuulka.'
        : 'Hello MidEye, I would like to ask about travel / cargo.'
);
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <strong>MidEye Travel Agency &amp; Cargo</strong>
            <p class="muted"><?= mideye_lang() === 'so' ? 'Soomaaliya · Itoobiya · Kenya' : 'Somalia · Ethiopia · Kenya' ?></p>
        </div>
        <div>
            <a class="footer-wa" href="<?= mideye_h($waDefault) ?>" target="_blank" rel="noopener"><?= mideye_t('wa_chat') ?></a>
            <p class="muted">WhatsApp: +<?= mideye_h(MIDYEYE_WHATSAPP_BUSINESS) ?></p>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?= date('Y') ?> MidEye. <?= mideye_lang() === 'so' ? 'Xuquuqda daabacaadda way dhawran tahay.' : 'All rights reserved.' ?></span>
    </div>
</footer>
<a class="fab-wa" href="<?= mideye_h($waDefault) ?>" target="_blank" rel="noopener" title="<?= mideye_h(mideye_t('wa_chat')) ?>">
    <span class="fab-icon" aria-hidden="true"></span>
    <span class="fab-label"><?= mideye_t('wa_chat') ?></span>
</a>
<script src="<?= mideye_h(mideye_url('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
