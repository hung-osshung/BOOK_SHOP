
<?php
// NOTE: FRONTEND - Trang chi tiết đơn hàng.
require __DIR__ . '/../../backend/nguoi_mua/chi_tiet_don_hang.php';

require __DIR__ . '/../layout/header.php';

// NOTE: Danh sách tên trạng thái.
$tenTrangThai = TRANG_THAI_DON;

$tenPhuongThuc = [
    'cod' => 'Thanh toán khi nhận hàng',
    'truc_tuyen' => 'Thanh toán trực tuyến'
];
?>

<style>
.detail-container {
    max-width: 1000px;
    margin: 35px auto;
    padding: 20px;
}

.detail-title {
    font-size: 26px;
    color: #333;
    margin-bottom: 22px;
}

.detail-card {
    background: white;
    border-radius: 10px;
    padding: 22px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
}

.detail-card h3 {
    margin: 0 0 18px;
    color: #333;
}

.detail-info {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}

.detail-info p {
    margin: 0;
    color: #555;
}

.detail-status {
    display: inline-block;
    padding: 6px 12px;
    background: #edf3ff;
    color: #2865ad;
    border-radius: 20px;
}

.detail-product {
    display: flex;
    gap: 15px;
    padding: 16px 0;
    border-bottom: 1px solid #eee;
}

.detail-product img {
    width: 85px;
    height: 110px;
    object-fit: cover;
    border-radius: 7px;
}

.detail-product-info {
    flex: 1;
}

.detail-product-info h4 {
    margin: 3px 0 8px;
    color: #333;
}

.detail-product-info p {
    margin: 5px 0;
    color: #666;
    font-size: 14px;
}

.shop-name {
    color: #2878d0;
    font-weight: bold;
}

.detail-total {
    max-width: 400px;
    margin-left: auto;
}

.detail-total p {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    color: #555;
}

.detail-total .grand-total {
    font-size: 19px;
    font-weight: bold;
    color: #d43838;
    border-top: 1px solid #eee;
    padding-top: 15px;
}

.back-button {
    display: inline-block;
    padding: 11px 18px;
    background: #2878d0;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

.detail-error {
    padding: 25px;
    background: #fff3f3;
    color: #b42318;
    border-radius: 8px;
}
@media(max-width:600px) {
    .detail-info {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="detail-container">

    <h2 class="detail-title">Chi tiết đơn hàng</h2>

    <?php if ($m = flash_get('error')): ?>
        <div class="detail-error"><?= e($m) ?></div>
    <?php endif; ?>

    <?php if (!empty($loi)): ?>

        <div class="detail-error">
            <?= e($loi) ?>
        </div>

    <?php elseif ($donHang): ?>

        <?php
        $ngay = $donHang['ngay_dat'] ?? $donHang['ngay_tao'] ?? '';
        $trangThai = $donHang['trang_thai'] ?? '';
        $phuongThuc = $donHang['phuong_thuc'] ?? '';
        ?>

        <div class="detail-card">
            <h3>Đơn hàng #<?= (int) $donHang['id'] ?> — <?= e($donHang['ten_shop'] ?? '') ?></h3>

            <?= don_tracker_html($trangThai) ?>

            <div style="display:flex;gap:10px;flex-wrap:wrap;margin:10px 0">
                <?php if ($trangThai === 'da_giao'): ?>
                    <form method="post">
                        <?= csrf() ?>
                        <input type="hidden" name="id" value="<?= (int) $donHang['id'] ?>">
                        <button name="hanh_dong" value="nhan_hang"
                                style="padding:10px 18px;border:0;border-radius:7px;background:#16a34a;color:#fff;cursor:pointer"
                                onclick="return confirm('Xác nhận bạn đã nhận được hàng?')">✓ Đã nhận hàng</button>
                    </form>
                <?php elseif ($trangThai === 'cho_xac_nhan'): ?>
                    <form method="post">
                        <?= csrf() ?>
                        <input type="hidden" name="id" value="<?= (int) $donHang['id'] ?>">
                        <button name="hanh_dong" value="huy"
                                style="padding:10px 18px;border:0;border-radius:7px;background:#dc2626;color:#fff;cursor:pointer"
                                onclick="return confirm('Hủy đơn hàng này?')">Hủy đơn</button>
                    </form>
                <?php endif; ?>
                <a href="<?= e(BASE) ?>/nguoi_mua/chat.php?shop=<?= (int) $donHang['shop_id'] ?>"
                   style="padding:10px 18px;border-radius:7px;background:#eff6ff;color:#1d4ed8;text-decoration:none">💬 Nhắn tin cho shop</a>
            </div>

            <div class="detail-info">
                <p>
                    <strong>Ngày đặt:</strong>
                    <?= e($ngay ? date('d/m/Y H:i', strtotime($ngay)) : '—') ?>
                </p>

                <p>
                    <strong>Trạng thái:</strong>
                    <span class="detail-status">
                        <?= e($tenTrangThai[$trangThai] ?? $trangThai) ?>
                    </span>
                </p>

                <p>
                    <strong>Người nhận:</strong>
                    <?= e($donHang['nguoi_nhan'] ?? '') ?>
                </p>

                <p>
                    <strong>Số điện thoại:</strong>
                    <?= e($donHang['so_dien_thoai'] ?? '') ?>
                </p>

                <p>
                    <strong>Địa chỉ:</strong>
                    <?= e($donHang['dia_chi_giao'] ?? '') ?>
                </p>

                <p>
                    <strong>Thanh toán:</strong>
                    <?= e($tenPhuongThuc[$phuongThuc] ?? 'Chưa xác định') ?>
                </p>
            </div>
        </div>

        <div class="detail-card">
            <h3>Sản phẩm đã đặt</h3>

            <?php
            $tongSoLuong = 0;
            ?>

            <?php foreach ($chiTiet as $sp): ?>

                <?php
                $soLuong = (int) $sp['so_luong'];
                $donGia = (float) $sp['don_gia'];
                $thanhTien = $soLuong * $donGia;
                $tongSoLuong += $soLuong;
                ?>

                <div class="detail-product">

                    <?php if (!empty($sp['anh'])): ?>
                        <img
                            src="<?= e(anh_bia_url(
                                $sp['anh'],
                                $sp['ten_san_pham'],
                                $sp['phien_ban_id']
                            )) ?>"
                            alt="<?= e($sp['ten_san_pham']) ?>"
                        >
                    <?php else: ?>
                        <div style="width:85px;height:110px;background:#f1f1f1;border-radius:7px;display:grid;place-items:center;">
                            <span>BOOK</span>
                        </div>
                    <?php endif; ?>

                    <div class="detail-product-info">

                        <h4>
                            <?= e($sp['ten_san_pham']) ?>
                        </h4>

                        <p class="shop-name">
                            Shop: <?= e($sp['ten_shop']) ?>
                        </p>

                        <p>
                            Định dạng:
                            <?= ($sp['dinh_dang'] ?? '') === 'dien_tu'
                                ? 'Sách điện tử (PDF)'
                                : 'Sách in' ?>
                        </p>

                        <p>
                            Đơn giá: <?= tien($donGia) ?>
                        </p>

                        <p>
                            Số lượng: <?= $soLuong ?>
                        </p>

                        <p>
                            Thành tiền: <strong><?= tien($thanhTien) ?></strong>
                        </p>
                        <?php if ($trangThai === 'hoan_thanh'): ?>
                            <p style="display:flex;gap:8px;flex-wrap:wrap">
                                <?php if (empty($sp['danh_gia_id'])): ?>
                                    <a href="<?= e(BASE) ?>/nguoi_mua/danh_gia.php?don=<?= (int) $donHang['id'] ?>">⭐ Đánh giá</a>
                                <?php else: ?>
                                    <span style="color:#16a34a">✓ Đã đánh giá</span>
                                <?php endif; ?>
                                <?php if (!empty($sp['tra_hang_tt'])): ?>
                                    <span style="color:#b45309">Trả hàng: <?= e($sp['tra_hang_tt']) ?></span>
                                <?php else: ?>
                                    <a href="<?= e(BASE) ?>/nguoi_mua/tra_hang.php">↩ Trả hàng</a>
                                <?php endif; ?>
                                <?php if (($sp['dinh_dang'] ?? '') === 'dien_tu'): ?>
                                    <a href="<?= e(BASE) ?>/nguoi_mua/thu_vien.php">📚 Vào thư viện</a>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>

                    </div>
                </div>

            <?php endforeach; ?>

            <div class="detail-total">

                <p>
                    <span>Tiền hàng</span>
                    <strong><?= tien($donHang['tien_hang'] ?? 0) ?></strong>
                </p>

                <p>
                    <span>Phí vận chuyển</span>
                    <strong><?= tien($donHang['phi_van_chuyen'] ?? 0) ?></strong>
                </p>

                <p class="grand-total">
                    <span>Tổng thanh toán</span>
                    <span><?= tien($donHang['tong_tien'] ?? 0) ?></span>
                </p>

            </div>
        </div>

        <?php if (!empty($lichSu)): ?>
        <div class="detail-card">
            <h3>Lịch sử đơn hàng</h3>
            <?php foreach ($lichSu as $ls): ?>
                <p style="margin:6px 0">
                    <strong><?= e($tenTrangThai[$ls['trang_thai']] ?? $ls['trang_thai']) ?></strong>
                    <span style="color:#64748b"> — <?= e(date('d/m/Y H:i', strtotime($ls['ngay_tao']))) ?></span>
                    <?php if (!empty($ls['ghi_chu'])): ?><br><small><?= e($ls['ghi_chu']) ?></small><?php endif; ?>
                </p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    <?php endif; ?>

    <a
        href="<?= e(BASE) ?>/nguoi_mua/don_hang.php"
        class="back-button"
    >
        ← Quay lại đơn hàng
    </a>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
