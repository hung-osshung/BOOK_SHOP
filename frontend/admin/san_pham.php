
<?php
require __DIR__ . '/../../backend/admin/san_pham.php';
require __DIR__ . '/../layout/header_admin.php';

$ten_trang_thai = [
    'cho_duyet' => 'Chờ duyệt',
    'dang_ban' => 'Đang bán',
    'tu_choi' => 'Từ chối',
    'an' => 'Đã ẩn',
    'da_xoa' => 'Đã xóa'
];

$mau_trang_thai = [
    'cho_duyet' => 'warning',
    'dang_ban' => 'success',
    'tu_choi' => 'danger',
    'an' => 'secondary',
    'da_xoa' => 'dark'
];

$thong_ke_hien_thi = [
    'tong' => ['Tổng sản phẩm', 'all'],
    'cho_duyet' => ['Chờ duyệt', 'warning'],
    'dang_ban' => ['Đang bán', 'success'],
    'da_an' => ['Đã ẩn', 'secondary'],
    'tu_choi' => ['Từ chối', 'danger'],
    'da_xoa' => ['Đã xóa', 'dark']
];
?>

<style>
.bs-products-page {
    color: var(--text, #1c1917);
}

.bs-products-heading {
    margin-bottom: 24px;
}

.bs-products-heading h2 {
    margin: 0 0 8px;
    font-size: 25px;
    font-weight: 750;
}

.bs-products-heading p {
    margin: 0;
    color: var(--text-secondary, #57534e);
}

.bs-products-stats {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 24px;
}

.bs-products-stat {
    padding: 17px;
    background: var(--surface, #fff);
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 14px;
}

.bs-products-stat small {
    display: block;
    margin-bottom: 10px;
    color: var(--text-secondary, #57534e);
    font-size: 12px;
    font-weight: 650;
}

.bs-products-stat h4 {
    margin: 0;
    font-size: 25px;
    font-weight: 750;
}

.bs-products-stat-value {
    color: var(--primary, #0f766e);
}

.bs-products-filter {
    display: grid;
    grid-template-columns: minmax(220px, 1.5fr) minmax(180px, 1fr) auto auto;
    gap: 12px;
    align-items: center;
    padding: 18px;
    margin-bottom: 24px;
    background: var(--surface, #fff);
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 14px;
}

.bs-products-filter input,
.bs-products-filter select {
    width: 100%;
    min-width: 0;
    height: 42px;
    padding: 0 12px;
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 8px;
    background: #fffdf9;
    color: var(--text, #1c1917);
    font: inherit;
}

.bs-products-filter input:focus,
.bs-products-filter select:focus {
    outline: 2px solid var(--primary-soft, #ccfbf1);
    border-color: var(--primary, #0f766e);
}

.bs-products-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 36px;
    padding: 0 12px;
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 8px;
    background: #fffdf9;
    color: var(--text, #1c1917);
    text-decoration: none;
    font: inherit;
    font-size: 12px;
    font-weight: 650;
    cursor: pointer;
    white-space: nowrap;
}

.bs-products-btn:hover {
    border-color: var(--primary, #0f766e);
}

.bs-products-btn-primary {
    min-height: 40px;
    padding: 0 16px;
    background: var(--primary, #0f766e);
    color: #fffdf9;
    border-color: var(--primary, #0f766e);
    font-size: 13px;
}

.bs-products-btn-primary:hover {
    background: var(--primary-hover, #0d9488);
    color: #fffdf9;
}

.bs-products-btn-info {
    background: #e0f2fe;
    color: #075985;
    border-color: #bae6fd;
}

.bs-products-btn-warning {
    background: #fef3c7;
    color: #92400e;
    border-color: #fde68a;
}

.bs-products-btn-success {
    background: #dcfce7;
    color: #166534;
    border-color: #bbf7d0;
}

.bs-products-btn-danger {
    background: #fee2e2;
    color: #991b1b;
    border-color: #fecaca;
}

.bs-products-section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin: 0 0 14px;
}

.bs-products-section-title h3 {
    margin: 0;
    font-size: 19px;
    font-weight: 750;
}

.bs-products-count {
    color: var(--text-secondary, #57534e);
    font-size: 13px;
}

.bs-products-table-wrap {
    overflow-x: auto;
    background: var(--surface, #fff);
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 14px;
}

.bs-products-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

.bs-products-table th {
    padding: 15px 14px;
    background: var(--bg-soft, #faf8f4);
    color: var(--text-secondary, #57534e);
    font-size: 12px;
    font-weight: 750;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid var(--border, #e7e5e4);
}

.bs-products-table td {
    padding: 15px 14px;
    border-bottom: 1px solid var(--border-soft, #f0eeea);
    font-size: 13px;
    vertical-align: middle;
}

.bs-products-table tbody tr:last-child td {
    border-bottom: 0;
}

.bs-products-table tbody tr:hover {
    background: var(--bg-soft, #faf8f4);
}

.bs-products-id {
    color: var(--text-muted, #a8a29e);
    font-weight: 700;
}

.bs-products-name {
    min-width: 220px;
    font-weight: 700;
}

.bs-products-sub {
    display: inline-block;
    margin-top: 5px;
    color: var(--text-secondary, #57534e);
    font-size: 12px;
    font-weight: 400;
}

.bs-products-muted {
    color: var(--text-secondary, #57534e);
}

.bs-products-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-products-warning {
    background: #fef3c7;
    color: #92400e;
}

.bs-products-success {
    background: #dcfce7;
    color: #166534;
}

.bs-products-danger {
    background: #fee2e2;
    color: #991b1b;
}

.bs-products-secondary {
    background: #efe9dc;
    color: #57534e;
}

.bs-products-dark {
    background: #e7e5e4;
    color: #292524;
}

.bs-products-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
    min-width: 150px;
}

.bs-products-actions form {
    margin: 0;
}

.bs-products-detail {
    background: var(--bg-soft, #faf8f4);
}

.bs-products-detail td {
    padding: 20px;
}

.bs-products-detail-content {
    padding: 16px;
    background: var(--surface, #fff);
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 10px;
    line-height: 1.7;
}

.bs-products-detail-content p {
    margin: 6px 0 12px;
    color: var(--text-secondary, #57534e);
}

.bs-products-empty {
    padding: 36px !important;
    color: var(--text-secondary, #57534e);
    text-align: center;
}

@media (max-width: 1100px) {
    .bs-products-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 800px) {
    .bs-products-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-products-filter input {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .bs-products-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-products-filter {
        grid-template-columns: 1fr;
    }

    .bs-products-filter input {
        grid-column: auto;
    }

    .bs-products-heading h2 {
        font-size: 21px;
    }
}
</style>

<div class="bs-products-page">

    <div class="bs-products-heading">
        <h2>Quản lý sản phẩm</h2>
        <p>Quản lý thông tin, trạng thái và hoạt động của các sản phẩm trong hệ thống.</p>
    </div>

    <div class="bs-products-stats">
        <?php foreach ($thong_ke_hien_thi as $ma => [$ten, $mau]): ?>
            <div class="bs-products-stat">
                <small><?= e($ten) ?></small>
                <h4 class="<?= $mau === 'all' ? 'bs-products-stat-value' : '' ?>">
                    <?= (int)$thong_ke[$ma] ?>
                </h4>
            </div>
        <?php endforeach; ?>
    </div>

    <form method="GET" class="bs-products-filter">
        <input
            type="text"
            name="tu_khoa"
            placeholder="Nhập tên sản phẩm..."
            value="<?= e($tu_khoa) ?>"
        >

        <select name="trang_thai">
            <option value="">Tất cả trạng thái</option>

            <?php foreach ($ten_trang_thai as $ma => $ten): ?>
                <option value="<?= e($ma) ?>"
                    <?= $trang_thai === $ma ? 'selected' : '' ?>>
                    <?= e($ten) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="bs-products-btn bs-products-btn-primary">
            Tìm kiếm
        </button>

        <a href="<?= BASE ?>admin/san_pham.php" class="bs-products-btn">
            Làm mới
        </a>
    </form>

    <div class="bs-products-section-title">
        <h3>Danh sách sản phẩm</h3>
        <span class="bs-products-count">
            <?= count($ds_san_pham) ?> sản phẩm
        </span>
    </div>

    <div class="bs-products-table-wrap">
        <table class="bs-products-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Cửa hàng</th>
                    <th>Đánh giá</th>
                    <th>Lượt bán</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$ds_san_pham): ?>
                    <tr>
                        <td colspan="9" class="bs-products-empty">
                            Không tìm thấy sản phẩm phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($ds_san_pham as $sp): ?>
                    <tr>
                        <td class="bs-products-id">
                            #<?= (int)$sp['id'] ?>
                        </td>

                        <td class="bs-products-name">
                            <?= e($sp['ten']) ?>

                            <?php if ($sp['tac_gia']): ?>
                                <br>
                                <span class="bs-products-sub">
                                    Tác giả: <?= e($sp['tac_gia']) ?>
                                </span>
                            <?php endif; ?>

                            <?php if ($sp['nha_xuat_ban']): ?>
                                <br>
                                <span class="bs-products-sub">
                                    NXB: <?= e($sp['nha_xuat_ban']) ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= e($sp['ten_danh_muc'] ?? 'Chưa phân loại') ?>
                        </td>

                        <td>
                            <?= e($sp['ten_shop'] ?? 'Không xác định') ?>
                        </td>

                        <td>
                            <?= e($sp['diem_tb']) ?>/5
                        </td>

                        <td>
                            <?= (int)$sp['luot_ban'] ?>
                        </td>

                        <td>
                            <span class="bs-products-badge bs-products-<?= e($mau_trang_thai[$sp['trang_thai']] ?? 'secondary') ?>">
                                <?= e($ten_trang_thai[$sp['trang_thai']] ?? $sp['trang_thai']) ?>
                            </span>
                        </td>

                        <td class="bs-products-muted">
                            <?= e($sp['ngay_tao']) ?>
                        </td>

                        <td>
                            <div class="bs-products-actions">
                                <button
                                    type="button"
                                    class="bs-products-btn bs-products-btn-info"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#chiTiet<?= (int)$sp['id'] ?>"
                                >
                                    Chi tiết
                                </button>

                                <?php if ($sp['trang_thai'] === 'dang_ban'): ?>
                                    <form method="POST"
                                        onsubmit="return confirm('Ẩn sản phẩm này?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$sp['id'] ?>">
                                        <input type="hidden" name="hanh_dong" value="an">

                                        <button class="bs-products-btn bs-products-btn-warning">
                                            Ẩn
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if ($sp['trang_thai'] === 'an'): ?>
                                    <form method="POST"
                                        onsubmit="return confirm('Khôi phục sản phẩm này?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$sp['id'] ?>">
                                        <input type="hidden" name="hanh_dong" value="khoi_phuc">

                                        <button class="bs-products-btn bs-products-btn-success">
                                            Khôi phục
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if ($sp['trang_thai'] !== 'da_xoa'): ?>
                                    <form method="POST"
                                        onsubmit="return confirm('Xóa sản phẩm này?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf()) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$sp['id'] ?>">
                                        <input type="hidden" name="hanh_dong" value="xoa">

                                        <button class="bs-products-btn bs-products-btn-danger">
                                            Xóa
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>

                    <tr class="collapse bs-products-detail" id="chiTiet<?= (int)$sp['id'] ?>">
                        <td colspan="9">
                            <div class="bs-products-detail-content">
                                <strong>Mô tả:</strong>
                                <p>
                                    <?= nl2br(e($sp['mo_ta'] ?? 'Chưa có mô tả')) ?>
                                </p>

                                <strong>Năm xuất bản:</strong>
                                <?= e($sp['nam_xuat_ban'] ?? 'Chưa cập nhật') ?>

                                <?php if (!empty($sp['anh'])): ?>
                                    <br>
                                    <strong>Đường dẫn ảnh:</strong>
                                    <?= e($sp['anh']) ?>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
