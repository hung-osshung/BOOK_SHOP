<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);
gv_dam_bao_bang();
$loi = '';
$cu = ['nhan_vien_id' => (int)g('nv'), 'tieu_de' => '', 'noi_dung' => '', 'loai' => 'khac', 'do_uu_tien' => 'trung_binh', 'han_xu_ly' => ''];

/* Danh sách nhân viên đang hoạt động (để chọn người nhận việc) */
$ds_nv = q("SELECT id, ho_ten, email,
        (SELECT COUNT(*) FROM giao_viec g WHERE g.nhan_vien_id = n.id AND g.trang_thai IN ('moi','dang_lam')) AS dang_mo
    FROM nguoi_dung n WHERE vai_tro = 'nhan_vien' AND trang_thai = 'hoat_dong' ORDER BY ho_ten")->fetchAll();

if (la_post()) {
    $v = p('v');

    if ($v === 'tao') {
        $cu = [
            'nhan_vien_id' => (int)p('nhan_vien_id'),
            'tieu_de'      => p('tieu_de'),
            'noi_dung'     => p('noi_dung'),
            'loai'         => p('loai'),
            'do_uu_tien'   => p('do_uu_tien'),
            'han_xu_ly'    => p('han_xu_ly'),
        ];
        $han = null;
        if ($cu['han_xu_ly'] !== '') {
            $t = strtotime($cu['han_xu_ly']);
            $han = $t ? date('Y-m-d H:i:s', $t) : false;
        }
        $nv = $cu['nhan_vien_id'] > 0
            ? q("SELECT id, ho_ten FROM nguoi_dung WHERE id = ? AND vai_tro = 'nhan_vien' AND trang_thai = 'hoat_dong'", [$cu['nhan_vien_id']])->fetch()
            : false;

        if (!$nv) {
            $loi = 'Hãy chọn một nhân viên đang hoạt động.';
        } elseif ($cu['tieu_de'] === '' || mb_strlen($cu['tieu_de']) > 200) {
            $loi = 'Tiêu đề bắt buộc, tối đa 200 ký tự.';
        } elseif (mb_strlen($cu['noi_dung']) > 2000) {
            $loi = 'Nội dung tối đa 2000 ký tự.';
        } elseif (!isset(GV_LOAI[$cu['loai']]) || !isset(GV_UU_TIEN[$cu['do_uu_tien']])) {
            $loi = 'Loại việc hoặc độ ưu tiên không hợp lệ.';
        } elseif ($han === false) {
            $loi = 'Hạn xử lý không hợp lệ.';
        } elseif ($han !== null && strtotime($han) < time()) {
            $loi = 'Hạn xử lý phải ở tương lai.';
        } else {
            q("INSERT INTO giao_viec (nhan_vien_id, nguoi_giao_id, tieu_de, noi_dung, loai, do_uu_tien, han_xu_ly)
               VALUES (?, ?, ?, ?, ?, ?, ?)",
               [$nv['id'], $u['id'], $cu['tieu_de'], $cu['noi_dung'] ?: null, $cu['loai'], $cu['do_uu_tien'], $han]);
            $gv_id = (int)$pdo->lastInsertId();
            ghi_lich_su_xu_ly($u['id'], 'giao_viec', $gv_id, 'giao', $nv['ho_ten'] . ': ' . $cu['tieu_de']);
            tao_thong_bao($nv['id'], 'Bạn được giao việc mới',
                $cu['tieu_de'] . ($han ? ' — hạn ' . date('d/m/Y H:i', strtotime($han)) : ''),
                '/nhan_vien/viec_duoc_giao.php');
            flash_set('success', 'Đã giao việc cho ' . $nv['ho_ten'] . '.');
            di('/admin/giao_viec.php');
        }

    } else {
        $id = (int)p('id');
        $gv = $id > 0 ? q('SELECT * FROM giao_viec WHERE id = ?', [$id])->fetch() : false;

        if ($gv && $v === 'huy' && in_array($gv['trang_thai'], ['moi', 'dang_lam'], true)) {
            q("UPDATE giao_viec SET trang_thai = 'da_huy' WHERE id = ?", [$id]);
            ghi_lich_su_xu_ly($u['id'], 'giao_viec', $id, 'huy', $gv['tieu_de']);
            tao_thong_bao($gv['nhan_vien_id'], 'Một việc được giao đã bị hủy', $gv['tieu_de'], '/nhan_vien/viec_duoc_giao.php?tab=tat_ca');
            flash_set('success', 'Đã hủy việc #' . $id . '.');
        } elseif ($gv && $v === 'xoa' && in_array($gv['trang_thai'], ['hoan_thanh', 'da_huy'], true)) {
            q('DELETE FROM giao_viec WHERE id = ?', [$id]);
            ghi_lich_su_xu_ly($u['id'], 'giao_viec', $id, 'xoa', $gv['tieu_de']);
            flash_set('success', 'Đã xóa việc #' . $id . '.');
        }
        di('/admin/giao_viec.php');
    }
}

/* Bộ lọc danh sách */
$loc_nv = (int)g('nv');
$loc_tt = g('trang_thai');

$where = ['1 = 1'];
$params = [];
if ($loc_nv > 0) { $where[] = 'g.nhan_vien_id = ?'; $params[] = $loc_nv; }
if (isset(GV_TRANG_THAI[$loc_tt])) { $where[] = 'g.trang_thai = ?'; $params[] = $loc_tt; }

$ds = q("SELECT g.*, nv.ho_ten AS ten_nv, nv.email AS email_nv
    FROM giao_viec g JOIN nguoi_dung nv ON nv.id = g.nhan_vien_id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY (g.trang_thai IN ('moi','dang_lam')) DESC, g.han_xu_ly IS NULL, g.han_xu_ly ASC, g.id DESC LIMIT 200", $params)->fetchAll();

/* Số liệu tổng */
$dem = q("SELECT
    COALESCE(SUM(trang_thai = 'moi'), 0)        AS moi,
    COALESCE(SUM(trang_thai = 'dang_lam'), 0)   AS dang_lam,
    COALESCE(SUM(trang_thai = 'hoan_thanh'), 0) AS hoan_thanh,
    COALESCE(SUM(trang_thai IN ('moi','dang_lam') AND han_xu_ly IS NOT NULL AND han_xu_ly < NOW()), 0) AS qua_han
    FROM giao_viec")->fetch();
