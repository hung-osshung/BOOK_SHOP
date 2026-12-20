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
        // Sai vai trò: đưa về trang chủ đúng vai trò thay vì hiện trang trắng.
        $trang_chu = [
            'admin'     => '/admin/index.php',
            'nguoi_ban' => '/nguoi_ban/tong_quan.php',
            'nhan_vien' => '/nhan_vien/index.php',
        ][$u['vai_tro']] ?? '/index.php';
        flash_set('error', 'Tài khoản của bạn không dùng được chức năng này');
        di($trang_chu);
    }
    return $u;
}

/**
 * Dùng cho các trang Kênh Shop.
 * - Người bán: như cũ.
 * - Admin: được vào và thao tác thay mặt một shop (chọn bằng ?shop_id=, nhớ trong session;
 *   mặc định là shop đang hoạt động đầu tiên). Trả về $u với id = chủ shop để các trang
 *   hiện có (WHERE chu_shop_id = $u['id']) chạy đúng.
 */
function yeu_cau_nguoi_ban() {
    $u = yeu_cau_vai_tro(['nguoi_ban', 'admin']);
    if ($u['vai_tro'] !== 'admin') {
        return $u;
    }
    $chon = (int)($_GET['shop_id'] ?? 0);
    if ($chon > 0) {
        $_SESSION['admin_shop_id'] = $chon;
    }
    $shop = null;
    if (!empty($_SESSION['admin_shop_id'])) {
        $shop = q("SELECT id, chu_shop_id FROM shop WHERE id = ? AND trang_thai = 'hoat_dong'", [$_SESSION['admin_shop_id']])->fetch();
    }
    if (!$shop) {
        $shop = q("SELECT id, chu_shop_id FROM shop WHERE trang_thai = 'hoat_dong' ORDER BY id LIMIT 1")->fetch();
    }
    if (!$shop) {
        flash_set('error', 'Chưa có shop nào đang hoạt động để quản lý');
        di('/admin/shop.php');
    }
    $_SESSION['admin_shop_id'] = (int)$shop['id'];
    $u['admin_id'] = $u['id'];
    $u['id'] = (int)$shop['chu_shop_id'];
    return $u;
}
