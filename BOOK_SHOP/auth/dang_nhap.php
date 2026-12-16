<?php
require_once __DIR__ . '/../config/app.php';
$loi = '';
if (la_post()) {
    $u = q("SELECT * FROM nguoi_dung WHERE email = ? AND trang_thai = 'hoat_dong'", [p('email')])->fetch();
    if ($u && password_verify(p('mat_khau'), (string)$u['mat_khau'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        di('/index.php');
    }
    $loi = 'Sai thông tin hoặc tài khoản bị khóa';
}
require __DIR__ . '/../includes/header.php';
?>
<h2>Đăng nhập</h2><p><?= e($loi) ?></p><form method="post"><?= csrf() ?>
<input name="email" type="email" placeholder="Email"><br><input name="mat_khau" type="password" placeholder="Mật khẩu"><br><button>Đăng nhập</button></form>
<?php require __DIR__ . '/../includes/footer.php';
