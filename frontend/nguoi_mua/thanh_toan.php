<?php
require __DIR__ . '/../../backend/nguoi_mua/thanh_toan.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Thanh toán khi nhận hàng</h2><p><?= e($loi) ?></p><p>Phí vận chuyển 30.000đ cho mỗi Shop.</p><form method="post"><?= csrf() ?>
<input name="ten" placeholder="Người nhận"><br><input name="sdt" placeholder="Số điện thoại"><br><input name="dc" size="60" placeholder="Địa chỉ"><br><button>Đặt hàng</button></form>
<?php require __DIR__ . '/../layout/footer.php';
