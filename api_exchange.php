<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');

$cacheKey = '_usd_sos_rate';
$cacheTtl = 3600;

if (!empty($_SESSION[$cacheKey]['t']) && (time() - (int) $_SESSION[$cacheKey]['t']) < $cacheTtl) {
    echo json_encode(['ok' => true, 'base' => 'USD', 'quote' => 'SOS', 'rate' => (float) $_SESSION[$cacheKey]['r'], 'source' => 'cache']);
    exit;
}

$rate = null;
$url = 'https://api.exchangerate.host/latest?base=USD&symbols=SOS';
if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 6,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    $body = curl_exec($ch);
    curl_close($ch);
    if (is_string($body)) {
        $j = json_decode($body, true);
        if (isset($j['rates']['SOS'])) {
            $rate = (float) $j['rates']['SOS'];
        }
    }
}

if ($rate === null || $rate <= 0) {
    $rate = 571.0;
    $src = 'mock';
} else {
    $src = 'api.exchangerate.host';
}

$_SESSION[$cacheKey] = ['r' => $rate, 't' => time()];
echo json_encode(['ok' => true, 'base' => 'USD', 'quote' => 'SOS', 'rate' => $rate, 'source' => $src]);
