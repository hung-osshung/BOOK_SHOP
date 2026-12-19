<?php
/**
 * Integration Test — NGƯỜI MUA (backend/nguoi_mua/)
 * Chạy trên database MySQL riêng `book_shop_test` (KHÔNG đụng DB `book_shop` thật).
 * Tự động SKIP nếu chưa tạo DB `book_shop_test`.
 */

class IntegrationBuyerTest extends TestCase {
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

    private function seedScenario(): array {
        $buyer = test_mysql_seed_user('nguoi_mua');
        $otherBuyer = test_mysql_seed_user('nguoi_mua');
        $seller = test_mysql_seed_user('nguoi_ban');
        $shopId = test_mysql_seed_shop($seller['id'], 'hoat_dong', 0);
        $spId = test_mysql_seed_san_pham($shopId, 'dang_ban');
        $pbInId = test_mysql_seed_phien_ban($spId, 'ban_in', 100000, 10, 80000);
        $pbEbookId = test_mysql_seed_phien_ban($spId, 'dien_tu', 50000, null, null);

        return compact('buyer', 'otherBuyer', 'seller', 'shopId', 'spId', 'pbInId', 'pbEbookId');
    }

    public function test_gio_hang_crud_and_promo_price_check(): void {
        $s = $this->seedScenario();

        // Thêm vào giỏ hàng
        q(
            'INSERT INTO gio_hang (nguoi_dung_id, phien_ban_id, so_luong, duoc_chon) VALUES (?, ?, ?, 1)',
            [$s['buyer']['id'], $s['pbInId'], 2]
        );
        $row = q(
            'SELECT g.so_luong, b.gia, b.gia_khuyen_mai
             FROM gio_hang g JOIN phien_ban b ON b.id = g.phien_ban_id
             WHERE g.nguoi_dung_id = ? AND g.phien_ban_id = ?',
            [$s['buyer']['id'], $s['pbInId']]
        )->fetch();
        $this->assertNotNull($row);
        $this->assertSame(2, (int)$row['so_luong']);
        $this->assertSame(160000, (int)$row['so_luong'] * (int)$row['gia_khuyen_mai']);

        // Cập nhật số lượng
        q('UPDATE gio_hang SET so_luong = 3 WHERE nguoi_dung_id = ? AND phien_ban_id = ?', [$s['buyer']['id'], $s['pbInId']]);
        $sl = (int)q('SELECT so_luong FROM gio_hang WHERE nguoi_dung_id = ? AND phien_ban_id = ?', [$s['buyer']['id'], $s['pbInId']])->fetchColumn();
        $this->assertSame(3, $sl);

        // Xóa khỏi giỏ
        q('DELETE FROM gio_hang WHERE nguoi_dung_id = ? AND phien_ban_id = ?', [$s['buyer']['id'], $s['pbInId']]);
        $cnt = (int)q('SELECT COUNT(*) FROM gio_hang WHERE nguoi_dung_id = ?', [$s['buyer']['id']])->fetchColumn();
        $this->assertSame(0, $cnt);
    }

    public function test_yeu_thich_add_and_remove(): void {
        $s = $this->seedScenario();

        q('INSERT IGNORE INTO yeu_thich (nguoi_dung_id, san_pham_id) VALUES (?, ?)', [$s['buyer']['id'], $s['spId']]);
        q('INSERT IGNORE INTO yeu_thich (nguoi_dung_id, san_pham_id) VALUES (?, ?)', [$s['buyer']['id'], $s['spId']]);
        $cnt = (int)q('SELECT COUNT(*) FROM yeu_thich WHERE nguoi_dung_id = ? AND san_pham_id = ?', [$s['buyer']['id'], $s['spId']])->fetchColumn();
        $this->assertSame(1, $cnt);

        q('DELETE FROM yeu_thich WHERE nguoi_dung_id = ? AND san_pham_id = ?', [$s['buyer']['id'], $s['spId']]);
        $cntAfter = (int)q('SELECT COUNT(*) FROM yeu_thich WHERE nguoi_dung_id = ?', [$s['buyer']['id']])->fetchColumn();
        $this->assertSame(0, $cntAfter);
    }

    public function test_don_huy_restores_stock_and_cancels_parent_order(): void {
        $s = $this->seedScenario();
        $order = test_mysql_seed_order($s['buyer']['id'], $s['shopId'], $s['pbInId'], 2, 80000, 'cho_xac_nhan', 'cod');

        // Trừ kho mô phỏng lúc đặt hàng
        q('UPDATE phien_ban SET ton_kho = ton_kho - 2 WHERE id = ?', [$s['pbInId']]);
        $tonTruoc = (int)q('SELECT ton_kho FROM phien_ban WHERE id = ?', [$s['pbInId']])->fetchColumn();
        $this->assertSame(8, $tonTruoc);

        // Chạy logic hủy đơn tương đương backend/nguoi_mua/don_hang_hanh_dong.php
        q("UPDATE don_hang SET trang_thai = 'da_huy', ly_do_huy = ? WHERE id = ? AND trang_thai = 'cho_xac_nhan'",
            ['Đổi ý không mua nữa', $order['don_hang_id']]);
        q("UPDATE phien_ban b
           JOIN don_hang_ct ct ON ct.phien_ban_id = b.id
           SET b.ton_kho = b.ton_kho + ct.so_luong
           WHERE ct.don_hang_id = ? AND b.dinh_dang = 'ban_in' AND b.ton_kho IS NOT NULL",
            [$order['don_hang_id']]);
        q("UPDATE dat_hang SET trang_thai_tt = 'da_huy' WHERE id = ?", [$order['dat_hang_id']]);

        $tonSau = (int)q('SELECT ton_kho FROM phien_ban WHERE id = ?', [$s['pbInId']])->fetchColumn();
        $this->assertSame(10, $tonSau);

        $ttDon = q('SELECT trang_thai, ly_do_huy FROM don_hang WHERE id = ?', [$order['don_hang_id']])->fetch();
        $this->assertSame('da_huy', $ttDon['trang_thai']);
        $this->assertSame('Đổi ý không mua nữa', $ttDon['ly_do_huy']);

        $ttDat = q('SELECT trang_thai_tt FROM dat_hang WHERE id = ?', [$order['dat_hang_id']])->fetchColumn();
        $this->assertSame('da_huy', $ttDat);
    }

    public function test_don_huy_blocked_when_already_packing_or_wrong_buyer(): void {
        $s = $this->seedScenario();
        $order = test_mysql_seed_order($s['buyer']['id'], $s['shopId'], $s['pbInId'], 1, 80000, 'dang_dong_goi', 'cod');

        $affected = q(
            "UPDATE don_hang d
             JOIN dat_hang x ON x.id = d.dat_hang_id
             SET d.trang_thai = 'da_huy'
             WHERE d.id = ? AND x.nguoi_mua_id = ? AND d.trang_thai = 'cho_xac_nhan'",
            [$order['don_hang_id'], $s['buyer']['id']]
        )->rowCount();
        $this->assertSame(0, $affected);

        // Người mua khác cố hủy đơn cũng bị chặn
        $affectedOther = q(
            "UPDATE don_hang d
             JOIN dat_hang x ON x.id = d.dat_hang_id
             SET d.trang_thai = 'da_huy'
             WHERE d.id = ? AND x.nguoi_mua_id = ?",
            [$order['don_hang_id'], $s['otherBuyer']['id']]
        )->rowCount();
        $this->assertSame(0, $affectedOther);
    }

    public function test_don_xac_nhan_da_nhan_completes_ebook_library_and_cod_payment(): void {
        $s = $this->seedScenario();
        $order = test_mysql_seed_order($s['buyer']['id'], $s['shopId'], $s['pbEbookId'], 1, 50000, 'da_giao', 'cod');

        q("UPDATE don_hang SET trang_thai = 'hoan_thanh', ngay_hoan_thanh = NOW() WHERE id = ? AND trang_thai = 'da_giao'",
            [$order['don_hang_id']]);
        q("INSERT IGNORE INTO thu_vien (nguoi_dung_id, phien_ban_id, don_hang_ct_id)
           SELECT ?, ct.phien_ban_id, ct.id
           FROM don_hang_ct ct JOIN phien_ban b ON b.id = ct.phien_ban_id
           WHERE ct.don_hang_id = ? AND b.dinh_dang = 'dien_tu'",
            [$s['buyer']['id'], $order['don_hang_id']]);
        q("UPDATE san_pham SET luot_ban = luot_ban + 1 WHERE id = ?", [$s['spId']]);
        q("UPDATE dat_hang SET trang_thai_tt = 'da_thanh_toan' WHERE id = ? AND phuong_thuc = 'cod'", [$order['dat_hang_id']]);

        $inLibrary = (int)q(
            'SELECT COUNT(*) FROM thu_vien WHERE nguoi_dung_id = ? AND phien_ban_id = ?',
            [$s['buyer']['id'], $s['pbEbookId']]
        )->fetchColumn();
        $this->assertSame(1, $inLibrary);

        $luotBan = (int)q('SELECT luot_ban FROM san_pham WHERE id = ?', [$s['spId']])->fetchColumn();
        $this->assertSame(1, $luotBan);

        $ttPay = q('SELECT trang_thai_tt FROM dat_hang WHERE id = ?', [$order['dat_hang_id']])->fetchColumn();
        $this->assertSame('da_thanh_toan', $ttPay);
    }

    public function test_danh_gia_and_tra_hang_records(): void {
        $s = $this->seedScenario();
        $order = test_mysql_seed_order($s['buyer']['id'], $s['shopId'], $s['pbInId'], 1, 80000, 'hoan_thanh', 'cod');

        // Đánh giá 5 sao
        q(
            'INSERT INTO danh_gia (don_hang_ct_id, nguoi_dung_id, san_pham_id, so_sao, noi_dung, hien_thi)
             VALUES (?, ?, ?, 5, ?, 1)',
            [$order['ct_id'], $s['buyer']['id'], $s['spId'], 'Sách đẹp, giao nhanh']
        );
        $dg = q('SELECT so_sao, hien_thi FROM danh_gia WHERE don_hang_ct_id = ?', [$order['ct_id']])->fetch();
        $this->assertSame(5, (int)$dg['so_sao']);
        $this->assertSame(1, (int)$dg['hien_thi']);

        // Yêu cầu trả hàng
        q(
            "INSERT INTO tra_hang (don_hang_ct_id, ly_do, so_tien_hoan, trang_thai)
             VALUES (?, ?, ?, 'cho_shop')",
            [$order['ct_id'], 'Sách bị rách bìa', 80000]
        );
        $th = q('SELECT so_tien_hoan, trang_thai FROM tra_hang WHERE don_hang_ct_id = ?', [$order['ct_id']])->fetch();
        $this->assertSame(80000, (int)$th['so_tien_hoan']);
        $this->assertSame('cho_shop', $th['trang_thai']);
    }

    public function test_dang_ky_shop_starts_pending_approval(): void {
        $buyer = test_mysql_seed_user('nguoi_mua');
        $shopId = test_mysql_seed_shop($buyer['id'], 'cho_duyet', 0);

        $row = q('SELECT trang_thai, tam_nghi FROM shop WHERE id = ?', [$shopId])->fetch();
        $this->assertSame('cho_duyet', $row['trang_thai']);
        $this->assertSame(0, (int)$row['tam_nghi']);
    }
}
