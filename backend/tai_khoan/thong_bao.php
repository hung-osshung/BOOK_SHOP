<?php
// backend/tai_khoan/thong_bao.php
// Bảng: thong_bao (id, nguoi_dung_id, tieu_de, noi_dung, lien_ket, da_doc, ngay_tao)

require_once __DIR__ . '/../core/app.php';

$u   = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);
$uid = (int) $u['id'];

$self = BASE . '/tai_khoan/thong_bao.php';

// ---- Xử lý POST (có kiểm tra CSRF trong la_post) ----
if (la_post()) {

    $quay_lai = $self . (((int) g('trang', 0)) > 1 ? '?trang=' . (int) g('trang') : '');

    // XÓA CÁC THÔNG BÁO ĐÃ CHỌN
    if (p('hanh_dong') === 'xoa_chon') {
        $ids = $_POST['ids'] ?? [];
        $ids = is_array($ids) ? array_values(array_unique(array_filter(array_map('intval', $ids), fn($v) => $v > 0))) : [];

        if (!$ids) {
            flash_set('error', 'Bạn chưa chọn thông báo nào để xóa.');
            di($quay_lai);
        }

        // Giới hạn số lượng mỗi lần để tránh câu lệnh quá dài
        $ids = array_slice($ids, 0, 500);
        $cham = implode(',', array_fill(0, count($ids), '?'));

        // Luôn ràng buộc nguoi_dung_id để không xóa nhầm thông báo của người khác
        $stmt = q(
            "DELETE FROM thong_bao WHERE nguoi_dung_id = ? AND id IN ($cham)",
            array_merge([$uid], $ids)
        );

        flash_set('success', 'Đã xóa ' . $stmt->rowCount() . ' thông báo.');
        di($self);
    }

    // XÓA TẤT CẢ THÔNG BÁO (mọi trang) của tài khoản
    if (p('hanh_dong') === 'xoa_tat_ca') {
        $stmt = q('DELETE FROM thong_bao WHERE nguoi_dung_id = ?', [$uid]);
        flash_set('success', 'Đã xóa toàn bộ ' . $stmt->rowCount() . ' thông báo.');
        di($self);
    }

    // Đánh dấu tất cả đã đọc
    if (p('tat_ca') !== '') {
        q('UPDATE thong_bao SET da_doc = 1 WHERE nguoi_dung_id = ?', [$uid]);
        di($self);
    }

    // Đánh dấu 1 thông báo / mở liên kết
    $id = (int) p('id');
    if ($id > 0) {
        $tb = q('SELECT lien_ket FROM thong_bao WHERE id = ? AND nguoi_dung_id = ? LIMIT 1', [$id, $uid])->fetch();
        q('UPDATE thong_bao SET da_doc = 1 WHERE id = ? AND nguoi_dung_id = ?', [$id, $uid]);

        $lk = trim((string) ($tb['lien_ket'] ?? ''));
        // Chỉ cho chuyển hướng tới đường dẫn nội bộ (tránh open-redirect)
        if (p('mo') !== '' && $lk !== '' && $lk[0] === '/' && !str_starts_with($lk, '//')) {
            di($lk);
        }
    }
    di($quay_lai);
}

// ---- Phân trang ----
$limit = 10;

$chua_doc = (int) q('SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id = ? AND da_doc = 0', [$uid])->fetchColumn();
$tong     = (int) q('SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id = ?', [$uid])->fetchColumn();

// Nếu đang ở trang vượt quá số trang hiện có (vd: vừa xóa hết trang cuối) thì lùi về trang cuối
$so_trang = max(1, (int) ceil($tong / $limit));
$trang    = min(max(1, (int) g('trang', 1)), $so_trang);
$offset   = ($trang - 1) * $limit;

$ds = q(
    "SELECT id, tieu_de, noi_dung, lien_ket, da_doc, ngay_tao
     FROM thong_bao
     WHERE nguoi_dung_id = ?
     ORDER BY ngay_tao DESC, id DESC
     LIMIT " . (int) $limit . " OFFSET " . (int) $offset,
    [$uid]
)->fetchAll();