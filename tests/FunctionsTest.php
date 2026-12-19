<?php
/**
 * Kiểm thử toàn bộ hàm trong backend/core/functions.php
 */

class FunctionsTest extends TestCase {
    protected function setUp(): void {
        test_reset_globals();
    }

    public function test_e_escapes_xss_and_quotes(): void {
        $raw = '<script>alert("xss")</script> & \'test\'';
        $escaped = e($raw);
        $this->assertStringNotContains('<script>', $escaped);
        $this->assertStringContains('&lt;script&gt;', $escaped);
        $this->assertStringContains('&quot;xss&quot;', $escaped);
        $this->assertStringContains('&amp;', $escaped);
        $this->assertStringContains('&#039;test&#039;', $escaped);
    }

    public function test_e_handles_null_and_numbers(): void {
        $this->assertSame('', e(null));
        $this->assertSame('123', e(123));
    }

    public function test_tien_formats_vnd(): void {
        $this->assertSame('0đ', tien(0));
        $this->assertSame('150.000đ', tien(150000));
        $this->assertSame('1.250.500đ', tien(1250500));
        $this->assertSame('-25.000đ', tien(-25000));
        $this->assertSame('100.000đ', tien('99999.6'));
    }

    public function test_p_and_g_trim_and_default(): void {
        $_POST['email'] = '  admin@bookshop.vn  ';
        $_GET['q'] = '  giáo trình python  ';

        $this->assertSame('admin@bookshop.vn', p('email'));
        $this->assertSame('', p('khong_ton_tai'));
        $this->assertSame('giáo trình python', g('q'));
        $this->assertSame('mac_dinh', g('khong_co', 'mac_dinh'));
    }

    public function test_csrf_generates_and_reuses_token(): void {
        $html1 = csrf();
        $token1 = $_SESSION['csrf'] ?? '';

        $this->assertSame(32, strlen($token1));
        $this->assertStringContains('type="hidden"', $html1);
        $this->assertStringContains('name="csrf"', $html1);
        $this->assertStringContains($token1, $html1);

        // Gọi lần 2 phải giữ nguyên token cũ
        $html2 = csrf();
        $this->assertSame($html1, $html2);
    }

    public function test_flash_set_and_get_clears_after_read(): void {
        flash_set('success', 'Lưu thành công');
        $this->assertSame('Lưu thành công', flash_get('success'));
        // Đọc lần 2 phải rỗng
        $this->assertSame('', flash_get('success'));
        $this->assertSame('', flash_get('khong_ton_tai'));
    }

    public function test_chuan_hoa_next_prevents_open_redirect(): void {
        $this->assertSame('/index.php', chuan_hoa_next(''));
        $this->assertSame('/index.php', chuan_hoa_next('https://evil.com'));
        $this->assertSame('/index.php', chuan_hoa_next('//evil.com/phish'));
        $this->assertSame('/index.php', chuan_hoa_next('relative/path'));
    }

    public function test_chuan_hoa_next_strips_base_and_root(): void {
        $this->assertSame('/nguoi_mua/gio_hang.php', chuan_hoa_next(BASE . '/nguoi_mua/gio_hang.php'));
        $this->assertSame('/public/tim_kiem.php?q=php', chuan_hoa_next(ROOT . '/public/tim_kiem.php?q=php'));
        $this->assertSame('/', chuan_hoa_next(BASE));
        $this->assertSame('/public/shop.php?id=3', chuan_hoa_next('/public/shop.php?id=3'));
    }

    public function test_anh_bia_url_returns_safe_svg_fallback(): void {
        $url = anh_bia_url('khong_ton_tai_12345.jpg', 'Lập trình <script> PHP', 2);
        $this->assertStringContains('data:image/svg+xml;charset=UTF-8,', $url);
        $decoded = rawurldecode($url);
        $this->assertStringContains('BOOK SHOP', $decoded);
        $this->assertStringNotContains('<script>', $decoded);
        $this->assertStringContains('&lt;script&gt;', $decoded);
    }

    public function test_phan_trang_single_page_returns_empty(): void {
        $this->assertSame('', phan_trang(0, 1, 12, '/public/tim_kiem.php'));
        $this->assertSame('', phan_trang(10, 1, 12, '/public/tim_kiem.php'));
    }

    public function test_phan_trang_multiple_pages_links_and_active(): void {
        $html = phan_trang(50, 2, 10, '/public/tim_kiem.php?q=sach');
        $this->assertStringContains('class="pagination"', $html);
        $this->assertStringContains('active', $html);
        $this->assertStringContains('q=sach&amp;trang=1', $html);
        $this->assertStringContains('q=sach&amp;trang=3', $html);
        $this->assertStringContains('‹', $html);
        $this->assertStringContains('›', $html);
    }

    public function test_do_manh_mat_khau(): void {
        $this->assertFalse(do_manh_mat_khau('Ab1')['ok']);
        $this->assertFalse(do_manh_mat_khau('abcdefg1')['ok']);  // thiếu chữ hoa
        $this->assertFalse(do_manh_mat_khau('ABCDEFG1')['ok']);  // thiếu chữ thường
        $this->assertFalse(do_manh_mat_khau('Abcdefgh')['ok']);  // thiếu số
        $this->assertTrue(do_manh_mat_khau('BookShop2026')['ok']);
        $this->assertSame('', do_manh_mat_khau('BookShop2026')['msg']);
    }

    public function test_sao_html_clamps_and_renders_stars(): void {
        $s5 = sao_html(7);
        $this->assertStringContains('★★★★★', $s5);
        $this->assertStringContains('aria-label="5/5"', $s5);

        $s0 = sao_html(-2);
        $this->assertStringContains('☆☆☆☆☆', $s0);
        $this->assertStringContains('aria-label="0/5"', $s0);

        $s3 = sao_html(3.2, 'lg');
        $this->assertStringContains('★★★☆☆', $s3);
        $this->assertStringContains('stars-lg', $s3);
    }

    public function test_danh_sach_sp_empty_state(): void {
        ob_start();
        danh_sach_sp([]);
        $html = ob_get_clean();
        $this->assertStringContains('Không có sản phẩm nào', $html);
    }

    public function test_danh_sach_sp_renders_card_and_hot_badge(): void {
        ob_start();
        danh_sach_sp([
            [
                'id' => 7,
                'ten' => 'Giáo trình Mạng máy tính',
                'tac_gia' => 'Nguyễn Văn B',
                'gia' => 89000,
                'anh' => '',
                'luot_ban' => 25,
            ],
        ]);
        $html = ob_get_clean();
        $this->assertStringContains('Giáo trình Mạng máy tính', $html);
        $this->assertStringContains('89.000đ', $html);
        $this->assertStringContains('Bán chạy', $html);
        $this->assertStringContains('san_pham.php?id=7', $html);
    }

    public function test_sql_sp_contains_visibility_and_promo_filters(): void {
        $this->assertStringContains("s.trang_thai = 'dang_ban'", SQL_SP);
        $this->assertStringContains("h.trang_thai = 'hoat_dong'", SQL_SP);
        $this->assertStringContains('h.tam_nghi = 0', SQL_SP);
        $this->assertStringContains('b.gia_khuyen_mai', SQL_SP);
    }

    public function test_tao_thong_bao_inserts_record(): void {
        test_reset_db();
        $user = test_seed_user();

        tao_thong_bao($user['id'], 'Đơn hàng mới', 'Bạn có đơn #101', '/nguoi_ban/don_hang.php');

        $row = q('SELECT * FROM thong_bao WHERE nguoi_dung_id = ?', [$user['id']])->fetch();
        $this->assertNotNull($row);
        $this->assertSame('Đơn hàng mới', $row['tieu_de']);
        $this->assertSame('Bạn có đơn #101', $row['noi_dung']);
        $this->assertSame('/nguoi_ban/don_hang.php', $row['lien_ket']);
    }
}
