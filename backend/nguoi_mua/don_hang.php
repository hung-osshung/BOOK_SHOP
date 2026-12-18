<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);
$ds = q('SELECT d.* FROM don_hang d JOIN dat_hang x ON x.id = d.dat_hang_id WHERE x.nguoi_mua_id = ? ORDER BY d.id DESC', [$u['id']])->fetchAll();
