<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

if (!defined('MIDYEYE_ROOT')) {
    define('MIDYEYE_ROOT', dirname(__DIR__));
}

if (!defined('MIDYEYE_BASE_PATH')) {
    $envBase = getenv('MIDYEYE_BASE_PATH');
    if ($envBase !== false && $envBase !== '') {
        define('MIDYEYE_BASE_PATH', $envBase === '/' ? '' : rtrim($envBase, '/'));
    } else {
        $dr = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
        $root = realpath(MIDYEYE_ROOT);
        if ($dr && $root && strpos($root, $dr) === 0) {
            $sub = str_replace('\\', '/', substr($root, strlen($dr)));
            if ($sub === '' || $sub === '.') {
                define('MIDYEYE_BASE_PATH', '');
            } else {
                if ($sub[0] !== '/') {
                    $sub = '/' . $sub;
                }
                define('MIDYEYE_BASE_PATH', rtrim($sub, '/'));
            }
        } else {
            define('MIDYEYE_BASE_PATH', '');
        }
    }
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/whatsapp.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/i18n.php';
