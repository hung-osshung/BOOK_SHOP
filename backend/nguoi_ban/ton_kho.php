
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

$shop = q(
    "SELECT * FROM shop
     WHERE chu_shop_id = ? AND trang_thai = 'hoat_dong'
     LIMIT 1",
    [$u['id']]
)->fetch();

if (!$shop) {
    http_response_code(403);
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

$shopId = (int)$shop['id'];

/*
|--------------------------------------------------------------------------
| CẬP NHẬT TỒN KHO
|--------------------------------------------------------------------------
*/

if (la_post()) {
    $hanhDong = p('hanh_dong');

    if ($hanhDong === 'cap_nhat_ton_kho') {
        $phienBanId = (int)p('phien_ban_id');
        $tonKhoRaw = p('ton_kho');
        $nguongRaw = p('nguong_canh_bao');
        $lyDo = trim(p('ly_do'));

        if (
            $phienBanId <= 0 ||
            $tonKhoRaw === '' ||
            !ctype_digit((string)$tonKhoRaw) ||
            $nguongRaw === '' ||
            !ctype_digit((string)$nguongRaw)
        ) {
            flash_set(
                'error',
                'Vui lòng nhập số lượng tồn và ngưỡng cảnh báo hợp lệ.'
            );

            di('/nguoi_ban/ton_kho.php');
        }

        $tonKhoMoi = (int)$tonKhoRaw;
        $nguongMoi = (int)$nguongRaw;

        if ($tonKhoMoi > 100000000 || $nguongMoi > 100000000) {
            flash_set('error', 'Giá trị nhập quá lớn.');
            di('/nguoi_ban/ton_kho.php');
        }

        try {
            $pdo->beginTransaction();

            $phienBan = q(
                "SELECT
                    pb.id,
                    pb.ton_kho,
                    pb.nguong_canh_bao,
                    sp.ten
                 FROM phien_ban pb
                 JOIN san_pham sp
                    ON sp.id = pb.san_pham_id
                 WHERE pb.id = ?
                   AND pb.dinh_dang = 'ban_in'
                   AND sp.shop_id = ?
                 LIMIT 1
                 FOR UPDATE",
                [$phienBanId, $shopId]
            )->fetch();

            if (!$phienBan) {
                throw new RuntimeException(
                    'Không tìm thấy phiên bản sản phẩm thuộc shop.'
                );
            }

            $tonKhoCu = (int)($phienBan['ton_kho'] ?? 0);
            $chenhLech = $tonKhoMoi - $tonKhoCu;

            q(
                "UPDATE phien_ban
                 SET ton_kho = ?,
                     nguong_canh_bao = ?
                 WHERE id = ?",
                [$tonKhoMoi, $nguongMoi, $phienBanId]
            );

            if ($chenhLech !== 0) {
                if ($lyDo === '') {
                    $lyDo = 'Điều chỉnh tồn kho từ '
                        . $tonKhoCu
                        . ' thành '
                        . $tonKhoMoi;
                }

                q(
                    "INSERT INTO lich_su_ton_kho
                        (phien_ban_id, so_luong_thay_doi, ly_do)
                     VALUES (?, ?, ?)",
                    [
                        $phienBanId,
                        $chenhLech,
                        mb_substr($lyDo, 0, 255)
                    ]
                );
            }

            $pdo->commit();

            flash_set(
                'success',
                'Đã cập nhật tồn kho sản phẩm: ' . $phienBan['ten']
            );

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            flash_set(
                'error',
                'Không thể cập nhật tồn kho: ' . $e->getMessage()
            );
        }

        di('/nguoi_ban/ton_kho.php');
    }

    flash_set('error', 'Thao tác không hợp lệ.');
    di('/nguoi_ban/ton_kho.php');
}

/*
|--------------------------------------------------------------------------
| BỘ LỌC
|--------------------------------------------------------------------------
*/

$tuKhoa = trim(g('tu_khoa'));
$tinhTrang = g('tinh_trang', 'tat_ca');

if (!in_array(
    $tinhTrang,
    ['tat_ca', 'het_hang', 'sap_het', 'con_hang'],
    true
)) {
    $tinhTrang = 'tat_ca';
}

$where = [
    "sp.shop_id = ?",
    "pb.dinh_dang = 'ban_in'"
];

$params = [$shopId];

if ($tuKhoa !== '') {
    $where[] = "(sp.ten LIKE ? OR sp.tac_gia LIKE ?)";

    $params[] = '%' . $tuKhoa . '%';
    $params[] = '%' . $tuKhoa . '%';
}

if ($tinhTrang === 'het_hang') {
    $where[] = 'COALESCE(pb.ton_kho, 0) = 0';

} elseif ($tinhTrang === 'sap_het') {
    $where[] = '
        COALESCE(pb.ton_kho, 0) > 0
        AND pb.ton_kho <= pb.nguong_canh_bao
    ';

} elseif ($tinhTrang === 'con_hang') {
    $where[] = 'pb.ton_kho > pb.nguong_canh_bao';
}

$whereSql = implode(' AND ', $where);

/*
|--------------------------------------------------------------------------
| THỐNG KÊ
|--------------------------------------------------------------------------
*/

$thongKe = q(
    "SELECT
        COUNT(*) AS tong_phien_ban,

        COALESCE(SUM(
            CASE
                WHEN COALESCE(pb.ton_kho, 0) = 0
                THEN 1 ELSE 0
            END
        ), 0) AS het_hang,

        COALESCE(SUM(
            CASE
                WHEN COALESCE(pb.ton_kho, 0) > 0
                 AND pb.ton_kho <= pb.nguong_canh_bao
                THEN 1 ELSE 0
            END
        ), 0) AS sap_het,

        COALESCE(SUM(
            COALESCE(pb.ton_kho, 0)
        ), 0) AS tong_so_luong

     FROM phien_ban pb

     JOIN san_pham sp
        ON sp.id = pb.san_pham_id

     WHERE sp.shop_id = ?
       AND pb.dinh_dang = 'ban_in'",
    [$shopId]
)->fetch();

/*
|--------------------------------------------------------------------------
| DANH SÁCH TỒN KHO
|--------------------------------------------------------------------------
*/

$dsTonKho = q(
    "SELECT
        pb.id AS phien_ban_id,
        pb.san_pham_id,
        pb.tinh_trang,
        pb.gia,
        pb.ton_kho,
        pb.nguong_canh_bao,
        pb.hien_thi,

        sp.ten,
        sp.tac_gia,
        sp.trang_thai AS trang_thai_san_pham,

        dm.ten AS ten_danh_muc

     FROM phien_ban pb

     JOIN san_pham sp
        ON sp.id = pb.san_pham_id

     LEFT JOIN danh_muc dm
        ON dm.id = sp.danh_muc_id

     WHERE $whereSql

     ORDER BY
        CASE
            WHEN COALESCE(pb.ton_kho, 0) = 0 THEN 0
            WHEN pb.ton_kho <= pb.nguong_canh_bao THEN 1
            ELSE 2
        END,

        sp.ten ASC,
        pb.id DESC",
    $params
)->fetchAll();

/*
|--------------------------------------------------------------------------
| LỊCH SỬ TỒN KHO
|--------------------------------------------------------------------------
*/

$lichSu = q(
    "SELECT
        ls.id,
        ls.so_luong_thay_doi,
        ls.ly_do,
        ls.ngay_tao,

        pb.id AS phien_ban_id,

        sp.ten,
        pb.tinh_trang

     FROM lich_su_ton_kho ls

     JOIN phien_ban pb
        ON pb.id = ls.phien_ban_id

     JOIN san_pham sp
        ON sp.id = pb.san_pham_id

     WHERE sp.shop_id = ?

     ORDER BY ls.ngay_tao DESC, ls.id DESC

     LIMIT 30",
    [$shopId]
)->fetchAll();
