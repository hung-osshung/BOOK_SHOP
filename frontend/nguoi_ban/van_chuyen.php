
<?php
require_once __DIR__ . '/../../backend/nguoi_ban/van_chuyen.php';
require_once __DIR__ . '/../layout/header.php';

function nhan_van_chuyen($status) {
    $labels = [
        'da_tao' => 'Đã tạo vận đơn',
        'cho_lay_hang' => 'Chờ lấy hàng',
        'dang_lay_hang' => 'Đang lấy hàng',
        'dang_giao' => 'Đang giao',
        'da_giao' => 'Đã giao',
        'giao_that_bai' => 'Giao hàng thất bại',
        'hoan_hang' => 'Hoàn hàng'
    ];

    return $labels[$status] ?? $status;
}

function nhan_don_hang_vc($status) {
    $labels = [
        'dang_dong_goi' => 'Đang đóng gói',
        'dang_giao' => 'Đang giao',
        'da_giao' => 'Đã giao',
        'hoan_thanh' => 'Hoàn thành',
        'da_huy' => 'Đã hủy',
        'tra_hang' => 'Trả hàng'
    ];

    return $labels[$status] ?? $status;
}
?>

<style>
.vc-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px;
}
.vc-title {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 8px;
}
.vc-subtitle {
    color: #777;
    margin-bottom: 22px;
}
.vc-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 22px;
}
.vc-stat {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 18px;
}
.vc-stat span {
    display: block;
    color: #777;
    font-size: 13px;
    margin-bottom: 8px;
}
.vc-stat strong {
    font-size: 24px;
}
.vc-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}
.vc-card h3 {
    margin: 0 0 16px;
    font-size: 18px;
}
.vc-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}
.vc-filter input,
.vc-filter select,
.vc-form input,
.vc-form select,
.vc-form textarea {
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 10px 12px;
    min-height: 40px;
}
.vc-filter input {
    flex: 1;
    min-width: 200px;
}
.vc-btn {
    display: inline-block;
    border: 0;
    border-radius: 8px;
    padding: 10px 14px;
    cursor: pointer;
    text-decoration: none;
    font-weight: 600;
}
.vc-primary {
    background: #2563eb;
    color: white;
}
.vc-secondary {
    background: #e5e7eb;
    color: #222;
}
.vc-table-wrap {
    overflow-x: auto;
}
.vc-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}
.vc-table th,
.vc-table td {
    padding: 13px 12px;
    border-bottom: 1px solid #eee;
    text-align: left;
    vertical-align: middle;
}
.vc-table th {
    background: #f9fafb;
    font-size: 13px;
    color: #555;
}
.vc-status {
    display: inline-block;
    padding: 5px 9px;
    background: #eff6ff;
    color: #1d4ed8;
    border-radius: 20px;
    font-size: 12px;
    white-space: nowrap;
}
.vc-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}
.vc-form select {
    min-width: 180px;
}
.vc-info {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.vc-info div {
    padding: 12px;
    background: #f9fafb;
    border-radius: 8px;
}
.vc-info small {
    display: block;
    color: #777;
    margin-bottom: 5px;
}
.vc-alert {
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 16px;
    background: #ecfdf5;
    color: #047857;
}
.vc-error {
    background: #fef2f2;
    color: #b91c1c;
}
.vc-empty {
    padding: 25px;
    text-align: center;
    color: #777;
}
.vc-back {
    display: inline-block;
    margin-bottom: 16px;
    text-decoration: none;
}
@media(max-width: 750px) {
    .vc-container { padding: 14px; }
    .vc-stats { grid-template-columns: repeat(2, 1fr); }
    .vc-info { grid-template-columns: 1fr; }
}
</style>

<div class="vc-container">

    <div class="vc-title">Quản lý vận chuyển</div>
    <div class="vc-subtitle">
        Theo dõi vận đơn và cập nhật tình trạng giao hàng của shop.
    </div>

    <?php if ($thong_bao): ?>
        <div class="vc-alert">
            <?= e($thong_bao) ?>
        </div>
    <?php endif; ?>

    <?php if ($loi): ?>
        <div class="vc-alert vc-error">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <div class="vc-stats">
        <div class="vc-stat">
            <span>Tổng đơn vận chuyển</span>
            <strong><?= (int)$thong_ke['tong_don'] ?></strong>
        </div>

        <div class="vc-stat">
            <span>Đơn cần xử lý</span>
            <strong><?= (int)$thong_ke['can_xu_ly'] ?></strong>
        </div>

        <div class="vc-stat">
            <span>Đã có vận đơn</span>
            <strong><?= (int)$thong_ke['da_co_van_don'] ?></strong>
        </div>

        <div class="vc-stat">
            <span>Vận đơn đã giao</span>
            <strong><?= (int)$thong_ke['da_giao'] ?></strong>
        </div>
    </div>

    <?php if ($detail): ?>
        <a class="vc-back" href="<?= BASE ?>/nguoi_ban/van_chuyen.php">
            ← Quay lại danh sách vận chuyển
        </a>

        <div class="vc-card">
            <h3>Thông tin đơn hàng #<?= (int)$detail['id'] ?></h3>

            <div class="vc-info">
                <div>
                    <small>Người nhận</small>
                    <strong><?= e($detail['nguoi_nhan'] ?? '—') ?></strong>
                </div>

                <div>
                    <small>Số điện thoại</small>
                    <strong><?= e($detail['so_dien_thoai'] ?? '—') ?></strong>
                </div>

                <div>
                    <small>Địa chỉ giao hàng</small>
                    <strong><?= e($detail['dia_chi_giao'] ?? 'Không có địa chỉ giao hàng') ?></strong>
                </div>

                <div>
                    <small>Trạng thái đơn hàng</small>
                    <strong><?= e(nhan_don_hang_vc($detail['trang_thai'])) ?></strong>
                </div>

                <div>
                    <small>Tổng tiền</small>
                    <strong><?= tien($detail['tong_tien']) ?></strong>
                </div>

                <div>
                    <small>Ngày tạo</small>
                    <strong><?= e($detail['ngay_tao']) ?></strong>
                </div>
            </div>
        </div>

        <div class="vc-card">
            <h3>Sản phẩm trong đơn</h3>

            <div class="vc-table-wrap">
                <table class="vc-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Loại</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= e($item['ten_san_pham']) ?></td>
                            <td>
                                <?= $item['dinh_dang'] === 'ban_in'
                                    ? 'Bản in'
                                    : 'Điện tử' ?>
                            </td>
                            <td><?= tien($item['don_gia']) ?></td>
                            <td><?= (int)$item['so_luong'] ?></td>
                            <td>
                                <?= tien(
                                    (float)$item['don_gia'] *
                                    (int)$item['so_luong']
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$items): ?>
                        <tr>
                            <td colspan="5" class="vc-empty">
                                Không có sản phẩm trong đơn.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="vc-card">
            <h3>Thông tin vận đơn</h3>

            <?php if (!$van_don): ?>

                <?php if (in_array($detail['trang_thai'], ['dang_dong_goi', 'dang_giao'], true)): ?>

                    <form method="POST" class="vc-form">
                        <?= csrf() ?>

                        <input type="hidden" name="action" value="tao_van_don">
                        <input type="hidden" name="don_hang_id" value="<?= (int)$detail['id'] ?>">

                        <select name="don_vi_id" required>
                            <option value="">-- Chọn đơn vị vận chuyển --</option>

                            <?php foreach ($ds_don_vi as $dv): ?>
                                <option value="<?= (int)$dv['id'] ?>">
                                    <?= e($dv['ten']) ?>
                                    - <?= tien($dv['phi_co_ban']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button class="vc-btn vc-primary" type="submit">
                            Tạo vận đơn
                        </button>
                    </form>

                <?php else: ?>

                    <div class="vc-empty">
                        Đơn hàng cần được chuyển sang trạng thái đóng gói
                        trước khi tạo vận đơn.
                    </div>

                <?php endif; ?>

            <?php else: ?>

                <div class="vc-info">
                    <div>
                        <small>Mã vận đơn</small>
                        <strong><?= e($van_don['ma_van_don']) ?></strong>
                    </div>

                    <div>
                        <small>Đơn vị vận chuyển</small>
                        <strong><?= e($van_don['ten_don_vi']) ?></strong>
                    </div>

                    <div>
                        <small>Trạng thái vận chuyển</small>
                        <strong>
                            <?= e(nhan_van_chuyen($van_don['trang_thai'])) ?>
                        </strong>
                    </div>

                    <div>
                        <small>Ngày tạo vận đơn</small>
                        <strong><?= e($van_don['ngay_tao']) ?></strong>
                    </div>
                </div>

                <hr style="border:0;border-top:1px solid #eee;margin:20px 0;">

                <?php if (!in_array($van_don['trang_thai'], ['da_giao', 'hoan_hang'], true)): ?>

                    <form method="POST" class="vc-form">
                        <?= csrf() ?>

                        <input type="hidden" name="action" value="cap_nhat_van_don">
                        <input type="hidden" name="don_hang_id" value="<?= (int)$detail['id'] ?>">
                        <input type="hidden" name="van_don_id" value="<?= (int)$van_don['id'] ?>">

                        <select name="trang_thai_van_don" required>
                            <option value="">-- Cập nhật trạng thái --</option>

                            <?php foreach ($nhan_trang_thai_vd as $key => $label): ?>
                                <?php if ($key !== $van_don['trang_thai']): ?>
                                    <option value="<?= e($key) ?>">
                                        <?= e($label) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>

                        <button class="vc-btn vc-primary" type="submit">
                            Cập nhật vận đơn
                        </button>
                    </form>

                <?php else: ?>

                    <div class="vc-empty">
                        Vận đơn đã kết thúc, không thể cập nhật thêm.
                    </div>

                <?php endif; ?>

            <?php endif; ?>
        </div>

        <div class="vc-card">
            <h3>Lịch sử đơn hàng</h3>

            <?php if ($history): ?>
                <div class="vc-table-wrap">
                    <table class="vc-table">
                        <thead>
                            <tr>
                                <th>Thời gian</th>
                                <th>Trạng thái đơn</th>
                                <th>Ghi chú</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php foreach ($history as $h): ?>
                            <tr>
                                <td><?= e($h['ngay_tao']) ?></td>
                                <td><?= e(nhan_don_hang_vc($h['trang_thai'])) ?></td>
                                <td><?= e($h['ghi_chu'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="vc-empty">Chưa có lịch sử.</div>
            <?php endif; ?>
        </div>

    <?php else: ?>

        <div class="vc-card">
            <h3>Danh sách đơn hàng vận chuyển</h3>

            <form method="GET" class="vc-filter">
                <input
                    type="text"
                    name="tu_khoa"
                    placeholder="Tìm mã đơn, người nhận, số điện thoại, mã vận đơn..."
                    value="<?= e($tu_khoa) ?>"
                >

                <select name="trang_thai">
                    <option value="">Tất cả trạng thái</option>
                    <option value="dang_dong_goi" <?= $trang_thai === 'dang_dong_goi' ? 'selected' : '' ?>>
                        Đang đóng gói
                    </option>
                    <option value="dang_giao" <?= $trang_thai === 'dang_giao' ? 'selected' : '' ?>>
                        Đang giao
                    </option>
                    <option value="da_giao" <?= $trang_thai === 'da_giao' ? 'selected' : '' ?>>
                        Đã giao
                    </option>
                    <option value="hoan_thanh" <?= $trang_thai === 'hoan_thanh' ? 'selected' : '' ?>>
                        Hoàn thành
                    </option>
                </select>

                <button class="vc-btn vc-primary" type="submit">
                    Tìm kiếm
                </button>

                <a class="vc-btn vc-secondary" href="<?= BASE ?>/nguoi_ban/van_chuyen.php">
                    Đặt lại
                </a>
            </form>

            <div class="vc-table-wrap">
                <table class="vc-table">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Người nhận</th>
                            <th>Số điện thoại</th>
                            <th>Trạng thái đơn</th>
                            <th>Đơn vị vận chuyển</th>
                            <th>Mã vận đơn</th>
                            <th>Trạng thái giao hàng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($ds as $d): ?>
                        <tr>
                            <td>#<?= (int)$d['id'] ?></td>

                            <td><?= e($d['nguoi_nhan'] ?? '—') ?></td>

                            <td><?= e($d['so_dien_thoai'] ?? '—') ?></td>

                            <td>
                                <span class="vc-status">
                                    <?= e(nhan_don_hang_vc($d['trang_thai'])) ?>
                                </span>
                            </td>

                            <td><?= e($d['ten_don_vi'] ?? 'Chưa chọn') ?></td>

                            <td><?= e($d['ma_van_don'] ?? 'Chưa có') ?></td>

                            <td>
                                <?= $d['trang_thai_van_don']
                                    ? e(nhan_van_chuyen($d['trang_thai_van_don']))
                                    : 'Chưa tạo vận đơn' ?>
                            </td>

                            <td>
                                <a
                                    class="vc-btn vc-primary"
                                    href="<?= BASE ?>/nguoi_ban/van_chuyen.php?id=<?= (int)$d['id'] ?>"
                                >
                                    Chi tiết
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$ds): ?>
                        <tr>
                            <td colspan="8" class="vc-empty">
                                Chưa có đơn hàng phù hợp.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
