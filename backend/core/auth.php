<?php
function nguoi_dung() {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $u = q("SELECT * FROM nguoi_dung WHERE id = ? AND trang_thai = 'hoat_dong'", [$_SESSION['user_id']])->fetch();
    return $u ?: null;
}

function yeu_cau_dang_nhap() {
    if (!nguoi_dung()) {
        flash_set('error', 'Vui lòng đăng nhập để tiếp tục');
        di('/auth/dang_nhap.php?return=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

function yeu_cau_vai_tro(array $vai_tro = ['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']) {
    $u = nguoi_dung();
    if (!$u) {
        yeu_cau_dang_nhap();
    }
    if (!in_array($u['vai_tro'], $vai_tro, true)) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập');
    }
    return $u;
}