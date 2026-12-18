<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);
gv_dam_bao_bang();
$id = (int)g('id');

$nd = $id > 0 ? q("SELECT id, ho_ten, email, so_dien_thoai, ngay_sinh, gioi_tinh, anh_dai_dien,
        vai_tro, trang_thai, ngay_tao, (google_id IS NOT NULL) AS co_google, (mat_khau IS NOT NULL) AS co_mat_khau
    FROM nguoi_dung WHERE id = ?", [$id])->fetch() : false;

if (!$nd) {
    http_response_code(404);
    exit('Không tìm thấy tài khoản');
}

/* Khóa / mở khóa ngay tại trang chi tiết (không tự khóa mình) */
if (la_post()) {
    $v = p('v');
    if ($id !== (int)$u['id'] && in_array($v, ['hoat_dong', 'bi_khoa'], true)) {
        q('UPDATE nguoi_dung SET trang_thai = ? WHERE id = ?', [$v, $id]);
        if ($v === 'bi_khoa') {
            ho_tro_tra_ve_hang_doi($id);   // nhân viên bị khóa → trả ticket về hàng chờ
        }
        ghi_lich_su_xu_ly($u['id'], 'nguoi_dung', $id, $v === 'bi_khoa' ? 'khoa' : 'mo_khoa');
        flash_set('success', $v === 'bi_khoa' ? 'Đã khóa tài khoản.' : 'Đã mở khóa tài khoản.');
    }
    di('/admin/chi_tiet_nguoi_dung.php?id=' . $id);
}

const CT_TT_DON = [
    'cho_xac_nhan' => 'Chờ xác nhận', 'dang_dong_goi' => 'Đang đóng gói', 'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao', 'hoan_thanh' => 'Hoàn thành', 'da_huy' => 'Đã hủy', 'tra_hang' => 'Trả hàng',
];
const CT_VAI_TRO = ['nguoi_mua' => 'Người mua', 'nguoi_ban' => 'Người bán', 'nhan_vien' => 'Nhân viên', 'admin' => 'Admin'];

$dia_chi = q('SELECT * FROM dia_chi WHERE nguoi_dung_id = ? ORDER BY mac_dinh DESC, id DESC', [$id])->fetchAll();

/* Hoạt động mua hàng (mọi tài khoản đều có thể mua) */
$mua = q("SELECT COUNT(*) AS so_don, COALESCE(SUM(dh.tong_tien), 0) AS tong_chi
    FROM don_hang dh JOIN dat_hang d ON d.id = dh.dat_hang_id
    WHERE d.nguoi_mua_id = ? AND dh.trang_thai <> 'da_huy'", [$id])->fetch();
$don_gan_day = q("SELECT dh.id, dh.tong_tien, dh.trang_thai, dh.ngay_tao, s.ten_shop
    FROM don_hang dh JOIN dat_hang d ON d.id = dh.dat_hang_id JOIN shop s ON s.id = dh.shop_id
    WHERE d.nguoi_mua_id = ? ORDER BY dh.id DESC LIMIT 5", [$id])->fetchAll();

/* Shop (nếu là người bán) */
$ds_shop = q('SELECT * FROM shop WHERE chu_shop_id = ? ORDER BY id', [$id])->fetchAll();
$ban = null;
if ($ds_shop) {
    $ban = q("SELECT
        (SELECT COUNT(*) FROM san_pham sp JOIN shop s ON s.id = sp.shop_id WHERE s.chu_shop_id = ? AND sp.trang_thai = 'dang_ban')  AS sp_dang_ban,
        (SELECT COUNT(*) FROM san_pham sp JOIN shop s ON s.id = sp.shop_id WHERE s.chu_shop_id = ? AND sp.trang_thai = 'cho_duyet') AS sp_cho_duyet,
        (SELECT COUNT(*) FROM don_hang dh JOIN shop s ON s.id = dh.shop_id WHERE s.chu_shop_id = ?)                                  AS don_ban,
        (SELECT COALESCE(SUM(dh.tong_tien - dh.phi_san), 0) FROM don_hang dh JOIN shop s ON s.id = dh.shop_id
            WHERE s.chu_shop_id = ? AND dh.trang_thai = 'hoan_thanh')                                                                 AS doanh_thu",
        [$id, $id, $id, $id])->fetch();
}

/* Hỗ trợ & báo cáo */
$ho_tro = q('SELECT id, tieu_de, trang_thai, ngay_tao FROM ho_tro WHERE nguoi_dung_id = ? ORDER BY id DESC LIMIT 5', [$id])->fetchAll();
$so_bao_cao = (int)q('SELECT COUNT(*) FROM bao_cao WHERE nguoi_bao_cao_id = ?', [$id])->fetchColumn();

/* Nhân viên / admin: hiệu suất & nhật ký */
$nv = null; $viec = null; $nhat_ky = [];
if (in_array($nd['vai_tro'], ['nhan_vien', 'admin'], true)) {
    $nhat_ky = q('SELECT loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do, ngay_tao FROM lich_su_xu_ly WHERE admin_id = ? ORDER BY id DESC LIMIT 12', [$id])->fetchAll();
}
if ($nd['vai_tro'] === 'nhan_vien') {
    $nv = q("SELECT
        (SELECT COUNT(*) FROM lich_su_xu_ly l WHERE l.admin_id = ? AND l.loai_doi_tuong = 'san_pham'  AND l.ngay_tao >= NOW() - INTERVAL 30 DAY) AS sp,
        (SELECT COUNT(*) FROM lich_su_xu_ly l WHERE l.admin_id = ? AND l.loai_doi_tuong = 'shop'      AND l.ngay_tao >= NOW() - INTERVAL 30 DAY) AS shop,
        (SELECT COUNT(*) FROM lich_su_xu_ly l WHERE l.admin_id = ? AND l.loai_doi_tuong IN ('bao_cao','danh_gia') AND l.ngay_tao >= NOW() - INTERVAL 30 DAY) AS kiem_duyet,
        (SELECT COUNT(*) FROM lich_su_xu_ly l WHERE l.admin_id = ? AND l.loai_doi_tuong = 'ho_tro' AND l.hanh_dong = 'dong' AND l.ngay_tao >= NOW() - INTERVAL 30 DAY) AS ho_tro_dong,
        (SELECT COUNT(*) FROM ho_tro h WHERE h.nhan_vien_id = ? AND h.trang_thai = 'dang_xu_ly') AS dang_giu",
        [$id, $id, $id, $id, $id])->fetch();
    try {
        $viec = q("SELECT
            COALESCE(SUM(trang_thai IN ('moi','dang_lam')), 0) AS dang_mo,
            COALESCE(SUM(trang_thai = 'hoan_thanh'), 0)        AS hoan_thanh,
            COALESCE(SUM(trang_thai IN ('moi','dang_lam') AND han_xu_ly IS NOT NULL AND han_xu_ly < NOW()), 0) AS qua_han
            FROM giao_viec WHERE nhan_vien_id = ?", [$id])->fetch();
    } catch (Throwable $e) { $viec = null; /* chưa chạy migration_giao_viec.sql */ }
}
