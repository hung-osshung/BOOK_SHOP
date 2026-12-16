<?php
require_once __DIR__ . '/../config/app.php';
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);
$ds = q('SELECT d.* FROM don_hang d JOIN dat_hang x ON x.id = d.dat_hang_id WHERE x.nguoi_mua_id = ? ORDER BY d.id DESC', [$u['id']])->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h2>Đơn mua</h2><table><?php foreach ($ds as $d): ?><tr><td>#<?= $d['id'] ?></td><td><?= tien($d['tong_tien']) ?></td><td><?= e($d['trang_thai']) ?></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../includes/footer.php';
