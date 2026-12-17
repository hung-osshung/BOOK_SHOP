<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

$shop = q(
    "SELECT * FROM shop
     WHERE chu_shop_id = ? AND trang_thai = 'hoat_dong'",
    [$u['id']]
)->fetch();

if (!$shop) {
    exit('Shop chưa được duyệt hoặc đang bị khóa');
}

$shop_id = (int)$shop['id'];
$loi = '';
$thong_bao = '';

/*
|--------------------------------------------------------------------------
| XỬ LÝ THAO TÁC
|--------------------------------------------------------------------------
*/
if (la_post()) {
    $hanh_dong = p('hanh_dong');

    /*
    |----------------------------------------------------------------------
    | LƯU TÀI KHOẢN NGÂN HÀNG
    |----------------------------------------------------------------------
    */
    if ($hanh_dong === 'luu_ngan_hang') {
        $ngan_hang = p('ngan_hang');
        $so_tai_khoan = p('so_tai_khoan');
        $chu_tai_khoan = p('chu_tai_khoan');

        if ($ngan_hang === '' || $so_tai_khoan === '' || $chu_tai_khoan === '') {
            $loi = 'Vui lòng nhập đầy đủ thông tin ngân hàng';
        } else {
            q(
                "INSERT INTO tai_khoan_ngan_hang
                    (shop_id, ngan_hang, so_tai_khoan, chu_tai_khoan)
                 VALUES (?, ?, ?, ?)",
                [$shop_id, $ngan_hang, $so_tai_khoan, $chu_tai_khoan]
            );

            di('/nguoi_ban/vi.php');
        }
    }

    /*
    |----------------------------------------------------------------------
    | TẠO YÊU CẦU RÚT TIỀN
    |----------------------------------------------------------------------
    */
    if ($hanh_dong === 'rut_tien') {
        $so_tien = (int)p('so_tien');
        $tai_khoan_id = (int)p('tai_khoan_id');

        $tai_khoan = q(
            "SELECT * FROM tai_khoan_ngan_hang
             WHERE id = ? AND shop_id = ?",
            [$tai_khoan_id, $shop_id]
        )->fetch();

        if ($so_tien <= 0) {
            $loi = 'Số tiền rút không hợp lệ';
        } elseif (!$tai_khoan) {
            $loi = 'Tài khoản ngân hàng không hợp lệ';
        } else {
            try {
                $pdo->beginTransaction();

                $vi = q(
                    "SELECT * FROM vi_shop
                     WHERE shop_id = ?
                     FOR UPDATE",
                    [$shop_id]
                )->fetch();

                if (!$vi) {
                    throw new Exception('Ví shop chưa được khởi tạo');
                }

                $dang_cho = q(
                    "SELECT COALESCE(SUM(so_tien), 0)
                     FROM yeu_cau_rut_tien
                     WHERE shop_id = ? AND trang_thai = 'cho_duyet'",
                    [$shop_id]
                )->fetchColumn();

                $co_the_rut = (float)$vi['so_du_kha_dung'] - (float)$dang_cho;

                if ($so_tien > $co_the_rut) {
                    throw new Exception('Số dư khả dụng không đủ hoặc đang có yêu cầu rút tiền chờ duyệt');
                }

                q(
                    "INSERT INTO yeu_cau_rut_tien
                        (shop_id, tai_khoan_id, so_tien, trang_thai)
                     VALUES (?, ?, ?, 'cho_duyet')",
                    [$shop_id, $tai_khoan_id, $so_tien]
                );

                $pdo->commit();

                di('/nguoi_ban/vi.php');

            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $loi = $e->getMessage();
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| LẤY DỮ LIỆU VÍ
|--------------------------------------------------------------------------
*/
$vi = q(
    "SELECT * FROM vi_shop WHERE shop_id = ?",
    [$shop_id]
)->fetch();

if (!$vi) {
    q(
        "INSERT INTO vi_shop (shop_id, so_du_cho, so_du_kha_dung)
         VALUES (?, 0, 0)",
        [$shop_id]
    );

    $vi = q(
        "SELECT * FROM vi_shop WHERE shop_id = ?",
        [$shop_id]
    )->fetch();
}

/*
|--------------------------------------------------------------------------
| TÀI KHOẢN NGÂN HÀNG
|--------------------------------------------------------------------------
*/
$ds_ngan_hang = q(
    "SELECT * FROM tai_khoan_ngan_hang
     WHERE shop_id = ?
     ORDER BY id DESC",
    [$shop_id]
)->fetchAll();

/*
|--------------------------------------------------------------------------
| LỊCH SỬ RÚT TIỀN
|--------------------------------------------------------------------------
*/
$ds_rut_tien = q(
    "SELECT r.*, n.ngan_hang, n.so_tai_khoan, n.chu_tai_khoan
     FROM yeu_cau_rut_tien r
     JOIN tai_khoan_ngan_hang n ON n.id = r.tai_khoan_id
     WHERE r.shop_id = ?
     ORDER BY r.id DESC",
    [$shop_id]
)->fetchAll();

/*
|--------------------------------------------------------------------------
| LỊCH SỬ GIAO DỊCH
|--------------------------------------------------------------------------
*/
$ds_giao_dich = q(
    "SELECT * FROM giao_dich_vi
     WHERE shop_id = ?
     ORDER BY id DESC
     LIMIT 50",
    [$shop_id]
)->fetchAll();