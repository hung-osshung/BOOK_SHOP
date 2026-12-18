<?php
require_once __DIR__ . '/../core/app.php';

$loi = '';
$return = g('return') ?: p('return') ?: '/index.php';

if (nguoi_dung()) {
    di($return);
}

if (la_post()) {
    $tai_khoan = trim((string)(p('tai_khoan') ?? p('email') ?? ''));
    $mat_khau  = (string)p('mat_khau');

    // Nếu DB có cột số điện thoại, đổi 'so_dien_thoai' cho khớp tên cột thật
    $u = q(
        "SELECT * FROM nguoi_dung 
         WHERE (email = ? OR so_dien_thoai = ?) 
           AND trang_thai = 'hoat_dong'",
        [$tai_khoan, $tai_khoan]
    )->fetch();

    if ($u && !empty($u['mat_khau']) && password_verify($mat_khau, (string)$u['mat_khau'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];

        if (!str_starts_with($return, '/') || str_contains($return, '://')) {
            $return = '/index.php';
        }
        di($return);
    }

    $loi = 'Email hoặc mật khẩu không đúng, hoặc tài khoản đã bị khóa';
}