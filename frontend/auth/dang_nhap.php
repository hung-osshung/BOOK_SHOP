<?php
require __DIR__ . '/../../backend/auth/dang_nhap.php';
require __DIR__ . '/../layout/header.php';
?>
<div class="auth-page"><div class="auth-card">
<div class="auth-header"><h1>Đăng nhập</h1></div>
<?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>
<?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
<form method="post" class="auth-form"><?= csrf() ?>
<input type="hidden" name="return" value="<?= e($return) ?>">
<div class="form-group"><label for="tai_khoan">Email hoặc số điện thoại</label><input type="text" id="tai_khoan" name="tai_khoan" value="<?= e(p('tai_khoan')) ?>" required></div>
<div class="form-group"><label for="mat_khau">Mật khẩu</label><input type="password" id="mat_khau" name="mat_khau" value="" required></div>
<button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
</form>
<p><a href="<?= BASE ?>/auth/google.php" class="btn btn-outline btn-block">Đăng nhập bằng Google</a></p>
<p class="auth-footer"><a href="<?= BASE ?>/auth/quen_mat_khau.php">Quên mật khẩu?</a> · <a href="<?= BASE ?>/auth/dang_ky.php">Đăng ký</a></p>
</div></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>