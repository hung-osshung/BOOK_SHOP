
<?php
// NOTE: BACKEND - File xử lý chức năng sản phẩm yêu thích.
// NOTE: Người phụ trách: Hưng.
// NOTE: Sử dụng bảng yeu_thich, san_pham và phien_ban trong database.

// NOTE: Lấy thông tin người dùng hiện đang đăng nhập.
$nguoiDung = nguoi_dung();

// NOTE: Lấy ID người dùng từ thông tin đăng nhập.
// NOTE: Đoạn này giả định nguoi_dung() trả về array hoặc object có trường id.
if (is_array($nguoiDung)) {
    $nguoiDungId = (int) ($nguoiDung['id'] ?? 0);
} elseif (is_object($nguoiDung)) {
    $nguoiDungId = (int) ($nguoiDung->id ?? 0);
} else {
    $nguoiDungId = 0;
}

// NOTE: Kiểm tra đăng nhập trước khi sử dụng chức năng yêu thích.
if ($nguoiDungId <= 0) {
    di(BASE . '/auth/dang_nhap.php');
}

// NOTE: Khởi tạo biến thông báo để frontend hiển thị.
$loi = null;
$thongBao = null;

// NOTE: BACKEND - Xử lý các thao tác khi người dùng gửi form POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // NOTE: Kiểm tra phương thức POST và mã CSRF bằng hàm core.
    // NOTE: Không xử lý dữ liệu nếu yêu cầu không hợp lệ.
    if (!la_post()) {
        $loi = 'Yêu cầu không hợp lệ hoặc mã bảo mật đã hết hạn.';
    } else {

        // NOTE: Lấy ID sản phẩm được gửi từ frontend.
        $sanPhamId = (int) p('san_pham_id');

        // NOTE: Kiểm tra ID sản phẩm hợp lệ.
        if ($sanPhamId <= 0) {
            $loi = 'Sản phẩm không hợp lệ.';
        } else {

            try {

                // NOTE: BACKEND - Xử lý thêm sản phẩm vào danh sách yêu thích.
                if (p('them_yeu_thich')) {

                    // NOTE: Kiểm tra sản phẩm có tồn tại trong database.
                    $sanPham = q(
                        "SELECT id
                         FROM san_pham
                         WHERE id = ?
                         LIMIT 1",
                        [$sanPhamId]
                    )->fetch(PDO::FETCH_ASSOC);

                    if (!$sanPham) {
                        $loi = 'Sản phẩm không tồn tại.';
                    } else {

                        // NOTE: Thêm sản phẩm vào bảng yeu_thich.
                        // NOTE: INSERT IGNORE tránh lỗi khi người dùng thêm trùng.
                        q(
                            "INSERT IGNORE INTO yeu_thich
                                (nguoi_dung_id, san_pham_id)
                             VALUES (?, ?)",
                            [$nguoiDungId, $sanPhamId]
                        );

                        flash_set('success', 'Đã thêm sản phẩm vào danh sách yêu thích.');
                        di('/nguoi_mua/yeu_thich.php');
                    }
                }

                // NOTE: BACKEND - Xử lý bỏ sản phẩm khỏi danh sách yêu thích.
                elseif (p('xoa_yeu_thich')) {

                    // NOTE: Chỉ xóa sản phẩm thuộc danh sách của người đang đăng nhập.
                    q(
                        "DELETE FROM yeu_thich
                         WHERE nguoi_dung_id = ?
                           AND san_pham_id = ?",
                        [$nguoiDungId, $sanPhamId]
                    );

                    flash_set('success', 'Đã xóa sản phẩm khỏi danh sách yêu thích.');
                    di('/nguoi_mua/yeu_thich.php');
                }

                // NOTE: Thông báo nếu frontend gửi thao tác không xác định.
                else {
                    $loi = 'Không xác định được thao tác.';
                }

            } catch (Throwable $e) {

                // NOTE: Ghi lỗi kỹ thuật vào log để quản trị viên kiểm tra.
                // NOTE: Không hiển thị chi tiết lỗi SQL cho người dùng.
                error_log('Lỗi yêu thích: ' . $e->getMessage());

                $loi = 'Không thể thực hiện thao tác. Vui lòng thử lại.';
            }
        }
    }
}

// NOTE: BACKEND - Lấy danh sách sản phẩm yêu thích của người đăng nhập.
$dsYeuThich = [];

try {

    // NOTE: Truy vấn bảng yeu_thich và liên kết với bảng san_pham.
    // NOTE: LEFT JOIN phien_ban để lấy thông tin giá sản phẩm.
    // NOTE: Các trường ten, tac_gia, gia, gia_hien_thi được frontend sử dụng.
    $sql = "
        SELECT
            sp.id AS san_pham_id,
            sp.ten,
            sp.tac_gia,
            (SELECT a.duong_dan FROM san_pham_anh a WHERE a.san_pham_id = sp.id ORDER BY a.id ASC LIMIT 1) AS anh,

            MIN(pv.gia) AS gia,

            COALESCE(
                MIN(NULLIF(pv.gia_khuyen_mai, 0)),
                MIN(pv.gia),
                0
            ) AS gia_hien_thi

        FROM yeu_thich yt

        INNER JOIN san_pham sp
            ON sp.id = yt.san_pham_id

        LEFT JOIN phien_ban pv
            ON pv.san_pham_id = sp.id
           AND pv.hien_thi = 1

        WHERE yt.nguoi_dung_id = ?

        GROUP BY
            sp.id,
            sp.ten,
            sp.tac_gia

        ORDER BY sp.id DESC
    ";

    // NOTE: Thực thi truy vấn bằng hàm q() của core.
    // NOTE: Kết quả được lưu vào $dsYeuThich để frontend hiển thị.
    $dsYeuThich = q($sql, [$nguoiDungId])
        ->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $e) {

    // NOTE: Ghi nhận lỗi truy vấn để kiểm tra khi cần.
    error_log('Lỗi lấy danh sách yêu thích: ' . $e->getMessage());

    // NOTE: Gửi thông báo lỗi cho frontend.
    $loi = 'Không thể tải danh sách sản phẩm yêu thích.';
}
