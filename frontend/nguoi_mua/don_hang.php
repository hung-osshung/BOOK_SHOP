
<?php
// NOTE: FRONTEND - Trang danh sách đơn hàng của người mua.
require __DIR__ . '/../../backend/nguoi_mua/don_hang.php';

// NOTE: Nạp header giao diện chung.
require __DIR__ . '/../layout/header.php';

// NOTE: Khởi tạo giá trị mặc định.
$ds = $ds ?? [];
$tuKhoa = $tuKhoa ?? '';
$trangThai = $trangThai ?? '';
$tongTrang = $tongTrang ?? 1;
$trang = $trang ?? 1;

// NOTE: Chuyển mã trạng thái thành tiếng Việt.
$tenTrangThai = [
    'cho_xac_nhan' => 'Chờ xác nhận',
    'dang_dong_goi' => 'Đang đóng gói',
    'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao',
    'hoan_thanh' => 'Hoàn thành',
    'da_huy' => 'Đã hủy',
    'tra_hang' => 'Trả hàng'
];

// NOTE: Chuyển mã phương thức thanh toán thành tiếng Việt.
$tenPhuongThuc = [
    'cod' => 'Thanh toán khi nhận hàng',
    'truc_tuyen' => 'Thanh toán trực tuyến'
];
?>

<style>
.orders-container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 20px;
}

.orders-title {
    font-size: 26px;
    color: #333;
    margin-bottom: 20px;
}

.orders-filter {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.orders-filter input,
.orders-filter select {
    padding: 11px 13px;
    border: 1px solid #ddd;
    border-radius: 7px;
    font-size: 14px;
}

.orders-filter input {
    flex: 1;
    min-width: 200px;
}

.orders-filter button {
    padding: 11px 20px;
    border: none;
    border-radius: 7px;
    background: #2878d0;
    color: white;
    cursor: pointer;
}

.orders-table-wrap {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

.orders-table th,
.orders-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.orders-table th {
    background: #f5f7fa;
    color: #444;
}

.order-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    background: #edf3ff;
    color: #2865ad;
    font-size: 13px;
    white-space: nowrap;
}

.empty-orders {
    padding: 35px;
    text-align: center;
    color: #777;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.pagination a,
.pagination span {
    padding: 8px 13px;
    border: 1px solid #ddd;
    border-radius: 6px;
    text-decoration: none;
    color: #333;
}

.pagination .active {
    background: #2878d0;
    color: white;
    border-color: #2878d0;
}

.order-total {
    font-weight: bold;
    color: #d43838;
    white-space: nowrap;
}

.order-date {
    white-space: nowrap;
    color: #666;
}

/* NOTE: Nút xem chi tiết đơn hàng. */
.btn-order-detail {
    display: inline-block;
    padding: 8px 12px;
    background: #2878d0;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
    white-space: nowrap;
}

.btn-order-detail:hover {
    background: #1d5fae;
}
</style>

<div class="orders-container">

    <h2 class="orders-title">Đơn hàng của tôi</h2>

    <!-- NOTE: Form tìm kiếm và lọc đơn hàng. -->
    <form method="get" class="orders-filter">

        <input
            type="text"
            name="tu_khoa"
            placeholder="Tìm người nhận, số điện thoại hoặc địa chỉ..."
            value="<?= e($tuKhoa) ?>"
        >

        <select name="trang_thai">
            <option value="">Tất cả trạng thái</option>

            <?php foreach ($tenTrangThai as $ma => $ten): ?>
                <option
                    value="<?= e($ma) ?>"
                    <?= $trangThai === $ma ? 'selected' : '' ?>
                >
                    <?= e($ten) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Tìm kiếm</button>
    </form>

    <div class="orders-table-wrap">

        <?php if (!empty($ds)): ?>

            <table class="orders-table">

                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Người nhận</th>
                        <th>Số điện thoại</th>
                        <th>Thanh toán</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($ds as $d): ?>

                        <?php
                        // NOTE: Lấy dữ liệu đơn hàng an toàn.
                        $id = (int) ($d['id'] ?? 0);
                        $ngayDat = $d['ngay_dat'] ?? $d['ngay_tao'] ?? '';
                        $nguoiNhan = $d['nguoi_nhan'] ?? '';
                        $soDienThoai = $d['so_dien_thoai'] ?? '';
                        $phuongThuc = $d['phuong_thuc'] ?? '';
                        $tongTien = $d['tong_tien'] ?? 0;
                        $trangThaiDon = $d['trang_thai'] ?? '';

                        // NOTE: Định dạng ngày đặt.
                        $ngayHienThi = '—';

                        if ($ngayDat !== '') {
                            $timestamp = strtotime($ngayDat);

                            if ($timestamp !== false) {
                                $ngayHienThi = date('d/m/Y H:i', $timestamp);
                            }
                        }

                        // NOTE: Hiển thị phương thức thanh toán.
                        $phuongThucHienThi = $tenPhuongThuc[$phuongThuc]
                            ?? ($phuongThuc !== '' ? $phuongThuc : 'Chưa xác định');

                        // NOTE: Hiển thị trạng thái.
                        $trangThaiHienThi = $tenTrangThai[$trangThaiDon]
                            ?? ($trangThaiDon !== '' ? $trangThaiDon : 'Chưa xác định');
                        ?>

                        <tr>
                            <td>#<?= $id ?></td>

                            <td class="order-date">
                                <?= e($ngayHienThi) ?>
                            </td>

                            <td><?= e($nguoiNhan) ?></td>

                            <td><?= e($soDienThoai) ?></td>

                            <td><?= e($phuongThucHienThi) ?></td>

                            <td class="order-total">
                                <?= tien($tongTien) ?>
                            </td>

                            <td>
                                <span class="order-status">
                                    <?= e($trangThaiHienThi) ?>
                                </span>
                            </td>

                            <!-- NOTE: Mở trang chi tiết theo ID đơn hàng. -->
                            <td>
                                <?php if ($id > 0): ?>
                                    <a
                                        class="btn-order-detail"
                                        href="<?= e(BASE) ?>/nguoi_mua/chi_tiet_don_hang.php?id=<?= $id ?>"
                                    >
                                        Xem chi tiết
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        <?php else: ?>

            <div class="empty-orders">
                Bạn chưa có đơn hàng nào phù hợp.
            </div>

        <?php endif; ?>

    </div>

    <!-- NOTE: Phân trang. -->
    <?php if ($tongTrang > 1): ?>

        <div class="pagination">

            <?php for ($i = 1; $i <= $tongTrang; $i++): ?>

                <?php
                $query = http_build_query([
                    'trang' => $i,
                    'tu_khoa' => $tuKhoa,
                    'trang_thai' => $trangThai
                ]);
                ?>

                <a
                    href="?<?= e($query) ?>"
                    class="<?= (int) $i === (int) $trang ? 'active' : '' ?>"
                >
                    <?= (int) $i ?>
                </a>

            <?php endfor; ?>

        </div>

    <?php endif; ?>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
