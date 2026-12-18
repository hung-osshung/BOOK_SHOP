<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nhan_vien', 'admin']);

/* Nhận yêu cầu ngay từ danh sách */
if (la_post()) {
    $id = (int)p('id');
    if ($id > 0 && p('hanh_dong') === 'nhan') {
        if (ho_tro_nhan($id, $u)) {
            di('/nhan_vien/ho_tro_chi_tiet.php?id=' . $id);
        }
        flash_set('error', 'Yêu cầu đã có người khác nhận.');
    }
    di('/nhan_vien/ho_tro.php');
}

$tab = g('tab', 'chua_nhan');
$tab = in_array($tab, ['chua_nhan', 'cua_toi', 'da_dong', 'tat_ca'], true) ? $tab : 'chua_nhan';
$tu_khoa = g('q');

$where = ['1 = 1'];
$params = [];

if ($tab === 'chua_nhan') {
    $where[] = "h.trang_thai = 'moi' AND h.nhan_vien_id IS NULL";
} elseif ($tab === 'cua_toi') {
    $where[] = "h.trang_thai = 'dang_xu_ly' AND h.nhan_vien_id = ?";
    $params[] = $u['id'];
} elseif ($tab === 'da_dong') {
    $where[] = "h.trang_thai = 'da_dong'";
}

if ($tu_khoa !== '') {
    $where[] = '(h.tieu_de LIKE ? OR nd.ho_ten LIKE ? OR nd.email LIKE ? OR CAST(h.id AS CHAR) = ?)';
    $k = '%' . $tu_khoa . '%';
    array_push($params, $k, $k, $k, ltrim($tu_khoa, '#'));
}

// chưa nhận: cũ nhất trước (FIFO); còn lại: cái đang chờ nhân viên trả lời trước
$order = $tab === 'chua_nhan'
    ? 'h.ngay_tao ASC'
    : "(h.trang_thai = 'dang_xu_ly' AND h.cho_phan_hoi_tu = 'nhan_vien') DESC, h.ngay_cap_nhat DESC";

$ds = q("SELECT h.*, nd.ho_ten, nd.email, nv.ho_ten AS ten_nv,
            (SELECT COUNT(*) FROM ho_tro_tin_nhan m WHERE m.ho_tro_id = h.id) AS so_tin
         FROM ho_tro h
         JOIN nguoi_dung nd ON nd.id = h.nguoi_dung_id
         LEFT JOIN nguoi_dung nv ON nv.id = h.nhan_vien_id
         WHERE " . implode(' AND ', $where) . " ORDER BY $order LIMIT 100", $params)->fetchAll();

$dem = q("SELECT
    SUM(trang_thai = 'moi' AND nhan_vien_id IS NULL) AS chua_nhan,
    SUM(trang_thai = 'dang_xu_ly' AND nhan_vien_id = ?) AS cua_toi
    FROM ho_tro", [$u['id']])->fetch();
