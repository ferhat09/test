<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin']);
$transporters = $mysqli->query('SELECT tr.id, u.name FROM transporters tr JOIN users u ON u.id=tr.user_id ORDER BY u.name');
$availableOrders = $mysqli->query("SELECT id, direction, wilaya, size, shop_price, transporter_price FROM orders WHERE status IN ('Pending','Grouped') ORDER BY id DESC");
?>
<h3>إنشاء رحلة</h3>
<form method="post" action="/scripts/trips_store.php" class="card card-body">
<div class="row g-3">
<div class="col-md-4"><label class="form-label">الاتجاه</label><select class="form-select" name="direction" required><option>East</option><option>West</option><option>North</option><option>South</option></select></div>
<div class="col-md-4"><label class="form-label">الناقل</label><select class="form-select" name="transporter_id" required><?php while($tr=$transporters->fetch_assoc()): ?><option value="<?= e($tr['id']) ?>"><?= e($tr['name']) ?></option><?php endwhile; ?></select></div>
<div class="col-md-4"><label class="form-label">تاريخ الرحلة</label><input type="date" class="form-control" name="date" required></div>
</div>
<hr>
<label class="form-label">اختيار الطلبات المتاحة</label>
<div class="table-responsive" style="max-height:250px;">
<table class="table table-sm"><thead><tr><th></th><th>#</th><th>الاتجاه</th><th>الولاية</th><th>الحجم</th></tr></thead><tbody>
<?php while($o=$availableOrders->fetch_assoc()): ?>
<tr><td><input type="checkbox" name="order_ids[]" value="<?= e($o['id']) ?>"></td><td><?= e($o['id']) ?></td><td><?= e($o['direction']) ?></td><td><?= e($o['wilaya']) ?></td><td><?= e($o['size']) ?></td></tr>
<?php endwhile; ?>
</tbody></table>
</div>
<button class="btn btn-primary mt-3">تأكيد الرحلة</button>
</form>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
