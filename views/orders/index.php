<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin', 'Shop']);

$user = current_user();
$where = '';
if ($user['role'] === 'Shop') {
    $shop = $mysqli->query('SELECT id FROM shops WHERE user_id=' . (int) $user['id'])->fetch_assoc();
    $where = ' WHERE o.shop_id=' . (int) ($shop['id'] ?? 0);
}
$orders = $mysqli->query("SELECT o.*, s.name shop_name FROM orders o JOIN shops s ON s.id=o.shop_id $where ORDER BY o.id DESC");
?>
<div class="d-flex justify-content-between mb-3">
    <h3>الطلبات</h3>
    <a class="btn btn-primary" href="/views/orders/create.php">إضافة طلب</a>
</div>
<table class="table table-bordered table-striped bg-white">
    <thead><tr><th>#</th><th>المحل</th><th>الولاية</th><th>الاتجاه</th><th>الحجم</th><th>الحالة</th><th>سعر المحل</th><th>سعر الناقل</th></tr></thead>
    <tbody>
    <?php while($o = $orders->fetch_assoc()): ?>
        <tr>
            <td><?= e($o['id']) ?></td>
            <td><?= e($o['shop_name']) ?></td>
            <td><?= e($o['wilaya']) ?></td>
            <td><?= e($o['direction']) ?></td>
            <td><?= e($o['size']) ?></td>
            <td><?= e($o['status']) ?></td>
            <td><?= e($o['shop_price']) ?></td>
            <td><?= e($o['transporter_price']) ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
