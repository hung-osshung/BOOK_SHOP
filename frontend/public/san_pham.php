<?php
require __DIR__ . '/../../backend/public/san_pham.php';
require __DIR__ . '/../layout/header.php';

$me = nguoi_dung();

if (!$s) {
    echo '<div class="empty-state"><div class="icon">😕</div><p>Không tìm thấy sản phẩm</p>
          <a class="btn btn-primary" href="' . BASE . '/index.php" style="margin-top:16px">Về trang chủ</a></div>';
    require __DIR__ . '/../layout/footer.php';
    exit;
}
?>

<div class="product-detail">
    <div class="product-gallery">
        <?php if ($anh): ?>
            <img src="<?= ROOT ?>/uploads/san_pham/<?= e($anh) ?>" alt="<?= e($s['ten']) ?>" id="main-img">
        <?php else: ?>
            <div class="placeholder">📖</div>
        <?php endif; ?>
        <?php if (count($anh_list) > 1): ?>
            <div class="thumb-list">
                <?php foreach ($anh_list as $a): ?>
                    <img src="<?= ROOT ?>/uploads/san_pham/<?= e($a) ?>" alt="" class="thumb" onclick="document.getElementById('main-img').src=this.src">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="product-info">
        <h1><?= e($s['ten']) ?></h1>

        <div class="product-meta">
            <span>Tác giả: <strong><?= e($s['tac_gia'] ?: '—') ?></strong></span>
            <?php if (!empty($s['nha_xuat_ban'])): ?><span>NXB: <?= e($s['nha_xuat_ban']) ?></span><?php endif; ?>
            <?php if (!empty($s['isbn'])): ?><span>ISBN: <?= e($s['isbn']) ?></span><?php endif; ?>
            <?php if (!empty($s['nam_xuat_ban'])): ?><span>Năm: <?= (int)$s['nam_xuat_ban'] ?></span><?php endif; ?>
            <span>
                Shop: <a href="<?= BASE ?>/public/shop.php?id=<?= (int)$s['shop_id'] ?>"><?= e($s['ten_shop']) ?></a>
                <?php if ($s['shop_diem'] > 0): ?> · ⭐ <?= number_format((float)$s['shop_diem'], 1) ?><?php endif; ?>
            </span>
            <?php if ($s['diem_tb'] > 0): ?>
                <span class="rating">⭐ <?= number_format((float)$s['diem_tb'], 1) ?> (<?= count($danh_gia) ?> đánh giá)</span>
            <?php endif; ?>
        </div>

        <?php if (!empty($s['mo_ta'])): ?>
            <div class="product-desc">
                <h3>Mô tả</h3>
                <?= nl2br(e($s['mo_ta'])) ?>
            </div>
        <?php endif; ?>

        <h3 style="margin:20px 0 14px;font-size:1.05rem">Chọn phiên bản</h3>

        <div class="versions">
            <?php if (!$pb): ?>
                <div class="empty-state" style="padding:24px">Chưa có phiên bản nào</div>
            <?php endif; ?>

            <?php foreach ($pb as $b): ?>
                <?php
                $is_dt = $b['dinh_dang'] === 'dien_tu';
                $label = $is_dt ? 'Bản điện tử' : ('Bản in ' . ($b['tinh_trang'] === 'moi' ? 'mới' : 'cũ'));
                $stock = $is_dt ? 'Đọc online / tải về' : ('Còn ' . (int)$b['ton_kho'] . ' cuốn');
                $co_the_mua = $is_dt || (int)$b['ton_kho'] > 0;
                $gia_hien = (!empty($b['gia_khuyen_mai']) && $b['km_tu'] <= date('Y-m-d H:i:s') && $b['km_den'] >= date('Y-m-d H:i:s'))
                    ? $b['gia_khuyen_mai'] : $b['gia'];
                ?>
                <div class="version-card">
                    <div class="info">
                        <span class="label">
                            <?= e($label) ?>
                            <?php if ($is_dt): ?><span class="badge badge-warning" style="margin-left:8px">Điện tử</span><?php endif; ?>
                        </span>
                        <span class="stock"><?= e($stock) ?></span>
                    </div>
                    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
                        <span class="price">
                            <?php if ($gia_hien < $b['gia']): ?><span class="gia-cu"><?= tien($b['gia']) ?></span><?php endif; ?>
                            <?= tien($gia_hien) ?>
                        </span>

                        <?php if ($co_the_mua): ?>
                            <?php if ($me): ?>
                                <form method="post">
                                    <?= csrf() ?>
                                    <input type="hidden" name="them" value="<?= (int)$b['id'] ?>">
                                    <button type="submit" class="btn btn-primary">Thêm vào giỏ</button>
                                </form>
                            <?php else: ?>
                                <a href="<?= BASE ?>/auth/dang_nhap.php?return=<?= urlencode($_SERVER['REQUEST_URI']) ?>"
                                   class="btn btn-primary">Đăng nhập để mua</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>Hết hàng</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="preview-section">
            <h3>Đọc thử</h3>
            <?php if ($doc_thu): ?>
                <p class="text-muted">Xem trước <?= (int)$doc_thu['so_trang_doc_thu'] ?: 'một số' ?> trang của sách.</p>
                <a class="btn btn-outline" target="_blank" href="<?= BASE ?>/public/doc_thu.php?id=<?= (int)$doc_thu['phien_ban_id'] ?>">📖 Mở bản đọc thử</a>
            <?php else: ?>
                <p class="text-muted">Sản phẩm này chưa có bản đọc thử.</p>
            <?php endif; ?>
        </div>

        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:16px">
            <?php $login = BASE . '/auth/dang_nhap.php?return=' . urlencode($_SERVER['REQUEST_URI']); ?>
            <a class="btn btn-outline" href="<?= e($me ? BASE . '/nguoi_mua/chat.php?shop=' . (int) $s['shop_id'] : $login) ?>">💬 Chat với Shop</a>
            <a class="btn btn-outline" href="<?= e($me ? BASE . '/nguoi_mua/danh_gia.php' : $login) ?>">⭐ Viết đánh giá</a>
            <?php if ($me): ?>
                <form method="post" action="<?= e(BASE) ?>/nguoi_mua/yeu_thich.php" style="display:inline">
                    <?= csrf() ?>
                    <input type="hidden" name="san_pham_id" value="<?= (int) $s['id'] ?>">
                    <button class="btn btn-outline" type="submit" name="them_yeu_thich" value="1">❤️ Yêu thích</button>
                </form>
            <?php else: ?>
                <a class="btn btn-outline" href="<?= e($login) ?>">❤️ Yêu thích</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="reviews-section">
    <div class="section-head"><h2>Đánh giá từ người mua</h2></div>
    <?php if (!$danh_gia): ?>
        <div class="empty-state" style="padding:32px">
            <div class="icon">⭐</div>
            <p>Chưa có đánh giá nào cho sản phẩm này</p>
        </div>
    <?php else: ?>
        <div class="reviews-list">
            <?php foreach ($danh_gia as $dg): ?>
                <div class="review-card">
                    <div class="review-header">
                        <strong><?= e($dg['ho_ten']) ?></strong>
                        <span class="stars"><?= str_repeat('★', (int)$dg['so_sao']) . str_repeat('☆', 5 - (int)$dg['so_sao']) ?></span>
                        <span class="review-date"><?= date('d/m/Y', strtotime($dg['ngay_tao'])) ?></span>
                    </div>
                    <?php if ($dg['noi_dung']): ?><p><?= nl2br(e($dg['noi_dung'])) ?></p><?php endif; ?>
                    <?php if ($dg['phan_hoi_shop']): ?>
                        <div class="shop-reply"><strong>Phản hồi từ Shop:</strong> <?= e($dg['phan_hoi_shop']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if ($lien_quan): ?>
<section style="margin-top:48px">
    <div class="section-head"><h2>Sản phẩm liên quan</h2></div>
    <?php danh_sach_sp($lien_quan); ?>
</section>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>