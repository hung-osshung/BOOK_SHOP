<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro(['admin']);
if (la_post()) {
    $id = (int)p('id'); $v = p('v');
    if (in_array($v, ['hoat_dong', 'bi_khoa'], true) && $id !== (int)$u['id'])
        q('UPDATE nguoi_dung SET trang_thai = ? WHERE id = ?', [$v, $id]);
    di('/admin/nguoi_dung.php');
}
$ds = q("SELECT id, email, trang_thai FROM nguoi_dung ORDER BY id")->fetchAll();
