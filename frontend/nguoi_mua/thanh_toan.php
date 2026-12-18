
<?php
// NOTE: Gọi backend để xử lý dữ liệu thanh toán và nghiệp vụ đặt hàng.
// NOTE: Hưng phụ trách file backend/nguoi_mua/thanh_toan.php.
require __DIR__ . '/../../backend/nguoi_mua/thanh_toan.php';

// NOTE: Nạp header giao diện chung do Giao phụ trách.
require __DIR__ . '/../layout/header.php';
?>

<style>
    /* NOTE: CSS FRONTEND - khung chính của trang thanh toán. */
    .checkout-container {
        max-width: 850px;
        margin: 35px auto;
        padding: 25px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
    }

    /* NOTE: CSS FRONTEND - tiêu đề trang. */
    .checkout-title {
        margin-bottom: 10px;
        color: #333;
        font-size: 26px;
    }

    .checkout-description {
        color: #666;
        margin-bottom: 25px;
    }

    /* NOTE: CSS FRONTEND - định dạng các trường nhập thông tin. */
    .checkout-form .form-group {
        margin-bottom: 18px;
    }

    .checkout-form label {
        display: block;
        margin-bottom: 7px;
        font-weight: 600;
        color: #333;
    }

    .checkout-form input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ddd;
        border-radius: 7px;
        font-size: 15px;
        box-sizing: border-box;
    }

    .checkout-form input:focus {
        outline: none;
        border-color: #2878d0;
        box-shadow: 0 0 0 2px rgba(40, 120, 208, 0.12);
    }

    /* NOTE: CSS FRONTEND - thông báo phương thức và phí vận chuyển. */
    .shipping-notice {
        padding: 13px 15px;
        margin: 20px 0;
        background: #f0f6ff;
        border-left: 4px solid #2878d0;
        border-radius: 5px;
        color: #345477;
    }

    /* NOTE: CSS FRONTEND - khu vực hiển thị lỗi do backend trả về. */
    .checkout-error {
        padding: 12px 15px;
        margin-bottom: 18px;
        background: #fff0f0;
        border: 1px solid #f3caca;
        border-radius: 6px;
        color: #c62828;
    }

    /* NOTE: CSS FRONTEND - bố trí các nút thao tác. */
    .checkout-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .btn-order,
    .btn-back {
        display: inline-block;
        padding: 12px 22px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        font-size: 15px;
        cursor: pointer;
        text-align: center;
    }

    .btn-order {
        background: #2878d0;
        color: white;
    }

    .btn-order:hover {
        background: #185fae;
    }

    .btn-back {
        background: #eee;
        color: #333;
    }

    .btn-back:hover {
        background: #ddd;
    }

    /* NOTE: CSS FRONTEND - tối ưu giao diện trên điện thoại. */
    @media (max-width: 600px) {
        .checkout-container {
            margin: 15px;
            padding: 18px;
        }

        .checkout-actions a,
        .checkout-actions button {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<!-- NOTE: FRONTEND - khu vực nội dung chính của trang thanh toán. -->
<div class="checkout-container">
    <h2 class="checkout-title">Thanh toán đơn hàng</h2>

    <p class="checkout-description">
        Vui lòng nhập chính xác thông tin để cửa hàng giao hàng đến bạn.
    </p>

    <!-- NOTE: FRONTEND - hiển thị thông báo lỗi do backend cung cấp. -->
    <?php if (!empty($loi)): ?>
        <div class="checkout-error">
            <?= e($loi) ?>
        </div>
    <?php endif; ?>

    <!-- NOTE: FRONTEND - hiển thị thông tin phương thức thanh toán và phí vận chuyển.
         NOTE: Mức phí 30.000đ hiện đang ghi cố định; cần thống nhất với dữ liệu phí vận chuyển thực tế. -->
    <div class="shipping-notice">
        <strong>Phương thức thanh toán:</strong> Thanh toán khi nhận hàng (COD).
        <br>
        <strong>Phí vận chuyển:</strong> 30.000đ cho mỗi Shop (miễn phí nếu chỉ mua sách điện tử).
    </div>

    <!-- NOTE: FRONTEND - form nhập thông tin người nhận.
         NOTE: Backend Hưng tiếp nhận POST và xử lý tạo đơn hàng. -->
    <form class="checkout-form" method="post">

        <!-- NOTE: Token CSRF dùng để bảo vệ form, được cung cấp bởi core backend. -->
        <?= csrf() ?>

        <div class="form-group">
            <label for="ten">Họ tên người nhận</label>
            <input
                type="text"
                id="ten"
                name="ten"
                placeholder="Nhập họ tên người nhận"
                value="<?= e(p('ten') !== '' ? p('ten') : ($pre['ten'] ?? '')) ?>"
                maxlength="150"
                required
            >
        </div>

        <div class="form-group">
            <label for="sdt">Số điện thoại</label>
            <input
                type="tel"
                id="sdt"
                name="sdt"
                placeholder="Nhập số điện thoại"
                value="<?= e(p('sdt') !== '' ? p('sdt') : ($pre['sdt'] ?? '')) ?>"
                maxlength="20"
                required
            >
        </div>

        <div class="form-group">
            <label for="dc">Địa chỉ giao hàng</label>
            <input
                type="text"
                id="dc"
                name="dc"
                placeholder="Số nhà, đường, xã/phường, tỉnh/thành phố"
                value="<?= e(p('dc') !== '' ? p('dc') : ($pre['dc'] ?? '')) ?>"
                maxlength="500"
                required
            >
        </div>

        <!-- NOTE: FRONTEND - nút gửi thông tin đặt hàng và liên kết quay lại giỏ hàng. -->
        <div class="checkout-actions">
            <button type="submit" class="btn-order">
                Xác nhận đặt hàng
            </button>

            <a href="/BOOK_SHOP/frontend/nguoi_mua/gio_hang.php"
               class="btn-back">
                Quay lại giỏ hàng
            </a>
        </div>
    </form>
</div>

<!-- NOTE: FRONTEND - nạp footer giao diện chung do Giao phụ trách. -->
<?php require __DIR__ . '/../layout/footer.php'; ?>
