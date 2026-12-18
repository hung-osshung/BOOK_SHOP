
<?php
require __DIR__ . '/../../backend/nguoi_ban/don_hang.php';
require __DIR__ . '/../layout/header.php';

$url_don_hang = BASE . '/nguoi_ban/don_hang.php';

$nhan_phuong_thuc = [
    'cod' => 'Thanh toán khi nhận hàng',
    'truc_tuyen' => 'Thanh toán trực tuyến'
];

$nhan_thanh_toan = [
    'chua_thanh_toan' => 'Chưa thanh toán',
    'da_thanh_toan' => 'Đã thanh toán',
    'that_bai' => 'Thanh toán thất bại',
    'da_huy' => 'Đã hủy thanh toán'
];
?>

<style>
.dh-page {
    max-width: 1250px;
    margin: 26px auto;
    padding: 0 16px;
    color: #1f2937;
}
.dh-page h2 {
    margin: 0 0 16px;
    font-size: 23px;
}
.dh-page h3 {
    margin: 20px 0 12px;
    font-size: 18px;
}
.dh-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}
.dh-muted {
    color: #64748b;
    font-size: 13px;
}
.dh-alert {
    padding: 12px 15px;
    border-radius: 8px;
    background: #ecfdf5;
    color: #166534;
    margin-bottom: 15px;
}
.dh-error {
    padding: 12px 15px;
    border-radius: 8px;
    background: #fef2f2;
    color: #991b1b;
    margin-bottom: 15px;
}
.dh-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}
.dh-stat {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 14px;
}
.dh-stat span {
    display: block;
    color: #64748b;
    font-size: 13px;
}
.dh-stat strong {
    display: block;
    font-size: 23px;
    margin-top: 5px;
}
.dh-toolbar {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr auto;
    gap: 9px;
    margin: 14px 0;
}
.dh-input,
.dh-select {
    box-sizing: border-box;
    width: 100%;
    padding: 10px 11px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    background: #fff;
}
.dh-btn {
    display: inline-block;
    padding: 9px 13px;
    border: 0;
    border-radius: 7px;
    background: #2563eb;
    color: #fff;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
    line-height: 1.35;
}
.dh-btn:hover {
    opacity: .88;
}
.dh-btn.secondary {
    background: #64748b;
}
.dh-btn.green {
    background: #15803d;
}
.dh-btn.orange {
    background: #d97706;
}
.dh-btn.red {
    background: #dc2626;
}
.dh-btn.small {
    padding: 7px 10px;
    font-size: 13px;
}
.dh-table-wrap {
    overflow-x: auto;
}
.dh-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}
.dh-table th,
.dh-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #e5e7eb;
    text-align: left;
    vertical-align: top;
}
.dh-table th {
    background: #f8fafc;
    white-space: nowrap;
}
.dh-badge {
    display: inline-block;
    border-radius: 20px;
    padding: 5px 9px;
    background: #f1f5f9;
    color: #334155;
    font-size: 12px;
    white-space: nowrap;
}
.dh-badge.cho_xac_nhan {
    background: #fef3c7;
    color: #92400e;
}
.dh-badge.dang_dong_goi {
    background: #dbeafe;
    color: #1e40af;
}
.dh-badge.dang_giao {
    background: #e0e7ff;
    color: #3730a3;
}
.dh-badge.da_giao,
.dh-badge.hoan_thanh {
    background: #dcfce7;
    color: #166534;
}
.dh-badge.da_huy {
    background: #fee2e2;
    color: #991b1b;
}
.dh-badge.tra_hang {
    background: #ffedd5;
    color: #9a3412;
}
.dh-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    align-items: center;
}
.dh-actions form {
    margin: 0;
}
.dh-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}
.dh-kv {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    padding: 9px 0;
    border-bottom: 1px solid #f1f5f9;
}
.dh-kv span {
    color: #64748b;
}
.dh-kv strong {
    text-align: right;
    overflow-wrap: anywhere;
}
.dh-empty {
    text-align: center;
    padding: 25px;
    color: #64748b;
}
.dh-history {
    border-left: 2px solid #cbd5e1;
    margin: 12px 0 12px 8px;
    padding-left: 16px;
}
.dh-history-item {
    position: relative;
    padding: 0 0 15px;
}
.dh-history-item:before {
    content: '';
    position: absolute;
    left: -22px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #64748b;
}
.dh-pagination {
    display: flex;
    gap: 7px;
    justify-content: center;
    align-items: center;
    margin-top: 18px;
    flex-wrap: wrap;
}
.dh-pagination a,
.dh-pagination span {
    padding: 7px 11px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    text-decoration: none;
    color: #334155;
}
.dh-pagination .current {
    background: #2563eb;
    color: #fff;
    border-color: #2563eb;
}
.dh-return {
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    padding: 14px;
    margin: 12px 0;
}
.dh-return form {
    margin-top: 10px;
}
.dh-return textarea {
    width: 100%;
    min-height: 70px;
    box-sizing: border-box;
    padding: 9px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    margin: 8px 0;
}
.dh-return-meta {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    color: #64748b;
    font-size: 13px;
    margin: 7px 0;
}
.dh-return-filter {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin: 14px 0;
}
.dh-return-filter .dh-select {
    max-width: 300px;
}
.dh-return-reply {
    margin-top: 9px;
    padding: 10px;
    background: #f8fafc;
    border-radius: 7px;
}
@media (max-width: 850px) {
    .dh-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .dh-toolbar {
        grid-template-columns: 1fr 1fr;
    }
    .dh-toolbar input:first-child {
        grid-column: 1 / -1;
    }
}
@media (max-width: 600px) {
    .dh-grid {
        grid-template-columns: 1fr;
    }
    .dh-stats {
        grid-template-columns: 1fr 1fr;
    }
    .dh-card {
        padding: 14px;
    }
    .dh-return-filter {
        align-items: stretch;
        flex-direction: column;
    }
    .dh-return-filter .dh-select {
        max-width: none;
    }
}
</style>

<div class="dh-page">

    <h2>Quản lý đơn hàng</h2>

    <?php if ($thong_bao !== ''): ?>
        <div class="dh-alert"><?= e($thong_bao) ?></div>
    <?php endif; ?>

    <?php if ($loi !== ''): ?>
        <div class="dh-error"><?= e($loi) ?></div>
    <?php endif; ?>

    <!-- THỐNG KÊ NHANH -->

    <div class="dh-stats">
        <div class="dh-stat">
            <span>Tất cả đơn</span>
            <strong><?= (int)($thong_ke['tat_ca'] ?? 0) ?></strong>
        </div>

        <div class="dh-stat">
            <span>Chờ xác nhận</span>
            <strong><?= (int)($thong_ke['cho_xac_nhan'] ?? 0) ?></strong>
        </div>

        <div class="dh-stat">
            <span>Đang đóng gói</span>
            <strong><?= (int)($thong_ke['dang_dong_goi'] ?? 0) ?></strong>
        </div>

        <div class="dh-stat">
            <span>Đang giao</span>
            <strong><?= (int)($thong_ke['dang_giao'] ?? 0) ?></strong>
        </div>

        <div class="dh-stat">
            <span>Đã giao</span>
            <strong><?= (int)($thong_ke['da_giao'] ?? 0) ?></strong>
        </div>

        <div class="dh-stat">
            <span>Hoàn thành</span>
            <strong><?= (int)($thong_ke['hoan_thanh'] ?? 0) ?></strong>
        </div>

        <div class="dh-stat">
            <span>Đã hủy</span>
            <strong><?= (int)($thong_ke['da_huy'] ?? 0) ?></strong>
        </div>

        <div class="dh-stat">
            <span>Trả hàng</span>
            <strong><?= (int)($thong_ke['tra_hang'] ?? 0) ?></strong>
        </div>
    </div>

    <?php if ($detail): ?>

        <!-- CHI TIẾT ĐƠN HÀNG -->

        <section class="dh-card">

            <div class="dh-actions" style="justify-content:space-between">
                <h2>Chi tiết đơn hàng #<?= (int)$detail['id'] ?></h2>

                <a class="dh-btn secondary" href="<?= e($url_don_hang) ?>">
                    ← Danh sách đơn
                </a>
            </div>

            <div class="dh-grid">

                <div>
                    <h3>Thông tin nhận hàng</h3>

                    <div class="dh-kv">
                        <span>Người nhận</span>
                        <strong><?= e($detail['nguoi_nhan'] ?? '—') ?></strong>
                    </div>

                    <div class="dh-kv">
                        <span>Số điện thoại</span>
                        <strong><?= e($detail['so_dien_thoai'] ?? '—') ?></strong>
                    </div>

                    <div class="dh-kv">
                        <span>Địa chỉ</span>
                        <strong>
                            <?= e(
                                $detail['dia_chi_giao']
                                ?: 'Đơn hàng tài liệu điện tử / không cần giao vật lý'
                            ) ?>
                        </strong>
                    </div>

                    <div class="dh-kv">
                        <span>Ngày đặt</span>
                        <strong><?= e($detail['ngay_tao']) ?></strong>
                    </div>

                    <div class="dh-kv">
                        <span>Ghi chú đơn hàng</span>
                        <strong><?= e($detail['ghi_chu'] ?? '—') ?></strong>
                    </div>
                </div>

                <div>
                    <h3>Thanh toán</h3>

                    <div class="dh-kv">
                        <span>Phương thức</span>
                        <strong>
                            <?= e(
                                $nhan_phuong_thuc[$detail['phuong_thuc']]
                                ?? $detail['phuong_thuc']
                            ) ?>
                        </strong>
                    </div>

                    <div class="dh-kv">
                        <span>Trạng thái thanh toán</span>
                        <strong>
                            <?= e(
                                $nhan_thanh_toan[$detail['trang_thai_tt']]
                                ?? $detail['trang_thai_tt']
                            ) ?>
                        </strong>
                    </div>

                    <div class="dh-kv">
                        <span>Tiền hàng</span>
                        <strong><?= tien($detail['tien_hang']) ?></strong>
                    </div>

                    <div class="dh-kv">
                        <span>Phí vận chuyển</span>
                        <strong><?= tien($detail['phi_van_chuyen']) ?></strong>
                    </div>

                    <div class="dh-kv">
                        <span>Giảm giá</span>
                        <strong><?= tien($detail['giam_gia']) ?></strong>
                    </div>

                    <div class="dh-kv">
                        <span>Phí sàn</span>
                        <strong><?= tien($detail['phi_san']) ?></strong>
                    </div>

                    <div class="dh-kv">
                        <span><b>Tổng tiền</b></span>
                        <strong><?= tien($detail['tong_tien']) ?></strong>
                    </div>

                    <div class="dh-kv">
                        <span>Trạng thái đơn</span>
                        <strong>
                            <span class="dh-badge <?= e($detail['trang_thai']) ?>">
                                <?= e(
                                    $nhan_trang_thai[$detail['trang_thai']]
                                    ?? $detail['trang_thai']
                                ) ?>
                            </span>
                        </strong>
                    </div>

                    <?php if (!empty($detail['ly_do_huy'])): ?>
                        <div class="dh-kv">
                            <span>Lý do hủy</span>
                            <strong><?= e($detail['ly_do_huy']) ?></strong>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <!-- SẢN PHẨM TRONG ĐƠN -->

            <h3>Sản phẩm trong đơn</h3>

            <div class="dh-table-wrap">
                <table class="dh-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Phân loại</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!$items): ?>
                            <tr>
                                <td colspan="5" class="dh-empty">
                                    Không có sản phẩm trong đơn.
                                </td>
                            </tr>
                        <?php else: ?>

                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($it['ten_san_pham']) ?></strong>
                                    </td>

                                    <td>
                                        <?= e(
                                            $it['dinh_dang'] === 'dien_tu'
                                                ? 'Điện tử'
                                                : 'Bản in'
                                        ) ?>
                                        /
                                        <?= e(
                                            $it['tinh_trang'] === 'cu'
                                                ? 'Đã qua sử dụng'
                                                : 'Mới'
                                        ) ?>
                                    </td>

                                    <td><?= tien($it['don_gia']) ?></td>

                                    <td><?= (int)$it['so_luong'] ?></td>

                                    <td>
                                        <?= tien(
                                            (float)$it['don_gia'] *
                                            (int)$it['so_luong']
                                        ) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- VẬN ĐƠN NẾU ĐÃ CÓ -->

            <?php if ($van_don): ?>

                <h3>Thông tin vận đơn</h3>

                <div class="dh-kv">
                    <span>Đơn vị vận chuyển</span>
                    <strong><?= e($van_don['ten_don_vi']) ?></strong>
                </div>

                <div class="dh-kv">
                    <span>Mã vận đơn</span>
                    <strong><?= e($van_don['ma_van_don']) ?></strong>
                </div>

                <div class="dh-kv">
                    <span>Trạng thái vận đơn</span>
                    <strong><?= e($van_don['trang_thai']) ?></strong>
                </div>

            <?php endif; ?>

            <!-- CẬP NHẬT TRẠNG THÁI -->

            <h3>Xử lý đơn hàng</h3>

            <div class="dh-actions">

                <?php if (isset($buoc[$detail['trang_thai']])): ?>

                    <form method="post"
                          onsubmit="return confirm('Bạn có chắc muốn chuyển trạng thái đơn hàng?')">

                        <?= csrf() ?>

                        <input type="hidden" name="action" value="advance">

                        <input type="hidden" name="id"
                               value="<?= (int)$detail['id'] ?>">

                        <button class="dh-btn" type="submit">
                            Chuyển sang:
                            <?= e($nhan_trang_thai[$buoc[$detail['trang_thai']]]) ?>
                        </button>

                    </form>

                <?php endif; ?>

                <?php if (
                    $detail['trang_thai'] === 'cho_xac_nhan' &&
                    $detail['trang_thai_tt'] !== 'da_thanh_toan'
                ): ?>

                    <form method="post"
                          onsubmit="return confirm('Hủy đơn sẽ hoàn lại tồn kho sách bản in. Bạn chắc chắn muốn hủy?')">

                        <?= csrf() ?>

                        <input type="hidden" name="action" value="cancel">

                        <input type="hidden" name="id"
                               value="<?= (int)$detail['id'] ?>">

                        <input class="dh-input"
                               name="ly_do"
                               maxlength="255"
                               placeholder="Lý do hủy đơn (không bắt buộc)"
                               style="max-width:280px">

                        <button class="dh-btn red" type="submit">
                            Hủy đơn hàng
                        </button>

                    </form>

                <?php elseif (
                    $detail['trang_thai'] === 'cho_xac_nhan' &&
                    $detail['trang_thai_tt'] === 'da_thanh_toan'
                ): ?>

                    <span class="dh-muted">
                        Đơn đã thanh toán: cần quản trị viên xử lý nếu phát sinh yêu cầu hủy/hoàn tiền.
                    </span>

                <?php endif; ?>

                <?php if (
                    !isset($buoc[$detail['trang_thai']]) &&
                    $detail['trang_thai'] !== 'cho_xac_nhan'
                ): ?>

                    <span class="dh-muted">
                        Không còn thao tác cập nhật trạng thái từ phía người bán.
                    </span>

                <?php endif; ?>

            </div>

            <!-- YÊU CẦU TRẢ HÀNG TRONG CHI TIẾT ĐƠN -->

            <h3>Yêu cầu trả hàng</h3>

            <?php if (!$returns_detail): ?>

                <p class="dh-muted">
                    Đơn hàng chưa có yêu cầu trả hàng.
                </p>

            <?php else: ?>

                <?php foreach ($returns_detail as $rt): ?>

                    <div class="dh-return">

                        <div class="dh-actions" style="justify-content:space-between">
                            <strong><?= e($rt['ten_san_pham']) ?></strong>

                            <span class="dh-badge">
                                <?= e(
                                    $nhan_tra_hang[$rt['trang_thai']]
                                    ?? $rt['trang_thai']
                                ) ?>
                            </span>
                        </div>

                        <div class="dh-return-meta">
                            <span>Yêu cầu #<?= (int)$rt['id'] ?></span>
                            <span><?= e($rt['ngay_tao']) ?></span>
                            <span>
                                Số tiền yêu cầu:
                                <?= tien($rt['so_tien_hoan']) ?>
                            </span>
                        </div>

                        <p>
                            <b>Lý do:</b>
                            <?= e($rt['ly_do']) ?>
                        </p>

                        <?php if (!empty($rt['phan_hoi_shop'])): ?>
                            <div class="dh-return-reply">
                                <b>Phản hồi shop:</b>
                                <?= e($rt['phan_hoi_shop']) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($rt['trang_thai'] === 'cho_shop'): ?>

                            <form method="post"
                                  onsubmit="return confirm('Chấp nhận yêu cầu này? Việc chấp nhận chưa tự động hoàn tiền; yêu cầu sẽ tiếp tục qua bước quản trị viên.')">

                                <?= csrf() ?>

                                <input type="hidden" name="action"
                                       value="return_accept">

                                <input type="hidden" name="return_id"
                                       value="<?= (int)$rt['id'] ?>">

                                <input type="hidden" name="don_hang_id"
                                       value="<?= (int)$detail['id'] ?>">

                                <textarea name="phan_hoi"
                                          maxlength="5000"
                                          placeholder="Phản hồi thêm cho người mua (không bắt buộc)"></textarea>

                                <button class="dh-btn green" type="submit">
                                    Chấp nhận yêu cầu
                                </button>

                            </form>

                            <form method="post"
                                  onsubmit="return confirm('Từ chối yêu cầu trả hàng này?')">

                                <?= csrf() ?>

                                <input type="hidden" name="action"
                                       value="return_reject">

                                <input type="hidden" name="return_id"
                                       value="<?= (int)$rt['id'] ?>">

                                <input type="hidden" name="don_hang_id"
                                       value="<?= (int)$detail['id'] ?>">

                                <textarea name="phan_hoi"
                                          maxlength="5000"
                                          required
                                          placeholder="Nhập lý do từ chối..."></textarea>

                                <button class="dh-btn red" type="submit">
                                    Từ chối yêu cầu
                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

            <!-- LỊCH SỬ -->

            <h3>Lịch sử xử lý đơn hàng</h3>

            <?php if (!$history): ?>

                <p class="dh-muted">
                    Chưa có lịch sử cập nhật trạng thái.
                </p>

            <?php else: ?>

                <div class="dh-history">

                    <?php foreach ($history as $his): ?>

                        <div class="dh-history-item">

                            <strong>
                                <?= e(
                                    $nhan_trang_thai[$his['trang_thai']]
                                    ?? $his['trang_thai']
                                ) ?>
                            </strong>

                            <?php if (!empty($his['ghi_chu'])): ?>
                                <div><?= e($his['ghi_chu']) ?></div>
                            <?php endif; ?>

                            <small class="dh-muted">
                                <?= e($his['ngay_tao']) ?>
                            </small>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    <?php endif; ?>

    <!-- QUẢN LÝ TẤT CẢ YÊU CẦU TRẢ HÀNG -->

    <section class="dh-card">

        <h2>Quản lý yêu cầu trả hàng</h2>

        <form method="get" class="dh-return-filter">

            <select class="dh-select" name="tra_trang_thai">

                <option value="">Tất cả trạng thái</option>

                <?php foreach ($nhan_tra_hang as $key => $label): ?>

                    <option value="<?= e($key) ?>"
                        <?= $loc_tra_hang === $key ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button class="dh-btn" type="submit">
                Lọc yêu cầu
            </button>

            <a class="dh-btn secondary"
               href="<?= e($url_don_hang) ?>">
                Xóa bộ lọc
            </a>

        </form>

        <p class="dh-muted">
            Hiển thị tối đa 100 yêu cầu trả hàng gần nhất của shop.
        </p>

        <?php if (!$ds_tra_hang): ?>

            <div class="dh-empty">
                Không tìm thấy yêu cầu trả hàng phù hợp.
            </div>

        <?php else: ?>

            <?php foreach ($ds_tra_hang as $rt): ?>

                <div class="dh-return">

                    <div class="dh-actions"
                         style="justify-content:space-between">

                        <strong>
                            Đơn #<?= (int)$rt['don_hang_id'] ?>
                            · <?= e($rt['ten_san_pham']) ?>
                        </strong>

                        <span class="dh-badge">
                            <?= e(
                                $nhan_tra_hang[$rt['trang_thai']]
                                ?? $rt['trang_thai']
                            ) ?>
                        </span>

                    </div>

                    <div class="dh-return-meta">

                        <span>
                            Mã yêu cầu:
                            #<?= (int)$rt['tra_hang_id'] ?>
                        </span>

                        <span>
                            Người nhận:
                            <?= e($rt['nguoi_nhan'] ?? '—') ?>
                        </span>

                        <span>
                            Ngày yêu cầu:
                            <?= e($rt['ngay_tao']) ?>
                        </span>

                        <span>
                            Số tiền yêu cầu:
                            <?= tien($rt['so_tien_hoan']) ?>
                        </span>

                    </div>

                    <p>
                        <b>Lý do:</b>
                        <?= e($rt['ly_do']) ?>
                    </p>

                    <?php if (!empty($rt['phan_hoi_shop'])): ?>

                        <div class="dh-return-reply">
                            <b>Phản hồi shop:</b>
                            <?= e($rt['phan_hoi_shop']) ?>
                        </div>

                    <?php endif; ?>

                    <div style="margin-top:12px">

                        <a class="dh-btn secondary small"
                           href="<?= e($url_don_hang) ?>?id=<?= (int)$rt['don_hang_id'] ?>">
                            Xem chi tiết đơn hàng
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <!-- DANH SÁCH ĐƠN HÀNG -->

    <section class="dh-card">

        <h2>
            <?= $detail ? 'Các đơn hàng khác' : 'Danh sách đơn hàng' ?>
        </h2>

        <form method="get" class="dh-toolbar">

            <input class="dh-input"
                   name="tu"
                   value="<?= e($kw) ?>"
                   placeholder="Mã đơn, tên người nhận, số điện thoại, tên sản phẩm">

            <select class="dh-select" name="trang_thai">
                <option value="">Tất cả trạng thái</option>

                <?php foreach ($nhan_trang_thai as $key => $label): ?>
                    <option value="<?= e($key) ?>"
                        <?= $status === $key ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <input class="dh-input"
                   type="date"
                   name="tu_ngay"
                   value="<?= e($tu_ngay) ?>"
                   title="Từ ngày">

            <input class="dh-input"
                   type="date"
                   name="den_ngay"
                   value="<?= e($den_ngay) ?>"
                   title="Đến ngày">

            <button class="dh-btn" type="submit">
                Lọc đơn
            </button>

        </form>

        <div class="dh-muted">
            Tìm thấy <?= (int)$tong_don ?> đơn hàng
            · Trang <?= (int)$page ?>/<?= (int)$tong_trang ?>
        </div>

        <?php if (!$ds): ?>

            <div class="dh-empty">
                Chưa có đơn hàng phù hợp.
            </div>

        <?php else: ?>

            <div class="dh-table-wrap">

                <table class="dh-table">

                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Người nhận</th>
                            <th>Ngày đặt</th>
                            <th>Số lượng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($ds as $d): ?>

                            <tr>

                                <td>
                                    <strong>#<?= (int)$d['id'] ?></strong>
                                </td>

                                <td>
                                    <?= e($d['nguoi_nhan'] ?? '—') ?>

                                    <div class="dh-muted">
                                        <?= e($d['so_dien_thoai'] ?? '') ?>
                                    </div>
                                </td>

                                <td><?= e($d['ngay_tao']) ?></td>

                                <td><?= (int)$d['tong_so_luong'] ?></td>

                                <td><?= tien($d['tong_tien']) ?></td>

                                <td>
                                    <span class="dh-badge <?= e($d['trang_thai']) ?>">
                                        <?= e(
                                            $nhan_trang_thai[$d['trang_thai']]
                                            ?? $d['trang_thai']
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <a class="dh-btn secondary small"
                                       href="<?= e($url_don_hang) ?>?id=<?= (int)$d['id'] ?>">
                                        Chi tiết
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- PHÂN TRANG -->

            <?php if ($tong_trang > 1): ?>

                <?php
                $query_phan_trang = [
                    'tu' => $kw,
                    'trang_thai' => $status,
                    'tu_ngay' => $tu_ngay,
                    'den_ngay' => $den_ngay
                ];
                ?>

                <div class="dh-pagination">

                    <?php if ($page > 1): ?>

                        <a href="<?= e(
                            $url_don_hang . '?' .
                            http_build_query(
                                array_merge(
                                    $query_phan_trang,
                                    ['page' => $page - 1]
                                )
                            )
                        ) ?>">
                            ← Trước
                        </a>

                    <?php endif; ?>

                    <span class="current">
                        <?= (int)$page ?>
                    </span>

                    <?php if ($page < $tong_trang): ?>

                        <a href="<?= e(
                            $url_don_hang . '?' .
                            http_build_query(
                                array_merge(
                                    $query_phan_trang,
                                    ['page' => $page + 1]
                                )
                            )
                        ) ?>">
                            Sau →
                        </a>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

        <?php endif; ?>

    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
