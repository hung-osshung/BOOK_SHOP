<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);

// Khóa hoặc mở khóa tài khoản
if (la_post()) {
    $id = (int)p('id');
    $trang_thai = p('v');

    if (
        $id > 0 &&
        $id !== (int)$u['id'] &&
        in_array($trang_thai, ['hoat_dong', 'bi_khoa'], true)
    ) {
        q(
            "UPDATE nguoi_dung SET trang_thai = ? WHERE id = ?",
            [$trang_thai, $id]
        );

        if ($trang_thai === 'bi_khoa') {
            ho_tro_tra_ve_hang_doi($id);   // nhân viên bị khóa → trả ticket về hàng chờ
        }
    }

    di('/admin/nguoi_dung.php');
}

// Nhận bộ lọc
$tu_khoa = trim($_GET['tu_khoa'] ?? '');
$vai_tro = $_GET['vai_tro'] ?? '';
$trang_thai = $_GET['trang_thai'] ?? '';

$sql = "SELECT id, ho_ten, email, so_dien_thoai,
               vai_tro, trang_thai, ngay_tao
        FROM nguoi_dung
        WHERE 1 = 1";

$params = [];

if ($tu_khoa !== '') {
    $sql .= " AND (ho_ten LIKE ? OR email LIKE ?)";
    $params[] = "%$tu_khoa%";
    $params[] = "%$tu_khoa%";
}

if (in_array($vai_tro, ['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin'], true)) {
    $sql .= " AND vai_tro = ?";
    $params[] = $vai_tro;
}

if (in_array($trang_thai, ['hoat_dong', 'bi_khoa'], true)) {
    $sql .= " AND trang_thai = ?";
    $params[] = $trang_thai;
}

$sql .= " ORDER BY id DESC";

$ds = q($sql, $params)->fetchAll();