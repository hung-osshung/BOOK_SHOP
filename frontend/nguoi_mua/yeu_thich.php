
<?php
// NOTE: Nạp core hệ thống.
// NOTE: Backend core do Hưng phụ trách.
require_once __DIR__ . '/../../backend/core/app.php';

// NOTE: Kiểm tra quyền người mua và người bán.
yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

// NOTE: Nạp backend xử lý danh sách yêu thích.
// NOTE: Hưng cần cung cấp file này và dữ liệu $dsYeuThich.
require_once __DIR__ . '/../../backend/nguoi_mua/yeu_thich.php';

// NOTE: Nạp header giao diện chung do Giao phụ trách.
require __DIR__ . '/../layout/header.php';

// NOTE: Dữ liệu mặc định để giao diện không báo lỗi khi chưa có dữ liệu.
$dsYeuThich = $dsYeuThich ?? [];
csrf(); // đảm bảo đã có token trong session
?>

<style>
.yeuthich-page {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 16px;
}

.yeuthich-page h2 {
    font-size: 26px;
    margin-bottom: 8px;
    color: #222;
}

.yeuthich-desc {
    color: #777;
    margin-bottom: 25px;
}

.yeuthich-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 22px;
}

.yeuthich-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    overflow: hidden;
    transition: 0.2s;
}

.yeuthich-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
}

.yeuthich-card img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    background: #f5f5f5;
}

.yeuthich-info {
    padding: 15px;
}

.yeuthich-info h3 {
    font-size: 17px;
    margin: 0 0 8px;
    color: #222;
}

.yeuthich-info p {
    color: #777;
    font-size: 14px;
    margin: 5px 0;
}

.yeuthich-price {
    color: #d62828;
    font-weight: bold;
    font-size: 18px;
    margin: 12px 0;
}

.yeuthich-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
}

.yeuthich-actions a,
.yeuthich-actions button {
    flex: 1;
    text-align: center;
    padding: 9px;
    border-radius: 7px;
    font-size: 13px;
    cursor: pointer;
    text-decoration: none;
}

.btn-xem {
    background: #0f766e;
    color: white;
    border: none;
}

.btn-xoa {
    background: #fff;
    color: #c2410c;
    border: 1px solid #c2410c;
}

.yeuthich-empty {
    text-align: center;
    background: #fff;
    padding: 55px 20px;
    border: 1px dashed #ddd;
    border-radius: 12px;
}

.yeuthich-empty p {
    color: #777;
    margin: 12px 0 20px;
}

.btn-muahang {
    display: inline-block;
    padding: 11px 22px;
    background: #0f766e;
    color: #fff;
    text-decoration: none;
    border-radius: 7px;
}

@media (max-width: 600px) {
    .yeuthich-page h2 {
        font-size: 22px;
    }

    .yeuthich-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .yeuthich-card img {
        height: 170px;
    }

    .yeuthich-actions {
        flex-direction: column;
    }
}
</style>

<div class="yeuthich-page">

    <!-- NOTE: FRONTEND - Tiêu đề trang yêu thích. -->
    <h2>Sản phẩm yêu thích</h2>

    <?php if ($m = flash_get('success')): ?><div style="padding:11px 14px;border-radius:8px;background:#dcfce7;color:#166534;margin-bottom:12px"><?= e($m) ?></div><?php endif; ?>
    <?php if (!empty($loi)): ?><div style="padding:11px 14px;border-radius:8px;background:#fee2e2;color:#991b1b;margin-bottom:12px"><?= e($loi) ?></div><?php endif; ?>
    <p class="yeuthich-desc">
        Những cuốn sách bạn đã lưu để xem lại sau.
    </p>

    <?php if (empty($dsYeuThich)): ?>

        <!-- NOTE: FRONTEND - Hiển thị khi người dùng chưa yêu thích sản phẩm nào. -->
        <div class="yeuthich-empty">
            <h3>♡ Chưa có sản phẩm yêu thích</h3>
            <p>
                Bạn chưa lưu sản phẩm nào vào danh sách yêu thích.
            </p>
            <a href="<?= e(BASE) ?>/public/tim_kiem.php" class="btn-muahang">
                Khám phá sách ngay
            </a>
        </div>

    <?php else: ?>

        <!-- NOTE: FRONTEND - Hiển thị danh sách do backend cung cấp. -->
        <div class="yeuthich-grid">

            <?php foreach ($dsYeuThich as $sp): ?>

                <div class="yeuthich-card">

                    <!-- NOTE: Backend cần cung cấp đường dẫn ảnh trong trường anh. -->
                    <img
                        src="<?= e(anh_bia_url($sp['anh'] ?? '', $sp['ten'] ?? 'Sách', $sp['san_pham_id'] ?? 1)) ?>"
                        alt="<?= e($sp['ten'] ?? 'Sản phẩm') ?>"
                    >

                    <div class="yeuthich-info">

                        <h3>
                            <?= e($sp['ten'] ?? 'Chưa có tên sản phẩm') ?>
                        </h3>

                        <p>
                            Tác giả:
                            <?= e($sp['tac_gia'] ?? 'Chưa cập nhật') ?>
                        </p>

                        <div class="yeuthich-price">
                            <?= tien($sp['gia_hien_thi'] ?? $sp['gia'] ?? 0) ?>
                        </div>

                        <div class="yeuthich-actions">

                            <!-- NOTE: FRONTEND - Liên kết xem chi tiết sản phẩm.
                                 Hưng cần xác nhận đường dẫn chi tiết sản phẩm. -->
                            <a
                                href="<?= e(BASE) ?>/public/san_pham.php?id=<?= (int) ($sp['san_pham_id'] ?? 0) ?>"
                                class="btn-xem"
                            >
                                Xem sách
                            </a>

                            <!-- NOTE: FRONTEND - Nút gửi yêu cầu bỏ yêu thích.
                                 Hưng xử lý POST, CSRF và xóa dữ liệu trong bảng yeu_thich. -->
                            <form method="post" action="">
                                <input
                                    type="hidden"
                                    name="san_pham_id"
                                    value="<?= (int) ($sp['san_pham_id'] ?? 0) ?>"
                                >
                                <input
                                    type="hidden"
                                    name="csrf"
                                    value="<?= e($_SESSION['csrf'] ?? '') ?>"
                                >
                                <button
                                    type="submit"
                                    name="xoa_yeu_thich"
                                    value="1"
                                    class="btn-xoa"
                                >
                                    Bỏ yêu thích
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?php
// NOTE: Nạp footer giao diện chung do Giao phụ trách.
require __DIR__ . '/../layout/footer.php';
?>
