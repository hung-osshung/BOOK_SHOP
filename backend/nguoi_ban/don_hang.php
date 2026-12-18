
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

$buoc = [
    'cho_xac_nhan' => 'dang_dong_goi',
    'dang_dong_goi' => 'dang_giao',
    'dang_giao' => 'da_giao'
];

$nhan_trang_thai = [
    'cho_xac_nhan' => 'Chờ xác nhận',
    'dang_dong_goi' => 'Đang đóng gói',
    'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao',
    'hoan_thanh' => 'Hoàn thành',
    'da_huy' => 'Đã hủy',
    'tra_hang' => 'Đang trả hàng'
];

$nhan_tra_hang = [
    'cho_shop' => 'Chờ shop xử lý',
    'shop_tu_choi' => 'Shop từ chối',
    'khieu_nai' => 'Đang khiếu nại',
    'chap_nhan' => 'Shop chấp nhận',
    'tu_choi' => 'Yêu cầu bị từ chối',
    'da_hoan_tien' => 'Đã hoàn tiền'
];

$thong_bao = flash_get('don_hang_msg');
$loi = '';

/* =====================================================
   XỬ LÝ CÁC THAO TÁC ĐƠN HÀNG
===================================================== */

if (la_post()) {
    $action = p('action');
    $id = (int)p('id');

    try {
        if (in_array($action, ['advance', 'cancel'], true)) {
            if ($id <= 0) {
                throw new RuntimeException('Mã đơn hàng không hợp lệ.');
            }

            $pdo->beginTransaction();

            $don = q(
                "SELECT d.*, dh.trang_thai_tt, dh.phuong_thuc
                 FROM don_hang d
                 JOIN dat_hang dh ON dh.id = d.dat_hang_id
                 WHERE d.id = ? AND d.shop_id = ?
                 FOR UPDATE",
                [$id, $shop['id']]
            )->fetch();

            if (!$don) {
                throw new RuntimeException('Không tìm thấy đơn hàng thuộc shop của bạn.');
            }

            /* CẬP NHẬT TRẠNG THÁI */
            if ($action === 'advance') {
                $trang_thai_cu = $don['trang_thai'];

                if (!isset($buoc[$trang_thai_cu])) {
                    throw new RuntimeException('Đơn hàng không thể chuyển sang bước tiếp theo.');
                }

                $trang_thai_moi = $buoc[$trang_thai_cu];

                $cap_nhat = q(
                    'UPDATE don_hang
                     SET trang_thai = ?
                     WHERE id = ? AND shop_id = ? AND trang_thai = ?',
                    [$trang_thai_moi, $id, $shop['id'], $trang_thai_cu]
                );

                if ($cap_nhat->rowCount() !== 1) {
                    throw new RuntimeException('Đơn hàng vừa được cập nhật ở nơi khác. Hãy tải lại trang.');
                }

                q(
                    'INSERT INTO lich_su_don_hang
                        (don_hang_id, trang_thai, ghi_chu)
                     VALUES (?, ?, ?)',
                    [
                        $id,
                        $trang_thai_moi,
                        'Người bán cập nhật: ' .
                        ($nhan_trang_thai[$trang_thai_moi] ?? $trang_thai_moi)
                    ]
                );

                $noi_dung = 'Đã cập nhật đơn hàng: ' .
                    $nhan_trang_thai[$trang_thai_moi] . '.';

            /* HỦY ĐƠN */
            } else {
                if ($don['trang_thai'] !== 'cho_xac_nhan') {
                    throw new RuntimeException('Chỉ đơn hàng đang chờ xác nhận mới có thể hủy bởi shop.');
                }

                // Không tự hủy đơn đã thanh toán vì dự án chưa có luồng hoàn tiền tự động.
                if ($don['trang_thai_tt'] === 'da_thanh_toan') {
                    throw new RuntimeException(
                        'Đơn đã thanh toán. Không thể tự hủy tại đây vì hệ thống chưa tích hợp quy trình hoàn tiền. Vui lòng liên hệ quản trị viên.'
                    );
                }

                $ly_do = trim(p('ly_do'));

                if ($ly_do === '') {
                    $ly_do = 'Shop không thể xử lý đơn hàng.';
                }

                if (function_exists('mb_substr')) {
                    $ly_do = mb_substr($ly_do, 0, 255, 'UTF-8');
                } else {
                    $ly_do = substr($ly_do, 0, 255);
                }

                /*
                 * Checkout hiện tại trừ tồn kho ngay khi đặt hàng.
                 * Khi shop hủy đơn đang chờ xác nhận, hoàn lại sách bản in.
                 */
                $chi_tiet = q(
                    "SELECT ct.phien_ban_id, ct.so_luong,
                            pv.ton_kho, pv.dinh_dang
                     FROM don_hang_ct ct
                     JOIN phien_ban pv ON pv.id = ct.phien_ban_id
                     JOIN san_pham sp ON sp.id = pv.san_pham_id
                     WHERE ct.don_hang_id = ? AND sp.shop_id = ?
                     FOR UPDATE",
                    [$id, $shop['id']]
                )->fetchAll();

                foreach ($chi_tiet as $item) {
                    if (
                        $item['dinh_dang'] === 'ban_in' &&
                        $item['ton_kho'] !== null
                    ) {
                        q(
                            'UPDATE phien_ban
                             SET ton_kho = ton_kho + ?
                             WHERE id = ?',
                            [
                                (int)$item['so_luong'],
                                (int)$item['phien_ban_id']
                            ]
                        );

                        q(
                            'INSERT INTO lich_su_ton_kho
                                (phien_ban_id, so_luong_thay_doi, ly_do)
                             VALUES (?, ?, ?)',
                            [
                                (int)$item['phien_ban_id'],
                                (int)$item['so_luong'],
                                'Hoàn kho do shop hủy đơn #' . $id
                            ]
                        );
                    }
                }

                q(
                    "UPDATE don_hang
                     SET trang_thai = 'da_huy', ly_do_huy = ?
                     WHERE id = ? AND shop_id = ?
                       AND trang_thai = 'cho_xac_nhan'",
                    [$ly_do, $id, $shop['id']]
                );

                q(
                    "INSERT INTO lich_su_don_hang
                        (don_hang_id, trang_thai, ghi_chu)
                     VALUES (?, 'da_huy', ?)",
                    [$id, $ly_do]
                );

                // Chỉ đánh dấu đơn đặt hàng tổng đã hủy
                // khi tất cả đơn con đều đã bị hủy.
                $con_don_chua_huy = (int)q(
                    "SELECT COUNT(*)
                     FROM don_hang
                     WHERE dat_hang_id = ?
                       AND trang_thai <> 'da_huy'",
                    [$don['dat_hang_id']]
                )->fetchColumn();

                if ($con_don_chua_huy === 0) {
                    q(
                        "UPDATE dat_hang
                         SET trang_thai_tt = 'da_huy'
                         WHERE id = ?
                           AND trang_thai_tt IN ('chua_thanh_toan', 'that_bai')",
                        [$don['dat_hang_id']]
                    );
                }

                $noi_dung = 'Đã hủy đơn hàng và hoàn lại tồn kho sách bản in.';
            }

            $pdo->commit();

            flash_set('don_hang_msg', $noi_dung);
            di('/nguoi_ban/don_hang.php?id=' . $id);
        }

        /* =============================================
           PHẢN HỒI YÊU CẦU TRẢ HÀNG
        ============================================= */

        if (in_array($action, ['return_accept', 'return_reject'], true)) {
            $return_id = (int)p('return_id');

            if ($return_id <= 0) {
                throw new RuntimeException('Yêu cầu trả hàng không hợp lệ.');
            }

            $pdo->beginTransaction();

            $tra = q(
                "SELECT tr.*
                 FROM tra_hang tr
                 JOIN don_hang_ct ct ON ct.id = tr.don_hang_ct_id
                 JOIN don_hang d ON d.id = ct.don_hang_id
                 JOIN phien_ban pv ON pv.id = ct.phien_ban_id
                 JOIN san_pham sp ON sp.id = pv.san_pham_id
                 WHERE tr.id = ? AND d.shop_id = ?
                 FOR UPDATE",
                [$return_id, $shop['id']]
            )->fetch();

            if (!$tra) {
                throw new RuntimeException('Không tìm thấy yêu cầu trả hàng thuộc shop của bạn.');
            }

            if ($tra['trang_thai'] !== 'cho_shop') {
                throw new RuntimeException('Yêu cầu này đã được shop xử lý hoặc không còn chờ phản hồi.');
            }

            $phan_hoi = trim(p('phan_hoi'));

            if ($action === 'return_reject' && $phan_hoi === '') {
                throw new RuntimeException('Vui lòng nhập lý do từ chối yêu cầu trả hàng.');
            }

            if (function_exists('mb_substr')) {
                $phan_hoi = mb_substr($phan_hoi, 0, 5000, 'UTF-8');
            } else {
                $phan_hoi = substr($phan_hoi, 0, 5000);
            }

            $trang_thai_tra = $action === 'return_accept'
                ? 'chap_nhan'
                : 'shop_tu_choi';

            q(
                'UPDATE tra_hang
                 SET trang_thai = ?, phan_hoi_shop = ?
                 WHERE id = ? AND trang_thai = ?',
                [$trang_thai_tra, $phan_hoi ?: null, $return_id, 'cho_shop']
            );

            $pdo->commit();

            flash_set(
                'don_hang_msg',
                $action === 'return_accept'
                    ? 'Đã chấp nhận yêu cầu trả hàng. Yêu cầu sẽ tiếp tục chờ quy trình xử lý của quản trị viên.'
                    : 'Đã từ chối yêu cầu trả hàng và lưu lý do phản hồi.'
            );

            di('/nguoi_ban/don_hang.php?id=' . (int)p('don_hang_id'));
        }

        throw new RuntimeException('Thao tác không hợp lệ.');

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        flash_set('don_hang_msg', $e->getMessage());

        $redirect_id = (int)p('id');

        if ($redirect_id <= 0) {
            $redirect_id = (int)p('don_hang_id');
        }

        di(
            '/nguoi_ban/don_hang.php' .
            ($redirect_id > 0 ? '?id=' . $redirect_id : '')
        );
    }
}

/* =====================================================
   CHI TIẾT ĐƠN HÀNG
===================================================== */

$id = (int)g('id');

$detail = null;
$items = [];
$history = [];
$returns_detail = [];
$van_don = null;

if ($id > 0) {
    $detail = q(
        "SELECT d.*, dh.phuong_thuc, dh.trang_thai_tt,
                dh.ngay_tao AS ngay_dat_tong
         FROM don_hang d
         JOIN dat_hang dh ON dh.id = d.dat_hang_id
         WHERE d.id = ? AND d.shop_id = ?",
        [$id, $shop['id']]
    )->fetch();

    if ($detail) {
        $items = q(
            "SELECT ct.*, pv.dinh_dang, pv.tinh_trang,
                    sp.id AS san_pham_id,
                    sp.ten AS ten_hien_tai
             FROM don_hang_ct ct
             JOIN phien_ban pv ON pv.id = ct.phien_ban_id
             JOIN san_pham sp ON sp.id = pv.san_pham_id
             WHERE ct.don_hang_id = ? AND sp.shop_id = ?
             ORDER BY ct.id ASC",
            [$id, $shop['id']]
        )->fetchAll();

        $history = q(
            'SELECT *
             FROM lich_su_don_hang
             WHERE don_hang_id = ?
             ORDER BY ngay_tao DESC, id DESC',
            [$id]
        )->fetchAll();

        $returns_detail = q(
            "SELECT tr.*, ct.ten_san_pham,
                    ct.so_luong, ct.don_gia,
                    ct.id AS chi_tiet_id
             FROM tra_hang tr
             JOIN don_hang_ct ct ON ct.id = tr.don_hang_ct_id
             WHERE ct.don_hang_id = ?
             ORDER BY tr.ngay_tao DESC, tr.id DESC",
            [$id]
        )->fetchAll();

        $van_don = q(
            "SELECT vd.*, dv.ten AS ten_don_vi
             FROM van_don vd
             JOIN don_vi_van_chuyen dv ON dv.id = vd.don_vi_id
             WHERE vd.don_hang_id = ?
             LIMIT 1",
            [$id]
        )->fetch() ?: null;

    } else {
        $loi = 'Không tìm thấy đơn hàng thuộc shop của bạn.';
    }
}

/* =====================================================
   TÌM KIẾM, LỌC VÀ PHÂN TRANG
===================================================== */

$status = g('trang_thai');
$kw = g('tu');
$tu_ngay = g('tu_ngay');
$den_ngay = g('den_ngay');

$page = max(1, (int)g('page', '1'));
$per_page = 20;

if (!array_key_exists($status, $nhan_trang_thai)) {
    $status = '';
}

$ngay_hop_le = static function ($value) {
    if ($value === '') {
        return true;
    }

    $date = DateTime::createFromFormat('!Y-m-d', $value);

    return $date && $date->format('Y-m-d') === $value;
};

if (!$ngay_hop_le($tu_ngay)) {
    $tu_ngay = '';
}

if (!$ngay_hop_le($den_ngay)) {
    $den_ngay = '';
}

$where = 'd.shop_id = ?';
$params = [$shop['id']];

if ($status !== '') {
    $where .= ' AND d.trang_thai = ?';
    $params[] = $status;
}

if ($kw !== '') {
    $where .= " AND (
        CAST(d.id AS CHAR) LIKE ?
        OR d.nguoi_nhan LIKE ?
        OR d.so_dien_thoai LIKE ?
        OR EXISTS (
            SELECT 1
            FROM don_hang_ct ct
            WHERE ct.don_hang_id = d.id
              AND ct.ten_san_pham LIKE ?
        )
    )";

    $like = '%' . $kw . '%';

    array_push(
        $params,
        $like,
        $like,
        $like,
        $like
    );
}

if ($tu_ngay !== '') {
    $where .= ' AND d.ngay_tao >= ?';
    $params[] = $tu_ngay . ' 00:00:00';
}

if ($den_ngay !== '') {
    $where .= ' AND d.ngay_tao < DATE_ADD(?, INTERVAL 1 DAY)';
    $params[] = $den_ngay . ' 00:00:00';
}

$tong_don = (int)q(
    "SELECT COUNT(*) FROM don_hang d WHERE $where",
    $params
)->fetchColumn();

$tong_trang = max(1, (int)ceil($tong_don / $per_page));
$page = min($page, $tong_trang);
$offset = ($page - 1) * $per_page;

$ds = q(
    "SELECT d.*,
        (
            SELECT COUNT(*)
            FROM don_hang_ct ct
            WHERE ct.don_hang_id = d.id
        ) AS so_mat_hang,

        (
            SELECT COALESCE(SUM(ct.so_luong), 0)
            FROM don_hang_ct ct
            WHERE ct.don_hang_id = d.id
        ) AS tong_so_luong

     FROM don_hang d
     WHERE $where
     ORDER BY d.ngay_tao DESC, d.id DESC
     LIMIT $per_page OFFSET $offset",
    $params
)->fetchAll();

/* THỐNG KÊ NHANH */

$thong_ke = q(
    "SELECT
        COUNT(*) AS tat_ca,
        SUM(trang_thai = 'cho_xac_nhan') AS cho_xac_nhan,
        SUM(trang_thai = 'dang_dong_goi') AS dang_dong_goi,
        SUM(trang_thai = 'dang_giao') AS dang_giao,
        SUM(trang_thai = 'da_giao') AS da_giao,
        SUM(trang_thai = 'hoan_thanh') AS hoan_thanh,
        SUM(trang_thai = 'da_huy') AS da_huy,
        SUM(trang_thai = 'tra_hang') AS tra_hang
     FROM don_hang
     WHERE shop_id = ?",
    [$shop['id']]
)->fetch();

/* =====================================================
   DANH SÁCH YÊU CẦU TRẢ HÀNG
===================================================== */

$loc_tra_hang = g('tra_trang_thai', '');

if (
    $loc_tra_hang !== '' &&
    !array_key_exists($loc_tra_hang, $nhan_tra_hang)
) {
    $loc_tra_hang = '';
}

$where_tra_hang = 'd.shop_id = ?';
$params_tra_hang = [$shop['id']];

if ($loc_tra_hang !== '') {
    $where_tra_hang .= ' AND tr.trang_thai = ?';
    $params_tra_hang[] = $loc_tra_hang;
}

$ds_tra_hang = q(
    "SELECT
        tr.id AS tra_hang_id,
        tr.ly_do,
        tr.so_tien_hoan,
        tr.trang_thai,
        tr.phan_hoi_shop,
        tr.ngay_tao,
        ct.ten_san_pham,
        ct.don_hang_id,
        d.nguoi_nhan

     FROM tra_hang tr
     JOIN don_hang_ct ct ON ct.id = tr.don_hang_ct_id
     JOIN don_hang d ON d.id = ct.don_hang_id

     WHERE $where_tra_hang

     ORDER BY tr.ngay_tao DESC, tr.id DESC
     LIMIT 100",
    $params_tra_hang
)->fetchAll();