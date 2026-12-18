<?php
// backend/nguoi_ban/chi_tiet_san_pham.php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

$shop = q(
    "SELECT * FROM shop WHERE chu_shop_id = ? AND trang_thai = 'hoat_dong' LIMIT 1",
    [$u['id']]
)->fetch();

if (!$shop) {
    http_response_code(403);
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

$id = (int) g('id', 0);
if ($id <= 0) {
    exit('ID sản phẩm không hợp lệ.');
}

// Chỉ xem được sản phẩm thuộc shop của mình
$sp = q(
    "SELECT sp.*, dm.ten AS ten_danh_muc
     FROM san_pham sp
     LEFT JOIN danh_muc dm ON dm.id = sp.danh_muc_id
     WHERE sp.id = ? AND sp.shop_id = ?",
    [$id, $shop['id']]
)->fetch();

if (!$sp) {
    http_response_code(404);
    exit('Không tìm thấy sản phẩm hoặc bạn không có quyền xem.');
}

$anh = q(
    "SELECT duong_dan FROM san_pham_anh WHERE san_pham_id = ? ORDER BY id ASC",
    [$id]
)->fetchAll(PDO::FETCH_COLUMN);

// Phiên bản + thống kê bán của từng phiên bản (chỉ đơn hoàn thành)
$phien_ban = q(
    "SELECT pb.*,
            tf.file_goc, tf.file_doc_thu, tf.so_trang_doc_thu, tf.cho_tai_xuong, tf.minh_chung_ban_quyen,
            (SELECT COALESCE(SUM(ct.so_luong), 0)
               FROM don_hang_ct ct JOIN don_hang d ON d.id = ct.don_hang_id
              WHERE ct.phien_ban_id = pb.id AND d.trang_thai = 'hoan_thanh') AS da_ban,
            (SELECT COALESCE(SUM(ct.so_luong * ct.don_gia), 0)
               FROM don_hang_ct ct JOIN don_hang d ON d.id = ct.don_hang_id
              WHERE ct.phien_ban_id = pb.id AND d.trang_thai = 'hoan_thanh') AS doanh_so
     FROM phien_ban pb
     LEFT JOIN tai_lieu_file tf ON tf.phien_ban_id = pb.id
     WHERE pb.san_pham_id = ?
     ORDER BY pb.id ASC",
    [$id]
)->fetchAll();

$tong_da_ban = 0;
$tong_doanh_so = 0;
foreach ($phien_ban as $pb) {
    $tong_da_ban += (int) $pb['da_ban'];
    $tong_doanh_so += (float) $pb['doanh_so'];
}

$don_dang_xu_ly = (int) q(
    "SELECT COUNT(DISTINCT d.id)
     FROM don_hang d
     JOIN don_hang_ct ct ON ct.don_hang_id = d.id
     JOIN phien_ban pb ON pb.id = ct.phien_ban_id
     WHERE pb.san_pham_id = ?
       AND d.trang_thai IN ('cho_xac_nhan','dang_dong_goi','dang_giao','da_giao')",
    [$id]
)->fetchColumn();

$danh_gia_tk = q(
    "SELECT COUNT(*) AS so_luong, COALESCE(AVG(so_sao), 0) AS trung_binh
     FROM danh_gia WHERE san_pham_id = ?",
    [$id]
)->fetch();

$danh_gia = q(
    "SELECT so_sao, noi_dung, phan_hoi_shop, ngay_tao
     FROM danh_gia WHERE san_pham_id = ? AND hien_thi = 1
     ORDER BY ngay_tao DESC LIMIT 5",
    [$id]
)->fetchAll();

$lich_su_kho = q(
    "SELECT ls.so_luong_thay_doi, ls.ly_do, ls.ngay_tao, pb.tinh_trang
     FROM lich_su_ton_kho ls
     JOIN phien_ban pb ON pb.id = ls.phien_ban_id
     WHERE pb.san_pham_id = ?
     ORDER BY ls.ngay_tao DESC, ls.id DESC LIMIT 10",
    [$id]
)->fetchAll();