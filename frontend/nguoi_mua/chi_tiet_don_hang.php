
<?php
// NOTE: FRONTEND - Trang chi tiết đơn hàng.
require __DIR__ . '/../../backend/nguoi_mua/chi_tiet_don_hang.php';

require __DIR__ . '/../layout/header.php';

// NOTE: Danh sách tên trạng thái.
$tenTrangThai = [
    'cho_xac_nhan' => 'Chờ xác nhận',
    'dang_dong_goi' => 'Đang đóng gói',
    'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao',
    'hoan_thanh' => 'Hoàn thành',
    'da_huy' => 'Đã hủy',
    'tra_hang' => 'Trả hàng'
];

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
            <h3>Đơn hàng #<?= (int) $donHang['id'] ?></h3>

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

    <?php endif; ?>

    <a
        href="<?= e(BASE) ?>/nguoi_mua/don_hang.php"
        class="back-button"
    >
        ← Quay lại đơn hàng
    </a>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
