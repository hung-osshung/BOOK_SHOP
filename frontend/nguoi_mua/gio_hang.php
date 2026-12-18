<?php
require __DIR__ . '/../../backend/nguoi_mua/gio_hang.php';
require __DIR__ . '/../layout/header.php';

$thong_bao_loi = flash_get('error');
$thong_bao_ok  = flash_get('success');
$coSanPhamLoi  = false;
if (!empty($ds)) {
    foreach ($ds as $sp_chk) {
        if ((int)$sp_chk['duoc_chon'] === 1 && !empty($sp_chk['khong_the_mua'])) {
            $coSanPhamLoi = true;
            break;
        }
    }
}
?>

<div class="cart-page">
    <div class="cart-head">
        <div>
            <span class="section-kicker">Đơn mua của bạn</span>
            <h1 class="page-title" style="margin:0">Giỏ hàng</h1>
        </div>
        <a class="btn btn-outline btn-sm" href="<?= BASE ?>/public/tim_kiem.php">← Tiếp tục chọn sách</a>
    </div>

    <?php if ($thong_bao_loi): ?>
        <div class="alert alert-error"><?= e($thong_bao_loi) ?></div>
    <?php endif; ?>
    <?php if ($thong_bao_ok): ?>
        <div class="alert alert-success"><?= e($thong_bao_ok) ?></div>
    <?php endif; ?>

    <?php if (empty($ds)): ?>
        <div class="empty-state cart-empty">
            <div class="icon">🛒</div>
            <h3 style="margin:0 0 8px;color:var(--primary-deep)">Giỏ hàng đang trống</h3>
            <p style="margin:0 0 18px">Hãy dạo quanh kệ sách để chọn những cuốn bạn yêu thích.</p>
            <a class="btn btn-primary" href="<?= BASE ?>/public/tim_kiem.php">Khám phá kho sách</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <!-- ========== DANH SÁCH SÁCH TRONG GIỎ ========== -->
            <div class="cart-items">
                <?php foreach ($ds as $sp): ?>
                    <?php
                    $isChecked = (int)$sp['duoc_chon'] === 1;
                    $linkSp = BASE . '/public/san_pham.php?id=' . (int)$sp['san_pham_id'];
                    $hasKm = $sp['gia_khuyen_mai'] !== null && $sp['gia_ap_dung'] < (float)$sp['gia'];
                    ?>
                    <article class="cart-card <?= $isChecked ? 'is-selected' : '' ?>">
                        <form method="post" class="cart-check-form">
                            <?= csrf() ?>
                            <input type="hidden" name="gio_hang_id" value="<?= (int)$sp['id'] ?>">
                            <button class="cart-check-btn <?= $isChecked ? 'active' : '' ?>"
                                    type="submit" name="doi_chon" value="1"
                                    aria-label="Chọn hoặc bỏ chọn sản phẩm">
                                <?= $isChecked ? '✓' : '' ?>
                            </button>
                        </form>

                        <a class="cart-cover" href="<?= e($linkSp) ?>">
                            <img src="<?= e(anh_bia_url($sp['anh'] ?? '', $sp['ten'], $sp['san_pham_id'])) ?>"
                                 alt="<?= e($sp['ten']) ?>">
                        </a>

                        <div class="cart-info">
                            <a class="cart-title" href="<?= e($linkSp) ?>"><?= e($sp['ten']) ?></a>
                            <?php if (!empty($sp['tac_gia'])): ?>
                                <div class="cart-author"><?= e($sp['tac_gia']) ?></div>
                            <?php endif; ?>
                            <div class="cart-tags">
                                <span class="cart-tag"><?= $sp['dinh_dang'] === 'dien_tu' ? 'Sách điện tử' : 'Sách in' ?></span>
                                <span class="cart-tag is-soft"><?= $sp['tinh_trang'] === 'cu' ? 'Sách cũ' : 'Sách mới' ?></span>
                                <?php if ($sp['ton_kho'] !== null): ?>
                                    <span class="cart-stock">Còn <?= (int)$sp['ton_kho'] ?></span>
                                <?php else: ?>
                                    <span class="cart-stock">Sẵn sàng tải</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($sp['khong_the_mua'])): ?>
                                <div class="cart-warn">Sản phẩm hiện không đủ điều kiện mua.</div>
                            <?php endif; ?>
                        </div>

                        <div class="cart-price-col">
                            <div class="cart-unit-price">
                                <?php if ($hasKm): ?>
                                    <span class="gia-cu"><?= tien($sp['gia']) ?></span>
                                <?php endif; ?>
                                <strong><?= tien($sp['gia_ap_dung']) ?></strong>
                            </div>
                            <div class="cart-subtotal"><?= tien($sp['thanh_tien']) ?></div>
                        </div>

                        <div class="cart-actions-col">
                            <form method="post" class="cart-qty-form">
                                <?= csrf() ?>
                                <input type="hidden" name="gio_hang_id" value="<?= (int)$sp['id'] ?>">
                                <input type="number" name="so_luong" min="1"
                                       <?php if ($sp['ton_kho'] !== null): ?>max="<?= (int)$sp['ton_kho'] ?>"<?php endif; ?>
                                       value="<?= (int)$sp['so_luong'] ?>" required>
                                <button class="btn btn-outline btn-xs" type="submit" name="cap_nhat" value="1">Lưu</button>
                            </form>

                            <form method="post" onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?');">
                                <?= csrf() ?>
                                <button class="cart-del-btn" type="submit" name="xoa" value="<?= (int)$sp['id'] ?>">Xóa</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- ========== TÓM TẮT ĐƠN HÀNG (STICKY) ========== -->
            <aside class="cart-summary">
                <h3>Tóm tắt đơn hàng</h3>

                <div class="cart-sum-row">
                    <span>Số lượng đã chọn</span>
                    <strong><?= (int)$tong_so_luong ?> sản phẩm</strong>
                </div>
                <div class="cart-sum-row">
                    <span>Vận chuyển</span>
                    <span>Tính ở bước thanh toán</span>
                </div>

                <div class="cart-sum-divider"></div>

                <div class="cart-sum-total">
                    <span>Tổng tạm tính</span>
                    <strong><?= tien($tong_tien) ?></strong>
                </div>

                <?php if ($tong_so_luong > 0 && !$coSanPhamLoi): ?>
                    <a class="btn btn-primary btn-block" href="<?= BASE ?>/nguoi_mua/thanh_toan.php">
                        Tiến hành thanh toán →
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary btn-block" disabled>
                        Chọn sản phẩm hợp lệ để mua
                    </button>
                <?php endif; ?>

                <a class="cart-sum-note" href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay">
                    Gợi ý: Miễn phí vận chuyển cho đơn từ 200.000₫ →
                </a>
            </aside>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
