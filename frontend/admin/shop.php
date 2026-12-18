
<?php
require __DIR__ . '/../../backend/admin/shop.php';
require __DIR__ . '/../layout/header_admin.php';

$ten_trang_thai = [
    'cho_duyet' => 'Chờ duyệt',
    'hoat_dong' => 'Hoạt động',
    'tu_choi' => 'Từ chối',
    'tam_khoa' => 'Tạm khóa'
];

$mau_trang_thai = [
    'cho_duyet' => 'warning',
    'hoat_dong' => 'active',
    'tu_choi' => 'danger',
    'tam_khoa' => 'locked'
];
?>

<style>
.bs-shops-page {
    color: var(--text, #1c1917);
}

.bs-shops-heading {
    margin-bottom: 24px;
}

.bs-shops-heading h2 {
    margin: 0 0 8px;
    font-size: 25px;
    font-weight: 750;
}

.bs-shops-heading p {
    margin: 0;
    color: var(--text-secondary, #57534e);
}

.bs-shops-filter {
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

.bs-shops-filter input,
.bs-shops-filter select {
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

.bs-shops-filter input:focus,
.bs-shops-filter select:focus {
    outline: 2px solid var(--primary-soft, #ccfbf1);
    border-color: var(--primary, #0f766e);
}

.bs-shops-btn {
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

.bs-shops-btn:hover {
    border-color: var(--primary, #0f766e);
}

.bs-shops-btn-primary {
    min-height: 40px;
    padding: 0 16px;
    background: var(--primary, #0f766e);
    color: #fffdf9;
    border-color: var(--primary, #0f766e);
    font-size: 13px;
}

.bs-shops-btn-primary:hover {
    background: var(--primary-hover, #0d9488);
    color: #fffdf9;
}

.bs-shops-btn-danger {
    background: #fee2e2;
    color: #991b1b;
    border-color: #fecaca;
}

.bs-shops-btn-warning {
    background: #fef3c7;
    color: #92400e;
    border-color: #fde68a;
}

.bs-shops-section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin: 0 0 14px;
}

.bs-shops-section-title h3 {
    margin: 0;
    font-size: 19px;
    font-weight: 750;
}

.bs-shops-count {
    color: var(--text-secondary, #57534e);
    font-size: 13px;
}

.bs-shops-table-wrap {
    overflow-x: auto;
    background: var(--surface, #fff);
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 14px;
}

.bs-shops-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

.bs-shops-table th {
    padding: 15px 14px;
    background: var(--bg-soft, #faf8f4);
    color: var(--text-secondary, #57534e);
    font-size: 12px;
    font-weight: 750;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid var(--border, #e7e5e4);
}

.bs-shops-table td {
    padding: 15px 14px;
    border-bottom: 1px solid var(--border-soft, #f0eeea);
    font-size: 13px;
    vertical-align: middle;
}

.bs-shops-table tbody tr:last-child td {
    border-bottom: 0;
}

.bs-shops-table tbody tr:hover {
    background: var(--bg-soft, #faf8f4);
}

.bs-shops-id {
    color: var(--text-muted, #a8a29e);
    font-weight: 700;
}

.bs-shops-name {
    font-weight: 700;
}

.bs-shops-email,
.bs-shops-address {
    color: var(--text-secondary, #57534e);
}

.bs-shops-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-shops-warning {
    background: #fef3c7;
    color: #92400e;
}

.bs-shops-active {
    background: #dcfce7;
    color: #166534;
}

.bs-shops-danger {
    background: #fee2e2;
    color: #991b1b;
}

.bs-shops-locked {
    background: #efe9dc;
    color: #57534e;
}

.bs-shops-reason {
    max-width: 200px;
    color: var(--text-secondary, #57534e);
    overflow-wrap: anywhere;
}

.bs-shops-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    min-width: 180px;
}

.bs-shops-actions form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
    width: 100%;
    margin: 0;
}

.bs-shops-actions input[type="text"] {
    width: 100%;
    min-width: 120px;
    height: 35px;
    padding: 0 9px;
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 7px;
    font: inherit;
    font-size: 12px;
}

.bs-shops-empty {
    padding: 36px !important;
    color: var(--text-secondary, #57534e);
    text-align: center;
}

@media (max-width: 800px) {
    .bs-shops-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-shops-filter input {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .bs-shops-filter {
        grid-template-columns: 1fr;
    }

    .bs-shops-filter input {
        grid-column: auto;
    }

    .bs-shops-heading h2 {
        font-size: 21px;
    }
}
</style>

<div class="bs-shops-page">

    <div class="bs-shops-heading">
        <h2>Quản lý cửa hàng</h2>
        <p>Quản lý thông tin, trạng thái và hoạt động của các cửa hàng trong hệ thống.</p>
    </div>

    <form method="get" class="bs-shops-filter">
        <input
            type="text"
            name="tu_khoa"
            placeholder="Tìm tên shop, chủ shop hoặc email..."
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

        <button type="submit" class="bs-shops-btn bs-shops-btn-primary">
            Tìm kiếm
        </button>

        <a href="shop.php" class="bs-shops-btn">Làm mới</a>
    </form>

    <div class="bs-shops-section-title">
        <h3>Danh sách cửa hàng</h3>
        <span class="bs-shops-count">
            <?= count($ds) ?> cửa hàng
        </span>
    </div>

    <div class="bs-shops-table-wrap">
        <table class="bs-shops-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên shop</th>
                    <th>Chủ shop</th>
                    <th>Email</th>
                    <th>Địa chỉ lấy hàng</th>
                    <th>Trạng thái</th>
                    <th>Lý do</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$ds): ?>
                    <tr>
                        <td colspan="8" class="bs-shops-empty">
                            Không tìm thấy cửa hàng phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($ds as $r): ?>
                    <tr>
                        <td class="bs-shops-id">
                            #<?= (int)$r['id'] ?>
                        </td>

                        <td class="bs-shops-name">
                            <?= e($r['ten_shop']) ?>
                        </td>

                        <td>
                            <?= e($r['ho_ten']) ?>
                        </td>

                        <td class="bs-shops-email">
                            <?= e($r['email']) ?>
                        </td>

                        <td class="bs-shops-address">
                            <?= e($r['dia_chi_lay_hang']) ?>
                        </td>

                        <td>
                            <span class="bs-shops-badge bs-shops-<?= e($mau_trang_thai[$r['trang_thai']] ?? 'locked') ?>">
                                <?= e($ten_trang_thai[$r['trang_thai']] ?? $r['trang_thai']) ?>
                            </span>
                        </td>

                        <td class="bs-shops-reason">
                            <?= e($r['ly_do'] ?? '') ?>
                        </td>

                        <td>
                            <div class="bs-shops-actions">

                                <?php if ($r['trang_thai'] === 'cho_duyet'): ?>
                                    <form method="post">
                                        <?= csrf() ?>
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <button class="bs-shops-btn bs-shops-btn-primary"
                                            name="v" value="hoat_dong">
                                            Duyệt
                                        </button>
                                    </form>

                                    <form method="post"
                                        onsubmit="return confirm('Từ chối shop này?')">
                                        <?= csrf() ?>
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <input type="hidden" name="v" value="tu_choi">
                                        <input type="text" name="ly_do"
                                            placeholder="Lý do từ chối" required>
                                        <button class="bs-shops-btn bs-shops-btn-danger">
                                            Từ chối
                                        </button>
                                    </form>

                                <?php elseif ($r['trang_thai'] === 'hoat_dong'): ?>
                                    <form method="post"
                                        onsubmit="return confirm('Tạm khóa shop này?')">
                                        <?= csrf() ?>
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <input type="hidden" name="v" value="tam_khoa">
                                        <input type="text" name="ly_do"
                                            placeholder="Lý do tạm khóa" required>
                                        <button class="bs-shops-btn bs-shops-btn-warning">
                                            Tạm khóa
                                        </button>
                                    </form>

                                <?php elseif ($r['trang_thai'] === 'tam_khoa'): ?>
                                    <form method="post"
                                        onsubmit="return confirm('Mở lại shop này?')">
                                        <?= csrf() ?>
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <button class="bs-shops-btn bs-shops-btn-primary"
                                            name="v" value="hoat_dong">
                                            Mở lại
                                        </button>
                                    </form>

                                <?php else: ?>
                                    <span class="bs-shops-count">Không có thao tác</span>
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
