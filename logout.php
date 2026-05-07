<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
mideye_logout();
mideye_redirect('/index.php');
