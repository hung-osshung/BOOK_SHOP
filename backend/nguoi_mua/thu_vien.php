<?php
// BACKEND - Thư viện sách điện tử của người mua.
// Sách vào thư viện khi người mua bấm "Đã nhận hàng" (xem don_hang_hanh_dong.php).
// Quyền tải = đơn đã hoàn thành (hoặc đã thanh toán) VÀ shop cho phép tải (tai_lieu_file.cho_tai_xuong = 1).
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

$loi = null;
$dsThuVien = [];
try {
    $dsThuVien = q("SELECT tv.phien_ban_id, tv.ngay_mua, sp.id AS san_pham_id, sp.ten, sp.tac_gia, sp.nha_xuat_ban,
                           COALESCE(tl.cho_tai_xuong, 0) AS cho_tai_xuong,
                           CASE WHEN d.trang_thai = 'hoan_thanh' OR x.trang_thai_tt = 'da_thanh_toan'
                                THEN 'da_thanh_toan' ELSE x.trang_thai_tt END AS trang_thai_tt
                    FROM thu_vien tv
                    JOIN phien_ban b ON b.id = tv.phien_ban_id
                    JOIN san_pham sp ON sp.id = b.san_pham_id
                    JOIN don_hang_ct ct ON ct.id = tv.don_hang_ct_id
                    JOIN don_hang d ON d.id = ct.don_hang_id
                    JOIN dat_hang x ON x.id = d.dat_hang_id
                    LEFT JOIN tai_lieu_file tl ON tl.phien_ban_id = tv.phien_ban_id
                    WHERE tv.nguoi_dung_id = ?
                    ORDER BY tv.ngay_mua DESC", [$u['id']])->fetchAll();
} catch (Throwable $e) {
    error_log('Lỗi thư viện: ' . $e->getMessage());
    $loi = 'Không thể tải thư viện sách điện tử.';
}
