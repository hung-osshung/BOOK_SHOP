<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro();
$loi = '';
if (la_post()) {
    $dm = do_manh_mat_khau(p('mat_khau_moi'));
    if ($u['mat_khau'] && !password_verify(p('mat_khau_cu'), $u['mat_khau'])) $loi = 'Mật khẩu hiện tại không đúng';
    elseif (!$dm['ok']) $loi = 'Mật khẩu yếu: ' . $dm['msg'];
    elseif (p('mat_khau_moi') !== p('xac_nhan')) $loi = 'Xác nhận mật khẩu không khớp';
    else {
        q('UPDATE nguoi_dung SET mat_khau = ? WHERE id = ?', [password_hash(p('mat_khau_moi'), PASSWORD_DEFAULT), $u['id']]);
        $_SESSION = [];
        session_regenerate_id(true);
        flash_set('success', 'Đổi mật khẩu thành công, hãy đăng nhập lại');
        di('/auth/dang_nhap.php');
    }
}