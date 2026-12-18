
<?php
// NOTE: Kết nối file xử lý đăng ký Shop ở backend.
require __DIR__ . '/../../backend/nguoi_mua/dang_ky_shop.php';

// NOTE: Nạp header giao diện chung của website.
require __DIR__ . '/../layout/header.php';

// NOTE: Khởi tạo giá trị mặc định để tránh lỗi biến chưa được định nghĩa.
$loi = $loi ?? '';
$h = $h ?? null;
?>

<style>
/* NOTE: Khung chính chứa nội dung đăng ký Shop */
.shop-container {
    max-width: 650px;
    margin: 35px auto;
    padding: 28px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.07);
}

/* NOTE: Định dạng tiêu đề trang */
.shop-container h2 {
    margin-bottom: 10px;
}

/* NOTE: Định dạng đoạn mô tả chức năng */
.shop-description {
    color: #666;
    margin-bottom: 22px;
}

/* NOTE: Định dạng nhãn của các ô nhập liệu */
.shop-container label {
    display: block;
    margin: 16px 0 7px;
    font-weight: 600;
}

/* NOTE: Định dạng ô nhập thông tin */
.shop-container input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    box-sizing: border-box;
}

/* NOTE: Định dạng nút gửi yêu cầu mở Shop */
.shop-container button {
    margin-top: 20px;
    padding: 12px 22px;
    border: none;
    border-radius: 7px;
    background: #2563eb;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

/* NOTE: Thay đổi màu nút khi di chuột */
.shop-container button:hover {
    background: #1d4ed8;
}

/* NOTE: Khung hiển thị thông báo lỗi */
.shop-error {
    padding: 12px;
    background: #fee2e2;
    color: #991b1b;
    border-radius: 7px;
    margin: 15px 0;
}

/* NOTE: Khung hiển thị thông tin hồ sơ Shop */
.shop-info {
    padding: 18px;
    background: #eff6ff;
    border-radius: 8px;
    color: #1e40af;
}

/* NOTE: Tạo khoảng cách giữa các dòng thông tin Shop */
.shop-info p {
    margin: 8px 0;
}
</style>

<!-- NOTE: Khu vực nội dung chính của trang mở Shop -->
<div class="shop-container">

    <!-- NOTE: Tiêu đề chức năng mở Shop -->
    <h2>Mở Shop</h2>

    <!-- NOTE: Mô tả mục đích gửi yêu cầu mở Shop -->
    <p class="shop-description">
        Đăng ký thông tin để gửi yêu cầu mở shop trên BOOK_SHOP.
    </p>

    <!-- NOTE: Kiểm tra và hiển thị thông báo lỗi từ backend -->
    <?php if (!empty($loi)): ?>
        <div class="shop-error">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <!-- NOTE: Nếu đã có hồ sơ Shop thì hiển thị thông tin hồ sơ -->
    <?php if ($h): ?>

        <div class="shop-info">
            <h3>Thông tin hồ sơ Shop</h3>

            <!-- NOTE: Hiển thị tên Shop -->
            <p>
                <strong>Tên Shop:</strong>
                <?= e($h['ten_shop'] ?? '') ?>
            </p>

            <!-- NOTE: Hiển thị địa chỉ lấy hàng -->
            <p>
                <strong>Địa chỉ lấy hàng:</strong>
                <?= e($h['dia_chi_lay_hang'] ?? '') ?>
            </p>

            <!-- NOTE: Hiển thị trạng thái duyệt hồ sơ Shop -->
            <p>
                <strong>Trạng thái hồ sơ:</strong>
                <?= e($h['trang_thai'] ?? 'Chưa xác định') ?>
            </p>
        </div>

    <?php else: ?>

        <!-- NOTE: Form gửi yêu cầu mở Shop bằng phương thức POST -->
        <form method="post">

            <!-- NOTE: CSRF token bảo vệ form khỏi yêu cầu giả mạo -->
            <?= csrf() ?>

            <!-- NOTE: Ô nhập tên Shop -->
            <label for="ten">Tên Shop</label>
            <input
                type="text"
                id="ten"
                name="ten"
                placeholder="Nhập tên Shop"
                value="<?= e(p('ten')) ?>"
                maxlength="255"
                required
            >

            <!-- NOTE: Ô nhập địa chỉ lấy hàng -->
            <label for="dc">Địa chỉ lấy hàng</label>
            <input
                type="text"
                id="dc"
                name="dc"
                placeholder="Nhập địa chỉ lấy hàng"
                value="<?= e(p('dc')) ?>"
                required
            >

            <!-- NOTE: Nút gửi yêu cầu đăng ký Shop để chờ duyệt -->
            <button type="submit">
                Gửi yêu cầu duyệt
            </button>
        </form>

    <?php endif; ?>
</div>

<!-- NOTE: Nạp footer giao diện chung của website -->
<?php require __DIR__ . '/../layout/footer.php'; ?>
