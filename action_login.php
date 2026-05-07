<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    mideye_redirect('/login.php');
}

if (!mideye_csrf_verify($_POST['csrf'] ?? null)) {
    $_SESSION['flash_error'] = 'Invalid session. Try again.';
    mideye_redirect('/login.php');
}

$email = trim((string) ($_POST['email'] ?? ''));
$pass = (string) ($_POST['password'] ?? '');
$next = trim((string) ($_POST['next'] ?? ''));
if ($next === '' || $next[0] !== '/' || strpos($next, '//') === 0 || strpos($next, "\n") !== false) {
    $next = '/index.php';
}

$st = mideye_db()->prepare('SELECT id, password FROM users WHERE email = ? LIMIT 1');
$st->execute([$email]);
$row = $st->fetch();
if (!$row || !password_verify($pass, $row['password'])) {
    $_SESSION['flash_error'] = 'Invalid email or password.';
    mideye_redirect('/login.php');
}

mideye_login((int) $row['id']);
mideye_redirect($next);
