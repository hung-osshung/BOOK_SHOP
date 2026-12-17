<?php
require_once __DIR__ . '/../core/app.php';

$id = (int)($_GET['id'] ?? 0);
$s = q(
    "SELECT s.*, h.ten_shop
     FROM san_pham s
     JOIN shop h ON h.id = s.shop_id
     WHERE s.id = ? AND s.trang_thai = 'dang_ban' AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0",
    [$id]
)->fetch();

if (!$s) {
    return; // giao diện sẽ báo không tìm thấy
}

$pb  = q('SELECT * FROM phien_ban WHERE san_pham_id = ? AND hien_thi = 1 ORDER BY dinh_dang, gia', [$s['id']])->fetchAll();
$anh = q('SELECT duong_dan FROM san_pham_anh WHERE san_pham_id = ? LIMIT 1', [$s['id']])->fetchColumn();
