<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);
$loi = '';
$h = q('SELECT * FROM shop WHERE chu_shop_id = ?', [$u['id']])->fetch();
if (!$h && la_post()) {
    if (p('ten') === '' || p('dc') === '') $loi = 'Nhập đủ thông tin';
    else try {
        q('INSERT INTO shop (chu_shop_id, ten_shop, dia_chi_lay_hang) VALUES (?,?,?)', [$u['id'], p('ten'), p('dc')]);
        di('/nguoi_mua/dang_ky_shop.php');
    } catch (PDOException $ex) { $loi = 'Tên Shop đã tồn tại'; }
}
