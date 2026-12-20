<?php
// BACKEND - Chat người mua <-> shop. Bảng: hoi_thoai (nguoi_mua_id, shop_id), tin_nhan.
// ?shop=ID      : mở (hoặc tạo) cuộc trò chuyện với shop
// ?hoi_thoai=ID : xem một cuộc trò chuyện
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

// ---- Mở / tạo hội thoại với shop ----
$shopId = (int) g('shop');
if ($shopId > 0) {
    $shop = q("SELECT id, chu_shop_id FROM shop WHERE id = ? AND trang_thai = 'hoat_dong'", [$shopId])->fetch();
    if ($shop && (int) $shop['chu_shop_id'] !== (int) $u['id']) {      // không tự chat với shop của mình
        q('INSERT IGNORE INTO hoi_thoai (nguoi_mua_id, shop_id) VALUES (?, ?)', [$u['id'], $shopId]);
        $ht = q('SELECT id FROM hoi_thoai WHERE nguoi_mua_id = ? AND shop_id = ?', [$u['id'], $shopId])->fetchColumn();
        di('/nguoi_mua/chat.php?hoi_thoai=' . (int) $ht);
    }
    flash_set('error', 'Không thể mở cuộc trò chuyện với shop này');
    di('/nguoi_mua/chat.php');
}

$htId = (int) g('hoi_thoai');

// ---- Gửi tin nhắn ----
if (la_post()) {
    $htId = (int) p('hoi_thoai_id');
    $nd   = mb_substr(p('noi_dung'), 0, 2000);
    $ht   = q('SELECT h.id, s.chu_shop_id, s.ten_shop FROM hoi_thoai h JOIN shop s ON s.id = h.shop_id
               WHERE h.id = ? AND h.nguoi_mua_id = ?', [$htId, $u['id']])->fetch();
    if ($ht && $nd !== '') {
        q('INSERT INTO tin_nhan (hoi_thoai_id, nguoi_gui_id, noi_dung) VALUES (?, ?, ?)', [$htId, $u['id'], $nd]);
        tao_thong_bao($ht['chu_shop_id'], 'Tin nhắn mới từ ' . ($u['ho_ten'] ?? 'khách'), mb_strimwidth($nd, 0, 120, '…', 'UTF-8'), null);
    }
    di('/nguoi_mua/chat.php?hoi_thoai=' . $htId);
}

// ---- Danh sách hội thoại của tôi (với tư cách người mua) ----
$dsHoiThoai = q("SELECT h.id, s.ten_shop,
                        (SELECT t.noi_dung FROM tin_nhan t WHERE t.hoi_thoai_id = h.id ORDER BY t.id DESC LIMIT 1) AS tin_cuoi,
                        (SELECT COUNT(*) FROM tin_nhan t WHERE t.hoi_thoai_id = h.id AND t.nguoi_gui_id <> ? AND t.da_doc = 0) AS chua_doc
                 FROM hoi_thoai h JOIN shop s ON s.id = h.shop_id
                 WHERE h.nguoi_mua_id = ?
                 ORDER BY COALESCE((SELECT MAX(t.id) FROM tin_nhan t WHERE t.hoi_thoai_id = h.id), 0) DESC, h.id DESC",
                [$u['id'], $u['id']])->fetchAll();

// ---- Hội thoại đang mở ----
$hoiThoai = null;
$tinNhan  = [];
if ($htId > 0) {
    $hoiThoai = q('SELECT h.id, s.ten_shop FROM hoi_thoai h JOIN shop s ON s.id = h.shop_id
                   WHERE h.id = ? AND h.nguoi_mua_id = ?', [$htId, $u['id']])->fetch() ?: null;
    if ($hoiThoai) {
        q('UPDATE tin_nhan SET da_doc = 1 WHERE hoi_thoai_id = ? AND nguoi_gui_id <> ?', [$htId, $u['id']]);
        $tinNhan = q('SELECT nguoi_gui_id, noi_dung, ngay_tao FROM (
                         SELECT * FROM tin_nhan WHERE hoi_thoai_id = ? ORDER BY id DESC LIMIT 200) z
                      ORDER BY id ASC', [$htId])->fetchAll();
    }
}
