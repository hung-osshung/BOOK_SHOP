
<?php
require __DIR__ . '/../../backend/nguoi_ban/ho_so_shop.php';

$pageTitle = 'Hồ sơ cá nhân — BOOK SHOP';
require __DIR__ . '/../layout/header.php';

$logoUrl = '';

if (!empty($shop['logo'])) {
    $logoUrl = ROOT . '/uploads/shop/' . rawurlencode($shop['logo']);
}

$thongBaoThanhCong = flash_get('success');
$thongBaoLoi = flash_get('error');
?>

<style>
.hs-container {
    max-width: 1050px;
    margin: 35px auto;
    padding: 0 20px 50px;
}

.hs-heading {
    margin-bottom: 25px;
}

.hs-heading h1 {
    font-size: 27px;
    margin: 0 0 8px;
    color: #222;
}

.hs-heading p {
    color: #777;
    margin: 0;
    line-height: 1.6;
}

.hs-alert {
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
    line-height: 1.5;
}

.hs-success {
    background: #e8f7ee;
    color: #18733c;
    border: 1px solid #b8e4c7;
}

.hs-error {
    background: #fff0f0;
    color: #b42318;
    border: 1px solid #f3c2c2;
}

.hs-card {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 22px;
    box-shadow: 0 3px 12px rgba(0,0,0,.035);
}

.hs-card h2 {
    font-size: 19px;
    margin: 0 0 22px;
    color: #222;
}

.hs-form-group {
    margin-bottom: 20px;
}

.hs-form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.hs-form-group input,
.hs-form-group textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-family: inherit;
    font-size: 14px;
    box-sizing: border-box;
    outline: none;
}

.hs-form-group input:focus,
.hs-form-group textarea:focus {
    border-color: #2878d0;
    box-shadow: 0 0 0 3px rgba(40,120,208,.1);
}

.hs-form-group textarea {
    min-height: 125px;
    resize: vertical;
}

.hs-help {
    display: block;
    margin-top: 7px;
    font-size: 12px;
    color: #888;
}

.hs-logo-area {
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: wrap;
}

.hs-logo-preview {
    width: 115px;
    height: 115px;
    border: 1px dashed #ccc;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #f8f8f8;
    color: #999;
}

.hs-logo-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hs-status {
    padding: 13px 15px;
    background: #f1f7ff;
    border-radius: 8px;
    color: #285b91;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 20px;
}

.hs-button {
    display: inline-block;
    border: none;
    padding: 12px 22px;
    border-radius: 8px;
    background: #2878d0;
    color: #fff;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    font-family: inherit;
}

.hs-button:hover {
    background: #1e61ad;
}

.hs-button-danger {
    background: #d97706;
}

.hs-button-danger:hover {
    background: #b45309;
}

.hs-vacation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.hs-vacation-info {
    flex: 1;
    min-width: 220px;
}

.hs-vacation-info h3 {
    font-size: 16px;
    margin: 0 0 8px;
}

.hs-vacation-info p {
    color: #777;
    font-size: 13px;
    line-height: 1.6;
    margin: 0;
}

.hs-badge {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}

.hs-badge-active {
    color: #18733c;
    background: #e8f7ee;
}

.hs-badge-vacation {
    color: #a15c00;
    background: #fff3dc;
}

@media (max-width: 600px) {
    .hs-container {
        margin-top: 20px;
        padding: 0 12px 30px;
    }

    .hs-card {
        padding: 18px;
    }

    .hs-heading h1 {
        font-size: 23px;
    }

    .hs-logo-area {
        align-items: flex-start;
    }
}
</style>

<div class="hs-container">

    <div class="hs-heading">
        <h1>Hồ sơ cá nhân</h1>
        <p>Quản lý thông tin cửa hàng và trạng thái hoạt động của bạn.</p>
    </div>

    <?php if ($thongBaoThanhCong): ?>
        <div class="hs-alert hs-success">
            ✓ <?= e($thongBaoThanhCong) ?>
        </div>
    <?php endif; ?>

    <?php if ($thongBaoLoi): ?>
        <div class="hs-alert hs-error">
            ⚠ <?= e($thongBaoLoi) ?>
        </div>
    <?php endif; ?>

    <!-- THÔNG TIN SHOP -->
    <section class="hs-card">
        <h2>Thông tin cửa hàng</h2>

        <form method="post" enctype="multipart/form-data">

            <?= csrf() ?>

            <input type="hidden" name="hanh_dong" value="cap_nhat_ho_so">

            <div class="hs-form-group">
                <label>Logo cửa hàng</label>

                <div class="hs-logo-area">
                    <div class="hs-logo-preview">
                        <?php if ($logoUrl): ?>
                            <img
                                src="<?= e($logoUrl) ?>"
                                alt="Logo cửa hàng"
                                id="logo-preview"
                            >
                        <?php else: ?>
                            <span id="logo-placeholder">Chưa có logo</span>
                            <img
                                src=""
                                alt="Logo xem trước"
                                id="logo-preview"
                                style="display:none"
                            >
                        <?php endif; ?>
                    </div>

                    <div>
                        <input
                            type="file"
                            name="logo"
                            id="logo-input"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <span class="hs-help">
                            JPG, PNG hoặc WEBP. Dung lượng tối đa 2 MB.
                        </span>
                    </div>
                </div>
            </div>

            <div class="hs-form-group">
                <label for="ten_shop">Tên cửa hàng *</label>

                <input
                    type="text"
                    id="ten_shop"
                    name="ten_shop"
                    maxlength="150"
                    value="<?= e($shop['ten_shop'] ?? '') ?>"
                    required
                >
            </div>

            <div class="hs-form-group">
                <label for="mo_ta">Mô tả cửa hàng</label>

                <textarea
                    id="mo_ta"
                    name="mo_ta"
                    maxlength="5000"
                    placeholder="Giới thiệu về cửa hàng, sách đang kinh doanh..."
                ><?= e($shop['mo_ta'] ?? '') ?></textarea>
            </div>

            <div class="hs-form-group">
                <label for="dia_chi_lay_hang">Địa chỉ lấy hàng *</label>

                <input
                    type="text"
                    id="dia_chi_lay_hang"
                    name="dia_chi_lay_hang"
                    maxlength="255"
                    value="<?= e($shop['dia_chi_lay_hang'] ?? '') ?>"
                    required
                >
            </div>

            <div class="hs-status">
                Shop đang hoạt động. Trạng thái xét duyệt do quản trị viên quản lý.
            </div>

            <button type="submit" class="hs-button">
                Lưu thay đổi
            </button>

        </form>
    </section>

    <!-- CHẾ ĐỘ TẠM NGHỈ -->
    <section class="hs-card">

        <h2>Trạng thái hoạt động</h2>

        <div class="hs-vacation">

            <div class="hs-vacation-info">

                <?php if ((int)$shop['tam_nghi'] === 1): ?>

                    <span class="hs-badge hs-badge-vacation">
                        Đang tạm nghỉ
                    </span>

                    <h3>Cửa hàng đang tạm nghỉ</h3>

                    <p>
                        Bạn có thể bật lại trạng thái hoạt động khi sẵn sàng
                        tiếp tục kinh doanh.
                    </p>

                <?php else: ?>

                    <span class="hs-badge hs-badge-active">
                        Đang hoạt động
                    </span>

                    <h3>Cửa hàng đang kinh doanh</h3>

                    <p>
                        Bạn có thể chuyển sang chế độ tạm nghỉ khi không thể
                        xử lý đơn hàng trong một khoảng thời gian.
                    </p>

                <?php endif; ?>

            </div>

            <form
                method="post"
                onsubmit="return confirm('Bạn có chắc chắn muốn thay đổi trạng thái cửa hàng?');"
            >

                <?= csrf() ?>

                <input
                    type="hidden"
                    name="hanh_dong"
                    value="doi_tam_nghi"
                >

                <?php if ((int)$shop['tam_nghi'] === 1): ?>

                    <input type="hidden" name="tam_nghi" value="0">

                    <button type="submit" class="hs-button">
                        Hoạt động trở lại
                    </button>

                <?php else: ?>

                    <input type="hidden" name="tam_nghi" value="1">

                    <button
                        type="submit"
                        class="hs-button hs-button-danger"
                    >
                        Bật chế độ tạm nghỉ
                    </button>

                <?php endif; ?>

            </form>

        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('logo-input');
    const preview = document.getElementById('logo-preview');
    const placeholder = document.getElementById('logo-placeholder');

    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Logo không được vượt quá 2 MB.');
            this.value = '';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';

        if (placeholder) {
            placeholder.style.display = 'none';
        }
    });
});
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
