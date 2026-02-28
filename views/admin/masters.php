<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin']);
$shops = $mysqli->query('SELECT s.id, s.name, s.phone, u.email FROM shops s JOIN users u ON u.id=s.user_id ORDER BY s.id DESC');
$transporters = $mysqli->query('SELECT t.id, u.name, u.email, t.truck_size, t.rating FROM transporters t JOIN users u ON u.id=t.user_id ORDER BY t.id DESC');
$pricing = $mysqli->query('SELECT id, pricing_key, amount FROM settings WHERE amount IS NOT NULL ORDER BY pricing_key');
?>
<h3>إدارة المحلات والناقلين والأسعار</h3>
<div class="row">
<div class="col-md-6">
<form action="/scripts/shops_store.php" method="post" class="card card-body mb-2">
<h6>إضافة محل</h6>
<input class="form-control mb-2" name="name" placeholder="Shop Name" required>
<input class="form-control mb-2" name="email" placeholder="Email" required>
<input class="form-control mb-2" name="phone" placeholder="Phone" required>
<input class="form-control mb-2" name="password" placeholder="Password" required>
<input class="form-control mb-2" name="address" placeholder="Address">
<button class="btn btn-primary btn-sm">حفظ محل</button>
</form>
<table class="table table-sm table-bordered bg-white"><tr><th>#</th><th>الاسم</th><th>الهاتف</th><th>البريد</th></tr><?php while($s=$shops->fetch_assoc()): ?><tr><td><?=e($s['id'])?></td><td><?=e($s['name'])?></td><td><?=e($s['phone'])?></td><td><?=e($s['email'])?></td></tr><?php endwhile; ?></table>
</div>
<div class="col-md-6">
<form action="/scripts/transporters_store.php" method="post" class="card card-body mb-2">
<h6>إضافة ناقل</h6>
<input class="form-control mb-2" name="name" placeholder="Transporter Name" required>
<input class="form-control mb-2" name="email" placeholder="Email" required>
<input class="form-control mb-2" name="phone" placeholder="Phone" required>
<input class="form-control mb-2" name="password" placeholder="Password" required>
<input class="form-control mb-2" name="truck_size" placeholder="Truck Size">
<button class="btn btn-success btn-sm">حفظ ناقل</button>
</form>
<table class="table table-sm table-bordered bg-white"><tr><th>#</th><th>الاسم</th><th>الشاحنة</th><th>التقييم</th></tr><?php while($t=$transporters->fetch_assoc()): ?><tr><td><?=e($t['id'])?></td><td><?=e($t['name'])?></td><td><?=e($t['truck_size'])?></td><td><?=e($t['rating'])?></td></tr><?php endwhile; ?></table>
</div>
</div>
<h5 class="mt-3">تعديل الأسعار</h5>
<table class="table table-bordered bg-white"><tr><th>Key</th><th>Amount</th><th></th></tr>
<?php while($p=$pricing->fetch_assoc()): ?>
<tr><form method="post" action="/scripts/pricing_update.php"><td><?=e($p['pricing_key'])?><input type="hidden" name="id" value="<?=e($p['id'])?>"></td><td><input class="form-control" type="number" step="0.01" name="amount" value="<?=e($p['amount'])?>"></td><td><button class="btn btn-sm btn-outline-primary">حفظ</button></td></form></tr>
<?php endwhile; ?>
</table>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
