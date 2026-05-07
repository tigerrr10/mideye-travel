<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$lang = $_GET['lang'] ?? 'en';
mideye_set_lang($lang === 'so' ? 'so' : 'en');

$next = $_GET['next'] ?? '/index.php';
if (!is_string($next) || $next === '' || $next[0] !== '/' || strpos($next, '//') === 0) {
    $next = '/index.php';
}
mideye_redirect($next);
