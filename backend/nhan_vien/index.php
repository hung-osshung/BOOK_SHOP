<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nhan_vien', 'admin']);
gv_dam_bao_bang();

/* Hàng việc cần xử lý */
$viec = q("SELECT
    (SELECT COUNT(*) FROM san_pham WHERE trang_thai = 'cho_duyet')                       AS sp_cho_duyet,
    (SELECT COUNT(*) FROM shop WHERE trang_thai = 'cho_duyet')                           AS shop_cho_duyet,
    (SELECT COUNT(*) FROM bao_cao WHERE trang_thai = 'cho_xu_ly')                        AS bao_cao_cho,
    (SELECT COUNT(*) FROM ho_tro WHERE trang_thai = 'moi' AND nhan_vien_id IS NULL)      AS ho_tro_chua_nhan")->fetch();

/* Việc của riêng tôi */
$toi = q("SELECT
    SUM(trang_thai = 'dang_xu_ly')                                         AS dang_giu,
    SUM(trang_thai = 'dang_xu_ly' AND cho_phan_hoi_tu = 'nhan_vien')       AS cho_toi_tra_loi
    FROM ho_tro WHERE nhan_vien_id = ?", [$u['id']])->fetch();

/* Đã xử lý hôm nay */
$hom_nay = q("SELECT
    SUM(loai_doi_tuong = 'san_pham')                       AS san_pham,
    SUM(loai_doi_tuong = 'shop')                           AS shop,
    SUM(loai_doi_tuong IN ('bao_cao', 'danh_gia'))         AS kiem_duyet,
    SUM(loai_doi_tuong = 'ho_tro' AND hanh_dong = 'dong')  AS ho_tro_dong
    FROM lich_su_xu_ly
    WHERE admin_id = ? AND DATE(ngay_tao) = CURDATE()", [$u['id']])->fetch();

/* Ticket đang chờ tôi trả lời (cũ nhất lên đầu) */
$ds_cho_toi = q("SELECT h.id, h.tieu_de, h.ngay_cap_nhat, nd.ho_ten
    FROM ho_tro h JOIN nguoi_dung nd ON nd.id = h.nguoi_dung_id
    WHERE h.nhan_vien_id = ? AND h.trang_thai = 'dang_xu_ly' AND h.cho_phan_hoi_tu = 'nhan_vien'
    ORDER BY h.ngay_cap_nhat ASC LIMIT 10", [$u['id']])->fetchAll();

/* Việc được admin giao riêng (bỏ qua nếu chưa chạy migration_giao_viec.sql) */
$gv = ['dang_mo' => 0, 'qua_han' => 0];
$ds_gv = [];
if ($u['vai_tro'] === 'nhan_vien') {
    try {
        $gv = q("SELECT
            COALESCE(SUM(trang_thai IN ('moi','dang_lam')), 0) AS dang_mo,
            COALESCE(SUM(trang_thai IN ('moi','dang_lam') AND han_xu_ly IS NOT NULL AND han_xu_ly < NOW()), 0) AS qua_han
            FROM giao_viec WHERE nhan_vien_id = ?", [$u['id']])->fetch();
        $ds_gv = q("SELECT id, tieu_de, loai, do_uu_tien, han_xu_ly, trang_thai FROM giao_viec
            WHERE nhan_vien_id = ? AND trang_thai IN ('moi','dang_lam')
            ORDER BY FIELD(do_uu_tien, 'cao','trung_binh','thap'), han_xu_ly IS NULL, han_xu_ly ASC LIMIT 5", [$u['id']])->fetchAll();
    } catch (Throwable $e) { /* bảng chưa tồn tại */ }
}
