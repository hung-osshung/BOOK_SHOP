
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);

/*
|--------------------------------------------------------------------------
| Xử lý quyết định khiếu nại
|--------------------------------------------------------------------------
*/
if (la_post()) {
    $id = (int) p('id');
    $hanh_dong = p('hanh_dong');
    $ket_luan = trim(p('ket_luan'));

    if ($id <= 0 || !in_array($hanh_dong, ['chap_nhan', 'tu_choi'], true)) {
        di('/admin/khieu_nai.php');
    }

    if ($ket_luan === '') {
        di('/admin/khieu_nai.php');
    }

    try {
        $pdo->beginTransaction();

        $yeu_cau = q(
            "SELECT id, trang_thai
             FROM tra_hang
             WHERE id = ?
             FOR UPDATE",
            [$id]
        )->fetch();

        // Chỉ xử lý yêu cầu đã được chuyển thành khiếu nại
        if (!$yeu_cau || $yeu_cau['trang_thai'] !== 'khieu_nai') {
            $pdo->rollBack();
            di('/admin/khieu_nai.php');
        }

        q(
            "UPDATE tra_hang
             SET trang_thai = ?,
                 admin_id = ?,
                 ket_luan_admin = ?
             WHERE id = ?",
            [$hanh_dong, $u['id'], $ket_luan, $id]
        );

        q(
            "INSERT INTO lich_su_xu_ly
                (admin_id, loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do)
             VALUES (?, 'tra_hang', ?, ?, ?)",
            [$u['id'], $id, $hanh_dong, $ket_luan]
        );

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    di('/admin/khieu_nai.php');
}

/*
|--------------------------------------------------------------------------
| Bộ lọc và tìm kiếm
|--------------------------------------------------------------------------
*/
$tu_khoa = trim($_GET['q'] ?? '');
$trang_thai = $_GET['trang_thai'] ?? '';

$sql = "
    SELECT
        th.id,
        th.ly_do,
        th.minh_chung,
        th.so_tien_hoan,
        th.trang_thai,
        th.phan_hoi_shop,
        th.ket_luan_admin,
        th.ngay_tao,

        ct.ten_san_pham,
        ct.so_luong,

        dh.id AS don_hang_id,
        dh.shop_id,

        dh.nguoi_nhan,
        dh.so_dien_thoai,

        dh_dat.id AS dat_hang_id,

        nm.ho_ten AS ten_nguoi_mua,
        nm.email AS email_nguoi_mua,

        s.ten_shop,
        nb.ho_ten AS ten_nguoi_ban

    FROM tra_hang th
    INNER JOIN don_hang_ct ct ON ct.id = th.don_hang_ct_id
    INNER JOIN don_hang dh ON dh.id = ct.don_hang_id
    INNER JOIN dat_hang dh_dat ON dh_dat.id = dh.dat_hang_id
    INNER JOIN nguoi_dung nm ON nm.id = dh_dat.nguoi_mua_id
    INNER JOIN shop s ON s.id = dh.shop_id
    INNER JOIN nguoi_dung nb ON nb.id = s.chu_shop_id
    WHERE 1 = 1
";

$params = [];

if ($tu_khoa !== '') {
    $sql .= "
        AND (
            th.ly_do LIKE ?
            OR ct.ten_san_pham LIKE ?
            OR nm.ho_ten LIKE ?
            OR s.ten_shop LIKE ?
            OR CAST(dh.id AS CHAR) LIKE ?
        )
    ";

    $tim = '%' . $tu_khoa . '%';
    $params = [$tim, $tim, $tim, $tim, $tim];
}

if (in_array($trang_thai, [
    'khieu_nai',
    'chap_nhan',
    'tu_choi',
    'da_hoan_tien'
], true)) {
    $sql .= " AND th.trang_thai = ?";
    $params[] = $trang_thai;
} else {
    // Mặc định hiển thị các khiếu nại và kết quả đã xử lý
    $sql .= " AND th.trang_thai IN
        ('khieu_nai', 'chap_nhan', 'tu_choi', 'da_hoan_tien')";
}

$sql .= " ORDER BY
    CASE WHEN th.trang_thai = 'khieu_nai' THEN 0 ELSE 1 END,
    th.ngay_tao DESC";

$ds = q($sql, $params)->fetchAll();

/*
|--------------------------------------------------------------------------
| Thống kê
|--------------------------------------------------------------------------
*/
$thong_ke = q("
    SELECT
        COUNT(*) AS tong,
        SUM(trang_thai = 'khieu_nai') AS cho_xu_ly,
        SUM(trang_thai = 'chap_nhan') AS chap_nhan,
        SUM(trang_thai = 'tu_choi') AS tu_choi,
        SUM(trang_thai = 'da_hoan_tien') AS da_hoan_tien
    FROM tra_hang
")->fetch();
