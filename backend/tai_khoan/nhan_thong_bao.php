<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro();
if (la_post()) {
    $id = (int)p('id');
    if (p('tat_ca') !== '') q('UPDATE thong_bao SET da_doc = 1 WHERE nguoi_dung_id = ?', [$u['id']]);
    else {
        q('UPDATE thong_bao SET da_doc = 1 WHERE id = ? AND nguoi_dung_id = ?', [$id, $u['id']]);
        $lk = (string)q('SELECT lien_ket FROM thong_bao WHERE id = ? AND nguoi_dung_id = ?', [$id, $u['id']])->fetchColumn();
        if (p('mo') !== '' && $lk !== '') di(chuan_hoa_next($lk));
    }
    di('/tai_khoan/thong_bao.php');
}
$tong = (int)q('SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id = ?', [$u['id']])->fetchColumn();
$chua_doc = (int)q('SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id = ? AND da_doc = 0', [$u['id']])->fetchColumn();
$trang = max(1, (int)g('trang', 1));
$ds = q('SELECT * FROM thong_bao WHERE nguoi_dung_id = ? ORDER BY ngay_tao DESC, id DESC LIMIT 10 OFFSET ' . (($trang - 1) * 10), [$u['id']])->fetchAll();