
<?php
// NOTE: BACKEND - Xử lý lấy danh sách đơn hàng của người mua.
// NOTE: Người phụ trách backend: Hưng.

// NOTE: Nạp core hệ thống.
require_once __DIR__ . '/../core/app.php';

// NOTE: Kiểm tra quyền người mua hoặc người bán.
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);

// NOTE: Lấy danh sách đơn hàng.
// NOTE: don_hang liên kết với dat_hang bằng dat_hang_id.
// NOTE: phuong_thuc thuộc bảng dat_hang, không thuộc don_hang.
// NOTE: Đặt bí danh ngay_tao thành ngay_dat để tương thích frontend.
$ds = q(
    'SELECT
        d.*,
        x.phuong_thuc AS phuong_thuc,
        x.ngay_tao AS ngay_dat
     FROM don_hang d
     JOIN dat_hang x
        ON x.id = d.dat_hang_id
     WHERE x.nguoi_mua_id = ?
     ORDER BY d.id DESC',
    [$u['id']]
)->fetchAll();

// NOTE: $ds được frontend nguoi_mua/don_hang.php sử dụng.
