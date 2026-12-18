
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

$shop = q(
    "SELECT * FROM shop
     WHERE chu_shop_id = ?
       AND trang_thai = 'hoat_dong'",
    [$u['id']]
)->fetch();

if (!$shop) {
    http_response_code(403);
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

// Khoảng thời gian mặc định: đầu tháng đến hiện tại
$from = g('tu_ngay', date('Y-m-01'));
$to = g('den_ngay', date('Y-m-d'));

// Kiểm tra định dạng ngày
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $from = date('Y-m-01');
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $to = date('Y-m-d');
}

// Kiểm tra ngày hợp lệ và khoảng thời gian
$fromDate = DateTime::createFromFormat('!Y-m-d', $from);
$toDate = DateTime::createFromFormat('!Y-m-d', $to);

if (
    !$fromDate || $fromDate->format('Y-m-d') !== $from ||
    !$toDate || $toDate->format('Y-m-d') !== $to ||
    $from > $to
) {
    $from = date('Y-m-01');
    $to = date('Y-m-d');
}

// 1. Tổng quan kinh doanh
$summary = q(
    "SELECT
        COUNT(*) AS don_hang,
        COALESCE(SUM(tong_tien), 0) AS doanh_so,
        COALESCE(SUM(phi_san), 0) AS phi_san,
        COALESCE(SUM(tong_tien - phi_san), 0) AS doanh_thu
     FROM don_hang
     WHERE shop_id = ?
       AND trang_thai = 'hoan_thanh'
       AND DATE(COALESCE(ngay_hoan_thanh, ngay_tao))
           BETWEEN ? AND ?",
    [$shop['id'], $from, $to]
)->fetch();

// 2. Số lượng đơn hàng theo trạng thái
$byStatus = q(
    "SELECT trang_thai, COUNT(*) AS so_luong
     FROM don_hang
     WHERE shop_id = ?
       AND DATE(ngay_tao) BETWEEN ? AND ?
     GROUP BY trang_thai
     ORDER BY so_luong DESC",
    [$shop['id'], $from, $to]
)->fetchAll();

// 3. Doanh thu theo ngày
$daily = q(
    "SELECT
        DATE(COALESCE(ngay_hoan_thanh, ngay_tao)) AS ngay,
        COUNT(*) AS don_hang,
        SUM(tong_tien - phi_san) AS doanh_thu
     FROM don_hang
     WHERE shop_id = ?
       AND trang_thai = 'hoan_thanh'
       AND DATE(COALESCE(ngay_hoan_thanh, ngay_tao))
           BETWEEN ? AND ?
     GROUP BY DATE(COALESCE(ngay_hoan_thanh, ngay_tao))
     ORDER BY ngay ASC",
    [$shop['id'], $from, $to]
)->fetchAll();

// 4. Top 10 sản phẩm bán chạy
$best = q(
    "SELECT
        s.ten,
        SUM(c.so_luong) AS so_luong,
        SUM(c.so_luong * c.don_gia) AS doanh_so
     FROM don_hang_ct c
     JOIN don_hang d ON d.id = c.don_hang_id
     JOIN phien_ban b ON b.id = c.phien_ban_id
     JOIN san_pham s ON s.id = b.san_pham_id
     WHERE d.shop_id = ?
       AND d.trang_thai = 'hoan_thanh'
       AND DATE(COALESCE(d.ngay_hoan_thanh, d.ngay_tao))
           BETWEEN ? AND ?
     GROUP BY s.id, s.ten
     ORDER BY so_luong DESC
     LIMIT 10",
    [$shop['id'], $from, $to]
)->fetchAll();
