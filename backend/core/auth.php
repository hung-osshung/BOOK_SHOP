<?php
function nguoi_dung() {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $u = q("SELECT * FROM nguoi_dung WHERE id = ? AND trang_thai = 'hoat_dong'", [$_SESSION['user_id']])->fetch();
    return $u ?: null;
}

function yeu_cau_vai_tro(array $vai_tro = ['nguoi_mua', 'nguoi_ban', 'admin']) {
    $u = nguoi_dung();
    if (!$u) {
        di('/auth/dang_nhap.php');
    }
    if (!in_array($u['vai_tro'], $vai_tro, true)) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập');
    }
    return $u;
}