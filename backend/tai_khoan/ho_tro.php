<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro();   // mọi vai trò đã đăng nhập
$loi = '';
$cu = ['tieu_de' => '', 'loai' => 'khac', 'don_hang_id' => '', 'noi_dung' => ''];

if (la_post()) {
    $cu = [
        'tieu_de'     => p('tieu_de'),
        'loai'        => p('loai'),
        'don_hang_id' => p('don_hang_id'),
        'noi_dung'    => p('noi_dung'),
    ];
    $don_id = ctype_digit($cu['don_hang_id']) ? (int)$cu['don_hang_id'] : 0;

    if ($cu['tieu_de'] === '' || mb_strlen($cu['tieu_de']) > 200) {
        $loi = 'Tiêu đề bắt buộc, tối đa 200 ký tự.';
    } elseif (!isset(HO_TRO_LOAI[$cu['loai']])) {
        $loi = 'Loại vấn đề không hợp lệ.';
    } elseif ($cu['noi_dung'] === '' || mb_strlen($cu['noi_dung']) > 5000) {
        $loi = 'Nội dung bắt buộc, tối đa 5000 ký tự.';
    } else {
        $dang_mo = (int)q("SELECT COUNT(*) FROM ho_tro WHERE nguoi_dung_id = ? AND trang_thai <> 'da_dong'", [$u['id']])->fetchColumn();
        if ($dang_mo >= HO_TRO_TOI_DA_DANG_MO) {
            $loi = 'Bạn đang có ' . $dang_mo . ' yêu cầu chưa đóng. Vui lòng đợi xử lý xong hoặc đóng bớt trước khi gửi thêm.';
        }
    }

    // mã đơn (nếu có) phải là đơn của chính người dùng này
    if ($loi === '' && $don_id > 0) {
        $hop_le = q('SELECT 1 FROM don_hang dh JOIN dat_hang d ON d.id = dh.dat_hang_id
                     WHERE dh.id = ? AND d.nguoi_mua_id = ?', [$don_id, $u['id']])->fetchColumn();
        if (!$hop_le) $loi = 'Mã đơn hàng không thuộc tài khoản của bạn.';
    }

    if ($loi === '') {
        $pdo->beginTransaction();
        try {
            q('INSERT INTO ho_tro (nguoi_dung_id, tieu_de, loai, don_hang_id) VALUES (?, ?, ?, ?)',
                [$u['id'], $cu['tieu_de'], $cu['loai'], $don_id > 0 ? $don_id : null]);
            $id = (int)$pdo->lastInsertId();
            q('INSERT INTO ho_tro_tin_nhan (ho_tro_id, nguoi_gui_id, noi_dung) VALUES (?, ?, ?)', [$id, $u['id'], $cu['noi_dung']]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        flash_set('success', 'Đã gửi yêu cầu hỗ trợ. Nhân viên sẽ phản hồi sớm.');
        di('/tai_khoan/ho_tro_chi_tiet.php?id=' . $id);
    }
}

$ds = q('SELECT h.*, nv.ho_ten AS ten_nv FROM ho_tro h
         LEFT JOIN nguoi_dung nv ON nv.id = h.nhan_vien_id
         WHERE h.nguoi_dung_id = ? ORDER BY h.ngay_cap_nhat DESC', [$u['id']])->fetchAll();
