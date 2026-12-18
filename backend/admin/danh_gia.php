
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin', 'nhan_vien']);

$tu_khoa = trim($_GET['tu_khoa'] ?? '');
$so_sao = (int)($_GET['so_sao'] ?? 0);
$hien_thi = $_GET['hien_thi'] ?? '';

if ($so_sao < 0 || $so_sao > 5) {
    $so_sao = 0;
}

if (!in_array($hien_thi, ['', '1', '0'], true)) {
    $hien_thi = '';
}

// Xử lý ẩn / khôi phục đánh giá
if (la_post()) {
    $id = (int)p('id');
    $hanh_dong = p('hanh_dong');

    if ($id > 0 && in_array($hanh_dong, ['an', 'khoi_phuc'], true)) {
        $danh_gia = q(
            "SELECT id, hien_thi FROM danh_gia WHERE id = ?",
            [$id]
        )->fetch();

        if ($danh_gia) {
            if ($hanh_dong === 'an' && (int)$danh_gia['hien_thi'] === 1) {
                q(
                    "UPDATE danh_gia SET hien_thi = 0 WHERE id = ?",
                    [$id]
                );

                q(
                    "INSERT INTO lich_su_xu_ly
                    (admin_id, loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do)
                    VALUES (?, 'danh_gia', ?, 'an', 'Admin ẩn đánh giá')",
                    [$u['id'], $id]
                );
            }

            if ($hanh_dong === 'khoi_phuc' && (int)$danh_gia['hien_thi'] === 0) {
                q(
                    "UPDATE danh_gia SET hien_thi = 1 WHERE id = ?",
                    [$id]
                );

                q(
                    "INSERT INTO lich_su_xu_ly
                    (admin_id, loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do)
                    VALUES (?, 'danh_gia', ?, 'khoi_phuc', 'Admin khôi phục đánh giá')",
                    [$u['id'], $id]
                );
            }
        }
    }

    di('/admin/danh_gia.php');
}

// Thống kê
$thong_ke = q(
    "SELECT
        COUNT(*) AS tong,
        SUM(hien_thi = 1) AS dang_hien,
        SUM(hien_thi = 0) AS da_an,
        AVG(so_sao) AS trung_binh
     FROM danh_gia"
)->fetch();

// Danh sách đánh giá
$sql = "
    SELECT
        dg.id,
        dg.so_sao,
        dg.noi_dung,
        dg.hinh_anh,
        dg.phan_hoi_shop,
        dg.hien_thi,
        dg.ngay_tao,
        nd.ho_ten,
        nd.email,
        sp.ten AS ten_san_pham,
        s.ten_shop
    FROM danh_gia dg
    LEFT JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
    LEFT JOIN san_pham sp ON sp.id = dg.san_pham_id
    LEFT JOIN shop s ON s.id = sp.shop_id
    WHERE 1 = 1
";

$params = [];

if ($tu_khoa !== '') {
    $sql .= " AND (sp.ten LIKE ? OR nd.ho_ten LIKE ? OR s.ten_shop LIKE ?)";
    $key = '%' . $tu_khoa . '%';
    $params[] = $key;
    $params[] = $key;
    $params[] = $key;
}

if ($so_sao > 0) {
    $sql .= " AND dg.so_sao = ?";
    $params[] = $so_sao;
}

if ($hien_thi !== '') {
    $sql .= " AND dg.hien_thi = ?";
    $params[] = (int)$hien_thi;
}

$sql .= " ORDER BY dg.ngay_tao DESC, dg.id DESC";

$ds_danh_gia = q($sql, $params)->fetchAll();
