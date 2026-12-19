<?php
/**
 * Bootstrap cho bộ unit test BOOK_SHOP.
 * - KHÔNG kết nối tới MySQL thật (dùng SQLite in-memory để test an toàn).
 * - Nạp trực tiếp các file hàm thật trong backend/core/.
 */

if (!defined('ROOT')) {
    define('ROOT', '/BOOK_SHOP');
}
if (!defined('BASE')) {
    define('BASE', ROOT . '/frontend');
}

// Khởi tạo biến superglobal mặc định cho môi trường CLI
$_SESSION = $_SESSION ?? [];
$_POST    = $_POST ?? [];
$_GET     = $_GET ?? [];
$_SERVER['REQUEST_METHOD'] = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$_SERVER['REQUEST_URI']    = $_SERVER['REQUEST_URI'] ?? '/BOOK_SHOP/frontend/index.php';

// Nạp framework test
require_once __DIR__ . '/TestFramework.php';

// Nạp các file lõi của dự án (bỏ qua app.php và db.php để không gọi session_start() / MySQL thật)
$coreDir = dirname(__DIR__) . '/backend/core';
require_once $coreDir . '/functions.php';
require_once $coreDir . '/auth.php';
require_once $coreDir . '/ho_tro.php';
require_once $coreDir . '/giao_viec.php';
require_once $coreDir . '/mail.php';

/**
 * Tạo lại database SQLite in-memory mô phỏng các bảng dùng bởi backend/core/.
 */
function test_reset_db(): PDO {
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        throw new TestSkippedException('PHP trên máy bạn chưa bật extension pdo_sqlite');
    }

    $pdo = new PDO('sqlite::memory:', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE nguoi_dung (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ho_ten TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            so_dien_thoai TEXT DEFAULT NULL,
            mat_khau TEXT DEFAULT NULL,
            vai_tro TEXT NOT NULL DEFAULT 'nguoi_mua',
            trang_thai TEXT NOT NULL DEFAULT 'hoat_dong'
        );

        CREATE TABLE thong_bao (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nguoi_dung_id INTEGER NOT NULL,
            tieu_de TEXT NOT NULL,
            noi_dung TEXT DEFAULT '',
            lien_ket TEXT DEFAULT NULL,
            da_doc INTEGER NOT NULL DEFAULT 0,
            ngay_tao TEXT DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE lich_su_xu_ly (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            admin_id INTEGER NOT NULL,
            loai_doi_tuong TEXT NOT NULL,
            doi_tuong_id INTEGER NOT NULL,
            hanh_dong TEXT NOT NULL,
            ly_do TEXT DEFAULT NULL,
            ngay_tao TEXT DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE ho_tro (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nguoi_dung_id INTEGER NOT NULL,
            nhan_vien_id INTEGER DEFAULT NULL,
            loai TEXT NOT NULL DEFAULT 'khac',
            tieu_de TEXT NOT NULL,
            trang_thai TEXT NOT NULL DEFAULT 'moi',
            cho_phan_hoi_tu TEXT NOT NULL DEFAULT 'nhan_vien',
            ngay_tao TEXT DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE giao_viec (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nhan_vien_id INTEGER NOT NULL,
            nguoi_giao_id INTEGER NOT NULL,
            tieu_de TEXT NOT NULL,
            noi_dung TEXT DEFAULT NULL,
            loai TEXT NOT NULL DEFAULT 'khac',
            do_uu_tien TEXT NOT NULL DEFAULT 'trung_binh',
            han_xu_ly TEXT DEFAULT NULL,
            trang_thai TEXT NOT NULL DEFAULT 'moi',
            ket_qua TEXT DEFAULT NULL
        );
    ");

    $GLOBALS['pdo'] = $pdo;
    return $pdo;
}

/**
 * Reset session & HTTP globals trước mỗi test case.
 */
function test_reset_globals(): void {
    $_SESSION = [];
    $_POST    = [];
    $_GET     = [];
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI']    = '/BOOK_SHOP/frontend/index.php';
}

/**
 * Tạo nhanh 1 user giả trong SQLite in-memory.
 */
function test_seed_user(array $override = []): array {
    $data = array_merge([
        'ho_ten'        => 'Nguyễn Văn A',
        'email'         => 'user' . uniqid() . '@example.com',
        'so_dien_thoai' => null,
        'mat_khau'      => password_hash('MatKhau123', PASSWORD_DEFAULT),
        'vai_tro'       => 'nguoi_mua',
        'trang_thai'    => 'hoat_dong',
    ], $override);

    q(
        'INSERT INTO nguoi_dung (ho_ten, email, so_dien_thoai, mat_khau, vai_tro, trang_thai)
         VALUES (?, ?, ?, ?, ?, ?)',
        [
            $data['ho_ten'],
            $data['email'],
            $data['so_dien_thoai'],
            $data['mat_khau'],
            $data['vai_tro'],
            $data['trang_thai'],
        ]
    );

    $id = (int)$GLOBALS['pdo']->lastInsertId();
    return q('SELECT * FROM nguoi_dung WHERE id = ?', [$id])->fetch();
}

/**
 * Tạo nhanh 1 yêu cầu hỗ trợ giả trong SQLite in-memory.
 */
function test_seed_ho_tro(int $userId, array $override = []): array {
    $data = array_merge([
        'nguoi_dung_id'   => $userId,
        'nhan_vien_id'    => null,
        'loai'            => 'don_hang',
        'tieu_de'         => 'Cần hỗ trợ đơn hàng',
        'trang_thai'      => 'moi',
        'cho_phan_hoi_tu' => 'nhan_vien',
    ], $override);

    q(
        'INSERT INTO ho_tro (nguoi_dung_id, nhan_vien_id, loai, tieu_de, trang_thai, cho_phan_hoi_tu)
         VALUES (?, ?, ?, ?, ?, ?)',
        [
            $data['nguoi_dung_id'],
            $data['nhan_vien_id'],
            $data['loai'],
            $data['tieu_de'],
            $data['trang_thai'],
            $data['cho_phan_hoi_tu'],
        ]
    );

    $id = (int)$GLOBALS['pdo']->lastInsertId();
    return q('SELECT * FROM ho_tro WHERE id = ?', [$id])->fetch();
}

/* =====================================================================
 * MYSQL INTEGRATION TEST HELPERS (dùng DB riêng `book_shop_test`)
 * Tất cả test đều bọc trong transaction và rollback sau khi chạy xong.
 * ===================================================================== */

function test_mysql_connect(): PDO {
    $host = getenv('BOOK_SHOP_TEST_DB_HOST') ?: 'localhost';
    $db   = getenv('BOOK_SHOP_TEST_DB_NAME') ?: 'book_shop_test';
    $user = getenv('BOOK_SHOP_TEST_DB_USER') ?: 'root';
    $pass = getenv('BOOK_SHOP_TEST_DB_PASS') ?: '';

    try {
        return new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (Throwable $e) {
        throw new TestSkippedException("Chưa có DB MySQL '{$db}' (xem tests/README.md để tạo nhanh)");
    }
}

function test_mysql_seed_user(string $vaiTro = 'nguoi_mua', string $trangThai = 'hoat_dong'): array {
    $email = $vaiTro . '_' . uniqid() . '@test.local';
    $hash = password_hash('MatKhau123', PASSWORD_DEFAULT);
    q(
        'INSERT INTO nguoi_dung (ho_ten, email, mat_khau, vai_tro, trang_thai) VALUES (?, ?, ?, ?, ?)',
        ['Test ' . $vaiTro, $email, $hash, $vaiTro, $trangThai]
    );
    $id = (int)$GLOBALS['pdo']->lastInsertId();
    return q('SELECT * FROM nguoi_dung WHERE id = ?', [$id])->fetch();
}

function test_mysql_seed_shop(int $chuShopId, string $trangThai = 'hoat_dong', int $tamNghi = 0): int {
    q(
        'INSERT INTO shop (chu_shop_id, ten_shop, mo_ta, dia_chi_lay_hang, trang_thai, tam_nghi) VALUES (?, ?, ?, ?, ?, ?)',
        [$chuShopId, 'Shop Test ' . uniqid(), 'Mô tả test', 'Đà Nẵng', $trangThai, $tamNghi]
    );
    return (int)$GLOBALS['pdo']->lastInsertId();
}

function test_mysql_seed_san_pham(int $shopId, string $trangThai = 'dang_ban'): int {
    $dmId = q('SELECT id FROM danh_muc LIMIT 1')->fetchColumn();
    if (!$dmId) {
        q('INSERT INTO danh_muc (ten, hien_thi) VALUES (?, 1)', ['Danh mục test ' . uniqid()]);
        $dmId = (int)$GLOBALS['pdo']->lastInsertId();
    }
    q(
        'INSERT INTO san_pham (shop_id, danh_muc_id, ten, tac_gia, trang_thai) VALUES (?, ?, ?, ?, ?)',
        [$shopId, (int)$dmId, 'Sách Test ' . uniqid(), 'Tác giả A', $trangThai]
    );
    return (int)$GLOBALS['pdo']->lastInsertId();
}

function test_mysql_seed_phien_ban(int $spId, string $dinhDang, int $gia, ?int $tonKho, ?int $giaKm): int {
    q(
        "INSERT INTO phien_ban (san_pham_id, dinh_dang, tinh_trang, gia, gia_khuyen_mai, ton_kho, hien_thi)
         VALUES (?, ?, 'moi', ?, ?, ?, 1)",
        [$spId, $dinhDang, $gia, $giaKm, $tonKho]
    );
    return (int)$GLOBALS['pdo']->lastInsertId();
}

function test_mysql_seed_order(
    int $buyerId,
    int $shopId,
    int $phienBanId,
    int $soLuong,
    int $donGia,
    string $trangThai,
    string $phuongThuc = 'cod',
    int $giamGia = 0,
    int $phiSan = 0
): array {
    $tienHang = $soLuong * $donGia;
    $tong = max(0, $tienHang - $giamGia);

    q(
        "INSERT INTO dat_hang (nguoi_mua_id, phuong_thuc, tong_thanh_toan, trang_thai_tt)
         VALUES (?, ?, ?, 'chua_thanh_toan')",
        [$buyerId, $phuongThuc, $tong]
    );
    $datHangId = (int)$GLOBALS['pdo']->lastInsertId();

    $ngayHoanThanh = $trangThai === 'hoan_thanh' ? date('Y-m-d H:i:s') : null;
    q(
        "INSERT INTO don_hang (dat_hang_id, shop_id, nguoi_nhan, so_dien_thoai, dia_chi_giao, tien_hang, phi_van_chuyen, giam_gia, tong_tien, phi_san, trang_thai, ngay_hoan_thanh)
         VALUES (?, ?, 'Khách Test', '0912345678', 'Đà Nẵng', ?, 0, ?, ?, ?, ?, ?)",
        [$datHangId, $shopId, $tienHang, $giamGia, $tong, $phiSan, $trangThai, $ngayHoanThanh]
    );
    $donHangId = (int)$GLOBALS['pdo']->lastInsertId();

    q(
        'INSERT INTO don_hang_ct (don_hang_id, phien_ban_id, ten_san_pham, don_gia, so_luong) VALUES (?, ?, ?, ?, ?)',
        [$donHangId, $phienBanId, 'Sách Test', $donGia, $soLuong]
    );
    $ctId = (int)$GLOBALS['pdo']->lastInsertId();

    return [
        'dat_hang_id' => $datHangId,
        'don_hang_id' => $donHangId,
        'ct_id'       => $ctId,
    ];
}
