<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Admin']);

$direction = $_POST['direction'];
$transporterId = (int) $_POST['transporter_id'];
$date = $_POST['date'];
$orderIds = $_POST['order_ids'] ?? [];
if (!$orderIds) {
    flash('error', 'اختر طلباً واحداً على الأقل.');
    redirect('/views/trips/create.php');
}

$totalTransporter = 0;
foreach ($orderIds as $orderId) {
    $row = $mysqli->query('SELECT transporter_price FROM orders WHERE id=' . (int) $orderId)->fetch_assoc();
    $totalTransporter += (float) ($row['transporter_price'] ?? 0);
}

$stmt = $mysqli->prepare("INSERT INTO trips (direction, transporter_id, date, status, transporter_amount, created_at) VALUES (?, ?, ?, 'Confirmed', ?, NOW())");
$stmt->bind_param('sisd', $direction, $transporterId, $date, $totalTransporter);
$stmt->execute();
$tripId = $stmt->insert_id;
$stmt->close();

foreach ($orderIds as $orderId) {
    $oid = (int) $orderId;
    $mysqli->query("INSERT INTO trip_orders (trip_id, order_id) VALUES ($tripId, $oid)");
    $mysqli->query("UPDATE orders SET trip_id=$tripId, status='Assigned' WHERE id=$oid");
    log_audit($mysqli, 'assign_trip', 'orders', $oid);
}

recalculate_transporter_wallet($mysqli, $transporterId);
log_audit($mysqli, 'create', 'trips', $tripId);
flash('success', 'تم إنشاء الرحلة وتعيين الطلبات.');
redirect('/views/trips/index.php');
