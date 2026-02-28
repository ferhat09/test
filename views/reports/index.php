<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin']);
$daily = $mysqli->query("SELECT DATE(date) d, SUM(total_profit) p FROM profit_reports GROUP BY DATE(date) ORDER BY d DESC LIMIT 30");
$byDirection = $mysqli->query("SELECT direction, COUNT(*) c, SUM(shop_price - transporter_price) p FROM orders GROUP BY direction");
$byTransporter = $mysqli->query("SELECT u.name, COUNT(t.id) trips, SUM(t.transporter_amount) due FROM trips t JOIN transporters tr ON tr.id=t.transporter_id JOIN users u ON u.id=tr.user_id GROUP BY t.transporter_id ORDER BY trips DESC");
?>
<h3>التقارير</h3>
<div class="row">
<div class="col-md-4"><h6>يومي</h6><ul class="list-group"><?php while($r=$daily->fetch_assoc()): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($r['d']) ?></span><span><?= e(number_format((float)$r['p'],2)) ?></span></li><?php endwhile; ?></ul></div>
<div class="col-md-4"><h6>حسب الاتجاه</h6><ul class="list-group"><?php while($r=$byDirection->fetch_assoc()): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($r['direction']) ?></span><span><?= e($r['c']) ?> / <?= e(number_format((float)$r['p'],2)) ?></span></li><?php endwhile; ?></ul></div>
<div class="col-md-4"><h6>حسب الناقل</h6><ul class="list-group"><?php while($r=$byTransporter->fetch_assoc()): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($r['name']) ?></span><span><?= e($r['trips']) ?> / <?= e(number_format((float)$r['due'],2)) ?></span></li><?php endwhile; ?></ul></div>
</div>
<div class="mt-3">
    <a class="btn btn-outline-secondary" href="/scripts/reports_pdf.php">طباعة PDF</a>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
