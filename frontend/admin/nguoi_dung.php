
<?php
require __DIR__ . '/../../backend/admin/nguoi_dung.php';
require __DIR__ . '/../layout/header_admin.php';
?>

<style>
.bs-users-page {
    color: var(--text, #1c1917);
}

.bs-users-heading {
    margin-bottom: 24px;
}

.bs-users-heading h2 {
    margin: 0 0 8px;
    font-size: 25px;
    font-weight: 750;
}

.bs-users-heading p {
    margin: 0;
    color: var(--text-secondary, #57534e);
}

.bs-users-filter {
    display: grid;
    grid-template-columns: minmax(220px, 1.5fr) repeat(2, minmax(150px, 1fr)) auto auto;
    gap: 12px;
    align-items: center;
    padding: 18px;
    margin-bottom: 24px;
    background: var(--surface, #fff);
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 14px;
}

.bs-users-filter input,
.bs-users-filter select {
    width: 100%;
    min-width: 0;
    height: 42px;
    padding: 0 12px;
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 8px;
    background: #fff;
    color: var(--text, #1c1917);
    font: inherit;
}

.bs-users-filter input:focus,
.bs-users-filter select:focus {
    outline: 2px solid var(--primary-soft, #ccfbf1);
    border-color: var(--primary, #0f766e);
}

.bs-users-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 40px;
    padding: 0 16px;
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 8px;
    background: #fff;
    color: var(--text, #1c1917);
    text-decoration: none;
    font: inherit;
    font-weight: 650;
    cursor: pointer;
    white-space: nowrap;
}

.bs-users-btn-primary {
    background: var(--primary, #0f766e);
    color: #fff;
    border-color: var(--primary, #0f766e);
}

.bs-users-btn-primary:hover {
    background: var(--primary-hover, #0d9488);
    color: #fff;
}

.bs-users-btn:hover {
    border-color: var(--primary, #0f766e);
}

.bs-users-section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin: 0 0 14px;
}

.bs-users-section-title h3 {
    margin: 0;
    font-size: 19px;
    font-weight: 750;
}

.bs-users-count {
    color: var(--text-secondary, #57534e);
    font-size: 13px;
}

.bs-users-table-wrap {
    overflow-x: auto;
    background: var(--surface, #fff);
    border: 1px solid var(--border, #e7e5e4);
    border-radius: 14px;
}

.bs-users-table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
}

.bs-users-table th {
    padding: 15px 14px;
    background: var(--bg-soft, #faf8f4);
    color: var(--text-secondary, #57534e);
    font-size: 12px;
    font-weight: 750;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid var(--border, #e7e5e4);
}

.bs-users-table td {
    padding: 15px 14px;
    border-bottom: 1px solid var(--border-soft, #f0eeea);
    font-size: 13px;
    vertical-align: middle;
}

.bs-users-table tbody tr:last-child td {
    border-bottom: 0;
}

.bs-users-table tbody tr:hover {
    background: var(--bg-soft, #faf8f4);
}

.bs-users-id {
    color: var(--text-muted, #a8a29e);
    font-weight: 700;
}

.bs-users-name {
    font-weight: 700;
}

.bs-users-email {
    color: var(--text-secondary, #57534e);
}

.bs-users-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-users-active {
    background: #dcfce7;
    color: #166534;
}

.bs-users-locked {
    background: #fee2e2;
    color: #991b1b;
}

.bs-users-role {
    background: var(--primary-soft, #ccfbf1);
    color: var(--primary-dark, #115e59);
}

.bs-users-action {
    display: flex;
    align-items: center;
    gap: 8px;
}

.bs-users-action form {
    margin: 0;
}

.bs-users-action .bs-users-btn {
    min-height: 34px;
    padding: 0 12px;
    font-size: 12px;
}

.bs-users-self {
    color: var(--text-muted, #a8a29e);
    font-size: 12px;
    white-space: nowrap;
}

.bs-users-empty {
    padding: 36px !important;
    color: var(--text-secondary, #57534e);
    text-align: center;
}

@media (max-width: 1000px) {
    .bs-users-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-users-filter input {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .bs-users-filter {
        grid-template-columns: 1fr;
    }

    .bs-users-filter input {
        grid-column: auto;
    }

    .bs-users-heading h2 {
        font-size: 21px;
    }
}
</style>

<div class="bs-users-page">

    <div class="bs-users-heading">
        <h2>Quản lý người dùng</h2>
        <p>Quản lý tài khoản người mua, người bán và quản trị viên trong hệ thống.</p>
    </div>

    <form method="get" class="bs-users-filter">
        <input
            type="text"
            name="tu_khoa"
            placeholder="Tìm theo tên hoặc email..."
            value="<?= e($tu_khoa) ?>"
        >

        <select name="vai_tro">
            <option value="">Tất cả vai trò</option>
            <option value="nguoi_mua" <?= $vai_tro === 'nguoi_mua' ? 'selected' : '' ?>>Người mua</option>
            <option value="nguoi_ban" <?= $vai_tro === 'nguoi_ban' ? 'selected' : '' ?>>Người bán</option>
            <option value="admin" <?= $vai_tro === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>

        <select name="trang_thai">
            <option value="">Tất cả trạng thái</option>
            <option value="hoat_dong" <?= $trang_thai === 'hoat_dong' ? 'selected' : '' ?>>Hoạt động</option>
            <option value="bi_khoa" <?= $trang_thai === 'bi_khoa' ? 'selected' : '' ?>>Bị khóa</option>
        </select>

        <button type="submit" class="bs-users-btn bs-users-btn-primary">
            Tìm kiếm
        </button>

        <a href="nguoi_dung.php" class="bs-users-btn">Làm mới</a>
    </form>

    <div class="bs-users-section-title">
        <h3>Danh sách người dùng</h3>
        <span class="bs-users-count">
            <?= count($ds) ?> tài khoản
        </span>
    </div>

    <div class="bs-users-table-wrap">
        <table class="bs-users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$ds): ?>
                    <tr>
                        <td colspan="8" class="bs-users-empty">
                            Không tìm thấy người dùng phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($ds as $r): ?>
                    <tr>
                        <td class="bs-users-id">
                            #<?= (int)$r['id'] ?>
                        </td>

                        <td class="bs-users-name">
                            <?= e($r['ho_ten']) ?>
                        </td>

                        <td class="bs-users-email">
                            <?= e($r['email']) ?>
                        </td>

                        <td>
                            <?= e($r['so_dien_thoai'] ?? '') ?>
                        </td>

                        <td>
                            <span class="bs-users-badge bs-users-role">
                                <?= e($r['vai_tro']) ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($r['trang_thai'] === 'hoat_dong'): ?>
                                <span class="bs-users-badge bs-users-active">
                                    Hoạt động
                                </span>
                            <?php else: ?>
                                <span class="bs-users-badge bs-users-locked">
                                    Bị khóa
                                </span>
                            <?php endif; ?>
                        </td>

                        <td><?= e($r['ngay_tao']) ?></td>

                        <td>
                            <div class="bs-users-action">
                                <?php if ((int)$r['id'] !== (int)$u['id']): ?>
                                    <form method="post">
                                        <?= csrf() ?>

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$r['id'] ?>"
                                        >

                                        <?php if ($r['trang_thai'] === 'hoat_dong'): ?>
                                            <button
                                                class="bs-users-btn"
                                                name="v"
                                                value="bi_khoa"
                                                onclick="return confirm('Bạn muốn khóa tài khoản này?')"
                                            >
                                                Khóa
                                            </button>
                                        <?php else: ?>
                                            <button
                                                class="bs-users-btn bs-users-btn-primary"
                                                name="v"
                                                value="hoat_dong"
                                                onclick="return confirm('Bạn muốn mở khóa tài khoản này?')"
                                            >
                                                Mở khóa
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <span class="bs-users-self">Tài khoản của bạn</span>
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
