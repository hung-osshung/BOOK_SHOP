<?php
require_once __DIR__ . '/config/app.php';

$id = (int)($_GET['id'] ?? 0);
$s = q(
    "SELECT s.*, h.ten_shop
     FROM san_pham s
     JOIN shop h ON h.id = s.shop_id
     WHERE s.id = ? AND s.trang_thai = 'dang_ban' AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0",
    [$id]
)->fetch();

if (!$s) {
    require __DIR__ . '/includes/header.php';
    echo '<div class="empty-state"><div class="icon">😕</div><p>Không tìm thấy sản phẩm</p>
          <a class="btn btn-primary" href="' . BASE . '/index.php" style="margin-top:16px">Về trang chủ</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pb  = q('SELECT * FROM phien_ban WHERE san_pham_id = ? AND hien_thi = 1 ORDER BY dinh_dang, gia', [$s['id']])->fetchAll();
$anh = q('SELECT duong_dan FROM san_pham_anh WHERE san_pham_id = ? LIMIT 1', [$s['id']])->fetchColumn();

require __DIR__ . '/includes/header.php';
?>

<div class="product-detail">
    <div class="product-gallery">
        <?php if ($anh): ?>
            <img src="<?= BASE ?>/uploads/san_pham/<?= e($anh) ?>" alt="<?= e($s['ten']) ?>">
        <?php else: ?>
            <div class="placeholder">📖</div>
        <?php endif; ?>
    </div>

    <div class="product-info">
        <h1><?= e($s['ten']) ?></h1>

        <div class="product-meta">
            <span>Tác giả: <strong><?= e($s['tac_gia'] ?: '—') ?></strong></span>
            <?php if (!empty($s['isbn'])): ?>
                <span>ISBN: <?= e($s['isbn']) ?></span>
            <?php endif; ?>
            <span>
                Shop:
                <a href="<?= BASE ?>/shop.php?id=<?= (int)$s['shop_id'] ?>"><?= e($s['ten_shop']) ?></a>
            </span>
        </div>

        <?php if (!empty($s['mo_ta'])): ?>
            <div class="product-desc"><?= nl2br(e($s['mo_ta'])) ?></div>
        <?php endif; ?>

        <h3 style="margin:0 0 14px;font-size:1.05rem">Chọn phiên bản</h3>

        <div class="versions">
            <?php if (!$pb): ?>
                <div class="empty-state" style="padding:24px">Chưa có phiên bản nào</div>
            <?php endif; ?>

            <?php foreach ($pb as $b): ?>
                <?php
                $is_dt = $b['dinh_dang'] === 'dien_tu';
                $label = $is_dt
                    ? 'Bản điện tử'
                    : ('Bản in ' . ($b['tinh_trang'] === 'moi' ? 'mới' : 'cũ'));
                $stock = $is_dt
                    ? 'Đọc online / tải về'
                    : ('Còn ' . (int)$b['ton_kho'] . ' cuốn');
                $co_the_mua = !$is_dt && (int)$b['ton_kho'] > 0;
                ?>
                <div class="version-card">
                    <div class="info">
                        <span class="label">
                            <?= e($label) ?>
                            <?php if ($is_dt): ?>
                                <span class="badge badge-warning" style="margin-left:8px">Sắp mở bán</span>
                            <?php endif; ?>
                        </span>
                        <span class="stock"><?= e($stock) ?></span>
                    </div>
                    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
                        <span class="price"><?= tien($b['gia']) ?></span>
                        <?php if ($co_the_mua): ?>
                            <form method="post" action="<?= BASE ?>/nguoi_mua/gio_hang.php">
                                <?= csrf() ?>
                                <input type="hidden" name="them" value="<?= (int)$b['id'] ?>">
                                <button type="submit" class="btn btn-primary">Thêm vào giỏ</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>
                                <?= $is_dt ? 'Chưa mở bán' : 'Hết hàng' ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>