<?php
/**
 * Integration Test — NGƯỜI BÁN (backend/nguoi_ban/)
 * Chạy trên database MySQL riêng `book_shop_test` (KHÔNG đụng DB `book_shop` thật).
 */

class IntegrationSellerTest extends TestCase {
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

    public function test_create_product_and_variants_and_stock_management(): void {
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'hoat_dong', 0);
        $spId = test_mysql_seed_san_pham($shopId, 'cho_duyet');
        $pbIn = test_mysql_seed_phien_ban($spId, 'ban_in', 120000, 3, null);
        $pbDt = test_mysql_seed_phien_ban($spId, 'dien_tu', 60000, null, null);

        // Kiểm tra ngưỡng cảnh báo tồn kho thấp
        q('UPDATE phien_ban SET nguong_canh_bao = 5 WHERE id = ?', [$pbIn]);
        $low = q('SELECT ton_kho, nguong_canh_bao FROM phien_ban WHERE id = ?', [$pbIn])->fetch();
        $this->assertTrue((int)$low['ton_kho'] <= (int)$low['nguong_canh_bao']);

        // Nhập thêm tồn kho
        q('UPDATE phien_ban SET ton_kho = ton_kho + 10 WHERE id = ?', [$pbIn]);
        $after = (int)q('SELECT ton_kho FROM phien_ban WHERE id = ?', [$pbIn])->fetchColumn();
        $this->assertSame(13, $after);

        // Kiểm tra đủ 2 phiên bản bản in + điện tử
        $cnt = (int)q('SELECT COUNT(*) FROM phien_ban WHERE san_pham_id = ?', [$spId])->fetchColumn();
        $this->assertSame(2, $cnt);
        $this->assertNotNull($pbDt);
    }

    public function test_shop_tam_nghi_hides_products_from_public_sql_sp(): void {
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'hoat_dong', 0);
        $spId = test_mysql_seed_san_pham($shopId, 'dang_ban');
        test_mysql_seed_phien_ban($spId, 'ban_in', 90000, 5, 75000);

        // Khi shop mở bán -> phải thấy trong SQL_SP
        $visible = q(SQL_SP . ' AND s.id = ?', [$spId])->fetch();
        $this->assertNotNull($visible);
        $this->assertSame(75000, (int)$visible['gia']);

        // Khi shop tạm nghỉ -> KHÔNG được thấy trong SQL_SP
        q('UPDATE shop SET tam_nghi = 1 WHERE id = ?', [$shopId]);
        $hidden = q(SQL_SP . ' AND s.id = ?', [$spId])->fetch();
        $this->assertFalse($hidden);
    }

    public function test_ma_giam_gia_creation_and_usage_limit(): void {
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'hoat_dong', 0);
        $code = 'TEST' . strtoupper(substr(uniqid(), -5));

        q(
            "INSERT INTO ma_giam_gia (shop_id, ma, loai, gia_tri, giam_toi_da, don_toi_thieu, so_luot, da_dung, hoat_dong)
             VALUES (?, ?, 'phan_tram', 20, 30000, 100000, 2, 0, 1)",
            [$shopId, $code]
        );

        // Tăng lượt dùng 1 lần hợp lệ
        $ok1 = q('UPDATE ma_giam_gia SET da_dung = da_dung + 1 WHERE ma = ? AND da_dung < so_luot AND hoat_dong = 1', [$code])->rowCount();
        $ok2 = q('UPDATE ma_giam_gia SET da_dung = da_dung + 1 WHERE ma = ? AND da_dung < so_luot AND hoat_dong = 1', [$code])->rowCount();
        $ok3 = q('UPDATE ma_giam_gia SET da_dung = da_dung + 1 WHERE ma = ? AND da_dung < so_luot AND hoat_dong = 1', [$code])->rowCount();

        $this->assertSame(1, $ok1);
        $this->assertSame(1, $ok2);
        $this->assertSame(0, $ok3); // vượt quá so_luot = 2 phải bị chặn
    }

    public function test_order_status_progression_for_seller(): void {
        $buyer = test_mysql_seed_user('nguoi_mua');
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'hoat_dong', 0);
        $spId = test_mysql_seed_san_pham($shopId, 'dang_ban');
        $pbId = test_mysql_seed_phien_ban($spId, 'ban_in', 100000, 10, null);
        $order = test_mysql_seed_order($buyer['id'], $shopId, $pbId, 1, 100000, 'cho_xac_nhan', 'cod');

        foreach (['dang_dong_goi', 'dang_giao', 'da_giao'] as $nextState) {
            q('UPDATE don_hang SET trang_thai = ? WHERE id = ? AND shop_id = ?', [$nextState, $order['don_hang_id'], $shopId]);
            $current = q('SELECT trang_thai FROM don_hang WHERE id = ?', [$order['don_hang_id']])->fetchColumn();
            $this->assertSame($nextState, $current);
        }
    }

    public function test_monthly_revenue_report_calculation(): void {
        $buyer = test_mysql_seed_user('nguoi_mua');
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'hoat_dong', 0);
        $spId = test_mysql_seed_san_pham($shopId, 'dang_ban');
        $pbId = test_mysql_seed_phien_ban($spId, 'ban_in', 100000, 20, null);

        // 1 đơn hoàn thành: tiền hàng 200k, giảm giá 20k, phí sàn 18k
        $o1 = test_mysql_seed_order($buyer['id'], $shopId, $pbId, 2, 100000, 'hoan_thanh', 'cod', 20000, 18000);
        // 1 đơn đã hủy (không được cộng vào doanh thu)
        test_mysql_seed_order($buyer['id'], $shopId, $pbId, 1, 100000, 'da_huy', 'cod', 0, 0);
        // 1 hoàn tiền 30k thuộc đơn hoàn thành
        q("INSERT INTO tra_hang (don_hang_ct_id, ly_do, so_tien_hoan, trang_thai) VALUES (?, 'Hoàn 1 phần', 30000, 'da_hoan_tien')",
            [$o1['ct_id']]);

        $r = q(
            "SELECT COUNT(*) AS so_don, COALESCE(SUM(tien_hang - giam_gia), 0) AS doanh_thu, COALESCE(SUM(phi_san), 0) AS phi_san
             FROM don_hang WHERE shop_id = ? AND trang_thai = 'hoan_thanh'",
            [$shopId]
        )->fetch();
        $hoan = (float)q(
            "SELECT COALESCE(SUM(th.so_tien_hoan), 0)
             FROM tra_hang th JOIN don_hang_ct ct ON ct.id = th.don_hang_ct_id JOIN don_hang d ON d.id = ct.don_hang_id
             WHERE d.shop_id = ? AND th.trang_thai IN ('chap_nhan', 'da_hoan_tien')",
            [$shopId]
        )->fetchColumn();

        $thucNhan = (float)$r['doanh_thu'] - (float)$r['phi_san'] - $hoan;
        $this->assertSame(1, (int)$r['so_don']);
        $this->assertSame(180000.0, (float)$r['doanh_thu']);
        $this->assertSame(18000.0, (float)$r['phi_san']);
        $this->assertSame(30000.0, $hoan);
        $this->assertSame(132000.0, $thucNhan);
    }
}
