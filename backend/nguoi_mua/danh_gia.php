<?php
// BACKEND - Đánh giá sản phẩm sau khi đã nhận hàng.
// ?don=ID  : chỉ các sản phẩm của đơn đó (trang hiện ra ngay sau khi bấm "Đã nhận hàng")
// không có : tất cả sản phẩm đã nhận nhưng chưa đánh giá
require_once __DIR__ . '/../core/app.php';

$u     = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);
$donId = (int) g('don');
$self  = '/nguoi_mua/danh_gia.php' . ($donId > 0 ? '?don=' . $donId : '');

if (la_post()) {
    $ctId = (int) p('don_hang_ct_id');
    $sao  = (int) p('so_sao');
    $nd   = mb_substr(p('noi_dung'), 0, 2000);

    $row = q("SELECT ct.id, b.san_pham_id, s.shop_id, h.chu_shop_id, d.trang_thai, x.nguoi_mua_id, s.ten
              FROM don_hang_ct ct
              JOIN don_hang d ON d.id = ct.don_hang_id
              JOIN dat_hang x ON x.id = d.dat_hang_id
              JOIN phien_ban b ON b.id = ct.phien_ban_id
              JOIN san_pham s ON s.id = b.san_pham_id
              JOIN shop h ON h.id = s.shop_id
              WHERE ct.id = ?", [$ctId])->fetch();

    if (!$row || (int) $row['nguoi_mua_id'] !== (int) $u['id']) {
        flash_set('error', 'Không tìm thấy sản phẩm cần đánh giá');
    } elseif ($row['trang_thai'] !== 'hoan_thanh') {
        flash_set('error', 'Chỉ đánh giá được sau khi đã nhận hàng');
    } elseif ($sao < 1 || $sao > 5) {
        flash_set('error', 'Vui lòng chọn số sao từ 1 đến 5');
    } elseif (q('SELECT 1 FROM danh_gia WHERE don_hang_ct_id = ?', [$ctId])->fetch()) {
        flash_set('error', 'Sản phẩm này bạn đã đánh giá rồi');
    } else {
        q('INSERT INTO danh_gia (don_hang_ct_id, nguoi_dung_id, san_pham_id, so_sao, noi_dung) VALUES (?, ?, ?, ?, ?)',
            [$ctId, $u['id'], $row['san_pham_id'], $sao, $nd !== '' ? $nd : null]);

        // Cập nhật điểm trung bình sản phẩm + shop
        q('UPDATE san_pham SET diem_tb = COALESCE((SELECT ROUND(AVG(so_sao), 1) FROM danh_gia
                                                   WHERE san_pham_id = ? AND hien_thi = 1), 0) WHERE id = ?',
            [$row['san_pham_id'], $row['san_pham_id']]);
        q('UPDATE shop SET diem_tb = COALESCE((SELECT ROUND(AVG(dg.so_sao), 1) FROM danh_gia dg
                                               JOIN san_pham s ON s.id = dg.san_pham_id
                                               WHERE s.shop_id = ? AND dg.hien_thi = 1), 0) WHERE id = ?',
            [$row['shop_id'], $row['shop_id']]);

        tao_thong_bao($row['chu_shop_id'], 'Có đánh giá mới', $sao . '★ cho "' . $row['ten'] . '"', null);
        flash_set('success', 'Cảm ơn bạn đã đánh giá!');
    }
    di($self);
}

// Danh sách sản phẩm chờ đánh giá
$where  = "x.nguoi_mua_id = ? AND d.trang_thai = 'hoan_thanh'
           AND NOT EXISTS (SELECT 1 FROM danh_gia dg WHERE dg.don_hang_ct_id = ct.id)";
$params = [$u['id']];
if ($donId > 0) {
    $where   .= ' AND d.id = ?';
    $params[] = $donId;
}
$ds = q("SELECT ct.id AS don_hang_ct_id, ct.ten_san_pham, ct.so_luong, d.id AS don_id, b.san_pham_id,
                (SELECT a.duong_dan FROM san_pham_anh a WHERE a.san_pham_id = b.san_pham_id ORDER BY a.id LIMIT 1) AS anh
         FROM don_hang_ct ct
         JOIN don_hang d ON d.id = ct.don_hang_id
         JOIN dat_hang x ON x.id = d.dat_hang_id
         JOIN phien_ban b ON b.id = ct.phien_ban_id
         WHERE $where
         ORDER BY d.id DESC, ct.id ASC
         LIMIT 50", $params)->fetchAll();
