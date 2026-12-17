<?php
require_once __DIR__ . '/../core/app.php';

$loi = '';
$return = g('return') ?: p('return') ?: '/index.php';

if (nguoi_dung()) {
    di($return);
}

if (la_post()) {
    $u = q("SELECT * FROM nguoi_dung WHERE email = ? AND trang_thai = 'hoat_dong'", [p('email')])->fetch();
    if ($u && $u['mat_khau'] && password_verify(p('mat_khau'), (string)$u['mat_khau'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        if (!str_starts_with($return, '/') || str_contains($return, '://')) {
            $return = '/index.php';
        }
        di($return);
    }
    $loi = 'Email hoặc mật khẩu không đúng, hoặc tài khoản đã bị khóa';
}