
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);

// Xử lý thao tác quản lý shop
if (la_post()) {
    $id = (int)p('id');
    $v = p('v');
    $ly_do = p('ly_do');

    $pdo->beginTransaction();

    try {
        if ($v === 'hoat_dong') {
            // Chỉ duyệt shop chờ duyệt hoặc mở lại shop tạm khóa
            $ok = q(
                "UPDATE shop
                 SET trang_thai = 'hoat_dong', ly_do = NULL
                 WHERE id = ? AND trang_thai IN ('cho_duyet', 'tam_khoa')",
                [$id]
            )->rowCount();

            if ($ok) {
                q(
                    "INSERT IGNORE INTO vi_shop (shop_id) VALUES (?)",
                    [$id]
                );

                q(
                    "UPDATE nguoi_dung n
                     JOIN shop s ON s.chu_shop_id = n.id
                     SET n.vai_tro = 'nguoi_ban'
                     WHERE s.id = ?",
                    [$id]
                );
            }
        } elseif ($v === 'tu_choi') {
            q(
                "UPDATE shop
                 SET trang_thai = 'tu_choi', ly_do = ?
                 WHERE id = ? AND trang_thai = 'cho_duyet'",
                [$ly_do, $id]
            );
        } elseif ($v === 'tam_khoa') {
            q(
                "UPDATE shop
                 SET trang_thai = 'tam_khoa', ly_do = ?
                 WHERE id = ? AND trang_thai = 'hoat_dong'",
                [$ly_do, $id]
            );
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    di('/admin/shop.php');
}

// Tìm kiếm và lọc
$tu_khoa = trim($_GET['tu_khoa'] ?? '');
$trang_thai = $_GET['trang_thai'] ?? '';

$sql = "SELECT s.id, s.ten_shop, s.chu_shop_id,
               s.dia_chi_lay_hang, s.trang_thai,
               s.ly_do, s.ngay_tao,
               n.ho_ten, n.email
        FROM shop s
        JOIN nguoi_dung n ON n.id = s.chu_shop_id
        WHERE 1 = 1";

$params = [];

if ($tu_khoa !== '') {
    $sql .= " AND (s.ten_shop LIKE ? OR n.ho_ten LIKE ? OR n.email LIKE ?)";
    $params[] = "%$tu_khoa%";
    $params[] = "%$tu_khoa%";
    $params[] = "%$tu_khoa%";
}

if (in_array($trang_thai, [
    'cho_duyet', 'hoat_dong', 'tu_choi', 'tam_khoa'
], true)) {
    $sql .= " AND s.trang_thai = ?";
    $params[] = $trang_thai;
}

$sql .= " ORDER BY s.ngay_tao DESC";

$ds = q($sql, $params)->fetchAll();
