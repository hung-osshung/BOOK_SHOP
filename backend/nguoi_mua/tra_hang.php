<?php
// BACKEND - Yêu cầu trả hàng của người mua.
// Điều kiện: sản phẩm thuộc đơn của mình, đơn ĐÃ NHẬN HÀNG (hoan_thanh), còn trong thời hạn (cau_hinh.ngay_cho_tra_hang),
// chưa có yêu cầu trả đang xử lý. Có thể đính kèm 1 ảnh minh chứng.
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);
$nguoiDungId = (int) $u['id'];

$loi = null;
$thongBao = null;
$soNgayTraHang = 7;

try {
    $v = q('SELECT gia_tri FROM cau_hinh WHERE khoa = ? LIMIT 1', ['ngay_cho_tra_hang'])->fetchColumn();
    if ($v !== false && $v !== null) $soNgayTraHang = max(0, (int) $v);
} catch (Throwable $e) {
    error_log('Lỗi đọc cấu hình trả hàng: ' . $e->getMessage());
}

/** Lưu ảnh minh chứng an toàn. Trả về [đường dẫn tương đối|null, lỗi|null]. */
function luu_minh_chung_tra_hang($f) {
    if (!isset($f) || $f['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    if ($f['error'] !== UPLOAD_ERR_OK) return [null, 'Tải ảnh minh chứng thất bại, hãy thử lại'];
    if ($f['size'] > 3 * 1024 * 1024) return [null, 'Ảnh minh chứng tối đa 3MB'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) return [null, 'Ảnh minh chứng chỉ nhận JPG, PNG hoặc WEBP'];
    $dir = dirname(__DIR__, 2) . '/uploads/tra_hang';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) return [null, 'Không lưu được ảnh minh chứng'];
    $ten = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $ten)) return [null, 'Không lưu được ảnh minh chứng'];
    return ['tra_hang/' . $ten, null];
}

if (la_post()) {
    $ctId  = (int) p('don_hang_ct_id');
    $lyDo  = mb_substr(p('ly_do'), 0, 255);

    if ($ctId <= 0 || $lyDo === '') {
        $loi = 'Vui lòng chọn sản phẩm và nhập lý do trả hàng.';
    } else {
        try {
            $r = q("SELECT ct.id, ct.don_gia, ct.so_luong, d.trang_thai, d.ngay_tao, d.ngay_hoan_thanh, h.chu_shop_id
                    FROM don_hang_ct ct
                    JOIN don_hang d ON d.id = ct.don_hang_id
                    JOIN dat_hang x ON x.id = d.dat_hang_id
                    JOIN shop h ON h.id = d.shop_id
                    WHERE ct.id = ? AND x.nguoi_mua_id = ? LIMIT 1", [$ctId, $nguoiDungId])->fetch();

            if (!$r) {
                $loi = 'Không tìm thấy sản phẩm trong đơn hàng của bạn.';
            } elseif ($r['trang_thai'] !== 'hoan_thanh') {
                $loi = 'Chỉ trả hàng được sau khi bạn đã nhận hàng.';
            } elseif (time() > strtotime(($r['ngay_hoan_thanh'] ?: $r['ngay_tao']) . ' +' . $soNgayTraHang . ' days')) {
                $loi = 'Đã hết thời hạn yêu cầu trả hàng (' . $soNgayTraHang . ' ngày).';
            } elseif (q("SELECT 1 FROM tra_hang WHERE don_hang_ct_id = ? AND trang_thai NOT IN ('tu_choi','shop_tu_choi','da_hoan_tien') LIMIT 1", [$ctId])->fetch()) {
                $loi = 'Sản phẩm này đã có yêu cầu trả hàng đang được xử lý.';
            } else {
                [$minhChung, $loiUp] = luu_minh_chung_tra_hang($_FILES['minh_chung'] ?? null);
                if ($loiUp) {
                    $loi = $loiUp;
                } else {
                    q("INSERT INTO tra_hang (don_hang_ct_id, ly_do, minh_chung, so_tien_hoan, trang_thai)
                       VALUES (?, ?, ?, ?, 'cho_shop')",
                       [$ctId, $lyDo, $minhChung, (float) $r['don_gia'] * (int) $r['so_luong']]);
                    tao_thong_bao($r['chu_shop_id'], 'Có yêu cầu trả hàng mới', 'Lý do: ' . mb_strimwidth($lyDo, 0, 100, '…', 'UTF-8'), null);
                    flash_set('success', 'Gửi yêu cầu trả hàng thành công. Shop sẽ phản hồi sớm.');
                    di('/nguoi_mua/tra_hang.php');
                }
            }
        } catch (Throwable $e) {
            error_log('Lỗi gửi yêu cầu trả hàng: ' . $e->getMessage());
            $loi = 'Không thể gửi yêu cầu trả hàng. Vui lòng thử lại.';
        }
    }
}

// Sản phẩm đủ điều kiện trả
$dsDonHangTra = [];
// Yêu cầu trả hàng đã gửi
$dsYeuCau = [];
try {
    $dsDonHangTra = q("SELECT ct.id AS don_hang_ct_id, ct.don_hang_id, ct.ten_san_pham, ct.so_luong, ct.don_gia,
                              d.trang_thai, d.ngay_tao, d.ngay_hoan_thanh
                       FROM don_hang_ct ct
                       JOIN don_hang d ON d.id = ct.don_hang_id
                       JOIN dat_hang x ON x.id = d.dat_hang_id
                       WHERE x.nguoi_mua_id = ?
                         AND d.trang_thai = 'hoan_thanh'
                         AND DATE_ADD(COALESCE(d.ngay_hoan_thanh, d.ngay_tao), INTERVAL " . (int) $soNgayTraHang . " DAY) >= NOW()
                         AND NOT EXISTS (SELECT 1 FROM tra_hang th WHERE th.don_hang_ct_id = ct.id
                                         AND th.trang_thai NOT IN ('tu_choi','shop_tu_choi','da_hoan_tien'))
                       ORDER BY d.id DESC, ct.id ASC", [$nguoiDungId])->fetchAll();

    $dsYeuCau = q("SELECT th.id, th.ly_do, th.so_tien_hoan, th.trang_thai, th.phan_hoi_shop, th.ngay_tao,
                          ct.ten_san_pham, ct.don_hang_id
                   FROM tra_hang th
                   JOIN don_hang_ct ct ON ct.id = th.don_hang_ct_id
                   JOIN don_hang d ON d.id = ct.don_hang_id
                   JOIN dat_hang x ON x.id = d.dat_hang_id
                   WHERE x.nguoi_mua_id = ?
                   ORDER BY th.id DESC LIMIT 30", [$nguoiDungId])->fetchAll();
} catch (Throwable $e) {
    error_log('Lỗi lấy danh sách trả hàng: ' . $e->getMessage());
    $loi = $loi ?: 'Không thể tải danh sách sản phẩm đủ điều kiện trả hàng.';
}
