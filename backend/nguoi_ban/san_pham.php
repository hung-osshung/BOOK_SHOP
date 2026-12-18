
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

$loi = '';
$thong_bao = flash_get('san_pham_msg');

$root = dirname(__DIR__, 2);
$thu_muc_tai_lieu = $root . '/storage/tai_lieu/';
$thu_muc_ban_quyen = $root . '/storage/ban_quyen/';
$thu_muc_anh = $root . '/uploads/san_pham/';

/**
 * Lưu file tài liệu hoặc minh chứng bản quyền.
 * Trả về đường dẫn tương đối được lưu trong database.
 */
function sp_luu_file($file, $loai)
{
    global $thu_muc_tai_lieu, $thu_muc_ban_quyen;

    if (!$file || !isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Vui lòng chọn đầy đủ file cần tải lên.');
    }

    if ($loai === 'tai_lieu') {
        $thu_muc = $thu_muc_tai_lieu;
        $gioi_han = 30 * 1024 * 1024;
        $duoi_cho_phep = ['pdf', 'epub'];
    } else {
        $thu_muc = $thu_muc_ban_quyen;
        $gioi_han = 10 * 1024 * 1024;
        $duoi_cho_phep = ['pdf', 'jpg', 'jpeg', 'png'];
    }

    if ($file['size'] <= 0 || $file['size'] > $gioi_han) {
        throw new RuntimeException('Dung lượng file không hợp lệ.');
    }

    $duoi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($duoi, $duoi_cho_phep, true)) {
        throw new RuntimeException('Định dạng file không được hỗ trợ.');
    }

    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = finfo_file($finfo, $file['tmp_name']) ?: '';
            finfo_close($finfo);
        }
    }

    if ($loai === 'tai_lieu') {
        if ($duoi === 'pdf' && $mime !== 'application/pdf') {
            throw new RuntimeException('File PDF không hợp lệ.');
        }

        if ($duoi === 'epub') {
            $mo_dau = file_get_contents($file['tmp_name'], false, null, 0, 4);
            if ($mo_dau !== 'PK' . chr(3) . chr(4)) {
                throw new RuntimeException('File EPUB không hợp lệ.');
            }
        }
    } else {
        $mime_hop_le = [
            'pdf' => ['application/pdf'],
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png' => ['image/png']
        ];

        if (!in_array($mime, $mime_hop_le[$duoi] ?? [], true)) {
            throw new RuntimeException('File minh chứng không đúng định dạng.');
        }
    }

    if (!is_dir($thu_muc) || !is_writable($thu_muc)) {
        throw new RuntimeException('Thư mục lưu file không tồn tại hoặc không có quyền ghi.');
    }

    $ten_moi = bin2hex(random_bytes(16)) . '.' . $duoi;

    if (!move_uploaded_file($file['tmp_name'], $thu_muc . $ten_moi)) {
        throw new RuntimeException('Không thể lưu file tải lên.');
    }

    return ($loai === 'tai_lieu' ? 'storage/tai_lieu/' : 'storage/ban_quyen/') . $ten_moi;
}

/**
 * Lưu ảnh bìa sản phẩm.
 */
function sp_luu_anh($file)
{
    global $thu_muc_anh;

    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ảnh bìa không hợp lệ hoặc vượt quá 2MB.');
    }

    $info = getimagesize($file['tmp_name']);
    $mime = $info['mime'] ?? '';

    $duoi = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ][$mime] ?? null;

    if (!$duoi) {
        throw new RuntimeException('Ảnh bìa chỉ hỗ trợ JPG hoặc PNG.');
    }

    if (!is_dir($thu_muc_anh) || !is_writable($thu_muc_anh)) {
        throw new RuntimeException('Thư mục uploads/san_pham chưa tồn tại hoặc không có quyền ghi.');
    }

    $ten = bin2hex(random_bytes(16)) . '.' . $duoi;

    if (!move_uploaded_file($file['tmp_name'], $thu_muc_anh . $ten)) {
        throw new RuntimeException('Không thể lưu ảnh bìa.');
    }

    return $ten;
}

/* =====================================================
   XỬ LÝ POST: XÓA / ẨN / HIỂN THỊ / KHÔI PHỤC / THÊM
===================================================== */

if (la_post()) {
    $hanh_dong = p('hanh_dong');

    /*
     * Các thao tác trên sản phẩm đã tồn tại.
     * Không xóa vật lý để giữ lịch sử đơn hàng.
     */
    if (in_array($hanh_dong, ['an', 'hien', 'xoa', 'khoi_phuc'], true)) {
        $id = (int)p('san_pham_id');

        if ($id <= 0) {
            flash_set('san_pham_msg', 'Sản phẩm không hợp lệ.');
            di('/nguoi_ban/san_pham.php');
        }

        try {
            $pdo->beginTransaction();

            $sp = q(
                "SELECT id, trang_thai, nguoi_duyet_id
                 FROM san_pham
                 WHERE id = ? AND shop_id = ?
                 FOR UPDATE",
                [$id, $shop['id']]
            )->fetch();

            if (!$sp) {
                throw new RuntimeException('Không tìm thấy sản phẩm trong shop của bạn.');
            }

            $trang_thai_moi = null;
            $noi_dung = '';

            switch ($hanh_dong) {
                case 'an':
                    if ($sp['trang_thai'] !== 'dang_ban') {
                        throw new RuntimeException('Chỉ có thể ẩn sản phẩm đang bán.');
                    }
                    $trang_thai_moi = 'an';
                    $noi_dung = 'Đã ẩn sản phẩm.';
                    break;

                case 'hien':
                    if ($sp['trang_thai'] !== 'an') {
                        throw new RuntimeException('Sản phẩm không ở trạng thái đã ẩn.');
                    }
                    $trang_thai_moi = 'dang_ban';
                    $noi_dung = 'Đã hiển thị lại sản phẩm.';
                    break;

                case 'xoa':
                    if ($sp['trang_thai'] === 'da_xoa') {
                        throw new RuntimeException('Sản phẩm đã được xóa trước đó.');
                    }

                    // Không cho xóa khi còn đơn chưa xử lý xong (tránh bỏ rơi đơn của người mua).
                    $don_dang_xu_ly = (int)q(
                        "SELECT COUNT(DISTINCT d.id)
                         FROM don_hang d
                         JOIN don_hang_ct ct ON ct.don_hang_id = d.id
                         JOIN phien_ban pb ON pb.id = ct.phien_ban_id
                         WHERE pb.san_pham_id = ?
                           AND d.trang_thai IN ('cho_xac_nhan','dang_dong_goi','dang_giao','da_giao')",
                        [$id]
                    )->fetchColumn();

                    if ($don_dang_xu_ly > 0) {
                        throw new RuntimeException(
                            'Không thể xóa: còn ' . $don_dang_xu_ly . ' đơn hàng đang xử lý chứa sản phẩm này. '
                            . 'Hãy xử lý xong đơn hoặc chọn "Ẩn" để ngừng bán.'
                        );
                    }
                    $trang_thai_moi = 'da_xoa';
                    $noi_dung = 'Đã chuyển sản phẩm vào mục Đã xóa.';
                    break;

                case 'khoi_phuc':
                    if ($sp['trang_thai'] !== 'da_xoa') {
                        throw new RuntimeException('Chỉ có thể khôi phục sản phẩm đã xóa.');
                    }
                    if (empty($sp['nguoi_duyet_id'])) {
                        // Chưa từng được admin duyệt -> phải quay lại hàng chờ duyệt, không được tự bán.
                        $trang_thai_moi = 'cho_duyet';
                        $noi_dung = 'Đã khôi phục sản phẩm. Sản phẩm đang chờ quản trị viên duyệt.';
                    } else {
                        // Đã từng được duyệt -> về trạng thái ẩn để người bán chủ động bật bán lại.
                        $trang_thai_moi = 'an';
                        $noi_dung = 'Đã khôi phục sản phẩm. Sản phẩm đang ở trạng thái ẩn.';
                    }
                    break;
            }

            q(
                'UPDATE san_pham SET trang_thai = ? WHERE id = ? AND shop_id = ?',
                [$trang_thai_moi, $id, $shop['id']]
            );

            $pdo->commit();

            flash_set('san_pham_msg', $noi_dung);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash_set('san_pham_msg', $e->getMessage());
        }

        di('/nguoi_ban/san_pham.php');
    }

    /*
     * THÊM SẢN PHẨM
     */
    if ($hanh_dong === '' || $hanh_dong === 'tao') {
        $ten = p('ten');
        $tac_gia = p('tg');
        $nha_xuat_ban = p('nha_xuat_ban');
        $nam_xuat_ban = p('nam_xuat_ban');
        $isbn = p('isbn');
        $mo_ta = p('mt');

        $dm = (int)p('dm');
        $gia = (int)p('gia');
        $loai_sp = p('loai_sp');

        $tinh_trang = p('tinh_trang');
        $so_luong = p('sl');
        $can_nang = p('can_nang');
        $nguong = p('nguong');

        $file_moi = [];
        $anh_moi = null;

        try {
            if ($ten === '' || $dm <= 0 || $gia <= 0) {
                throw new RuntimeException('Vui lòng nhập tên, danh mục và giá hợp lệ.');
            }

            if (!in_array($loai_sp, ['ban_in', 'dien_tu'], true)) {
                throw new RuntimeException('Loại sản phẩm không hợp lệ.');
            }

            $danh_muc = q(
                'SELECT id FROM danh_muc WHERE id = ? AND hien_thi = 1',
                [$dm]
            )->fetch();

            if (!$danh_muc) {
                throw new RuntimeException('Danh mục không tồn tại hoặc đang bị ẩn.');
            }

            if ($gia > 100000000) {
                throw new RuntimeException('Giá bán quá lớn.');
            }

            if ($nam_xuat_ban !== '' && (!ctype_digit($nam_xuat_ban) || (int)$nam_xuat_ban < 1000 || (int)$nam_xuat_ban > (int)date('Y') + 1)) {
                throw new RuntimeException('Năm xuất bản không hợp lệ.');
            }

            if ($isbn !== '') {
                $isbn_sach = str_replace(['-', ' '], '', $isbn);
                if (!preg_match('/^(\d{9}[\dXx]|\d{13})$/', $isbn_sach)) {
                    throw new RuntimeException('ISBN phải gồm 10 hoặc 13 ký tự.');
                }
                $isbn = $isbn_sach;
            }

            if ($loai_sp === 'ban_in') {
                if (!in_array($tinh_trang, ['moi', 'cu'], true)) {
                    throw new RuntimeException('Vui lòng chọn tình trạng sách.');
                }

                if ($so_luong === '' || !ctype_digit($so_luong) || (int)$so_luong > 1000000) {
                    throw new RuntimeException('Số lượng tồn kho không hợp lệ.');
                }

                if ($can_nang === '' || !ctype_digit($can_nang) || (int)$can_nang <= 0 || (int)$can_nang > 50000) {
                    throw new RuntimeException('Vui lòng nhập cân nặng (gram) hợp lệ để tính phí vận chuyển.');
                }

                if ($nguong === '') {
                    $nguong = '5';
                }
                if (!ctype_digit($nguong) || (int)$nguong > 1000000) {
                    throw new RuntimeException('Ngưỡng cảnh báo tồn kho không hợp lệ.');
                }
            }

            // Chống tạo trùng: cùng tên + cùng tình trạng trong shop (chưa xóa).
            $trung = q(
                "SELECT id FROM san_pham
                 WHERE shop_id = ? AND ten = ? AND trang_thai <> 'da_xoa' LIMIT 1",
                [$shop['id'], $ten]
            )->fetch();
            if ($trung) {
                throw new RuntimeException('Shop đã có sản phẩm cùng tên. Hãy vào mục Sửa để thêm phiên bản mới.');
            }

            $pdo->beginTransaction();

            q(
                "INSERT INTO san_pham
                    (shop_id, danh_muc_id, ten, tac_gia, nha_xuat_ban,
                     nam_xuat_ban, isbn, mo_ta)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $shop['id'],
                    $dm,
                    $ten,
                    $tac_gia ?: null,
                    $nha_xuat_ban ?: null,
                    $nam_xuat_ban !== '' ? (int)$nam_xuat_ban : null,
                    $isbn ?: null,
                    $mo_ta ?: null
                ]
            );

            $san_pham_id = (int)$pdo->lastInsertId();

            if ($loai_sp === 'ban_in') {
                q(
                    "INSERT INTO phien_ban
                        (san_pham_id, dinh_dang, tinh_trang, gia, ton_kho,
                         nguong_canh_bao, can_nang_gram, hien_thi)
                     VALUES (?, 'ban_in', ?, ?, ?, ?, ?, 1)",
                    [$san_pham_id, $tinh_trang, $gia, (int)$so_luong, (int)$nguong, (int)$can_nang]
                );

                $phien_ban_moi = (int)$pdo->lastInsertId();

                if ((int)$so_luong > 0) {
                    q(
                        'INSERT INTO lich_su_ton_kho (phien_ban_id, so_luong_thay_doi, ly_do) VALUES (?, ?, ?)',
                        [$phien_ban_moi, (int)$so_luong, 'Nhập kho khi tạo sản phẩm']
                    );
                }
            } else {
                $file_goc = sp_luu_file($_FILES['file_goc'] ?? null, 'tai_lieu');
                $file_moi[] = $root . '/' . $file_goc;

                $minh_chung = sp_luu_file($_FILES['minh_chung_ban_quyen'] ?? null, 'ban_quyen');
                $file_moi[] = $root . '/' . $minh_chung;

                q(
                    "INSERT INTO phien_ban
                        (san_pham_id, dinh_dang, tinh_trang, gia, ton_kho, hien_thi)
                     VALUES (?, 'dien_tu', 'moi', ?, NULL, 1)",
                    [$san_pham_id, $gia]
                );

                $phien_ban_id = (int)$pdo->lastInsertId();

                q(
                    "INSERT INTO tai_lieu_file
                        (phien_ban_id, file_goc, minh_chung_ban_quyen)
                     VALUES (?, ?, ?)",
                    [$phien_ban_id, $file_goc, $minh_chung]
                );
            }

            // Ảnh bìa dùng chung cho cả sách in và tài liệu điện tử.
            $anh_moi = sp_luu_anh($_FILES['anh'] ?? null);
            if ($anh_moi) {
                q(
                    'INSERT INTO san_pham_anh (san_pham_id, duong_dan) VALUES (?, ?)',
                    [$san_pham_id, $anh_moi]
                );
            }

            $pdo->commit();

            flash_set('san_pham_msg', 'Đã thêm sản phẩm. Sản phẩm đang chờ duyệt.');
            di('/nguoi_ban/san_pham.php');

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            foreach ($file_moi as $path) {
                if (is_file($path)) {
                    @unlink($path);
                }
            }

            if ($anh_moi && is_file($thu_muc_anh . $anh_moi)) {
                @unlink($thu_muc_anh . $anh_moi);
            }

            $loi = $e->getMessage();
        }
    }
}

/* =====================================================
   DANH MỤC
===================================================== */

$dms = q(
    'SELECT id, ten FROM danh_muc WHERE hien_thi = 1 ORDER BY ten ASC'
)->fetchAll();

/* =====================================================
   TÌM KIẾM VÀ LỌC SẢN PHẨM
===================================================== */

$tu_khoa = g('tu_khoa');
$trang_thai = g('trang_thai');
$loai = g('loai');

$cac_trang_thai = [
    'cho_duyet',
    'dang_ban',
    'tu_choi',
    'an',
    'da_xoa'
];

if (!in_array($trang_thai, $cac_trang_thai, true)) {
    $trang_thai = '';
}

if (!in_array($loai, ['ban_in', 'dien_tu'], true)) {
    $loai = '';
}

$sql = "
    SELECT
        sp.id,
        sp.ten,
        sp.trang_thai,
        sp.ly_do_tu_choi,
        sp.ngay_tao,
        dm.ten AS ten_danh_muc,

        (
            SELECT COALESCE(SUM(ct.so_luong), 0)
            FROM don_hang_ct ct
            JOIN don_hang d ON d.id = ct.don_hang_id
            JOIN phien_ban pv ON pv.id = ct.phien_ban_id
            WHERE pv.san_pham_id = sp.id
              AND d.trang_thai = 'hoan_thanh'
        ) AS da_ban,

        (
            SELECT COUNT(*)
            FROM phien_ban pv
            WHERE pv.san_pham_id = sp.id
              AND pv.dinh_dang = 'ban_in'
              AND pv.hien_thi = 1
              AND pv.ton_kho <= pv.nguong_canh_bao
        ) AS so_pb_sap_het,

        (
            SELECT GROUP_CONCAT(DISTINCT pv.dinh_dang SEPARATOR ', ')
            FROM phien_ban pv
            WHERE pv.san_pham_id = sp.id
        ) AS cac_loai,

        (
            SELECT MIN(pv.gia)
            FROM phien_ban pv
            WHERE pv.san_pham_id = sp.id
              AND pv.hien_thi = 1
        ) AS gia_thap_nhat,

        (
            SELECT COALESCE(SUM(pv.ton_kho), 0)
            FROM phien_ban pv
            WHERE pv.san_pham_id = sp.id
              AND pv.dinh_dang = 'ban_in'
              AND pv.hien_thi = 1
        ) AS ton_kho

    FROM san_pham sp
    LEFT JOIN danh_muc dm ON dm.id = sp.danh_muc_id
    WHERE sp.shop_id = ?
";

$params = [$shop['id']];

if ($tu_khoa !== '') {
    $sql .= ' AND sp.ten LIKE ?';
    $params[] = '%' . $tu_khoa . '%';
}

if ($trang_thai !== '') {
    $sql .= ' AND sp.trang_thai = ?';
    $params[] = $trang_thai;
}

if ($loai !== '') {
    $sql .= "
        AND EXISTS (
            SELECT 1
            FROM phien_ban pv
            WHERE pv.san_pham_id = sp.id
              AND pv.dinh_dang = ?
        )
    ";
    $params[] = $loai;
}

$sql .= ' ORDER BY sp.id DESC';

$ds = q($sql, $params)->fetchAll();
