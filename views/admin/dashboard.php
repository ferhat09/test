<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin', 'Shop', 'Transporter']);

$ordersToday = $mysqli->query("SELECT COUNT(*) c FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0;
$tripsToday = $mysqli->query("SELECT COUNT(*) c FROM trips WHERE DATE(date)=CURDATE()")->fetch_assoc()['c'] ?? 0;
$profitToday = $mysqli->query("SELECT COALESCE(SUM(total_profit),0) p FROM profit_reports WHERE DATE(date)=CURDATE()")->fetch_assoc()['p'] ?? 0;
$profitMonth = $mysqli->query("SELECT COALESCE(SUM(total_profit),0) p FROM profit_reports WHERE DATE_FORMAT(date,'%Y-%m')=DATE_FORMAT(CURDATE(),'%Y-%m')")->fetch_assoc()['p'] ?? 0;
$topDirection = $mysqli->query("SELECT direction, COUNT(*) c FROM orders GROUP BY direction ORDER BY c DESC LIMIT 1")->fetch_assoc();
$bestTransporter = $mysqli->query("SELECT u.name, COUNT(t.id) c FROM trips t JOIN transporters tr ON tr.id=t.transporter_id JOIN users u ON u.id=tr.user_id WHERE t.status IN ('Completed','Closed') GROUP BY t.transporter_id ORDER BY c DESC LIMIT 1")->fetch_assoc();

$chartRows = $mysqli->query("SELECT DATE(date) d, COALESCE(SUM(total_profit),0) p FROM profit_reports WHERE date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DATE(date) ORDER BY d");
$labels = [];
$profits = [];
while ($row = $chartRows->fetch_assoc()) {
    $labels[] = $row['d'];
    $profits[] = (float) $row['p'];
}
?>
<h3 class="mb-3">لوحة تحكم الإدارة</h3>
<div class="row g-3">
    <div class="col-md-3"><div class="card"><div class="card-body">طلبات اليوم<br><strong><?= e($ordersToday) ?></strong></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body">رحلات اليوم<br><strong><?= e($tripsToday) ?></strong></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body">ربح اليوم<br><strong><?= e(number_format((float) $profitToday,2)) ?> DZD</strong></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body">ربح الشهر<br><strong><?= e(number_format((float) $profitMonth,2)) ?> DZD</strong></div></div></div>
</div>
<div class="row mt-3">
    <div class="col-md-6"><div class="alert alert-info">أكثر اتجاه طلباً: <?= e($topDirection['direction'] ?? 'N/A') ?></div></div>
    <div class="col-md-6"><div class="alert alert-success">أفضل ناقل: <?= e($bestTransporter['name'] ?? 'N/A') ?></div></div>
</div>
<div class="card mt-3"><div class="card-body"><canvas id="profitChart" height="90"></canvas></div></div>
<script>
new Chart(document.getElementById('profitChart'), {
  type: 'line',
  data: { labels: <?= json_encode($labels) ?>, datasets: [{ label: 'الأرباح اليومية', data: <?= json_encode($profits) ?>, borderColor: '#0d6efd', fill: false }] }
});
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
