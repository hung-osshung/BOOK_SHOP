<?php
// backend/nguoi_mua/don_hang_hanh_dong.php
// Logic dùng chung cho luồng đơn hàng: trạng thái, lịch sử, xác nhận đã nhận, hủy đơn.
//
// LUỒNG (người bán bấm từng bước ở nguoi_ban/don_hang.php, người mua theo dõi):
//   cho_xac_nhan  : Chờ người bán nhận đơn
//   dang_dong_goi : (1) Đang chuẩn bị hàng
//   dang_giao     : (2) Đang vận chuyển
//   da_giao       : (3) Sắp giao tới bạn  -> người mua bấm "Đã nhận hàng"
//   hoan_thanh    : (4) Đã nhận hàng      -> mở trang đánh giá (có nút X để bỏ qua)

require_once __DIR__ . '/../core/app.php';

const TRANG_THAI_DON = [
    'cho_xac_nhan'  => 'Chờ người bán nhận đơn',
    'dang_dong_goi' => 'Đang chuẩn bị hàng',
    'dang_giao'     => 'Đang vận chuyển',
    'da_giao'       => 'Sắp giao tới bạn',
    'hoan_thanh'    => 'Đã nhận hàng',
    'da_huy'        => 'Đã hủy',
    'tra_hang'      => 'Trả hàng',
];

// 4 giai đoạn hiển thị cho người mua
const GIAI_DOAN_DON = ['dang_dong_goi', 'dang_giao', 'da_giao', 'hoan_thanh'];

function don_ghi_lich_su($don_id, $trang_thai, $ghi_chu = null) {
    q('INSERT INTO lich_su_don_hang (don_hang_id, trang_thai, ghi_chu) VALUES (?, ?, ?)',
        [(int) $don_id, $trang_thai, $ghi_chu]);
}

/** Người mua xác nhận ĐÃ NHẬN HÀNG. Trả về '' nếu thành công, ngược lại là câu báo lỗi. */
function don_xac_nhan_da_nhan($don_id, $uid) {
    global $pdo;
    $don_id = (int) $don_id;
    try {
        $pdo->beginTransaction();

        $d = q('SELECT d.id, d.dat_hang_id, d.trang_thai, h.chu_shop_id
                FROM don_hang d
                JOIN dat_hang x ON x.id = d.dat_hang_id
                JOIN shop h ON h.id = d.shop_id
                WHERE d.id = ? AND x.nguoi_mua_id = ? FOR UPDATE', [$don_id, $uid])->fetch();
        if (!$d) {
            throw new Exception('Không tìm thấy đơn hàng');
        }
        if ($d['trang_thai'] !== 'da_giao') {
            throw new Exception('Chỉ xác nhận đã nhận khi đơn ở bước "Sắp giao tới bạn"');
        }

        q("UPDATE don_hang SET trang_thai = 'hoan_thanh', ngay_hoan_thanh = NOW() WHERE id = ?", [$don_id]);
        don_ghi_lich_su($don_id, 'hoan_thanh', 'Người mua xác nhận đã nhận hàng');

        // Sách điện tử -> vào thư viện của người mua
        q("INSERT IGNORE INTO thu_vien (nguoi_dung_id, phien_ban_id, don_hang_ct_id)
           SELECT ?, ct.phien_ban_id, ct.id
           FROM don_hang_ct ct
           JOIN phien_ban b ON b.id = ct.phien_ban_id
           WHERE ct.don_hang_id = ? AND b.dinh_dang = 'dien_tu'", [$uid, $don_id]);

        // Tăng lượt bán
        q("UPDATE san_pham s
           SET s.luot_ban = s.luot_ban + COALESCE((
               SELECT SUM(ct.so_luong) FROM don_hang_ct ct
               JOIN phien_ban b ON b.id = ct.phien_ban_id
               WHERE ct.don_hang_id = ? AND b.san_pham_id = s.id), 0)
           WHERE s.id IN (SELECT b.san_pham_id FROM don_hang_ct ct
                          JOIN phien_ban b ON b.id = ct.phien_ban_id
                          WHERE ct.don_hang_id = ?)", [$don_id, $don_id]);

        // COD: khi mọi đơn con của lần đặt đã xong -> coi như đã thanh toán
        $con = (int) q("SELECT COUNT(*) FROM don_hang WHERE dat_hang_id = ?
                        AND trang_thai IN ('cho_xac_nhan','dang_dong_goi','dang_giao','da_giao')",
                        [$d['dat_hang_id']])->fetchColumn();
        if ($con === 0) {
            q("UPDATE dat_hang SET trang_thai_tt = 'da_thanh_toan'
               WHERE id = ? AND phuong_thuc = 'cod' AND trang_thai_tt = 'chua_thanh_toan'", [$d['dat_hang_id']]);
        }

        tao_thong_bao($d['chu_shop_id'], 'Khách đã nhận đơn #' . $don_id,
            'Người mua đã xác nhận nhận hàng. Đơn hàng hoàn thành.', '/nguoi_ban/don_hang.php');

        $pdo->commit();
        return '';
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('Lỗi xác nhận nhận hàng: ' . $e->getMessage());
        return $e instanceof PDOException ? 'Lỗi hệ thống, hãy thử lại' : $e->getMessage();
    }
}

/** Người mua hủy đơn — chỉ khi người bán CHƯA nhận đơn. Trả về '' nếu thành công. */
function don_huy($don_id, $uid, $ly_do = '') {
    global $pdo;
    $don_id = (int) $don_id;
    $ly_do  = mb_substr(trim((string) $ly_do), 0, 255);
    try {
        $pdo->beginTransaction();

        $d = q('SELECT d.id, d.dat_hang_id, d.trang_thai, h.chu_shop_id
                FROM don_hang d
                JOIN dat_hang x ON x.id = d.dat_hang_id
                JOIN shop h ON h.id = d.shop_id
                WHERE d.id = ? AND x.nguoi_mua_id = ? FOR UPDATE', [$don_id, $uid])->fetch();
        if (!$d) {
            throw new Exception('Không tìm thấy đơn hàng');
        }
        if ($d['trang_thai'] !== 'cho_xac_nhan') {
            throw new Exception('Người bán đã nhận đơn nên không thể hủy');
        }

        q("UPDATE don_hang SET trang_thai = 'da_huy', ly_do_huy = ? WHERE id = ?",
            [$ly_do !== '' ? $ly_do : 'Người mua hủy đơn', $don_id]);
        don_ghi_lich_su($don_id, 'da_huy', $ly_do !== '' ? $ly_do : 'Người mua hủy đơn');

        // Hoàn lại tồn kho sách in
        q("UPDATE phien_ban b
           JOIN don_hang_ct ct ON ct.phien_ban_id = b.id
           SET b.ton_kho = b.ton_kho + ct.so_luong
           WHERE ct.don_hang_id = ? AND b.dinh_dang = 'ban_in' AND b.ton_kho IS NOT NULL", [$don_id]);

        // Tất cả đơn con đều hủy -> hủy luôn lần đặt hàng
        $con = (int) q("SELECT COUNT(*) FROM don_hang WHERE dat_hang_id = ? AND trang_thai <> 'da_huy'",
                        [$d['dat_hang_id']])->fetchColumn();
        if ($con === 0) {
            q("UPDATE dat_hang SET trang_thai_tt = 'da_huy' WHERE id = ?", [$d['dat_hang_id']]);
        }

        tao_thong_bao($d['chu_shop_id'], 'Đơn #' . $don_id . ' đã bị hủy',
            'Người mua đã hủy đơn trước khi bạn nhận.', '/nguoi_ban/don_hang.php');

        $pdo->commit();
        return '';
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('Lỗi hủy đơn: ' . $e->getMessage());
        return $e instanceof PDOException ? 'Lỗi hệ thống, hãy thử lại' : $e->getMessage();
    }
}

/** Xử lý POST hành động trên đơn (dùng cho cả trang danh sách và chi tiết). */
function don_xu_ly_post($uid, $quay_lai) {
    if (!la_post()) return;
    $id = (int) p('id');
    $hd = p('hanh_dong');

    if ($hd === 'nhan_hang') {
        $l = don_xac_nhan_da_nhan($id, $uid);
        if ($l === '') {
            flash_set('success', 'Cảm ơn bạn! Đơn #' . $id . ' đã hoàn thành. Hãy dành chút thời gian đánh giá sản phẩm nhé.');
            di('/nguoi_mua/danh_gia.php?don=' . $id);   // trang đánh giá (có nút X)
        }
        flash_set('error', $l);
    } elseif ($hd === 'huy') {
        $l = don_huy($id, $uid, p('ly_do'));
        flash_set($l === '' ? 'success' : 'error', $l === '' ? 'Đã hủy đơn #' . $id : $l);
    }
    di($quay_lai);
}

/** HTML thanh tiến trình 4 giai đoạn (CSS nhúng 1 lần). */
function don_tracker_html($trang_thai) {
    static $da_css = false;
    $css = '';
    if (!$da_css) {
        $da_css = true;
        $css = '<style>
.trk{list-style:none;display:flex;gap:0;margin:14px 0;padding:0}
.trk li{flex:1;text-align:center;position:relative;font-size:13px;color:#94a3b8}
.trk li::before{content:"";display:block;width:26px;height:26px;line-height:26px;margin:0 auto 6px;border-radius:50%;background:#e2e8f0;color:#fff;font-weight:700}
.trk li::after{content:"";position:absolute;top:12px;left:calc(50% + 15px);right:calc(-50% + 15px);height:3px;background:#e2e8f0}
.trk li:last-child::after{display:none}
.trk li.done{color:#166534}.trk li.done::before{content:"✓";background:#22c55e}.trk li.done::after{background:#22c55e}
.trk li.now{color:#1d4ed8;font-weight:700}.trk li.now::before{content:"●";background:#2563eb}
.trk-note{margin:10px 0;padding:10px 14px;border-radius:8px;background:#fef9c3;color:#854d0e;font-size:14px}
.trk-huy{margin:10px 0;padding:10px 14px;border-radius:8px;background:#fee2e2;color:#991b1b;font-size:14px}
</style>';
    }

    if ($trang_thai === 'da_huy') {
        return $css . '<div class="trk-huy">Đơn hàng đã bị hủy</div>';
    }
    if ($trang_thai === 'tra_hang') {
        return $css . '<div class="trk-huy">Đơn hàng đang trong quy trình trả hàng</div>';
    }

    $nhan = ['Đang chuẩn bị hàng', 'Đang vận chuyển', 'Sắp giao tới bạn', 'Đã nhận hàng'];
    $idx  = array_search($trang_thai, GIAI_DOAN_DON, true);
    $cur  = $idx === false ? -1 : (int) $idx;     // -1: người bán chưa nhận đơn

    $out = $css;
    if ($cur === -1) {
        $out .= '<div class="trk-note">⏳ Đơn hàng đã gửi, đang chờ người bán nhận đơn.</div>';
    }
    $out .= '<ol class="trk">';
    foreach ($nhan as $i => $t) {
        $cls = '';
        if ($cur === 3 || $i < $cur) $cls = 'done';
        elseif ($i === $cur)         $cls = 'now';
        $out .= '<li class="' . $cls . '">' . e($t) . '</li>';
    }
    return $out . '</ol>';
}
