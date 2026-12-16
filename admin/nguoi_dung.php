<?php
require_once __DIR__ . '/../config/app.php';
$u = yeu_cau_vai_tro(['admin']);
if (la_post()) {
    $id = (int)p('id'); $v = p('v');
    if (in_array($v, ['hoat_dong', 'bi_khoa'], true) && $id !== (int)$u['id'])
        q('UPDATE nguoi_dung SET trang_thai = ? WHERE id = ?', [$v, $id]);
    di('/admin/nguoi_dung.php');
}
$ds = q("SELECT id, email, trang_thai FROM nguoi_dung ORDER BY id")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h2>Người dùng</h2><table><?php foreach ($ds as $r): ?><tr><td><?= e($r['email']) ?></td><td><?= e($r['trang_thai']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button name="v" value="bi_khoa">Khóa</button> <button name="v" value="hoat_dong">Mở khóa</button> </form></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../includes/footer.php';
