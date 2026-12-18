
<?php
require __DIR__ . '/../../backend/admin/danh_gia.php';
require __DIR__ . '/../layout/header_admin.php';
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN PRODUCT REVIEWS
========================================================= */
.bs-reviews-page {
    max-width: 1300px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-reviews-page * {
    box-sizing: border-box;
}

.bs-reviews-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 24px;
}

.bs-reviews-heading h2 {
    margin: 0 0 7px;
    color: #1c1917;
    font-size: 25px;
    font-weight: 750;
}

.bs-reviews-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
}

.bs-reviews-heading-tag {
    padding: 8px 13px;
    border: 1px solid #fde68a;
    border-radius: 30px;
    background: #fffbeb;
    color: #a16207;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-reviews-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 22px;
}

.bs-reviews-stat {
    position: relative;
    overflow: hidden;
    padding: 19px;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-reviews-stat-label {
    display: block;
    color: #78716c;
    font-size: 12px;
    font-weight: 650;
}

.bs-reviews-stat-value {
    display: block;
    margin-top: 9px;
    color: #1c1917;
    font-size: 27px;
    font-weight: 750;
}

.bs-reviews-stat-icon {
    position: absolute;
    top: 17px;
    right: 17px;
    display: flex;
    width: 39px;
    height: 39px;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 19px;
}

.bs-reviews-stat:nth-child(2) .bs-reviews-stat-icon {
    background: #ecfdf5;
    color: #047857;
}

.bs-reviews-stat:nth-child(3) .bs-reviews-stat-icon {
    background: #efe9dc;
    color: #78716c;
}

.bs-reviews-stat:nth-child(4) .bs-reviews-stat-icon {
    background: #fffbeb;
    color: #a16207;
}

.bs-reviews-card {
    margin-bottom: 20px;
    padding: 21px;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-reviews-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
}

.bs-reviews-card-header h3 {
    margin: 0;
    color: #292524;
    font-size: 16px;
    font-weight: 750;
}

.bs-reviews-count {
    color: #78716c;
    font-size: 12px;
}

.bs-reviews-filter {
    display: grid;
    grid-template-columns: minmax(200px, 1.6fr) minmax(140px, .8fr) minmax(150px, 1fr) auto auto;
    gap: 10px;
}

.bs-reviews-filter input,
.bs-reviews-filter select {
    width: 100%;
    min-height: 42px;
    padding: 9px 12px;
    border: 1px solid #e7e5e4;
    border-radius: 8px;
    outline: none;
    background: #fffdf9;
    color: #44403c;
    font-size: 13px;
}

.bs-reviews-filter input:focus,
.bs-reviews-filter select:focus {
    border-color: #0f766e;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, .08);
}

.bs-reviews-btn {
    display: inline-flex;
    min-height: 36px;
    padding: 8px 12px;
    justify-content: center;
    align-items: center;
    gap: 6px;
    border: 1px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 750;
    text-decoration: none;
    transition: .2s;
    white-space: nowrap;
}

.bs-reviews-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.96);
}

.bs-reviews-btn-primary {
    background: #0f766e;
    color: #fffdf9;
}

.bs-reviews-btn-secondary {
    border-color: #e7e5e4;
    background: #efe9dc;
    color: #57534e;
}

.bs-reviews-btn-hide {
    border-color: #fde68a;
    background: #fffbeb;
    color: #a16207;
}

.bs-reviews-btn-restore {
    border-color: #a7f3d0;
    background: #ecfdf5;
    color: #047857;
}

.bs-reviews-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #ece6d9ae6;
    border-radius: 9px;
}

.bs-reviews-table {
    width: 100%;
    min-width: 1120px;
    margin: 0;
    border-collapse: collapse;
    background: #fffdf9;
}

.bs-reviews-table thead th {
    padding: 13px 12px;
    border-bottom: 1px solid #e7e5e4;
    background: #fafaf9;
    color: #57534e;
    font-size: 11px;
    font-weight: 750;
    text-align: left;
    white-space: nowrap;
}

.bs-reviews-table tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid #f0eeeb;
    color: #57534e;
    font-size: 12px;
    line-height: 1.6;
    vertical-align: middle;
}

.bs-reviews-table tbody tr:last-child td {
    border-bottom: none;
}

.bs-reviews-table tbody tr:hover {
    background: #fcfbf9;
}

.bs-reviews-id {
    color: #0f766e;
    font-weight: 750;
}

.bs-reviews-user strong {
    display: block;
    color: #292524;
    font-size: 12px;
    font-weight: 750;
}

.bs-reviews-user small {
    display: block;
    margin-top: 3px;
    color: #a8a29e;
    font-size: 11px;
}

.bs-reviews-product {
    color: #292524;
    font-weight: 650;
}

.bs-reviews-shop {
    color: #57534e;
}

.bs-reviews-stars {
    color: #d97706;
    font-size: 15px;
    letter-spacing: 1px;
    white-space: nowrap;
}

.bs-reviews-stars-count {
    display: block;
    margin-top: 3px;
    color: #78716c;
    font-size: 11px;
}

.bs-reviews-content {
    min-width: 180px;
    max-width: 260px;
    overflow-wrap: anywhere;
    color: #57534e;
}

.bs-reviews-response {
    min-width: 150px;
    max-width: 220px;
    overflow-wrap: anywhere;
    color: #57534e;
}

.bs-reviews-image-note {
    display: inline-block;
    margin-top: 7px;
    padding: 3px 7px;
    border-radius: 5px;
    background: #e3f1ee;
    color: #0f766e;
    font-size: 10px;
    font-weight: 650;
}

.bs-reviews-status {
    display: inline-flex;
    padding: 6px 9px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.bs-reviews-status-active {
    background: #ecfdf5;
    color: #047857;
}

.bs-reviews-status-hidden {
    background: #efe9dc;
    color: #78716c;
}

.bs-reviews-date {
    min-width: 115px;
    color: #78716c;
    font-size: 11px;
}

.bs-reviews-action form {
    margin: 0;
}

.bs-reviews-empty {
    padding: 38px 15px;
    border: 1px dashed #d6d3d1;
    border-radius: 9px;
    background: #fafaf9;
    color: #78716c;
    font-size: 13px;
    text-align: center;
}

.bs-reviews-empty strong {
    display: block;
    margin-bottom: 6px;
    color: #44403c;
    font-size: 14px;
}

@media (max-width: 1000px) {
    .bs-reviews-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-reviews-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-reviews-filter input {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .bs-reviews-page {
        padding: 0 12px 25px;
    }

    .bs-reviews-heading {
        flex-direction: column;
    }

    .bs-reviews-card {
        padding: 15px;
    }

    .bs-reviews-filter {
        grid-template-columns: 1fr;
    }

    .bs-reviews-filter input {
        grid-column: auto;
    }

    .bs-reviews-filter .bs-reviews-btn {
        width: 100%;
    }
}

@media (max-width: 420px) {
    .bs-reviews-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="bs-reviews-page">

    <!-- TIÊU ĐỀ -->
    <div class="bs-reviews-heading">
        <div>
            <h2>Quản lý đánh giá sản phẩm</h2>
            <p>Theo dõi chất lượng đánh giá, phản hồi và kiểm soát nội dung trên hệ thống.</p>
        </div>

        <span class="bs-reviews-heading-tag">
            ★ QUẢN LÝ CHẤT LƯỢNG
        </span>
    </div>

    <!-- THỐNG KÊ -->
    <div class="bs-reviews-stats">

        <div class="bs-reviews-stat">
            <span class="bs-reviews-stat-label">Tổng đánh giá</span>
            <span class="bs-reviews-stat-value">
                <?= (int)$thong_ke['tong'] ?>
            </span>
            <span class="bs-reviews-stat-icon">▤</span>
        </div>

        <div class="bs-reviews-stat">
            <span class="bs-reviews-stat-label">Đang hiển thị</span>
            <span class="bs-reviews-stat-value">
                <?= (int)$thong_ke['dang_hien'] ?>
            </span>
            <span class="bs-reviews-stat-icon">✓</span>
        </div>

        <div class="bs-reviews-stat">
            <span class="bs-reviews-stat-label">Đã ẩn</span>
            <span class="bs-reviews-stat-value">
                <?= (int)$thong_ke['da_an'] ?>
            </span>
            <span class="bs-reviews-stat-icon">◉</span>
        </div>

        <div class="bs-reviews-stat">
            <span class="bs-reviews-stat-label">Điểm trung bình</span>
            <span class="bs-reviews-stat-value">
                <?= number_format((float)($thong_ke['trung_binh'] ?? 0), 1) ?>/5
            </span>
            <span class="bs-reviews-stat-icon">★</span>
        </div>

    </div>

    <!-- BỘ LỌC -->
    <section class="bs-reviews-card">

        <div class="bs-reviews-card-header">
            <h3>Tìm kiếm và lọc đánh giá</h3>
        </div>

        <form method="GET" class="bs-reviews-filter">

            <input
                type="text"
                name="tu_khoa"
                placeholder="Tên sản phẩm, người đánh giá, cửa hàng..."
                value="<?= e($tu_khoa) ?>"
            >

            <select name="so_sao">
                <option value="0">Tất cả số sao</option>

                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <option
                        value="<?= $i ?>"
                        <?= $so_sao === $i ? 'selected' : '' ?>
                    >
                        <?= $i ?> sao
                    </option>
                <?php endfor; ?>
            </select>

            <select name="hien_thi">
                <option value="">Tất cả trạng thái</option>

                <option value="1" <?= $hien_thi === '1' ? 'selected' : '' ?>>
                    Đang hiển thị
                </option>

                <option value="0" <?= $hien_thi === '0' ? 'selected' : '' ?>>
                    Đã ẩn
                </option>
            </select>

            <button type="submit" class="bs-reviews-btn bs-reviews-btn-primary">
                Tìm kiếm
            </button>

            <a
                href="<?= BASE ?>admin/danh_gia.php"
                class="bs-reviews-btn bs-reviews-btn-secondary"
            >
                Làm mới
            </a>

        </form>

    </section>

    <!-- DANH SÁCH ĐÁNH GIÁ -->
    <section class="bs-reviews-card">

        <div class="bs-reviews-card-header">
            <h3>Danh sách đánh giá sản phẩm</h3>

            <span class="bs-reviews-count">
                <?= count($ds_danh_gia) ?> đánh giá
            </span>
        </div>

        <?php if (empty($ds_danh_gia)): ?>

            <div class="bs-reviews-empty">
                <strong>Chưa có đánh giá phù hợp</strong>
                Không tìm thấy đánh giá nào theo điều kiện tìm kiếm hiện tại.
            </div>

        <?php else: ?>

            <div class="bs-reviews-table-wrap">

                <table class="bs-reviews-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Người đánh giá</th>
                            <th>Sản phẩm</th>
                            <th>Cửa hàng</th>
                            <th>Số sao</th>
                            <th>Nội dung đánh giá</th>
                            <th>Phản hồi Shop</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($ds_danh_gia as $dg): ?>

                            <tr>

                                <td>
                                    <span class="bs-reviews-id">
                                        #<?= (int)$dg['id'] ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="bs-reviews-user">
                                        <strong>
                                            <?= e($dg['ho_ten'] ?? 'Không xác định') ?>
                                        </strong>

                                        <small>
                                            <?= e($dg['email'] ?? '') ?>
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    <span class="bs-reviews-product">
                                        <?= e($dg['ten_san_pham'] ?? 'Không xác định') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="bs-reviews-shop">
                                        <?= e($dg['ten_shop'] ?? 'Không xác định') ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="bs-reviews-stars">
                                        <?= str_repeat('★', max(0, min(5, (int)$dg['so_sao']))) ?>
                                    </div>

                                    <span class="bs-reviews-stars-count">
                                        <?= (int)$dg['so_sao'] ?>/5
                                    </span>
                                </td>

                                <td>
                                    <div class="bs-reviews-content">
                                        <?= nl2br(e($dg['noi_dung'] ?? 'Không có nội dung')) ?>

                                        <?php if (!empty($dg['hinh_anh'])): ?>
                                            <div class="bs-reviews-image-note">
                                                ▧ Có hình ảnh đính kèm
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="bs-reviews-response">
                                        <?= nl2br(e($dg['phan_hoi_shop'] ?? 'Chưa phản hồi')) ?>
                                    </div>
                                </td>

                                <td>
                                    <?php if ((int)$dg['hien_thi'] === 1): ?>

                                        <span class="bs-reviews-status bs-reviews-status-active">
                                            Đang hiển thị
                                        </span>

                                    <?php else: ?>

                                        <span class="bs-reviews-status bs-reviews-status-hidden">
                                            Đã ẩn
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="bs-reviews-date">
                                        <?= e($dg['ngay_tao']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="bs-reviews-action">

                                        <?php if ((int)$dg['hien_thi'] === 1): ?>

                                            <form
                                                method="POST"
                                                onsubmit="return confirm('Ẩn đánh giá này?')"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e(csrf()) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int)$dg['id'] ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="hanh_dong"
                                                    value="an"
                                                >

                                                <button
                                                    type="submit"
                                                    class="bs-reviews-btn bs-reviews-btn-hide"
                                                >
                                                    Ẩn đánh giá
                                                </button>
                                            </form>

                                        <?php else: ?>

                                            <form
                                                method="POST"
                                                onsubmit="return confirm('Khôi phục đánh giá này?')"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e(csrf()) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int)$dg['id'] ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="hanh_dong"
                                                    value="khoi_phuc"
                                                >

                                                <button
                                                    type="submit"
                                                    class="bs-reviews-btn bs-reviews-btn-restore"
                                                >
                                                    Khôi phục
                                                </button>
                                            </form>

                                        <?php endif; ?>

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
