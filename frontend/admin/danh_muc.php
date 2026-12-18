
<?php
require_once __DIR__ . '/../../backend/core/app.php';
yeu_cau_vai_tro(['admin']);

require_once __DIR__ . '/../../backend/admin/danh_muc.php';

require __DIR__ . '/../layout/header_admin.php';
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN CATEGORY
========================================================= */
.bs-category-page {
    max-width: 1250px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-category-page * {
    box-sizing: border-box;
}

.bs-category-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 25px;
}

.bs-category-heading h2 {
    margin: 0 0 7px;
    font-size: 25px;
    font-weight: 750;
    color: #1c1917;
}

.bs-category-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
}

.bs-category-heading small {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 13px;
    border: 1px solid #d5e8e4;
    border-radius: 30px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 12px;
    font-weight: 700;
}

.bs-category-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}

.bs-category-stat {
    position: relative;
    overflow: hidden;
    padding: 20px 22px;
    background: #fffdf9;
    border: 1px solid #e7e5e4;
    border-radius: 13px;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-category-stat-label {
    display: block;
    color: #78716c;
    font-size: 13px;
    font-weight: 600;
}

.bs-category-stat-value {
    display: block;
    margin-top: 8px;
    color: #1c1917;
    font-size: 29px;
    font-weight: 750;
}

.bs-category-stat-icon {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    width: 43px;
    height: 43px;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 20px;
}

.bs-category-card {
    margin-bottom: 22px;
    padding: 22px;
    background: #fffdf9;
    border: 1px solid #e7e5e4;
    border-radius: 13px;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-category-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 19px;
}

.bs-category-card-header h4 {
    margin: 0;
    color: #292524;
    font-size: 16px;
    font-weight: 750;
}

.bs-category-card-header p {
    margin: 5px 0 0;
    color: #a8a29e;
    font-size: 12px;
}

.bs-category-form-grid {
    display: grid;
    grid-template-columns: 1.2fr 1.2fr auto;
    align-items: end;
    gap: 15px;
}

.bs-category-field label {
    display: block;
    margin-bottom: 8px;
    color: #57534e;
    font-size: 13px;
    font-weight: 650;
}

.bs-category-field input,
.bs-category-field select,
.bs-category-search input,
.bs-category-edit-input,
.bs-category-edit-select {
    width: 100%;
    min-height: 42px;
    padding: 9px 12px;
    border: 1px solid #e7e5e4;
    border-radius: 8px;
    outline: none;
    background: #fffdf9;
    color: #292524;
    font-size: 13px;
    transition: border-color .2s, box-shadow .2s;
}

.bs-category-field input:focus,
.bs-category-field select:focus,
.bs-category-search input:focus,
.bs-category-edit-input:focus,
.bs-category-edit-select:focus {
    border-color: #0f766e;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, .09);
}

.bs-category-btn {
    display: inline-flex;
    min-height: 38px;
    padding: 9px 14px;
    justify-content: center;
    align-items: center;
    gap: 6px;
    border: 1px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
    white-space: nowrap;
}

.bs-category-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.96);
}

.bs-category-btn-primary {
    background: #0f766e;
    color: #fffdf9;
}

.bs-category-btn-secondary {
    background: #efe9dc;
    border-color: #e7e5e4;
    color: #57534e;
}

.bs-category-btn-warning {
    background: #fffbeb;
    border-color: #fde68a;
    color: #a16207;
}

.bs-category-btn-danger {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

.bs-category-btn-save {
    background: #ecfdf5;
    border-color: #a7f3d0;
    color: #047857;
}

.bs-category-search {
    display: flex;
    gap: 10px;
}

.bs-category-search input {
    flex: 1;
}

.bs-category-alert {
    margin-bottom: 20px;
    padding: 13px 16px;
    border: 1px solid #fecaca;
    border-radius: 9px;
    background: #fef2f2;
    color: #b91c1c;
    font-size: 13px;
}

.bs-category-table-wrap {
    overflow-x: auto;
    border: 1px solid #ece6d9ae6;
    border-radius: 10px;
}

.bs-category-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

.bs-category-table th {
    padding: 14px 13px;
    background: #fafaf9;
    border-bottom: 1px solid #e7e5e4;
    color: #78716c;
    font-size: 11px;
    font-weight: 750;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: .35px;
}

.bs-category-table td {
    padding: 13px;
    border-bottom: 1px solid #f0eeeb;
    color: #44403c;
    font-size: 13px;
    vertical-align: middle;
}

.bs-category-table tbody tr:last-child td {
    border-bottom: none;
}

.bs-category-table tbody tr:hover {
    background: #fdfdfc;
}

.bs-category-id {
    color: #a8a29e;
    font-weight: 700;
}

.bs-category-name {
    min-width: 190px;
}

.bs-category-edit-form {
    display: grid;
    grid-template-columns: minmax(150px, 1fr);
    gap: 6px;
}

.bs-category-status {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-category-status-active {
    background: #ecfdf5;
    color: #047857;
}

.bs-category-status-hidden {
    background: #efe9dc;
    color: #78716c;
}

.bs-category-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
}

.bs-category-actions form {
    margin: 0;
}

.bs-category-empty {
    padding: 35px 15px !important;
    color: #a8a29e !important;
    text-align: center;
}

.bs-category-empty strong {
    display: block;
    margin-bottom: 5px;
    color: #57534e;
    font-size: 14px;
}

@media (max-width: 768px) {
    .bs-category-page {
        padding: 0 12px 25px;
    }

    .bs-category-heading {
        flex-direction: column;
    }

    .bs-category-form-grid {
        grid-template-columns: 1fr;
    }

    .bs-category-form-grid .bs-category-btn {
        width: 100%;
    }

    .bs-category-stats {
        gap: 10px;
    }

    .bs-category-stat {
        padding: 15px;
    }

    .bs-category-stat-value {
        font-size: 24px;
    }

    .bs-category-card {
        padding: 16px;
    }

    .bs-category-search {
        flex-direction: column;
    }

    .bs-category-search .bs-category-btn {
        width: 100%;
    }
}

@media (max-width: 420px) {
    .bs-category-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="bs-category-page">

    <div class="bs-category-heading">
        <div>
            <h2>Quản lý danh mục</h2>
            <p>Quản lý hệ thống phân loại sách và danh mục sản phẩm trên BOOK SHOP.</p>
        </div>

        <small>● HỆ THỐNG DANH MỤC</small>
    </div>

    <?php if (!empty($loi)): ?>
        <div class="bs-category-alert">
            <strong>Có lỗi xảy ra:</strong>
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <!-- THỐNG KÊ -->
    <div class="bs-category-stats">
        <div class="bs-category-stat">
            <span class="bs-category-stat-label">Tổng danh mục</span>
            <span class="bs-category-stat-value">
                <?= (int)$tong_danh_muc ?>
            </span>
            <span class="bs-category-stat-icon">▤</span>
        </div>

        <div class="bs-category-stat">
            <span class="bs-category-stat-label">Đang hiển thị</span>
            <span class="bs-category-stat-value">
                <?= (int)$tong_hien_thi ?>
            </span>
            <span class="bs-category-stat-icon">✓</span>
        </div>
    </div>

    <!-- THÊM DANH MỤC -->
    <section class="bs-category-card">
        <div class="bs-category-card-header">
            <div>
                <h4>Thêm danh mục mới</h4>
                <p>Tạo danh mục mới để phân loại sách trong cửa hàng.</p>
            </div>
        </div>

        <form method="POST">
            <?= csrf() ?>
            <input type="hidden" name="hanh_dong" value="them">

            <div class="bs-category-form-grid">
                <div class="bs-category-field">
                    <label for="dm-ten">Tên danh mục</label>
                    <input
                        type="text"
                        id="dm-ten"
                        name="ten"
                        maxlength="100"
                        placeholder="Nhập tên danh mục..."
                        required
                    >
                </div>

                <div class="bs-category-field">
                    <label for="dm-cha">Danh mục cha</label>
                    <select name="cha_id" id="dm-cha">
                        <option value="0">Không có (danh mục gốc)</option>
                        <?php foreach ($ds_cha as $cha): ?>
                            <option value="<?= (int)$cha['id'] ?>">
                                <?= e($cha['ten']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="bs-category-btn bs-category-btn-primary" type="submit">
                    + Thêm danh mục
                </button>
            </div>
        </form>
    </section>

    <!-- TÌM KIẾM -->
    <section class="bs-category-card">
        <div class="bs-category-card-header">
            <div>
                <h4>Tìm kiếm danh mục</h4>
                <p>Tìm nhanh danh mục theo tên.</p>
            </div>
        </div>

        <form method="GET" class="bs-category-search">
            <input
                type="text"
                name="tu_khoa"
                value="<?= e($tu_khoa) ?>"
                placeholder="Nhập tên danh mục cần tìm..."
            >

            <button type="submit" class="bs-category-btn bs-category-btn-primary">
                Tìm kiếm
            </button>

            <a
                href="<?= e(BASE) ?>admin/danh_muc.php"
                class="bs-category-btn bs-category-btn-secondary"
            >
                Làm mới
            </a>
        </form>
    </section>

    <!-- DANH SÁCH DANH MỤC -->
    <section class="bs-category-card">
        <div class="bs-category-card-header">
            <div>
                <h4>Danh sách danh mục</h4>
                <p>Chỉnh sửa thông tin, thay đổi trạng thái hoặc xóa danh mục.</p>
            </div>
        </div>

        <div class="bs-category-table-wrap">
            <table class="bs-category-table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên danh mục</th>
                        <th>Danh mục cha</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($ds_danh_muc)): ?>
                        <?php foreach ($ds_danh_muc as $dm): ?>
                            <tr>
                                <td>
                                    <span class="bs-category-id">
                                        #<?= (int)$dm['id'] ?>
                                    </span>
                                </td>

                                <td class="bs-category-name">
                                    <form
                                        method="POST"
                                        id="dm-edit-<?= (int)$dm['id'] ?>"
                                        class="bs-category-edit-form"
                                    >
                                        <?= csrf() ?>
                                        <input type="hidden" name="hanh_dong" value="sua">
                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$dm['id'] ?>"
                                        >

                                        <input
                                            type="text"
                                            name="ten"
                                            class="bs-category-edit-input"
                                            maxlength="100"
                                            value="<?= e($dm['ten']) ?>"
                                            required
                                        >
                                    </form>
                                </td>

                                <td>
                                    <select
                                        name="cha_id"
                                        form="dm-edit-<?= (int)$dm['id'] ?>"
                                        class="bs-category-edit-select"
                                    >
                                        <option value="0">Danh mục gốc</option>

                                        <?php foreach ($ds_cha as $cha): ?>
                                            <?php if ((int)$cha['id'] !== (int)$dm['id']): ?>
                                                <option
                                                    value="<?= (int)$cha['id'] ?>"
                                                    <?= (int)$dm['cha_id'] === (int)$cha['id'] ? 'selected' : '' ?>
                                                >
                                                    <?= e($cha['ten']) ?>
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </td>

                                <td>
                                    <?php if ($dm['hien_thi']): ?>
                                        <span class="bs-category-status bs-category-status-active">
                                            Đang hiển thị
                                        </span>
                                    <?php else: ?>
                                        <span class="bs-category-status bs-category-status-hidden">
                                            Đang ẩn
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="bs-category-actions">
                                        <button
                                            type="submit"
                                            form="dm-edit-<?= (int)$dm['id'] ?>"
                                            class="bs-category-btn bs-category-btn-save"
                                        >
                                            Lưu sửa
                                        </button>

                                        <form method="POST">
                                            <?= csrf() ?>
                                            <input type="hidden" name="hanh_dong" value="an_hien">
                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$dm['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="bs-category-btn bs-category-btn-warning"
                                            >
                                                <?= $dm['hien_thi'] ? 'Ẩn' : 'Hiện' ?>
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')"
                                        >
                                            <?= csrf() ?>
                                            <input type="hidden" name="hanh_dong" value="xoa">
                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$dm['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="bs-category-btn bs-category-btn-danger"
                                            >
                                                Xóa
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="bs-category-empty">
                                <strong>Chưa có danh mục phù hợp</strong>
                                Không tìm thấy danh mục nào. Hãy thử từ khóa khác.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
