<?php
require_once __DIR__ . '/../core/app.php';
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
