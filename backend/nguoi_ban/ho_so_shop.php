
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

// Lấy shop thuộc người bán đang đăng nhập.
$shop = q(
    "SELECT *
     FROM shop
     WHERE chu_shop_id = ?
       AND trang_thai = 'hoat_dong'
     LIMIT 1",
    [$u['id']]
)->fetch();

if (!$shop) {
    http_response_code(403);
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

$shopId = (int)$shop['id'];
$thuMucLogo = __DIR__ . '/../../uploads/shop/';

// Xử lý form.
if (la_post()) {
    $hanhDong = p('hanh_dong');

    // Cập nhật thông tin shop.
    if ($hanhDong === 'cap_nhat_ho_so') {
        $tenShop = trim(p('ten_shop'));
        $moTa = trim(p('mo_ta'));
        $diaChi = trim(p('dia_chi_lay_hang'));

        if ($tenShop === '' || mb_strlen($tenShop) > 150) {
            flash_set('error', 'Tên shop không được để trống và tối đa 150 ký tự.');
            di('/nguoi_ban/ho_so_shop.php');
        }

        if ($diaChi === '' || mb_strlen($diaChi) > 255) {
            flash_set('error', 'Vui lòng nhập địa chỉ lấy hàng hợp lệ.');
            di('/nguoi_ban/ho_so_shop.php');
        }

        if (mb_strlen($moTa) > 5000) {
            flash_set('error', 'Mô tả shop không được vượt quá 5000 ký tự.');
            di('/nguoi_ban/ho_so_shop.php');
        }

        $logoMoi = null;
        $fileLogo = $_FILES['logo'] ?? null;

        if ($fileLogo && $fileLogo['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($fileLogo['error'] !== UPLOAD_ERR_OK) {
                flash_set('error', 'Không thể tải logo lên.');
                di('/nguoi_ban/ho_so_shop.php');
            }

            if ($fileLogo['size'] > 2 * 1024 * 1024) {
                flash_set('error', 'Logo không được vượt quá 2 MB.');
                di('/nguoi_ban/ho_so_shop.php');
            }

            if (!is_dir($thuMucLogo)) {
                flash_set('error', 'Không tìm thấy thư mục uploads/shop/.');
                di('/nguoi_ban/ho_so_shop.php');
            }

            $thongTinAnh = @getimagesize($fileLogo['tmp_name']);
            $mime = $thongTinAnh['mime'] ?? '';

            $dinhDangHopLe = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!$thongTinAnh || !isset($dinhDangHopLe[$mime])) {
                flash_set('error', 'Logo chỉ chấp nhận JPG, PNG hoặc WEBP.');
                di('/nguoi_ban/ho_so_shop.php');
            }

            $tenFile = bin2hex(random_bytes(16)) . '.' . $dinhDangHopLe[$mime];
            $duongDanLogo = $thuMucLogo . $tenFile;

            if (!move_uploaded_file($fileLogo['tmp_name'], $duongDanLogo)) {
                flash_set('error', 'Không thể lưu logo.');
                di('/nguoi_ban/ho_so_shop.php');
            }

            $logoMoi = $tenFile;
        }

        try {
            if ($logoMoi !== null) {
                q(
                    "UPDATE shop
                     SET ten_shop = ?,
                         mo_ta = ?,
                         dia_chi_lay_hang = ?,
                         logo = ?
                     WHERE id = ? AND chu_shop_id = ?",
                    [$tenShop, $moTa, $diaChi, $logoMoi, $shopId, $u['id']]
                );
            } else {
                q(
                    "UPDATE shop
                     SET ten_shop = ?,
                         mo_ta = ?,
                         dia_chi_lay_hang = ?
                     WHERE id = ? AND chu_shop_id = ?",
                    [$tenShop, $moTa, $diaChi, $shopId, $u['id']]
                );
            }

            if ($logoMoi !== null) {
                $logoCu = $shop['logo'] ?? '';

                if ($logoCu !== '' && basename($logoCu) === $logoCu) {
                    $duongDanCu = $thuMucLogo . $logoCu;

                    if (is_file($duongDanCu)) {
                        @unlink($duongDanCu);
                    }
                }
            }

            flash_set('success', 'Đã cập nhật hồ sơ shop thành công.');

        } catch (Throwable $e) {
            if ($logoMoi !== null) {
                @unlink($thuMucLogo . $logoMoi);
            }

            flash_set('error', 'Không thể cập nhật hồ sơ: ' . $e->getMessage());
        }

        di('/nguoi_ban/ho_so_shop.php');
    }

    // Bật hoặc tắt chế độ tạm nghỉ.
    if ($hanhDong === 'doi_tam_nghi') {
        $tamNghi = (int)p('tam_nghi');

        if (!in_array($tamNghi, [0, 1], true)) {
            flash_set('error', 'Trạng thái tạm nghỉ không hợp lệ.');
            di('/nguoi_ban/ho_so_shop.php');
        }

        q(
            "UPDATE shop
             SET tam_nghi = ?
             WHERE id = ? AND chu_shop_id = ?",
            [$tamNghi, $shopId, $u['id']]
        );

        flash_set(
            'success',
            $tamNghi
                ? 'Shop đã chuyển sang chế độ tạm nghỉ.'
                : 'Shop đã hoạt động trở lại.'
        );

        di('/nguoi_ban/ho_so_shop.php');
    }

    flash_set('error', 'Thao tác không hợp lệ.');
    di('/nguoi_ban/ho_so_shop.php');
}

// Lấy thông tin mới nhất.
$shop = q(
    "SELECT *
     FROM shop
     WHERE id = ? AND chu_shop_id = ?
     LIMIT 1",
    [$shopId, $u['id']]
)->fetch();
