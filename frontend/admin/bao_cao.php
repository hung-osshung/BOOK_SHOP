
<?php
require __DIR__ . '/../../backend/admin/bao_cao.php';
require __DIR__ . '/../layout/header_admin.php';

$ten_loai = [
    'san_pham' => 'Sản phẩm',
    'shop' => 'Shop',
    'danh_gia' => 'Đánh giá'
];

$ten_trang_thai = [
    'cho_xu_ly' => 'Chờ xử lý',
    'da_xu_ly' => 'Đã xử lý',
    'bo_qua' => 'Bỏ qua'
];
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN REPORTS
========================================================= */
.bs-reports-page {
    max-width: 1300px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-reports-page * {
    box-sizing: border-box;
}

.bs-reports-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 18px;
    margin-bottom: 24px;
}

.bs-reports-heading h2 {
    margin: 0 0 7px;
    color: #1c1917;
    font-size: 25px;
    font-weight: 750;
}

.bs-reports-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
}

.bs-reports-label {
    padding: 8px 13px;
    border: 1px solid #d5e8e4;
    border-radius: 30px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-reports-card {
    margin-bottom: 22px;
    padding: 22px;
    border: 1px solid #e7e5e4;
    border-radius: 13px;
    background: #fffdf9;
    box-shadow: 0 2px 8px rgba(28, 25, 23, .025);
}

.bs-reports-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.bs-reports-card-header h3 {
    margin: 0;
    color: #292524;
    font-size: 16px;
    font-weight: 750;
}

.bs-reports-count {
    display: inline-flex;
    min-width: 32px;
    height: 29px;
    padding: 0 10px;
    justify-content: center;
    align-items: center;
    border-radius: 30px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 12px;
    font-weight: 750;
}

.bs-reports-filter {
    display: grid;
    grid-template-columns: minmax(200px, 1.6fr) repeat(2, minmax(150px, 1fr)) auto auto;
    gap: 11px;
    align-items: center;
}

.bs-reports-filter input,
.bs-reports-filter select {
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

.bs-reports-filter input:focus,
.bs-reports-filter select:focus,
.bs-reports-note:focus {
    border-color: #0f766e;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, .08);
}

.bs-reports-btn {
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

.bs-reports-btn:hover {
    transform: translateY(-1px);
    filter: brightness(.96);
}

.bs-reports-btn-primary {
    background: #0f766e;
    color: #fffdf9;
}

.bs-reports-btn-secondary {
    border-color: #e7e5e4;
    background: #efe9dc;
    color: #57534e;
}

.bs-reports-btn-success {
    background: #ecfdf5;
    border-color: #a7f3d0;
    color: #047857;
}

.bs-reports-btn-danger {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

.bs-reports-table-wrap {
    overflow-x: auto;
    border: 1px solid #ece6d9ae6;
    border-radius: 10px;
}

.bs-reports-table {
    width: 100%;
    min-width: 1150px;
    border-collapse: collapse;
}

.bs-reports-table th {
    padding: 14px 12px;
    border-bottom: 1px solid #e7e5e4;
    background: #fafaf9;
    color: #78716c;
    font-size: 11px;
    font-weight: 750;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: .3px;
    white-space: nowrap;
}

.bs-reports-table td {
    padding: 13px 12px;
    border-bottom: 1px solid #f0eeeb;
    color: #57534e;
    font-size: 13px;
    vertical-align: top;
}

.bs-reports-table tbody tr:last-child td {
    border-bottom: none;
}

.bs-reports-table tbody tr:hover {
    background: #fdfdfc;
}

.bs-reports-id {
    color: #0f766e;
    font-weight: 750;
}

.bs-reports-user strong {
    display: block;
    margin-bottom: 4px;
    color: #292524;
    font-weight: 700;
}

.bs-reports-user small {
    color: #a8a29e;
    overflow-wrap: anywhere;
}

.bs-reports-type {
    display: inline-flex;
    padding: 6px 9px;
    border-radius: 7px;
    background: #efe9dc;
    color: #57534e;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-reports-status {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
}

.bs-reports-status-pending {
    background: #fffbeb;
    color: #a16207;
}

.bs-reports-status-done {
    background: #ecfdf5;
    color: #047857;
}

.bs-reports-status-skipped {
    background: #efe9dc;
    color: #78716c;
}

.bs-reports-content {
    max-width: 220px;
    overflow-wrap: anywhere;
    line-height: 1.6;
}

.bs-reports-evidence {
    max-width: 180px;
    overflow-wrap: anywhere;
    color: #78716c;
    line-height: 1.6;
}

.bs-reports-date {
    min-width: 125px;
    color: #78716c;
    white-space: nowrap;
}

.bs-reports-process {
    min-width: 190px;
}

.bs-reports-process form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin: 0;
}

.bs-reports-note {
    width: 100%;
    min-height: 70px;
    padding: 10px;
    border: 1px solid #e7e5e4;
    border-radius: 8px;
    outline: none;
    resize: vertical;
    color: #44403c;
    font-size: 12px;
}

.bs-reports-process-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.bs-reports-processed-note {
    max-width: 210px;
    padding: 10px;
    border-radius: 8px;
    background: #fafaf9;
    color: #78716c;
    font-size: 12px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.bs-reports-empty {
    padding: 38px 15px !important;
    color: #a8a29e !important;
    text-align: center;
}

.bs-reports-empty strong {
    display: block;
    margin-bottom: 6px;
    color: #57534e;
    font-size: 14px;
}

@media (max-width: 1000px) {
    .bs-reports-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .bs-reports-filter input {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .bs-reports-page {
        padding: 0 12px 25px;
    }

    .bs-reports-heading {
        flex-direction: column;
    }

    .bs-reports-card {
        padding: 16px;
    }

    .bs-reports-filter {
        grid-template-columns: 1fr;
    }

    .bs-reports-filter input {
        grid-column: auto;
    }

    .bs-reports-filter .bs-reports-btn {
        width: 100%;
    }
}
</style>

<div class="bs-reports-page">

    <!-- TIÊU ĐỀ -->
    <div class="bs-reports-heading">
        <div>
            <h2>Quản lý báo cáo</h2>
            <p>Tiếp nhận, kiểm tra và xử lý báo cáo vi phạm từ người dùng trên hệ thống.</p>
        </div>

        <span class="bs-reports-label">
            ● KIỂM SOÁT VI PHẠM
        </span>
    </div>

    <!-- BỘ LỌC -->
    <section class="bs-reports-card">

        <div class="bs-reports-card-header">
            <h3>Tìm kiếm và lọc báo cáo</h3>
        </div>

        <form method="GET" class="bs-reports-filter">

            <input
                type="text"
                name="tu_khoa"
                placeholder="Tìm người báo cáo hoặc nội dung..."
                value="<?= e($tu_khoa) ?>"
            >

            <select name="loai">
                <option value="">Tất cả loại báo cáo</option>
                <option value="san_pham" <?= $loai === 'san_pham' ? 'selected' : '' ?>>
                    Sản phẩm
                </option>
                <option value="shop" <?= $loai === 'shop' ? 'selected' : '' ?>>
                    Shop
                </option>
                <option value="danh_gia" <?= $loai === 'danh_gia' ? 'selected' : '' ?>>
                    Đánh giá
                </option>
            </select>

            <select name="trang_thai">
                <option value="">Tất cả trạng thái</option>
                <option value="cho_xu_ly" <?= $trang_thai === 'cho_xu_ly' ? 'selected' : '' ?>>
                    Chờ xử lý
                </option>
                <option value="da_xu_ly" <?= $trang_thai === 'da_xu_ly' ? 'selected' : '' ?>>
                    Đã xử lý
                </option>
                <option value="bo_qua" <?= $trang_thai === 'bo_qua' ? 'selected' : '' ?>>
                    Bỏ qua
                </option>
            </select>

            <button type="submit" class="bs-reports-btn bs-reports-btn-primary">
                Tìm kiếm
            </button>

            <a href="bao_cao.php" class="bs-reports-btn bs-reports-btn-secondary">
                Làm mới
            </a>

        </form>
    </section>

    <!-- DANH SÁCH BÁO CÁO -->
    <section class="bs-reports-card">

        <div class="bs-reports-card-header">
            <h3>Danh sách báo cáo</h3>

            <span class="bs-reports-count">
                <?= count($ds) ?> báo cáo
            </span>
        </div>

        <div class="bs-reports-table-wrap">

            <table class="bs-reports-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Người báo cáo</th>
                        <th>Loại</th>
                        <th>Đối tượng</th>
                        <th>Lý do</th>
                        <th>Bằng chứng</th>
                        <th>Ngày tạo</th>
                        <th>Trạng thái</th>
                        <th>Xử lý</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($ds)): ?>

                        <tr>
                            <td colspan="9" class="bs-reports-empty">
                                <strong>Không tìm thấy báo cáo</strong>
                                Chưa có báo cáo phù hợp với điều kiện tìm kiếm.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($ds as $r): ?>

                            <?php
                            $loai_hien_thi = $ten_loai[$r['loai']] ?? $r['loai'];

                            $trang_thai_hien_thi = $ten_trang_thai[$r['trang_thai']]
                                ?? $r['trang_thai'];

                            $class_trang_thai = [
                                'cho_xu_ly' => 'pending',
                                'da_xu_ly' => 'done',
                                'bo_qua' => 'skipped'
                            ][$r['trang_thai']] ?? 'skipped';
                            ?>

                            <tr>

                                <td>
                                    <span class="bs-reports-id">
                                        #<?= (int)$r['id'] ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="bs-reports-user">
                                        <strong><?= e($r['ho_ten']) ?></strong>
                                        <small><?= e($r['email']) ?></small>
                                    </div>
                                </td>

                                <td>
                                    <span class="bs-reports-type">
                                        <?= e($loai_hien_thi) ?>
                                    </span>
                                </td>

                                <td>
                                    #<?= (int)$r['doi_tuong_id'] ?>
                                </td>

                                <td>
                                    <div class="bs-reports-content">
                                        <?= e($r['ly_do']) ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="bs-reports-evidence">
                                        <?= e($r['bang_chung'] ?? 'Không có') ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="bs-reports-date">
                                        <?= e($r['ngay_tao']) ?>
                                    </div>
                                </td>

                                <td>
                                    <span class="bs-reports-status bs-reports-status-<?= e($class_trang_thai) ?>">
                                        <?= e($trang_thai_hien_thi) ?>
                                    </span>
                                </td>

                                <td class="bs-reports-process">

                                    <?php if ($r['trang_thai'] === 'cho_xu_ly'): ?>

                                        <form method="POST">

                                            <?= csrf() ?>

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$r['id'] ?>"
                                            >

                                            <textarea
                                                name="ghi_chu"
                                                class="bs-reports-note"
                                                placeholder="Nhập ghi chú xử lý..."
                                                required
                                            ></textarea>

                                            <div class="bs-reports-process-actions">

                                                <button
                                                    type="submit"
                                                    name="trang_thai"
                                                    value="da_xu_ly"
                                                    class="bs-reports-btn bs-reports-btn-success"
                                                >
                                                    Đã xử lý
                                                </button>

                                                <button
                                                    type="submit"
                                                    name="trang_thai"
                                                    value="bo_qua"
                                                    class="bs-reports-btn bs-reports-btn-danger"
                                                    onclick="return confirm('Bỏ qua báo cáo này?')"
                                                >
                                                    Bỏ qua
                                                </button>

                                            </div>

                                        </form>

                                    <?php else: ?>

                                        <div class="bs-reports-processed-note">
                                            <?= e($r['ghi_chu_xu_ly'] ?? 'Không có ghi chú xử lý.') ?>
                                        </div>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
