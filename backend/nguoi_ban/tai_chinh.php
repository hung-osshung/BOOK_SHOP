
<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

$shop = q(
    "SELECT *
     FROM shop
     WHERE chu_shop_id = ?
       AND trang_thai = 'hoat_dong'
     LIMIT 1",
    [$u['id']]
)->fetch();

if (!$shop) {
    http_response_code(403);
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

$shopId = (int)$shop['id'];

/* =========================================
   BỘ LỌC LỊCH SỬ GIAO DỊCH
========================================= */

$tuNgay = trim((string)g('tu_ngay', ''));
$denNgay = trim((string)g('den_ngay', ''));
$loaiLoc = trim((string)g('loai', ''));

$loaiHopLe = [
    'tien_don',
    'phi_san',
    'hoan_tien',
    'rut_tien'
];

$kiemTraNgay = static function ($ngay) {
    if ($ngay === '') {
        return true;
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay)) {
        return false;
    }

    [$y, $m, $d] = array_map('intval', explode('-', $ngay));

    return checkdate($m, $d, $y);
};

if (!$kiemTraNgay($tuNgay) || !$kiemTraNgay($denNgay)) {
    http_response_code(400);
    exit('Ngày lọc không hợp lệ.');
}

if ($tuNgay !== '' && $denNgay !== '' && $tuNgay > $denNgay) {
    http_response_code(400);
    exit('Ngày bắt đầu không được lớn hơn ngày kết thúc.');
}

if ($loaiLoc !== '' && !in_array($loaiLoc, $loaiHopLe, true)) {
    $loaiLoc = '';
}

/* =========================================
   TRUY VẤN LỊCH SỬ GIAO DỊCH
========================================= */

$where = ['gv.shop_id = ?'];
$params = [$shopId];

if ($tuNgay !== '') {
    $where[] = 'gv.ngay_tao >= ?';
    $params[] = $tuNgay . ' 00:00:00';
}

if ($denNgay !== '') {
    $where[] = 'gv.ngay_tao < ?';
    $params[] = date(
        'Y-m-d H:i:s',
        strtotime($denNgay . ' +1 day')
    );
}

if ($loaiLoc !== '') {
    $where[] = 'gv.loai = ?';
    $params[] = $loaiLoc;
}

$whereSql = implode(' AND ', $where);

$sqlGiaoDich = "
    SELECT
        gv.id,
        gv.don_hang_id,
        gv.loai,
        gv.so_tien,
        gv.ngay_tao,
        d.id AS ma_don_hang
    FROM giao_dich_vi gv
    LEFT JOIN don_hang d
        ON d.id = gv.don_hang_id
       AND d.shop_id = gv.shop_id
    WHERE $whereSql
    ORDER BY gv.ngay_tao DESC, gv.id DESC
";

/* =========================================
   XUẤT FILE CSV MỞ BẰNG EXCEL
========================================= */

if (g('xuat') === 'csv') {
    $giaoDichXuat = q($sqlGiaoDich, $params)->fetchAll();

    $tenFile = 'lich_su_giao_dich_' . date('Ymd_His') . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header(
        'Content-Disposition: attachment; filename="' .
        $tenFile . '"'
    );
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    // BOM để Excel đọc đúng tiếng Việt.
    fwrite($output, "\xEF\xBB\xBF");

    fputcsv($output, [
        'Mã giao dịch',
        'Mã đơn hàng',
        'Loại giao dịch',
        'Số tiền (VND)',
        'Thời gian'
    ]);

    $nhanLoai = [
        'tien_don' => 'Tiền đơn hàng',
        'phi_san' => 'Phí sàn',
        'hoan_tien' => 'Hoàn tiền',
        'rut_tien' => 'Giao dịch khác'
    ];

    foreach ($giaoDichXuat as $gd) {
        fputcsv($output, [
            $gd['id'],
            $gd['ma_don_hang'] ?: '',
            $nhanLoai[$gd['loai']] ?? 'Khác',
            $gd['so_tien'],
            $gd['ngay_tao']
        ]);
    }

    fclose($output);
    exit;
}

/* =========================================
   THÔNG TIN SỐ DƯ SHOP
========================================= */

$vi = q(
    "SELECT so_du_cho, so_du_kha_dung
     FROM vi_shop
     WHERE shop_id = ?
     LIMIT 1",
    [$shopId]
)->fetch();

if (!$vi) {
    $vi = [
        'so_du_cho' => 0,
        'so_du_kha_dung' => 0
    ];
}

/* =========================================
   TỔNG HỢP GIAO DỊCH TOÀN BỘ
========================================= */

$tongHop = q(
    "SELECT
        COALESCE(SUM(
            CASE WHEN loai = 'tien_don'
            THEN so_tien ELSE 0 END
        ), 0) AS tong_tien_don,

        COALESCE(SUM(
            CASE WHEN loai = 'phi_san'
            THEN ABS(so_tien) ELSE 0 END
        ), 0) AS tong_phi_san,

        COALESCE(SUM(
            CASE WHEN loai = 'hoan_tien'
            THEN ABS(so_tien) ELSE 0 END
        ), 0) AS tong_hoan_tien,

        COUNT(*) AS tong_giao_dich

     FROM giao_dich_vi
     WHERE shop_id = ?",
    [$shopId]
)->fetch();

/* =========================================
   DANH SÁCH GIAO DỊCH THEO BỘ LỌC
========================================= */

$dsGiaoDich = q(
    $sqlGiaoDich . ' LIMIT 200',
    $params
)->fetchAll();

$nhanLoaiGiaoDich = [
    'tien_don' => 'Tiền đơn hàng',
    'phi_san' => 'Phí sàn',
    'hoan_tien' => 'Hoàn tiền',
    'rut_tien' => 'Giao dịch khác'
];
