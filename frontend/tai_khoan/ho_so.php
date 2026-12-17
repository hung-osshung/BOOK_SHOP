<?php
require __DIR__ . '/../../backend/tai_khoan/ho_so.php';
require __DIR__ . '/../layout/header.php';
?>
<div class="auth-page"><div class="auth-card">
<div class="auth-header"><h1>Hồ sơ của tôi</h1><p><?= e($u['email']) ?></p></div>
<?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>
<?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
<?php if ($u['anh_dai_dien']): ?><p style="text-align:center"><img src="<?= ROOT ?>/uploads/avatar/<?= e(basename($u['anh_dai_dien'])) ?>" alt="Ảnh đại diện" style="width:96px;height:96px;border-radius:50%;object-fit:cover"></p><?php endif; ?>
<form method="post" class="auth-form" enctype="multipart/form-data"><?= csrf() ?>
<div class="form-group"><label for="ho_ten">Họ tên</label><input type="text" id="ho_ten" name="ho_ten" value="<?= e($u['ho_ten']) ?>" required></div>
<div class="form-group"><label for="ngay_sinh">Ngày sinh</label><input type="date" id="ngay_sinh" name="ngay_sinh" value="<?= e($u['ngay_sinh']) ?>" ></div>
<div class="form-group"><label for="gioi_tinh">Giới tính</label><select id="gioi_tinh" name="gioi_tinh"><?php foreach (['' => 'Chưa chọn', 'nam' => 'Nam', 'nu' => 'Nữ', 'khac' => 'Khác'] as $k => $v): ?><option value="<?= $k ?>" <?= (string)$u['gioi_tinh'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label for="so_dien_thoai">Số điện thoại</label><input type="text" id="so_dien_thoai" name="so_dien_thoai" value="<?= e($u['so_dien_thoai']) ?>" ></div>
<div class="form-group"><label for="anh">Ảnh đại diện</label><input type="file" id="anh" name="anh" value="" accept="image/*"></div>
<button type="submit" class="btn btn-primary btn-block">Lưu thay đổi</button>
</form>
<p class="auth-footer"><a href="<?= BASE ?>/tai_khoan/doi_mat_khau.php">Đổi mật khẩu</a></p>
</div></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>