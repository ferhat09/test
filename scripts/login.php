<?php
require_once __DIR__ . '/../config/bootstrap.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $mysqli->prepare('SELECT id, name, role, email, password, phone FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user['password'])) {
    flash('error', 'بيانات الدخول غير صحيحة.');
    redirect('/views/auth/login.php');
}

unset($user['password']);
$_SESSION['user'] = $user;
log_audit($mysqli, 'login', 'users', (int) $user['id']);
redirect('/views/admin/dashboard.php');
