<?php
require __DIR__ . '/../../backend/auth/quen_mat_khau.php';
require __DIR__ . '/../layout/header.php';
?>
<div class="auth-page"><div class="auth-card">
<div class="auth-header"><h1>Khôi phục mật khẩu</h1></div>
<?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>
<?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
<form method="post" class="auth-form"><?= csrf() ?>
<?php if (!$t): ?>
<div class="form-group"><label for="email">Email đã đăng ký</label><input type="email" id="email" name="email" value="" required></div>
<button type="submit" class="btn btn-primary btn-block">Gửi mã</button>
<?php else: ?>
<div class="alert alert-info">Nếu email tồn tại, mã xác thực đã được gửi.<?php if (!empty($t['demo'])): ?> Mã demo: <b><?= e($t['demo']) ?></b><?php endif; ?></div>
<div class="form-group"><label for="otp">Mã xác thực</label><input type="text" id="otp" name="otp" value="" required></div>
<div class="form-group"><label for="mat_khau_moi">Mật khẩu mới</label><input type="password" id="mat_khau_moi" name="mat_khau_moi" value="" required></div>
<div class="form-group"><label for="xac_nhan">Xác nhận mật khẩu</label><input type="password" id="xac_nhan" name="xac_nhan" value="" required></div>
<button type="submit" class="btn btn-primary btn-block">Đặt mật khẩu mới</button>
<p class="auth-footer"><a href="?lai=1">Gửi lại mã / đổi email</a></p>
<?php endif; ?>
</form>
</div></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>