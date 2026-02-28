<?php
require_once __DIR__ . '/../config/bootstrap.php';
if (!empty($_SESSION['user']['id'])) {
    log_audit($mysqli, 'logout', 'users', (int) $_SESSION['user']['id']);
}
session_destroy();
header('Location: /views/auth/login.php');
exit;
