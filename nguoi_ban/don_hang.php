<?php
require_once __DIR__ . '/../config/app.php';
$u = yeu_cau_vai_tro(['nguoi_ban']);
$h = q("SELECT * FROM shop WHERE chu_shop_id = ? AND trang_thai = 'hoat_dong'", [$u['id']])->fetch();
if (!$h) exit('Shop chưa được duyệt hoặc đang bị khóa');
$buoc = ['cho_xac_nhan' => 'dang_dong_goi', 'dang_dong_goi' => 'dang_giao', 'dang_giao' => 'da_giao'];
if (la_post()) {
    $d = q('SELECT * FROM don_hang WHERE id = ? AND shop_id = ?', [(int)p('id'), $h['id']])->fetch();
    if ($d && isset($buoc[$d['trang_thai']]))
        q('UPDATE don_hang SET trang_thai = ? WHERE id = ? AND trang_thai = ?', [$buoc[$d['trang_thai']], $d['id'], $d['trang_thai']]);
    di('/nguoi_ban/don_hang.php');
}
$ds = q('SELECT * FROM don_hang WHERE shop_id = ? ORDER BY id DESC', [$h['id']])->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h2>Đơn bán</h2><table><?php foreach ($ds as $d): ?><tr><td>#<?= $d['id'] ?></td><td><?= e($d['nguoi_nhan']) ?> - <?= e($d['so_dien_thoai']) ?><br><?= e($d['dia_chi_giao']) ?></td><td><?= e($d['trang_thai']) ?></td>
<td><?php if (isset($buoc[$d['trang_thai']])): ?><form method="post"><?= csrf() ?><button name="id" value="<?= $d['id'] ?>">Chuyển bước</button></form><?php endif; ?></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../includes/footer.php';
