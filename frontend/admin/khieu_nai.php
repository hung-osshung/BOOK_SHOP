
<?php
require_once __DIR__ . '/../../backend/admin/khieu_nai.php';
require __DIR__ . '/../layout/header_admin.php';

$nhan_trang_thai = [
    'khieu_nai' => 'Chờ Admin xử lý',
    'chap_nhan' => 'Đã chấp nhận',
    'tu_choi' => 'Đã từ chối',
    'da_hoan_tien' => 'Đã hoàn tiền',
    'cho_shop' => 'Chờ Shop phản hồi',
    'shop_tu_choi' => 'Shop từ chối'
];

$class_trang_thai = [
    'khieu_nai' => 'pending',
    'chap_nhan' => 'accepted',
    'tu_choi' => 'rejected',
    'da_hoan_tien' => 'refunded',
    'cho_shop' => 'waiting',
    'shop_tu_choi' => 'rejected'
];
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN COMPLAINTS
========================================================= */
.bs-complaints-page {
    max-width: 1250px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-complaints-page * {
    box-sizing: border-box;
}

.bs-complaints-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 18px;
    margin-bottom: 24px;
}

.bs-complaints-heading h2 {
    margin: 0 0 7px;
    color: #1c1917;
    font-size: 25px;
    font-weight: 750;
}

.bs-complaints-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
}

.bs-complaints-label {
    padding: 8px 13px;
    border: 1px solid #fde68a;
    border-radius: 30px;
    background: #fffbeb;
    color: #a16207;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-complaints-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 22px;
}

.bs-complaints-stat {
    position: relative;
    overflow: hidden;
    padding: 19px;
    border: 1px solid #e7e5e4;
    border-radius: 12px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-complaints-stat-label {
    display: block;
    color: #78716c;
    font-size: 12px;
    font-weight: 650;
}

.bs-complaints-stat-value {
    display: block;
    margin-top: 9px;
    color: #1c1917;
    font-size: 27px;
    font-weight: 750;
}

.bs-complaints-stat-icon {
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
    font-size: 18px;
}

.bs-complaints-stat:nth-child(2) .bs-complaints-stat-icon {
    background: #fffbeb;
    color: #a16207;
}

.bs-complaints-stat:nth-child(3) .bs-complaints-stat-icon {
    background: #ecfdf5;
    color: #047857;
}

.bs-complaints-stat:nth-child(4) .bs-complaints-stat-icon {
    background: #fef2f2;
    color: #b91c1c;
}

.bs-complaints-card {
    margin-bottom: 22px;
    padding: 22px;
    border: 1px solid #e7e5e4;
    border-radius: 13px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-complaints-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.bs-complaints-card-header h3 {
    margin: 0;
    color: #292524;
    font-size: 16px;
    font-weight: 750;
}

.bs-complaints-filter {
    display: grid;
    grid-template-columns: minmax(200px, 1.5fr) minmax(170px, 1fr) auto auto;
    gap: 11px;
}

.bs-complaints-filter input,
.bs-complaints-filter select {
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

.bs-complaints-filter input:focus,
.bs-complaints-filter select:focus,
.bs-complaints-form textarea:focus {
    border-color: #0f766e;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, .08);
}

.bs-complaints-btn {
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
    font-weight: 750;
    text-decoration: none;
    transition: .2s;
    white-space: nowrap;
}

.bs-complaints-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.96);
}

.bs-complaints-btn-primary {
    background: #0f766e;
    color: #fffdf9;
}

.bs-complaints-btn-secondary {
    border-color: #e7e5e4;
    background: #efe9dc;
    color: #57534e;
}

.bs-complaints-btn-success {
    background: #ecfdf5;
    border-color: #a7f3d0;
    color: #047857;
}

.bs-complaints-btn-danger {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

.bs-complaints-item {
    margin-bottom: 18px;
    overflow: hidden;
    border: 1px solid #e7e5e4;
    border-radius: 11px;
    background: #fffdf9;
}

.bs-complaints-item:last-child {
    margin-bottom: 0;
}

.bs-complaints-item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 15px 18px;
    border-bottom: 1px solid #ece6d9ae6;
    background: #fafaf9;
}

.bs-complaints-item-title {
    color: #292524;
    font-size: 14px;
    font-weight: 750;
}

.bs-complaints-item-title small {
    display: block;
    margin-top: 4px;
    color: #a8a29e;
    font-size: 11px;
    font-weight: 500;
}

.bs-complaints-status {
    display: inline-flex;
    padding: 6px 11px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
}

.bs-complaints-status-pending {
    background: #fffbeb;
    color: #a16207;
}

.bs-complaints-status-accepted {
    background: #ecfdf5;
    color: #047857;
}

.bs-complaints-status-rejected {
    background: #fef2f2;
    color: #b91c1c;
}

.bs-complaints-status-refunded {
    background: #e3f1ee;
    color: #0f766e;
}

.bs-complaints-status-waiting {
    background: #f5f3ff;
    color: #6d28d9;
}

.bs-complaints-item-body {
    padding: 20px;
}

.bs-complaints-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 18px;
}

.bs-complaints-info-box {
    padding: 15px;
    border: 1px solid #ece6d9ae6;
    border-radius: 9px;
    background: #fffdf9;
}

.bs-complaints-info-box h4 {
    margin: 0 0 12px;
    color: #0f766e;
    font-size: 13px;
    font-weight: 750;
}

.bs-complaints-info-box p {
    margin: 7px 0;
    color: #57534e;
    font-size: 13px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.bs-complaints-info-box strong {
    color: #44403c;
}

.bs-complaints-divider {
    height: 1px;
    margin: 18px 0;
    border: 0;
    background: #ece6d9ae6;
}

.bs-complaints-product {
    padding: 15px;
    border: 1px solid #ece6d9ae6;
    border-radius: 9px;
    background: #fafaf9;
}

.bs-complaints-product h4,
.bs-complaints-detail h4 {
    margin: 0 0 11px;
    color: #44403c;
    font-size: 13px;
    font-weight: 750;
}

.bs-complaints-product p {
    margin: 7px 0;
    color: #57534e;
    font-size: 13px;
    line-height: 1.6;
}

.bs-complaints-product strong {
    color: #292524;
}

.bs-complaints-money {
    color: #0f766e !important;
    font-size: 15px !important;
    font-weight: 750;
}

.bs-complaints-detail {
    margin-top: 17px;
}

.bs-complaints-detail-content {
    padding: 13px 15px;
    border: 1px solid #ece6d9ae6;
    border-radius: 8px;
    background: #fafaf9;
    color: #57534e;
    font-size: 13px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.bs-complaints-detail-shop {
    border-color: #e3f1ee;
    background: #f8fbff;
}

.bs-complaints-detail-admin {
    border-color: #d5e8e4;
    background: #f0fdfa;
}

.bs-complaints-date {
    margin-top: 16px;
    color: #a8a29e;
    font-size: 12px;
}

.bs-complaints-form {
    margin-top: 20px;
    padding: 18px;
    border: 1px solid #d5e8e4;
    border-radius: 10px;
    background: #f8fdfc;
}

.bs-complaints-form label {
    display: block;
    margin-bottom: 9px;
    color: #44403c;
    font-size: 13px;
    font-weight: 750;
}

.bs-complaints-form textarea {
    width: 100%;
    min-height: 95px;
    padding: 11px 12px;
    border: 1px solid #e7e5e4;
    border-radius: 8px;
    outline: none;
    resize: vertical;
    background: #fffdf9;
    color: #292524;
    font-size: 13px;
}

.bs-complaints-form-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 12px;
}

.bs-complaints-empty {
    padding: 38px 15px;
    border: 1px dashed #d6d3d1;
    border-radius: 10px;
    background: #fafaf9;
    color: #78716c;
    font-size: 13px;
    text-align: center;
}

.bs-complaints-empty strong {
    display: block;
    margin-bottom: 6px;
    color: #44403c;
    font-size: 14px;
}

@media (max-width: 900px) {
    .bs-complaints-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-complaints-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-complaints-filter input {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .bs-complaints-page {
        padding: 0 12px 25px;
    }

    .bs-complaints-heading {
        flex-direction: column;
    }

    .bs-complaints-card {
        padding: 16px;
    }

    .bs-complaints-filter {
        grid-template-columns: 1fr;
    }

    .bs-complaints-filter input {
        grid-column: auto;
    }

    .bs-complaints-filter .bs-complaints-btn {
        width: 100%;
    }

    .bs-complaints-info-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .bs-complaints-item-body {
        padding: 14px;
    }

    .bs-complaints-form-actions {
        flex-direction: column;
    }

    .bs-complaints-form-actions button {
        width: 100%;
    }
}

@media (max-width: 420px) {
    .bs-complaints-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="bs-complaints-page">

    <!-- TIÊU ĐỀ -->
    <div class="bs-complaints-heading">
        <div>
            <h2>Quản lý khiếu nại và trả hàng</h2>
            <p>Tiếp nhận, xem xét và đưa ra quyết định xử lý các yêu cầu từ người mua.</p>
        </div>

        <span class="bs-complaints-label">
            ● HỖ TRỢ VÀ GIẢI QUYẾT TRANH CHẤP
        </span>
    </div>

    <!-- THỐNG KÊ -->
    <div class="bs-complaints-stats">

        <div class="bs-complaints-stat">
            <span class="bs-complaints-stat-label">Tổng yêu cầu</span>
            <span class="bs-complaints-stat-value">
                <?= (int)($thong_ke['tong'] ?? 0) ?>
            </span>
            <span class="bs-complaints-stat-icon">▤</span>
        </div>

        <div class="bs-complaints-stat">
            <span class="bs-complaints-stat-label">Chờ xử lý</span>
            <span class="bs-complaints-stat-value">
                <?= (int)($thong_ke['cho_xu_ly'] ?? 0) ?>
            </span>
            <span class="bs-complaints-stat-icon">◷</span>
        </div>

        <div class="bs-complaints-stat">
            <span class="bs-complaints-stat-label">Đã chấp nhận</span>
            <span class="bs-complaints-stat-value">
                <?= (int)($thong_ke['chap_nhan'] ?? 0) ?>
            </span>
            <span class="bs-complaints-stat-icon">✓</span>
        </div>

        <div class="bs-complaints-stat">
            <span class="bs-complaints-stat-label">Đã từ chối</span>
            <span class="bs-complaints-stat-value">
                <?= (int)($thong_ke['tu_choi'] ?? 0) ?>
            </span>
            <span class="bs-complaints-stat-icon">✕</span>
        </div>

    </div>

    <!-- BỘ LỌC -->
    <section class="bs-complaints-card">

        <div class="bs-complaints-card-header">
            <h3>Tìm kiếm và lọc khiếu nại</h3>
        </div>

        <form method="GET" class="bs-complaints-filter">

            <input
                type="text"
                name="q"
                placeholder="Tìm theo người mua, shop, sách hoặc mã đơn..."
                value="<?= e($tu_khoa) ?>"
            >

            <select name="trang_thai">
                <option value="">Tất cả trạng thái</option>

                <option value="khieu_nai" <?= $trang_thai === 'khieu_nai' ? 'selected' : '' ?>>
                    Chờ Admin xử lý
                </option>

                <option value="chap_nhan" <?= $trang_thai === 'chap_nhan' ? 'selected' : '' ?>>
                    Đã chấp nhận
                </option>

                <option value="tu_choi" <?= $trang_thai === 'tu_choi' ? 'selected' : '' ?>>
                    Đã từ chối
                </option>

                <option value="da_hoan_tien" <?= $trang_thai === 'da_hoan_tien' ? 'selected' : '' ?>>
                    Đã hoàn tiền
                </option>
            </select>

            <button type="submit" class="bs-complaints-btn bs-complaints-btn-primary">
                Tìm kiếm
            </button>

            <a href="khieu_nai.php" class="bs-complaints-btn bs-complaints-btn-secondary">
                Làm mới
            </a>

        </form>

    </section>

    <!-- DANH SÁCH KHIẾU NẠI -->
    <section class="bs-complaints-card">

        <div class="bs-complaints-card-header">
            <h3>Danh sách khiếu nại</h3>
            <span class="bs-complaints-count">
                <?= count($ds) ?> yêu cầu
            </span>
        </div>

        <?php if (empty($ds)): ?>

            <div class="bs-complaints-empty">
                <strong>Chưa có khiếu nại phù hợp</strong>
                Không tìm thấy yêu cầu nào theo điều kiện tìm kiếm hiện tại.
            </div>

        <?php else: ?>

            <?php foreach ($ds as $item): ?>

                <?php
                $trang_thai_item = $item['trang_thai'];
                $ten_trang_thai = $nhan_trang_thai[$trang_thai_item] ?? $trang_thai_item;
                $mau_trang_thai = $class_trang_thai[$trang_thai_item] ?? 'waiting';
                ?>

                <article class="bs-complaints-item">

                    <!-- ĐẦU THẺ -->
                    <div class="bs-complaints-item-header">

                        <div class="bs-complaints-item-title">
                            Khiếu nại #<?= (int)$item['id'] ?>
                            - Đơn hàng #<?= (int)$item['don_hang_id'] ?>

                            <small>
                                Mã yêu cầu: #<?= (int)$item['id'] ?>
                            </small>
                        </div>

                        <span class="bs-complaints-status bs-complaints-status-<?= e($mau_trang_thai) ?>">
                            <?= e($ten_trang_thai) ?>
                        </span>

                    </div>

                    <div class="bs-complaints-item-body">

                        <!-- NGƯỜI MUA VÀ SHOP -->
                        <div class="bs-complaints-info-grid">

                            <div class="bs-complaints-info-box">
                                <h4>Thông tin người mua</h4>

                                <p>
                                    <strong>Họ tên:</strong>
                                    <?= e($item['ten_nguoi_mua']) ?>
                                </p>

                                <p>
                                    <strong>Email:</strong>
                                    <?= e($item['email_nguoi_mua']) ?>
                                </p>
                            </div>

                            <div class="bs-complaints-info-box">
                                <h4>Thông tin Shop</h4>

                                <p>
                                    <strong>Tên Shop:</strong>
                                    <?= e($item['ten_shop']) ?>
                                </p>

                                <p>
                                    <strong>Người bán:</strong>
                                    <?= e($item['ten_nguoi_ban']) ?>
                                </p>
                            </div>

                        </div>

                        <!-- SẢN PHẨM VÀ ĐƠN HÀNG -->
                        <div class="bs-complaints-product">

                            <h4>Thông tin sản phẩm và yêu cầu hoàn tiền</h4>

                            <p>
                                <strong>Sách:</strong>
                                <?= e($item['ten_san_pham']) ?>
                            </p>

                            <p>
                                <strong>Số lượng:</strong>
                                <?= (int)$item['so_luong'] ?>
                            </p>

                            <p class="bs-complaints-money">
                                Số tiền yêu cầu hoàn:
                                <?= number_format((float)$item['so_tien_hoan'], 0, ',', '.') ?> VNĐ
                            </p>

                        </div>

                        <!-- LÝ DO -->
                        <div class="bs-complaints-detail">
                            <h4>Lý do trả hàng / khiếu nại</h4>

                            <div class="bs-complaints-detail-content">
                                <?= nl2br(e($item['ly_do'])) ?>
                            </div>
                        </div>

                        <!-- MINH CHỨNG -->
                        <?php if (!empty($item['minh_chung'])): ?>
                            <div class="bs-complaints-detail">
                                <h4>Minh chứng</h4>

                                <div class="bs-complaints-detail-content">
                                    <?= nl2br(e($item['minh_chung'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- PHẢN HỒI SHOP -->
                        <?php if (!empty($item['phan_hoi_shop'])): ?>
                            <div class="bs-complaints-detail">
                                <h4>Phản hồi của Shop</h4>

                                <div class="bs-complaints-detail-content bs-complaints-detail-shop">
                                    <?= nl2br(e($item['phan_hoi_shop'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- KẾT LUẬN ADMIN -->
                        <?php if (!empty($item['ket_luan_admin'])): ?>
                            <div class="bs-complaints-detail">
                                <h4>Kết luận của Admin</h4>

                                <div class="bs-complaints-detail-content bs-complaints-detail-admin">
                                    <?= nl2br(e($item['ket_luan_admin'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="bs-complaints-date">
                            Ngày gửi yêu cầu: <?= e($item['ngay_tao']) ?>
                        </div>

                        <!-- FORM XỬ LÝ -->
                        <?php if ($item['trang_thai'] === 'khieu_nai'): ?>

                            <form method="POST" class="bs-complaints-form">

                                <?= csrf() ?>

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$item['id'] ?>"
                                >

                                <label>Kết luận xử lý của Admin</label>

                                <textarea
                                    name="ket_luan"
                                    rows="3"
                                    required
                                    placeholder="Nhập lý do và kết luận xử lý khiếu nại..."
                                ></textarea>

                                <div class="bs-complaints-form-actions">

                                    <button
                                        type="submit"
                                        name="hanh_dong"
                                        value="chap_nhan"
                                        class="bs-complaints-btn bs-complaints-btn-success"
                                        onclick="return confirm('Xác nhận chấp nhận khiếu nại này?')"
                                    >
                                        ✓ Chấp nhận khiếu nại
                                    </button>

                                    <button
                                        type="submit"
                                        name="hanh_dong"
                                        value="tu_choi"
                                        class="bs-complaints-btn bs-complaints-btn-danger"
                                        onclick="return confirm('Xác nhận từ chối khiếu nại này?')"
                                    >
                                        ✕ Từ chối khiếu nại
                                    </button>

                                </div>

                            </form>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
