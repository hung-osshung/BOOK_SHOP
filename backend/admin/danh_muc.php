
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);

$loi = '';
$tu_khoa = p('tu_khoa');

if (isset($_GET['tu_khoa'])) {
    $tu_khoa = trim($_GET['tu_khoa']);
}

/*
|--------------------------------------------------------------------------
| XỬ LÝ THÊM, SỬA, ẨN/HIỆN, XÓA
|--------------------------------------------------------------------------
*/
if (la_post()) {
    $hanh_dong = p('hanh_dong');
    $id = (int)p('id');
    $ten = p('ten');
    $cha_id = (int)p('cha_id');
    $cha_id = $cha_id > 0 ? $cha_id : null;

    try {
        if ($hanh_dong === 'them') {
            if ($ten === '') {
                throw new Exception('Vui lòng nhập tên danh mục');
            }

            if ($cha_id !== null) {
                $cha = q(
                    "SELECT id FROM danh_muc WHERE id = ?",
                    [$cha_id]
                )->fetch();

                if (!$cha) {
                    throw new Exception('Danh mục cha không tồn tại');
                }
            }

            q(
                "INSERT INTO danh_muc (ten, cha_id, hien_thi)
                 VALUES (?, ?, 1)",
                [$ten, $cha_id]
            );

            di('/admin/danh_muc.php');
        }

        if ($hanh_dong === 'sua') {
            if ($id <= 0 || $ten === '') {
                throw new Exception('Thông tin danh mục không hợp lệ');
            }

            if ($cha_id === $id) {
                throw new Exception('Danh mục không thể là cha của chính nó');
            }

            if ($cha_id !== null) {
                $cha = q(
                    "SELECT id FROM danh_muc WHERE id = ?",
                    [$cha_id]
                )->fetch();

                if (!$cha) {
                    throw new Exception('Danh mục cha không tồn tại');
                }
            }

            $ton_tai = q(
                "SELECT id FROM danh_muc WHERE id = ?",
                [$id]
            )->fetch();

            if (!$ton_tai) {
                throw new Exception('Danh mục không tồn tại');
            }

            q(
                "UPDATE danh_muc
                 SET ten = ?, cha_id = ?
                 WHERE id = ?",
                [$ten, $cha_id, $id]
            );

            di('/admin/danh_muc.php');
        }

        if ($hanh_dong === 'an_hien') {
            if ($id <= 0) {
                throw new Exception('Danh mục không hợp lệ');
            }

            q(
                "UPDATE danh_muc
                 SET hien_thi = IF(hien_thi = 1, 0, 1)
                 WHERE id = ?",
                [$id]
            );

            di('/admin/danh_muc.php');
        }

        if ($hanh_dong === 'xoa') {
            if ($id <= 0) {
                throw new Exception('Danh mục không hợp lệ');
            }

            $danh_muc = q(
                "SELECT id FROM danh_muc WHERE id = ?",
                [$id]
            )->fetch();

            if (!$danh_muc) {
                throw new Exception('Danh mục không tồn tại');
            }

            $co_con = q(
                "SELECT COUNT(*) FROM danh_muc WHERE cha_id = ?",
                [$id]
            )->fetchColumn();

            $co_san_pham = q(
                "SELECT COUNT(*) FROM san_pham WHERE danh_muc_id = ?",
                [$id]
            )->fetchColumn();

            if ($co_con > 0) {
                throw new Exception('Không thể xóa vì danh mục đang có danh mục con');
            }

            if ($co_san_pham > 0) {
                throw new Exception('Không thể xóa vì danh mục đang có sản phẩm');
            }

            q("DELETE FROM danh_muc WHERE id = ?", [$id]);

            di('/admin/danh_muc.php');
        }

        throw new Exception('Thao tác không hợp lệ');

    } catch (Throwable $e) {
        $loi = $e->getMessage();
    }
}

/*
|--------------------------------------------------------------------------
| LẤY DANH SÁCH DANH MỤC
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT dm.*, cha.ten AS ten_cha
    FROM danh_muc dm
    LEFT JOIN danh_muc cha ON cha.id = dm.cha_id
";

$params = [];

if ($tu_khoa !== '') {
    $sql .= " WHERE dm.ten LIKE ?";
    $params[] = '%' . $tu_khoa . '%';
}

$sql .= " ORDER BY dm.cha_id IS NOT NULL, dm.cha_id, dm.id DESC";

$ds_danh_muc = q($sql, $params)->fetchAll();

/*
|--------------------------------------------------------------------------
| DANH MỤC CHA DÙNG CHO FORM
|--------------------------------------------------------------------------
*/
$ds_cha = q(
    "SELECT id, ten FROM danh_muc ORDER BY ten"
)->fetchAll();

/*
|--------------------------------------------------------------------------
| THỐNG KÊ
|--------------------------------------------------------------------------
*/
$tong_danh_muc = q(
    "SELECT COUNT(*) FROM danh_muc"
)->fetchColumn();

$tong_hien_thi = q(
    "SELECT COUNT(*) FROM danh_muc WHERE hien_thi = 1"
)->fetchColumn();
