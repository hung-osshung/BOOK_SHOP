<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nhan_vien']);
gv_dam_bao_bang();
$loi = '';

if (la_post()) {
    $id = (int)p('id');
    $v = p('v');
    // chỉ thao tác trên việc được giao cho chính mình
    $gv = $id > 0 ? q('SELECT * FROM giao_viec WHERE id = ? AND nhan_vien_id = ?', [$id, $u['id']])->fetch() : false;

    if ($gv && $v === 'bat_dau') {
        $n = q("UPDATE giao_viec SET trang_thai = 'dang_lam' WHERE id = ? AND nhan_vien_id = ? AND trang_thai = 'moi'", [$id, $u['id']])->rowCount();
        if ($n > 0) {
            ghi_lich_su_xu_ly($u['id'], 'giao_viec', $id, 'bat_dau', $gv['tieu_de']);
            flash_set('success', 'Đã nhận việc #' . $id . '.');
        }
        di('/nhan_vien/viec_duoc_giao.php');

    } elseif ($gv && $v === 'hoan_thanh') {
        $kq = p('ket_qua');
        if ($kq === '' || mb_strlen($kq) > 1000) {
            flash_set('error', 'Hãy ghi kết quả xử lý (tối đa 1000 ký tự).');
        } else {
            $n = q("UPDATE giao_viec SET trang_thai = 'hoan_thanh', ket_qua = ?, ngay_hoan_thanh = NOW()
                    WHERE id = ? AND nhan_vien_id = ? AND trang_thai IN ('moi','dang_lam')", [$kq, $id, $u['id']])->rowCount();
            if ($n > 0) {
                ghi_lich_su_xu_ly($u['id'], 'giao_viec', $id, 'hoan_thanh', $gv['tieu_de']);
                tao_thong_bao($gv['nguoi_giao_id'], 'Nhân viên đã hoàn thành việc được giao',
                    $u['ho_ten'] . ' — ' . $gv['tieu_de'], '/admin/giao_viec.php?nv=' . (int)$u['id']);
                flash_set('success', 'Đã báo hoàn thành việc #' . $id . '.');
            }
        }
        di('/nhan_vien/viec_duoc_giao.php');
    }
    di('/nhan_vien/viec_duoc_giao.php');
}

$tab = g('tab', 'dang_mo');
$tab = in_array($tab, ['dang_mo', 'hoan_thanh', 'tat_ca'], true) ? $tab : 'dang_mo';

$where = 'g.nhan_vien_id = ?';
if ($tab === 'dang_mo')        $where .= " AND g.trang_thai IN ('moi','dang_lam')";
elseif ($tab === 'hoan_thanh') $where .= " AND g.trang_thai = 'hoan_thanh'";

$ds = q("SELECT g.*, ad.ho_ten AS ten_nguoi_giao
    FROM giao_viec g JOIN nguoi_dung ad ON ad.id = g.nguoi_giao_id
    WHERE $where
    ORDER BY (g.trang_thai IN ('moi','dang_lam')) DESC,
             FIELD(g.do_uu_tien, 'cao','trung_binh','thap'),
             g.han_xu_ly IS NULL, g.han_xu_ly ASC, g.id DESC LIMIT 100", [$u['id']])->fetchAll();

$dem = q("SELECT
    COALESCE(SUM(trang_thai IN ('moi','dang_lam')), 0) AS dang_mo,
    COALESCE(SUM(trang_thai = 'hoan_thanh'), 0)        AS hoan_thanh
    FROM giao_viec WHERE nhan_vien_id = ?", [$u['id']])->fetch();
