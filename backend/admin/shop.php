<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro(['admin']);
if (la_post()) {
    $id = (int)p('id'); $v = p('v');
    if (in_array($v, ['hoat_dong', 'tu_choi'], true)) {
        $pdo->beginTransaction();
        $ok = q("UPDATE shop SET trang_thai = ? WHERE id = ? AND trang_thai = 'cho_duyet'", [$v, $id])->rowCount();
        if ($ok && $v === 'hoat_dong') {
            q('INSERT IGNORE INTO vi_shop (shop_id) VALUES (?)', [$id]);
            q("UPDATE nguoi_dung n JOIN shop s ON s.chu_shop_id = n.id SET n.vai_tro = 'nguoi_ban' WHERE s.id = ?", [$id]);
        }
        $pdo->commit();
    }
    di('/admin/shop.php');
}
$ds = q("SELECT id, ten_shop, trang_thai FROM shop WHERE trang_thai = 'cho_duyet'")->fetchAll();
