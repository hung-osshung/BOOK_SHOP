<?php
require __DIR__ . '/../../backend/auth/dang_ky.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Đăng ký</h2><p><?= e($loi) ?></p><form method="post"><?= csrf() ?>
<input name="ho_ten" placeholder="Họ tên"><br><input name="email" type="email" placeholder="Email"><br>
<input name="mat_khau" type="password" placeholder="Mật khẩu"><br><button>Đăng ký</button></form>
<?php require __DIR__ . '/../layout/footer.php';
