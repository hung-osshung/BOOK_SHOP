<?php
require_once __DIR__ . '/../core/app.php';
require_once __DIR__ . '/../core/mail.php';
$loi = '';
if (g('lai') !== '') unset($_SESSION['qmk']);

if (la_post()) {
    $t = $_SESSION['qmk'] ?? null;
    if (!$t) {
        $email = p('email');
        $local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loi = 'Email không hợp lệ';
        } elseif (!mail_da_cau_hinh() && !$local) {
            $loi = 'Hệ thống chưa cấu hình gửi email';
        } else {
            $_SESSION['qmk'] = ['email' => $email, 'sai' => 0];
            if (q("SELECT id FROM nguoi_dung WHERE email = ? AND trang_thai = 'hoat_dong'", [$email])->fetch()) {
                $otp = sprintf('%06d', random_int(0, 999999));
                q("DELETE FROM ma_xac_thuc WHERE email = ? AND loai = 'quen_mat_khau'", [$email]);
                q("INSERT INTO ma_xac_thuc (email, ma, loai, het_han) VALUES (?, ?, 'quen_mat_khau', ?)",
                    [$email, password_hash($otp, PASSWORD_DEFAULT), date('Y-m-d H:i:s', time() + 600)]);
                if (!mail_da_cau_hinh()) $_SESSION['qmk']['demo'] = $otp;  // chỉ hiện trên localhost
                else gui_mail($email, 'Mã đặt lại mật khẩu BOOK SHOP', "Mã của bạn: $otp\nHiệu lực 10 phút.");
            }
            di('/auth/quen_mat_khau.php');
        }
    } else {
        $row = q("SELECT * FROM ma_xac_thuc WHERE email = ? AND loai = 'quen_mat_khau' AND da_dung = 0 AND het_han > ? ORDER BY id DESC LIMIT 1",
            [$t['email'], date('Y-m-d H:i:s')])->fetch();
        $dm = do_manh_mat_khau(p('mat_khau_moi'));
        if (!$dm['ok']) $loi = 'Mật khẩu yếu: ' . $dm['msg'];
        elseif (p('mat_khau_moi') !== p('xac_nhan')) $loi = 'Xác nhận mật khẩu không khớp';
        elseif (!$row || !password_verify(p('otp'), $row['ma'])) {
            $loi = 'Mã không đúng hoặc đã hết hạn';
            if (++$_SESSION['qmk']['sai'] >= 5) {
                if ($row) q('UPDATE ma_xac_thuc SET da_dung = 1 WHERE id = ?', [$row['id']]);
                unset($_SESSION['qmk']);
                $loi = 'Nhập sai quá 5 lần, hãy yêu cầu mã mới';
            }
        } else {
            q('UPDATE nguoi_dung SET mat_khau = ? WHERE email = ?', [password_hash(p('mat_khau_moi'), PASSWORD_DEFAULT), $t['email']]);
            q('UPDATE ma_xac_thuc SET da_dung = 1 WHERE id = ?', [$row['id']]);
            unset($_SESSION['qmk']);
            flash_set('success', 'Đã cập nhật mật khẩu, mời bạn đăng nhập');
            di('/auth/dang_nhap.php');
        }
    }
}
$t = $_SESSION['qmk'] ?? null;