<?php
/**
 * Kiểm thử xác thực & phân quyền:
 * - backend/core/auth.php (nguoi_dung, yeu_cau_vai_tro)
 * - backend/core/ho_tro.php (la_noi_bo)
 * - Quy tắc kiểm tra đăng nhập/đăng ký (backend/auth/dang_nhap.php & dang_ky.php)
 */

class AuthTest extends TestCase {
    protected function setUp(): void {
        test_reset_globals();
        test_reset_db();
    }

    public function test_nguoi_dung_returns_null_without_session(): void {
        $this->assertNull(nguoi_dung());
    }

    public function test_nguoi_dung_returns_null_for_nonexistent_id(): void {
        $_SESSION['user_id'] = 99999;
        $this->assertNull(nguoi_dung());
    }

    public function test_nguoi_dung_returns_null_for_locked_account(): void {
        $locked = test_seed_user(['trang_thai' => 'khoa', 'vai_tro' => 'nguoi_mua']);
        $_SESSION['user_id'] = $locked['id'];
        $this->assertNull(nguoi_dung());
    }

    public function test_nguoi_dung_returns_active_user(): void {
        $user = test_seed_user(['ho_ten' => 'Trần Thị B', 'vai_tro' => 'nguoi_ban']);
        $_SESSION['user_id'] = $user['id'];

        $current = nguoi_dung();
        $this->assertNotNull($current);
        $this->assertSame('Trần Thị B', $current['ho_ten']);
        $this->assertSame('nguoi_ban', $current['vai_tro']);
    }

    public function test_yeu_cau_vai_tro_allows_matching_role(): void {
        $admin = test_seed_user(['vai_tro' => 'admin']);
        $_SESSION['user_id'] = $admin['id'];

        $result = yeu_cau_vai_tro(['admin']);
        $this->assertSame($admin['id'], $result['id']);
        $this->assertSame('admin', $result['vai_tro']);
    }

    public function test_yeu_cau_vai_tro_allows_multiple_roles(): void {
        $staff = test_seed_user(['vai_tro' => 'nhan_vien']);
        $_SESSION['user_id'] = $staff['id'];

        $result = yeu_cau_vai_tro(['nhan_vien', 'admin']);
        $this->assertSame('nhan_vien', $result['vai_tro']);
    }

    public function test_la_noi_bo_role_matrix(): void {
        $this->assertFalse(la_noi_bo(null));
        $this->assertFalse(la_noi_bo(['vai_tro' => 'nguoi_mua']));
        $this->assertFalse(la_noi_bo(['vai_tro' => 'nguoi_ban']));
        $this->assertTrue(la_noi_bo(['vai_tro' => 'nhan_vien']));
        $this->assertTrue(la_noi_bo(['vai_tro' => 'admin']));
    }

    public function test_password_hash_and_verify_behavior(): void {
        $plain = 'BookShop@2026';
        $hash = password_hash($plain, PASSWORD_DEFAULT);

        $this->assertTrue(password_verify($plain, $hash));
        $this->assertFalse(password_verify('SaiMatKhau1', $hash));
        $this->assertFalse(password_verify('', $hash));
    }

    public function test_dang_ky_validation_rules(): void {
        // Email hợp lệ / không hợp lệ
        $this->assertTrue((bool)filter_var('sinhvien@dut.udn.vn', FILTER_VALIDATE_EMAIL));
        $this->assertFalse((bool)filter_var('khong-phai-email', FILTER_VALIDATE_EMAIL));

        // Regex số điện thoại Việt Nam dùng trong backend/auth/dang_ky.php
        $vnPhoneRegex = '/^(0|\+84)[0-9]{9,10}$/';
        $this->assertSame(1, preg_match($vnPhoneRegex, '0912345678'));
        $this->assertSame(1, preg_match($vnPhoneRegex, '+84912345678'));
        $this->assertSame(0, preg_match($vnPhoneRegex, '12345'));
        $this->assertSame(0, preg_match($vnPhoneRegex, '09123abc78'));
    }

    public function test_dang_nhap_return_url_sanitization(): void {
        // Khớp logic trong backend/auth/dang_nhap.php
        $sanitize = static function (string $return): string {
            if (!str_starts_with($return, '/') || str_contains($return, '://')) {
                return '/index.php';
            }
            return $return;
        };

        $this->assertSame('/index.php', $sanitize('https://attacker.com'));
        $this->assertSame('/index.php', $sanitize('index.php'));
        $this->assertSame('/nguoi_mua/don_hang.php', $sanitize('/nguoi_mua/don_hang.php'));
    }
}
