
<?php
require __DIR__ . '/../../backend/nguoi_ban/thong_ke.php';
require __DIR__ . '/../layout/header.php';

$summary = $summary ?: [
    'don_hang' => 0,
    'doanh_so' => 0,
    'phi_san' => 0,
    'doanh_thu' => 0
];

$tenTrangThai = [
    'cho_xac_nhan' => 'Chờ xác nhận',
    'dang_dong_goi' => 'Đang đóng gói',
    'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao',
    'hoan_thanh' => 'Hoàn thành',
    'da_huy' => 'Đã hủy',
    'tra_hang' => 'Trả hàng'
];

$maxDoanhThu = 0;
foreach ($daily as $item) {
    $maxDoanhThu = max($maxDoanhThu, (float)$item['doanh_thu']);
}

$tongSanPham = 0;
foreach ($best as $item) {
    $tongSanPham += (int)$item['so_luong'];
}
?>

<style>
.tk-page {
    max-width: 1200px;
    margin: 25px auto;
    padding: 0 18px;
    color: #263445;
}
.tk-heading {
    margin-bottom: 22px;
}
.tk-heading h2 {
    margin: 0 0 7px;
    font-size: 25px;
}
.tk-heading p {
    color: #718096;
    margin: 0;
}
.tk-filter {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 12px;
    padding: 18px;
    margin-bottom: 22px;
    background: #fff;
    border: 1px solid #e5eaf0;
    border-radius: 12px;
}
.tk-filter label {
    display: flex;
    flex-direction: column;
    gap: 7px;
    font-size: 13px;
    font-weight: 600;
}
.tk-filter input {
    padding: 10px 12px;
    border: 1px solid #d8dee8;
    border-radius: 7px;
    font: inherit;
}
.tk-btn {
    padding: 10px 18px;
    border: 0;
    border-radius: 7px;
    background: #0f766e;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
}
.tk-btn:hover {
    background: #0f766e;
}
.tk-reset {
    padding: 10px 14px;
    color: #57534e;
    text-decoration: none;
    border: 1px solid #d8dee8;
    border-radius: 7px;
}
.tk-cards {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}
.tk-card {
    padding: 20px;
    background: #fff;
    border: 1px solid #e5eaf0;
    border-radius: 12px;
}
.tk-card .tk-label {
    color: #718096;
    font-size: 14px;
    margin-bottom: 12px;
}
.tk-card .tk-value {
    font-size: 23px;
    font-weight: 700;
    overflow-wrap: anywhere;
}
.tk-card .tk-note {
    color: #8c8277;
    font-size: 12px;
    margin-top: 8px;
}
.tk-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 18px;
    margin-bottom: 20px;
}
.tk-panel {
    background: #fff;
    border: 1px solid #e5eaf0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    min-width: 0;
}
.tk-panel h3 {
    margin: 0 0 18px;
    font-size: 17px;
}
.tk-chart {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.tk-chart-row {
    display: grid;
    grid-template-columns: 95px minmax(50px, 1fr) 125px;
    align-items: center;
    gap: 10px;
    font-size: 13px;
}
.tk-bar-bg {
    height: 13px;
    background: #edf2f7;
    border-radius: 20px;
    overflow: hidden;
}
.tk-bar {
    height: 100%;
    min-width: 2px;
    background: #3b82f6;
    border-radius: 20px;
}
.tk-chart-value {
    text-align: right;
    font-weight: 600;
    overflow-wrap: anywhere;
}
.tk-status-list {
    display: flex;
    flex-direction: column;
    gap: 13px;
}
.tk-status-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 11px;
    border-bottom: 1px solid #edf0f4;
    font-size: 14px;
}
.tk-status-row:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}
.tk-status-count {
    font-weight: 700;
}
.tk-table-wrap {
    overflow-x: auto;
}
.tk-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}
.tk-table th,
.tk-table td {
    padding: 13px 12px;
    text-align: left;
    border-bottom: 1px solid #edf0f4;
    font-size: 14px;
}
.tk-table th {
    color: #57534e;
    background: #faf8f4;
    font-weight: 600;
}
.tk-table td:last-child,
.tk-table th:last-child {
    text-align: right;
}
.tk-empty {
    padding: 25px 10px;
    text-align: center;
    color: #8c8277;
}
.tk-total {
    margin-top: 15px;
    color: #57534e;
    font-size: 13px;
}
@media (max-width: 900px) {
    .tk-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .tk-grid {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 520px) {
    .tk-cards {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }
    .tk-card {
        padding: 14px;
    }
    .tk-card .tk-value {
        font-size: 18px;
    }
    .tk-chart-row {
        grid-template-columns: 75px minmax(40px, 1fr) 90px;
        gap: 7px;
        font-size: 11px;
    }
}
</style>

<div class="tk-page">

    <div class="tk-heading">
        <h2>Thống kê kinh doanh</h2>
        <p>Theo dõi doanh thu, đơn hàng và hiệu quả bán sách của cửa hàng.</p>
    </div>

    <!-- Bộ lọc thời gian -->
    <form method="get" class="tk-filter">
        <label>
            Từ ngày
            <input type="date" name="tu_ngay"
                   value="<?= e($from) ?>" required>
        </label>

        <label>
            Đến ngày
            <input type="date" name="den_ngay"
                   value="<?= e($to) ?>" required>
        </label>

        <button type="submit" class="tk-btn">Lọc dữ liệu</button>

        <a href="<?= BASE ?>/nguoi_ban/thong_ke.php"
           class="tk-reset">Tháng hiện tại</a>
    </form>

    <!-- Các chỉ số tổng quan -->
    <div class="tk-cards">

        <div class="tk-card">
            <div class="tk-label">Doanh thu thực nhận</div>
            <div class="tk-value">
                <?= tien($summary['doanh_thu']) ?>
            </div>
            <div class="tk-note">Sau khi trừ phí sàn</div>
        </div>

        <div class="tk-card">
            <div class="tk-label">Tổng doanh số</div>
            <div class="tk-value">
                <?= tien($summary['doanh_so']) ?>
            </div>
            <div class="tk-note">Tổng giá trị đơn hoàn thành</div>
        </div>

        <div class="tk-card">
            <div class="tk-label">Phí sàn</div>
            <div class="tk-value">
                <?= tien($summary['phi_san']) ?>
            </div>
            <div class="tk-note">Phí sàn của đơn hoàn thành</div>
        </div>

        <div class="tk-card">
            <div class="tk-label">Đơn hàng hoàn thành</div>
            <div class="tk-value">
                <?= number_format((int)$summary['don_hang']) ?>
            </div>
            <div class="tk-note">Trong khoảng thời gian đã chọn</div>
        </div>

    </div>

    <div class="tk-grid">

        <!-- Biểu đồ doanh thu -->
        <section class="tk-panel">
            <h3>Doanh thu theo ngày</h3>

            <?php if (!$daily): ?>
                <div class="tk-empty">Chưa có dữ liệu doanh thu trong khoảng thời gian này.</div>
            <?php else: ?>
                <div class="tk-chart">
                    <?php foreach ($daily as $item): ?>
                        <?php
                        $phanTram = $maxDoanhThu > 0
                            ? ((float)$item['doanh_thu'] / $maxDoanhThu) * 100
                            : 0;
                        ?>
                        <div class="tk-chart-row">
                            <div>
                                <?= date('d/m', strtotime($item['ngay'])) ?>
                            </div>

                            <div class="tk-bar-bg">
                                <div class="tk-bar"
                                     style="width: <?= $phanTram ?>%">
                                </div>
                            </div>

                            <div class="tk-chart-value">
                                <?= tien($item['doanh_thu']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Đơn hàng theo trạng thái -->
        <section class="tk-panel">
            <h3>Đơn hàng theo trạng thái</h3>

            <?php if (!$byStatus): ?>
                <div class="tk-empty">Chưa có đơn hàng trong khoảng thời gian này.</div>
            <?php else: ?>
                <div class="tk-status-list">
                    <?php foreach ($byStatus as $item): ?>
                        <div class="tk-status-row">
                            <span>
                                <?= e($tenTrangThai[$item['trang_thai']] ?? $item['trang_thai']) ?>
                            </span>
                            <span class="tk-status-count">
                                <?= number_format((int)$item['so_luong']) ?> đơn
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

    </div>

    <!-- Sản phẩm bán chạy -->
    <section class="tk-panel">
        <h3>Top 10 sản phẩm bán chạy</h3>

        <div class="tk-table-wrap">
            <table class="tk-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng đã bán</th>
                        <th>Doanh số</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!$best): ?>
                        <tr>
                            <td colspan="4" class="tk-empty">
                                Chưa có sản phẩm bán chạy trong khoảng thời gian này.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($best as $i => $item): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= e($item['ten']) ?></td>
                                <td><?= number_format((int)$item['so_luong']) ?></td>
                                <td><?= tien($item['doanh_so']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="tk-total">
            Tổng số lượng sản phẩm bán được trong Top 10:
            <strong><?= number_format($tongSanPham) ?></strong>
        </div>
    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
