<?php
require_once __DIR__ . '/../core/app.php';

$id = (int)g('id');
$h = q("SELECT * FROM shop WHERE id = ? AND trang_thai = 'hoat_dong'", [$id])->fetch();

if (!$h) {
    return;
}

$sp = q(SQL_SP . ' AND s.shop_id = ? GROUP BY s.id, s.ten, s.tac_gia, s.diem_tb, s.luot_ban ORDER BY s.id DESC', [$h['id']])->fetchAll();
$initial = mb_strtoupper(mb_substr($h['ten_shop'] ?? 'S', 0, 1, 'UTF-8'), 'UTF-8');
$so_sp = count($sp);