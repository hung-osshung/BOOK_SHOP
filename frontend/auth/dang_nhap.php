<?php
require __DIR__ . '/../../backend/auth/dang_nhap.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Đăng nhập</h2><p><?= e($loi) ?></p><form method="post"><?= csrf() ?>
<input name="email" type="email" placeholder="Email"><br><input name="mat_khau" type="password" placeholder="Mật khẩu"><br><button>Đăng nhập</button></form>
<?php require __DIR__ . '/../layout/footer.php';
