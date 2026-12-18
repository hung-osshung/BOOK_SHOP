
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

if ($sp['trang_thai'] === 'da_xoa') {
    exit('Sản phẩm đã bị xóa. Hãy khôi phục trước khi chỉnh sửa.');
}

$loi = '';

/**
 * PHP gom $_FILES theo dạng $_FILES['ten']['error'][id] khi input đặt tên ten[id].
 * Hàm này tách lại thành một file đơn để dùng với sua_sp_upload().
 */
function sua_sp_file_theo_id($ten, $id)
{
    if (!isset($_FILES[$ten]['error'][$id])) {
        return null;
    }

    return [
        'name' => $_FILES[$ten]['name'][$id] ?? '',
        'type' => $_FILES[$ten]['type'][$id] ?? '',
        'tmp_name' => $_FILES[$ten]['tmp_name'][$id] ?? '',
        'error' => $_FILES[$ten]['error'][$id],
        'size' => $_FILES[$ten]['size'][$id] ?? 0,
    ];
}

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
    $can_duyet_lai = false; // thay đổi nội dung/bản quyền -> phải được admin duyệt lại
    $anh_cu_xoa = null;
    $file_cu_xoa = [];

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

        // Khóa dòng sản phẩm để tránh sửa chồng lên thao tác khác.
        $sp_hien_tai = q(
            "SELECT * FROM san_pham WHERE id = ? AND shop_id = ? FOR UPDATE",
            [$id, $shop['id']]
        )->fetch();

        if (!$sp_hien_tai || $sp_hien_tai['trang_thai'] === 'da_xoa') {
            throw new Exception('Sản phẩm không còn khả dụng để chỉnh sửa.');
        }

        if (
            $ten !== (string)$sp_hien_tai['ten'] ||
            $mo_ta !== (string)($sp_hien_tai['mo_ta'] ?? '') ||
            $isbn !== (string)($sp_hien_tai['isbn'] ?? '')
        ) {
            $can_duyet_lai = true;
        }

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
             ORDER BY id ASC
             FOR UPDATE",
            [$id]
        )->fetchAll();

        $co_phien_ban_hien = false;

        // Cập nhật phiên bản hiện có.
        foreach ($cac_phien_ban as $pv) {
            $pv_id = (int)$pv['id'];

            $gia = (int)($_POST['gia'][$pv_id] ?? $pv['gia']);
            $hien_thi = isset($_POST['hien_thi'][$pv_id]) ? 1 : 0;

            if ($gia <= 0 || $gia > 100000000) {
                throw new Exception('Giá phiên bản phải lớn hơn 0 và không quá 100.000.000đ.');
            }

            if ($hien_thi === 1) {
                $co_phien_ban_hien = true;
            }

            // Giá khuyến mãi phải thấp hơn giá gốc mới; nếu không thì hủy khuyến mãi.
            $xoa_km = ($pv['gia_khuyen_mai'] !== null && (int)$pv['gia_khuyen_mai'] >= $gia);
            $km_sql = $xoa_km ? ', gia_khuyen_mai = NULL, km_tu = NULL, km_den = NULL' : '';

            if ($pv['dinh_dang'] === 'ban_in') {
                $ton_kho = (int)($_POST['ton_kho'][$pv_id] ?? $pv['ton_kho']);
                $tinh_trang = $_POST['tinh_trang'][$pv_id] ?? $pv['tinh_trang'];
                $nguong = (int)($_POST['nguong'][$pv_id] ?? $pv['nguong_canh_bao']);
                $can_nang = (int)($_POST['can_nang'][$pv_id] ?? $pv['can_nang_gram']);

                if ($ton_kho < 0 || $ton_kho > 1000000) {
                    throw new Exception('Tồn kho không hợp lệ.');
                }

                if ($nguong < 0 || $nguong > 1000000) {
                    throw new Exception('Ngưỡng cảnh báo không hợp lệ.');
                }

                if ($can_nang <= 0 || $can_nang > 50000) {
                    throw new Exception('Cân nặng phải từ 1 đến 50.000 gram.');
                }

                if (!in_array($tinh_trang, ['moi', 'cu'], true)) {
                    throw new Exception('Tình trạng sách không hợp lệ.');
                }

                // Đổi tình trạng không được trùng với phiên bản in khác của cùng sản phẩm.
                if ($tinh_trang !== $pv['tinh_trang']) {
                    $trung = q(
                        "SELECT id FROM phien_ban
                         WHERE san_pham_id = ? AND dinh_dang = 'ban_in'
                           AND tinh_trang = ? AND id <> ?",
                        [$id, $tinh_trang, $pv_id]
                    )->fetch();

                    if ($trung) {
                        throw new Exception('Đã có phiên bản in cùng tình trạng. Hãy chỉnh phiên bản đó.');
                    }
                }

                q(
                    "UPDATE phien_ban
                     SET gia = ?, ton_kho = ?, tinh_trang = ?, nguong_canh_bao = ?,
                         can_nang_gram = ?, hien_thi = ? $km_sql
                     WHERE id = ? AND san_pham_id = ?",
                    [$gia, $ton_kho, $tinh_trang, $nguong, $can_nang, $hien_thi, $pv_id, $id]
                );

                // Ghi lịch sử tồn kho khi số lượng thay đổi.
                $chenh = $ton_kho - (int)$pv['ton_kho'];
                if ($chenh !== 0) {
                    q(
                        "INSERT INTO lich_su_ton_kho (phien_ban_id, so_luong_thay_doi, ly_do)
                         VALUES (?, ?, ?)",
                        [$pv_id, $chenh, 'Chỉnh sửa trong trang sản phẩm: ' . (int)$pv['ton_kho'] . ' → ' . $ton_kho]
                    );
                }
            } else {
                q(
                    "UPDATE phien_ban
                     SET gia = ?, hien_thi = ? $km_sql
                     WHERE id = ? AND san_pham_id = ?",
                    [$gia, $hien_thi, $pv_id, $id]
                );

                $file_goc_moi = null;
                $minh_chung_moi = null;

                $f_goc = sua_sp_file_theo_id('file_goc', $pv_id);
                $f_mc = sua_sp_file_theo_id('minh_chung', $pv_id);

                if ($f_goc && $f_goc['error'] !== UPLOAD_ERR_NO_FILE) {
                    $file_goc_moi = sua_sp_upload(
                        $f_goc,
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

                if ($f_mc && $f_mc['error'] !== UPLOAD_ERR_NO_FILE) {
                    $minh_chung_moi = sua_sp_upload(
                        $f_mc,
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

                    // Đổi file/minh chứng bản quyền -> admin phải duyệt lại.
                    $can_duyet_lai = true;

                    // Chỉ xóa file cũ sau khi commit thành công (tránh mất file nếu rollback).
                    if ($file_goc_moi !== null) {
                        $file_cu_xoa[] = $file_cu['file_goc'];
                    }

                    if ($minh_chung_moi !== null) {
                        $file_cu_xoa[] = $file_cu['minh_chung_ban_quyen'];
                    }
                }
            }
        }

        // Thêm phiên bản mới.
        $them_dinh_dang = p('them_dinh_dang');
        $them_tinh_trang = p('them_tinh_trang');
        $them_gia = (int)p('them_gia');
        $them_ton_kho = (int)p('them_ton_kho');
        $them_nguong = p('them_nguong') !== '' ? (int)p('them_nguong') : 5;
        $them_can_nang = (int)p('them_can_nang');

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

                if ($them_ton_kho < 0 || $them_ton_kho > 1000000) {
                    throw new Exception('Tồn kho không hợp lệ.');
                }

                if ($them_can_nang <= 0 || $them_can_nang > 50000) {
                    throw new Exception('Vui lòng nhập cân nặng (gram) cho phiên bản in.');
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
                 (san_pham_id, dinh_dang, tinh_trang, gia, ton_kho,
                  nguong_canh_bao, can_nang_gram, hien_thi)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 1)",
                [
                    $id, $them_dinh_dang, $them_tinh_trang, $them_gia, $ton,
                    $them_nguong,
                    $them_dinh_dang === 'ban_in' ? $them_can_nang : null
                ]
            );

            $pv_moi = (int)$pdo->lastInsertId();
            $co_phien_ban_hien = true;

            if ($them_dinh_dang === 'ban_in' && $ton > 0) {
                q(
                    "INSERT INTO lich_su_ton_kho (phien_ban_id, so_luong_thay_doi, ly_do)
                     VALUES (?, ?, ?)",
                    [$pv_moi, $ton, 'Nhập kho khi thêm phiên bản mới']
                );
            }

            if ($them_dinh_dang === 'dien_tu') {
                $can_duyet_lai = true; // có tài liệu & minh chứng bản quyền mới
            }

            if ($them_dinh_dang === 'dien_tu') {
                q(
                    "INSERT INTO tai_lieu_file
                     (phien_ban_id, file_goc, minh_chung_ban_quyen)
                     VALUES (?, ?, ?)",
                    [$pv_moi, $file_goc, $minh_chung]
                );
            }
        }

        // Ảnh bìa mới (thay ảnh cũ).
        $anh_moi = sua_sp_upload(
            $_FILES['anh'] ?? null,
            'uploads/san_pham',
            ['image/jpeg' => 'jpg', 'image/png' => 'png'],
            2 * 1024 * 1024
        );

        if ($anh_moi !== null) {
            $file_moi[] = $anh_moi;
            $anh_cu = q(
                "SELECT id, duong_dan FROM san_pham_anh WHERE san_pham_id = ? ORDER BY id ASC LIMIT 1",
                [$id]
            )->fetch();

            $ten_anh = basename($anh_moi);

            if ($anh_cu) {
                q("UPDATE san_pham_anh SET duong_dan = ? WHERE id = ?", [$ten_anh, $anh_cu['id']]);
                $anh_cu_xoa = 'uploads/san_pham/' . basename($anh_cu['duong_dan']);
            } else {
                q("INSERT INTO san_pham_anh (san_pham_id, duong_dan) VALUES (?, ?)", [$id, $ten_anh]);
            }
        }

        // Sản phẩm đang bán/bị từ chối: nếu nội dung hoặc bản quyền đổi -> quay lại hàng chờ duyệt.
        $thong_bao_duyet = '';
        if ($can_duyet_lai && in_array($sp_hien_tai['trang_thai'], ['dang_ban', 'tu_choi'], true)) {
            q(
                "UPDATE san_pham
                 SET trang_thai = 'cho_duyet', ly_do_tu_choi = NULL, nguoi_duyet_id = NULL
                 WHERE id = ? AND shop_id = ?",
                [$id, $shop['id']]
            );
            $thong_bao_duyet = ' Do có thay đổi nội dung/bản quyền, sản phẩm được gửi duyệt lại.';
        }

        // Sản phẩm đang bán phải còn ít nhất một phiên bản hiển thị.
        if ($sp_hien_tai['trang_thai'] === 'dang_ban' && !$co_phien_ban_hien && $them_dinh_dang === '') {
            throw new Exception('Sản phẩm đang bán phải có ít nhất một phiên bản hiển thị. Hãy dùng nút "Ẩn" ở danh sách nếu muốn ngừng bán.');
        }

        $pdo->commit();

        foreach ($file_cu_xoa as $path) {
            sua_sp_xoa_file_cu($path);
        }
        if ($anh_cu_xoa) {
            sua_sp_xoa_file_cu($anh_cu_xoa);
        }

        $_SESSION['flash']['sua_sp_ok'] = 'Đã cập nhật sản phẩm thành công.' . $thong_bao_duyet;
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

$anh_hien_tai = q(
    "SELECT duong_dan FROM san_pham_anh WHERE san_pham_id = ? ORDER BY id ASC LIMIT 1",
    [$id]
)->fetchColumn();

$thong_bao = $_SESSION['flash']['sua_sp_ok'] ?? '';
unset($_SESSION['flash']['sua_sp_ok']);
