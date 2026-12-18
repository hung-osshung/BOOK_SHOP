
<?php
require __DIR__ . '/../../backend/nguoi_ban/ton_kho.php';

$pageTitle = 'Quản lý tồn kho — BOOK SHOP';

require __DIR__ . '/../layout/header.php';

function nhan_ton_kho($tonKho, $nguong) {
    $tonKho = (int)($tonKho ?? 0);
    $nguong = (int)$nguong;

    if ($tonKho <= 0) {
        return '<span class="tk-badge tk-out">Hết hàng</span>';
    }

    if ($tonKho <= $nguong) {
        return '<span class="tk-badge tk-low">Sắp hết</span>';
    }

    return '<span class="tk-badge tk-ok">Còn hàng</span>';
}
?>

<style>
.tonkho-wrap {
    max-width: 1200px;
    margin: 28px auto;
    padding: 0 18px 40px;
    color: #1f2937;
}

.tk-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.tk-heading h1 {
    font-size: 27px;
    margin: 0 0 7px;
}

.tk-muted {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

.tk-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin: 20px 0;
}

.tk-stat {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    padding: 17px;
}

.tk-stat small {
    display: block;
    color: #64748b;
    margin-bottom: 8px;
}

.tk-stat strong {
    font-size: 25px;
}

.tk-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    padding: 18px;
    margin-top: 18px;
}

.tk-card h2 {
    font-size: 19px;
    margin: 0 0 15px;
}

.tk-filter {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.tk-filter input,
.tk-filter select,
.tk-edit input {
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 9px 11px;
    font: inherit;
    min-width: 0;
}

.tk-filter input {
    flex: 1;
    min-width: 190px;
}

.tk-btn {
    display: inline-block;
    border: 0;
    border-radius: 8px;
    padding: 9px 13px;
    background: #0f766e;
    color: #fff;
    text-decoration: none;
    cursor: pointer;
    font: inherit;
}

.tk-btn:hover {
    background: #115e59;
}

.tk-btn-light {
    background: #f1f5f9;
    color: #334155;
}

.tk-table-wrap {
    overflow-x: auto;
}

.tk-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.tk-table th,
.tk-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #e5e7eb;
    text-align: left;
    vertical-align: middle;
}

.tk-table th {
    font-size: 13px;
    color: #64748b;
    background: #f8fafc;
    white-space: nowrap;
}

.tk-product {
    font-weight: 650;
}

.tk-sub {
    font-size: 12px;
    color: #64748b;
    margin-top: 4px;
}

.tk-badge {
    display: inline-block;
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 650;
    white-space: nowrap;
}

.tk-out {
    background: #fee2e2;
    color: #991b1b;
}

.tk-low {
    background: #fef3c7;
    color: #92400e;
}

.tk-ok {
    background: #dcfce7;
    color: #166534;
}

.tk-edit {
    display: flex;
    gap: 7px;
    align-items: center;
    flex-wrap: wrap;
    min-width: 240px;
}

.tk-edit input[type=number] {
    width: 88px;
}

.tk-edit input[name=ly_do] {
    width: 150px;
}

.tk-empty {
    text-align: center;
    color: #64748b;
    padding: 28px 10px;
}

.tk-positive {
    color: #15803d;
    font-weight: 700;
}

.tk-negative {
    color: #b91c1c;
    font-weight: 700;
}

.tk-help {
    font-size: 13px;
    color: #64748b;
    margin: 12px 0 0;
    line-height: 1.6;
}

@media(max-width:760px) {
    .tk-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .tk-heading h1 {
        font-size: 23px;
    }

    .tk-card {
        padding: 13px;
    }
}
</style>

<div class="tonkho-wrap">

    <div class="tk-heading">
        <div>
            <h1>📦 Quản lý tồn kho</h1>

            <p class="tk-muted">
                Theo dõi số lượng sách bản in,
                cập nhật tồn kho và xem lịch sử điều chỉnh.
            </p>
        </div>
    </div>

    <!-- THỐNG KÊ -->
    <section class="tk-stats">

        <div class="tk-stat">
            <small>Tổng phiên bản bản in</small>
            <strong>
                <?= number_format((int)$thongKe['tong_phien_ban']) ?>
            </strong>
        </div>

        <div class="tk-stat">
            <small>Tổng số lượng tồn</small>
            <strong>
                <?= number_format((int)$thongKe['tong_so_luong']) ?>
            </strong>
        </div>

        <div class="tk-stat">
            <small>Sắp hết hàng</small>
            <strong>
                <?= number_format((int)$thongKe['sap_het']) ?>
            </strong>
        </div>

        <div class="tk-stat">
            <small>Đã hết hàng</small>
            <strong>
                <?= number_format((int)$thongKe['het_hang']) ?>
            </strong>
        </div>

    </section>

    <!-- DANH SÁCH TỒN KHO -->
    <section class="tk-card">

        <h2>Danh sách tồn kho</h2>

        <form class="tk-filter" method="get">

            <input
                type="search"
                name="tu_khoa"
                value="<?= e($tuKhoa) ?>"
                placeholder="Tìm theo tên sách hoặc tác giả..."
            >

            <select name="tinh_trang">

                <option value="tat_ca"
                    <?= $tinhTrang === 'tat_ca' ? 'selected' : '' ?>>
                    Tất cả trạng thái
                </option>

                <option value="het_hang"
                    <?= $tinhTrang === 'het_hang' ? 'selected' : '' ?>>
                    Hết hàng
                </option>

                <option value="sap_het"
                    <?= $tinhTrang === 'sap_het' ? 'selected' : '' ?>>
                    Sắp hết hàng
                </option>

                <option value="con_hang"
                    <?= $tinhTrang === 'con_hang' ? 'selected' : '' ?>>
                    Còn hàng
                </option>

            </select>

            <button class="tk-btn" type="submit">
                Lọc
            </button>

            <a
                class="tk-btn tk-btn-light"
                href="<?= BASE ?>/nguoi_ban/ton_kho.php"
            >
                Xóa lọc
            </a>

        </form>

        <div class="tk-table-wrap">

            <table class="tk-table">

                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Phiên bản</th>
                        <th>Giá bán</th>
                        <th>Tồn hiện tại</th>
                        <th>Ngưỡng cảnh báo</th>
                        <th>Trạng thái</th>
                        <th>Cập nhật tồn kho</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!$dsTonKho): ?>

                    <tr>
                        <td colspan="7" class="tk-empty">

                            Chưa có phiên bản sách bản in nào để quản lý tồn kho.

                            <div class="tk-help">
                                Sách điện tử không quản lý số lượng tồn.
                                Hãy tạo sản phẩm bản in trong mục Quản lý sản phẩm.
                            </div>

                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($dsTonKho as $sp): ?>

                        <tr>

                            <td>

                                <div class="tk-product">
                                    <?= e($sp['ten']) ?>
                                </div>

                                <div class="tk-sub">
                                    <?= e(
                                        $sp['tac_gia']
                                        ?: 'Chưa cập nhật tác giả'
                                    ) ?>

                                    <?= $sp['ten_danh_muc']
                                        ? ' · ' . e($sp['ten_danh_muc'])
                                        : '' ?>
                                </div>

                                <div class="tk-sub">
                                    Mã phiên bản:
                                    #<?= (int)$sp['phien_ban_id'] ?>
                                </div>

                            </td>

                            <td>
                                <?= $sp['tinh_trang'] === 'cu'
                                    ? 'Sách cũ'
                                    : 'Sách mới' ?>
                            </td>

                            <td>
                                <?= tien($sp['gia']) ?>
                            </td>

                            <td>
                                <strong>
                                    <?= number_format(
                                        (int)($sp['ton_kho'] ?? 0)
                                    ) ?>
                                </strong>
                            </td>

                            <td>
                                <?= number_format(
                                    (int)$sp['nguong_canh_bao']
                                ) ?>
                            </td>

                            <td>
                                <?= nhan_ton_kho(
                                    $sp['ton_kho'],
                                    $sp['nguong_canh_bao']
                                ) ?>
                            </td>

                            <td>

                                <form class="tk-edit" method="post">

                                    <?= csrf() ?>

                                    <input
                                        type="hidden"
                                        name="hanh_dong"
                                        value="cap_nhat_ton_kho"
                                    >

                                    <input
                                        type="hidden"
                                        name="phien_ban_id"
                                        value="<?= (int)$sp['phien_ban_id'] ?>"
                                    >

                                    <input
                                        type="number"
                                        name="ton_kho"
                                        min="0"
                                        step="1"
                                        required
                                        value="<?= (int)($sp['ton_kho'] ?? 0) ?>"
                                        aria-label="Số lượng tồn"
                                    >

                                    <input
                                        type="number"
                                        name="nguong_canh_bao"
                                        min="0"
                                        step="1"
                                        required
                                        value="<?= (int)$sp['nguong_canh_bao'] ?>"
                                        aria-label="Ngưỡng cảnh báo"
                                    >

                                    <input
                                        type="text"
                                        name="ly_do"
                                        maxlength="255"
                                        placeholder="Lý do (nếu có)"
                                        aria-label="Lý do điều chỉnh"
                                    >

                                    <button class="tk-btn" type="submit">
                                        Lưu
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="tk-help">
            Nhập số lượng tồn mới và ngưỡng cảnh báo rồi nhấn Lưu.
            Khi số lượng thay đổi, hệ thống tự ghi nhận mức chênh lệch
            vào lịch sử tồn kho.
        </p>

    </section>

    <!-- LỊCH SỬ TỒN KHO -->
    <section class="tk-card">

        <h2>🕘 Lịch sử điều chỉnh tồn kho gần đây</h2>

        <div class="tk-table-wrap">

            <table class="tk-table" style="min-width:650px">

                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Sản phẩm</th>
                        <th>Phiên bản</th>
                        <th>Thay đổi</th>
                        <th>Lý do</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!$lichSu): ?>

                    <tr>
                        <td colspan="5" class="tk-empty">
                            Chưa có lịch sử điều chỉnh tồn kho.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($lichSu as $ls): ?>

                        <tr>

                            <td>
                                <?= e(
                                    date(
                                        'd/m/Y H:i',
                                        strtotime($ls['ngay_tao'])
                                    )
                                ) ?>
                            </td>

                            <td>
                                <?= e($ls['ten']) ?>
                            </td>

                            <td>
                                <?= $ls['tinh_trang'] === 'cu'
                                    ? 'Sách cũ'
                                    : 'Sách mới' ?>

                                · #<?= (int)$ls['phien_ban_id'] ?>
                            </td>

                            <td>

                                <?php if (
                                    (int)$ls['so_luong_thay_doi'] > 0
                                ): ?>

                                    <span class="tk-positive">
                                        +<?= number_format(
                                            (int)$ls['so_luong_thay_doi']
                                        ) ?>
                                    </span>

                                <?php else: ?>

                                    <span class="tk-negative">
                                        <?= number_format(
                                            (int)$ls['so_luong_thay_doi']
                                        ) ?>
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= e($ls['ly_do']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="tk-help">
            Trang hiển thị tối đa 30 lần điều chỉnh mới nhất của shop.
        </p>

    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
