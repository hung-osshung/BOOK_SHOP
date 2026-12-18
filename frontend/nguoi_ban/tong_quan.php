
<?php
require __DIR__ . '/../../backend/nguoi_ban/tong_quan.php';

$pageTitle = 'Tổng quan Shop';
require __DIR__ . '/../layout/header.php';
?>

<div class="shop-dashboard">
    <h2>Tổng quan Shop</h2>

    <p>
        Xin chào,
        <strong><?= e($shop['ten_shop']) ?></strong>
    </p>

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Sản phẩm đang bán</h3>
            <p><?= $tong_san_pham ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Đơn chờ xác nhận</h3>
            <p><?= $don_cho_xac_nhan ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Doanh thu</h3>
            <p><?= tien($doanh_thu) ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Sắp hết hàng</h3>
            <p><?= $sap_het_hang ?></p>
        </div>

    </div>

    <h3>Đơn hàng mới nhất</h3>

    <table border="1" cellpadding="10" cellspacing="0">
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
                    <td colspan="5">Chưa có đơn hàng nào.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($don_hang_moi as $don): ?>
                    <tr>
                        <td>#<?= (int)$don['id'] ?></td>
                        <td><?= e($don['nguoi_nhan']) ?></td>
                        <td><?= tien($don['tong_tien']) ?></td>
                        <td><?= e($don['trang_thai']) ?></td>
                        <td><?= e($don['ngay_tao']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
