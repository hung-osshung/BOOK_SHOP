<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);
$loi = '';
$cu = ['ho_ten' => '', 'email' => '', 'so_dien_thoai' => ''];

if (la_post()) {
    $v = p('v');

    if ($v === 'tao') {
        $cu = ['ho_ten' => p('ho_ten'), 'email' => strtolower(p('email')), 'so_dien_thoai' => p('so_dien_thoai')];
        $mk = (string)($_POST['mat_khau'] ?? '');
        $manh = do_manh_mat_khau($mk);

        if ($cu['ho_ten'] === '' || mb_strlen($cu['ho_ten']) > 100) {
            $loi = 'Họ tên bắt buộc, tối đa 100 ký tự.';
        } elseif (!filter_var($cu['email'], FILTER_VALIDATE_EMAIL)) {
            $loi = 'Email không hợp lệ.';
        } elseif ($cu['so_dien_thoai'] !== '' && !preg_match('/^[0-9]{9,15}$/', $cu['so_dien_thoai'])) {
            $loi = 'Số điện thoại không hợp lệ.';
        } elseif (!$manh['ok']) {
            $loi = 'Mật khẩu ' . $manh['msg'] . '.';
        } elseif (q('SELECT 1 FROM nguoi_dung WHERE email = ?', [$cu['email']])->fetchColumn()) {
            $loi = 'Email này đã tồn tại.';
        } elseif ($cu['so_dien_thoai'] !== '' && q('SELECT 1 FROM nguoi_dung WHERE so_dien_thoai = ?', [$cu['so_dien_thoai']])->fetchColumn()) {
            $loi = 'Số điện thoại này đã tồn tại.';
        } else {
            q("INSERT INTO nguoi_dung (ho_ten, email, so_dien_thoai, mat_khau, vai_tro) VALUES (?, ?, ?, ?, 'nhan_vien')",
                [$cu['ho_ten'], $cu['email'], $cu['so_dien_thoai'] ?: null, password_hash($mk, PASSWORD_DEFAULT)]);
            ghi_lich_su_xu_ly($u['id'], 'nhan_vien', (int)$pdo->lastInsertId(), 'tao_nhan_vien', $cu['email']);
            flash_set('success', 'Đã tạo tài khoản nhân viên ' . $cu['email']);
            di('/admin/nhan_vien.php');
        }

    } else {
        $id = (int)p('id');
        // chỉ thao tác trên tài khoản đang là nhân viên
        $nv = $id > 0 ? q("SELECT id, email FROM nguoi_dung WHERE id = ? AND vai_tro = 'nhan_vien'", [$id])->fetch() : false;

        if ($nv) {
            if ($v === 'bi_khoa') {
                q("UPDATE nguoi_dung SET trang_thai = 'bi_khoa' WHERE id = ?", [$id]);
                $n = ho_tro_tra_ve_hang_doi($id);
                ghi_lich_su_xu_ly($u['id'], 'nhan_vien', $id, 'khoa', $n . ' yêu cầu trả về hàng chờ');
            } elseif ($v === 'hoat_dong') {
                q("UPDATE nguoi_dung SET trang_thai = 'hoat_dong' WHERE id = ?", [$id]);
                ghi_lich_su_xu_ly($u['id'], 'nhan_vien', $id, 'mo_khoa');
            } elseif ($v === 'ha_cap') {   // thôi làm nhân viên → người mua thường
                q("UPDATE nguoi_dung SET vai_tro = 'nguoi_mua' WHERE id = ?", [$id]);
                $n = ho_tro_tra_ve_hang_doi($id);
                ghi_lich_su_xu_ly($u['id'], 'nhan_vien', $id, 'ha_cap', $n . ' yêu cầu trả về hàng chờ');
            }
        }
        di('/admin/nhan_vien.php');
    }
}

/* Hiệu suất 30 ngày gần nhất của từng nhân viên (từ nhật ký xử lý) */
$ds = q("SELECT n.id, n.ho_ten, n.email, n.so_dien_thoai, n.trang_thai, n.ngay_tao,
    (SELECT COUNT(*) FROM lich_su_xu_ly l WHERE l.admin_id = n.id AND l.loai_doi_tuong = 'san_pham'
        AND l.ngay_tao >= NOW() - INTERVAL 30 DAY) AS sp,
    (SELECT COUNT(*) FROM lich_su_xu_ly l WHERE l.admin_id = n.id AND l.loai_doi_tuong = 'shop'
        AND l.ngay_tao >= NOW() - INTERVAL 30 DAY) AS shop,
    (SELECT COUNT(*) FROM lich_su_xu_ly l WHERE l.admin_id = n.id AND l.loai_doi_tuong IN ('bao_cao','danh_gia')
        AND l.ngay_tao >= NOW() - INTERVAL 30 DAY) AS kiem_duyet,
    (SELECT COUNT(*) FROM lich_su_xu_ly l WHERE l.admin_id = n.id AND l.loai_doi_tuong = 'ho_tro'
        AND l.hanh_dong = 'dong' AND l.ngay_tao >= NOW() - INTERVAL 30 DAY) AS ho_tro_dong,
    (SELECT COUNT(*) FROM ho_tro h WHERE h.nhan_vien_id = n.id AND h.trang_thai = 'dang_xu_ly') AS dang_giu
    FROM nguoi_dung n WHERE n.vai_tro = 'nhan_vien' ORDER BY n.trang_thai, n.id DESC")->fetchAll();
