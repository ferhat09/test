<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin', 'Transporter']);
$tripId = (int) ($_GET['id'] ?? 0);
$trip = $mysqli->query('SELECT t.*, u.name transporter_name FROM trips t LEFT JOIN transporters tr ON tr.id=t.transporter_id LEFT JOIN users u ON u.id=tr.user_id WHERE t.id=' . $tripId)->fetch_assoc();
$orders = $mysqli->query('SELECT o.* FROM trip_orders tt JOIN orders o ON o.id=tt.order_id WHERE tt.trip_id=' . $tripId);
?>
<h3>تفاصيل الرحلة #<?= e($tripId) ?></h3>
<div class="alert alert-secondary">الحالة: <?= e($trip['status'] ?? '-') ?> | الناقل: <?= e($trip['transporter_name'] ?? '-') ?></div>
<table class="table table-bordered bg-white">
<thead><tr><th>#</th><th>الولاية</th><th>الحالة</th><th>إثبات التسليم</th><th>تحديث</th></tr></thead>
<tbody>
<?php while($o=$orders->fetch_assoc()): ?>
<tr>
<td><?= e($o['id']) ?></td>
<td><?= e($o['wilaya']) ?></td>
<td><?= e($o['status']) ?></td>
<td><?php if ($o['proof_image']): ?><a href="/<?= e($o['proof_image']) ?>" target="_blank">عرض الصورة</a><?php endif; ?></td>
<td>
<?php if (current_user()['role'] === 'Transporter'): ?>
<form action="/scripts/orders_status.php" method="post" enctype="multipart/form-data" class="d-flex gap-2">
<input type="hidden" name="order_id" value="<?= e($o['id']) ?>">
<select name="status" class="form-select form-select-sm"><option>In Transit</option><option>Delivered</option><option>Cancelled</option><option>Returned</option><option>Damaged</option></select>
<input type="file" name="proof" class="form-control form-control-sm">
<button class="btn btn-sm btn-success">حفظ</button>
</form>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</tbody></table>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
