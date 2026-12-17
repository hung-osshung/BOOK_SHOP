<?php
require __DIR__ . '/../../backend/nguoi_ban/don_hang.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Đơn bán</h2><table><?php foreach ($ds as $d): ?><tr><td>#<?= $d['id'] ?></td><td><?= e($d['nguoi_nhan']) ?> - <?= e($d['so_dien_thoai']) ?><br><?= e($d['dia_chi_giao']) ?></td><td><?= e($d['trang_thai']) ?></td>
<td><?php if (isset($buoc[$d['trang_thai']])): ?><form method="post"><?= csrf() ?><button name="id" value="<?= $d['id'] ?>">Chuyển bước</button></form><?php endif; ?></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../layout/footer.php';
