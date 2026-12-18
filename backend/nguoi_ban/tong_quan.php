
<?php
require_once __DIR__ . '/../core/app.php';

// Chỉ người bán mới được truy cập
$u = yeu_cau_vai_tro(['nguoi_ban']);

// Lấy thông tin Shop của người đang đăng nhập
$shop = q(
    "SELECT * FROM shop
     WHERE chu_shop_id = ?
     AND trang_thai = 'hoat_dong'
     LIMIT 1",
    [$u['id']]
)->fetch();

if (!$shop) {
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

$shop_id = (int)$shop['id'];

// 1. Tổng số sản phẩm đang bán
$tong_san_pham = (int)q(
    "SELECT COUNT(*)
     FROM san_pham
     WHERE shop_id = ?
     AND trang_thai = 'dang_ban'",
    [$shop_id]
)->fetchColumn();

// 2. Số đơn hàng chờ xác nhận
$don_cho_xac_nhan = (int)q(
    "SELECT COUNT(*)
     FROM don_hang
     WHERE shop_id = ?
     AND trang_thai = 'cho_xac_nhan'",
    [$shop_id]
)->fetchColumn();

// 3. Tổng doanh thu từ đơn đã hoàn thành
$doanh_thu = (float)q(
    "SELECT COALESCE(SUM(tong_tien), 0)
     FROM don_hang
     WHERE shop_id = ?
     AND trang_thai = 'hoan_thanh'",
    [$shop_id]
)->fetchColumn();

// 4. Số phiên bản sách in sắp hết hàng
$sap_het_hang = (int)q(
    "SELECT COUNT(*)
     FROM phien_ban pv
     INNER JOIN san_pham sp ON sp.id = pv.san_pham_id
     WHERE sp.shop_id = ?
     AND sp.trang_thai = 'dang_ban'
     AND pv.hien_thi = 1
     AND pv.ton_kho IS NOT NULL
     AND pv.ton_kho <= pv.nguong_canh_bao",
    [$shop_id]
)->fetchColumn();

// 5. Năm đơn hàng mới nhất
$don_hang_moi = q(
    "SELECT id, nguoi_nhan, tong_tien,
            trang_thai, ngay_tao
     FROM don_hang
     WHERE shop_id = ?
     ORDER BY ngay_tao DESC
     LIMIT 5",
    [$shop_id]
)->fetchAll();
