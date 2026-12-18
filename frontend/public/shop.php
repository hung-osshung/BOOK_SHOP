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
    <div class="shop-info">
        <h1><?= e($h['ten_shop']) ?></h1>
        <p class="shop-desc">
            <?= !empty($h['mo_ta']) ? e($h['mo_ta']) : 'Shop chuyên sách, giáo trình và tài liệu học tập' ?>
        </p>
        <div class="shop-stats">
            <span><strong><?= $so_sp ?></strong> sản phẩm</span>
            <?php if ($h['diem_tb'] > 0): ?>
                <span>⭐ <strong><?= number_format((float)$h['diem_tb'], 1) ?></strong></span>
            <?php endif; ?>
            <span>Tham gia từ <?= date('m/Y', strtotime($h['ngay_tao'])) ?></span>
        </div>
    </div>
</div>

<div class="section-head"><h2>Sản phẩm đang bán</h2></div>
<?php danh_sach_sp($sp, 'Shop chưa có sản phẩm nào đang bán'); ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>     