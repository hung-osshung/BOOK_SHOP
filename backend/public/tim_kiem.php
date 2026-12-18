<?php
require_once __DIR__ . '/../core/app.php';

$tu          = g('tu');
$danh_muc_id = (int)g('danh_muc');
$gia_min     = g('gia_min') !== '' ? (float)g('gia_min') : null;
$gia_max     = g('gia_max') !== '' ? (float)g('gia_max') : null;
$dinh_dang   = g('dinh_dang');
$tinh_trang  = g('tinh_trang');
$sap_xep     = g('sap_xep', 'moi_nhat');
$truong_id   = (int)g('truong');
$nganh_id    = (int)g('nganh');
$mon_id      = (int)g('mon_hoc');
$sao_min     = (int)g('sao');
$trang       = max(1, (int)g('trang', 1));
$limit       = 24;
$offset      = ($trang - 1) * $limit;

$where = [];
$params = [];

if ($tu !== '') {
    $k = '%' . $tu . '%';
    $where[] = '(s.ten LIKE ? OR s.tac_gia LIKE ? OR s.isbn LIKE ? OR s.nha_xuat_ban LIKE ?
        OR EXISTS (SELECT 1 FROM mon_hoc m WHERE m.id = s.mon_hoc_id AND (m.ma_mon LIKE ? OR m.ten LIKE ?)))';
    $params = array_merge($params, [$k, $k, $k, $k, $k, $k]);
}
if ($danh_muc_id > 0) {
    $where[] = 's.danh_muc_id = ?';
    $params[] = $danh_muc_id;
}
if ($mon_id > 0) {
    $where[] = 's.mon_hoc_id = ?';
    $params[] = $mon_id;
}
if ($nganh_id > 0) {
    $where[] = 's.mon_hoc_id IN (SELECT id FROM mon_hoc WHERE nganh_id = ?)';
    $params[] = $nganh_id;
}
if ($truong_id > 0) {
    $where[] = 's.mon_hoc_id IN (SELECT m.id FROM mon_hoc m JOIN nganh n ON n.id = m.nganh_id WHERE n.truong_id = ?)';
    $params[] = $truong_id;
}
if ($sao_min >= 1 && $sao_min <= 5) {
    $where[] = 's.diem_tb >= ?';
    $params[] = $sao_min;
}

// Lọc theo phiên bản: các điều kiện phải cùng đúng trên một phiên bản còn bán
$loc = [];
if ($gia_min !== null) {
    $loc[] = 'b.gia >= ?';
    $params[] = $gia_min;
}
if ($gia_max !== null) {
    $loc[] = 'b.gia <= ?';
    $params[] = $gia_max;
}
if (in_array($dinh_dang, ['ban_in', 'dien_tu'], true)) {
    $loc[] = 'b.dinh_dang = ?';
    $params[] = $dinh_dang;
}
if (in_array($tinh_trang, ['moi', 'cu'], true)) {
    $loc[] = 'b.tinh_trang = ?';
    $params[] = $tinh_trang;
}
if ($loc) {
    $where[] = "EXISTS (SELECT 1 FROM phien_ban b WHERE b.san_pham_id = s.id AND b.hien_thi = 1
        AND (b.dinh_dang = 'dien_tu' OR b.ton_kho > 0) AND " . implode(' AND ', $loc) . ')';
}

$where_sql = $where ? ' AND ' . implode(' AND ', $where) : '';

$order = match ($sap_xep) {
    'gia_tang'  => 'gia ASC, s.id DESC',
    'gia_giam'  => 'gia DESC, s.id DESC',
    'ban_chay'  => 's.luot_ban DESC, s.id DESC',
    'danh_gia'  => 's.diem_tb DESC, s.luot_ban DESC',
    default     => 's.id DESC',
};

$count_sql = "SELECT COUNT(*)
    FROM san_pham s
    JOIN shop h ON h.id = s.shop_id AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0
    WHERE s.trang_thai = 'dang_ban'
    AND EXISTS (SELECT 1 FROM phien_ban b WHERE b.san_pham_id = s.id AND b.hien_thi = 1
        AND (b.dinh_dang = 'dien_tu' OR b.ton_kho > 0)) $where_sql";
$tong = (int)q($count_sql, $params)->fetchColumn();

$sql = SQL_SP . $where_sql . " ORDER BY $order LIMIT $limit OFFSET $offset";
$sp = q($sql, $params)->fetchAll();

$ds_danh_muc = q("SELECT id, ten FROM danh_muc WHERE hien_thi = 1 ORDER BY ten")->fetchAll();

$ds_truong = q('SELECT id, ten FROM truong ORDER BY ten')->fetchAll();
$ds_nganh  = q('SELECT id, ten FROM nganh WHERE ? = 0 OR truong_id = ? ORDER BY ten', [$truong_id, $truong_id])->fetchAll();
$ds_mon    = q('SELECT m.id, CONCAT(m.ma_mon, \' - \', m.ten) AS ten FROM mon_hoc m JOIN nganh n ON n.id = m.nganh_id
    WHERE (? = 0 OR n.id = ?) AND (? = 0 OR n.truong_id = ?) ORDER BY m.ma_mon', [$nganh_id, $nganh_id, $truong_id, $truong_id])->fetchAll();

$query = $_GET;
unset($query['trang']);
$base_url = BASE . '/public/tim_kiem.php?' . http_build_query($query);
