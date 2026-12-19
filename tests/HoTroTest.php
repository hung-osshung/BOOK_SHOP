<?php
/**
 * Kiểm thử chức năng Hỗ trợ & Nhật ký xử lý trong backend/core/ho_tro.php
 */

class HoTroTest extends TestCase {
    protected function setUp(): void {
        test_reset_globals();
        test_reset_db();
    }

    public function test_constants_are_defined(): void {
        $this->assertArrayHasKey('don_hang', HO_TRO_LOAI);
        $this->assertArrayHasKey('thanh_toan', HO_TRO_LOAI);
        $this->assertArrayHasKey('tai_khoan', HO_TRO_LOAI);
        $this->assertArrayHasKey('shop', HO_TRO_LOAI);
        $this->assertArrayHasKey('khac', HO_TRO_LOAI);

        $this->assertArrayHasKey('moi', HO_TRO_TRANG_THAI);
        $this->assertArrayHasKey('dang_xu_ly', HO_TRO_TRANG_THAI);
        $this->assertArrayHasKey('da_dong', HO_TRO_TRANG_THAI);
        $this->assertSame(5, HO_TRO_TOI_DA_DANG_MO);
    }

    public function test_ghi_lich_su_xu_ly_inserts_and_truncates_reason(): void {
        $admin = test_seed_user(['vai_tro' => 'admin']);
        $longReason = str_repeat('A', 300);

        ghi_lich_su_xu_ly($admin['id'], 'san_pham', 42, 'duyet', $longReason);

        $row = q('SELECT * FROM lich_su_xu_ly WHERE doi_tuong_id = 42')->fetch();
        $this->assertNotNull($row);
        $this->assertSame($admin['id'], (int)$row['admin_id']);
        $this->assertSame('san_pham', $row['loai_doi_tuong']);
        $this->assertSame('duyet', $row['hanh_dong']);
        $this->assertSame(255, mb_strlen($row['ly_do']));
    }

    public function test_ghi_lich_su_xu_ly_allows_null_reason(): void {
        $admin = test_seed_user(['vai_tro' => 'admin']);
        ghi_lich_su_xu_ly($admin['id'], 'ho_tro', 7, 'dong', null);

        $row = q('SELECT * FROM lich_su_xu_ly WHERE doi_tuong_id = 7')->fetch();
        $this->assertNotNull($row);
        $this->assertNull($row['ly_do']);
    }

    public function test_ho_tro_nhan_claims_new_ticket_and_notifies_user(): void {
        $buyer = test_seed_user(['vai_tro' => 'nguoi_mua', 'ho_ten' => 'Khách Hàng']);
        $staff = test_seed_user(['vai_tro' => 'nhan_vien', 'ho_ten' => 'Nhân Viên A']);
        $ticket = test_seed_ho_tro($buyer['id'], ['tieu_de' => 'Không tải được sách PDF']);

        $ok = ho_tro_nhan((int)$ticket['id'], $staff);
        $this->assertTrue($ok);

        $updated = q('SELECT * FROM ho_tro WHERE id = ?', [$ticket['id']])->fetch();
        $this->assertSame('dang_xu_ly', $updated['trang_thai']);
        $this->assertSame((int)$staff['id'], (int)$updated['nhan_vien_id']);

        $log = q('SELECT * FROM lich_su_xu_ly WHERE loai_doi_tuong = ? AND doi_tuong_id = ?', ['ho_tro', $ticket['id']])->fetch();
        $this->assertNotNull($log);
        $this->assertSame('nhan', $log['hanh_dong']);

        $notif = q('SELECT * FROM thong_bao WHERE nguoi_dung_id = ?', [$buyer['id']])->fetch();
        $this->assertNotNull($notif);
        $this->assertStringContains('Nhân Viên A', $notif['noi_dung']);
    }

    public function test_ho_tro_nhan_prevents_double_claim(): void {
        $buyer  = test_seed_user(['vai_tro' => 'nguoi_mua']);
        $staff1 = test_seed_user(['vai_tro' => 'nhan_vien', 'ho_ten' => 'NV 1']);
        $staff2 = test_seed_user(['vai_tro' => 'nhan_vien', 'ho_ten' => 'NV 2']);
        $ticket = test_seed_ho_tro($buyer['id']);

        $this->assertTrue(ho_tro_nhan((int)$ticket['id'], $staff1));
        $this->assertFalse(ho_tro_nhan((int)$ticket['id'], $staff2));

        $after = q('SELECT nhan_vien_id FROM ho_tro WHERE id = ?', [$ticket['id']])->fetch();
        $this->assertSame((int)$staff1['id'], (int)$after['nhan_vien_id']);
    }

    public function test_ho_tro_nhan_fails_on_closed_ticket(): void {
        $buyer = test_seed_user(['vai_tro' => 'nguoi_mua']);
        $staff = test_seed_user(['vai_tro' => 'nhan_vien']);
        $ticket = test_seed_ho_tro($buyer['id'], ['trang_thai' => 'da_dong']);

        $this->assertFalse(ho_tro_nhan((int)$ticket['id'], $staff));
    }

    public function test_ho_tro_tra_ve_hang_doi_only_returns_in_progress_tickets_of_staff(): void {
        $buyer  = test_seed_user(['vai_tro' => 'nguoi_mua']);
        $staff1 = test_seed_user(['vai_tro' => 'nhan_vien']);
        $staff2 = test_seed_user(['vai_tro' => 'nhan_vien']);

        $t1 = test_seed_ho_tro($buyer['id'], ['nhan_vien_id' => $staff1['id'], 'trang_thai' => 'dang_xu_ly']);
        $t2 = test_seed_ho_tro($buyer['id'], ['nhan_vien_id' => $staff1['id'], 'trang_thai' => 'dang_xu_ly']);
        $tClosed = test_seed_ho_tro($buyer['id'], ['nhan_vien_id' => $staff1['id'], 'trang_thai' => 'da_dong']);
        $tOther  = test_seed_ho_tro($buyer['id'], ['nhan_vien_id' => $staff2['id'], 'trang_thai' => 'dang_xu_ly']);

        $count = ho_tro_tra_ve_hang_doi((int)$staff1['id']);
        $this->assertSame(2, $count);

        foreach ([$t1['id'], $t2['id']] as $id) {
            $row = q('SELECT nhan_vien_id, trang_thai, cho_phan_hoi_tu FROM ho_tro WHERE id = ?', [$id])->fetch();
            $this->assertNull($row['nhan_vien_id']);
            $this->assertSame('moi', $row['trang_thai']);
            $this->assertSame('nhan_vien', $row['cho_phan_hoi_tu']);
        }

        // Ticket đã đóng & ticket của nhân viên khác không bị đụng tới
        $closedRow = q('SELECT trang_thai, nhan_vien_id FROM ho_tro WHERE id = ?', [$tClosed['id']])->fetch();
        $this->assertSame('da_dong', $closedRow['trang_thai']);
        $this->assertSame((int)$staff1['id'], (int)$closedRow['nhan_vien_id']);

        $otherRow = q('SELECT trang_thai, nhan_vien_id FROM ho_tro WHERE id = ?', [$tOther['id']])->fetch();
        $this->assertSame('dang_xu_ly', $otherRow['trang_thai']);
        $this->assertSame((int)$staff2['id'], (int)$otherRow['nhan_vien_id']);
    }
}
