<?php
// BACKEND - Chi tiết đơn hàng của người mua (+ lịch sử, đánh giá, hành động).
require_once __DIR__ . '/don_hang_hanh_dong.php';

$u  = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);
$id = (int) g('id');

// Hành động POST (nhận hàng / hủy) — id lấy từ form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    don_xu_ly_post($u['id'], '/nguoi_mua/chi_tiet_don_hang.php?id=' . (int) p('id'));
}

$loi     = '';
$donHang = null;
$chiTiet = [];
$lichSu  = [];

if ($id <= 0) {
    $loi = 'Mã đơn hàng không hợp lệ.';
} else {
    $donHang = q(
        'SELECT d.*, x.phuong_thuc, x.ngay_tao AS ngay_dat, h.ten_shop
         FROM don_hang d
         JOIN dat_hang x ON x.id = d.dat_hang_id
         JOIN shop h ON h.id = d.shop_id
         WHERE d.id = ? AND x.nguoi_mua_id = ?
         LIMIT 1',
        [$id, $u['id']]
    )->fetch();

    if (!$donHang) {
        $loi = 'Không tìm thấy đơn hàng.';
    } else {
        $chiTiet = q(
            'SELECT ct.id, ct.phien_ban_id, ct.ten_san_pham, ct.don_gia, ct.so_luong,
                    pb.dinh_dang, sp.id AS san_pham_id, sp.ten AS ten_san_pham_hien_tai,
                    sp.shop_id, sh.ten_shop, sh.logo,
                    (SELECT a.duong_dan FROM san_pham_anh a WHERE a.san_pham_id = sp.id ORDER BY a.id ASC LIMIT 1) AS anh,
                    (SELECT dg.id FROM danh_gia dg WHERE dg.don_hang_ct_id = ct.id LIMIT 1) AS danh_gia_id,
                    (SELECT th.trang_thai FROM tra_hang th WHERE th.don_hang_ct_id = ct.id ORDER BY th.id DESC LIMIT 1) AS tra_hang_tt
             FROM don_hang_ct ct
             JOIN phien_ban pb ON pb.id = ct.phien_ban_id
             JOIN san_pham sp ON sp.id = pb.san_pham_id
             JOIN shop sh ON sh.id = sp.shop_id
             WHERE ct.don_hang_id = ?
             ORDER BY ct.id ASC',
            [$id]
        )->fetchAll();

        $lichSu = q('SELECT trang_thai, ghi_chu, ngay_tao FROM lich_su_don_hang
                     WHERE don_hang_id = ? ORDER BY id DESC', [$id])->fetchAll();
    }
}
