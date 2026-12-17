
<?php
// NOTE: BACKEND - Lấy chi tiết đơn hàng của người mua.
// NOTE: Hưng kiểm tra và tích hợp phần truy vấn này.

require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);

$id = (int) g('id');

$loi = '';
$donHang = null;
$chiTiet = [];

if ($id <= 0) {
    $loi = 'Mã đơn hàng không hợp lệ.';
} else {
    // NOTE: Chỉ lấy đơn hàng thuộc tài khoản đang đăng nhập.
    $donHang = q(
        'SELECT
            d.*,
            x.phuong_thuc,
            x.ngay_tao AS ngay_dat
         FROM don_hang d
         JOIN dat_hang x ON x.id = d.dat_hang_id
         WHERE d.id = ?
           AND x.nguoi_mua_id = ?
         LIMIT 1',
        [$id, $u['id']]
    )->fetch();

    if (!$donHang) {
        $loi = 'Không tìm thấy đơn hàng.';
    } else {
        // NOTE: Lấy sản phẩm và ảnh bìa của đơn hàng.
        $chiTiet = q(
            'SELECT
                ct.id,
                ct.phien_ban_id,
                ct.ten_san_pham,
                ct.don_gia,
                ct.so_luong,
                pb.dinh_dang,
                sp.ten AS ten_san_pham_hien_tai,
                sp.shop_id,
                sh.ten_shop,
                sh.logo,
                (
                    SELECT a.duong_dan
                    FROM san_pham_anh a
                    WHERE a.san_pham_id = sp.id
                    ORDER BY a.id ASC
                    LIMIT 1
                ) AS anh
             FROM don_hang_ct ct
             JOIN phien_ban pb ON pb.id = ct.phien_ban_id
             JOIN san_pham sp ON sp.id = pb.san_pham_id
             JOIN shop sh ON sh.id = sp.shop_id
             WHERE ct.don_hang_id = ?
             ORDER BY ct.id ASC',
            [$id]
        )->fetchAll();
    }
}
