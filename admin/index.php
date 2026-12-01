<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';

if (is_admin_logged_in()) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}

header('Location: ' . url('admin/login.php'));
exit;
