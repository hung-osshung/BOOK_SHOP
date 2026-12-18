<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);

// Thống kê người dùng theo vai trò
$nguoiDung = q("
    SELECT vai_tro, COUNT(*) AS tong
    FROM nguoi_dung
    GROUP BY vai_tro
")->fetchAll();

// Thống kê sản phẩm theo trạng thái
$sanPham = q("
    SELECT trang_thai, COUNT(*) AS tong
    FROM san_pham
    GROUP BY trang_thai
")->fetchAll();

// Thống kê đánh giá theo số sao
$danhGia = q("
    SELECT so_sao, COUNT(*) AS tong
    FROM danh_gia
    GROUP BY so_sao
    ORDER BY so_sao DESC
")->fetchAll();

// Tổng quan
$tongQuan = [
    'nguoi_dung' => (int) q("SELECT COUNT(*) FROM nguoi_dung")->fetchColumn(),
    'san_pham' => (int) q("SELECT COUNT(*) FROM san_pham")->fetchColumn(),
    'cua_hang' => (int) q("SELECT COUNT(*) FROM shop")->fetchColumn(),
    'danh_muc' => (int) q("SELECT COUNT(*) FROM danh_muc")->fetchColumn(),
    'danh_gia' => (int) q("SELECT COUNT(*) FROM danh_gia")->fetchColumn(),
];

// Sản phẩm mới theo tháng
$sanPhamTheoThang = q("
    SELECT DATE_FORMAT(ngay_tao, '%m/%Y') AS thang,
           COUNT(*) AS tong
    FROM san_pham
    WHERE ngay_tao >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(ngay_tao, '%Y-%m')
    ORDER BY MIN(ngay_tao)
")->fetchAll();

// Doanh thu phí sàn theo tháng (đơn đã hoàn thành, 6 tháng gần đây)
$phiSanTheoThang = q("
    SELECT DATE_FORMAT(ngay_hoan_thanh, '%m/%Y') AS thang,
           COUNT(*) AS so_don,
           COALESCE(SUM(tien_hang), 0) AS tien_hang,
           COALESCE(SUM(phi_san), 0) AS phi_san
    FROM don_hang
    WHERE trang_thai = 'hoan_thanh'
      AND ngay_hoan_thanh >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(ngay_hoan_thanh, '%Y-%m')
    ORDER BY MIN(ngay_hoan_thanh) DESC
")->fetchAll();

$tongPhiSan = (float) q("SELECT COALESCE(SUM(phi_san), 0) FROM don_hang WHERE trang_thai = 'hoan_thanh'")->fetchColumn();
$phiSanHienTai = (string) (q("SELECT gia_tri FROM cau_hinh WHERE khoa = 'phi_san_phan_tram'")->fetchColumn() ?: '0');