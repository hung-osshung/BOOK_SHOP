<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nhan_vien', 'admin']);
$la_admin = $u['vai_tro'] === 'admin';

$id = (int)g('id');
$loi = '';

$lay_ticket = fn() => q("SELECT h.*, nd.ho_ten, nd.email, nd.so_dien_thoai, nd.ngay_tao AS nd_ngay_tao,
        nv.ho_ten AS ten_nv
    FROM ho_tro h
    JOIN nguoi_dung nd ON nd.id = h.nguoi_dung_id
    LEFT JOIN nguoi_dung nv ON nv.id = h.nhan_vien_id
    WHERE h.id = ?", [$id])->fetch();

$t = $lay_ticket();
if (!$t) {
    flash_set('error', 'Không tìm thấy yêu cầu hỗ trợ.');
    di('/nhan_vien/ho_tro.php');
}

$link_user = '/tai_khoan/ho_tro_chi_tiet.php?id=' . $id;

if (la_post()) {
    $hanh_dong = p('hanh_dong');
    $cua_toi = (int)$t['nhan_vien_id'] === (int)$u['id'];
    // được xử lý khi: đang xử lý và (là người nhận hoặc là admin)
    $duoc_xu_ly = $t['trang_thai'] === 'dang_xu_ly' && ($cua_toi || $la_admin);

    try {
        if ($hanh_dong === 'nhan') {
            if (!ho_tro_nhan($id, $u)) $loi = 'Yêu cầu đã có người khác nhận hoặc đã đóng.';

        } elseif ($hanh_dong === 'tra_lai') {
            if (!$duoc_xu_ly) throw new Exception('Bạn không giữ yêu cầu này.');
            q("UPDATE ho_tro SET trang_thai = 'moi', nhan_vien_id = NULL, cho_phan_hoi_tu = 'nhan_vien' WHERE id = ?", [$id]);
            ghi_lich_su_xu_ly($u['id'], 'ho_tro', $id, 'tra_lai');
            flash_set('success', 'Đã trả yêu cầu về hàng chờ.');
            di('/nhan_vien/ho_tro.php');

        } elseif ($hanh_dong === 'gui') {
            $nd = p('noi_dung');
            if (!$duoc_xu_ly)            throw new Exception('Hãy nhận xử lý yêu cầu trước khi trả lời.');
            if ($nd === '')              throw new Exception('Nội dung trả lời không được để trống.');
            if (mb_strlen($nd) > 5000)   throw new Exception('Nội dung tối đa 5000 ký tự.');

            $pdo->beginTransaction();
            q('INSERT INTO ho_tro_tin_nhan (ho_tro_id, nguoi_gui_id, noi_dung) VALUES (?, ?, ?)', [$id, $u['id'], $nd]);
            q("UPDATE ho_tro SET cho_phan_hoi_tu = 'khach' WHERE id = ?", [$id]);
            ghi_lich_su_xu_ly($u['id'], 'ho_tro', $id, 'tra_loi', $nd);
            tao_thong_bao($t['nguoi_dung_id'], 'Hỗ trợ đã trả lời bạn', '#' . $id . ' ' . $t['tieu_de'], $link_user);
            $pdo->commit();
            di('/nhan_vien/ho_tro_chi_tiet.php?id=' . $id);

        } elseif ($hanh_dong === 'dong') {
            $duoc_dong = $duoc_xu_ly || ($la_admin && $t['trang_thai'] !== 'da_dong');
            if (!$duoc_dong) throw new Exception('Không thể đóng yêu cầu này.');
            q("UPDATE ho_tro SET trang_thai = 'da_dong', ngay_dong = NOW() WHERE id = ?", [$id]);
            ghi_lich_su_xu_ly($u['id'], 'ho_tro', $id, 'dong');
            tao_thong_bao($t['nguoi_dung_id'], 'Yêu cầu hỗ trợ đã được đóng',
                '#' . $id . ' ' . $t['tieu_de'] . ' — nếu chưa ổn bạn có thể mở lại.', $link_user);
            di('/nhan_vien/ho_tro_chi_tiet.php?id=' . $id);
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $loi = $e->getMessage();
    }

    $t = $lay_ticket();
}

$cua_toi = (int)$t['nhan_vien_id'] === (int)$u['id'];
$duoc_xu_ly = $t['trang_thai'] === 'dang_xu_ly' && ($cua_toi || $la_admin);

$tin_nhan = q("SELECT m.*, nd.ho_ten, nd.vai_tro FROM ho_tro_tin_nhan m
    JOIN nguoi_dung nd ON nd.id = m.nguoi_gui_id
    WHERE m.ho_tro_id = ? ORDER BY m.id ASC", [$id])->fetchAll();

/* Ngữ cảnh cho nhân viên: 5 đơn mua gần nhất của người dùng (chỉ đọc) */
$don_gan_day = q("SELECT dh.id, dh.tong_tien, dh.trang_thai, dh.ngay_tao, s.ten_shop
    FROM don_hang dh
    JOIN dat_hang d ON d.id = dh.dat_hang_id
    JOIN shop s ON s.id = dh.shop_id
    WHERE d.nguoi_mua_id = ? ORDER BY dh.id DESC LIMIT 5", [$t['nguoi_dung_id']])->fetchAll();
