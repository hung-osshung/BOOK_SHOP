
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);

$tu_khoa = trim($_GET['tu_khoa'] ?? '');
$trang_thai = $_GET['trang_thai'] ?? '';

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

// Xử lý thao tác quản trị
if (la_post()) {
    $id = (int)p('id');
    $hanh_dong = p('hanh_dong');

    if ($id > 0) {
        $san_pham = q(
            "SELECT id, trang_thai FROM san_pham WHERE id = ?",
            [$id]
        )->fetch();

        if ($san_pham) {
            $thanh_cong = false;
            $ly_do = '';

            if ($hanh_dong === 'an' && $san_pham['trang_thai'] === 'dang_ban') {
                q(
                    "UPDATE san_pham SET trang_thai = 'an' WHERE id = ?",
                    [$id]
                );
                $thanh_cong = true;
                $ly_do = 'Ẩn sản phẩm';
            }

            if ($hanh_dong === 'khoi_phuc' && $san_pham['trang_thai'] === 'an') {
                q(
                    "UPDATE san_pham SET trang_thai = 'dang_ban' WHERE id = ?",
                    [$id]
                );
                $thanh_cong = true;
                $ly_do = 'Khôi phục sản phẩm';
            }

            if ($hanh_dong === 'xoa' && $san_pham['trang_thai'] !== 'da_xoa') {
                q(
                    "UPDATE san_pham SET trang_thai = 'da_xoa' WHERE id = ?",
                    [$id]
                );
                $thanh_cong = true;
                $ly_do = 'Xóa mềm sản phẩm';
            }

            if ($thanh_cong) {
                q(
                    "INSERT INTO lich_su_xu_ly
                    (admin_id, loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do)
                    VALUES (?, 'san_pham', ?, ?, ?)",
                    [$u['id'], $id, $hanh_dong, $ly_do]
                );
            }
        }
    }

    di('/admin/san_pham.php');
}

// Thống kê
$thong_ke = q(
    "SELECT
        COUNT(*) AS tong,
        SUM(trang_thai = 'cho_duyet') AS cho_duyet,
        SUM(trang_thai = 'dang_ban') AS dang_ban,
        SUM(trang_thai = 'an') AS da_an,
        SUM(trang_thai = 'tu_choi') AS tu_choi,
        SUM(trang_thai = 'da_xoa') AS da_xoa
     FROM san_pham"
)->fetch();

// Danh sách sản phẩm
$sql = "
    SELECT
        sp.id,
        sp.ten,
        sp.tac_gia,
        sp.nha_xuat_ban,
        sp.nam_xuat_ban,
        sp.trang_thai,
        sp.diem_tb,
        sp.luot_ban,
        sp.ngay_tao,
        sp.mo_ta,
        dm.ten AS ten_danh_muc,
        s.ten_shop,
        (
            SELECT a.duong_dan
            FROM san_pham_anh a
            WHERE a.san_pham_id = sp.id
            ORDER BY a.id ASC
            LIMIT 1
        ) AS anh
    FROM san_pham sp
    LEFT JOIN danh_muc dm ON dm.id = sp.danh_muc_id
    LEFT JOIN shop s ON s.id = sp.shop_id
    WHERE 1 = 1
";

$params = [];

if ($tu_khoa !== '') {
    $sql .= " AND sp.ten LIKE ?";
    $params[] = '%' . $tu_khoa . '%';
}

if ($trang_thai !== '') {
    $sql .= " AND sp.trang_thai = ?";
    $params[] = $trang_thai;
}

$sql .= " ORDER BY sp.ngay_tao DESC, sp.id DESC";

$ds_san_pham = q($sql, $params)->fetchAll();
