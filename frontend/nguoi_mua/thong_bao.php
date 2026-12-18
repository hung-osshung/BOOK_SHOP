
<?php
// NOTE: Trang thông báo người mua - sử dụng layout chung BOOK SHOP.
require_once __DIR__ . '/../../backend/core/app.php';

// NOTE: Kiểm tra người dùng đã đăng nhập.
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

// NOTE: Lấy thông báo của tài khoản hiện tại.
// NOTE: Sử dụng bảng thong_bao đã được header.php sử dụng.
$dsThongBao = q(
    'SELECT *
     FROM thong_bao
     WHERE nguoi_dung_id = ?
     ORDER BY id DESC',
    [$u['id']]
)->fetchAll();

// NOTE: Đếm số thông báo chưa đọc.
$soChuaDoc = 0;

foreach ($dsThongBao as $tb) {
    if (isset($tb['da_doc']) && (int)$tb['da_doc'] === 0) {
        $soChuaDoc++;
    }
}

// NOTE: Tiêu đề trang.
$pageTitle = 'Thông báo của tôi - BOOK SHOP';

// NOTE: Gọi header chung, giữ nguyên giao diện website.
require __DIR__ . '/../layout/header.php';
?>

<!-- NOTE: Nội dung riêng của trang thông báo -->
<section class="notifications-page">

    <div class="section-head">
        <div>
            <h2>🔔 Thông báo của tôi</h2>
            <p>
                Bạn có
                <strong><?= $soChuaDoc ?></strong>
                thông báo chưa đọc
            </p>
        </div>
    </div>

    <?php if (empty($dsThongBao)): ?>

        <div class="notification-empty">
            <div class="notification-empty-icon">🔔</div>
            <h3>Chưa có thông báo</h3>
            <p>
                Các thông báo về đơn hàng, tài khoản
                và khuyến mãi sẽ xuất hiện tại đây.
            </p>

            <a href="<?= BASE ?>/index.php" class="btn-primary">
                ← Quay về trang chủ
            </a>
        </div>

    <?php else: ?>

        <div class="notification-list">

            <?php foreach ($dsThongBao as $tb): ?>

                <article class="notification-item
                    <?= (int)($tb['da_doc'] ?? 0) === 0 ? 'unread' : '' ?>">

                    <div class="notification-icon">🔔</div>

                    <div class="notification-content">

                        <h3>
                            <?= e($tb['tieu_de'] ?? 'Thông báo BOOK SHOP') ?>
                        </h3>

                        <p>
                            <?= e($tb['noi_dung'] ?? '') ?>
                        </p>

                        <small>
                            <?= e($tb['ngay_tao'] ?? '') ?>
                        </small>

                    </div>

                    <?php if ((int)($tb['da_doc'] ?? 0) === 0): ?>
                        <span class="notification-badge">Chưa đọc</span>
                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<style>
/* NOTE: Chỉ định dạng phần thông báo, không thay đổi header/footer chung. */

.notifications-page {
    max-width: 1200px;
    margin: 32px auto 55px;
    padding: 0 20px;
    min-height: 350px;
}

.notifications-page .section-head {
    margin-bottom: 24px;
}

.notifications-page .section-head p {
    color: #777;
    margin-top: 8px;
}

.notification-empty {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 14px;
    padding: 55px 20px;
    text-align: center;
}

.notification-empty-icon {
    font-size: 45px;
    margin-bottom: 15px;
}

.notification-empty h3 {
    margin-bottom: 10px;
}

.notification-empty p {
    color: #777;
    margin-bottom: 22px;
}

.notification-empty .btn-primary {
    display: inline-block;
    padding: 11px 20px;
    border-radius: 8px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    font-weight: 600;
}

.notification-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 20px;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
}

.notification-item.unread {
    background: #f5f8ff;
    border-color: #dbeafe;
}

.notification-icon {
    font-size: 23px;
}

.notification-content {
    flex: 1;
}

.notification-content h3 {
    font-size: 16px;
    margin: 0 0 8px;
}

.notification-content p {
    color: #555;
    margin: 0 0 8px;
}

.notification-content small {
    color: #999;
}

.notification-badge {
    font-size: 12px;
    color: #2563eb;
    background: #dbeafe;
    padding: 5px 9px;
    border-radius: 20px;
}
</style>

<?php
// NOTE: Gọi footer chung để giữ nguyên chân trang BOOK SHOP.
require __DIR__ . '/../layout/footer.php';
?>
