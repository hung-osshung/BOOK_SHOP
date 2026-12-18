
<?php
// NOTE: BACKEND - Xử lý chức năng yêu cầu trả hàng.
// NOTE: Người phụ trách backend: Hưng.
// NOTE: Sử dụng bảng don_hang, don_hang_ct, tra_hang và cau_hinh.

// NOTE: Lấy thông tin người dùng đang đăng nhập.
$nguoiDung = nguoi_dung();

// NOTE: Lấy ID người dùng từ session.
// NOTE: Giả định nguoi_dung() trả về array hoặc object có trường id.
if (is_array($nguoiDung)) {
    $nguoiDungId = (int) ($nguoiDung['id'] ?? 0);
} elseif (is_object($nguoiDung)) {
    $nguoiDungId = (int) ($nguoiDung->id ?? 0);
} else {
    $nguoiDungId = 0;
}

// NOTE: Kiểm tra người dùng đã đăng nhập.
if ($nguoiDungId <= 0) {
    di(BASE . '/auth/dang_nhap.php');
}

// NOTE: Khởi tạo biến thông báo cho frontend.
$loi = null;
$thongBao = null;
$dsDonHangTra = [];

// NOTE: BACKEND - Lấy số ngày được phép trả hàng từ bảng cau_hinh.
// NOTE: Mặc định 7 ngày nếu chưa có cấu hình.
$soNgayTraHang = 7;

try {
    $cauHinh = q(
        "SELECT gia_tri
         FROM cau_hinh
         WHERE ten = ? 
         LIMIT 1",
        ['ngay_cho_tra_hang']
    )->fetch(PDO::FETCH_ASSOC);

    if ($cauHinh && isset($cauHinh['gia_tri'])) {
        $soNgayTraHang = max(0, (int) $cauHinh['gia_tri']);
    }
} catch (Throwable $e) {
    // NOTE: Không dừng trang nếu không đọc được cấu hình.
    error_log('Lỗi đọc cấu hình trả hàng: ' . $e->getMessage());
}

// NOTE: BACKEND - Xử lý form gửi yêu cầu trả hàng.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // NOTE: Kiểm tra POST và CSRF bằng hàm core.
    if (!la_post()) {
        $loi = 'Yêu cầu không hợp lệ hoặc mã bảo mật đã hết hạn.';
    } else {

        // NOTE: Lấy ID chi tiết đơn hàng từ frontend.
        $donHangCtId = (int) p('don_hang_ct_id');

        // NOTE: Lấy lý do người mua nhập.
        $lyDo = trim((string) p('ly_do'));

        // NOTE: Kiểm tra dữ liệu bắt buộc.
        if ($donHangCtId <= 0 || $lyDo === '') {
            $loi = 'Vui lòng chọn sản phẩm và nhập lý do trả hàng.';
        } else {
            try {

                // NOTE: Kiểm tra sản phẩm có thuộc đơn hàng của người đang đăng nhập.
                // NOTE: Chỉ lấy đơn hàng đã giao hoặc hoàn thành.
                $donHang = q(
                    "SELECT
                        ct.id AS don_hang_ct_id,
                        ct.don_hang_id,
                        ct.ten_san_pham,
                        ct.so_luong,
                        ct.don_gia,
                        dh.nguoi_mua_id,
                        dh.trang_thai,
                        dh.ngay_tao,
                        dh.ngay_hoan_thanh
                     FROM don_hang_ct ct
                     INNER JOIN don_hang dh
                        ON dh.id = ct.don_hang_id
                     WHERE ct.id = ?
                       AND dh.nguoi_mua_id = ?
                     LIMIT 1",
                    [$donHangCtId, $nguoiDungId]
                )->fetch(PDO::FETCH_ASSOC);

                if (!$donHang) {
                    $loi = 'Không tìm thấy sản phẩm trong đơn hàng của bạn.';
                } elseif (!in_array(
                    $donHang['trang_thai'],
                    ['da_giao', 'hoan_thanh'],
                    true
                )) {
                    $loi = 'Đơn hàng chưa đủ điều kiện yêu cầu trả hàng.';
                } else {

                    // NOTE: Xác định ngày bắt đầu tính thời hạn trả hàng.
                    $ngayBatDau = $donHang['ngay_hoan_thanh']
                        ?: $donHang['ngay_tao'];

                    $thoiDiemHetHan = strtotime(
                        $ngayBatDau . ' +' . $soNgayTraHang . ' days'
                    );

                    // NOTE: Kiểm tra thời hạn trả hàng.
                    if (!$thoiDiemHetHan || time() > $thoiDiemHetHan) {
                        $loi = 'Đã hết thời hạn yêu cầu trả hàng.';
                    } else {

                        // NOTE: Kiểm tra sản phẩm đã có yêu cầu trả hàng chưa.
                        $yeuCauCu = q(
                            "SELECT id
                             FROM tra_hang
                             WHERE don_hang_ct_id = ?
                               AND trang_thai NOT IN ('tu_choi', 'da_hoan_tien')
                             LIMIT 1",
                            [$donHangCtId]
                        )->fetch(PDO::FETCH_ASSOC);

                        if ($yeuCauCu) {
                            $loi = 'Sản phẩm này đã có yêu cầu trả hàng đang được xử lý.';
                        } else {

                            // NOTE: BACKEND - Xử lý tệp minh chứng nếu người dùng tải lên.
                            // NOTE: Hưng cần cấu hình thư mục lưu file và kiểm tra MIME,
                            // dung lượng, phần mở rộng trước khi lưu.
                            $minhChung = null;

                            if (
                                isset($_FILES['minh_chung'])
                                && $_FILES['minh_chung']['error'] !== UPLOAD_ERR_NO_FILE
                            ) {
                                $loi = 'Chức năng tải minh chứng cần được cấu hình lưu file an toàn trước khi sử dụng.';
                            }

                            // NOTE: Chỉ tạo yêu cầu khi dữ liệu hợp lệ.
                            if ($loi === null) {

                                // NOTE: Tính số tiền hoàn dự kiến theo chi tiết đơn hàng.
                                // NOTE: Đây là giá trị tham khảo, admin/shop sẽ xử lý kết quả.
                                $soTienHoan = (float) $donHang['don_gia']
                                    * (int) $donHang['so_luong'];

                                // NOTE: Lưu yêu cầu vào bảng tra_hang.
                                // NOTE: Trạng thái ban đầu là cho_shop theo enum database.
                                q(
                                    "INSERT INTO tra_hang (
                                        don_hang_ct_id,
                                        ly_do,
                                        minh_chung,
                                        so_tien_hoan,
                                        trang_thai,
                                        ngay_tao
                                    ) VALUES (?, ?, ?, ?, 'cho_shop', NOW())",
                                    [
                                        $donHangCtId,
                                        $lyDo,
                                        $minhChung,
                                        $soTienHoan
                                    ]
                                );

                                $thongBao = 'Gửi yêu cầu trả hàng thành công.';
                            }
                        }
                    }
                }

            } catch (Throwable $e) {
                // NOTE: Ghi lỗi kỹ thuật để backend kiểm tra.
                error_log('Lỗi gửi yêu cầu trả hàng: ' . $e->getMessage());

                $loi = 'Không thể gửi yêu cầu trả hàng. Vui lòng thử lại.';
            }
        }
    }
}

// NOTE: BACKEND - Lấy danh sách sản phẩm trong đơn hàng đủ điều kiện trả.
// NOTE: Loại những sản phẩm đã có yêu cầu trả hàng chưa bị từ chối hoặc hoàn tiền.
try {

    $dsDonHangTra = q(
        "SELECT
            ct.id AS don_hang_ct_id,
            ct.don_hang_id,
            ct.ten_san_pham,
            ct.so_luong,
            ct.don_gia,
            dh.trang_thai,
            dh.ngay_tao,
            dh.ngay_hoan_thanh
         FROM don_hang_ct ct
         INNER JOIN don_hang dh
            ON dh.id = ct.don_hang_id
         WHERE dh.nguoi_mua_id = ?
           AND dh.trang_thai IN ('da_giao', 'hoan_thanh')
           AND (
                CASE
                    WHEN dh.ngay_hoan_thanh IS NOT NULL
                    THEN DATE_ADD(dh.ngay_hoan_thanh, INTERVAL ? DAY)
                    ELSE DATE_ADD(dh.ngay_tao, INTERVAL ? DAY)
                END
           ) >= NOW()
           AND NOT EXISTS (
                SELECT 1
                FROM tra_hang th
                WHERE th.don_hang_ct_id = ct.id
                  AND th.trang_thai NOT IN ('tu_choi', 'da_hoan_tien')
           )
         ORDER BY dh.ngay_tao DESC",
        [
            $nguoiDungId,
            $soNgayTraHang,
            $soNgayTraHang
        ]
    )->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $e) {

    // NOTE: Ghi lỗi truy vấn danh sách.
    error_log('Lỗi lấy danh sách trả hàng: ' . $e->getMessage());

    $loi = 'Không thể tải danh sách sản phẩm đủ điều kiện trả hàng.';
}
