<?php
require_once __DIR__ . '/config/app.php';

$id = (int)($_GET['id'] ?? 0);
$h = q("SELECT * FROM shop WHERE id = ? AND trang_thai = 'hoat_dong'", [$id])->fetch();

if (!$h) {
    require __DIR__ . '/includes/header.php';
    echo '<div class="empty-state"><div class="icon">🏪</div><p>Không tìm thấy Shop</p>
          <a class="btn btn-primary" href="' . BASE . '/index.php" style="margin-top:16px">Về trang chủ</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$sp = q(SQL_SP . ' AND s.shop_id = ? GROUP BY s.id, s.ten ORDER BY s.id DESC', [$h['id']])->fetchAll();

$initial = mb_strtoupper(mb_substr($h['ten_shop'] ?? 'S', 0, 1, 'UTF-8'), 'UTF-8');

require __DIR__ . '/includes/header.php';
?>

<div class="shop-header">
    <div class="shop-avatar"><?= e($initial) ?></div>
    <div>
        <h1><?= e($h['ten_shop']) ?></h1>
        <p>
            <?= !empty($h['mo_ta']) ? e($h['mo_ta']) : 'Shop chuyên sách, giáo trình và tài liệu học tập' ?>
            · <strong><?= count($sp) ?></strong> sản phẩm đang bán
        </p>
    </div>
</div>

<div class="section-head">
    <h2>Sản phẩm của Shop</h2>
</div>

<?php danh_sach_sp($sp); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>