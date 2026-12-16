<?php
require_once __DIR__ . '/../config/app.php';
$loi = '';
if (la_post()) {
    if (p('ho_ten') === '' || !filter_var(p('email'), FILTER_VALIDATE_EMAIL) || strlen(p('mat_khau')) < 6) $loi = 'Nhập họ tên, email đúng và mật khẩu từ 6 ký tự';
    else try {
        q('INSERT INTO nguoi_dung (ho_ten, email, mat_khau) VALUES (?, ?, ?)', [p('ho_ten'), p('email'), password_hash(p('mat_khau'), PASSWORD_DEFAULT)]);
        di('/auth/dang_nhap.php');
    } catch (PDOException $ex) { $loi = 'Email đã được dùng'; }
}
require __DIR__ . '/../includes/header.php';
?>
<h2>Đăng ký</h2><p><?= e($loi) ?></p><form method="post"><?= csrf() ?>
<input name="ho_ten" placeholder="Họ tên"><br><input name="email" type="email" placeholder="Email"><br>
<input name="mat_khau" type="password" placeholder="Mật khẩu"><br><button>Đăng ký</button></form>
<?php require __DIR__ . '/../includes/footer.php';
