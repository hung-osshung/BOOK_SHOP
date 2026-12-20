
<?php
// NOTE: BACKEND - Xử lý giỏ hàng người mua.
// NOTE: Hưng phụ trách kiểm tra, tích hợp và kiểm thử nghiệp vụ backend.

require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban', 'nhan_vien', 'admin']);

// NOTE: Khởi tạo tổng tiền và tổng số lượng.
$tong_tien = 0;
$tong_so_luong = 0;

// NOTE: Xử lý các thao tác POST.
if (la_post()) {

    // NOTE: THAO TÁC 1 - Xóa sản phẩm khỏi giỏ hàng.
    if (isset($_POST['xoa'])) {
        $idXoa = (int) p('xoa');

        if ($idXoa > 0) {
            q(
                'DELETE FROM gio_hang
                 WHERE id = ? AND nguoi_dung_id = ?',
                [$idXoa, $u['id']]
            );
        }

        di('/nguoi_mua/gio_hang.php');
    }

    // NOTE: THAO TÁC 2 - Chọn hoặc bỏ chọn sản phẩm.
    // NOTE: Dùng isset() vì p() trả về chuỗi rỗng nếu POST không tồn tại.
    if (isset($_POST['doi_chon'])) {
        $idChon = (int) p('gio_hang_id');

        if ($idChon > 0) {
            q(
                'UPDATE gio_hang
                 SET duoc_chon = IF(duoc_chon = 1, 0, 1)
                 WHERE id = ? AND nguoi_dung_id = ?',
                [$idChon, $u['id']]
            );
        }

        di('/nguoi_mua/gio_hang.php');
    }

    // NOTE: THAO TÁC 3 - Cập nhật số lượng sản phẩm.
    if (isset($_POST['cap_nhat'])) {
        $idCapNhat = (int) p('gio_hang_id');
        $so_luong = max(1, (int) p('so_luong'));

        if ($idCapNhat > 0) {

            // NOTE: Lấy tồn kho của đúng phiên bản thuộc giỏ hàng hiện tại.
            $spTonKho = q(
                'SELECT b.ton_kho
                 FROM gio_hang g
                 JOIN phien_ban b ON b.id = g.phien_ban_id
                 WHERE g.id = ? AND g.nguoi_dung_id = ?',
                [$idCapNhat, $u['id']]
            )->fetch();

            if ($spTonKho) {

                // NOTE: Sản phẩm vật lý phải tuân thủ số lượng tồn kho.
                // NOTE: ton_kho NULL là tài liệu điện tử.
                if ($spTonKho['ton_kho'] !== null) {
                    $tonKho = (int) $spTonKho['ton_kho'];

                    // NOTE: Không cho phép cập nhật vượt quá tồn kho.
                    if ($tonKho < 1) {
                        $so_luong = 0;
                    } else {
                        $so_luong = min($so_luong, $tonKho);
                    }
                }

                // NOTE: Chỉ cập nhật khi số lượng hợp lệ.
                if ($so_luong >= 1) {
                    q(
                        'UPDATE gio_hang
                         SET so_luong = ?
                         WHERE id = ? AND nguoi_dung_id = ?',
                        [$so_luong, $idCapNhat, $u['id']]
                    );
                }
            }
        }

        di('/nguoi_mua/gio_hang.php');
    }

    // NOTE: THAO TÁC 4 - Thêm phiên bản sản phẩm vào giỏ hàng.
    $idThem = (int) p('them');

    if ($idThem > 0) {
        q(
            "INSERT INTO gio_hang
                (nguoi_dung_id, phien_ban_id)
             SELECT ?, b.id
             FROM phien_ban b
             JOIN san_pham s ON s.id = b.san_pham_id
             WHERE b.id = ?
               AND b.hien_thi = 1
               AND s.trang_thai = 'dang_ban'
               AND (
                    (b.dinh_dang = 'ban_in' AND b.ton_kho > 0)
                    OR
                    (b.dinh_dang = 'dien_tu' AND b.ton_kho IS NULL)
               )
             ON DUPLICATE KEY UPDATE
                so_luong = so_luong + 1",
            [$u['id'], $idThem]
        );
    }

    di('/nguoi_mua/gio_hang.php');
}

// NOTE: Lấy danh sách sản phẩm trong giỏ hàng.
// NOTE: Ảnh lấy từ bảng san_pham_anh.
$ds = q(
    "SELECT
        g.id,
        g.so_luong,
        g.duoc_chon,

        b.id AS phien_ban_id,
        b.dinh_dang,
        b.tinh_trang,
        b.gia,
        b.gia_khuyen_mai,
        b.km_tu,
        b.km_den,
        b.ton_kho,
        b.hien_thi,

        s.id AS san_pham_id,
        s.ten,
        s.tac_gia,
        s.trang_thai,

        (
            SELECT a.duong_dan
            FROM san_pham_anh a
            WHERE a.san_pham_id = s.id
            ORDER BY a.id ASC
            LIMIT 1
        ) AS anh

     FROM gio_hang g
     JOIN phien_ban b ON b.id = g.phien_ban_id
     JOIN san_pham s ON s.id = b.san_pham_id

     WHERE g.nguoi_dung_id = ?

     ORDER BY g.id DESC",
    [$u['id']]
)->fetchAll();

// NOTE: Tính giá áp dụng và thành tiền.
$thoi_gian_hien_tai = date('Y-m-d H:i:s');

foreach ($ds as &$sp) {

    $giaGoc = (float) $sp['gia'];
    $giaKhuyenMai = $sp['gia_khuyen_mai'];

    // NOTE: Kiểm tra điều kiện áp dụng khuyến mãi.
    $khuyenMaiHopLe =
        $giaKhuyenMai !== null
        && (float) $giaKhuyenMai > 0
        && (float) $giaKhuyenMai < $giaGoc
        && (
            $sp['km_tu'] === null
            || $sp['km_tu'] <= $thoi_gian_hien_tai
        )
        && (
            $sp['km_den'] === null
            || $sp['km_den'] >= $thoi_gian_hien_tai
        );

    $sp['gia_ap_dung'] = $khuyenMaiHopLe
        ? (float) $giaKhuyenMai
        : $giaGoc;

    // NOTE: Tính thành tiền theo giá áp dụng và số lượng.
    $sp['thanh_tien'] =
        $sp['gia_ap_dung'] * (int) $sp['so_luong'];

    // NOTE: Kiểm tra tồn kho.
    $hetHang = (
        $sp['ton_kho'] !== null
        && (int) $sp['ton_kho'] < (int) $sp['so_luong']
    );

    // NOTE: Kiểm tra sản phẩm còn đủ điều kiện mua.
    $sp['khong_the_mua'] =
        $sp['trang_thai'] !== 'dang_ban'
        || (int) $sp['hien_thi'] !== 1
        || $hetHang;

    // NOTE: Chỉ tính tổng tiền của sản phẩm được chọn và hợp lệ.
    if (
        (int) $sp['duoc_chon'] === 1
        && !$sp['khong_the_mua']
    ) {
        $tong_tien += $sp['thanh_tien'];
        $tong_so_luong += (int) $sp['so_luong'];
    }
}

unset($sp);
