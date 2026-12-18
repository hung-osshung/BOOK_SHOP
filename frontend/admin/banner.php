
<?php
require __DIR__ . '/../../backend/admin/banner.php';
require __DIR__ . '/../layout/header_admin.php';
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN BANNER MANAGEMENT
========================================================= */
.bs-banner-page {
    max-width: 1300px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-banner-page * {
    box-sizing: border-box;
}

.bs-banner-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 24px;
}

.bs-banner-heading h2 {
    margin: 0 0 7px;
    color: #1c1917;
    font-size: 25px;
    font-weight: 750;
}

.bs-banner-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
}

.bs-banner-tag {
    padding: 8px 13px;
    border: 1px solid #a7f3d0;
    border-radius: 30px;
    background: #ecfdf5;
    color: #047857;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-banner-panel {
    margin-bottom: 22px;
    overflow: hidden;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-banner-panel-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 19px 22px;
    border-bottom: 1px solid #ece6d9ae6;
}

.bs-banner-icon {
    display: flex;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 19px;
}

.bs-banner-panel-header h3 {
    margin: 0 0 5px;
    color: #292524;
    font-size: 16px;
    font-weight: 750;
}

.bs-banner-panel-header p {
    margin: 0;
    color: #a8a29e;
    font-size: 12px;
}

.bs-banner-form {
    padding: 22px;
}

.bs-banner-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}

.bs-banner-field {
    min-width: 0;
}

.bs-banner-field-full {
    grid-column: 1 / -1;
}

.bs-banner-field label {
    display: block;
    margin-bottom: 8px;
    color: #44403c;
    font-size: 13px;
    font-weight: 700;
}

.bs-banner-required {
    color: #c2410c;
}

.bs-banner-field input {
    display: block;
    width: 100%;
    min-height: 42px;
    padding: 10px 12px;
    border: 1px solid #d6d3d1;
    border-radius: 8px;
    outline: none;
    background: #fffdf9;
    color: #292524;
    font-family: inherit;
    font-size: 13px;
    transition: .2s;
}

.bs-banner-field input:focus {
    border-color: #0f766e;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, .1);
}

.bs-banner-field input[type="file"] {
    padding: 7px;
    background: #fafaf9;
}

.bs-banner-field input[type="file"]::file-selector-button {
    margin-right: 10px;
    padding: 6px 10px;
    border: none;
    border-radius: 6px;
    background: #e7e5e4;
    color: #44403c;
    cursor: pointer;
}

.bs-banner-help {
    display: block;
    margin-top: 7px;
    color: #a8a29e;
    font-size: 11px;
    line-height: 1.5;
}

.bs-banner-current {
    display: inline-flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 13px;
    padding: 10px;
    border: 1px solid #e7e5e4;
    border-radius: 9px;
    background: #fafaf9;
}

.bs-banner-current span {
    color: #78716c;
    font-size: 11px;
    font-weight: 700;
}

.bs-banner-current img {
    display: block;
    max-width: 100%;
    width: 300px;
    max-height: 130px;
    border-radius: 6px;
    object-fit: contain;
    background: #efe9dc;
}

.bs-banner-form-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 23px;
    padding-top: 18px;
    border-top: 1px solid #ece6d9ae6;
}

.bs-banner-btn {
    display: inline-flex;
    min-height: 40px;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 17px;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.bs-banner-btn-primary {
    background: #0f766e;
    color: #fffdf9;
}

.bs-banner-btn-primary:hover {
    background: #115e59;
    color: #fffdf9;
}

.bs-banner-btn-cancel {
    border: 1px solid #d6d3d1;
    background: #fffdf9;
    color: #57534e;
}

.bs-banner-btn-cancel:hover {
    background: #efe9dc;
    color: #292524;
}

.bs-banner-list-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin: 28px 0 15px;
}

.bs-banner-list-heading h3 {
    margin: 0;
    color: #292524;
    font-size: 18px;
    font-weight: 750;
}

.bs-banner-count {
    padding: 6px 11px;
    border-radius: 30px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 12px;
    font-weight: 700;
}

.bs-banner-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-banner-table {
    width: 100%;
    min-width: 950px;
    margin: 0;
    border-collapse: collapse;
}

.bs-banner-table th {
    padding: 14px 13px;
    border-bottom: 1px solid #e7e5e4;
    background: #fafaf9;
    color: #57534e;
    font-size: 11px;
    font-weight: 750;
    text-align: left;
    white-space: nowrap;
}

.bs-banner-table td {
    padding: 14px 13px;
    border-bottom: 1px solid #f0eeeb;
    color: #57534e;
    font-size: 12px;
    vertical-align: middle;
}

.bs-banner-table tbody tr:last-child td {
    border-bottom: none;
}

.bs-banner-table tbody tr:hover {
    background: #fcfbf9;
}

.bs-banner-id {
    color: #78716c;
    font-weight: 700;
}

.bs-banner-image {
    display: block;
    width: 130px;
    height: 68px;
    border: 1px solid #ece6d9ae6;
    border-radius: 7px;
    background: #fafaf9;
    object-fit: cover;
}

.bs-banner-title {
    max-width: 220px;
    color: #292524;
    font-weight: 700;
    line-height: 1.5;
}

.bs-banner-time {
    color: #78716c;
    font-size: 11px;
    line-height: 1.8;
    white-space: nowrap;
}

.bs-banner-time strong {
    color: #57534e;
}

.bs-banner-status {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-banner-status-on {
    background: #ecfdf5;
    color: #047857;
}

.bs-banner-status-off {
    background: #efe9dc;
    color: #78716c;
}

.bs-banner-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}

.bs-banner-actions form {
    display: inline-flex;
    margin: 0;
}

.bs-banner-action {
    display: inline-flex;
    min-height: 31px;
    align-items: center;
    justify-content: center;
    padding: 0 10px;
    border: 1px solid transparent;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}

.bs-banner-edit {
    border-color: #bfdbfe;
    background: #e3f1ee;
    color: #0f766e;
}

.bs-banner-edit:hover {
    background: #e3f1ee;
    color: #115e59;
}

.bs-banner-toggle {
    border-color: #a7f3d0;
    background: #ecfdf5;
    color: #047857;
}

.bs-banner-toggle:hover {
    background: #d1fae5;
}

.bs-banner-delete {
    border-color: #fecaca;
    background: #fef2f2;
    color: #b91c1c;
}

.bs-banner-delete:hover {
    background: #fee2e2;
}

.bs-banner-empty {
    padding: 35px 15px !important;
    color: #a8a29e !important;
    text-align: center;
}

@media (max-width: 700px) {
    .bs-banner-page {
        padding: 0 12px 25px;
    }

    .bs-banner-heading {
        flex-direction: column;
    }

    .bs-banner-form {
        padding: 17px;
    }

    .bs-banner-form-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .bs-banner-field-full {
        grid-column: auto;
    }

    .bs-banner-form-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .bs-banner-form-actions .bs-banner-btn {
        width: 100%;
    }

    .bs-banner-panel-header {
        padding: 16px;
    }
}

@media (max-width: 400px) {
    .bs-banner-list-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<div class="bs-banner-page">

    <!-- TIÊU ĐỀ -->
    <div class="bs-banner-heading">
        <div>
            <h2>Quản lý Banner</h2>
            <p>
                Thêm, chỉnh sửa và quản lý các banner hiển thị trên trang chủ BOOK SHOP.
            </p>
        </div>

        <span class="bs-banner-tag">
            ▣ QUẢN LÝ HIỂN THỊ
        </span>
    </div>

    <!-- FORM THÊM / CHỈNH SỬA -->
    <section class="bs-banner-panel">

        <div class="bs-banner-panel-header">

            <div class="bs-banner-icon">▧</div>

            <div>
                <h3>
                    <?= $banner_sua ? 'Chỉnh sửa banner' : 'Thêm banner mới' ?>
                </h3>

                <p>
                    <?= $banner_sua
                        ? 'Cập nhật thông tin và hình ảnh banner hiện tại.'
                        : 'Nhập thông tin để tạo banner mới cho trang chủ.' ?>
                </p>
            </div>

        </div>

        <form method="post" enctype="multipart/form-data" class="bs-banner-form">

            <?= csrf() ?>

            <input type="hidden" name="action" value="save">

            <input
                type="hidden"
                name="id"
                value="<?= (int)($banner_sua['id'] ?? 0) ?>"
            >

            <div class="bs-banner-form-grid">

                <!-- TIÊU ĐỀ -->
                <div class="bs-banner-field bs-banner-field-full">

                    <label>
                        Tiêu đề banner
                        <span class="bs-banner-required">*</span>
                    </label>

                    <input
                        type="text"
                        name="tieu_de"
                        maxlength="200"
                        required
                        value="<?= e($banner_sua['tieu_de'] ?? '') ?>"
                        placeholder="Nhập tiêu đề banner"
                    >

                </div>

                <!-- HÌNH ẢNH -->
                <div class="bs-banner-field bs-banner-field-full">

                    <label>
                        Hình ảnh banner
                        <?php if (!$banner_sua): ?>
                            <span class="bs-banner-required">*</span>
                        <?php endif; ?>
                    </label>

                    <input
                        type="file"
                        name="hinh_anh"
                        accept="image/jpeg,image/png,image/webp"
                        <?= $banner_sua ? '' : 'required' ?>
                    >

                    <span class="bs-banner-help">
                        Hỗ trợ JPG, PNG, WEBP. Dung lượng tối đa 3 MB.
                    </span>

                    <?php if ($banner_sua): ?>

                        <div class="bs-banner-current">

                            <span>Ảnh hiện tại</span>

                            <img
                                src="<?= $url_anh . rawurlencode($banner_sua['hinh_anh']) ?>"
                                alt="Banner hiện tại"
                            >

                        </div>

                    <?php endif; ?>

                </div>

                <!-- LIÊN KẾT -->
                <div class="bs-banner-field bs-banner-field-full">

                    <label>Liên kết khi nhấn vào banner</label>

                    <input
                        type="text"
                        name="lien_ket"
                        maxlength="255"
                        value="<?= e($banner_sua['lien_ket'] ?? '') ?>"
                        placeholder="/BOOK_SHOP/frontend/index.php"
                    >

                    <span class="bs-banner-help">
                        Nhập đường dẫn trang mà người dùng sẽ được chuyển đến khi nhấn banner.
                    </span>

                </div>

                <!-- NGÀY BẮT ĐẦU -->
                <div class="bs-banner-field">

                    <label>
                        Ngày bắt đầu
                        <span class="bs-banner-required">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        name="bat_dau"
                        required
                        value="<?= $banner_sua ? date('Y-m-d\TH:i', strtotime($banner_sua['bat_dau'])) : '' ?>"
                    >

                </div>

                <!-- NGÀY KẾT THÚC -->
                <div class="bs-banner-field">

                    <label>
                        Ngày kết thúc
                        <span class="bs-banner-required">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        name="ket_thuc"
                        required
                        value="<?= $banner_sua ? date('Y-m-d\TH:i', strtotime($banner_sua['ket_thuc'])) : '' ?>"
                    >

                </div>

            </div>

            <!-- NÚT THAO TÁC -->
            <div class="bs-banner-form-actions">

                <button type="submit" class="bs-banner-btn bs-banner-btn-primary">
                    <?= $banner_sua ? '✓ Lưu thay đổi' : '+ Thêm banner' ?>
                </button>

                <?php if ($banner_sua): ?>

                    <a href="banner.php" class="bs-banner-btn bs-banner-btn-cancel">
                        Hủy chỉnh sửa
                    </a>

                <?php endif; ?>

            </div>

        </form>

    </section>

    <!-- DANH SÁCH BANNER -->
    <div class="bs-banner-list-heading">

        <h3>Danh sách banner</h3>

        <span class="bs-banner-count">
            <?= count($ds) ?> banner
        </span>

    </div>

    <div class="bs-banner-table-wrap">

        <table class="bs-banner-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Thời gian hiển thị</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!$ds): ?>

                    <tr>
                        <td colspan="6" class="bs-banner-empty">
                            Chưa có banner nào. Hãy thêm banner mới để hiển thị trên trang chủ.
                        </td>
                    </tr>

                <?php endif; ?>

                <?php foreach ($ds as $r): ?>

                    <tr>

                        <td class="bs-banner-id">
                            #<?= (int)$r['id'] ?>
                        </td>

                        <td>
                            <img
                                src="<?= $url_anh . rawurlencode($r['hinh_anh']) ?>"
                                alt="<?= e($r['tieu_de']) ?>"
                                class="bs-banner-image"
                            >
                        </td>

                        <td>
                            <div class="bs-banner-title">
                                <?= e($r['tieu_de']) ?>
                            </div>
                        </td>

                        <td>
                            <div class="bs-banner-time">
                                <strong>Bắt đầu:</strong>
                                <?= e($r['bat_dau']) ?>

                                <br>

                                <strong>Kết thúc:</strong>
                                <?= e($r['ket_thuc']) ?>
                            </div>
                        </td>

                        <td>

                            <?php if ($r['hien_thi']): ?>

                                <span class="bs-banner-status bs-banner-status-on">
                                    ● Đang bật
                                </span>

                            <?php else: ?>

                                <span class="bs-banner-status bs-banner-status-off">
                                    ● Đang tắt
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <div class="bs-banner-actions">

                                <a
                                    href="banner.php?sua=<?= (int)$r['id'] ?>"
                                    class="bs-banner-action bs-banner-edit"
                                >
                                    Sửa
                                </a>

                                <form method="post">

                                    <?= csrf() ?>

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$r['id'] ?>"
                                    >

                                    <button
                                        name="action"
                                        value="toggle"
                                        type="submit"
                                        class="bs-banner-action bs-banner-toggle"
                                    >
                                        <?= $r['hien_thi'] ? 'Tắt' : 'Bật' ?>
                                    </button>

                                </form>

                                <form
                                    method="post"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa banner này?')"
                                >

                                    <?= csrf() ?>

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$r['id'] ?>"
                                    >

                                    <button
                                        name="action"
                                        value="delete"
                                        type="submit"
                                        class="bs-banner-action bs-banner-delete"
                                    >
                                        Xóa
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
