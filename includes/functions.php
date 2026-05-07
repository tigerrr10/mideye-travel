<?php
declare(strict_types=1);

function mideye_h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function mideye_csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function mideye_csrf_verify(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['_csrf'])
        && hash_equals($_SESSION['_csrf'], $token);
}

function mideye_generate_booking_ref(): string
{
    return 'ME-' . strtoupper(bin2hex(random_bytes(4))) . '-' . date('ymd');
}

function mideye_generate_tracking_no(): string
{
    return 'CG-' . strtoupper(bin2hex(random_bytes(5)));
}

function mideye_generate_txn_id(string $method): string
{
    return strtoupper(preg_replace('/\W/', '', $method)) . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3));
}

function mideye_url(string $path): string
{
    if ($path !== '' && $path[0] !== '/') {
        $path = '/' . $path;
    }
    if (!defined('MIDYEYE_BASE_PATH') || MIDYEYE_BASE_PATH === '') {
        return $path === '' ? '/' : $path;
    }
    return MIDYEYE_BASE_PATH . ($path === '' ? '' : $path);
}

function mideye_base_url(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base = defined('MIDYEYE_BASE_PATH') ? MIDYEYE_BASE_PATH : '';
    return $scheme . '://' . $host . ($base === '' ? '' : $base);
}

function mideye_redirect(string $path): void
{
    if ($path === '' || $path[0] !== '/') {
        $path = '/' . $path;
    }
    header('Location: ' . mideye_url($path));
    exit;
}
