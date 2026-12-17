<?php
require __DIR__ . '/../../backend/admin/shop.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Shop chờ duyệt</h2><table><?php foreach ($ds as $r): ?><tr><td><?= e($r['ten_shop']) ?></td><td><?= e($r['trang_thai']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button name="v" value="hoat_dong">Duyệt</button> <button name="v" value="tu_choi">Từ chối</button> </form></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../layout/footer.php';
