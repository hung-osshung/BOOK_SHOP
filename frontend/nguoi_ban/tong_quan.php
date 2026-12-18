<?php
require __DIR__ . '/../../backend/nguoi_ban/tong_quan.php';

$pageTitle = 'Tổng quan Shop — BOOK SHOP';
require __DIR__ . '/../layout/header.php';
?>

<div class="shop-dashboard">
    <div class="shop-dash-head">
        <div>
            <span class="section-kicker">Kênh người bán</span>
            <h1 class="page-title" style="margin:0"><?= e($shop['ten_shop']) ?></h1>
        </div>
        <a class="btn btn-primary btn-sm" href="<?= BASE ?>/nguoi_ban/san_pham.php">+ Quản lý sản phẩm</a>
    </div>

    <!-- 4 ô thống kê đều có thể nhấn được -->
    <div class="dashboard-cards">
        <a class="dashboard-card is-clickable" href="<?= BASE ?>/nguoi_ban/san_pham.php">
            <h3>Sản phẩm đang bán</h3>
            <p><?= (int)$tong_san_pham ?></p>
            <span class="dash-card-link">Xem danh sách →</span>
        </a>

        <a class="dashboard-card is-clickable" href="<?= BASE ?>/nguoi_ban/don_hang.php">
            <h3>Đơn chờ xác nhận</h3>
            <p><?= (int)$don_cho_xac_nhan ?></p>
            <span class="dash-card-link">Xử lý ngay →</span>
        </a>

        <a class="dashboard-card is-clickable is-accent" href="<?= BASE ?>/nguoi_ban/tai_chinh.php">
            <h3>Doanh thu</h3>
            <p><?= tien($doanh_thu) ?></p>
            <span class="dash-card-link">Xem tài chính →</span>
        </a>

        <a class="dashboard-card is-clickable <?= $sap_het_hang > 0 ? 'is-warn' : '' ?>" href="<?= BASE ?>/nguoi_ban/ton_kho.php">
            <h3>Sắp hết hàng</h3>
            <p><?= (int)$sap_het_hang ?></p>
            <span class="dash-card-link">Kiểm tra kho →</span>
        </a>
    </div>

    <div class="shop-panel">
        <div class="section-head" style="margin-bottom:14px">
            <div>
                <span class="section-kicker">Hoạt động gần đây</span>
                <h2 style="font-size:1.25rem">Đơn hàng mới nhất</h2>
            </div>
            <a href="<?= BASE ?>/nguoi_ban/don_hang.php">Tất cả đơn hàng →</a>
        </div>

        <div class="shop-table-wrap">
            <table class="shop-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Người nhận</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($don_hang_moi)): ?>
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--text-muted);padding:28px">Chưa có đơn hàng nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($don_hang_moi as $don): ?>
                            <tr onclick="location.href='<?= BASE ?>/nguoi_ban/don_hang.php'" style="cursor:pointer">
                                <td><strong>#<?= (int)$don['id'] ?></strong></td>
                                <td><?= e($don['nguoi_nhan']) ?></td>
                                <td style="color:var(--accent);font-weight:700"><?= tien($don['tong_tien']) ?></td>
                                <td><span class="badge"><?= e($don['trang_thai']) ?></span></td>
                                <td style="color:var(--text-muted)"><?= e($don['ngay_tao']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
