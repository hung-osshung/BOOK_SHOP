<?php
// BACKEND - Tải sách điện tử.
//   tai_file.php        : danh sách sách được phép tải
//   tai_file.php?id=PB  : tải file của phiên bản PB (kiểm tra quyền sở hữu + được phép tải)
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

$sql = "SELECT tv.phien_ban_id, tv.ngay_mua, sp.ten, sp.tac_gia, tl.file_goc
        FROM thu_vien tv
        JOIN phien_ban b ON b.id = tv.phien_ban_id
        JOIN san_pham sp ON sp.id = b.san_pham_id
        JOIN don_hang_ct ct ON ct.id = tv.don_hang_ct_id
        JOIN don_hang d ON d.id = ct.don_hang_id
        JOIN dat_hang x ON x.id = d.dat_hang_id
        JOIN tai_lieu_file tl ON tl.phien_ban_id = tv.phien_ban_id
        WHERE tv.nguoi_dung_id = ?
          AND tl.cho_tai_xuong = 1
          AND (d.trang_thai = 'hoan_thanh' OR x.trang_thai_tt = 'da_thanh_toan')";

$pb = (int) g('id');
if ($pb > 0) {
    $r = q($sql . ' AND tv.phien_ban_id = ? LIMIT 1', [$u['id'], $pb])->fetch();
    $goc = dirname(__DIR__, 2) . '/storage';                 // file gốc để ngoài thư mục công khai
    $duong = $r ? realpath($goc . '/' . ltrim(str_replace('\\', '/', $r['file_goc']), '/')) : false;
    if (!$duong) {   // thử thêm trong uploads/
        $goc = dirname(__DIR__, 2) . '/uploads';
        $duong = $r ? realpath($goc . '/' . ltrim(str_replace('\\', '/', $r['file_goc']), '/')) : false;
    }
    if (!$r || !$duong || strpos($duong, realpath($goc)) !== 0 || !is_file($duong)) {
        http_response_code(404);
        exit('Không tìm thấy file hoặc bạn chưa được phép tải');
    }
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . rawurlencode(preg_replace('/[^\w\- ]+/u', '', $r['ten'])) . '.' . pathinfo($duong, PATHINFO_EXTENSION) . '"');
    header('Content-Length: ' . filesize($duong));
    header('X-Content-Type-Options: nosniff');
    readfile($duong);
    exit;
}

$dsTai = q($sql . ' ORDER BY tv.ngay_mua DESC', [$u['id']])->fetchAll();
