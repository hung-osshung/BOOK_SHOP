<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro();
$id = (int)g('id');
$loi = '';

// chỉ xem được yêu cầu của chính mình
$lay_ticket = fn() => q('SELECT h.*, nv.ho_ten AS ten_nv FROM ho_tro h
    LEFT JOIN nguoi_dung nv ON nv.id = h.nhan_vien_id
    WHERE h.id = ? AND h.nguoi_dung_id = ?', [$id, $u['id']])->fetch();

$t = $lay_ticket();
if (!$t) {
    flash_set('error', 'Không tìm thấy yêu cầu hỗ trợ.');
    di('/tai_khoan/ho_tro.php');
}

if (la_post()) {
    $hanh_dong = p('hanh_dong');
    try {
        if ($hanh_dong === 'gui') {
            $nd = p('noi_dung');
            if ($t['trang_thai'] === 'da_dong')  throw new Exception('Yêu cầu đã đóng. Hãy mở lại để tiếp tục.');
            if ($nd === '')                      throw new Exception('Nội dung không được để trống.');
            if (mb_strlen($nd) > 5000)           throw new Exception('Nội dung tối đa 5000 ký tự.');

            $pdo->beginTransaction();
            q('INSERT INTO ho_tro_tin_nhan (ho_tro_id, nguoi_gui_id, noi_dung) VALUES (?, ?, ?)', [$id, $u['id'], $nd]);
            q("UPDATE ho_tro SET cho_phan_hoi_tu = 'nhan_vien' WHERE id = ?", [$id]);
            if ($t['nhan_vien_id']) {
                tao_thong_bao($t['nhan_vien_id'], 'Người dùng đã trả lời yêu cầu #' . $id, $t['tieu_de'],
                    '/nhan_vien/ho_tro_chi_tiet.php?id=' . $id);
            }
            $pdo->commit();

        } elseif ($hanh_dong === 'dong') {
            if ($t['trang_thai'] !== 'da_dong') {
                q("UPDATE ho_tro SET trang_thai = 'da_dong', ngay_dong = NOW() WHERE id = ?", [$id]);
                if ($t['nhan_vien_id']) {
                    tao_thong_bao($t['nhan_vien_id'], 'Người dùng đã đóng yêu cầu #' . $id, $t['tieu_de'],
                        '/nhan_vien/ho_tro_chi_tiet.php?id=' . $id);
                }
            }

        } elseif ($hanh_dong === 'mo_lai') {
            if ($t['trang_thai'] !== 'da_dong') throw new Exception('Yêu cầu chưa đóng.');
            $dang_mo = (int)q("SELECT COUNT(*) FROM ho_tro WHERE nguoi_dung_id = ? AND trang_thai <> 'da_dong'", [$u['id']])->fetchColumn();
            if ($dang_mo >= HO_TRO_TOI_DA_DANG_MO) throw new Exception('Bạn đang có quá nhiều yêu cầu chưa đóng.');

            // nếu nhân viên cũ còn hoạt động thì giao lại cho họ, không thì về hàng chờ
            $nv_ok = $t['nhan_vien_id'] ? q("SELECT 1 FROM nguoi_dung WHERE id = ? AND trang_thai = 'hoat_dong'
                        AND vai_tro IN ('nhan_vien','admin')", [$t['nhan_vien_id']])->fetchColumn() : false;
            if ($nv_ok) {
                q("UPDATE ho_tro SET trang_thai = 'dang_xu_ly', ngay_dong = NULL, cho_phan_hoi_tu = 'nhan_vien' WHERE id = ?", [$id]);
                tao_thong_bao($t['nhan_vien_id'], 'Người dùng mở lại yêu cầu #' . $id, $t['tieu_de'],
                    '/nhan_vien/ho_tro_chi_tiet.php?id=' . $id);
            } else {
                q("UPDATE ho_tro SET trang_thai = 'moi', nhan_vien_id = NULL, ngay_dong = NULL, cho_phan_hoi_tu = 'nhan_vien' WHERE id = ?", [$id]);
            }
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $loi = $e->getMessage();
    }
    if ($loi === '') di('/tai_khoan/ho_tro_chi_tiet.php?id=' . $id);
    $t = $lay_ticket();
}

$tin_nhan = q('SELECT m.*, nd.ho_ten, nd.vai_tro FROM ho_tro_tin_nhan m
    JOIN nguoi_dung nd ON nd.id = m.nguoi_gui_id WHERE m.ho_tro_id = ? ORDER BY m.id ASC', [$id])->fetchAll();
