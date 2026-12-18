
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin', 'nhan_vien']);

if (la_post()) {
    $id = (int)p('id');
    $trang_thai = p('trang_thai');
    $ghi_chu = trim(p('ghi_chu'));

    if (
        $id > 0 &&
        in_array($trang_thai, ['da_xu_ly', 'bo_qua'], true)
    ) {
        $pdo->beginTransaction();

        try {
            q(
                "UPDATE bao_cao
                 SET trang_thai = ?,
                     ghi_chu_xu_ly = ?,
                     admin_id = ?
                 WHERE id = ? AND trang_thai = 'cho_xu_ly'",
                [$trang_thai, $ghi_chu, $u['id'], $id]
            );

            q(
                "INSERT INTO lich_su_xu_ly
                 (admin_id, loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do)
                 VALUES (?, 'bao_cao', ?, ?, ?)",
                [$u['id'], $id, $trang_thai, $ghi_chu]
            );

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    di('/admin/bao_cao.php');
}

$tu_khoa = trim($_GET['tu_khoa'] ?? '');
$loai = $_GET['loai'] ?? '';
$trang_thai = $_GET['trang_thai'] ?? '';

$sql = "SELECT b.*, n.ho_ten, n.email
        FROM bao_cao b
        JOIN nguoi_dung n ON n.id = b.nguoi_bao_cao_id
        WHERE 1 = 1";

$params = [];

if ($tu_khoa !== '') {
    $sql .= " AND (n.ho_ten LIKE ? OR n.email LIKE ? OR b.ly_do LIKE ?)";
    $params[] = "%$tu_khoa%";
    $params[] = "%$tu_khoa%";
    $params[] = "%$tu_khoa%";
}

if (in_array($loai, ['san_pham', 'shop', 'danh_gia'], true)) {
    $sql .= " AND b.loai = ?";
    $params[] = $loai;
}

if (in_array($trang_thai, ['cho_xu_ly', 'da_xu_ly', 'bo_qua'], true)) {
    $sql .= " AND b.trang_thai = ?";
    $params[] = $trang_thai;
}

$sql .= " ORDER BY b.ngay_tao DESC";

$ds = q($sql, $params)->fetchAll();
