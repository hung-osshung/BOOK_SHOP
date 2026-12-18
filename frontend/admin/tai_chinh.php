
<?php
require_once __DIR__ . '/../../backend/core/app.php';
yeu_cau_vai_tro(['admin']);

require_once __DIR__ . '/../../backend/admin/tai_chinh.php';
require __DIR__ . '/../layout/header_admin.php';

function hien_thi_trang_thai_tai_chinh($trang_thai) {
    return match ($trang_thai) {
        'cho_duyet' => 'Chờ duyệt',
        'da_chuyen' => 'Đã chuyển',
        'tu_choi' => 'Từ chối',
        default => $trang_thai
    };
}
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN FINANCE
========================================================= */
.bs-finance-page {
    max-width: 1300px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-finance-page * {
    box-sizing: border-box;
}

.bs-finance-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 24px;
}

.bs-finance-heading h2 {
    margin: 0 0 7px;
    color: #1c1917;
    font-size: 25px;
    font-weight: 750;
}

.bs-finance-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
}

.bs-finance-heading-tag {
    padding: 8px 13px;
    border: 1px solid #a7f3d0;
    border-radius: 30px;
    background: #ecfdf5;
    color: #047857;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-finance-alert {
    margin-bottom: 20px;
    padding: 13px 16px;
    border: 1px solid #fecaca;
    border-radius: 9px;
    background: #fef2f2;
    color: #b91c1c;
    font-size: 13px;
}

.bs-finance-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 24px;
}

.bs-finance-stat {
    position: relative;
    overflow: hidden;
    min-width: 0;
    padding: 19px;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-finance-stat-label {
    display: block;
    max-width: 85%;
    color: #78716c;
    font-size: 12px;
    font-weight: 650;
    line-height: 1.5;
}

.bs-finance-stat-value {
    display: block;
    margin-top: 12px;
    color: #1c1917;
    font-size: 23px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.bs-finance-stat-note {
    margin: 7px 0 0;
    color: #78716c;
    font-size: 11px;
}

.bs-finance-stat-icon {
    position: absolute;
    top: 17px;
    right: 17px;
    display: flex;
    width: 38px;
    height: 38px;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 18px;
}

.bs-finance-stat:nth-child(2) .bs-finance-stat-icon {
    background: #fffbeb;
    color: #a16207;
}

.bs-finance-stat:nth-child(3) .bs-finance-stat-icon {
    background: #ecfdf5;
    color: #047857;
}

.bs-finance-stat:nth-child(4) .bs-finance-stat-icon {
    background: #e3f1ee;
    color: #0f766e;
}

.bs-finance-section {
    margin-bottom: 22px;
    padding: 21px;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-finance-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.bs-finance-section-header h3 {
    margin: 0;
    color: #292524;
    font-size: 16px;
    font-weight: 750;
}

.bs-finance-section-header p {
    margin: 5px 0 0;
    color: #a8a29e;
    font-size: 12px;
}

.bs-finance-section-count {
    padding: 6px 10px;
    border-radius: 30px;
    background: #efe9dc;
    color: #57534e;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-finance-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #ece6d9ae6;
    border-radius: 9px;
}

.bs-finance-table {
    width: 100%;
    min-width: 850px;
    margin: 0;
    border-collapse: collapse;
    background: #fffdf9;
}

.bs-finance-table th {
    padding: 13px 12px;
    border-bottom: 1px solid #e7e5e4;
    background: #fafaf9;
    color: #57534e;
    font-size: 11px;
    font-weight: 750;
    text-align: left;
    white-space: nowrap;
}

.bs-finance-table td {
    padding: 13px 12px;
    border-bottom: 1px solid #f0eeeb;
    color: #57534e;
    font-size: 12px;
    line-height: 1.6;
    vertical-align: middle;
}

.bs-finance-table tbody tr:last-child td {
    border-bottom: none;
}

.bs-finance-table tbody tr:hover {
    background: #fcfbf9;
}

.bs-finance-id {
    color: #0f766e;
    font-weight: 750;
}

.bs-finance-main-text {
    display: block;
    color: #292524;
    font-weight: 700;
}

.bs-finance-sub-text {
    display: block;
    margin-top: 3px;
    color: #a8a29e;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.bs-finance-money {
    color: #0f766e !important;
    font-weight: 750;
    white-space: nowrap;
}

.bs-finance-money-negative {
    color: #c2410c !important;
    font-weight: 750;
    white-space: nowrap;
}

.bs-finance-status {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.bs-finance-status-pending {
    background: #fffbeb;
    color: #a16207;
}

.bs-finance-status-done {
    background: #ecfdf5;
    color: #047857;
}

.bs-finance-status-rejected {
    background: #fef2f2;
    color: #b91c1c;
}

.bs-finance-reason {
    display: block;
    max-width: 200px;
    margin-top: 6px;
    color: #78716c;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.bs-finance-action {
    display: flex;
    min-width: 165px;
    flex-direction: column;
    gap: 8px;
}

.bs-finance-action input {
    width: 100%;
    min-height: 35px;
    padding: 8px 10px;
    border: 1px solid #e7e5e4;
    border-radius: 7px;
    outline: none;
    background: #fffdf9;
    color: #44403c;
    font-size: 11px;
}

.bs-finance-action input:focus {
    border-color: #0f766e;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, .08);
}

.bs-finance-action-buttons {
    display: flex;
    gap: 6px;
}

.bs-finance-btn {
    display: inline-flex;
    min-height: 33px;
    padding: 7px 11px;
    justify-content: center;
    align-items: center;
    border: 1px solid transparent;
    border-radius: 7px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 750;
    text-decoration: none;
    transition: .2s;
    white-space: nowrap;
}

.bs-finance-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.96);
}

.bs-finance-btn-success {
    background: #ecfdf5;
    border-color: #a7f3d0;
    color: #047857;
}

.bs-finance-btn-danger {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

.bs-finance-processed {
    color: #a8a29e;
    font-size: 11px;
    font-weight: 650;
}

.bs-finance-empty {
    padding: 32px 15px;
    border: 1px dashed #d6d3d1;
    border-radius: 9px;
    background: #fafaf9;
    color: #78716c;
    font-size: 13px;
    text-align: center;
}

.bs-finance-empty strong {
    display: block;
    margin-bottom: 6px;
    color: #44403c;
    font-size: 14px;
}

.bs-finance-shop-name {
    color: #292524;
    font-weight: 700;
}

.bs-finance-bank {
    line-height: 1.7;
}

.bs-finance-type {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 6px;
    background: #efe9dc;
    color: #57534e;
    font-size: 11px;
    font-weight: 650;
}

.bs-finance-date {
    min-width: 115px;
    color: #78716c;
    font-size: 11px;
}

@media (max-width: 1050px) {
    .bs-finance-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .bs-finance-page {
        padding: 0 12px 25px;
    }

    .bs-finance-heading {
        flex-direction: column;
    }

    .bs-finance-section {
        padding: 15px;
    }

    .bs-finance-section-header {
        align-items: flex-start;
    }

    .bs-finance-stat {
        padding: 15px;
    }

    .bs-finance-stat-value {
        font-size: 20px;
    }
}

@media (max-width: 420px) {
    .bs-finance-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="bs-finance-page">

    <!-- TIÊU ĐỀ -->
    <div class="bs-finance-heading">
        <div>
            <h2>Quản lý tài chính</h2>
            <p>Theo dõi số dư ví shop, giao dịch và xử lý yêu cầu rút tiền.</p>
        </div>

        <span class="bs-finance-heading-tag">
            ● QUẢN LÝ DÒNG TIỀN
        </span>
    </div>

    <!-- THÔNG BÁO LỖI -->
    <?php if ($loi): ?>
        <div class="bs-finance-alert">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <!-- THỐNG KÊ -->
    <div class="bs-finance-stats">

        <div class="bs-finance-stat">
            <span class="bs-finance-stat-label">Tổng số shop có ví</span>

            <span class="bs-finance-stat-value">
                <?= number_format($thong_ke['tong_shop']) ?>
            </span>

            <span class="bs-finance-stat-icon">▣</span>
        </div>

        <div class="bs-finance-stat">
            <span class="bs-finance-stat-label">Tổng tiền đang chờ</span>

            <span class="bs-finance-stat-value">
                <?= tien($thong_ke['tong_tien_cho']) ?>
            </span>

            <span class="bs-finance-stat-icon">◷</span>
        </div>

        <div class="bs-finance-stat">
            <span class="bs-finance-stat-label">Tổng tiền khả dụng</span>

            <span class="bs-finance-stat-value">
                <?= tien($thong_ke['tong_tien_kha_dung']) ?>
            </span>

            <span class="bs-finance-stat-icon">✓</span>
        </div>

        <div class="bs-finance-stat">
            <span class="bs-finance-stat-label">Yêu cầu rút tiền chờ duyệt</span>

            <span class="bs-finance-stat-value">
                <?= number_format($tong_cho_duyet['so_luong']) ?>
            </span>

            <p class="bs-finance-stat-note">
                Tổng tiền: <?= tien($tong_cho_duyet['tong_tien']) ?>
            </p>

            <span class="bs-finance-stat-icon">↗</span>
        </div>

    </div>

    <!-- YÊU CẦU RÚT TIỀN -->
    <section class="bs-finance-section">

        <div class="bs-finance-section-header">
            <div>
                <h3>Yêu cầu rút tiền</h3>
                <p>Kiểm tra thông tin và xử lý các yêu cầu rút tiền của người bán.</p>
            </div>

            <span class="bs-finance-section-count">
                <?= count($ds_rut_tien) ?> yêu cầu
            </span>
        </div>

        <?php if ($ds_rut_tien): ?>

            <div class="bs-finance-table-wrap">

                <table class="bs-finance-table">

                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Shop</th>
                            <th>Chủ shop</th>
                            <th>Số tiền</th>
                            <th>Thông tin ngân hàng</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($ds_rut_tien as $r): ?>

                            <?php
                            $mau = [
                                'cho_duyet' => 'pending',
                                'da_chuyen' => 'done',
                                'tu_choi' => 'rejected'
                            ];

                            $trang_thai_class = $mau[$r['trang_thai']] ?? 'pending';
                            ?>

                            <tr>

                                <td>
                                    <span class="bs-finance-id">
                                        #<?= (int)$r['id'] ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="bs-finance-main-text">
                                        <?= e($r['ten_shop']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e($r['ho_ten']) ?>
                                </td>

                                <td>
                                    <span class="bs-finance-money">
                                        <?= tien($r['so_tien']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="bs-finance-bank">
                                        <strong><?= e($r['ngan_hang']) ?></strong>
                                        <span class="bs-finance-sub-text">
                                            STK: <?= e($r['so_tai_khoan']) ?>
                                        </span>
                                        <span class="bs-finance-sub-text">
                                            Chủ TK: <?= e($r['chu_tai_khoan']) ?>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="bs-finance-status bs-finance-status-<?= e($trang_thai_class) ?>">
                                        <?= e(hien_thi_trang_thai_tai_chinh($r['trang_thai'])) ?>
                                    </span>

                                    <?php if (!empty($r['ly_do'])): ?>
                                        <span class="bs-finance-reason">
                                            Ghi chú: <?= e($r['ly_do']) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="bs-finance-date">
                                        <?= e($r['ngay_tao']) ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if ($r['trang_thai'] === 'cho_duyet'): ?>

                                        <form method="POST" class="bs-finance-action">

                                            <?= csrf() ?>

                                            <input
                                                type="hidden"
                                                name="rut_tien_id"
                                                value="<?= (int)$r['id'] ?>"
                                            >

                                            <input
                                                type="text"
                                                name="ly_do"
                                                placeholder="Ghi chú xử lý"
                                            >

                                            <div class="bs-finance-action-buttons">

                                                <button
                                                    type="submit"
                                                    name="hanh_dong"
                                                    value="duyet"
                                                    class="bs-finance-btn bs-finance-btn-success"
                                                    onclick="return confirm('Xác nhận duyệt yêu cầu rút tiền này?')"
                                                >
                                                    ✓ Duyệt
                                                </button>

                                                <button
                                                    type="submit"
                                                    name="hanh_dong"
                                                    value="tu_choi"
                                                    class="bs-finance-btn bs-finance-btn-danger"
                                                    onclick="return confirm('Xác nhận từ chối yêu cầu này?')"
                                                >
                                                    ✕ Từ chối
                                                </button>

                                            </div>

                                        </form>

                                    <?php else: ?>

                                        <span class="bs-finance-processed">
                                            ✓ Đã xử lý
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="bs-finance-empty">
                <strong>Chưa có yêu cầu rút tiền</strong>
                Hiện tại chưa có yêu cầu rút tiền nào từ các shop.
            </div>

        <?php endif; ?>

    </section>

    <!-- DANH SÁCH VÍ SHOP -->
    <section class="bs-finance-section">

        <div class="bs-finance-section-header">
            <div>
                <h3>Danh sách ví người bán</h3>
                <p>Theo dõi số dư đang chờ và số dư khả dụng của từng shop.</p>
            </div>

            <span class="bs-finance-section-count">
                <?= count($ds_vi) ?> ví
            </span>
        </div>

        <?php if ($ds_vi): ?>

            <div class="bs-finance-table-wrap">

                <table class="bs-finance-table">

                    <thead>
                        <tr>
                            <th>Mã shop</th>
                            <th>Tên shop</th>
                            <th>Chủ shop</th>
                            <th>Tiền đang chờ</th>
                            <th>Tiền khả dụng</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($ds_vi as $v): ?>

                            <tr>

                                <td>
                                    <span class="bs-finance-id">
                                        #<?= (int)$v['shop_id'] ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="bs-finance-shop-name">
                                        <?= e($v['ten_shop']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e($v['ho_ten']) ?>
                                </td>

                                <td>
                                    <span class="bs-finance-money">
                                        <?= tien($v['so_du_cho']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="bs-finance-money">
                                        <?= tien($v['so_du_kha_dung']) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="bs-finance-empty">
                <strong>Chưa có dữ liệu ví shop</strong>
                Danh sách ví người bán hiện chưa có dữ liệu.
            </div>

        <?php endif; ?>

    </section>

    <!-- LỊCH SỬ GIAO DỊCH -->
    <section class="bs-finance-section">

        <div class="bs-finance-section-header">
            <div>
                <h3>Lịch sử giao dịch</h3>
                <p>Theo dõi các giao dịch phát sinh trên ví của người bán.</p>
            </div>

            <span class="bs-finance-section-count">
                <?= count($ds_giao_dich) ?> giao dịch
            </span>
        </div>

        <?php if ($ds_giao_dich): ?>

            <div class="bs-finance-table-wrap">

                <table class="bs-finance-table">

                    <thead>
                        <tr>
                            <th>Mã giao dịch</th>
                            <th>Shop</th>
                            <th>Loại giao dịch</th>
                            <th>Số tiền</th>
                            <th>Mã đơn hàng</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($ds_giao_dich as $gd): ?>

                            <tr>

                                <td>
                                    <span class="bs-finance-id">
                                        #<?= (int)$gd['id'] ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="bs-finance-shop-name">
                                        <?= e($gd['ten_shop']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="bs-finance-type">
                                        <?= e($gd['loai']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($gd['so_tien'] < 0): ?>

                                        <span class="bs-finance-money-negative">
                                            <?= tien($gd['so_tien']) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="bs-finance-money">
                                            <?= tien($gd['so_tien']) ?>
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= $gd['don_hang_id']
                                        ? '#' . (int)$gd['don_hang_id']
                                        : '—'
                                    ?>
                                </td>

                                <td>
                                    <span class="bs-finance-date">
                                        <?= e($gd['ngay_tao']) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="bs-finance-empty">
                <strong>Chưa có giao dịch</strong>
                Lịch sử giao dịch sẽ được hiển thị tại đây khi phát sinh.
            </div>

        <?php endif; ?>

    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
