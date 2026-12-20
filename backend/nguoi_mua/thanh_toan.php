
<?php
// NOTE: BACKEND - Xử lý thanh toán và tạo đơn hàng cho người mua.
// NOTE: Người phụ trách backend: Hưng.
// NOTE: Hỗ trợ sách in và sách điện tử.
// NOTE: Chỉ thanh toán sản phẩm được người mua tích chọn.

// NOTE: Nạp core hệ thống.
require_once __DIR__ . '/don_hang_hanh_dong.php';

// NOTE: Kiểm tra quyền người dùng.
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

// NOTE: Biến thông báo lỗi cho frontend.
$loi = '';

// Gợi ý sẵn thông tin nhận hàng từ địa chỉ mặc định trong sổ địa chỉ
$pre = ['ten' => $u['ho_ten'] ?? '', 'sdt' => $u['so_dien_thoai'] ?? '', 'dc' => ''];
try {
    $dcMd = q('SELECT * FROM dia_chi WHERE nguoi_dung_id = ? ORDER BY mac_dinh DESC, id DESC LIMIT 1', [$u['id']])->fetch();
    if ($dcMd) {
        $pre['ten'] = $dcMd['nguoi_nhan'] ?: $pre['ten'];
        $pre['sdt'] = $dcMd['so_dien_thoai'] ?: $pre['sdt'];
        $pre['dc']  = implode(', ', array_filter([$dcMd['chi_tiet'], $dcMd['phuong_xa'], $dcMd['tinh_thanh']]));
    }
} catch (Throwable $e) {}

// NOTE: Chỉ xử lý khi người dùng gửi biểu mẫu.
if (la_post()) {

    // NOTE: Kiểm tra thông tin người nhận.
    if (
        trim((string) p('ten')) === ''
        || trim((string) p('sdt')) === ''
        || trim((string) p('dc')) === ''
    ) {
        $loi = 'Nhập đủ thông tin nhận hàng';
    } else {
        try {

            // NOTE: Bắt đầu transaction.
            $pdo->beginTransaction();

            // NOTE: Lấy sản phẩm được chọn trong giỏ hàng.
            // NOTE: Lấy định dạng và tồn kho để phân biệt sách in,
            // NOTE: sách điện tử.
            $ds = q(
                "SELECT
                    g.id AS gio_hang_id,
                    g.so_luong,
                    b.id AS pb,
                    b.dinh_dang,
                    b.gia,
                    b.gia_khuyen_mai,
                    b.km_tu,
                    b.km_den,
                    b.ton_kho,
                    s.ten,
                    s.shop_id
                 FROM gio_hang g
                 JOIN phien_ban b
                    ON b.id = g.phien_ban_id
                 JOIN san_pham s
                    ON s.id = b.san_pham_id
                 JOIN shop h
                    ON h.id = s.shop_id
                 WHERE g.nguoi_dung_id = ?
                   AND g.duoc_chon = 1
                   AND s.trang_thai = 'dang_ban'
                   AND b.hien_thi = 1
                   AND h.trang_thai = 'hoat_dong'
                   AND h.tam_nghi = 0
                 FOR UPDATE",
                [$u['id']]
            )->fetchAll();

            // NOTE: Không có sản phẩm được chọn thì không tạo đơn.
            if (!$ds) {
                throw new Exception(
                    'Không có sản phẩm hợp lệ được chọn để thanh toán'
                );
            }

            // NOTE: Kiểm tra số lượng và định dạng sản phẩm.
            foreach ($ds as $r) {

                if ((int) $r['so_luong'] < 1) {
                    throw new Exception(
                        'Số lượng sản phẩm không hợp lệ: ' . $r['ten']
                    );
                }

                if (
                    $r['dinh_dang'] !== 'ban_in'
                    && $r['dinh_dang'] !== 'dien_tu'
                ) {
                    throw new Exception(
                        'Định dạng sản phẩm không hợp lệ: ' . $r['ten']
                    );
                }

                // NOTE: Chỉ sách in mới cần kiểm tra tồn kho.
                if ($r['dinh_dang'] === 'ban_in') {

                    if (
                        $r['ton_kho'] === null
                        || (int) $r['ton_kho'] < (int) $r['so_luong']
                    ) {
                        throw new Exception(
                            'Không đủ hàng: ' . $r['ten']
                        );
                    }
                }
            }

            // NOTE: Nhóm sản phẩm theo Shop.
            $nhom = [];

            foreach ($ds as $r) {
                $nhom[$r['shop_id']][] = $r;
            }

            // NOTE: Tạo đơn đặt hàng tổng.
            q(
                "INSERT INTO dat_hang
                    (nguoi_mua_id, phuong_thuc, tong_thanh_toan)
                 VALUES (?, 'cod', 0)",
                [$u['id']]
            );

            $dh = $pdo->lastInsertId();

            // NOTE: Tổng thanh toán toàn bộ đơn.
            $tong = 0;

            // NOTE: Thời điểm kiểm tra khuyến mãi.
            $now = date('Y-m-d H:i:s');

            // NOTE: Xử lý từng Shop.
            foreach ($nhom as $shop => $items) {

                // NOTE: Tính tiền hàng theo giá áp dụng.
                $hang = 0;

                foreach ($items as &$r) {

                    $gia = (float) $r['gia'];

                    // NOTE: Áp dụng giá khuyến mãi nếu còn hiệu lực.
                    if (
                        $r['gia_khuyen_mai'] !== null
                        && (float) $r['gia_khuyen_mai'] > 0
                        && (
                            empty($r['km_tu'])
                            || $now >= $r['km_tu']
                        )
                        && (
                            empty($r['km_den'])
                            || $now <= $r['km_den']
                        )
                    ) {
                        $gia = (float) $r['gia_khuyen_mai'];
                    }

                    $r['gia_ap_dung'] = $gia;

                    $hang += $gia * (int) $r['so_luong'];
                }

                unset($r);

                // NOTE: Phí vận chuyển hiện tại là 30.000đ mỗi Shop.
                // Chỉ tính phí vận chuyển khi có sách in; toàn sách điện tử thì miễn phí
                $coIn = false;
                foreach ($items as $it) {
                    if ($it['dinh_dang'] === 'ban_in') { $coIn = true; break; }
                }
                $ship = $coIn ? 30000 : 0;

                // NOTE: Tổng tiền của đơn hàng thuộc Shop.
                $tong_shop = $hang + $ship;

                // NOTE: Tạo đơn hàng riêng cho Shop.
                q(
                    'INSERT INTO don_hang (
                        dat_hang_id,
                        shop_id,
                        nguoi_nhan,
                        so_dien_thoai,
                        dia_chi_giao,
                        tien_hang,
                        phi_van_chuyen,
                        tong_tien
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $dh,
                        $shop,
                        p('ten'),
                        p('sdt'),
                        p('dc'),
                        $hang,
                        $ship,
                        $tong_shop
                    ]
                );

                $don = $pdo->lastInsertId();
                don_ghi_lich_su($don, 'cho_xac_nhan', 'Người mua đặt hàng');
                $chu = q('SELECT chu_shop_id FROM shop WHERE id = ?', [$shop])->fetchColumn();
                if ($chu) {
                    tao_thong_bao($chu, 'Có đơn hàng mới #' . $don,
                        'Khách ' . p('ten') . ' vừa đặt đơn, hãy nhận đơn và chuẩn bị hàng.', '/nguoi_ban/don_hang.php');
                }
                tao_thong_bao($u['id'], 'Đặt hàng thành công #' . $don,
                    'Đơn hàng đang chờ người bán nhận.', '/nguoi_mua/chi_tiet_don_hang.php?id=' . $don);

                // NOTE: Lưu chi tiết từng sản phẩm.
                foreach ($items as $r) {

                    // NOTE: Chỉ trừ kho sách in.
                    // NOTE: Sách điện tử không trừ tồn kho.
                    if ($r['dinh_dang'] === 'ban_in') {

                        $ok = q(
                            'UPDATE phien_ban
                             SET ton_kho = ton_kho - ?
                             WHERE id = ?
                               AND ton_kho IS NOT NULL
                               AND ton_kho >= ?',
                            [
                                $r['so_luong'],
                                $r['pb'],
                                $r['so_luong']
                            ]
                        )->rowCount();

                        // NOTE: Không trừ được kho thì hủy toàn bộ đơn.
                        if (!$ok) {
                            throw new Exception(
                                'Không đủ hàng: ' . $r['ten']
                            );
                        }
                    }

                    // NOTE: Lưu giá tại thời điểm mua.
                    q(
                        'INSERT INTO don_hang_ct (
                            don_hang_id,
                            phien_ban_id,
                            ten_san_pham,
                            don_gia,
                            so_luong
                        ) VALUES (?, ?, ?, ?, ?)',
                        [
                            $don,
                            $r['pb'],
                            $r['ten'],
                            $r['gia_ap_dung'],
                            $r['so_luong']
                        ]
                    );
                }

                // NOTE: Cộng tổng tiền Shop vào đơn tổng.
                $tong += $tong_shop;
            }

            // NOTE: Cập nhật tổng thanh toán.
            q(
                'UPDATE dat_hang
                 SET tong_thanh_toan = ?
                 WHERE id = ?',
                [$tong, $dh]
            );

            // NOTE: Chỉ xóa những sản phẩm đã thanh toán.
            q(
                'DELETE FROM gio_hang
                 WHERE nguoi_dung_id = ?
                   AND duoc_chon = 1',
                [$u['id']]
            );

            // NOTE: Hoàn tất transaction.
            $pdo->commit();

            // NOTE: Chuyển đến trang đơn hàng.
            flash_set('success', 'Đặt hàng thành công! Người bán sẽ sớm nhận đơn của bạn.');
            di('/nguoi_mua/don_hang.php');

        } catch (Throwable $ex) {

            // NOTE: Hoàn tác nếu có lỗi.
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            // NOTE: Ghi lỗi kỹ thuật vào log.
            error_log(
                'Lỗi thanh toán: ' . $ex->getMessage()
            );

            // NOTE: Hiển thị lỗi cho frontend.
            $loi = $ex instanceof PDOException
                ? 'Lỗi đặt hàng, hãy thử lại'
                : $ex->getMessage();
        }
    }
}

// NOTE: Frontend sử dụng biến $loi để hiển thị thông báo.
// NOTE: File này không chứa HTML giao diện.
