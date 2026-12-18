<?php
require __DIR__ . '/../../backend/nguoi_mua/don_hang.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Đơn mua</h2><table><?php foreach ($ds as $d): ?><tr><td>#<?= $d['id'] ?></td><td><?= tien($d['tong_tien']) ?></td><td><?= e($d['trang_thai']) ?></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../layout/footer.php';
