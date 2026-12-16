<?php
require_once __DIR__ . '/../config/app.php';
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);
if (la_post()) {
    if ($id = (int)p('them')) q("INSERT INTO gio_hang (nguoi_dung_id, phien_ban_id) SELECT ?, id FROM phien_ban WHERE id = ? AND dinh_dang = 'ban_in' AND ton_kho > 0
        ON DUPLICATE KEY UPDATE so_luong = so_luong + 1", [$u['id'], $id]);
    if ($id = (int)p('xoa')) q('DELETE FROM gio_hang WHERE id = ? AND nguoi_dung_id = ?', [$id, $u['id']]);
    di('/nguoi_mua/gio_hang.php');
}
$ds = q('SELECT g.id, g.so_luong, b.gia, s.ten FROM gio_hang g JOIN phien_ban b ON b.id = g.phien_ban_id
    JOIN san_pham s ON s.id = b.san_pham_id WHERE g.nguoi_dung_id = ?', [$u['id']])->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h2>Giỏ hàng</h2><table><?php $tong = 0; foreach ($ds as $r): $tong += $r['gia'] * $r['so_luong']; ?>
<tr><td><?= e($r['ten']) ?></td><td><?= $r['so_luong'] ?></td><td><?= tien($r['gia'] * $r['so_luong']) ?></td>
<td><form method="post"><?= csrf() ?><button name="xoa" value="<?= $r['id'] ?>">Xóa</button></form></td></tr>
<?php endforeach; ?></table><p>Tạm tính: <b><?= tien($tong) ?></b></p>
<?php if ($ds): ?><a href="thanh_toan.php">Thanh toán</a><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php';
