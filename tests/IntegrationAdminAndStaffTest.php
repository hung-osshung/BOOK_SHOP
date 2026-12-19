<?php
/**
 * Integration Test — ADMIN, NHÂN VIÊN, TÀI KHOẢN & PUBLIC
 * Chạy trên database MySQL riêng `book_shop_test` (KHÔNG đụng DB `book_shop` thật).
 */

class IntegrationAdminAndStaffTest extends TestCase {
    private ?PDO $db = null;

    protected function setUp(): void {
        $this->db = test_mysql_connect();
        $this->db->beginTransaction();
        $GLOBALS['pdo'] = $this->db;
        test_reset_globals();
    }

    protected function tearDown(): void {
        if ($this->db && $this->db->inTransaction()) {
            $this->db->rollBack();
        }
    }

    public function test_admin_approve_and_reject_product(): void {
        $admin = test_mysql_seed_user('admin');
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'hoat_dong', 0);
        $sp1 = test_mysql_seed_san_pham($shopId, 'cho_duyet');
        $sp2 = test_mysql_seed_san_pham($shopId, 'cho_duyet');

        // Duyệt SP1
        q("UPDATE san_pham SET trang_thai = 'dang_ban', nguoi_duyet_id = ? WHERE id = ?", [$admin['id'], $sp1]);
        $r1 = q('SELECT trang_thai, nguoi_duyet_id FROM san_pham WHERE id = ?', [$sp1])->fetch();
        $this->assertSame('dang_ban', $r1['trang_thai']);
        $this->assertSame((int)$admin['id'], (int)$r1['nguoi_duyet_id']);

        // Từ chối SP2 kèm lý do
        q("UPDATE san_pham SET trang_thai = 'tu_choi', nguoi_duyet_id = ?, ly_do_tu_choi = ? WHERE id = ?",
            [$admin['id'], 'Thiếu ảnh bìa rõ nét', $sp2]);
        $r2 = q('SELECT trang_thai, ly_do_tu_choi FROM san_pham WHERE id = ?', [$sp2])->fetch();
        $this->assertSame('tu_choi', $r2['trang_thai']);
        $this->assertSame('Thiếu ảnh bìa rõ nét', $r2['ly_do_tu_choi']);
    }

    public function test_admin_approve_and_lock_shop(): void {
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'cho_duyet', 0);

        q("UPDATE shop SET trang_thai = 'hoat_dong' WHERE id = ?", [$shopId]);
        $this->assertSame('hoat_dong', q('SELECT trang_thai FROM shop WHERE id = ?', [$shopId])->fetchColumn());

        q("UPDATE shop SET trang_thai = 'tam_khoa', ly_do = ? WHERE id = ?", ['Vi phạm chính sách', $shopId]);
        $row = q('SELECT trang_thai, ly_do FROM shop WHERE id = ?', [$shopId])->fetch();
        $this->assertSame('tam_khoa', $row['trang_thai']);
        $this->assertSame('Vi phạm chính sách', $row['ly_do']);
    }

    public function test_admin_lock_user_blocks_login_session(): void {
        $user = test_mysql_seed_user('nguoi_mua');
        $_SESSION['user_id'] = $user['id'];
        $this->assertNotNull(nguoi_dung());

        // Admin khóa tài khoản -> hàm nguoi_dung() phải trả về null ngay
        q("UPDATE nguoi_dung SET trang_thai = 'tam_khoa' WHERE id = ?", [$user['id']]);
        $this->assertNull(nguoi_dung());

        // Mở khóa -> hoạt động lại bình thường
        q("UPDATE nguoi_dung SET trang_thai = 'hoat_dong' WHERE id = ?", [$user['id']]);
        $this->assertNotNull(nguoi_dung());
    }

    public function test_admin_manage_danh_muc_banner_and_cau_hinh(): void {
        // Danh mục
        q('INSERT INTO danh_muc (ten, hien_thi) VALUES (?, 1)', ['Sách Kiểm Thử ' . uniqid()]);
        $dmId = (int)$this->db->lastInsertId();
        $this->assertGreaterThan(0, $dmId);

        // Banner
        q('INSERT INTO banner (tieu_de, hinh_anh, hien_thi) VALUES (?, ?, 1)', ['Khuyến mãi Hè', 'banner_test.jpg']);
        $bnId = (int)$this->db->lastInsertId();
        $this->assertGreaterThan(0, $bnId);

        // Cấu hình (upsert)
        $key = 'phi_san_test_' . substr(uniqid(), -5);
        q('INSERT INTO cau_hinh (khoa, gia_tri) VALUES (?, ?) ON DUPLICATE KEY UPDATE gia_tri = VALUES(gia_tri)', [$key, '10']);
        $this->assertSame('10', q('SELECT gia_tri FROM cau_hinh WHERE khoa = ?', [$key])->fetchColumn());
    }

    public function test_admin_assign_task_and_staff_complete_task(): void {
        $admin = test_mysql_seed_user('admin');
        $staff = test_mysql_seed_user('nhan_vien');

        q(
            "INSERT INTO giao_viec (nhan_vien_id, nguoi_giao_id, tieu_de, loai, do_uu_tien, trang_thai)
             VALUES (?, ?, ?, 'duyet_san_pham', 'cao', 'moi')",
            [$staff['id'], $admin['id'], 'Duyệt 5 sách mới']
        );
        $gvId = (int)$this->db->lastInsertId();

        // Nhân viên nhận và hoàn thành việc
        q("UPDATE giao_viec SET trang_thai = 'dang_lam' WHERE id = ? AND nhan_vien_id = ?", [$gvId, $staff['id']]);
        q("UPDATE giao_viec SET trang_thai = 'hoan_thanh', ket_qua = ?, ngay_hoan_thanh = NOW() WHERE id = ? AND nhan_vien_id = ?",
            ['Đã duyệt đủ 5 sách', $gvId, $staff['id']]);

        $gv = q('SELECT trang_thai, ket_qua, ngay_hoan_thanh FROM giao_viec WHERE id = ?', [$gvId])->fetch();
        $this->assertSame('hoan_thanh', $gv['trang_thai']);
        $this->assertSame('Đã duyệt đủ 5 sách', $gv['ket_qua']);
        $this->assertNotNull($gv['ngay_hoan_thanh']);
    }

    public function test_staff_support_ticket_full_lifecycle(): void {
        $buyer = test_mysql_seed_user('nguoi_mua');
        $staff = test_mysql_seed_user('nhan_vien');

        q("INSERT INTO ho_tro (nguoi_dung_id, tieu_de, loai, trang_thai) VALUES (?, 'Lỗi thanh toán', 'thanh_toan', 'moi')",
            [$buyer['id']]);
        $htId = (int)$this->db->lastInsertId();

        $this->assertTrue(ho_tro_nhan($htId, $staff));
        q("UPDATE ho_tro SET trang_thai = 'da_dong', ngay_dong = NOW() WHERE id = ?", [$htId]);
        $status = q('SELECT trang_thai FROM ho_tro WHERE id = ?', [$htId])->fetchColumn();
        $this->assertSame('da_dong', $status);
    }

    public function test_tai_khoan_change_password_and_mark_notification_read(): void {
        $user = test_mysql_seed_user('nguoi_mua');
        $newHash = password_hash('MatKhauMoi2026', PASSWORD_DEFAULT);

        q('UPDATE nguoi_dung SET mat_khau = ? WHERE id = ?', [$newHash, $user['id']]);
        $savedHash = q('SELECT mat_khau FROM nguoi_dung WHERE id = ?', [$user['id']])->fetchColumn();
        $this->assertTrue(password_verify('MatKhauMoi2026', $savedHash));
        $this->assertFalse(password_verify('MatKhau123', $savedHash));

        tao_thong_bao($user['id'], 'Chào mừng', 'Nội dung test');
        q('UPDATE thong_bao SET da_doc = 1 WHERE nguoi_dung_id = ?', [$user['id']]);
        $unread = (int)q('SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id = ? AND da_doc = 0', [$user['id']])->fetchColumn();
        $this->assertSame(0, $unread);
    }

    public function test_admin_resolve_complaint_and_hide_review(): void {
        $admin = test_mysql_seed_user('admin');
        $buyer = test_mysql_seed_user('nguoi_mua');
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'hoat_dong', 0);
        $spId = test_mysql_seed_san_pham($shopId, 'dang_ban');
        $pbId = test_mysql_seed_phien_ban($spId, 'ban_in', 90000, 10, null);
        $order = test_mysql_seed_order($buyer['id'], $shopId, $pbId, 1, 90000, 'hoan_thanh', 'cod');

        q("INSERT INTO tra_hang (don_hang_ct_id, ly_do, so_tien_hoan, trang_thai) VALUES (?, 'Thiếu trang', 90000, 'cho_shop')",
            [$order['ct_id']]);
        $thId = (int)$this->db->lastInsertId();
        q("UPDATE tra_hang SET trang_thai = 'chap_nhan', admin_id = ?, ket_luan_admin = ? WHERE id = ?",
            [$admin['id'], 'Đồng ý hoàn tiền', $thId]);
        $this->assertSame('chap_nhan', q('SELECT trang_thai FROM tra_hang WHERE id = ?', [$thId])->fetchColumn());

        q("INSERT INTO danh_gia (don_hang_ct_id, nguoi_dung_id, san_pham_id, so_sao, noi_dung, hien_thi)
           VALUES (?, ?, ?, 1, 'Spam', 1)", [$order['ct_id'], $buyer['id'], $spId]);
        $dgId = (int)$this->db->lastInsertId();
        q('UPDATE danh_gia SET hien_thi = 0 WHERE id = ?', [$dgId]);
        $this->assertSame(0, (int)q('SELECT hien_thi FROM danh_gia WHERE id = ?', [$dgId])->fetchColumn());
    }
}
