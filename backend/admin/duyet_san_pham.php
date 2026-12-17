<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro(['admin']);
if (la_post()) {
    $id = (int)p('id'); $v = p('v');
    if (in_array($v, ['dang_ban', 'tu_choi'], true))
        q("UPDATE san_pham SET trang_thai = ?, nguoi_duyet_id = ? WHERE id = ? AND trang_thai = 'cho_duyet'", [$v, $u['id'], $id]);
    di('/admin/duyet_san_pham.php');
}
$ds = q("SELECT id, ten, trang_thai FROM san_pham WHERE trang_thai = 'cho_duyet'")->fetchAll();
