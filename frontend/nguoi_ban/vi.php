
<?php
require_once __DIR__ . '/../../backend/core/app.php';
yeu_cau_vai_tro(['nguoi_ban']);

require __DIR__ . '/../layout/header.php';

$api = __DIR__ . '/../../backend/nguoi_ban/vi.php';
require $api;

function hien_thi_trang_thai_rut($trang_thai) {
    return match ($trang_thai) {
        'cho_duyet' => 'Chờ duyệt',
        'da_chuyen' => 'Đã chuyển',
        'tu_choi' => 'Từ chối',
        default => $trang_thai
    };
}
?>

<style>
.vi-container {
    max-width: 1100px;
    margin: 25px auto;
}
.vi-header {
    margin-bottom: 25px;
}
.vi-header h2 {
    font-weight: 700;
}
.vi-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}
.vi-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 22px;
}
.vi-card small {
    color: #6b7280;
}
.vi-card h3 {
    margin-top: 12px;
    font-weight: 700;
}
.vi-section {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 22px;
    margin-bottom: 22px;
}
.vi-section h4 {
    font-weight: 700;
    margin-bottom: 18px;
}
.vi-table {
    width: 100%;
    border-collapse: collapse;
}
.vi-table th, .vi-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    text-align: left;
}
.vi-table th {
    background: #f8fafc;
}
.vi-empty {
    text-align: center;
    color: #888;
    padding: 22px;
}
.vi-form {
    max-width: 600px;
}
.vi-form input, .vi-form select {
    margin-bottom: 12px;
}
</style>

<div class="vi-container">

    <div class="vi-header">
        <h2>Ví người bán</h2>
        <p class="text-muted">
            Quản lý số dư, tài khoản ngân hàng và yêu cầu rút tiền.
        </p>
    </div>

    <?php if ($loi): ?>
        <div class="alert alert-danger">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <div class="vi-cards">
        <div class="vi-card">
            <small>Tiền đang chờ</small>
            <h3><?= tien($vi['so_du_cho'] ?? 0) ?></h3>
        </div>

        <div class="vi-card">
            <small>Tiền khả dụng</small>
            <h3><?= tien($vi['so_du_kha_dung'] ?? 0) ?></h3>
        </div>

        <div class="vi-card">
            <small>Yêu cầu rút đang chờ</small>
            <?php
            $tong_cho = 0;
            foreach ($ds_rut_tien as $r) {
                if ($r['trang_thai'] === 'cho_duyet') {
                    $tong_cho += (float)$r['so_tien'];
                }
            }
            ?>
            <h3><?= tien($tong_cho) ?></h3>
        </div>
    </div>

    <!-- TÀI KHOẢN NGÂN HÀNG -->
    <div class="vi-section">
        <h4>Tài khoản ngân hàng</h4>

        <?php if ($ds_ngan_hang): ?>
            <div class="table-responsive">
                <table class="vi-table">
                    <thead>
                        <tr>
                            <th>Ngân hàng</th>
                            <th>Số tài khoản</th>
                            <th>Chủ tài khoản</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ds_ngan_hang as $n): ?>
                            <tr>
                                <td><?= e($n['ngan_hang']) ?></td>
                                <td><?= e($n['so_tai_khoan']) ?></td>
                                <td><?= e($n['chu_tai_khoan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="vi-empty">Chưa có tài khoản ngân hàng.</p>
        <?php endif; ?>

        <hr>

        <h5>Thêm tài khoản ngân hàng</h5>

        <form method="POST" class="vi-form">
            <?= csrf() ?>
            <input type="hidden" name="hanh_dong" value="luu_ngan_hang">

            <input
                type="text"
                name="ngan_hang"
                class="form-control"
                placeholder="Tên ngân hàng"
                required
            >

            <input
                type="text"
                name="so_tai_khoan"
                class="form-control"
                placeholder="Số tài khoản"
                required
            >

            <input
                type="text"
                name="chu_tai_khoan"
                class="form-control"
                placeholder="Tên chủ tài khoản"
                required
            >

            <button class="btn btn-primary" type="submit">
                Thêm tài khoản
            </button>
        </form>
    </div>

    <!-- RÚT TIỀN -->
    <div class="vi-section">
        <h4>Yêu cầu rút tiền</h4>

        <?php if ($ds_ngan_hang): ?>
            <form method="POST" class="vi-form">
                <?= csrf() ?>
                <input type="hidden" name="hanh_dong" value="rut_tien">

                <label class="form-label">Số tiền muốn rút</label>
                <input
                    type="number"
                    name="so_tien"
                    class="form-control"
                    min="1"
                    max="<?= max(0, (float)$vi['so_du_kha_dung'] - $tong_cho) ?>"
                    placeholder="Nhập số tiền"
                    required
                >

                <label class="form-label">Tài khoản nhận tiền</label>
                <select name="tai_khoan_id" class="form-select" required>
                    <option value="">-- Chọn tài khoản --</option>
                    <?php foreach ($ds_ngan_hang as $n): ?>
                        <option value="<?= (int)$n['id'] ?>">
                            <?= e($n['ngan_hang']) ?>
                            - <?= e($n['so_tai_khoan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button
                    type="submit"
                    class="btn btn-success"
                    <?= ((float)$vi['so_du_kha_dung'] - $tong_cho <= 0) ? 'disabled' : '' ?>
                >
                    Gửi yêu cầu rút tiền
                </button>
            </form>
        <?php else: ?>
            <div class="alert alert-warning">
                Vui lòng thêm tài khoản ngân hàng trước khi rút tiền.
            </div>
        <?php endif; ?>
    </div>

    <!-- LỊCH SỬ RÚT TIỀN -->
    <div class="vi-section">
        <h4>Lịch sử yêu cầu rút tiền</h4>

        <?php if ($ds_rut_tien): ?>
            <div class="table-responsive">
                <table class="vi-table">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Số tiền</th>
                            <th>Ngân hàng</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ds_rut_tien as $r): ?>
                            <tr>
                                <td>#<?= (int)$r['id'] ?></td>
                                <td><?= tien($r['so_tien']) ?></td>
                                <td>
                                    <?= e($r['ngan_hang']) ?><br>
                                    <small><?= e($r['so_tai_khoan']) ?></small>
                                </td>
                                <td>
                                    <?php
                                    $mau = [
                                        'cho_duyet' => 'warning',
                                        'da_chuyen' => 'success',
                                        'tu_choi' => 'danger'
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $mau[$r['trang_thai']] ?? 'secondary' ?>">
                                        <?= e(hien_thi_trang_thai_rut($r['trang_thai'])) ?>
                                    </span>
                                </td>
                                <td><?= e($r['ngay_tao']) ?></td>
                                <td><?= e($r['ly_do'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="vi-empty">Chưa có yêu cầu rút tiền.</p>
        <?php endif; ?>
    </div>

    <!-- LỊCH SỬ GIAO DỊCH -->
    <div class="vi-section">
        <h4>Lịch sử giao dịch ví</h4>

        <?php if ($ds_giao_dich): ?>
            <div class="table-responsive">
                <table class="vi-table">
                    <thead>
                        <tr>
                            <th>Mã giao dịch</th>
                            <th>Loại</th>
                            <th>Số tiền</th>
                            <th>Ngày giao dịch</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ds_giao_dich as $gd): ?>
                            <tr>
                                <td>#<?= (int)$gd['id'] ?></td>
                                <td><?= e($gd['loai']) ?></td>
                                <td class="<?= $gd['so_tien'] < 0 ? 'text-danger' : 'text-success' ?>">
                                    <?= tien($gd['so_tien']) ?>
                                </td>
                                <td><?= e($gd['ngay_tao']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="vi-empty">Chưa có giao dịch nào.</p>
        <?php endif; ?>
    </div>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
