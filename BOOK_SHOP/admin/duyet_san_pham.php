<?php
require_once __DIR__ . '/../config/app.php';
$u = yeu_cau_vai_tro(['admin']);
if (la_post()) {
    $id = (int)p('id'); $v = p('v');
    if (in_array($v, ['dang_ban', 'tu_choi'], true))
        q("UPDATE san_pham SET trang_thai = ?, nguoi_duyet_id = ? WHERE id = ? AND trang_thai = 'cho_duyet'", [$v, $u['id'], $id]);
    di('/admin/duyet_san_pham.php');
}
$ds = q("SELECT id, ten, trang_thai FROM san_pham WHERE trang_thai = 'cho_duyet'")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h2>Sách chờ duyệt</h2><table><?php foreach ($ds as $r): ?><tr><td><?= e($r['ten']) ?></td><td><?= e($r['trang_thai']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button name="v" value="dang_ban">Duyệt</button> <button name="v" value="tu_choi">Từ chối</button> </form></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../includes/footer.php';
