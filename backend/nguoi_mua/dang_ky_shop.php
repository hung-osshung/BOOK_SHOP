
<?php
// NOTE: BACKEND - Xử lý chức năng đăng ký Shop.
// NOTE: Người phụ trách: Hưng.

// NOTE: Nạp core hệ thống để sử dụng database, session và các hàm chung.
require_once __DIR__ . '/../core/app.php';

// NOTE: Kiểm tra quyền người mua và người bán.
// NOTE: Trả về thông tin người dùng đang đăng nhập trong biến $u.
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);

// NOTE: Khởi tạo biến lưu thông báo lỗi để frontend hiển thị.
$loi = '';

// NOTE: Kiểm tra người dùng đã có Shop hay chưa.
// NOTE: Mỗi người dùng được kiểm tra thông qua chu_shop_id.
$h = q(
    'SELECT *
     FROM shop
     WHERE chu_shop_id = ?',
    [$u['id']]
)->fetch();

// NOTE: BACKEND - Chỉ xử lý đăng ký nếu người dùng chưa có Shop.
// NOTE: Kiểm tra yêu cầu gửi lên bằng phương thức POST và CSRF.
if (!$h && la_post()) {

    // NOTE: Lấy và kiểm tra tên Shop.
    $ten = trim((string) p('ten'));

    // NOTE: Lấy và kiểm tra địa chỉ lấy hàng.
    $dc = trim((string) p('dc'));

    // NOTE: Kiểm tra các trường bắt buộc.
    if ($ten === '' || $dc === '') {
        $loi = 'Nhập đủ thông tin';
    } else {
        try {

            // NOTE: Lưu thông tin Shop mới vào database.
            // NOTE: Shop được liên kết với người dùng qua chu_shop_id.
            q(
                'INSERT INTO shop
                    (chu_shop_id, ten_shop, dia_chi_lay_hang)
                 VALUES (?, ?, ?)',
                [$u['id'], $ten, $dc]
            );

            // NOTE: Chuyển về trang đăng ký Shop sau khi tạo thành công.
            // NOTE: Có thể điều chỉnh đường dẫn theo cấu trúc dự án.
            di('/nguoi_mua/dang_ky_shop.php');

        } catch (PDOException $ex) {

            // NOTE: Ghi lỗi database để backend kiểm tra.
            error_log('Lỗi đăng ký Shop: ' . $ex->getMessage());

            // NOTE: Thông báo lỗi cho frontend.
            $loi = 'Không thể đăng ký Shop. Tên Shop có thể đã tồn tại.';
        }
    }
}

// NOTE: FRONTEND cần sử dụng biến $h để biết người dùng đã có Shop chưa.
// NOTE: FRONTEND cần sử dụng biến $loi để hiển thị thông báo lỗi.
