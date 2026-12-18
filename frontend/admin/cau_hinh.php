
<?php
require_once __DIR__ . '/../../backend/core/app.php';
yeu_cau_vai_tro(['admin']);

require_once __DIR__ . '/../../backend/admin/cau_hinh.php';

require __DIR__ . '/../layout/header_admin.php';
?>

<style>
/* =========================================================
   BOOK SHOP - ADMIN SYSTEM CONFIGURATION
========================================================= */
.bs-config-page {
    max-width: 1100px;
    margin: 28px auto;
    padding: 0 20px 35px;
    color: #292524;
}

.bs-config-page * {
    box-sizing: border-box;
}

.bs-config-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 25px;
}

.bs-config-heading h2 {
    margin: 0 0 7px;
    color: #1c1917;
    font-size: 25px;
    font-weight: 750;
}

.bs-config-heading p {
    margin: 0;
    color: #78716c;
    font-size: 14px;
    line-height: 1.6;
}

.bs-config-heading-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 13px;
    border: 1px solid #a7f3d0;
    border-radius: 30px;
    background: #ecfdf5;
    color: #047857;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.bs-config-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 17px;
    border-radius: 9px;
    font-size: 13px;
    line-height: 1.6;
}

.bs-config-alert-error {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #b91c1c;
}

.bs-config-alert-success {
    border: 1px solid #a7f3d0;
    background: #ecfdf5;
    color: #047857;
}

.bs-config-main {
    overflow: hidden;
    border: 1px solid #e7e5e4;
    border-radius: 13px;
    background: #fffdf9;
    box-shadow: 0 2px 10px rgba(28, 25, 23, .035);
}

.bs-config-main-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 20px 23px;
    border-bottom: 1px solid #ece6d9ae6;
    background: #fffdf9;
}

.bs-config-main-icon {
    display: flex;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    background: #f0fdfa;
    color: #0f766e;
    font-size: 21px;
}

.bs-config-main-header h3 {
    margin: 0 0 5px;
    color: #292524;
    font-size: 16px;
    font-weight: 750;
}

.bs-config-main-header p {
    margin: 0;
    color: #a8a29e;
    font-size: 12px;
}

.bs-config-content {
    padding: 5px 23px;
}

.bs-config-item {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 300px;
    align-items: center;
    gap: 25px;
    padding: 22px 0;
    border-bottom: 1px solid #f0eeeb;
}

.bs-config-item:last-child {
    border-bottom: none;
}

.bs-config-info {
    min-width: 0;
}

.bs-config-info h4 {
    margin: 0 0 7px;
    color: #292524;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.5;
}

.bs-config-info p {
    margin: 0;
    color: #78716c;
    font-size: 12px;
    line-height: 1.7;
}

.bs-config-input {
    display: flex;
    align-items: center;
    gap: 10px;
}

.bs-config-input input {
    width: 100%;
    min-width: 0;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #d6d3d1;
    border-radius: 8px;
    outline: none;
    background: #fffdf9;
    color: #292524;
    font-size: 13px;
    transition: .2s;
}

.bs-config-input input:hover {
    border-color: #a8a29e;
}

.bs-config-input input:focus {
    border-color: #0f766e;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, .1);
}

.bs-config-unit {
    min-width: 65px;
    color: #78716c;
    font-size: 12px;
    white-space: nowrap;
}

.bs-config-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 18px 23px;
    border-top: 1px solid #ece6d9ae6;
    background: #fafaf9;
}

.bs-config-note {
    color: #78716c;
    font-size: 12px;
    line-height: 1.6;
}

.bs-config-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 21px;
    border: none;
    border-radius: 8px;
    background: #0f766e;
    color: #fffdf9;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}

.bs-config-submit:hover {
    background: #115e59;
    box-shadow: 0 3px 9px rgba(15, 118, 110, .17);
}

.bs-config-submit:active {
    transform: translateY(1px);
}

.bs-config-tip {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-top: 18px;
    padding: 15px 17px;
    border: 1px solid #e7e5e4;
    border-radius: 9px;
    background: #fafaf9;
}

.bs-config-tip-icon {
    color: #0f766e;
    font-size: 17px;
}

.bs-config-tip strong {
    display: block;
    margin-bottom: 4px;
    color: #44403c;
    font-size: 12px;
}

.bs-config-tip p {
    margin: 0;
    color: #78716c;
    font-size: 12px;
    line-height: 1.6;
}

@media (max-width: 750px) {
    .bs-config-item {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .bs-config-input {
        max-width: 400px;
    }
}

@media (max-width: 550px) {
    .bs-config-page {
        padding: 0 12px 25px;
    }

    .bs-config-heading {
        flex-direction: column;
    }

    .bs-config-main-header {
        padding: 17px;
    }

    .bs-config-content {
        padding: 5px 17px;
    }

    .bs-config-footer {
        flex-direction: column;
        align-items: stretch;
        padding: 16px 17px;
    }

    .bs-config-submit {
        width: 100%;
    }
}
</style>

<div class="bs-config-page">

    <!-- TIÊU ĐỀ -->
    <div class="bs-config-heading">
        <div>
            <h2>Quản lý cấu hình hệ thống</h2>
            <p>
                Thiết lập và điều chỉnh các thông số vận hành
                của nền tảng thương mại điện tử BOOK SHOP.
            </p>
        </div>

        <span class="bs-config-heading-tag">
            ⚙ CẤU HÌNH HỆ THỐNG
        </span>
    </div>

    <!-- THÔNG BÁO -->
    <?php if ($loi): ?>
        <div class="bs-config-alert bs-config-alert-error">
            <strong>!</strong>
            <span><?= e($loi) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($thong_bao): ?>
        <div class="bs-config-alert bs-config-alert-success">
            <strong>✓</strong>
            <span><?= e($thong_bao) ?></span>
        </div>
    <?php endif; ?>

    <!-- FORM CẤU HÌNH -->
    <form method="POST">

        <div class="bs-config-main">

            <div class="bs-config-main-header">

                <div class="bs-config-main-icon">
                    ⚙
                </div>

                <div>
                    <h3>Thông số vận hành</h3>
                    <p>
                        Quản lý các giá trị cấu hình đang được áp dụng trong hệ thống.
                    </p>
                </div>

            </div>

            <div class="bs-config-content">

                <?= csrf() ?>

                <?php foreach ($cau_hinh_mac_dinh as $khoa => $thong_tin): ?>

                    <div class="bs-config-item">

                        <div class="bs-config-info">

                            <h4>
                                <?= e($thong_tin['ten']) ?>
                            </h4>

                            <p>
                                <?= e($thong_tin['mo_ta']) ?>
                            </p>

                        </div>

                        <div class="bs-config-input">

                            <input
                                type="number"
                                name="gia_tri[<?= e($khoa) ?>]"
                                value="<?= e($gia_tri_hien_tai[$khoa] ?? '') ?>"
                                min="<?= e($thong_tin['min']) ?>"
                                max="<?= e($thong_tin['max']) ?>"
                                step="<?= e($thong_tin['step']) ?>"
                                required
                            >

                            <span class="bs-config-unit">
                                <?= e($thong_tin['don_vi']) ?>
                            </span>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- NÚT LƯU -->
            <div class="bs-config-footer">

                <div class="bs-config-note">
                    Kiểm tra các giá trị trước khi lưu thay đổi.
                </div>

                <button type="submit" class="bs-config-submit">
                    <span>✓</span>
                    Lưu cấu hình
                </button>

            </div>

        </div>

    </form>

    <!-- GHI CHÚ -->
    <div class="bs-config-tip">

        <span class="bs-config-tip-icon">ⓘ</span>

        <div>
            <strong>Lưu ý khi thay đổi cấu hình</strong>
            <p>
                Các thông số cần nằm trong phạm vi giá trị cho phép.
                Sau khi lưu thành công, hệ thống sẽ áp dụng các giá trị
                cấu hình mới theo cơ chế xử lý hiện tại.
            </p>
        </div>

    </div>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
