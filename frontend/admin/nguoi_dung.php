<?php
require __DIR__ . '/../../backend/admin/nguoi_dung.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Người dùng</h2><table><?php foreach ($ds as $r): ?><tr><td><?= e($r['email']) ?></td><td><?= e($r['trang_thai']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button name="v" value="bi_khoa">Khóa</button> <button name="v" value="hoat_dong">Mở khóa</button> </form></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../layout/footer.php';
