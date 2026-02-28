<?php
require_once __DIR__ . '/../layouts/header.php';
require_role(['Admin', 'Shop']);
$shops = $mysqli->query('SELECT id, name FROM shops ORDER BY name');
$wilayas = $mysqli->query('SELECT name FROM wilayas ORDER BY name');
?>
<h3>إضافة طلب جديد</h3>
<form action="/scripts/orders_store.php" method="post" class="card card-body">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">المحل</label>
            <select name="shop_id" class="form-select" required>
                <?php while($s = $shops->fetch_assoc()): ?>
                    <option value="<?= e($s['id']) ?>"><?= e($s['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">الولاية</label><select class="form-select" name="wilaya" required><?php while($w=$wilayas->fetch_assoc()): ?><option><?= e($w['name']) ?></option><?php endwhile; ?></select></div>
        <div class="col-md-4"><label class="form-label">الهاتف</label><input class="form-control" name="phone" required></div>
        <div class="col-md-4"><label class="form-label">نوع الأثاث</label><input class="form-control" name="type" required></div>
        <div class="col-md-4"><label class="form-label">الحجم</label><select class="form-select" name="size" required><option>Small</option><option>Medium</option><option>Large</option></select></div>
        <div class="col-md-4"><label class="form-label">الطابق</label><input type="number" class="form-control" name="floor" min="0" value="0"></div>
        <div class="col-md-4"><label class="form-label">عدد السلالم</label><input type="number" class="form-control" name="stairs" min="0" value="0"></div>
        <div class="col-md-4"><label class="form-label">يوجد مصعد؟</label><select class="form-select" name="has_elevator"><option value="1">نعم</option><option value="0">لا</option></select></div>
        <div class="col-md-4"><label class="form-label">تاريخ التسليم</label><input type="date" class="form-control" name="delivery_date" required></div>
        <div class="col-12"><label class="form-label">العنوان الكامل</label><textarea class="form-control" name="address" required></textarea></div>
    </div>
    <button class="btn btn-success mt-3">حفظ الطلب</button>
</form>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
