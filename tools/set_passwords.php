<?php
/**
 * CLI: php tools/set_passwords.php
 * Prints bcrypt hashes for use in SQL or updates DB if configured.
 */
declare(strict_types=1);

$admin = $argv[1] ?? 'password';
$demo = $argv[2] ?? 'password';

echo password_hash($admin, PASSWORD_DEFAULT) . "  (admin)\n";
echo password_hash($demo, PASSWORD_DEFAULT) . "  (demo)\n";
