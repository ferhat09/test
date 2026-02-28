<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Admin']);

$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$stmt = $mysqli->prepare("INSERT INTO users (name, role, email, password, phone, created_at) VALUES (?, 'Transporter', ?, ?, ?, NOW())");
$stmt->bind_param('ssss', $_POST['name'], $_POST['email'], $password, $_POST['phone']);
$stmt->execute();
$userId = $stmt->insert_id;
$stmt->close();

$rating = 0;
$stmt = $mysqli->prepare('INSERT INTO transporters (user_id, truck_size, rating) VALUES (?, ?, ?)');
$stmt->bind_param('isd', $userId, $_POST['truck_size'], $rating);
$stmt->execute();
$transporterId = $stmt->insert_id;
$stmt->close();

$mysqli->query("INSERT INTO transporter_wallets (transporter_id, total_trips, total_due, total_paid, remaining, updated_at) VALUES ($transporterId, 0, 0, 0, 0, NOW())");
log_audit($mysqli, 'create', 'transporters', $transporterId);
flash('success', 'تمت إضافة الناقل.');
redirect('/views/admin/masters.php');
