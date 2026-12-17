
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);

$loi = '';
$thong_bao = '';

// Lấy mức rút tiền tối thiểu từ cấu hình hệ thống
$rut_tien_toi_thieu = (float)(q(
    "SELECT gia_tri FROM cau_hinh WHERE khoa = ?",
    ['rut_tien_toi_thieu']
)->fetchColumn() ?: 50000);

/*
|--------------------------------------------------------------------------
| XỬ LÝ DUYỆT / TỪ CHỐI YÊU CẦU RÚT TIỀN
|--------------------------------------------------------------------------
*/
if (la_post()) {
    $hanh_dong = p('hanh_dong');
    $rut_tien_id = (int)p('rut_tien_id');
    $ly_do = p('ly_do');

    if ($rut_tien_id <= 0) {
        $loi = 'Yêu cầu rút tiền không hợp lệ';
    } elseif (!in_array($hanh_dong, ['duyet', 'tu_choi'], true)) {
        $loi = 'Thao tác không hợp lệ';
    } else {
        try {
            $pdo->beginTransaction();

            // Khóa yêu cầu để tránh xử lý đồng thời
            $rut_tien = q(
                "SELECT * FROM yeu_cau_rut_tien
                 WHERE id = ?
                 FOR UPDATE",
                [$rut_tien_id]
            )->fetch();

            if (!$rut_tien || $rut_tien['trang_thai'] !== 'cho_duyet') {
                throw new Exception('Yêu cầu không tồn tại hoặc đã được xử lý');
            }

            // DUYỆT YÊU CẦU
            if ($hanh_dong === 'duyet') {

                // Kiểm tra mức rút tiền tối thiểu
                if ((float)$rut_tien['so_tien'] < $rut_tien_toi_thieu) {
                    throw new Exception(
                        'Không thể duyệt. Số tiền rút phải từ '
                        . number_format($rut_tien_toi_thieu, 0, ',', '.')
                        . ' VNĐ trở lên.'
                    );
                }

                $vi = q(
                    "SELECT * FROM vi_shop
                     WHERE shop_id = ?
                     FOR UPDATE",
                    [$rut_tien['shop_id']]
                )->fetch();

                if (!$vi) {
                    throw new Exception('Không tìm thấy ví của shop');
                }

                if ((float)$vi['so_du_kha_dung'] < (float)$rut_tien['so_tien']) {
                    throw new Exception('Số dư khả dụng của shop không đủ');
                }

                // Trừ tiền trong ví
                q(
                    "UPDATE vi_shop
                     SET so_du_kha_dung = so_du_kha_dung - ?
                     WHERE shop_id = ?",
                    [$rut_tien['so_tien'], $rut_tien['shop_id']]
                );

                // Ghi nhận giao dịch rút tiền
                q(
                    "INSERT INTO giao_dich_vi
                        (shop_id, rut_tien_id, loai, so_tien)
                     VALUES (?, ?, 'rut_tien', ?)",
                    [
                        $rut_tien['shop_id'],
                        $rut_tien_id,
                        -abs((float)$rut_tien['so_tien'])
                    ]
                );

                // Cập nhật trạng thái yêu cầu
                q(
                    "UPDATE yeu_cau_rut_tien
                     SET trang_thai = 'da_chuyen',
                         admin_id = ?,
                         ly_do = ?
                     WHERE id = ? AND trang_thai = 'cho_duyet'",
                    [$u['id'], $ly_do, $rut_tien_id]
                );

                $thong_bao = 'Đã duyệt yêu cầu rút tiền. Admin cần thực hiện chuyển khoản thực tế.';
            }

            // TỪ CHỐI YÊU CẦU
            if ($hanh_dong === 'tu_choi') {
                if ($ly_do === '') {
                    throw new Exception('Vui lòng nhập lý do từ chối');
                }

                q(
                    "UPDATE yeu_cau_rut_tien
                     SET trang_thai = 'tu_choi',
                         admin_id = ?,
                         ly_do = ?
                     WHERE id = ? AND trang_thai = 'cho_duyet'",
                    [$u['id'], $ly_do, $rut_tien_id]
                );

                $thong_bao = 'Đã từ chối yêu cầu rút tiền';
            }

            // Lưu lịch sử xử lý
            q(
                "INSERT INTO lich_su_xu_ly
                    (admin_id, loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do)
                 VALUES (?, 'rut_tien', ?, ?, ?)",
                [
                    $u['id'],
                    $rut_tien_id,
                    $hanh_dong === 'duyet' ? 'duyet_rut_tien' : 'tu_choi_rut_tien',
                    $ly_do
                ]
            );

            $pdo->commit();

            di('/admin/tai_chinh.php');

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
| THỐNG KÊ TÀI CHÍNH
|--------------------------------------------------------------------------
*/
$thong_ke = q(
    "SELECT
        COUNT(*) AS tong_shop,
        COALESCE(SUM(so_du_cho), 0) AS tong_tien_cho,
        COALESCE(SUM(so_du_kha_dung), 0) AS tong_tien_kha_dung
     FROM vi_shop"
)->fetch();

$tong_cho_duyet = q(
    "SELECT COUNT(*) AS so_luong,
            COALESCE(SUM(so_tien), 0) AS tong_tien
     FROM yeu_cau_rut_tien
     WHERE trang_thai = 'cho_duyet'"
)->fetch();

/*
|--------------------------------------------------------------------------
| DANH SÁCH VÍ SHOP
|--------------------------------------------------------------------------
*/
$ds_vi = q(
    "SELECT v.*, s.ten_shop, s.chu_shop_id, nd.ho_ten
     FROM vi_shop v
     JOIN shop s ON s.id = v.shop_id
     JOIN nguoi_dung nd ON nd.id = s.chu_shop_id
     ORDER BY v.shop_id DESC"
)->fetchAll();

/*
|--------------------------------------------------------------------------
| DANH SÁCH YÊU CẦU RÚT TIỀN
|--------------------------------------------------------------------------
*/
$ds_rut_tien = q(
    "SELECT
        r.*,
        s.ten_shop,
        nd.ho_ten,
        n.ngan_hang,
        n.so_tai_khoan,
        n.chu_tai_khoan
     FROM yeu_cau_rut_tien r
     JOIN shop s ON s.id = r.shop_id
     JOIN nguoi_dung nd ON nd.id = s.chu_shop_id
     JOIN tai_khoan_ngan_hang n ON n.id = r.tai_khoan_id
     ORDER BY
        CASE WHEN r.trang_thai = 'cho_duyet' THEN 0 ELSE 1 END,
        r.id DESC"
)->fetchAll();

/*
|--------------------------------------------------------------------------
| LỊCH SỬ GIAO DỊCH
|--------------------------------------------------------------------------
*/
$ds_giao_dich = q(
    "SELECT g.*, s.ten_shop
     FROM giao_dich_vi g
     JOIN shop s ON s.id = g.shop_id
     ORDER BY g.id DESC
     LIMIT 100"
)->fetchAll();
