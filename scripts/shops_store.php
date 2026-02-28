<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Admin']);

$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$stmt = $mysqli->prepare("INSERT INTO users (name, role, email, password, phone, created_at) VALUES (?, 'Shop', ?, ?, ?, NOW())");
$stmt->bind_param('ssss', $_POST['name'], $_POST['email'], $password, $_POST['phone']);
$stmt->execute();
$userId = $stmt->insert_id;
$stmt->close();

$stmt = $mysqli->prepare('INSERT INTO shops (user_id, name, address, phone) VALUES (?, ?, ?, ?)');
$stmt->bind_param('isss', $userId, $_POST['name'], $_POST['address'], $_POST['phone']);
$stmt->execute();
$shopId = $stmt->insert_id;
$stmt->close();

$mysqli->query("INSERT INTO shop_wallets (shop_id, total_orders, total_paid, remaining, updated_at) VALUES ($shopId, 0, 0, 0, NOW())");
log_audit($mysqli, 'create', 'shops', $shopId);
flash('success', 'تمت إضافة المحل.');
redirect('/views/admin/masters.php');
