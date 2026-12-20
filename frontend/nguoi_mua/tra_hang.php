
<?php
// NOTE: Nạp core hệ thống.
// NOTE: Backend core do Hưng phụ trách.
require_once __DIR__ . '/../../backend/core/app.php';

// NOTE: Kiểm tra quyền truy cập.
yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

// NOTE: Nạp dữ liệu trả hàng từ backend.
// NOTE: Hưng cần tạo file này, kiểm tra quyền sở hữu đơn hàng,
// thời hạn trả hàng và xử lý gửi yêu cầu.
require_once __DIR__ . '/../../backend/nguoi_mua/tra_hang.php';

// NOTE: Nạp header giao diện chung do Giao phụ trách.
require __DIR__ . '/../layout/header.php';

// NOTE: Dữ liệu mặc định để giao diện không lỗi khi chưa có dữ liệu.
$dsDonHangTra = $dsDonHangTra ?? [];
$loi = $loi ?? null;
$thongBao = $thongBao ?? null;
?>

<style>
.tra-hang-page {
    max-width: 1000px;
    margin: 30px auto;
    padding: 0 16px;
}

.tra-hang-page h2 {
    font-size: 26px;
    margin-bottom: 8px;
    color: #222;
}

.tra-hang-desc {
    color: #777;
    margin-bottom: 25px;
}

.thong-bao {
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 18px;
}

.thong-bao-loi {
    background: #fee2e2;
    color: #b91c1c;
}

.thong-bao-thanh-cong {
    background: #dcfce7;
    color: #166534;
}

.tra-hang-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 18px;
}

.tra-hang-card h3 {
    margin: 0 0 12px;
    font-size: 18px;
}

.tra-hang-info {
    color: #555;
    line-height: 1.8;
    margin-bottom: 15px;
}

.tra-hang-form {
    border-top: 1px solid #eee;
    padding-top: 15px;
}

.tra-hang-form label {
    display: block;
    font-weight: 600;
    margin: 12px 0 7px;
}

.tra-hang-form textarea,
.tra-hang-form input[type="file"] {
    width: 100%;
    padding: 11px;
    border: 1px solid #ddd;
    border-radius: 7px;
    box-sizing: border-box;
}

.tra-hang-form textarea {
    min-height: 100px;
    resize: vertical;
}

.btn-tra-hang {
    margin-top: 15px;
    padding: 11px 20px;
    border: none;
    border-radius: 7px;
    background: #c2410c;
    color: #fff;
    cursor: pointer;
    font-size: 14px;
}

.btn-tra-hang:hover {
    background: #b91c1c;
}

.tra-hang-empty {
    padding: 45px 20px;
    text-align: center;
    background: #fff;
    border: 1px dashed #ddd;
    border-radius: 12px;
}

.tra-hang-empty p {
    color: #777;
}

@media (max-width: 600px) {
    .tra-hang-page h2 {
        font-size: 22px;
    }

    .tra-hang-card {
        padding: 15px;
    }
}
</style>

<div class="tra-hang-page">

    <!-- NOTE: FRONTEND - Tiêu đề và mô tả chức năng. -->
    <h2>Yêu cầu trả hàng</h2>

    <p class="tra-hang-desc">
        Theo dõi các sản phẩm đủ điều kiện và gửi yêu cầu trả hàng.
    </p>

    <!-- NOTE: FRONTEND - Hiển thị thông báo do backend trả về. -->
    <?php if ($m = flash_get('success')): ?>
        <div class="thong-bao thong-bao-thanh-cong"><?= e($m) ?></div>
    <?php endif; ?>
    <?php if (!empty($loi)): ?>
        <div class="thong-bao thong-bao-loi">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($thongBao)): ?>
        <div class="thong-bao thong-bao-thanh-cong">
            <?= e($thongBao) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($dsDonHangTra)): ?>

        <!-- NOTE: FRONTEND - Trạng thái chưa có sản phẩm đủ điều kiện trả. -->
        <div class="tra-hang-empty">
            <h3>Chưa có sản phẩm để trả hàng</h3>
            <p>
                Các sản phẩm đủ điều kiện trả hàng sẽ được hiển thị tại đây.
            </p>
        </div>

    <?php else: ?>

        <!-- NOTE: FRONTEND - Hiển thị từng sản phẩm backend cung cấp. -->
        <?php foreach ($dsDonHangTra as $sp): ?>

            <div class="tra-hang-card">

                <h3>
                    <?= e($sp['ten_san_pham'] ?? 'Sản phẩm') ?>
                </h3>

                <div class="tra-hang-info">
                    <div>
                        Mã đơn hàng:
                        <strong>
                            #<?= (int) ($sp['don_hang_id'] ?? 0) ?>
                        </strong>
                    </div>

                    <div>
                        Số lượng:
                        <?= (int) ($sp['so_luong'] ?? 0) ?>
                    </div>

                    <div>
                        Thành tiền:
                        <?= tien(
                            (float) ($sp['don_gia'] ?? 0)
                            * (int) ($sp['so_luong'] ?? 0)
                        ) ?>
                    </div>

                    <div>
                        Trạng thái đơn: Đã nhận hàng
                    </div>
                </div>

                <!-- NOTE: FRONTEND - Form gửi yêu cầu trả hàng.
                     Hưng xử lý dữ liệu, kiểm tra hạn trả và quyền sở hữu. -->
                <form
                    method="post"
                    action=""
                    enctype="multipart/form-data"
                    class="tra-hang-form"
                >

                    <?= csrf() ?>

                    <input
                        type="hidden"
                        name="don_hang_ct_id"
                        value="<?= (int) ($sp['don_hang_ct_id'] ?? 0) ?>"
                    >

                    <label for="ly_do_<?= (int) ($sp['don_hang_ct_id'] ?? 0) ?>">
                        Lý do trả hàng
                    </label>

                    <textarea
                        id="ly_do_<?= (int) ($sp['don_hang_ct_id'] ?? 0) ?>"
                        name="ly_do"
                        placeholder="Nhập lý do bạn muốn trả hàng..."
                        required
                    ></textarea>

                    <label for="minh_chung_<?= (int) ($sp['don_hang_ct_id'] ?? 0) ?>">
                        Hình ảnh minh chứng (nếu có)
                    </label>

                    <input
                        type="file"
                        id="minh_chung_<?= (int) ($sp['don_hang_ct_id'] ?? 0) ?>"
                        name="minh_chung"
                        accept="image/*"
                    >

                    <button
                        type="submit"
                        name="gui_yeu_cau_tra"
                        value="1"
                        class="btn-tra-hang"
                    >
                        Gửi yêu cầu trả hàng
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <?php if (!empty($dsYeuCau)): ?>
        <h3 style="margin-top:30px">Yêu cầu trả hàng đã gửi</h3>
        <?php
        $tenTT = ['cho_shop' => 'Chờ shop phản hồi', 'shop_tu_choi' => 'Shop từ chối', 'khieu_nai' => 'Đang khiếu nại',
                  'chap_nhan' => 'Đã chấp nhận', 'tu_choi' => 'Bị từ chối', 'da_hoan_tien' => 'Đã hoàn tiền'];
        foreach ($dsYeuCau as $yc): ?>
            <div class="tra-hang-card">
                <h3><?= e($yc['ten_san_pham']) ?> <small>· đơn #<?= (int) $yc['don_hang_id'] ?></small></h3>
                <div class="tra-hang-info">
                    <div>Trạng thái: <strong><?= e($tenTT[$yc['trang_thai']] ?? $yc['trang_thai']) ?></strong></div>
                    <div>Hoàn dự kiến: <?= tien($yc['so_tien_hoan']) ?></div>
                    <div>Lý do: <?= e($yc['ly_do']) ?></div>
                    <?php if (!empty($yc['phan_hoi_shop'])): ?><div>Shop phản hồi: <?= e($yc['phan_hoi_shop']) ?></div><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php
// NOTE: Nạp footer giao diện chung do Giao phụ trách.
require __DIR__ . '/../layout/footer.php';
?>
