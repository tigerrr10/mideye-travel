<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function mideye_current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $st = mideye_db()->prepare('SELECT id, full_name, email, phone, city, role FROM users WHERE id = ? LIMIT 1');
    $st->execute([(int) $_SESSION['user_id']]);
    $cache = $st->fetch() ?: null;
    return $cache;
}

function mideye_require_login(): array
{
    $u = mideye_current_user();
    if (!$u) {
        mideye_redirect('/login.php?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/'));
    }
    return $u;
}

function mideye_require_admin(): array
{
    $u = mideye_require_login();
    if (($u['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
    return $u;
}

function mideye_login(int $userId): void
{
    $_SESSION['user_id'] = $userId;
    session_regenerate_id(true);
}

function mideye_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
