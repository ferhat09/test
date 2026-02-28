<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Transporter', 'Admin']);

$orderId = (int) ($_POST['order_id'] ?? 0);
$status = $_POST['status'] ?? 'In Transit';
$allowed = ['In Transit', 'Delivered', 'Cancelled', 'Returned', 'Damaged'];
if (!in_array($status, $allowed, true)) {
    flash('error', 'حالة غير صالحة.');
    redirect('/views/trips/index.php');
}

$proofPath = null;
if (!empty($_FILES['proof']['name']) && $_FILES['proof']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['proof']['name'], PATHINFO_EXTENSION);
    $file = 'uploads/proofs/' . uniqid('proof_', true) . '.' . $ext;
    move_uploaded_file($_FILES['proof']['tmp_name'], __DIR__ . '/../' . $file);
    $proofPath = $file;
}

if ($proofPath) {
    $stmt = $mysqli->prepare('UPDATE orders SET status=?, proof_image=? WHERE id=?');
    $stmt->bind_param('ssi', $status, $proofPath, $orderId);
} else {
    $stmt = $mysqli->prepare('UPDATE orders SET status=? WHERE id=?');
    $stmt->bind_param('si', $status, $orderId);
}
$stmt->execute();
$stmt->close();

$order = $mysqli->query('SELECT trip_id, shop_price, transporter_price FROM orders WHERE id=' . $orderId)->fetch_assoc();
$tripId = (int) ($order['trip_id'] ?? 0);
if ($status === 'Delivered') {
    $profit = (float) $order['shop_price'] - (float) $order['transporter_price'];
    $mysqli->query("INSERT INTO profit_reports (trip_id, total_profit, date) VALUES ($tripId, $profit, NOW())");
}

$remaining = $mysqli->query("SELECT COUNT(*) c FROM orders WHERE trip_id=$tripId AND status NOT IN ('Delivered','Cancelled','Returned','Damaged')")->fetch_assoc()['c'] ?? 0;
if ((int) $remaining === 0 && $tripId > 0) {
    $mysqli->query("UPDATE trips SET status='Completed' WHERE id=$tripId");
}

log_audit($mysqli, 'update_status', 'orders', $orderId);
flash('success', 'تم تحديث الحالة.');
redirect('/views/trips/show.php?id=' . $tripId);
