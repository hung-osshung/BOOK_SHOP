<?php
require __DIR__ . '/../../backend/public/shop.php';
require __DIR__ . '/../layout/header.php';

if (!$h) {
    echo '<div class="empty-state"><div class="icon">🏪</div><p>Không tìm thấy Shop</p>
          <a class="btn btn-primary" href="' . BASE . '/index.php" style="margin-top:16px">Về trang chủ</a></div>';
    require __DIR__ . '/../layout/footer.php';
    exit;
}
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

<?php require __DIR__ . '/../layout/footer.php'; ?>