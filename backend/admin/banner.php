
<?php
require_once __DIR__ . '/../core/app.php';

yeu_cau_vai_tro(['admin']);

$thu_muc = dirname(__DIR__, 2) . '/uploads/banner/';
$url_anh = ROOT . '/uploads/banner/';

if (!is_dir($thu_muc)) {
    mkdir($thu_muc, 0755, true);
}

// Xử lý thêm, sửa, xóa, bật/tắt
if (la_post()) {
    $action = p('action');
    $id = (int)p('id');

    if ($action === 'delete') {
        $banner = q("SELECT hinh_anh FROM banner WHERE id = ?", [$id])->fetch();

        if ($banner) {
            q("DELETE FROM banner WHERE id = ?", [$id]);

            $file = $thu_muc . basename($banner['hinh_anh']);
            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    elseif ($action === 'toggle') {
        q(
            "UPDATE banner SET hien_thi = 1 - hien_thi WHERE id = ?",
            [$id]
        );
    }

    elseif ($action === 'save') {
        $tieu_de = p('tieu_de');
        $lien_ket = p('lien_ket');
        $bat_dau = p('bat_dau');
        $ket_thuc = p('ket_thuc');

        if ($tieu_de === '' || $bat_dau === '' || $ket_thuc === '') {
            exit('Vui lòng nhập đầy đủ thông tin.');
        }

        $start = strtotime($bat_dau);
        $end = strtotime($ket_thuc);

        if (!$start || !$end || $end <= $start) {
            exit('Thời gian kết thúc phải sau thời gian bắt đầu.');
        }

        $bat_dau = date('Y-m-d H:i:s', $start);
        $ket_thuc = date('Y-m-d H:i:s', $end);

        $cu = $id
            ? q("SELECT * FROM banner WHERE id = ?", [$id])->fetch()
            : null;

        if ($id && !$cu) {
            exit('Banner không tồn tại.');
        }

        $hinh_anh = $cu['hinh_anh'] ?? '';

        // Kiểm tra và tải ảnh
        if (!empty($_FILES['hinh_anh']['name'])) {
            $file = $_FILES['hinh_anh'];

            if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 3 * 1024 * 1024) {
                exit('Ảnh không hợp lệ hoặc vượt quá 3 MB.');
            }

            $info = @getimagesize($file['tmp_name']);
            $mime = $info['mime'] ?? '';

            $duoi = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($duoi[$mime])) {
                exit('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
            }

            $ten_file = bin2hex(random_bytes(16)) . '.' . $duoi[$mime];

            if (!move_uploaded_file($file['tmp_name'], $thu_muc . $ten_file)) {
                exit('Không thể tải ảnh lên.');
            }

            $hinh_anh = $ten_file;
        }

        if ($hinh_anh === '') {
            exit('Vui lòng chọn hình ảnh banner.');
        }

        if ($id) {
            q(
                "UPDATE banner
                 SET tieu_de = ?, hinh_anh = ?, lien_ket = ?,
                     bat_dau = ?, ket_thuc = ?
                 WHERE id = ?",
                [$tieu_de, $hinh_anh, $lien_ket ?: null,
                 $bat_dau, $ket_thuc, $id]
            );

            if (!empty($_FILES['hinh_anh']['name']) && !empty($cu['hinh_anh'])) {
                $old = $thu_muc . basename($cu['hinh_anh']);
                if (is_file($old)) {
                    unlink($old);
                }
            }
        } else {
            q(
                "INSERT INTO banner
                 (tieu_de, hinh_anh, lien_ket, bat_dau, ket_thuc)
                 VALUES (?, ?, ?, ?, ?)",
                [$tieu_de, $hinh_anh, $lien_ket ?: null,
                 $bat_dau, $ket_thuc]
            );
        }
    }

    di('/admin/banner.php');
}

// Lấy banner cần sửa
$edit_id = (int)($_GET['sua'] ?? 0);
$banner_sua = $edit_id
    ? q("SELECT * FROM banner WHERE id = ?", [$edit_id])->fetch()
    : null;

// Danh sách banner
$ds = q("SELECT * FROM banner ORDER BY id DESC")->fetchAll();
