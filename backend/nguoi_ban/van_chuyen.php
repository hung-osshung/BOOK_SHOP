
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

$shop = q(
    "SELECT * FROM shop
     WHERE chu_shop_id = ? AND trang_thai = 'hoat_dong'",
    [$u['id']]
)->fetch();

if (!$shop) {
    http_response_code(403);
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

$nhan_trang_thai_don = [
    'cho_xac_nhan' => 'Chờ xác nhận',
    'dang_dong_goi' => 'Đang đóng gói',
    'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao',
    'hoan_thanh' => 'Hoàn thành',
    'da_huy' => 'Đã hủy',
    'tra_hang' => 'Trả hàng'
];

$nhan_trang_thai_vd = [
    'da_tao' => 'Đã tạo vận đơn',
    'cho_lay_hang' => 'Chờ lấy hàng',
    'dang_lay_hang' => 'Đang lấy hàng',
    'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao',
    'giao_that_bai' => 'Giao hàng thất bại',
    'hoan_hang' => 'Hoàn hàng'
];

$thong_bao = flash_get('van_chuyen_msg');
$loi = '';

/* =========================
   XỬ LÝ TẠO / CẬP NHẬT VẬN ĐƠN
========================= */

if (la_post()) {
    $action = p('action');
    $don_hang_id = (int)p('don_hang_id');

    try {
        if ($don_hang_id <= 0) {
            throw new RuntimeException('Mã đơn hàng không hợp lệ.');
        }

        $pdo->beginTransaction();

        $don = q(
            "SELECT d.*
             FROM don_hang d
             WHERE d.id = ? AND d.shop_id = ?
             FOR UPDATE",
            [$don_hang_id, $shop['id']]
        )->fetch();

        if (!$don) {
            throw new RuntimeException('Không tìm thấy đơn hàng thuộc shop.');
        }

        if (in_array($don['trang_thai'], ['da_huy', 'tra_hang'], true)) {
            throw new RuntimeException('Đơn hàng đã hủy hoặc đang trả hàng, không thể xử lý vận chuyển.');
        }

        if ($action === 'tao_van_don') {
            if (!in_array($don['trang_thai'], ['dang_dong_goi', 'dang_giao'], true)) {
                throw new RuntimeException('Chỉ tạo vận đơn cho đơn đang đóng gói hoặc đang giao.');
            }

            $don_vi_id = (int)p('don_vi_id');

            $don_vi = q(
                "SELECT * FROM don_vi_van_chuyen WHERE id = ?",
                [$don_vi_id]
            )->fetch();

            if (!$don_vi) {
                throw new RuntimeException('Đơn vị vận chuyển không hợp lệ.');
            }

            $da_co = q(
                "SELECT id FROM van_don
                 WHERE don_hang_id = ?
                 FOR UPDATE",
                [$don_hang_id]
            )->fetch();

            if ($da_co) {
                throw new RuntimeException('Đơn hàng này đã có vận đơn.');
            }

            // Tạo mã vận đơn duy nhất.
            $ma_van_don = '';

            for ($i = 0; $i < 5; $i++) {
                $ma_thu = 'BS' . date('ymd') . strtoupper(bin2hex(random_bytes(4)));

                $trung = q(
                    "SELECT id FROM van_don WHERE ma_van_don = ?",
                    [$ma_thu]
                )->fetch();

                if (!$trung) {
                    $ma_van_don = $ma_thu;
                    break;
                }
            }

            if ($ma_van_don === '') {
                throw new RuntimeException('Không thể tạo mã vận đơn. Vui lòng thử lại.');
            }

            q(
                "INSERT INTO van_don
                    (don_hang_id, don_vi_id, ma_van_don, trang_thai)
                 VALUES (?, ?, ?, 'da_tao')",
                [$don_hang_id, $don_vi_id, $ma_van_don]
            );

            q(
                "INSERT INTO lich_su_don_hang
                    (don_hang_id, trang_thai, ghi_chu)
                 VALUES (?, ?, ?)",
                [
                    $don_hang_id,
                    $don['trang_thai'],
                    'Đã tạo vận đơn ' . $ma_van_don .
                    ' qua ' . $don_vi['ten']
                ]
            );

            $noi_dung = 'Tạo vận đơn thành công. Mã vận đơn: ' . $ma_van_don;

        } elseif ($action === 'cap_nhat_van_don') {
            $van_don_id = (int)p('van_don_id');
            $trang_thai_moi = p('trang_thai_van_don');

            if (!array_key_exists($trang_thai_moi, $nhan_trang_thai_vd)) {
                throw new RuntimeException('Trạng thái vận chuyển không hợp lệ.');
            }

            $vd = q(
                "SELECT vd.*, dv.ten AS ten_don_vi
                 FROM van_don vd
                 JOIN don_vi_van_chuyen dv ON dv.id = vd.don_vi_id
                 WHERE vd.id = ? AND vd.don_hang_id = ?
                 FOR UPDATE",
                [$van_don_id, $don_hang_id]
            )->fetch();

            if (!$vd) {
                throw new RuntimeException('Không tìm thấy vận đơn của đơn hàng này.');
            }

            $trang_thai_cu = $vd['trang_thai'];

            if ($trang_thai_cu === $trang_thai_moi) {
                throw new RuntimeException('Vận đơn đang ở trạng thái này rồi.');
            }

            // Không cho chuyển ngược từ trạng thái kết thúc.
            $trang_thai_ket_thuc = ['da_giao', 'hoan_hang'];

            if (in_array($trang_thai_cu, $trang_thai_ket_thuc, true)) {
                throw new RuntimeException('Vận đơn đã kết thúc, không thể cập nhật tiếp.');
            }

            q(
                "UPDATE van_don
                 SET trang_thai = ?
                 WHERE id = ? AND don_hang_id = ?",
                [$trang_thai_moi, $van_don_id, $don_hang_id]
            );

            q(
                "INSERT INTO lich_su_don_hang
                    (don_hang_id, trang_thai, ghi_chu)
                 VALUES (?, ?, ?)",
                [
                    $don_hang_id,
                    $don['trang_thai'],
                    'Cập nhật vận đơn ' . $vd['ma_van_don'] .
                    ': ' . ($nhan_trang_thai_vd[$trang_thai_moi] ?? $trang_thai_moi)
                ]
            );

            $noi_dung = 'Đã cập nhật trạng thái vận chuyển thành công.';

        } else {
            throw new RuntimeException('Thao tác không hợp lệ.');
        }

        $pdo->commit();

        flash_set('van_chuyen_msg', $noi_dung);
        di('/nguoi_ban/van_chuyen.php?id=' . $don_hang_id);

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        flash_set('van_chuyen_msg', $e->getMessage());

        di(
            '/nguoi_ban/van_chuyen.php' .
            ($don_hang_id > 0 ? '?id=' . $don_hang_id : '')
        );
    }
}

/* =========================
   DANH SÁCH ĐƠN VỊ VẬN CHUYỂN
========================= */

$ds_don_vi = q(
    "SELECT id, ten, phi_co_ban
     FROM don_vi_van_chuyen
     ORDER BY id ASC"
)->fetchAll();

/* =========================
   CHI TIẾT ĐƠN HÀNG
========================= */

$id = (int)g('id');
$detail = null;
$items = [];
$van_don = null;
$history = [];

if ($id > 0) {
    $detail = q(
        "SELECT d.*
         FROM don_hang d
         WHERE d.id = ? AND d.shop_id = ?",
        [$id, $shop['id']]
    )->fetch();

    if ($detail) {
        $items = q(
            "SELECT ct.*, pv.dinh_dang, pv.tinh_trang
             FROM don_hang_ct ct
             JOIN phien_ban pv ON pv.id = ct.phien_ban_id
             JOIN san_pham sp ON sp.id = pv.san_pham_id
             WHERE ct.don_hang_id = ? AND sp.shop_id = ?
             ORDER BY ct.id ASC",
            [$id, $shop['id']]
        )->fetchAll();

        $van_don = q(
            "SELECT vd.*, dv.ten AS ten_don_vi,
                    dv.phi_co_ban
             FROM van_don vd
             JOIN don_vi_van_chuyen dv ON dv.id = vd.don_vi_id
             WHERE vd.don_hang_id = ?
             LIMIT 1",
            [$id]
        )->fetch() ?: null;

        $history = q(
            "SELECT *
             FROM lich_su_don_hang
             WHERE don_hang_id = ?
             ORDER BY ngay_tao DESC, id DESC",
            [$id]
        )->fetchAll();

    } else {
        $loi = 'Không tìm thấy đơn hàng thuộc shop của bạn.';
    }
}

/* =========================
   TÌM KIẾM VÀ LỌC ĐƠN HÀNG
========================= */

$tu_khoa = trim(g('tu_khoa'));
$trang_thai = g('trang_thai');

$cac_trang_thai = [
    'dang_dong_goi',
    'dang_giao',
    'da_giao',
    'hoan_thanh',
    'da_huy',
    'tra_hang'
];

if (!in_array($trang_thai, $cac_trang_thai, true)) {
    $trang_thai = '';
}

$where = "d.shop_id = ?
          AND d.trang_thai IN (
              'dang_dong_goi', 'dang_giao',
              'da_giao', 'hoan_thanh'
          )";

$params = [$shop['id']];

if ($trang_thai !== '') {
    $where .= " AND d.trang_thai = ?";
    $params[] = $trang_thai;
}

if ($tu_khoa !== '') {
    $where .= " AND (
        CAST(d.id AS CHAR) LIKE ?
        OR d.nguoi_nhan LIKE ?
        OR d.so_dien_thoai LIKE ?
        OR EXISTS (
            SELECT 1 FROM van_don vd
            WHERE vd.don_hang_id = d.id
              AND vd.ma_van_don LIKE ?
        )
    )";

    $like = '%' . $tu_khoa . '%';
    array_push($params, $like, $like, $like, $like);
}

$ds = q(
    "SELECT d.*,
            vd.id AS van_don_id,
            vd.ma_van_don,
            vd.trang_thai AS trang_thai_van_don,
            dv.ten AS ten_don_vi,
            (
                SELECT COUNT(*)
                FROM don_hang_ct ct
                WHERE ct.don_hang_id = d.id
            ) AS so_mat_hang
     FROM don_hang d
     LEFT JOIN van_don vd ON vd.don_hang_id = d.id
     LEFT JOIN don_vi_van_chuyen dv ON dv.id = vd.don_vi_id
     WHERE $where
     ORDER BY d.ngay_tao DESC, d.id DESC",
    $params
)->fetchAll();

/* =========================
   THỐNG KÊ
========================= */

$thong_ke = q(
    "SELECT
        COUNT(*) AS tong_don,
        SUM(d.trang_thai IN ('dang_dong_goi', 'dang_giao')) AS can_xu_ly,
        SUM(vd.id IS NOT NULL) AS da_co_van_don,
        SUM(vd.trang_thai = 'da_giao') AS da_giao
     FROM don_hang d
     LEFT JOIN van_don vd ON vd.don_hang_id = d.id
     WHERE d.shop_id = ?
       AND d.trang_thai IN (
           'dang_dong_goi', 'dang_giao',
           'da_giao', 'hoan_thanh'
       )",
    [$shop['id']]
)->fetch();
