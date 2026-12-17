<?php
require __DIR__ . '/../../backend/auth/dang_nhap.php';
require __DIR__ . '/../layout/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Đăng nhập</h1>
            <p>Chào mừng bạn quay lại BOOK SHOP</p>
        </div>

        <?php if ($loi): ?>
            <div class="alert alert-danger"><?= e($loi) ?></div>
        <?php endif; ?>

        <form method="post" class="auth-form" novalidate>
            <?= csrf() ?>
            <input type="hidden" name="return" value="<?= e($return) ?>">

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e(p('email')) ?>"
                       placeholder="email@example.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="mat_khau">Mật khẩu</label>
                <input type="password" id="mat_khau" name="mat_khau" placeholder="••••••••" required>
            </div>

            <div class="form-group form-row">
                <label class="form-check">
                    <input type="checkbox" name="ghi_nho"> Ghi nhớ đăng nhập
                </label>
                <a href="<?= BASE ?>/auth/quen_mat_khau.php" class="link-muted">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>

            <p class="auth-footer">
                Chưa có tài khoản? <a href="<?= BASE ?>/auth/dang_ky.php">Đăng ký miễn phí</a>
            </p>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>