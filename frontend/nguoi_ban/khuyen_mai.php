<?php
require __DIR__ . '/../../backend/nguoi_ban/khuyen_mai.php';
require __DIR__ . '/../layout/header.php';

function km_hien_thi_ngay($value) {
    if (!$value) return '';
    return date('Y-m-d\TH:i', strtotime($value));
}
?>

<style>
.km-container {
    max-width: 1200px;
    margin: 25px auto;
    padding: 0 20px;
}
.km-title {
    margin-bottom: 8px;
}
.km-subtitle {
    color: #777;
    margin-bottom: 22px;
}
.km-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}
.km-stat {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 18px;
}
.km-stat small {
    display: block;
    color: #777;
    margin-bottom: 8px;
}
.km-stat strong {
    font-size: 24px;
}
.km-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 25px;
}
.km-section h3 {
    margin: 0 0 18px;
}
.km-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}
.km-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.km-field label {
    font-size: 14px;
    font-weight: 600;
}
.km-field input,
.km-field select {
    width: 100%;
    box-sizing: border-box;
    padding: 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
}
.km-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 15px;
}
.km-btn {
    border: 0;
    border-radius: 6px;
    padding: 9px 14px;
    cursor: pointer;
    font-weight: 600;
}
.km-primary {
    background: #2563eb;
    color: white;
}
.km-secondary {
    background: #e5e7eb;
    color: #333;
}
.km-danger {
    background: #fee2e2;
    color: #b91c1c;
}
.km-success {
    background: #dcfce7;
    color: #166534;
}
.km-alert {
    padding: 12px 15px;
    border-radius: 7px;
    margin-bottom: 18px;
}
.km-alert-success {
    background: #dcfce7;
    color: #166534;
}
.km-alert-error {
    background: #fee2e2;
    color: #991b1b;
}
.km-table-wrap {
    width: 100%;
    overflow-x: auto;
}
.km-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}
.km-table th,
.km-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    text-align: left;
    vertical-align: top;
}
.km-table th {
    background: #f9fafb;
    white-space: nowrap;
}
.km-table input,
.km-table select {
    box-sizing: border-box;
    width: 100%;
    min-width: 120px;
    padding: 8px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    margin-bottom: 6px;
}
.km-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 12px;
    white-space: nowrap;
}
.km-active {
    background: #dcfce7;
    color: #166534;
}
.km-inactive {
    background: #e5e7eb;
    color: #4b5563;
}
.km-expired {
    background: #fee2e2;
    color: #991b1b;
}
.km-edit-form {
    min-width: 230px;
}
.km-empty {
    text-align: center;
    color: #777;
    padding: 30px !important;
}
.km-product-name {
    font-weight: 600;
}
.km-muted {
    color: #777;
    font-size: 13px;
}
.km-note {
    background: #eff6ff;
    color: #1e40af;
    border-radius: 7px;
    padding: 12px;
    margin-bottom: 15px;
    font-size: 14px;
}
@media(max-width: 800px) {
    .km-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    .km-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="km-container">

    <h2 class="km-title">Quản lý khuyến mãi</h2>

    <p class="km-subtitle">
        Quản lý mã giảm giá của shop và chương trình giảm giá trực tiếp trên sản phẩm.
    </p>

    <?php if ($thong_bao): ?>
        <div class="km-alert km-alert-success">
            <?= e($thong_bao) ?>
        </div>
    <?php endif; ?>

    <?php if ($loi): ?>
        <div class="km-alert km-alert-error">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <!-- THỐNG KÊ -->

    <div class="km-stats">
        <div class="km-stat">
            <small>Tổng mã giảm giá</small>
            <strong><?= $tong_ma ?></strong>
        </div>

        <div class="km-stat">
            <small>Mã đang bật</small>
            <strong><?= $ma_dang_bat ?></strong>
        </div>

        <div class="km-stat">
            <small>Tổng lượt sử dụng</small>
            <strong><?= $tong_luot_dung ?></strong>
        </div>

        <div class="km-stat">
            <small>Phiên bản sản phẩm</small>
            <strong><?= $tong_phien_ban ?></strong>
        </div>
    </div>

    <!-- TẠO MÃ GIẢM GIÁ -->

    <section class="km-section">
        <h3>+ Tạo mã giảm giá mới</h3>

        <form method="post">
            <?= csrf() ?>
            <input type="hidden" name="hanh_dong" value="tao_ma">

            <div class="km-grid">

                <div class="km-field">
                    <label>Mã giảm giá</label>
                    <input
                        type="text"
                        name="ma"
                        maxlength="30"
                        placeholder="Ví dụ: SINHVIEN20"
                        required
                    >
                </div>

                <div class="km-field">
                    <label>Loại giảm giá</label>
                    <select name="loai" required>
                        <option value="phan_tram">Giảm theo phần trăm (%)</option>
                        <option value="so_tien">Giảm số tiền cố định</option>
                    </select>
                </div>

                <div class="km-field">
                    <label>Giá trị giảm</label>
                    <input
                        type="number"
                        name="gia_tri"
                        min="1"
                        placeholder="Ví dụ: 20"
                        required
                    >
                </div>

                <div class="km-field">
                    <label>Giảm tối đa (VNĐ)</label>
                    <input
                        type="number"
                        name="giam_toi_da"
                        min="1"
                        placeholder="Để trống nếu không giới hạn"
                    >
                </div>

                <div class="km-field">
                    <label>Đơn hàng tối thiểu (VNĐ)</label>
                    <input
                        type="number"
                        name="don_toi_thieu"
                        min="0"
                        value="0"
                        required
                    >
                </div>

                <div class="km-field">
                    <label>Số lượt sử dụng tối đa</label>
                    <input
                        type="number"
                        name="so_luot"
                        min="1"
                        value="100"
                        required
                    >
                </div>

                <div class="km-field">
                    <label>Thời gian bắt đầu</label>
                    <input
                        type="datetime-local"
                        name="bat_dau"
                        required
                    >
                </div>

                <div class="km-field">
                    <label>Thời gian kết thúc</label>
                    <input
                        type="datetime-local"
                        name="ket_thuc"
                        required
                    >
                </div>

            </div>

            <div class="km-actions">
                <button class="km-btn km-primary" type="submit">
                    Tạo mã giảm giá
                </button>
            </div>
        </form>
    </section>

    <!-- DANH SÁCH MÃ GIẢM GIÁ -->

    <section class="km-section">
        <h3>Danh sách mã giảm giá</h3>

        <div class="km-table-wrap">
            <table class="km-table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Thông tin giảm</th>
                        <th>Điều kiện</th>
                        <th>Lượt sử dụng</th>
                        <th>Thời gian</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!$ds_ma): ?>
                        <tr>
                            <td colspan="7" class="km-empty">
                                Shop chưa có mã giảm giá nào.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($ds_ma as $ma): ?>

                        <?php
                        $hien_tai = time();
                        $bat_dau_ts = strtotime($ma['bat_dau']);
                        $ket_thuc_ts = strtotime($ma['ket_thuc']);

                        if (!(int)$ma['hoat_dong']) {
                            $nhan_trang_thai = 'Đã tắt';
                            $class_trang_thai = 'km-inactive';
                        } elseif ($hien_tai < $bat_dau_ts) {
                            $nhan_trang_thai = 'Chưa bắt đầu';
                            $class_trang_thai = 'km-inactive';
                        } elseif ($hien_tai > $ket_thuc_ts) {
                            $nhan_trang_thai = 'Đã hết hạn';
                            $class_trang_thai = 'km-expired';
                        } elseif ((int)$ma['da_dung'] >= (int)$ma['so_luot']) {
                            $nhan_trang_thai = 'Hết lượt';
                            $class_trang_thai = 'km-expired';
                        } else {
                            $nhan_trang_thai = 'Đang hoạt động';
                            $class_trang_thai = 'km-active';
                        }
                        ?>

                        <tr>
                            <td>
                                <strong><?= e($ma['ma']) ?></strong>
                            </td>

                            <td>
                                <?php if ($ma['loai'] === 'phan_tram'): ?>
                                    Giảm <?= number_format($ma['gia_tri']) ?>%
                                <?php else: ?>
                                    Giảm <?= tien($ma['gia_tri']) ?>
                                <?php endif; ?>

                                <?php if ($ma['giam_toi_da'] !== null): ?>
                                    <div class="km-muted">
                                        Tối đa <?= tien($ma['giam_toi_da']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                Đơn tối thiểu:
                                <?= tien($ma['don_toi_thieu']) ?>
                            </td>

                            <td>
                                <?= number_format($ma['da_dung']) ?>
                                /
                                <?= number_format($ma['so_luot']) ?>
                            </td>

                            <td>
                                <div>
                                    <?= date('d/m/Y H:i', strtotime($ma['bat_dau'])) ?>
                                </div>
                                <div class="km-muted">
                                    đến
                                    <?= date('d/m/Y H:i', strtotime($ma['ket_thuc'])) ?>
                                </div>
                            </td>

                            <td>
                                <span class="km-badge <?= $class_trang_thai ?>">
                                    <?= e($nhan_trang_thai) ?>
                                </span>
                            </td>

                            <td>
                                <div class="km-actions">
                                    <form method="post">
                                        <?= csrf() ?>
                                        <input type="hidden" name="hanh_dong" value="doi_trang_thai_ma">
                                        <input type="hidden" name="id" value="<?= (int)$ma['id'] ?>">

                                        <button
                                            type="submit"
                                            class="km-btn <?= (int)$ma['hoat_dong'] ? 'km-danger' : 'km-success' ?>"
                                        >
                                            <?= (int)$ma['hoat_dong'] ? 'Tắt mã' : 'Bật mã' ?>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- FORM SỬA MÃ -->

                        <tr>
                            <td colspan="7">
                                <details>
                                    <summary style="cursor:pointer;color:#2563eb;font-weight:600">
                                        Chỉnh sửa mã <?= e($ma['ma']) ?>
                                    </summary>

                                    <form method="post" class="km-edit-form" style="margin-top:15px">
                                        <?= csrf() ?>
                                        <input type="hidden" name="hanh_dong" value="sua_ma">
                                        <input type="hidden" name="id" value="<?= (int)$ma['id'] ?>">

                                        <div class="km-grid">

                                            <div class="km-field">
                                                <label>Mã giảm giá</label>
                                                <input
                                                    type="text"
                                                    name="ma"
                                                    maxlength="30"
                                                    value="<?= e($ma['ma']) ?>"
                                                    required
                                                >
                                            </div>

                                            <div class="km-field">
                                                <label>Loại giảm</label>
                                                <select name="loai">
                                                    <option value="phan_tram" <?= $ma['loai'] === 'phan_tram' ? 'selected' : '' ?>>
                                                        Phần trăm
                                                    </option>
                                                    <option value="so_tien" <?= $ma['loai'] === 'so_tien' ? 'selected' : '' ?>>
                                                        Số tiền cố định
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="km-field">
                                                <label>Giá trị giảm</label>
                                                <input
                                                    type="number"
                                                    name="gia_tri"
                                                    min="1"
                                                    value="<?= (int)$ma['gia_tri'] ?>"
                                                    required
                                                >
                                            </div>

                                            <div class="km-field">
                                                <label>Giảm tối đa</label>
                                                <input
                                                    type="number"
                                                    name="giam_toi_da"
                                                    min="1"
                                                    value="<?= $ma['giam_toi_da'] !== null ? (int)$ma['giam_toi_da'] : '' ?>"
                                                >
                                            </div>

                                            <div class="km-field">
                                                <label>Đơn tối thiểu</label>
                                                <input
                                                    type="number"
                                                    name="don_toi_thieu"
                                                    min="0"
                                                    value="<?= (int)$ma['don_toi_thieu'] ?>"
                                                    required
                                                >
                                            </div>

                                            <div class="km-field">
                                                <label>Số lượt tối đa</label>
                                                <input
                                                    type="number"
                                                    name="so_luot"
                                                    min="<?= (int)$ma['da_dung'] ?>"
                                                    value="<?= (int)$ma['so_luot'] ?>"
                                                    required
                                                >
                                            </div>

                                            <div class="km-field">
                                                <label>Bắt đầu</label>
                                                <input
                                                    type="datetime-local"
                                                    name="bat_dau"
                                                    value="<?= e(km_hien_thi_ngay($ma['bat_dau'])) ?>"
                                                    required
                                                >
                                            </div>

                                            <div class="km-field">
                                                <label>Kết thúc</label>
                                                <input
                                                    type="datetime-local"
                                                    name="ket_thuc"
                                                    value="<?= e(km_hien_thi_ngay($ma['ket_thuc'])) ?>"
                                                    required
                                                >
                                            </div>

                                        </div>

                                        <div class="km-actions">
                                            <button type="submit" class="km-btn km-primary">
                                                Lưu thay đổi
                                            </button>
                                        </div>
                                    </form>
                                </details>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- GIẢM GIÁ TRỰC TIẾP SẢN PHẨM -->

    <section class="km-section">
        <h3>Giảm giá trực tiếp sản phẩm</h3>

        <div class="km-note">
            Thiết lập giá khuyến mãi riêng cho từng phiên bản sách.
            Giá khuyến mãi phải thấp hơn giá gốc.
            Để gỡ khuyến mãi, nhấn nút Gỡ khuyến mãi.
        </div>

        <div class="km-table-wrap">
            <table class="km-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Phiên bản</th>
                        <th>Giá gốc</th>
                        <th>Giá khuyến mãi</th>
                        <th>Thời gian áp dụng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!$ds_phien_ban): ?>
                        <tr>
                            <td colspan="6" class="km-empty">
                                Shop chưa có phiên bản sản phẩm nào.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($ds_phien_ban as $pv): ?>

                        <?php
                        $dang_giam = false;

                        if (
                            $pv['gia_khuyen_mai'] !== null &&
                            $pv['km_tu'] &&
                            $pv['km_den']
                        ) {
                            $now = time();
                            $dang_giam =
                                $now >= strtotime($pv['km_tu']) &&
                                $now <= strtotime($pv['km_den']);
                        }
                        ?>

                        <tr>
                            <td>
                                <div class="km-product-name">
                                    <?= e($pv['ten_san_pham']) ?>
                                </div>

                                <div class="km-muted">
                                    Mã phiên bản: #<?= (int)$pv['phien_ban_id'] ?>
                                </div>
                            </td>

                            <td>
                                <?= $pv['dinh_dang'] === 'ban_in' ? 'Bản in' : 'Điện tử' ?>

                                <?php if ($pv['dinh_dang'] === 'ban_in'): ?>
                                    <div class="km-muted">
                                        Tình trạng:
                                        <?= $pv['tinh_trang'] === 'moi' ? 'Mới' : 'Cũ' ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= tien($pv['gia']) ?>
                            </td>

                            <td>
                                <?php if ($pv['gia_khuyen_mai'] !== null): ?>
                                    <strong style="color:#dc2626">
                                        <?= tien($pv['gia_khuyen_mai']) ?>
                                    </strong>

                                    <div>
                                        <span class="km-badge <?= $dang_giam ? 'km-active' : 'km-inactive' ?>">
                                            <?= $dang_giam ? 'Đang giảm giá' : 'Chưa đến hoặc đã hết hạn' ?>
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <span class="km-muted">Chưa thiết lập</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if ($pv['km_tu'] && $pv['km_den']): ?>
                                    <div>
                                        <?= date('d/m/Y H:i', strtotime($pv['km_tu'])) ?>
                                    </div>
                                    <div class="km-muted">
                                        đến <?= date('d/m/Y H:i', strtotime($pv['km_den'])) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="km-muted">Chưa thiết lập</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <form method="post">
                                    <?= csrf() ?>
                                    <input type="hidden" name="hanh_dong" value="cap_nhat_gia">
                                    <input type="hidden" name="phien_ban_id" value="<?= (int)$pv['phien_ban_id'] ?>">

                                    <label class="km-muted">Giá khuyến mãi (VNĐ)</label>
                                    <input
                                        type="number"
                                        name="gia_khuyen_mai"
                                        min="1"
                                        max="<?= max(1, (int)$pv['gia'] - 1) ?>"
                                        value="<?= $pv['gia_khuyen_mai'] !== null ? (int)$pv['gia_khuyen_mai'] : '' ?>"
                                        placeholder="Nhập giá mới"
                                    >

                                    <label class="km-muted">Bắt đầu</label>
                                    <input
                                        type="datetime-local"
                                        name="km_tu"
                                        value="<?= e(km_hien_thi_ngay($pv['km_tu'])) ?>"
                                    >

                                    <label class="km-muted">Kết thúc</label>
                                    <input
                                        type="datetime-local"
                                        name="km_den"
                                        value="<?= e(km_hien_thi_ngay($pv['km_den'])) ?>"
                                    >

                                    <div class="km-actions">
                                        <button type="submit" class="km-btn km-primary">
                                            Lưu giá
                                        </button>
                                    </div>
                                </form>

                                <?php if ($pv['gia_khuyen_mai'] !== null): ?>
                                    <form method="post" style="margin-top:8px">
                                        <?= csrf() ?>
                                        <input type="hidden" name="hanh_dong" value="cap_nhat_gia">
                                        <input type="hidden" name="phien_ban_id" value="<?= (int)$pv['phien_ban_id'] ?>">
                                        <input type="hidden" name="gia_khuyen_mai" value="">

                                        <button type="submit" class="km-btn km-danger">
                                            Gỡ khuyến mãi
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>