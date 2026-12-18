<?php
require_once __DIR__ . '/../../backend/admin/thong_ke.php';
require __DIR__ . '/../layout/header_admin.php';

$tenVaiTro = [
    'admin' => 'Quản trị viên',
    'nguoi_mua' => 'Người mua',
    'nguoi_ban' => 'Người bán'
];

$tenTrangThai = [
    'cho_duyet' => 'Chờ duyệt',
    'dang_ban' => 'Đang bán',
    'tu_choi' => 'Từ chối',
    'an' => 'Đã ẩn',
    'da_xoa' => 'Đã xóa'
];

$cards = [
    [
        'ten' => 'Người dùng',
        'gia_tri' => $tongQuan['nguoi_dung'],
        'icon' => '♙',
        'mo_ta' => 'Tổng tài khoản hệ thống'
    ],
    [
        'ten' => 'Sản phẩm',
        'gia_tri' => $tongQuan['san_pham'],
        'icon' => '▤',
        'mo_ta' => 'Tổng sản phẩm trên sàn'
    ],
    [
        'ten' => 'Cửa hàng',
        'gia_tri' => $tongQuan['cua_hang'],
        'icon' => '▣',
        'mo_ta' => 'Tổng cửa hàng đăng ký'
    ],
    [
        'ten' => 'Danh mục',
        'gia_tri' => $tongQuan['danh_muc'],
        'icon' => '▦',
        'mo_ta' => 'Danh mục sản phẩm'
    ],
    [
        'ten' => 'Đánh giá',
        'gia_tri' => $tongQuan['danh_gia'],
        'icon' => '★',
        'mo_ta' => 'Tổng lượt đánh giá'
    ]
];
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN STATISTICS
========================================================= */
.bs-statistics-page {
    max-width: 1300px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-statistics-page * {
    box-sizing: border-box;
}

.bs-statistics-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 25px;
}

.bs-statistics-heading h2 {
    margin: 0 0 7px;
    color: #1c1917;
    font-size: 25px;
    font-weight: 750;
}

.bs-statistics-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
}

.bs-statistics-tag {
    padding: 8px 13px;
    border: 1px solid #a7f3d0;
    border-radius: 30px;
    background: #ecfdf5;
    color: #047857;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-statistics-overview {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.bs-statistics-card {
    position: relative;
    min-width: 0;
    overflow: hidden;
    padding: 18px;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
    transition: .2s;
}

.bs-statistics-card:hover {
    border-color: #cbd5d1;
    transform: translateY(-2px);
}

.bs-statistics-card-label {
    display: block;
    padding-right: 30px;
    color: #78716c;
    font-size: 12px;
    font-weight: 650;
}

.bs-statistics-card-value {
    display: block;
    margin-top: 13px;
    color: #1c1917;
    font-size: 27px;
    font-weight: 750;
}

.bs-statistics-card-note {
    display: block;
    margin-top: 7px;
    color: #a8a29e;
    font-size: 11px;
}

.bs-statistics-card-icon {
    position: absolute;
    top: 15px;
    right: 15px;
    display: flex;
    width: 34px;
    height: 34px;
    justify-content: center;
    align-items: center;
    border-radius: 10px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 17px;
}

.bs-statistics-card:nth-child(2) .bs-statistics-card-icon {
    background: #e3f1ee;
    color: #0f766e;
}

.bs-statistics-card:nth-child(3) .bs-statistics-card-icon {
    background: #ecfdf5;
    color: #047857;
}

.bs-statistics-card:nth-child(4) .bs-statistics-card-icon {
    background: #f5f3ff;
    color: #6d28d9;
}

.bs-statistics-card:nth-child(5) .bs-statistics-card-icon {
    background: #fffbeb;
    color: #a16207;
}

.bs-statistics-section-heading {
    margin: 0 0 16px;
    color: #292524;
    font-size: 17px;
    font-weight: 750;
}

.bs-statistics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.bs-statistics-panel {
    min-width: 0;
    padding: 20px;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-statistics-panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 17px;
}

.bs-statistics-panel-header h3 {
    margin: 0;
    color: #292524;
    font-size: 14px;
    font-weight: 750;
}

.bs-statistics-panel-icon {
    display: flex;
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    justify-content: center;
    align-items: center;
    border-radius: 9px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 16px;
}

.bs-statistics-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #ece6d9ae6;
    border-radius: 8px;
}

.bs-statistics-table {
    width: 100%;
    min-width: 280px;
    margin: 0;
    border-collapse: collapse;
}

.bs-statistics-table th {
    padding: 12px;
    border-bottom: 1px solid #e7e5e4;
    background: #fafaf9;
    color: #57534e;
    font-size: 11px;
    font-weight: 750;
    text-align: left;
}

.bs-statistics-table td {
    padding: 12px;
    border-bottom: 1px solid #f0eeeb;
    color: #57534e;
    font-size: 12px;
    vertical-align: middle;
}

.bs-statistics-table tbody tr:last-child td {
    border-bottom: none;
}

.bs-statistics-table tbody tr:hover {
    background: #fcfbf9;
}

.bs-statistics-number {
    color: #0f766e !important;
    font-weight: 750;
    text-align: right;
    white-space: nowrap;
}

.bs-statistics-role {
    display: inline-flex;
    padding: 5px 9px;
    border-radius: 30px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 11px;
    font-weight: 700;
}

.bs-statistics-status {
    display: inline-flex;
    padding: 5px 9px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}

.bs-statistics-status-pending {
    background: #fffbeb;
    color: #a16207;
}

.bs-statistics-status-active {
    background: #ecfdf5;
    color: #047857;
}

.bs-statistics-status-rejected {
    background: #fef2f2;
    color: #b91c1c;
}

.bs-statistics-status-hidden {
    background: #efe9dc;
    color: #57534e;
}

.bs-statistics-status-deleted {
    background: #efe9dc;
    color: #57534e;
}

.bs-statistics-stars {
    color: #d97706;
    font-weight: 750;
    white-space: nowrap;
}

.bs-statistics-month {
    color: #292524;
    font-weight: 650;
}

.bs-statistics-empty {
    padding: 22px 12px !important;
    color: #a8a29e !important;
    text-align: center !important;
}

.bs-statistics-footer {
    margin-top: 22px;
    padding: 14px 16px;
    border: 1px solid #e7e5e4;
    border-radius: 9px;
    background: #fafaf9;
    color: #78716c;
    font-size: 12px;
    line-height: 1.6;
}

@media (max-width: 1100px) {
    .bs-statistics-overview {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 800px) {
    .bs-statistics-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .bs-statistics-page {
        padding: 0 12px 25px;
    }

    .bs-statistics-heading {
        flex-direction: column;
    }

    .bs-statistics-overview {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .bs-statistics-card {
        padding: 15px;
    }

    .bs-statistics-card-value {
        font-size: 23px;
    }

    .bs-statistics-panel {
        padding: 15px;
    }
}

@media (max-width: 380px) {
    .bs-statistics-overview {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="bs-statistics-page">

    <!-- TIÊU ĐỀ -->
    <div class="bs-statistics-heading">
        <div>
            <h2>Thống kê hệ thống</h2>
            <p>Tổng hợp dữ liệu và theo dõi tình hình hoạt động của sàn thương mại điện tử BOOK SHOP.</p>
        </div>

        <span class="bs-statistics-tag">
            ▥ BÁO CÁO TỔNG QUAN
        </span>
    </div>

    <!-- TỔNG QUAN -->
    <h3 class="bs-statistics-section-heading">Tổng quan hệ thống</h3>

    <div class="bs-statistics-overview">

        <?php foreach ($cards as $card): ?>

            <div class="bs-statistics-card">

                <span class="bs-statistics-card-label">
                    <?= e($card['ten']) ?>
                </span>

                <span class="bs-statistics-card-value">
                    <?= number_format((float)$card['gia_tri']) ?>
                </span>

                <span class="bs-statistics-card-note">
                    <?= e($card['mo_ta']) ?>
                </span>

                <span class="bs-statistics-card-icon">
                    <?= e($card['icon']) ?>
                </span>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- CHI TIẾT THỐNG KÊ -->
    <h3 class="bs-statistics-section-heading">Doanh thu ph&#237; s&#224;n</h3>

    <section class="bs-statistics-panel" style="margin-bottom:24px">
        <p style="margin:0 0 12px">
            T&#7927; l&#7879; ph&#237; hi&#7879;n t&#7841;i: <strong><?= e($phiSanHienTai) ?>%</strong>
            &nbsp;|&nbsp; T&#7893;ng ph&#237; s&#224;n &#273;&#227; thu: <strong><?= tien($tongPhiSan) ?></strong>
            &nbsp;|&nbsp; <a href="<?= BASE ?>/admin/cau_hinh.php">Ch&#7881;nh t&#7927; l&#7879; ph&#237;</a>
        </p>
        <?php if (!$phiSanTheoThang): ?>
            <p>Ch&#432;a c&#243; &#273;&#417;n ho&#224;n th&#224;nh.</p>
        <?php else: ?>
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr style="text-align:left;border-bottom:1px solid #e2dacb">
                        <th style="padding:8px">Th&#225;ng</th>
                        <th style="padding:8px">S&#7889; &#273;&#417;n</th>
                        <th style="padding:8px">Ti&#7873;n h&#224;ng</th>
                        <th style="padding:8px">Ph&#237; s&#224;n</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($phiSanTheoThang as $r): ?>
                        <tr style="border-bottom:1px solid #efe9dc">
                            <td style="padding:8px"><?= e($r['thang']) ?></td>
                            <td style="padding:8px"><?= (int)$r['so_don'] ?></td>
                            <td style="padding:8px"><?= tien($r['tien_hang']) ?></td>
                            <td style="padding:8px"><strong><?= tien($r['phi_san']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <h3 class="bs-statistics-section-heading">Phân tích dữ liệu</h3>

    <div class="bs-statistics-grid">

        <!-- NGƯỜI DÙNG THEO VAI TRÒ -->
        <section class="bs-statistics-panel">

            <div class="bs-statistics-panel-header">
                <h3>Người dùng theo vai trò</h3>
                <span class="bs-statistics-panel-icon">♙</span>
            </div>

            <div class="bs-statistics-table-wrap">

                <table class="bs-statistics-table">

                    <thead>
                        <tr>
                            <th>Vai trò</th>
                            <th style="text-align:right">Số lượng</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($nguoiDung as $item): ?>

                            <tr>
                                <td>
                                    <span class="bs-statistics-role">
                                        <?= e($tenVaiTro[$item['vai_tro']] ?? $item['vai_tro']) ?>
                                    </span>
                                </td>

                                <td class="bs-statistics-number">
                                    <?= number_format((int)$item['tong']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        <?php if (!$nguoiDung): ?>
                            <tr>
                                <td colspan="2" class="bs-statistics-empty">
                                    Chưa có dữ liệu người dùng.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- SẢN PHẨM THEO TRẠNG THÁI -->
        <section class="bs-statistics-panel">

            <div class="bs-statistics-panel-header">
                <h3>Sản phẩm theo trạng thái</h3>
                <span class="bs-statistics-panel-icon">▤</span>
            </div>

            <div class="bs-statistics-table-wrap">

                <table class="bs-statistics-table">

                    <thead>
                        <tr>
                            <th>Trạng thái</th>
                            <th style="text-align:right">Số lượng</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($sanPham as $item): ?>

                            <?php
                            $trang_thai = $item['trang_thai'];

                            $class_status = [
                                'cho_duyet' => 'pending',
                                'dang_ban' => 'active',
                                'tu_choi' => 'rejected',
                                'an' => 'hidden',
                                'da_xoa' => 'deleted'
                            ];

                            $status_class = $class_status[$trang_thai] ?? 'hidden';
                            ?>

                            <tr>
                                <td>
                                    <span class="bs-statistics-status bs-statistics-status-<?= e($status_class) ?>">
                                        <?= e($tenTrangThai[$trang_thai] ?? $trang_thai) ?>
                                    </span>
                                </td>

                                <td class="bs-statistics-number">
                                    <?= number_format((int)$item['tong']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        <?php if (!$sanPham): ?>
                            <tr>
                                <td colspan="2" class="bs-statistics-empty">
                                    Chưa có dữ liệu sản phẩm.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- ĐÁNH GIÁ THEO SỐ SAO -->
        <section class="bs-statistics-panel">

            <div class="bs-statistics-panel-header">
                <h3>Đánh giá theo số sao</h3>
                <span class="bs-statistics-panel-icon">★</span>
            </div>

            <div class="bs-statistics-table-wrap">

                <table class="bs-statistics-table">

                    <thead>
                        <tr>
                            <th>Số sao</th>
                            <th style="text-align:right">Số đánh giá</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($danhGia as $item): ?>

                            <tr>
                                <td>
                                    <span class="bs-statistics-stars">
                                        <?= (int)$item['so_sao'] ?> ★
                                    </span>
                                </td>

                                <td class="bs-statistics-number">
                                    <?= number_format((int)$item['tong']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        <?php if (!$danhGia): ?>
                            <tr>
                                <td colspan="2" class="bs-statistics-empty">
                                    Chưa có đánh giá.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- SẢN PHẨM MỚI THEO THÁNG -->
        <section class="bs-statistics-panel">

            <div class="bs-statistics-panel-header">
                <h3>Sản phẩm mới trong 6 tháng gần đây</h3>
                <span class="bs-statistics-panel-icon">▦</span>
            </div>

            <div class="bs-statistics-table-wrap">

                <table class="bs-statistics-table">

                    <thead>
                        <tr>
                            <th>Tháng</th>
                            <th style="text-align:right">Số sản phẩm</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($sanPhamTheoThang as $item): ?>

                            <tr>
                                <td>
                                    <span class="bs-statistics-month">
                                        <?= e($item['thang']) ?>
                                    </span>
                                </td>

                                <td class="bs-statistics-number">
                                    <?= number_format((int)$item['tong']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        <?php if (!$sanPhamTheoThang): ?>
                            <tr>
                                <td colspan="2" class="bs-statistics-empty">
                                    Chưa có dữ liệu.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </div>

    <div class="bs-statistics-footer">
        <strong>Thông tin:</strong>
        Các số liệu được tổng hợp từ dữ liệu hiện có trong hệ thống BOOK SHOP.
        Những bảng thống kê sẽ tự cập nhật khi dữ liệu hệ thống thay đổi.
    </div>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>