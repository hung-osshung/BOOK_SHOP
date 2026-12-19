<?php
/**
 * Integration Test — PHÂN QUYỀN HTTP (tự SKIP nếu Apache XAMPP chưa bật).
 * Kiểm tra các trang protected chuyển hướng về đăng nhập khi chưa login.
 */

class IntegrationHttpAccessTest extends TestCase {
    private string $baseUrl = 'http://localhost/BOOK_SHOP/frontend';

    private function httpStatus(string $path): int {
        $ctx = stream_context_create([
            'http' => [
                'method'          => 'GET',
                'timeout'         => 2,
                'follow_location' => 0,
                'ignore_errors'   => true,
            ],
        ]);
        $headers = @get_headers($this->baseUrl . $path, false, $ctx);
        if (!$headers || !isset($headers[0])) {
            $this->markTestSkipped('Apache chưa chạy tại http://localhost/BOOK_SHOP (bật XAMPP để chạy test HTTP)');
        }
        if (preg_match('/\s(\d{3})\s/', $headers[0], $m)) {
            return (int)$m[1];
        }
        return 0;
    }

    public function test_public_pages_return_200(): void {
        $this->assertSame(200, $this->httpStatus('/index.php'));
        $this->assertSame(200, $this->httpStatus('/public/tim_kiem.php'));
        $this->assertSame(200, $this->httpStatus('/auth/dang_nhap.php'));
        $this->assertSame(200, $this->httpStatus('/auth/dang_ky.php'));
    }

    public function test_guest_is_redirected_from_protected_role_pages(): void {
        $protectedRoutes = [
            '/nguoi_mua/gio_hang.php',
            '/nguoi_mua/don_hang.php',
            '/nguoi_ban/tong_quan.php',
            '/nhan_vien/index.php',
            '/admin/index.php',
            '/tai_khoan/ho_so.php',
        ];

        foreach ($protectedRoutes as $route) {
            $code = $this->httpStatus($route);
            $this->assertTrue(in_array($code, [302, 303, 401, 403], true), "Route {$route} trả mã {$code} (mong đợi chặn khách chưa đăng nhập)");
        }
    }
}
