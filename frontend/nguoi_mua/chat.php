
<?php
// NOTE: Kết nối file xử lý đăng ký Shop ở backend.
// Backend phụ trách xử lý dữ liệu và lưu thông tin Shop.
require_once __DIR__ . '/../../backend/nguoi_mua/dang_ky_shop.php';

// NOTE: Nạp phần giao diện header dùng chung của website.
require __DIR__ . '/../layout/header.php';

// NOTE: Lấy thông báo đăng ký Shop thành công.
$flash = flash_get('success');
?>

<style>
/* NOTE: Khung chính của trang đăng ký Shop */
.shop-register {
    max-width: 650px;
    margin: 35px auto;
    padding: 28px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.07);
}

/* NOTE: Tiêu đề trang */
.shop-register h2 {
    margin-bottom: 10px;
    color: #222;
}

/* NOTE: Phần mô tả chức năng đăng ký Shop */
.shop-register .desc {
    color: #666;
    margin-bottom: 24px;
}

/* NOTE: Định dạng nhãn của các ô nhập liệu */
.shop-register label {
    display: block;
    margin: 16px 0 7px;
    font-weight: 600;
}

/* NOTE: Định dạng ô nhập tên Shop và địa chỉ */
.shop-register input,
.shop-register textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    font-size: 15px;
    box-sizing: border-box;
}

/* NOTE: Định dạng riêng ô nhập địa chỉ lấy hàng */
.shop-register textarea {
    min-height: 100px;
    resize: vertical;
}

/* NOTE: Định dạng nút gửi yêu cầu đăng ký Shop */
.shop-register button {
    margin-top: 20px;
    padding: 12px 22px;
    border: none;
    border-radius: 7px;
    background: #2563eb;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

/* NOTE: Đổi màu nút khi người dùng di chuột */
.shop-register button:hover {
    background: #1d4ed8;
}

/* NOTE: Định dạng chung cho các hộp thông báo */
.shop-alert {
    padding: 12px 15px;
    border-radius: 7px;
    margin-bottom: 16px;
}

/* NOTE: Giao diện thông báo lỗi */
.shop-error {
    background: #fee2e2;
    color: #991b1b;
}

/* NOTE: Giao diện thông báo thành công */
.shop-success {
    background: #dcfce7;
    color: #166534;
}

/* NOTE: Khung hiển thị thông tin Shop đã đăng ký */
.shop-info {
    background: #eff6ff;
    color: #1e40af;
    padding: 18px;
    border-radius: 8px;
}

/* NOTE: Khoảng cách giữa các dòng thông tin Shop */
.shop-info p {
    margin: 8px 0;
}
</style>

<!-- NOTE: Khu vực nội dung chính của trang đăng ký Shop -->
<div class="shop-register">

    <!-- NOTE: Tiêu đề chức năng -->
    <h2>Đăng ký mở Shop</h2>

    <!-- NOTE: Mô tả mục đích đăng ký Shop -->
    <p class="desc">
        Đăng ký shop để bắt đầu kinh doanh sách trên BOOK_SHOP.
    </p>

    <!-- NOTE: Hiển thị thông báo khi đăng ký thành công -->
    <?php if ($flash): ?>
        <div class="shop-alert shop-success">
            <?= e($flash) ?>
        </div>
    <?php endif; ?>

    <!-- NOTE: Hiển thị thông báo lỗi nếu quá trình đăng ký thất bại -->
    <?php if ($loi !== ''): ?>
        <div class="shop-alert shop-error">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <!-- NOTE: Nếu người dùng đã có Shop thì hiển thị thông tin Shop -->
    <?php if ($shop): ?>

        <div class="shop-info">
            <h3>Bạn đã đăng ký Shop</h3>

            <!-- NOTE: Hiển thị tên Shop -->
            <p>
                <strong>Tên Shop:</strong>
                <?= e($shop['ten_shop']) ?>
            </p>

            <!-- NOTE: Hiển thị địa chỉ lấy hàng -->
            <p>
                <strong>Địa chỉ lấy hàng:</strong>
                <?= e($shop['dia_chi_lay_hang']) ?>
            </p>
        </div>

    <?php else: ?>

        <!-- NOTE: Form gửi thông tin đăng ký Shop bằng phương thức POST -->
        <form method="POST">

            <!-- NOTE: CSRF token giúp bảo vệ form khỏi yêu cầu giả mạo -->
            <input type="hidden" name="_csrf" value="<?= e(csrf()) ?>">

            <!-- NOTE: Ô nhập tên Shop -->
            <label for="ten">Tên Shop</label>
            <input
                type="text"
                id="ten"
                name="ten"
                maxlength="255"
                placeholder="Nhập tên shop"
                value="<?= e(p('ten')) ?>"
                required
            >

            <!-- NOTE: Ô nhập địa chỉ lấy hàng -->
            <label for="dc">Địa chỉ lấy hàng</label>
            <textarea
                id="dc"
                name="dc"
                placeholder="Nhập địa chỉ lấy hàng"
                required
            ><?= e(p('dc')) ?></textarea>

            <!-- NOTE: Nút gửi thông tin đăng ký Shop -->
            <button type="submit">
                Đăng ký Shop
            </button>
        </form>

    <?php endif; ?>
</div>

<!-- NOTE: Nạp phần giao diện footer dùng chung của website -->
<?php require __DIR__ . '/../layout/footer.php'; ?>
