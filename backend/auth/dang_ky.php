<?php
require_once __DIR__ . '/../core/app.php';
require_once __DIR__ . '/../core/mail.php';

$loi = [];
$thanh_cong = '';
$buoc = (int)($_POST['buoc'] ?? $_GET['buoc'] ?? 1);
$ho_ten = p('ho_ten') ?: g('ho_ten');
$email = p('email') ?: g('email');
$sdt = p('so_dien_thoai') ?: g('so_dien_thoai');
$mat_khau = p('mat_khau');
$xac_nhan = p('xac_nhan_mat_khau');
$otp = p('otp');
$dong_y = isset($_POST['dong_y']);

if (la_post()) {
    if ($buoc === 1) {
        if ($ho_ten === '' || mb_strlen($ho_ten) < 2) {
            $loi['ho_ten'] = 'Họ tên phải từ 2 ký tự trở lên';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loi['email'] = 'Email không hợp lệ';
        } else {
            $ton_tai = q('SELECT id FROM nguoi_dung WHERE email = ?', [$email])->fetch();
            if ($ton_tai) $loi['email'] = 'Email đã được sử dụng';
        }
        if ($sdt !== '') {
            if (!preg_match('/^(0|\+84)[0-9]{9,10}$/', $sdt)) {
                $loi['so_dien_thoai'] = 'Số điện thoại không hợp lệ (VD: 0912345678)';
            } else {
                $ton_tai_sdt = q('SELECT id FROM nguoi_dung WHERE so_dien_thoai = ?', [$sdt])->fetch();
                if ($ton_tai_sdt) $loi['so_dien_thoai'] = 'Số điện thoại đã được sử dụng';
            }
        }
        $dm = do_manh_mat_khau($mat_khau);
        if (!$dm['ok']) {
            $loi['mat_khau'] = 'Mật khẩu yếu: ' . $dm['msg'];
        }
        if ($mat_khau !== $xac_nhan) {
            $loi['xac_nhan_mat_khau'] = 'Xác nhận mật khẩu không khớp';
        }
        if (!$dong_y) {
            $loi['dong_y'] = 'Bạn cần đồng ý với điều khoản sử dụng';
        }

        if (!$loi) {
            $ma_otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $het_han = date('Y-m-d H:i:s', time() + 600);

            q('DELETE FROM ma_xac_thuc WHERE email = ? AND loai = ?', [$email, 'dang_ky']);
            q('INSERT INTO ma_xac_thuc (email, ma, loai, het_han) VALUES (?, ?, ?, ?)',
                [$email, password_hash($ma_otp, PASSWORD_DEFAULT), 'dang_ky', $het_han]);

            $_SESSION['dk_temp'] = [
                'ho_ten' => $ho_ten,
                'email' => $email,
                'so_dien_thoai' => $sdt ?: null,
                'mat_khau' => password_hash($mat_khau, PASSWORD_DEFAULT),
            ];
            unset($_SESSION['dk_otp_demo']);
            if (!mail_da_cau_hinh()) {
                $_SESSION['dk_otp_demo'] = $ma_otp; // DEMO
                $buoc = 2;
            } elseif (gui_mail($email, 'Mã OTP đăng ký BOOK SHOP', "Mã OTP của bạn là: $ma_otp\nMã có hiệu lực trong 10 phút.")) {
                $buoc = 2;
            } else {
                $loi['email'] = 'Không gửi được email OTP, vui lòng thử lại';
            }
        }
    } elseif ($buoc === 2) {
        $temp = $_SESSION['dk_temp'] ?? null;
        if (!$temp) {
            $loi['otp'] = 'Phiên đăng ký hết hạn, vui lòng bắt đầu lại';
            $buoc = 1;
        } else {
            $row = q('SELECT * FROM ma_xac_thuc WHERE email = ? AND loai = ? AND da_dung = 0 AND het_han > NOW() ORDER BY id DESC LIMIT 1',
                [$temp['email'], 'dang_ky'])->fetch();

            if (!$row || !password_verify($otp, $row['ma'])) {
                $loi['otp'] = 'Mã OTP không đúng hoặc đã hết hạn';
            } else {
                try {
                    q('INSERT INTO nguoi_dung (ho_ten, email, so_dien_thoai, mat_khau, vai_tro) VALUES (?, ?, ?, ?, ?)',
                        [$temp['ho_ten'], $temp['email'], $temp['so_dien_thoai'], $temp['mat_khau'], 'nguoi_mua']);
                    q('UPDATE ma_xac_thuc SET da_dung = 1 WHERE id = ?', [$row['id']]);
                    unset($_SESSION['dk_temp'], $_SESSION['dk_otp_demo']);
                    $thanh_cong = 'Đăng ký thành công! Bạn có thể đăng nhập ngay.';
                    $buoc = 3;
                } catch (PDOException $ex) {
                    $loi['otp'] = 'Lỗi hệ thống, email có thể đã được dùng.';
                    $buoc = 1;
                }
            }
        }
    }
}