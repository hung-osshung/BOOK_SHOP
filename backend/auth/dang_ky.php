<?php
require_once __DIR__ . '/../core/app.php';
$loi = '';
if (la_post()) {
    if (p('ho_ten') === '' || !filter_var(p('email'), FILTER_VALIDATE_EMAIL) || strlen(p('mat_khau')) < 6) $loi = 'Nhập họ tên, email đúng và mật khẩu từ 6 ký tự';
    else try {
        q('INSERT INTO nguoi_dung (ho_ten, email, mat_khau) VALUES (?, ?, ?)', [p('ho_ten'), p('email'), password_hash(p('mat_khau'), PASSWORD_DEFAULT)]);
        di('/auth/dang_nhap.php');
    } catch (PDOException $ex) { $loi = 'Email đã được dùng'; }
}
