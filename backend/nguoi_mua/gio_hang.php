<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);
if (la_post()) {
    if ($id = (int)p('them')) q("INSERT INTO gio_hang (nguoi_dung_id, phien_ban_id) SELECT ?, id FROM phien_ban WHERE id = ? AND dinh_dang = 'ban_in' AND ton_kho > 0
        ON DUPLICATE KEY UPDATE so_luong = so_luong + 1", [$u['id'], $id]);
    if ($id = (int)p('xoa')) q('DELETE FROM gio_hang WHERE id = ? AND nguoi_dung_id = ?', [$id, $u['id']]);
    di('/nguoi_mua/gio_hang.php');
}
$ds = q('SELECT g.id, g.so_luong, b.gia, s.ten FROM gio_hang g JOIN phien_ban b ON b.id = g.phien_ban_id
    JOIN san_pham s ON s.id = b.san_pham_id WHERE g.nguoi_dung_id = ?', [$u['id']])->fetchAll();
