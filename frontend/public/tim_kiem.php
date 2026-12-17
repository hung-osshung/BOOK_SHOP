<?php
require __DIR__ . '/../../backend/public/tim_kiem.php';
require __DIR__ . '/../layout/header.php';
?>

<h1 class="page-title">Tìm kiếm sản phẩm</h1>

<form class="search-bar" method="get" action="">
    <input type="search" name="tu" value="<?= e($tu) ?>" placeholder="Tên sách, tác giả, ISBN..." autofocus>
    <button type="submit">Tìm</button>
</form>

<?php if ($tu !== ''): ?>
    <div class="section-head">
        <h2>Kết quả cho “<?= e($tu) ?>”</h2>
        <span class="badge"><?= count($sp) ?> sản phẩm</span>
    </div>
<?php else: ?>
    <div class="section-head">
        <h2>Gợi ý cho bạn</h2>
    </div>
<?php endif; ?>

<?php danh_sach_sp($sp); ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>