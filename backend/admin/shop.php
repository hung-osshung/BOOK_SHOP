
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin', 'nhan_vien']);

// Xử lý thao tác quản lý shop
// Nhân viên: chỉ DUYỆT / TỪ CHỐI shop đang chờ duyệt.
// Admin: thêm tạm khóa / mở khóa shop.
$la_admin = $u['vai_tro'] === 'admin';

if (la_post()) {
    $id = (int)p('id');
    $v = p('v');
    $ly_do = trim(p('ly_do'));

    $pdo->beginTransaction();

    try {
        $shop = q("SELECT id, ten_shop, chu_shop_id, trang_thai FROM shop WHERE id = ? FOR UPDATE", [$id])->fetch();
        $hanh_dong = '';

        if (!$shop) {
            flash_set('error', 'Shop không tồn tại.');
        } elseif ($v === 'hoat_dong') {
            $duoc = $shop['trang_thai'] === 'cho_duyet'
                || ($la_admin && $shop['trang_thai'] === 'tam_khoa');

            if (!$duoc) {
                flash_set('error', $shop['trang_thai'] === 'tam_khoa'
                    ? 'Chỉ admin được mở khóa shop.' : 'Shop đã được xử lý.');
            } else {
                $hanh_dong = $shop['trang_thai'] === 'cho_duyet' ? 'duyet_shop' : 'mo_khoa_shop';
                q("UPDATE shop SET trang_thai = 'hoat_dong', ly_do = NULL WHERE id = ?", [$id]);
                q("INSERT IGNORE INTO vi_shop (shop_id) VALUES (?)", [$id]);
                q("UPDATE nguoi_dung SET vai_tro = 'nguoi_ban' WHERE id = ? AND vai_tro = 'nguoi_mua'", [$shop['chu_shop_id']]);
                tao_thong_bao($shop['chu_shop_id'],
                    $hanh_dong === 'duyet_shop' ? 'Shop đã được duyệt' : 'Shop đã được mở khóa',
                    $shop['ten_shop'], '/nguoi_ban/ho_so_shop.php');
            }
        } elseif ($v === 'tu_choi') {
            if ($shop['trang_thai'] !== 'cho_duyet') {
                flash_set('error', 'Shop đã được xử lý.');
            } elseif ($ly_do === '') {
                flash_set('error', 'Vui lòng nhập lý do từ chối.');
            } else {
                $hanh_dong = 'tu_choi_shop';
                q("UPDATE shop SET trang_thai = 'tu_choi', ly_do = ? WHERE id = ?", [$ly_do, $id]);
                tao_thong_bao($shop['chu_shop_id'], 'Shop bị từ chối',
                    $shop['ten_shop'] . ' — Lý do: ' . $ly_do, '/nguoi_mua/dang_ky_shop.php');
            }
        } elseif ($v === 'tam_khoa') {
            if (!$la_admin) {
                flash_set('error', 'Chỉ admin được tạm khóa shop.');
            } elseif ($shop['trang_thai'] === 'hoat_dong') {
                $hanh_dong = 'tam_khoa_shop';
                q("UPDATE shop SET trang_thai = 'tam_khoa', ly_do = ? WHERE id = ?", [$ly_do, $id]);
                tao_thong_bao($shop['chu_shop_id'], 'Shop bị tạm khóa',
                    $shop['ten_shop'] . ($ly_do !== '' ? ' — Lý do: ' . $ly_do : ''), '/nguoi_ban/ho_so_shop.php');
            }
        }

        if ($hanh_dong !== '') {
            ghi_lich_su_xu_ly($u['id'], 'shop', $id, $hanh_dong, $ly_do !== '' ? $ly_do : null);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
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
