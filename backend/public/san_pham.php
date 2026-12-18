<?php
require_once __DIR__ . '/../core/app.php';

$id = (int)g('id');
$s = q(
    "SELECT s.*, h.ten_shop, h.diem_tb AS shop_diem, h.id AS shop_id
     FROM san_pham s
     JOIN shop h ON h.id = s.shop_id
     WHERE s.id = ? AND s.trang_thai = 'dang_ban' AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0",
    [$id]
)->fetch();

if (!$s) {
    return;
}

$pb  = q('SELECT * FROM phien_ban WHERE san_pham_id = ? AND hien_thi = 1 ORDER BY dinh_dang, gia', [$s['id']])->fetchAll();
$doc_thu = q(
    "SELECT t.phien_ban_id, t.so_trang_doc_thu FROM tai_lieu_file t
     JOIN phien_ban b ON b.id = t.phien_ban_id
     WHERE b.san_pham_id = ? AND b.hien_thi = 1 AND t.file_doc_thu IS NOT NULL AND t.file_doc_thu <> '' LIMIT 1",
    [$s['id']]
)->fetch();

$anh_list = q('SELECT duong_dan FROM san_pham_anh WHERE san_pham_id = ? ORDER BY id', [$s['id']])->fetchAll(PDO::FETCH_COLUMN);
$anh = $anh_list[0] ?? null;

$danh_gia = q(
    "SELECT dg.*, nd.ho_ten
     FROM danh_gia dg
     JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id
     WHERE dg.san_pham_id = ? AND dg.hien_thi = 1
     ORDER BY dg.ngay_tao DESC LIMIT 20",
    [$s['id']]
)->fetchAll();

$lien_quan = q(
    SQL_SP . ' AND s.id != ? AND (s.danh_muc_id = ? OR s.shop_id = ?)
     GROUP BY s.id, s.ten, s.tac_gia, s.diem_tb, s.luot_ban
     ORDER BY s.luot_ban DESC LIMIT 8',
    [$s['id'], $s['danh_muc_id'], $s['shop_id']]
)->fetchAll();

if (la_post() && isset($_POST['them'])) {
    $u = nguoi_dung();
    if (!$u) {
        yeu_cau_dang_nhap();
    }
    $pb_id = (int)$_POST['them'];
    $check = q('SELECT id FROM phien_ban WHERE id = ? AND san_pham_id = ? AND hien_thi = 1', [$pb_id, $s['id']])->fetch();
    if ($check) {
        $exist = q('SELECT id, so_luong FROM gio_hang WHERE nguoi_dung_id = ? AND phien_ban_id = ?', [$u['id'], $pb_id])->fetch();
        if ($exist) {
            q('UPDATE gio_hang SET so_luong = so_luong + 1 WHERE id = ?', [$exist['id']]);
        } else {
            q('INSERT INTO gio_hang (nguoi_dung_id, phien_ban_id, so_luong) VALUES (?, ?, 1)', [$u['id'], $pb_id]);
        }
        di('/nguoi_mua/gio_hang.php');
    }
}