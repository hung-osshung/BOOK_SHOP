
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

$id = (int)g('id', p('id'));

if ($id <= 0) {
    exit('ID sản phẩm không hợp lệ.');
}

$sp = q(
    "SELECT *
     FROM san_pham
     WHERE id = ? AND shop_id = ?",
    [$id, $shop['id']]
)->fetch();

if (!$sp) {
    exit('Không tìm thấy sản phẩm hoặc bạn không có quyền chỉnh sửa.');
}

$loi = '';

function sua_sp_upload(
    $file,
    $thu_muc,
    array $mime_hop_le,
    int $dung_luong_toi_da
) {
    if (
        !isset($file) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Có lỗi khi tải tệp lên.');
    }

    if ($file['size'] <= 0 || $file['size'] > $dung_luong_toi_da) {
        throw new Exception('Dung lượng tệp không hợp lệ.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new Exception('Tệp tải lên không hợp lệ.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $ext = $mime_hop_le[$mime] ?? null;

    // EPUB thường được nhận diện là ZIP.
    if (
        !$ext &&
        strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) === 'epub'
    ) {
        $handle = fopen($file['tmp_name'], 'rb');
        $signature = $handle ? fread($handle, 4) : '';
        if ($handle) fclose($handle);

        if (str_starts_with($signature, "PK")) {
            $ext = 'epub';
        }
    }

    if (!$ext) {
        throw new Exception('Định dạng tệp không được hỗ trợ.');
    }

    $duong_dan = dirname(__DIR__, 2) . '/' . trim($thu_muc, '/');

    if (!is_dir($duong_dan) || !is_writable($duong_dan)) {
        throw new Exception('Thư mục lưu tệp không tồn tại hoặc không có quyền ghi: ' . $thu_muc);
    }

    $ten_moi = bin2hex(random_bytes(16)) . '.' . $ext;
    $duong_dan_day_du = $duong_dan . '/' . $ten_moi;

    if (!move_uploaded_file($file['tmp_name'], $duong_dan_day_du)) {
        throw new Exception('Không thể lưu tệp tải lên.');
    }

    return trim($thu_muc, '/') . '/' . $ten_moi;
}

function sua_sp_xoa_file_cu($duong_dan) {
    $duong_dan = trim((string)$duong_dan);

    if ($duong_dan === '') {
        return;
    }

    $root = dirname(__DIR__, 2);
    $duong_dan = ltrim(str_replace('\\', '/', $duong_dan), '/');

    if (
        str_starts_with($duong_dan, 'storage/tai_lieu/') ||
        str_starts_with($duong_dan, 'storage/ban_quyen/') ||
        str_starts_with($duong_dan, 'uploads/san_pham/')
    ) {
        $file = $root . '/' . $duong_dan;

        if (is_file($file)) {
            @unlink($file);
        }
    }
}

if (la_post()) {
    $file_moi = [];

    try {
        $ten = p('ten');
        $tac_gia = p('tac_gia');
        $nha_xuat_ban = p('nha_xuat_ban');
        $nam_xuat_ban = p('nam_xuat_ban');
        $isbn = p('isbn');
        $danh_muc_id = (int)p('danh_muc_id');
        $mo_ta = p('mo_ta');

        if ($ten === '' || $danh_muc_id <= 0) {
            throw new Exception('Vui lòng nhập tên sản phẩm và chọn danh mục.');
        }

        $danh_muc = q(
            "SELECT id FROM danh_muc WHERE id = ? AND hien_thi = 1",
            [$danh_muc_id]
        )->fetch();

        if (!$danh_muc) {
            throw new Exception('Danh mục không hợp lệ.');
        }

        if (
            $nam_xuat_ban !== '' &&
            (!ctype_digit($nam_xuat_ban) || (int)$nam_xuat_ban < 1000 || (int)$nam_xuat_ban > 2100)
        ) {
            throw new Exception('Năm xuất bản không hợp lệ.');
        }

        $pdo->beginTransaction();

        q(
            "UPDATE san_pham
             SET ten = ?,
                 tac_gia = ?,
                 nha_xuat_ban = ?,
                 nam_xuat_ban = ?,
                 isbn = ?,
                 danh_muc_id = ?,
                 mo_ta = ?
             WHERE id = ? AND shop_id = ?",
            [
                $ten,
                $tac_gia !== '' ? $tac_gia : null,
                $nha_xuat_ban !== '' ? $nha_xuat_ban : null,
                $nam_xuat_ban !== '' ? (int)$nam_xuat_ban : null,
                $isbn !== '' ? $isbn : null,
                $danh_muc_id,
                $mo_ta,
                $id,
                $shop['id']
            ]
        );

        $cac_phien_ban = q(
            "SELECT * FROM phien_ban
             WHERE san_pham_id = ?
             ORDER BY id ASC",
            [$id]
        )->fetchAll();

        // Cập nhật phiên bản hiện có.
        foreach ($cac_phien_ban as $pv) {
            $pv_id = (int)$pv['id'];

            $gia = (int)($_POST['gia'][$pv_id] ?? $pv['gia']);
            $hien_thi = isset($_POST['hien_thi'][$pv_id]) ? 1 : 0;

            if ($gia <= 0) {
                throw new Exception('Giá phiên bản phải lớn hơn 0.');
            }

            if ($pv['dinh_dang'] === 'ban_in') {
                $ton_kho = (int)($_POST['ton_kho'][$pv_id] ?? $pv['ton_kho']);
                $tinh_trang = $_POST['tinh_trang'][$pv_id] ?? $pv['tinh_trang'];

                if ($ton_kho < 0) {
                    throw new Exception('Tồn kho không được âm.');
                }

                if (!in_array($tinh_trang, ['moi', 'cu'], true)) {
                    throw new Exception('Tình trạng sách không hợp lệ.');
                }

                q(
                    "UPDATE phien_ban
                     SET gia = ?, ton_kho = ?, tinh_trang = ?, hien_thi = ?
                     WHERE id = ? AND san_pham_id = ?",
                    [$gia, $ton_kho, $tinh_trang, $hien_thi, $pv_id, $id]
                );
            } else {
                q(
                    "UPDATE phien_ban
                     SET gia = ?, hien_thi = ?
                     WHERE id = ? AND san_pham_id = ?",
                    [$gia, $hien_thi, $pv_id, $id]
                );

                $file_goc_moi = null;
                $minh_chung_moi = null;

                if (
                    isset($_FILES['file_goc'][$pv_id]) &&
                    $_FILES['file_goc'][$pv_id]['error'] !== UPLOAD_ERR_NO_FILE
                ) {
                    $file_goc_moi = sua_sp_upload(
                        $_FILES['file_goc'][$pv_id],
                        'storage/tai_lieu',
                        [
                            'application/pdf' => 'pdf',
                            'application/epub+zip' => 'epub',
                            'application/zip' => 'epub'
                        ],
                        30 * 1024 * 1024
                    );
                    $file_moi[] = $file_goc_moi;
                }

                if (
                    isset($_FILES['minh_chung'][$pv_id]) &&
                    $_FILES['minh_chung'][$pv_id]['error'] !== UPLOAD_ERR_NO_FILE
                ) {
                    $minh_chung_moi = sua_sp_upload(
                        $_FILES['minh_chung'][$pv_id],
                        'storage/ban_quyen',
                        [
                            'application/pdf' => 'pdf',
                            'image/jpeg' => 'jpg',
                            'image/png' => 'png'
                        ],
                        10 * 1024 * 1024
                    );
                    $file_moi[] = $minh_chung_moi;
                }

                if ($file_goc_moi !== null || $minh_chung_moi !== null) {
                    $file_cu = q(
                        "SELECT * FROM tai_lieu_file WHERE phien_ban_id = ?",
                        [$pv_id]
                    )->fetch();

                    if (!$file_cu) {
                        throw new Exception('Không tìm thấy thông tin tệp tài liệu.');
                    }

                    q(
                        "UPDATE tai_lieu_file
                         SET file_goc = ?,
                             minh_chung_ban_quyen = ?
                         WHERE phien_ban_id = ?",
                        [
                            $file_goc_moi ?? $file_cu['file_goc'],
                            $minh_chung_moi ?? $file_cu['minh_chung_ban_quyen'],
                            $pv_id
                        ]
                    );

                    if ($file_goc_moi !== null) {
                        sua_sp_xoa_file_cu($file_cu['file_goc']);
                    }

                    if ($minh_chung_moi !== null) {
                        sua_sp_xoa_file_cu($file_cu['minh_chung_ban_quyen']);
                    }
                }
            }
        }

        // Thêm phiên bản mới.
        $them_dinh_dang = p('them_dinh_dang');
        $them_tinh_trang = p('them_tinh_trang');
        $them_gia = (int)p('them_gia');
        $them_ton_kho = (int)p('them_ton_kho');

        if ($them_dinh_dang !== '') {
            if (!in_array($them_dinh_dang, ['ban_in', 'dien_tu'], true)) {
                throw new Exception('Loại phiên bản mới không hợp lệ.');
            }

            if ($them_gia <= 0) {
                throw new Exception('Giá phiên bản mới phải lớn hơn 0.');
            }

            if ($them_dinh_dang === 'ban_in') {
                if (!in_array($them_tinh_trang, ['moi', 'cu'], true)) {
                    throw new Exception('Vui lòng chọn tình trạng sách.');
                }

                if ($them_ton_kho < 0) {
                    throw new Exception('Tồn kho không được âm.');
                }

                $ton = $them_ton_kho;
            } else {
                $them_tinh_trang = 'moi';
                $ton = null;
            }

            $da_ton_tai = q(
                "SELECT id FROM phien_ban
                 WHERE san_pham_id = ?
                   AND dinh_dang = ?
                   AND tinh_trang = ?",
                [$id, $them_dinh_dang, $them_tinh_trang]
            )->fetch();

            if ($da_ton_tai) {
                throw new Exception('Phiên bản này đã tồn tại. Hãy chỉnh sửa phiên bản hiện có.');
            }

            if ($them_dinh_dang === 'dien_tu') {
                if (
                    empty($_FILES['them_file_goc']) ||
                    $_FILES['them_file_goc']['error'] !== UPLOAD_ERR_OK
                ) {
                    throw new Exception('Vui lòng tải file tài liệu điện tử.');
                }

                if (
                    empty($_FILES['them_minh_chung']) ||
                    $_FILES['them_minh_chung']['error'] !== UPLOAD_ERR_OK
                ) {
                    throw new Exception('Vui lòng tải minh chứng bản quyền.');
                }

                $file_goc = sua_sp_upload(
                    $_FILES['them_file_goc'],
                    'storage/tai_lieu',
                    [
                        'application/pdf' => 'pdf',
                        'application/epub+zip' => 'epub',
                        'application/zip' => 'epub'
                    ],
                    30 * 1024 * 1024
                );
                $file_moi[] = $file_goc;

                $minh_chung = sua_sp_upload(
                    $_FILES['them_minh_chung'],
                    'storage/ban_quyen',
                    [
                        'application/pdf' => 'pdf',
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png'
                    ],
                    10 * 1024 * 1024
                );
                $file_moi[] = $minh_chung;
            }

            q(
                "INSERT INTO phien_ban
                 (san_pham_id, dinh_dang, tinh_trang, gia, ton_kho, hien_thi)
                 VALUES (?, ?, ?, ?, ?, 1)",
                [$id, $them_dinh_dang, $them_tinh_trang, $them_gia, $ton]
            );

            $pv_moi = (int)$pdo->lastInsertId();

            if ($them_dinh_dang === 'dien_tu') {
                q(
                    "INSERT INTO tai_lieu_file
                     (phien_ban_id, file_goc, minh_chung_ban_quyen)
                     VALUES (?, ?, ?)",
                    [$pv_moi, $file_goc, $minh_chung]
                );
            }
        }

        $pdo->commit();

        $_SESSION['flash']['sua_sp_ok'] = 'Đã cập nhật sản phẩm thành công.';
        di('/nguoi_ban/sua_san_pham.php?id=' . $id);

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        foreach ($file_moi as $path) {
            sua_sp_xoa_file_cu($path);
        }

        $loi = $e->getMessage();
    }
}

$sp = q(
    "SELECT * FROM san_pham WHERE id = ? AND shop_id = ?",
    [$id, $shop['id']]
)->fetch();

$dms = q(
    "SELECT id, ten FROM danh_muc WHERE hien_thi = 1 ORDER BY ten"
)->fetchAll();

$phien_ban = q(
    "SELECT pv.*, tf.file_goc, tf.file_doc_thu,
            tf.minh_chung_ban_quyen
     FROM phien_ban pv
     LEFT JOIN tai_lieu_file tf ON tf.phien_ban_id = pv.id
     WHERE pv.san_pham_id = ?
     ORDER BY pv.id ASC",
    [$id]
)->fetchAll();

$thong_bao = $_SESSION['flash']['sua_sp_ok'] ?? '';
unset($_SESSION['flash']['sua_sp_ok']);
