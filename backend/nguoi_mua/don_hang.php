<?php
// BACKEND - Danh sách đơn hàng của người mua + lọc + phân trang + hành động (đã nhận / hủy).
require_once __DIR__ . '/don_hang_hanh_dong.php';

$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

// Hành động POST: nhan_hang | huy  (xử lý xong tự chuyển hướng)
don_xu_ly_post($u['id'], '/nguoi_mua/don_hang.php');

// ---- Bộ lọc ----
$tuKhoa    = g('tu_khoa');
$trangThai = g('trang_thai');
$trang     = max(1, (int) g('trang', 1));
$limit     = 10;

$where  = 'x.nguoi_mua_id = ?';
$params = [$u['id']];
if ($trangThai !== '' && isset(TRANG_THAI_DON[$trangThai])) {
    $where   .= ' AND d.trang_thai = ?';
    $params[] = $trangThai;
} else {
    $trangThai = '';
}
if ($tuKhoa !== '') {
    $where .= ' AND (d.nguoi_nhan LIKE ? OR d.so_dien_thoai LIKE ? OR d.dia_chi_giao LIKE ? OR h.ten_shop LIKE ?)';
    $kw = '%' . $tuKhoa . '%';
    array_push($params, $kw, $kw, $kw, $kw);
}

$tong      = (int) q("SELECT COUNT(*) FROM don_hang d
                      JOIN dat_hang x ON x.id = d.dat_hang_id
                      JOIN shop h ON h.id = d.shop_id
                      WHERE $where", $params)->fetchColumn();
$tongTrang = max(1, (int) ceil($tong / $limit));
$trang     = min($trang, $tongTrang);
$offset    = ($trang - 1) * $limit;

$ds = q(
    "SELECT d.*, h.ten_shop, x.phuong_thuc AS phuong_thuc, x.ngay_tao AS ngay_dat,
            (SELECT COUNT(*) FROM don_hang_ct ct
              WHERE ct.don_hang_id = d.id
                AND NOT EXISTS (SELECT 1 FROM danh_gia dg WHERE dg.don_hang_ct_id = ct.id)) AS chua_danh_gia
     FROM don_hang d
     JOIN dat_hang x ON x.id = d.dat_hang_id
     JOIN shop h ON h.id = d.shop_id
     WHERE $where
     ORDER BY d.id DESC
     LIMIT " . (int) $limit . " OFFSET " . (int) $offset,
    $params
)->fetchAll();
