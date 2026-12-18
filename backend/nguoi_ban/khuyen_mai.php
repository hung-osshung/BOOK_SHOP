<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

$shop = q(
    "SELECT * FROM shop
     WHERE chu_shop_id = ? AND trang_thai = 'hoat_dong'",
    [$u['id']]
)->fetch();

if (!$shop) {
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

$shop_id = (int)$shop['id'];

/**
 * Chuyển ngày giờ từ datetime-local sang định dạng MySQL.
 */
function km_chuyen_ngay_gio($value) {
    $value = trim((string)$value);

    if ($value === '') {
        return null;
    }

    $date = DateTime::createFromFormat('Y-m-d\TH:i', $value);

    if (!$date || $date->format('Y-m-d\TH:i') !== $value) {
        return null;
    }

    return $date->format('Y-m-d H:i:s');
}

/**
 * Thông báo rồi quay lại trang khuyến mãi.
 */
function km_quay_lai($loai, $noi_dung) {
    flash_set($loai, $noi_dung);
    di('/nguoi_ban/khuyen_mai.php');
}

/* =========================
   XỬ LÝ FORM
========================= */

if (la_post()) {
    $hanh_dong = p('hanh_dong');

    try {
        /* -------------------------
           1. TẠO MÃ GIẢM GIÁ
        ------------------------- */
        if ($hanh_dong === 'tao_ma') {
            $ma = strtoupper(p('ma'));
            $loai = p('loai');
            $gia_tri = (int)p('gia_tri');
            $giam_toi_da = p('giam_toi_da') === ''
                ? null
                : (int)p('giam_toi_da');

            $don_toi_thieu = (int)p('don_toi_thieu');
            $so_luot = (int)p('so_luot');

            $bat_dau = km_chuyen_ngay_gio(p('bat_dau'));
            $ket_thuc = km_chuyen_ngay_gio(p('ket_thuc'));

            if (!preg_match('/^[A-Z0-9_-]{3,30}$/', $ma)) {
                km_quay_lai('error', 'Mã giảm giá phải có 3–30 ký tự, chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới.');
            }

            if (!in_array($loai, ['phan_tram', 'so_tien'], true)) {
                km_quay_lai('error', 'Loại giảm giá không hợp lệ.');
            }

            if ($gia_tri <= 0 || $don_toi_thieu < 0 || $so_luot <= 0) {
                km_quay_lai('error', 'Giá trị giảm, đơn tối thiểu hoặc số lượt sử dụng không hợp lệ.');
            }

            if ($loai === 'phan_tram' && $gia_tri > 100) {
                km_quay_lai('error', 'Mức giảm theo phần trăm không được vượt quá 100%.');
            }

            if ($giam_toi_da !== null && $giam_toi_da <= 0) {
                km_quay_lai('error', 'Mức giảm tối đa phải lớn hơn 0.');
            }

            if (!$bat_dau || !$ket_thuc || strtotime($ket_thuc) <= strtotime($bat_dau)) {
                km_quay_lai('error', 'Thời gian bắt đầu và kết thúc không hợp lệ.');
            }

            $ton_tai = q(
                "SELECT id FROM ma_giam_gia WHERE ma = ? LIMIT 1",
                [$ma]
            )->fetch();

            if ($ton_tai) {
                km_quay_lai('error', 'Mã giảm giá này đã tồn tại. Hãy chọn mã khác.');
            }

            q(
                "INSERT INTO ma_giam_gia
                (shop_id, ma, loai, gia_tri, giam_toi_da,
                 don_toi_thieu, so_luot, da_dung, bat_dau,
                 ket_thuc, hoat_dong)
                VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, ?, 1)",
                [
                    $shop_id,
                    $ma,
                    $loai,
                    $gia_tri,
                    $giam_toi_da,
                    $don_toi_thieu,
                    $so_luot,
                    $bat_dau,
                    $ket_thuc
                ]
            );

            km_quay_lai('success', 'Đã tạo mã giảm giá thành công.');
        }

        /* -------------------------
           2. CẬP NHẬT MÃ GIẢM GIÁ
        ------------------------- */
        elseif ($hanh_dong === 'sua_ma') {
            $id = (int)p('id');
            $ma = strtoupper(p('ma'));
            $loai = p('loai');
            $gia_tri = (int)p('gia_tri');

            $giam_toi_da = p('giam_toi_da') === ''
                ? null
                : (int)p('giam_toi_da');

            $don_toi_thieu = (int)p('don_toi_thieu');
            $so_luot = (int)p('so_luot');

            $bat_dau = km_chuyen_ngay_gio(p('bat_dau'));
            $ket_thuc = km_chuyen_ngay_gio(p('ket_thuc'));

            $ma_cu = q(
                "SELECT * FROM ma_giam_gia
                 WHERE id = ? AND shop_id = ?",
                [$id, $shop_id]
            )->fetch();

            if (!$ma_cu) {
                km_quay_lai('error', 'Không tìm thấy mã giảm giá.');
            }

            if (!preg_match('/^[A-Z0-9_-]{3,30}$/', $ma)) {
                km_quay_lai('error', 'Mã giảm giá không hợp lệ.');
            }

            if (!in_array($loai, ['phan_tram', 'so_tien'], true)) {
                km_quay_lai('error', 'Loại giảm giá không hợp lệ.');
            }

            if ($gia_tri <= 0 || $don_toi_thieu < 0 || $so_luot < (int)$ma_cu['da_dung']) {
                km_quay_lai('error', 'Giá trị giảm hoặc số lượt sử dụng không hợp lệ. Số lượt mới không được nhỏ hơn số lượt đã dùng.');
            }

            if ($loai === 'phan_tram' && $gia_tri > 100) {
                km_quay_lai('error', 'Mức giảm theo phần trăm không được vượt quá 100%.');
            }

            if ($giam_toi_da !== null && $giam_toi_da <= 0) {
                km_quay_lai('error', 'Mức giảm tối đa phải lớn hơn 0.');
            }

            if (!$bat_dau || !$ket_thuc || strtotime($ket_thuc) <= strtotime($bat_dau)) {
                km_quay_lai('error', 'Thời gian khuyến mãi không hợp lệ.');
            }

            $trung_ma = q(
                "SELECT id FROM ma_giam_gia
                 WHERE ma = ? AND id <> ? LIMIT 1",
                [$ma, $id]
            )->fetch();

            if ($trung_ma) {
                km_quay_lai('error', 'Mã giảm giá đã được sử dụng.');
            }

            q(
                "UPDATE ma_giam_gia
                 SET ma = ?, loai = ?, gia_tri = ?,
                     giam_toi_da = ?, don_toi_thieu = ?,
                     so_luot = ?, bat_dau = ?, ket_thuc = ?
                 WHERE id = ? AND shop_id = ?",
                [
                    $ma,
                    $loai,
                    $gia_tri,
                    $giam_toi_da,
                    $don_toi_thieu,
                    $so_luot,
                    $bat_dau,
                    $ket_thuc,
                    $id,
                    $shop_id
                ]
            );

            km_quay_lai('success', 'Đã cập nhật mã giảm giá.');
        }

        /* -------------------------
           3. BẬT / TẮT MÃ GIẢM GIÁ
        ------------------------- */
        elseif ($hanh_dong === 'doi_trang_thai_ma') {
            $id = (int)p('id');

            $ma = q(
                "SELECT id, hoat_dong
                 FROM ma_giam_gia
                 WHERE id = ? AND shop_id = ?",
                [$id, $shop_id]
            )->fetch();

            if (!$ma) {
                km_quay_lai('error', 'Không tìm thấy mã giảm giá.');
            }

            $trang_thai_moi = (int)$ma['hoat_dong'] === 1 ? 0 : 1;

            q(
                "UPDATE ma_giam_gia
                 SET hoat_dong = ?
                 WHERE id = ? AND shop_id = ?",
                [$trang_thai_moi, $id, $shop_id]
            );

            km_quay_lai(
                'success',
                $trang_thai_moi
                    ? 'Đã bật mã giảm giá.'
                    : 'Đã tắt mã giảm giá.'
            );
        }

        /* -------------------------
           4. CẬP NHẬT GIÁ KHUYẾN MÃI SẢN PHẨM
        ------------------------- */
        elseif ($hanh_dong === 'cap_nhat_gia') {
            $phien_ban_id = (int)p('phien_ban_id');
            $gia_km = p('gia_khuyen_mai');

            $phien_ban = q(
                "SELECT pv.*, sp.ten
                 FROM phien_ban pv
                 JOIN san_pham sp ON sp.id = pv.san_pham_id
                 WHERE pv.id = ?
                   AND sp.shop_id = ?
                   AND sp.trang_thai <> 'da_xoa'",
                [$phien_ban_id, $shop_id]
            )->fetch();

            if (!$phien_ban) {
                km_quay_lai('error', 'Không tìm thấy phiên bản sản phẩm thuộc shop.');
            }

            // Để trống giá khuyến mãi nghĩa là gỡ khuyến mãi.
            if ($gia_km === '') {
                q(
                    "UPDATE phien_ban
                     SET gia_khuyen_mai = NULL,
                         km_tu = NULL,
                         km_den = NULL
                     WHERE id = ?",
                    [$phien_ban_id]
                );

                km_quay_lai('success', 'Đã gỡ giá khuyến mãi của sản phẩm.');
            }

            $gia_km = (int)$gia_km;
            $km_tu = km_chuyen_ngay_gio(p('km_tu'));
            $km_den = km_chuyen_ngay_gio(p('km_den'));

            if ($gia_km <= 0 || $gia_km >= (int)$phien_ban['gia']) {
                km_quay_lai('error', 'Giá khuyến mãi phải lớn hơn 0 và thấp hơn giá gốc.');
            }

            if (!$km_tu || !$km_den || strtotime($km_den) <= strtotime($km_tu)) {
                km_quay_lai('error', 'Thời gian khuyến mãi sản phẩm không hợp lệ.');
            }

            q(
                "UPDATE phien_ban
                 SET gia_khuyen_mai = ?, km_tu = ?, km_den = ?
                 WHERE id = ?",
                [$gia_km, $km_tu, $km_den, $phien_ban_id]
            );

            km_quay_lai('success', 'Đã cập nhật giá khuyến mãi sản phẩm.');
        }

        else {
            km_quay_lai('error', 'Thao tác không hợp lệ.');
        }
    } catch (PDOException $e) {
        error_log('Lỗi khuyến mãi: ' . $e->getMessage());
        km_quay_lai('error', 'Có lỗi khi lưu dữ liệu. Vui lòng kiểm tra lại thông tin.');
    }
}

/* =========================
   LẤY DANH SÁCH MÃ GIẢM GIÁ
========================= */

$ds_ma = q(
    "SELECT *
     FROM ma_giam_gia
     WHERE shop_id = ?
     ORDER BY id DESC",
    [$shop_id]
)->fetchAll();

/* =========================
   LẤY DANH SÁCH PHIÊN BẢN
   SẢN PHẨM CỦA SHOP
========================= */

$ds_phien_ban = q(
    "SELECT
        pv.id AS phien_ban_id,
        pv.dinh_dang,
        pv.tinh_trang,
        pv.gia,
        pv.gia_khuyen_mai,
        pv.km_tu,
        pv.km_den,
        pv.ton_kho,
        pv.hien_thi,
        sp.id AS san_pham_id,
        sp.ten AS ten_san_pham,
        sp.trang_thai AS trang_thai_san_pham
     FROM phien_ban pv
     JOIN san_pham sp ON sp.id = pv.san_pham_id
     WHERE sp.shop_id = ?
       AND sp.trang_thai <> 'da_xoa'
     ORDER BY sp.id DESC, pv.id DESC",
    [$shop_id]
)->fetchAll();

/* =========================
   THỐNG KÊ
========================= */

$tong_ma = count($ds_ma);
$ma_dang_bat = 0;
$tong_luot_dung = 0;

foreach ($ds_ma as $ma) {
    if ((int)$ma['hoat_dong'] === 1) {
        $ma_dang_bat++;
    }

    $tong_luot_dung += (int)$ma['da_dung'];
}

$tong_phien_ban = count($ds_phien_ban);
$so_phien_ban_dang_giam = 0;

$thong_bao = flash_get('success');
$loi = flash_get('error');