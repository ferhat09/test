<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin']);
$shops = $mysqli->query('SELECT sw.*, s.name FROM shop_wallets sw JOIN shops s ON s.id=sw.shop_id ORDER BY sw.remaining DESC');
$transporters = $mysqli->query('SELECT tw.*, u.name FROM transporter_wallets tw JOIN transporters t ON t.id=tw.transporter_id JOIN users u ON u.id=t.user_id ORDER BY tw.remaining DESC');
?>
<h3>المحافظ والتسويات</h3>
<div class="row">
<div class="col-md-6">
<h5>محافظ المحلات</h5>
<table class="table table-sm table-bordered bg-white"><thead><tr><th>المحل</th><th>إجمالي</th><th>مدفوع</th><th>متبقي</th></tr></thead><tbody><?php while($w=$shops->fetch_assoc()): ?><tr><td><?= e($w['name']) ?></td><td><?= e($w['total_orders']) ?></td><td><?= e($w['total_paid']) ?></td><td><?= e($w['remaining']) ?></td></tr><?php endwhile; ?></tbody></table>
</div>
<div class="col-md-6">
<h5>محافظ الناقلين</h5>
<table class="table table-sm table-bordered bg-white"><thead><tr><th>الناقل</th><th>الرحلات</th><th>المستحق</th><th>مدفوع</th><th>متبقي</th></tr></thead><tbody><?php while($w=$transporters->fetch_assoc()): ?><tr><td><?= e($w['name']) ?></td><td><?= e($w['total_trips']) ?></td><td><?= e($w['total_due']) ?></td><td><?= e($w['total_paid']) ?></td><td><?= e($w['remaining']) ?></td></tr><?php endwhile; ?></tbody></table>
</div>
</div>
<hr>
<h5>تسجيل تسوية</h5>
<form class="row g-2" method="post" action="/scripts/settlements_store.php">
<div class="col-md-2"><select name="wallet_type" class="form-select"><option value="shop">Shop</option><option value="transporter">Transporter</option></select></div>
<div class="col-md-2"><input class="form-control" name="wallet_ref_id" type="number" placeholder="ID" required></div>
<div class="col-md-2"><select name="type" class="form-select"><option value="in">in</option><option value="out">out</option></select></div>
<div class="col-md-2"><input class="form-control" name="amount" type="number" step="0.01" placeholder="Amount" required></div>
<div class="col-md-3"><input class="form-control" name="remarks" placeholder="ملاحظات"></div>
<div class="col-md-1"><button class="btn btn-primary">حفظ</button></div>
</form>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
