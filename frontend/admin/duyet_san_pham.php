
<?php
require __DIR__ . '/../../backend/admin/duyet_san_pham.php';
require __DIR__ . '/../layout/header_admin.php';
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN PRODUCT APPROVAL
========================================================= */
.bs-approval-page {
    max-width: 1250px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-approval-page * {
    box-sizing: border-box;
}

.bs-approval-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 18px;
    margin-bottom: 24px;
}

.bs-approval-heading h2 {
    margin: 0 0 7px;
    color: #1c1917;
    font-size: 25px;
    font-weight: 750;
}

.bs-approval-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
}

.bs-approval-heading-label {
    padding: 8px 13px;
    border: 1px solid #fde68a;
    border-radius: 30px;
    background: #fffbeb;
    color: #a16207;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-approval-alert {
    margin-bottom: 20px;
    padding: 13px 16px;
    border: 1px solid #fecaca;
    border-radius: 9px;
    background: #fef2f2;
    color: #b91c1c;
    font-size: 13px;
}

.bs-approval-section {
    margin-bottom: 22px;
    padding: 22px;
    border: 1px solid #e7e5e4;
    border-radius: 13px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-approval-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.bs-approval-section-header h3 {
    margin: 0;
    color: #292524;
    font-size: 17px;
    font-weight: 750;
}

.bs-approval-count {
    display: inline-flex;
    min-width: 30px;
    height: 28px;
    padding: 0 9px;
    justify-content: center;
    align-items: center;
    border-radius: 30px;
    background: #fffbeb;
    color: #a16207;
    font-size: 12px;
    font-weight: 750;
}

.bs-approval-product {
    margin-bottom: 18px;
    padding: 21px;
    border: 1px solid #e7e5e4;
    border-radius: 11px;
    background: #fffdf9;
}

.bs-approval-product:last-child {
    margin-bottom: 0;
}

.bs-approval-product-title {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 18px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f0eeeb;
}

.bs-approval-product-id {
    display: inline-flex;
    min-width: 38px;
    height: 30px;
    padding: 0 8px;
    justify-content: center;
    align-items: center;
    border-radius: 7px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 12px;
    font-weight: 750;
}

.bs-approval-product-title h4 {
    margin: 3px 0 0;
    color: #292524;
    font-size: 16px;
    font-weight: 750;
    line-height: 1.5;
}

.bs-approval-info {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px 25px;
    margin-bottom: 20px;
}

.bs-approval-info-item {
    min-width: 0;
    color: #78716c;
    font-size: 13px;
    overflow-wrap: anywhere;
}

.bs-approval-info-item strong {
    display: block;
    margin-bottom: 4px;
    color: #57534e;
    font-size: 12px;
    font-weight: 700;
}

.bs-approval-info-item span {
    color: #292524;
}

.bs-approval-subtitle {
    display: block;
    margin: 18px 0 10px;
    color: #44403c;
    font-size: 13px;
    font-weight: 750;
}

.bs-approval-images {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.bs-approval-image {
    width: 125px;
    height: 125px;
    overflow: hidden;
    border: 1px solid #e7e5e4;
    border-radius: 9px;
    background: #fafaf9;
}

.bs-approval-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .25s;
}

.bs-approval-image:hover img {
    transform: scale(1.05);
}

.bs-approval-no-image {
    display: flex;
    width: 125px;
    height: 125px;
    justify-content: center;
    align-items: center;
    border: 1px dashed #d6d3d1;
    border-radius: 9px;
    background: #fafaf9;
    color: #a8a29e;
    font-size: 12px;
    text-align: center;
}

.bs-approval-description {
    padding: 14px;
    border: 1px solid #ece6d9ae6;
    border-radius: 9px;
    background: #fafaf9;
    color: #57534e;
    font-size: 13px;
    line-height: 1.7;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.bs-approval-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 18px;
}

.bs-approval-actions form {
    margin: 0;
}

.bs-approval-btn {
    display: inline-flex;
    min-height: 39px;
    padding: 9px 15px;
    justify-content: center;
    align-items: center;
    gap: 6px;
    border: 1px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 750;
    transition: .2s;
}

.bs-approval-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.96);
}

.bs-approval-btn-approve {
    background: #ecfdf5;
    border-color: #a7f3d0;
    color: #047857;
}

.bs-approval-btn-reject {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

.bs-approval-reject-form {
    margin-top: 18px;
    padding: 16px;
    border: 1px solid #fee2e2;
    border-radius: 9px;
    background: #fffafa;
}

.bs-approval-reject-form label {
    display: block;
    margin-bottom: 8px;
    color: #57534e;
    font-size: 13px;
    font-weight: 700;
}

.bs-approval-reject-form textarea {
    display: block;
    width: 100%;
    min-height: 75px;
    padding: 11px 12px;
    border: 1px solid #e7e5e4;
    border-radius: 8px;
    outline: none;
    resize: vertical;
    background: #fffdf9;
    color: #292524;
    font-size: 13px;
}

.bs-approval-reject-form textarea:focus {
    border-color: #c2410c;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, .07);
}

.bs-approval-empty {
    padding: 35px 15px;
    border: 1px dashed #d6d3d1;
    border-radius: 10px;
    background: #fafaf9;
    color: #78716c;
    text-align: center;
    font-size: 13px;
}

.bs-approval-empty strong {
    display: block;
    margin-bottom: 6px;
    color: #44403c;
    font-size: 14px;
}

.bs-approval-history-wrap {
    overflow-x: auto;
    border: 1px solid #ece6d9ae6;
    border-radius: 10px;
}

.bs-approval-history {
    width: 100%;
    min-width: 800px;
    border-collapse: collapse;
}

.bs-approval-history th {
    padding: 13px;
    border-bottom: 1px solid #e7e5e4;
    background: #fafaf9;
    color: #78716c;
    font-size: 11px;
    font-weight: 750;
    text-align: left;
    text-transform: uppercase;
}

.bs-approval-history td {
    padding: 13px;
    border-bottom: 1px solid #f0eeeb;
    color: #57534e;
    font-size: 13px;
    vertical-align: middle;
}

.bs-approval-history tbody tr:last-child td {
    border-bottom: none;
}

.bs-approval-history tbody tr:hover {
    background: #fdfdfc;
}

.bs-approval-history-status {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 30px;
    background: #ecfdf5;
    color: #047857;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
}

.bs-approval-history-status-rejected {
    background: #fef2f2;
    color: #b91c1c;
}

.bs-approval-history-reason {
    max-width: 250px;
    overflow-wrap: anywhere;
}

@media (max-width: 768px) {
    .bs-approval-page {
        padding: 0 12px 25px;
    }

    .bs-approval-heading {
        flex-direction: column;
    }

    .bs-approval-section {
        padding: 16px;
    }

    .bs-approval-product {
        padding: 15px;
    }

    .bs-approval-info {
        grid-template-columns: 1fr;
        gap: 11px;
    }
}

@media (max-width: 480px) {
    .bs-approval-image,
    .bs-approval-no-image {
        width: 105px;
        height: 105px;
    }

    .bs-approval-actions {
        flex-direction: column;
    }

    .bs-approval-actions form,
    .bs-approval-actions button {
        width: 100%;
    }
}
</style>

<div class="bs-approval-page">

    <!-- TIÊU ĐỀ -->
    <div class="bs-approval-heading">
        <div>
            <h2>Quản lý duyệt sản phẩm</h2>
            <p>Kiểm tra thông tin và nội dung sản phẩm trước khi cho phép hiển thị trên sàn.</p>
        </div>

        <span class="bs-approval-heading-label">
            ● KIỂM DUYỆT SẢN PHẨM
        </span>
    </div>

    <?php if (!empty($loi)): ?>
        <div class="bs-approval-alert">
            <strong>Có lỗi xảy ra:</strong>
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <!-- DANH SÁCH CHỜ DUYỆT -->
    <section class="bs-approval-section">

        <div class="bs-approval-section-header">
            <h3>Sản phẩm chờ duyệt</h3>
            <span class="bs-approval-count">
                <?= count($ds) ?>
            </span>
        </div>

        <?php if (empty($ds)): ?>

            <div class="bs-approval-empty">
                <strong>Không có sản phẩm chờ duyệt</strong>
                Tất cả sản phẩm đã được xử lý hoặc chưa có yêu cầu mới.
            </div>

        <?php else: ?>

            <?php foreach ($ds as $sp): ?>

                <article class="bs-approval-product">

                    <!-- TÊN SẢN PHẨM -->
                    <div class="bs-approval-product-title">
                        <span class="bs-approval-product-id">
                            #<?= (int)$sp['id'] ?>
                        </span>

                        <h4><?= e($sp['ten']) ?></h4>
                    </div>

                    <!-- THÔNG TIN -->
                    <div class="bs-approval-info">

                        <div class="bs-approval-info-item">
                            <strong>Shop</strong>
                            <span><?= e($sp['ten_shop'] ?? 'Không xác định') ?></span>
                        </div>

                        <div class="bs-approval-info-item">
                            <strong>Chủ shop</strong>
                            <span><?= e($sp['ten_chu_shop'] ?? 'Không xác định') ?></span>
                        </div>

                        <div class="bs-approval-info-item">
                            <strong>Danh mục</strong>
                            <span><?= e($sp['ten_danh_muc'] ?? 'Không xác định') ?></span>
                        </div>

                        <div class="bs-approval-info-item">
                            <strong>Tác giả</strong>
                            <span><?= e($sp['tac_gia'] ?? 'Chưa cập nhật') ?></span>
                        </div>

                        <div class="bs-approval-info-item">
                            <strong>Nhà xuất bản</strong>
                            <span><?= e($sp['nha_xuat_ban'] ?? 'Chưa cập nhật') ?></span>
                        </div>

                        <div class="bs-approval-info-item">
                            <strong>Năm xuất bản</strong>
                            <span><?= e($sp['nam_xuat_ban'] ?? 'Chưa cập nhật') ?></span>
                        </div>

                        <div class="bs-approval-info-item">
                            <strong>ISBN</strong>
                            <span><?= e($sp['isbn'] ?? 'Chưa cập nhật') ?></span>
                        </div>

                        <div class="bs-approval-info-item">
                            <strong>Ngày đăng</strong>
                            <span><?= e($sp['ngay_tao']) ?></span>
                        </div>

                    </div>

                    <!-- HÌNH ẢNH -->
                    <strong class="bs-approval-subtitle">Hình ảnh sản phẩm</strong>

                    <div class="bs-approval-images">

                        <?php if (!empty($anh_san_pham[$sp['id']])): ?>

                            <?php foreach ($anh_san_pham[$sp['id']] as $anh): ?>

                                <div class="bs-approval-image">
                                    <img
                                        src="<?= BASE . '/' . ltrim(e($anh), '/') ?>"
                                        alt="Ảnh sản phẩm"
                                        loading="lazy"
                                    >
                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="bs-approval-no-image">
                                Chưa có hình ảnh
                            </div>

                        <?php endif; ?>

                    </div>

                    <!-- MÔ TẢ -->
                    <strong class="bs-approval-subtitle">Mô tả sản phẩm</strong>

                    <div class="bs-approval-description"><?= e($sp['mo_ta'] ?? 'Chưa có mô tả.') ?></div>

                    <!-- DUYỆT -->
                    <div class="bs-approval-actions">
                        <form method="POST">
                            <?= csrf() ?>

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$sp['id'] ?>"
                            >

                            <input
                                type="hidden"
                                name="hanh_dong"
                                value="duyet"
                            >

                            <button
                                type="submit"
                                class="bs-approval-btn bs-approval-btn-approve"
                                onclick="return confirm('Xác nhận duyệt sản phẩm này?')"
                            >
                                ✓ Duyệt sản phẩm
                            </button>
                        </form>
                    </div>

                    <!-- TỪ CHỐI -->
                    <form
                        method="POST"
                        class="bs-approval-reject-form"
                        onsubmit="return confirm('Xác nhận từ chối sản phẩm này?')"
                    >
                        <?= csrf() ?>

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int)$sp['id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="hanh_dong"
                            value="tu_choi"
                        >

                        <label>Lý do từ chối sản phẩm</label>

                        <textarea
                            name="ly_do"
                            rows="2"
                            maxlength="255"
                            required
                            placeholder="Nhập lý do từ chối sản phẩm..."
                        ></textarea>

                        <div class="bs-approval-actions">
                            <button
                                type="submit"
                                class="bs-approval-btn bs-approval-btn-reject"
                            >
                                ✕ Từ chối sản phẩm
                            </button>
                        </div>
                    </form>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <!-- LỊCH SỬ XỬ LÝ -->
    <section class="bs-approval-section">

        <div class="bs-approval-section-header">
            <h3>Lịch sử xử lý sản phẩm</h3>
        </div>

        <?php if (empty($lich_su)): ?>

            <div class="bs-approval-empty">
                <strong>Chưa có lịch sử xử lý</strong>
                Các thao tác duyệt và từ chối sản phẩm sẽ được hiển thị tại đây.
            </div>

        <?php else: ?>

            <div class="bs-approval-history-wrap">
                <table class="bs-approval-history">

                    <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Sản phẩm</th>
                            <th>Admin</th>
                            <th>Thao tác</th>
                            <th>Lý do</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($lich_su as $ls): ?>

                            <?php
                            $da_duyet = $ls['hanh_dong'] === 'duyet_san_pham';
                            ?>

                            <tr>
                                <td>
                                    <?= e($ls['ngay_tao']) ?>
                                </td>

                                <td>
                                    <strong>
                                        #<?= (int)$ls['doi_tuong_id'] ?>
                                    </strong>
                                    <br>
                                    <?= e($ls['ten_san_pham'] ?? 'Sản phẩm không còn tồn tại') ?>
                                </td>

                                <td>
                                    <?= e($ls['ten_admin'] ?? 'Không xác định') ?>
                                </td>

                                <td>
                                    <?php if ($da_duyet): ?>
                                        <span class="bs-approval-history-status">
                                            Đã duyệt
                                        </span>
                                    <?php else: ?>
                                        <span class="bs-approval-history-status bs-approval-history-status-rejected">
                                            Đã từ chối
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="bs-approval-history-reason">
                                        <?= e($ls['ly_do'] ?? '') ?>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>
            </div>

        <?php endif; ?>

    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
