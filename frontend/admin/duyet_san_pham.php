<?php
require __DIR__ . '/../../backend/admin/duyet_san_pham.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Sách chờ duyệt</h2><table><?php foreach ($ds as $r): ?><tr><td><?= e($r['ten']) ?></td><td><?= e($r['trang_thai']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button name="v" value="dang_ban">Duyệt</button> <button name="v" value="tu_choi">Từ chối</button> </form></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../layout/footer.php';
