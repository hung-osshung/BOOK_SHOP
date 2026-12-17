<?php
require __DIR__ . '/../../backend/tai_khoan/doi_mat_khau.php';
require __DIR__ . '/../layout/header.php';
?>
<div class="auth-page"><div class="auth-card">
<div class="auth-header"><h1>Đổi mật khẩu</h1></div>
<?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>
<?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
<form method="post" class="auth-form"><?= csrf() ?>
<?php if ($u['mat_khau']): ?>
<div class="form-group"><label for="mat_khau_cu">Mật khẩu hiện tại</label><input type="password" id="mat_khau_cu" name="mat_khau_cu" value="" required></div>
<?php endif; ?>
<div class="form-group"><label for="mat_khau_moi">Mật khẩu mới</label><input type="password" id="mat_khau_moi" name="mat_khau_moi" value="" required></div>
<div class="form-group"><label for="xac_nhan">Xác nhận mật khẩu</label><input type="password" id="xac_nhan" name="xac_nhan" value="" required></div>
<button type="submit" class="btn btn-primary btn-block">Cập nhật</button>
</form>
</div></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>