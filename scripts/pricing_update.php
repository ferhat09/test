<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Admin']);
$id = (int) $_POST['id'];
$amount = (float) $_POST['amount'];
$stmt = $mysqli->prepare('UPDATE settings SET amount=? WHERE id=?');
$stmt->bind_param('di', $amount, $id);
$stmt->execute();
$stmt->close();
log_audit($mysqli, 'update', 'settings', $id);
flash('success', 'تم تحديث السعر.');
redirect('/views/admin/masters.php');
