<?php
require_once __DIR__ . '/config/bootstrap.php';
if (!is_logged_in()) {
    redirect('/views/auth/login.php');
}
redirect('/views/admin/dashboard.php');
