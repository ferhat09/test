<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Admin', 'Shop']);

$shopId = (int) ($_POST['shop_id'] ?? 0);
$wilaya = trim($_POST['wilaya'] ?? '');
$direction = classify_direction($wilaya);
$size = $_POST['size'] ?? 'Small';
$floor = (int) ($_POST['floor'] ?? 0);
$stairs = (int) ($_POST['stairs'] ?? 0);
$hasElevator = (int) ($_POST['has_elevator'] ?? 1);

$baseShop = 0;
$baseTransporter = 0;
$priceRows = $mysqli->query("SELECT pricing_key, amount FROM settings WHERE pricing_key IN ('shop_{$direction}_{$size}', 'transporter_{$direction}_{$size}', 'stairs_fee')");
while ($row = $priceRows->fetch_assoc()) {
    if ($row['pricing_key'] === "shop_{$direction}_{$size}") {
        $baseShop = (float) $row['amount'];
    }
    if ($row['pricing_key'] === "transporter_{$direction}_{$size}") {
        $baseTransporter = (float) $row['amount'];
    }
    if ($row['pricing_key'] === 'stairs_fee' && !$hasElevator) {
        $baseShop += (float) $row['amount'] * max($stairs, $floor);
        $baseTransporter += ((float) $row['amount'] * 0.65) * max($stairs, $floor);
    }
}

$stmt = $mysqli->prepare('INSERT INTO orders (shop_id, direction, wilaya, address, phone, type, size, floor, stairs, has_elevator, delivery_date, status, created_at, shop_price, transporter_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "Pending", NOW(), ?, ?)');
$stmt->bind_param('issssssiiisdd', $shopId, $direction, $wilaya, $_POST['address'], $_POST['phone'], $_POST['type'], $size, $floor, $stairs, $hasElevator, $_POST['delivery_date'], $baseShop, $baseTransporter);
$stmt->execute();
$id = $stmt->insert_id;
$stmt->close();

recalculate_shop_wallet($mysqli, $shopId);
log_audit($mysqli, 'create', 'orders', $id);
flash('success', 'تم إنشاء الطلب بنجاح.');
redirect('/views/orders/index.php');
