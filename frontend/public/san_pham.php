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

$login = BASE . '/auth/dang_nhap.php?return=' . urlencode($_SERVER['REQUEST_URI']);
?>

<nav class="pd-breadcrumb" aria-label="Điều hướng">
    <a href="<?= BASE ?>/index.php">Trang chủ</a>
    <span>/</span>
    <a href="<?= BASE ?>/public/tim_kiem.php">Khám phá</a>
    <span>/</span>
    <strong><?= e($s['ten']) ?></strong>
</nav>

<div class="product-detail pd-card-shell">
    <!-- ========== CỘT TRÁI: ẢNH BÌA & ĐỌC THỬ ========== -->
    <div class="product-gallery">
        <div class="pd-cover-frame">
            <?php if ($anh): ?>
                <img src="<?= ROOT ?>/uploads/san_pham/<?= e($anh) ?>" alt="<?= e($s['ten']) ?>" id="main-img">
            <?php else: ?>
                <div class="placeholder">📖</div>
            <?php endif; ?>
        </div>

        <?php if (count($anh_list) > 1): ?>
            <div class="thumb-list">
                <?php foreach ($anh_list as $a): ?>
                    <img src="<?= ROOT ?>/uploads/san_pham/<?= e($a) ?>" alt="" class="thumb"
                         onclick="document.getElementById('main-img').src=this.src">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($doc_thu): ?>
            <a class="pd-preview-box is-clickable" target="_blank" href="<?= BASE ?>/public/doc_thu.php?id=<?= (int)$doc_thu['phien_ban_id'] ?>">
                <div>
                    <strong>Đọc thử sách</strong>
                    <span>Xem trước <?= (int)$doc_thu['so_trang_doc_thu'] ?: 'một số' ?> trang</span>
                </div>
                <span class="pd-preview-arrow">Mở →</span>
            </a>
        <?php else: ?>
            <div class="pd-preview-box is-muted">
                <div>
                    <strong>Bản đọc thử</strong>
                    <span>Chưa có bản xem trước cho sách này</span>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ========== CỘT PHẢI: THÔNG TIN, PHIÊN BẢN & THAO TÁC ========== -->
    <div class="product-info">
        <div class="pd-top-row">
            <?php if ($s['diem_tb'] > 0): ?>
                <a class="pd-rating-pill" href="#danh-gia">
                    <span class="stars">★</span> <?= number_format((float)$s['diem_tb'], 1) ?> · <?= count($danh_gia) ?> đánh giá
                </a>
            <?php else: ?>
                <a class="pd-rating-pill is-soft" href="#danh-gia">Chưa có đánh giá</a>
            <?php endif; ?>
            <a class="pd-shop-pill" href="<?= BASE ?>/public/shop.php?id=<?= (int)$s['shop_id'] ?>">
                Shop: <strong><?= e($s['ten_shop']) ?></strong>
                <?php if ($s['shop_diem'] > 0): ?> · ★ <?= number_format((float)$s['shop_diem'], 1) ?><?php endif; ?>
            </a>
        </div>

        <h1><?= e($s['ten']) ?></h1>

        <div class="pd-meta-grid">
            <a class="pd-meta-cell" href="<?= BASE ?>/public/tim_kiem.php?tu=<?= urlencode($s['tac_gia'] ?: '') ?>">
                <small>Tác giả</small>
                <strong><?= e($s['tac_gia'] ?: 'Đang cập nhật') ?></strong>
            </a>
            <?php if (!empty($s['nha_xuat_ban'])): ?>
                <a class="pd-meta-cell" href="<?= BASE ?>/public/tim_kiem.php?tu=<?= urlencode($s['nha_xuat_ban']) ?>">
                    <small>Nhà xuất bản</small>
                    <strong><?= e($s['nha_xuat_ban']) ?></strong>
                </a>
            <?php endif; ?>
            <?php if (!empty($s['nam_xuat_ban'])): ?>
                <div class="pd-meta-cell">
                    <small>Năm xuất bản</small>
                    <strong><?= (int)$s['nam_xuat_ban'] ?></strong>
                </div>
            <?php endif; ?>
            <?php if (!empty($s['isbn'])): ?>
                <div class="pd-meta-cell">
                    <small>Mã ISBN</small>
                    <strong><?= e($s['isbn']) ?></strong>
                </div>
            <?php endif; ?>
        </div>

        <h3 class="pd-subhead">Chọn phiên bản &amp; đặt mua</h3>

        <div class="versions">
            <?php if (!$pb): ?>
                <div class="empty-state" style="padding:22px">Chưa có phiên bản nào</div>
            <?php endif; ?>

            <?php foreach ($pb as $b): ?>
                <?php
                $is_dt = $b['dinh_dang'] === 'dien_tu';
                $label = $is_dt ? 'Bản điện tử' : ('Bản in ' . ($b['tinh_trang'] === 'moi' ? 'mới' : 'cũ'));
                $stock = $is_dt ? 'Đọc online / tải về ngay' : ('Còn ' . (int)$b['ton_kho'] . ' cuốn trong kho');
                $co_the_mua = $is_dt || (int)$b['ton_kho'] > 0;
                $gia_hien = (!empty($b['gia_khuyen_mai']) && $b['km_tu'] <= date('Y-m-d H:i:s') && $b['km_den'] >= date('Y-m-d H:i:s'))
                    ? $b['gia_khuyen_mai'] : $b['gia'];
                ?>
                <div class="version-card">
                    <div class="info">
                        <span class="label">
                            <?= e($label) ?>
                            <span class="pd-ver-tag <?= $is_dt ? 'is-digital' : '' ?>"><?= $is_dt ? 'Điện tử' : 'Sách giấy' ?></span>
                        </span>
                        <span class="stock"><?= e($stock) ?></span>
                    </div>
                    <div class="pd-ver-buy">
                        <span class="price">
                            <?php if ($gia_hien < $b['gia']): ?><span class="gia-cu"><?= tien($b['gia']) ?></span><?php endif; ?>
                            <?= tien($gia_hien) ?>
                        </span>

                        <?php if ($co_the_mua): ?>
                            <?php if ($me): ?>
                                <form method="post">
                                    <?= csrf() ?>
                                    <input type="hidden" name="them" value="<?= (int)$b['id'] ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">Thêm vào giỏ</button>
                                </form>
                            <?php else: ?>
                                <a href="<?= e($login) ?>" class="btn btn-primary btn-sm">Đăng nhập để mua</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-sm" disabled>Hết hàng</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="pd-action-bar">
            <a class="btn btn-outline btn-sm" href="<?= e($me ? BASE . '/nguoi_mua/chat.php?shop=' . (int)$s['shop_id'] : $login) ?>">Chat với Shop</a>
            <a class="btn btn-outline btn-sm" href="<?= e($me ? BASE . '/nguoi_mua/danh_gia.php' : $login) ?>">Viết đánh giá</a>
            <?php if ($me): ?>
                <form method="post" action="<?= e(BASE) ?>/nguoi_mua/yeu_thich.php" style="display:inline;margin:0">
                    <?= csrf() ?>
                    <input type="hidden" name="san_pham_id" value="<?= (int)$s['id'] ?>">
                    <button class="btn btn-outline btn-sm" type="submit" name="them_yeu_thich" value="1">Yêu thích</button>
                </form>
            <?php else: ?>
                <a class="btn btn-outline btn-sm" href="<?= e($login) ?>">Yêu thích</a>
            <?php endif; ?>
            <a class="btn btn-ghost btn-sm" href="<?= BASE ?>/public/shop.php?id=<?= (int)$s['shop_id'] ?>">Ghé gian hàng →</a>
        </div>
    </div>
</div>

<?php if (!empty($s['mo_ta'])): ?>
<section class="pd-desc-card">
    <div class="section-head">
        <div>
            <span class="section-kicker">Giới thiệu</span>
            <h2>Mô tả nội dung</h2>
        </div>
    </div>
    <div class="pd-desc-body"><?= nl2br(e($s['mo_ta'])) ?></div>
</section>
<?php endif; ?>

<section class="reviews-section pd-reviews-card" id="danh-gia">
    <div class="section-head">
        <div>
            <span class="section-kicker">Cảm nhận</span>
            <h2>Đánh giá từ người mua</h2>
        </div>
        <a href="<?= e($me ? BASE . '/nguoi_mua/danh_gia.php' : $login) ?>">Viết đánh giá →</a>
    </div>
    <?php if (!$danh_gia): ?>
        <div class="empty-state" style="padding:28px">
            <p>Chưa có đánh giá nào cho cuốn sách này. Hãy là người đầu tiên chia sẻ cảm nhận.</p>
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
                    <?php if ($dg['noi_dung']): ?><p style="margin:6px 0 0"><?= nl2br(e($dg['noi_dung'])) ?></p><?php endif; ?>
                    <?php if ($dg['phan_hoi_shop']): ?>
                        <div class="shop-reply"><strong>Phản hồi từ Shop:</strong> <?= e($dg['phan_hoi_shop']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if ($lien_quan): ?>
<section class="product-section shelf-box" style="margin-top:32px">
    <div class="section-head">
        <div>
            <span class="section-kicker">Cùng chủ đề</span>
            <h2>Sản phẩm liên quan</h2>
        </div>
        <div class="section-head-right">
            <span class="shelf-hint">Lướt ngang bằng chuột</span>
            <a href="<?= BASE ?>/public/tim_kiem.php">Xem tất cả →</a>
        </div>
    </div>
    <div class="shelf-wrap">
        <button class="shelf-arrow shelf-arrow-prev" type="button" aria-label="Xem sách trước">‹</button>
        <?php danh_sach_sp($lien_quan); ?>
        <button class="shelf-arrow shelf-arrow-next" type="button" aria-label="Xem sách tiếp">›</button>
    </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>