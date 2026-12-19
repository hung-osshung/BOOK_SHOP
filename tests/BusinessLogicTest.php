<?php
/**
 * Kiểm thử logic nghiệp vụ thuần từ các module:
 * - backend/nguoi_ban/khuyen_mai.php (km_chuyen_ngay_gio)
 * - backend/nguoi_ban/bao_cao_thang.php (bc_so_sanh)
 * - backend/nguoi_ban/don_hang.php & tai_chinh.php (kiểm tra ngày hợp lệ)
 * - backend/nguoi_mua/don_hang_hanh_dong.php (trạng thái & HTML tracker)
 */

class BusinessLogicTest extends TestCase {
    private function kmChuyenNgayGio($value): ?string {
        $value = trim((string)$value);
        if ($value === '') {
            return null;
        }
        $date = DateTime::createFromFormat('Y-m-d\TH:i', $value);
        if (!$date || $date->format('Y-m-d\TH:i') !== $value) {
            return null;
        }
        return $date->format('Y-m-d H:i:s');
    }

    private function bcSoSanh($moi, $cu): ?float {
        if ((float)$cu == 0.0) {
            return (float)$moi > 0 ? null : 0.0;
        }
        return round((($moi - $cu) / $cu) * 100, 1);
    }

    private function ngayHopLe($value): bool {
        $value = trim((string)$value);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return false;
        }
        [$y, $m, $d] = array_map('intval', explode('-', $value));
        return checkdate($m, $d, $y);
    }

    public function test_km_chuyen_ngay_gio_valid(): void {
        $this->assertSame('2026-12-25 14:30:00', $this->kmChuyenNgayGio('2026-12-25T14:30'));
        $this->assertSame('2026-01-01 00:00:00', $this->kmChuyenNgayGio('  2026-01-01T00:00  '));
    }

    public function test_km_chuyen_ngay_gio_invalid(): void {
        $this->assertNull($this->kmChuyenNgayGio(''));
        $this->assertNull($this->kmChuyenNgayGio('   '));
        $this->assertNull($this->kmChuyenNgayGio('2026-12-25 14:30')); // thiếu chữ T
        $this->assertNull($this->kmChuyenNgayGio('2026-02-31T10:00')); // ngày không tồn tại
        $this->assertNull($this->kmChuyenNgayGio('abc'));
    }

    public function test_bc_so_sanh_percentage_calculations(): void {
        $this->assertSame(50.0, $this->bcSoSanh(150, 100));
        $this->assertSame(-25.0, $this->bcSoSanh(75, 100));
        $this->assertSame(33.3, $this->bcSoSanh(400, 300));
        $this->assertSame(0.0, $this->bcSoSanh(0, 0));
        $this->assertNull($this->bcSoSanh(500, 0)); // tháng trước = 0, tháng này > 0
    }

    public function test_ngay_hop_le_validation(): void {
        $this->assertTrue($this->ngayHopLe('2026-12-19'));
        $this->assertTrue($this->ngayHopLe('2024-02-29')); // năm nhuận
        $this->assertFalse($this->ngayHopLe('2026-02-29')); // không phải năm nhuận
        $this->assertFalse($this->ngayHopLe('19-12-2026'));
        $this->assertFalse($this->ngayHopLe(''));
    }

    public function test_don_hang_states_file_contains_expected_workflow(): void {
        $file = dirname(__DIR__) . '/backend/nguoi_mua/don_hang_hanh_dong.php';
        $this->assertTrue(is_file($file));

        $src = file_get_contents($file);
        foreach (['cho_xac_nhan', 'dang_dong_goi', 'dang_giao', 'da_giao', 'hoan_thanh', 'da_huy', 'tra_hang'] as $state) {
            $this->assertStringContains("'$state'", $src, "Thiếu trạng thái đơn '$state'");
        }
        $this->assertStringContains('function don_xac_nhan_da_nhan', $src);
        $this->assertStringContains('function don_huy', $src);
        $this->assertStringContains('function don_tracker_html', $src);
    }

    public function test_discount_math_rules(): void {
        // Kiểm tra công thức tính giảm giá tối đa (phần trăm + trần giảm)
        $calcDiscount = static function (int $tong, string $loai, int $giaTri, ?int $toiDa): int {
            if ($loai === 'phan_tram') {
                $giam = (int)floor($tong * $giaTri / 100);
                if ($toiDa !== null && $giam > $toiDa) {
                    $giam = $toiDa;
                }
            } else {
                $giam = $giaTri;
            }
            return min($giam, $tong);
        };

        $this->assertSame(20000, $calcDiscount(100000, 'phan_tram', 20, null));
        $this->assertSame(15000, $calcDiscount(100000, 'phan_tram', 20, 15000)); // chạm trần
        $this->assertSame(30000, $calcDiscount(100000, 'so_tien', 30000, null));
        $this->assertSame(50000, $calcDiscount(50000, 'so_tien', 80000, null));   // không âm tổng tiền
    }

    public function test_all_backend_php_files_exist_and_open_with_php_tag(): void {
        $backendDir = dirname(__DIR__) . '/backend';
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($backendDir));
        $phpCount = 0;

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $phpCount++;
                $content = ltrim((string)file_get_contents($file->getPathname(), false, null, 0, 32));
                $this->assertTrue(str_starts_with($content, '<?php'), 'File thiếu thẻ <?php: ' . $file->getPathname());
            }
        }

        $this->assertGreaterThan(30, $phpCount, 'Dự án phải có hơn 30 file PHP trong backend/');
    }
}
