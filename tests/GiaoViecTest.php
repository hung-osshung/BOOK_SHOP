<?php
/**
 * Kiểm thử chức năng Giao việc nhân viên trong backend/core/giao_viec.php
 */

class GiaoViecTest extends TestCase {
    public function test_constants_are_defined(): void {
        $this->assertArrayHasKey('duyet_san_pham', GV_LOAI);
        $this->assertArrayHasKey('duyet_shop', GV_LOAI);
        $this->assertArrayHasKey('bao_cao', GV_LOAI);
        $this->assertArrayHasKey('ho_tro', GV_LOAI);
        $this->assertArrayHasKey('khac', GV_LOAI);

        $this->assertArrayHasKey('thap', GV_UU_TIEN);
        $this->assertArrayHasKey('trung_binh', GV_UU_TIEN);
        $this->assertArrayHasKey('cao', GV_UU_TIEN);

        $this->assertArrayHasKey('moi', GV_TRANG_THAI);
        $this->assertArrayHasKey('dang_lam', GV_TRANG_THAI);
        $this->assertArrayHasKey('hoan_thanh', GV_TRANG_THAI);
        $this->assertArrayHasKey('da_huy', GV_TRANG_THAI);
    }

    public function test_gv_qua_han_detects_overdue_open_tasks(): void {
        $past = date('Y-m-d H:i:s', time() - 3600);
        $this->assertTrue(gv_qua_han(['han_xu_ly' => $past, 'trang_thai' => 'moi']));
        $this->assertTrue(gv_qua_han(['han_xu_ly' => $past, 'trang_thai' => 'dang_lam']));
    }

    public function test_gv_qua_han_returns_false_for_closed_or_cancelled_tasks(): void {
        $past = date('Y-m-d H:i:s', time() - 3600);
        $this->assertFalse(gv_qua_han(['han_xu_ly' => $past, 'trang_thai' => 'hoan_thanh']));
        $this->assertFalse(gv_qua_han(['han_xu_ly' => $past, 'trang_thai' => 'da_huy']));
    }

    public function test_gv_qua_han_returns_false_for_future_or_empty_deadline(): void {
        $future = date('Y-m-d H:i:s', time() + 86400);
        $this->assertFalse(gv_qua_han(['han_xu_ly' => $future, 'trang_thai' => 'moi']));
        $this->assertFalse(gv_qua_han(['han_xu_ly' => null, 'trang_thai' => 'moi']));
        $this->assertFalse(gv_qua_han(['han_xu_ly' => '', 'trang_thai' => 'dang_lam']));
    }
}
