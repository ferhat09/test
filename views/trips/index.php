<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin', 'Transporter']);
$user = current_user();
$where = '';
if ($user['role'] === 'Transporter') {
    $tr = $mysqli->query('SELECT id FROM transporters WHERE user_id=' . (int) $user['id'])->fetch_assoc();
    $where = ' WHERE t.transporter_id=' . (int) ($tr['id'] ?? 0);
}
$trips = $mysqli->query("SELECT t.*, u.name transporter_name FROM trips t LEFT JOIN transporters tr ON tr.id=t.transporter_id LEFT JOIN users u ON u.id=tr.user_id $where ORDER BY t.id DESC");
?>
<div class="d-flex justify-content-between mb-3">
    <h3>الرحلات</h3>
    <?php if ($user['role'] === 'Admin'): ?><a class="btn btn-primary" href="/views/trips/create.php">إنشاء رحلة</a><?php endif; ?>
</div>
<table class="table table-bordered bg-white">
<thead><tr><th>#</th><th>الاتجاه</th><th>الناقل</th><th>التاريخ</th><th>الحالة</th><th>المبلغ</th><th>إجراءات</th></tr></thead>
<tbody>
<?php while($t = $trips->fetch_assoc()): ?>
<tr>
<td><?= e($t['id']) ?></td><td><?= e($t['direction']) ?></td><td><?= e($t['transporter_name'] ?? '-') ?></td><td><?= e($t['date']) ?></td><td><?= e($t['status']) ?></td><td><?= e($t['transporter_amount']) ?></td>
<td>
<a class="btn btn-sm btn-outline-info" href="/views/trips/show.php?id=<?= e($t['id']) ?>">عرض</a>
<?php if ($user['role'] === 'Transporter' && in_array($t['status'], ['Confirmed'], true)): ?><a class="btn btn-sm btn-success" href="/scripts/trips_start.php?id=<?= e($t['id']) ?>">بدء</a><?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</tbody></table>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
