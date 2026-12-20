<?php
require __DIR__ . '/../../backend/auth/dang_ky.php';
require __DIR__ . '/../layout/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Đăng ký tài khoản</h1>
            <p>Tham gia BOOK SHOP để mua sách, giáo trình & tài liệu học tập</p>
        </div>

        <?php if ($thanh_cong): ?>
            <div class="alert alert-success">
                <strong>🎉 <?= e($thanh_cong) ?></strong>
                <p style="margin:12px 0 0"><a href="<?= BASE ?>/auth/dang_nhap.php" class="btn btn-primary">Đăng nhập ngay</a></p>
            </div>
        <?php elseif ($buoc === 2): ?>
            <div class="alert alert-info">
                Mã OTP đã được gửi đến <strong><?= e($_SESSION['dk_temp']['email'] ?? '') ?></strong>.
                <?php if (!empty($_SESSION['dk_otp_demo'])): ?>
                    <br><small style="opacity:.8">[DEMO] Mã OTP của bạn là: <strong><?= e($_SESSION['dk_otp_demo']) ?></strong></small>
                <?php endif; ?>
            </div>

            <form method="post" class="auth-form" novalidate>
                <?= csrf() ?>
                <input type="hidden" name="buoc" value="2">
                <div class="form-group">
                    <label for="otp">Mã OTP (6 số)</label>
                    <input type="text" id="otp" name="otp" maxlength="6" pattern="[0-9]{6}"
                           placeholder="Nhập mã 6 số" autofocus required
                           class="<?= isset($loi['otp']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($loi['otp'])): ?>
                        <div class="field-error"><?= e($loi['otp']) ?></div>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Xác nhận & Tạo tài khoản</button>
                <p class="auth-footer">
                    <a href="<?= BASE ?>/auth/dang_ky.php">← Quay lại chỉnh sửa thông tin</a>
                </p>
            </form>
        <?php else: ?>
            <form method="post" class="auth-form" novalidate>
                <?= csrf() ?>
                <input type="hidden" name="buoc" value="1">

                <div class="form-group">
                    <label for="ho_ten">Họ và tên <span class="req">*</span></label>
                    <input type="text" id="ho_ten" name="ho_ten" value="<?= e($ho_ten) ?>"
                           placeholder="Nguyễn Văn A" required
                           class="<?= isset($loi['ho_ten']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($loi['ho_ten'])): ?><div class="field-error"><?= e($loi['ho_ten']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="<?= e($email) ?>"
                           placeholder="email@example.com" required
                           class="<?= isset($loi['email']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($loi['email'])): ?><div class="field-error"><?= e($loi['email']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="so_dien_thoai">Số điện thoại</label>
                    <input type="tel" id="so_dien_thoai" name="so_dien_thoai" value="<?= e($sdt) ?>"
                           placeholder="0912345678"
                           class="<?= isset($loi['so_dien_thoai']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($loi['so_dien_thoai'])): ?><div class="field-error"><?= e($loi['so_dien_thoai']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="mat_khau">Mật khẩu <span class="req">*</span></label>
                    <div style="position:relative;display:flex;align-items:center">
                        <input type="password" id="mat_khau" name="mat_khau" required
                               placeholder="Ít nhất 8 ký tự, có hoa, thường, số..."
                               class="<?= isset($loi['mat_khau']) ? 'is-invalid' : '' ?>"
                               style="width:100%;padding-right:42px"
                               oninput="checkPasswordStrength(this.value)">
                        <button type="button" onclick="togglePassword('mat_khau', this)" aria-label="Hiện/ẩn mật khẩu"
                                style="position:absolute;right:10px;background:none;border:0;cursor:pointer;font-size:16px;padding:4px;color:#555">👁</button>
                    </div>
                    <div class="password-strength" id="pw-strength"></div>
                    <?php if (isset($loi['mat_khau'])): ?><div class="field-error"><?= e($loi['mat_khau']) ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="xac_nhan_mat_khau">Xác nhận mật khẩu <span class="req">*</span></label>
                    <div style="position:relative;display:flex;align-items:center">
                        <input type="password" id="xac_nhan_mat_khau" name="xac_nhan_mat_khau" required
                               placeholder="Nhập lại mật khẩu"
                               class="<?= isset($loi['xac_nhan_mat_khau']) ? 'is-invalid' : '' ?>"
                               style="width:100%;padding-right:42px">
                        <button type="button" onclick="togglePassword('xac_nhan_mat_khau', this)" aria-label="Hiện/ẩn mật khẩu"
                                style="position:absolute;right:10px;background:none;border:0;cursor:pointer;font-size:16px;padding:4px;color:#555">👁</button>
                    </div>
                    <?php if (isset($loi['xac_nhan_mat_khau'])): ?><div class="field-error"><?= e($loi['xac_nhan_mat_khau']) ?></div><?php endif; ?>
                </div>

                <div class="form-group form-check">
                    <label>
                        <input type="checkbox" name="dong_y" value="1" <?= $dong_y ? 'checked' : '' ?>>
                        Tôi đồng ý với <a href="#" onclick="alert('Điều khoản sử dụng BOOK SHOP...');return false;">Điều khoản sử dụng</a> và Chính sách bảo mật
                    </label>
                    <?php if (isset($loi['dong_y'])): ?><div class="field-error"><?= e($loi['dong_y']) ?></div><?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Tiếp tục → Gửi mã OTP</button>
                <p style="margin:12px 0 0">
                    <a href="<?= BASE ?>/auth/google.php" class="btn btn-outline btn-block">Đăng ký bằng Google</a>
                </p>
                <p class="auth-footer">Đã có tài khoản? <a href="<?= BASE ?>/auth/dang_nhap.php">Đăng nhập</a></p>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? '🙈' : '👁';
}

function checkPasswordStrength(pw) {
    const el = document.getElementById('pw-strength');
    if (!pw) { el.innerHTML = ''; return; }
    let score = 0;
    if (pw.length >= 8) score++;
    if (/[a-z]/.test(pw) && /[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^a-zA-Z0-9]/.test(pw)) score++;
    const labels = ['Rất yếu', 'Yếu', 'Trung bình', 'Mạnh', 'Rất mạnh'];
    const colors = ['#b91c1c', '#c2410c', '#b45309', '#15803d', '#0f766e'];
    el.innerHTML = '<div class="pw-bar"><div style="width:' + (score*25) + '%;background:' + colors[score] + '"></div></div>'
                 + '<span style="color:' + colors[score] + '">' + labels[score] + '</span>';
}
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>