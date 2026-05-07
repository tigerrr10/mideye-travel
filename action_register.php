<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    mideye_redirect('/register.php');
}

if (!mideye_csrf_verify($_POST['csrf'] ?? null)) {
    $_SESSION['flash_error'] = 'Invalid session. Try again.';
    mideye_redirect('/register.php');
}

$full = trim((string) ($_POST['full_name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$city = trim((string) ($_POST['city'] ?? ''));
$pass = (string) ($_POST['password'] ?? '');

if (strlen($pass) < 8) {
    $_SESSION['flash_error'] = 'Password must be at least 8 characters.';
    mideye_redirect('/register.php');
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

try {
    $st = mideye_db()->prepare(
        'INSERT INTO users (full_name, email, phone, city, password, role) VALUES (?,?,?,?,?,\'user\')'
    );
    $st->execute([$full, $email, $phone, $city, $hash]);
} catch (PDOException $e) {
    if ((int) $e->errorInfo[1] === 1062) {
        $_SESSION['flash_error'] = 'That email is already registered.';
    } else {
        $_SESSION['flash_error'] = 'Could not register. Try again.';
    }
    mideye_redirect('/register.php');
}

mideye_login((int) mideye_db()->lastInsertId());
mideye_redirect('/index.php');
