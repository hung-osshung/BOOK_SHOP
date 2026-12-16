<?php
require_once __DIR__ . '/../config/app.php';
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);
$loi = '';
if (la_post()) {
    if (p('ten') === '' || p('sdt') === '' || p('dc') === '') $loi = 'Nhập đủ thông tin nhận hàng';
    else try {
        $pdo->beginTransaction();
        $ds = q("SELECT g.so_luong, b.id pb, b.gia, s.ten, s.shop_id FROM gio_hang g
            JOIN phien_ban b ON b.id = g.phien_ban_id JOIN san_pham s ON s.id = b.san_pham_id
            JOIN shop h ON h.id = s.shop_id
            WHERE g.nguoi_dung_id = ? AND s.trang_thai = 'dang_ban' AND b.hien_thi = 1 AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0
            FOR UPDATE", [$u['id']])->fetchAll();
        if (!$ds) throw new Exception('Giỏ hàng trống');
        $nhom = [];
        foreach ($ds as $r) $nhom[$r['shop_id']][] = $r;
        q("INSERT INTO dat_hang (nguoi_mua_id, phuong_thuc, tong_thanh_toan) VALUES (?, 'cod', 0)", [$u['id']]);
        $dh = $pdo->lastInsertId();
        $tong = 0;
        foreach ($nhom as $shop => $items) {
            $hang = 0;
            foreach ($items as $r) $hang += $r['gia'] * $r['so_luong'];
            $ship = 30000;
            q('INSERT INTO don_hang (dat_hang_id, shop_id, nguoi_nhan, so_dien_thoai, dia_chi_giao, tien_hang, phi_van_chuyen, tong_tien) VALUES (?,?,?,?,?,?,?,?)',
                [$dh, $shop, p('ten'), p('sdt'), p('dc'), $hang, $ship, $hang + $ship]);
            $don = $pdo->lastInsertId();
            foreach ($items as $r) {
                $ok = q('UPDATE phien_ban SET ton_kho = ton_kho - ? WHERE id = ? AND ton_kho >= ?', [$r['so_luong'], $r['pb'], $r['so_luong']])->rowCount();
                if (!$ok) throw new Exception('Không đủ hàng: ' . $r['ten']);
                q('INSERT INTO don_hang_ct (don_hang_id, phien_ban_id, ten_san_pham, don_gia, so_luong) VALUES (?,?,?,?,?)', [$don, $r['pb'], $r['ten'], $r['gia'], $r['so_luong']]);
            }
            $tong += $hang + $ship;
        }
        q('UPDATE dat_hang SET tong_thanh_toan = ? WHERE id = ?', [$tong, $dh]);
        q('DELETE FROM gio_hang WHERE nguoi_dung_id = ?', [$u['id']]);
        $pdo->commit();
        di('/nguoi_mua/don_hang.php');
    } catch (Exception $ex) {
        $pdo->rollBack();
        $loi = $ex instanceof PDOException ? 'Lỗi đặt hàng, hãy thử lại' : $ex->getMessage();
    }
}
require __DIR__ . '/../includes/header.php';
?>
<h2>Thanh toán khi nhận hàng</h2><p><?= e($loi) ?></p><p>Phí vận chuyển 30.000đ cho mỗi Shop.</p><form method="post"><?= csrf() ?>
<input name="ten" placeholder="Người nhận"><br><input name="sdt" placeholder="Số điện thoại"><br><input name="dc" size="60" placeholder="Địa chỉ"><br><button>Đặt hàng</button></form>
<?php require __DIR__ . '/../includes/footer.php';
