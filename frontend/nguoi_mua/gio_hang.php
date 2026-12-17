<?php
require __DIR__ . '/../../backend/nguoi_mua/gio_hang.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Giỏ hàng</h2><table><?php $tong = 0; foreach ($ds as $r): $tong += $r['gia'] * $r['so_luong']; ?>
<tr><td><?= e($r['ten']) ?></td><td><?= $r['so_luong'] ?></td><td><?= tien($r['gia'] * $r['so_luong']) ?></td>
<td><form method="post"><?= csrf() ?><button name="xoa" value="<?= $r['id'] ?>">Xóa</button></form></td></tr>
<?php endforeach; ?></table><p>Tạm tính: <b><?= tien($tong) ?></b></p>
<?php if ($ds): ?><a href="thanh_toan.php">Thanh toán</a><?php endif; ?>
<?php require __DIR__ . '/../layout/footer.php';
