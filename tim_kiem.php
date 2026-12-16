<?php
require_once __DIR__ . '/config/app.php';

$tu = trim((string)($_GET['tu'] ?? ''));
$k  = '%' . $tu . '%';

if ($tu !== '') {
    $sp = q(
        SQL_SP . ' AND (s.ten LIKE ? OR s.tac_gia LIKE ? OR s.isbn LIKE ?) GROUP BY s.id, s.ten ORDER BY s.id DESC LIMIT 50',
        [$k, $k, $k]
    )->fetchAll();
} else {
    $sp = q(SQL_SP . ' GROUP BY s.id, s.ten ORDER BY s.id DESC LIMIT 24')->fetchAll();
}

require __DIR__ . '/includes/header.php';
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

<?php require __DIR__ . '/includes/footer.php'; ?>