<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Admin']);

$walletType = $_POST['wallet_type'];
$refId = (int) $_POST['wallet_ref_id'];
$type = $_POST['type'];
$amount = (float) $_POST['amount'];
$remarks = trim($_POST['remarks'] ?? '');

$stmt = $mysqli->prepare('INSERT INTO settlements (wallet_type, wallet_ref_id, amount, type, date, remarks) VALUES (?, ?, ?, ?, NOW(), ?)');
$stmt->bind_param('sidss', $walletType, $refId, $amount, $type, $remarks);
$stmt->execute();
$settlementId = $stmt->insert_id;
$stmt->close();

if ($walletType === 'shop') {
    recalculate_shop_wallet($mysqli, $refId);
} else {
    recalculate_transporter_wallet($mysqli, $refId);
}

log_audit($mysqli, 'create', 'settlements', $settlementId);
flash('success', 'تم تسجيل التسوية.');
redirect('/views/wallets/index.php');
