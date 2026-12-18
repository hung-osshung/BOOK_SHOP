<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin', 'nhan_vien']);

$loi = '';
$thong_bao = '';

/*
|--------------------------------------------------------------------------
| XỬ LÝ DUYỆT / TỪ CHỐI SẢN PHẨM
|--------------------------------------------------------------------------
*/
if (la_post()) {
    $id = (int)p('id');
    $hanh_dong = p('hanh_dong');
    $ly_do = trim((string)p('ly_do'));

    if ($id <= 0) {
        $loi = 'Sản phẩm không hợp lệ.';
    } elseif (!in_array($hanh_dong, ['duyet', 'tu_choi'], true)) {
        $loi = 'Thao tác không hợp lệ.';
    } elseif ($hanh_dong === 'tu_choi' && $ly_do === '') {
        $loi = 'Vui lòng nhập lý do từ chối.';
    } elseif (mb_strlen($ly_do) > 255) {
        $loi = 'Lý do không được vượt quá 255 ký tự.';
    } else {
        try {
            $pdo->beginTransaction();

            $san_pham = q(
                "SELECT id, ten, trang_thai
                 FROM san_pham
                 WHERE id = ?
                 FOR UPDATE",
                [$id]
            )->fetch();

            if (!$san_pham || $san_pham['trang_thai'] !== 'cho_duyet') {
                throw new Exception('Sản phẩm không tồn tại hoặc đã được xử lý.');
            }

            if ($hanh_dong === 'duyet') {
                q(
                    "UPDATE san_pham
                     SET trang_thai = 'dang_ban',
                         nguoi_duyet_id = ?,
                         ly_do_tu_choi = NULL
                     WHERE id = ? AND trang_thai = 'cho_duyet'",
                    [$u['id'], $id]
                );

                $ten_hanh_dong = 'duyet_san_pham';
                $ly_do_luu = 'Đã duyệt sản phẩm';
            } else {
                q(
                    "UPDATE san_pham
                     SET trang_thai = 'tu_choi',
                         nguoi_duyet_id = ?,
                         ly_do_tu_choi = ?
                     WHERE id = ? AND trang_thai = 'cho_duyet'",
                    [$u['id'], $ly_do, $id]
                );

                $ten_hanh_dong = 'tu_choi_san_pham';
                $ly_do_luu = $ly_do;
            }

            q(
                "INSERT INTO lich_su_xu_ly
                    (admin_id, loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do)
                 VALUES (?, 'san_pham', ?, ?, ?)",
                [$u['id'], $id, $ten_hanh_dong, $ly_do_luu]
            );

            $sp = q('SELECT s.ten, h.chu_shop_id FROM san_pham s JOIN shop h ON h.id = s.shop_id WHERE s.id = ?', [$id])->fetch();
            if ($sp) tao_thong_bao($sp['chu_shop_id'],
                $ten_hanh_dong === 'duyet_san_pham' ? 'Sản phẩm đã được duyệt' : 'Sản phẩm bị từ chối',
                $sp['ten'] . ($ten_hanh_dong === 'duyet_san_pham' ? '' : ' — Lý do: ' . $ly_do_luu), '/nguoi_ban/san_pham.php');

            $pdo->commit();

            di('/admin/duyet_san_pham.php');

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $loi = $e->getMessage();
        }
    }
}

/*
|--------------------------------------------------------------------------
| DANH SÁCH SẢN PHẨM CHỜ DUYỆT
|--------------------------------------------------------------------------
*/
$ds = q(
    "SELECT
        sp.*,
        dm.ten AS ten_danh_muc,
        s.ten_shop,
        s.chu_shop_id,
        nd.ho_ten AS ten_chu_shop
     FROM san_pham sp
     LEFT JOIN danh_muc dm ON dm.id = sp.danh_muc_id
     LEFT JOIN shop s ON s.id = sp.shop_id
     LEFT JOIN nguoi_dung nd ON nd.id = s.chu_shop_id
     WHERE sp.trang_thai = 'cho_duyet'
     ORDER BY sp.ngay_tao ASC, sp.id ASC"
)->fetchAll();

/*
|--------------------------------------------------------------------------
| HÌNH ẢNH SẢN PHẨM
|--------------------------------------------------------------------------
*/
$anh_san_pham = [];

if ($ds) {
    $ids = array_column($ds, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $ds_anh = q(
        "SELECT san_pham_id, duong_dan
         FROM san_pham_anh
         WHERE san_pham_id IN ($placeholders)
         ORDER BY id ASC",
        $ids
    )->fetchAll();

    foreach ($ds_anh as $anh) {
        $anh_san_pham[$anh['san_pham_id']][] = $anh['duong_dan'];
    }
}

/*
|--------------------------------------------------------------------------
| LỊCH SỬ XỬ LÝ SẢN PHẨM
|--------------------------------------------------------------------------
*/
$lich_su = q(
    "SELECT
        ls.*,
        nd.ho_ten AS ten_admin,
        sp.ten AS ten_san_pham
     FROM lich_su_xu_ly ls
     LEFT JOIN nguoi_dung nd ON nd.id = ls.admin_id
     LEFT JOIN san_pham sp
        ON sp.id = ls.doi_tuong_id
     WHERE ls.loai_doi_tuong = 'san_pham'
     ORDER BY ls.id DESC
     LIMIT 50"
)->fetchAll();