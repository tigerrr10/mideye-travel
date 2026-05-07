<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "mideye_travel";
/**
 * MidEye — database and app settings.
 * Adjust for XAMPP/WAMP/cPanel (relative URLs work from project root).
 */
declare(strict_types=1);

if (!defined('MIDYEYE_ROOT')) {
    define('MIDYEYE_ROOT', dirname(__DIR__));
}

define('DB_HOST', getenv('MIDYEYE_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('MIDYEYE_DB_NAME') ?: 'mideye_travel');
define('DB_USER', getenv('MIDYEYE_DB_USER') ?: 'root');
define('DB_PASS', getenv('MIDYEYE_DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

/** WhatsApp business line (Somalia) — customer chat & notifications */
define('MIDYEYE_WHATSAPP_BUSINESS', '252907562038');

/** Simulated payment: failure rate 0–100 */
define('MIDYEYE_PAYMENT_FAIL_PERCENT', 8);
