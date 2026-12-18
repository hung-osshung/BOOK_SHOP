<?php
/* ==================== GIAO VIỆC CHO NHÂN VIÊN: HẰNG SỐ & HÀM DÙNG CHUNG ==================== */

const GV_LOAI = [
    'duyet_san_pham' => 'Duyệt sản phẩm',
    'duyet_shop'     => 'Duyệt Shop',
    'bao_cao'        => 'Xử lý báo cáo / đánh giá',
    'ho_tro'         => 'Hỗ trợ người dùng',
    'khac'           => 'Việc khác',
];

const GV_UU_TIEN = [
    'thap'       => 'Thấp',
    'trung_binh' => 'Trung bình',
    'cao'        => 'Cao',
];

const GV_TRANG_THAI = [
    'moi'        => 'Mới giao',
    'dang_lam'   => 'Đang làm',
    'hoan_thanh' => 'Hoàn thành',
    'da_huy'     => 'Đã hủy',
];

/** Việc còn mở và đã quá hạn? */
function gv_qua_han(array $r): bool {
    return !empty($r['han_xu_ly'])
        && in_array($r['trang_thai'], ['moi', 'dang_lam'], true)
        && strtotime($r['han_xu_ly']) < time();
}

/** Tự tạo bảng giao_viec nếu DB chưa chạy migration (an toàn khi gọi nhiều lần) */
function gv_dam_bao_bang(): void {
    static $xong = false;
    if ($xong) return;
    $xong = true;
    global $pdo;
    try {
        $pdo->query('SELECT 1 FROM giao_viec LIMIT 1');
    } catch (Throwable $e) {
        $pdo->exec("CREATE TABLE IF NOT EXISTS `giao_viec` (
          `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
          `nhan_vien_id` int(10) UNSIGNED NOT NULL,
          `nguoi_giao_id` int(10) UNSIGNED NOT NULL,
          `tieu_de` varchar(200) NOT NULL,
          `noi_dung` text DEFAULT NULL,
          `loai` enum('duyet_san_pham','duyet_shop','bao_cao','ho_tro','khac') NOT NULL DEFAULT 'khac',
          `do_uu_tien` enum('thap','trung_binh','cao') NOT NULL DEFAULT 'trung_binh',
          `han_xu_ly` datetime DEFAULT NULL,
          `trang_thai` enum('moi','dang_lam','hoan_thanh','da_huy') NOT NULL DEFAULT 'moi',
          `ket_qua` text DEFAULT NULL,
          `ngay_tao` datetime NOT NULL DEFAULT current_timestamp(),
          `ngay_cap_nhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          `ngay_hoan_thanh` datetime DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `idx_gv_nhan_vien` (`nhan_vien_id`,`trang_thai`),
          KEY `idx_gv_nguoi_giao` (`nguoi_giao_id`),
          CONSTRAINT `giao_viec_ibfk_1` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nguoi_dung` (`id`),
          CONSTRAINT `giao_viec_ibfk_2` FOREIGN KEY (`nguoi_giao_id`) REFERENCES `nguoi_dung` (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
}
