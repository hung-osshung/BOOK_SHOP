<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['nguoi_ban']);

$shop = q(
    "SELECT * FROM shop WHERE chu_shop_id = ? AND trang_thai = 'hoat_dong' LIMIT 1",
    [$u['id']]
)->fetch();

if (!$shop) {
    http_response_code(403);
    exit('Shop chưa được duyệt hoặc đang bị khóa.');
}

$shopId = (int)$shop['id'];

/* =====================================================
   CHỌN THÁNG (mặc định: tháng trước)
===================================================== */
$thang = g('thang', date('Y-m', strtotime('first day of last month')));

if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $thang) || $thang > date('Y-m')) {
    $thang = date('Y-m', strtotime('first day of last month'));
}

$dau = DateTime::createFromFormat('!Y-m-d', $thang . '-01');
$tuNgay = $dau->format('Y-m-d 00:00:00');
$denNgay = (clone $dau)->modify('first day of next month')->format('Y-m-d 00:00:00'); // nửa mở [từ, đến)
$thangTruoc = (clone $dau)->modify('first day of last month');
$tuNgayTruoc = $thangTruoc->format('Y-m-d 00:00:00');
$soNgay = (int)$dau->format('t');

/* Danh sách tháng để chọn: 12 tháng gần nhất (tính cả tháng hiện tại) */
$dsThang = [];
for ($i = 0; $i < 12; $i++) {
    $dsThang[] = date('Y-m', strtotime("first day of -$i month"));
}

/**
 * Quy ước tính tiền (khớp theo đơn hoàn thành, tính theo ngày hoàn thành):
 *  - Doanh thu hàng hóa = tiền hàng - giảm giá do shop chịu
 *  - Thực nhận = doanh thu hàng hóa - phí sàn - tiền hoàn trả cho người mua
 *  (phí vận chuyển không tính vào doanh thu của shop)
 */
function bc_tong_hop($shopId, $tu, $den)
{
    $r = q(
        "SELECT
            COUNT(*) AS so_don,
            COALESCE(SUM(tien_hang - giam_gia), 0) AS doanh_thu,
            COALESCE(SUM(phi_san), 0) AS phi_san
         FROM don_hang
         WHERE shop_id = ?
           AND trang_thai = 'hoan_thanh'
           AND COALESCE(ngay_hoan_thanh, ngay_tao) >= ?
           AND COALESCE(ngay_hoan_thanh, ngay_tao) < ?",
        [$shopId, $tu, $den]
    )->fetch();

    $sp = q(
        "SELECT COALESCE(SUM(ct.so_luong), 0)
         FROM don_hang_ct ct
         JOIN don_hang d ON d.id = ct.don_hang_id
         WHERE d.shop_id = ?
           AND d.trang_thai = 'hoan_thanh'
           AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) >= ?
           AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) < ?",
        [$shopId, $tu, $den]
    )->fetchColumn();

    $hoan = q(
        "SELECT COALESCE(SUM(th.so_tien_hoan), 0)
         FROM tra_hang th
         JOIN don_hang_ct ct ON ct.id = th.don_hang_ct_id
         JOIN don_hang d ON d.id = ct.don_hang_id
         WHERE d.shop_id = ?
           AND th.trang_thai IN ('chap_nhan', 'da_hoan_tien')
           AND th.ngay_tao >= ? AND th.ngay_tao < ?",
        [$shopId, $tu, $den]
    )->fetchColumn();

    $khach = q(
        "SELECT COUNT(DISTINCT dh.nguoi_mua_id)
         FROM don_hang d
         JOIN dat_hang dh ON dh.id = d.dat_hang_id
         WHERE d.shop_id = ?
           AND d.trang_thai = 'hoan_thanh'
           AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) >= ?
           AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) < ?",
        [$shopId, $tu, $den]
    )->fetchColumn();

    $r['so_san_pham'] = (int)$sp;
    $r['hoan_tien'] = (float)$hoan;
    $r['khach'] = (int)$khach;
    $r['thuc_nhan'] = (float)$r['doanh_thu'] - (float)$r['phi_san'] - (float)$hoan;
    $r['gia_tri_tb'] = $r['so_don'] > 0 ? round($r['doanh_thu'] / $r['so_don']) : 0;

    return $r;
}

$tongHop = bc_tong_hop($shopId, $tuNgay, $denNgay);
$tongHopTruoc = bc_tong_hop($shopId, $tuNgayTruoc, $tuNgay);

/** % thay đổi so với tháng trước; null nếu tháng trước = 0 */
function bc_so_sanh($moi, $cu)
{
    if ((float)$cu == 0.0) {
        return (float)$moi > 0 ? null : 0.0;
    }
    return round((($moi - $cu) / $cu) * 100, 1);
}

$soSanh = [];
foreach (['so_don', 'doanh_thu', 'thuc_nhan', 'so_san_pham', 'khach'] as $k) {
    $soSanh[$k] = bc_so_sanh((float)$tongHop[$k], (float)$tongHopTruoc[$k]);
}

/* =====================================================
   ĐƠN HÀNG ĐẶT TRONG THÁNG THEO TRẠNG THÁI
===================================================== */
$theoTrangThai = q(
    "SELECT trang_thai, COUNT(*) AS so_luong
     FROM don_hang
     WHERE shop_id = ? AND ngay_tao >= ? AND ngay_tao < ?
     GROUP BY trang_thai",
    [$shopId, $tuNgay, $denNgay]
)->fetchAll(PDO::FETCH_KEY_PAIR);

$tongDonDat = array_sum($theoTrangThai);
$donHuy = (int)($theoTrangThai['da_huy'] ?? 0);
$donTra = (int)($theoTrangThai['tra_hang'] ?? 0);
$tyLeHuy = $tongDonDat > 0 ? round($donHuy / $tongDonDat * 100, 1) : 0;
$tyLeTra = $tongDonDat > 0 ? round($donTra / $tongDonDat * 100, 1) : 0;

/* =====================================================
   DOANH THU THEO NGÀY
===================================================== */
$theoNgayRaw = q(
    "SELECT DAY(COALESCE(ngay_hoan_thanh, ngay_tao)) AS ngay,
            COUNT(*) AS so_don,
            SUM(tien_hang - giam_gia) AS doanh_thu
     FROM don_hang
     WHERE shop_id = ?
       AND trang_thai = 'hoan_thanh'
       AND COALESCE(ngay_hoan_thanh, ngay_tao) >= ?
       AND COALESCE(ngay_hoan_thanh, ngay_tao) < ?
     GROUP BY DAY(COALESCE(ngay_hoan_thanh, ngay_tao))",
    [$shopId, $tuNgay, $denNgay]
)->fetchAll();

$theoNgay = [];
for ($i = 1; $i <= $soNgay; $i++) {
    $theoNgay[$i] = ['so_don' => 0, 'doanh_thu' => 0];
}
foreach ($theoNgayRaw as $r) {
    $theoNgay[(int)$r['ngay']] = ['so_don' => (int)$r['so_don'], 'doanh_thu' => (float)$r['doanh_thu']];
}
$maxNgay = max(1, max(array_column($theoNgay, 'doanh_thu')));

/* =====================================================
   SẢN PHẨM BÁN CHẠY / DOANH THU THEO LOẠI
===================================================== */
$banChay = q(
    "SELECT sp.id, sp.ten,
            SUM(ct.so_luong) AS so_luong,
            SUM(ct.so_luong * ct.don_gia) AS doanh_so
     FROM don_hang_ct ct
     JOIN don_hang d ON d.id = ct.don_hang_id
     JOIN phien_ban pb ON pb.id = ct.phien_ban_id
     JOIN san_pham sp ON sp.id = pb.san_pham_id
     WHERE d.shop_id = ?
       AND d.trang_thai = 'hoan_thanh'
       AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) >= ?
       AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) < ?
     GROUP BY sp.id, sp.ten
     ORDER BY so_luong DESC, doanh_so DESC
     LIMIT 5",
    [$shopId, $tuNgay, $denNgay]
)->fetchAll();

$theoLoai = q(
    "SELECT pb.dinh_dang,
            SUM(ct.so_luong) AS so_luong,
            SUM(ct.so_luong * ct.don_gia) AS doanh_so
     FROM don_hang_ct ct
     JOIN don_hang d ON d.id = ct.don_hang_id
     JOIN phien_ban pb ON pb.id = ct.phien_ban_id
     WHERE d.shop_id = ?
       AND d.trang_thai = 'hoan_thanh'
       AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) >= ?
       AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) < ?
     GROUP BY pb.dinh_dang",
    [$shopId, $tuNgay, $denNgay]
)->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);

/* Sản phẩm đang bán nhưng không bán được cái nào trong tháng */
$banCham = q(
    "SELECT sp.id, sp.ten
     FROM san_pham sp
     WHERE sp.shop_id = ?
       AND sp.trang_thai = 'dang_ban'
       AND sp.ngay_tao < ?
       AND NOT EXISTS (
            SELECT 1
            FROM don_hang_ct ct
            JOIN don_hang d ON d.id = ct.don_hang_id
            JOIN phien_ban pb ON pb.id = ct.phien_ban_id
            WHERE pb.san_pham_id = sp.id
              AND d.trang_thai = 'hoan_thanh'
              AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) >= ?
              AND COALESCE(d.ngay_hoan_thanh, d.ngay_tao) < ?
       )
     ORDER BY sp.ten
     LIMIT 10",
    [$shopId, $denNgay, $tuNgay, $denNgay]
)->fetchAll();

/* =====================================================
   ĐÁNH GIÁ TRONG THÁNG + TỒN KHO HIỆN TẠI
===================================================== */
$danhGia = q(
    "SELECT COUNT(*) AS so_luong, COALESCE(AVG(dg.so_sao), 0) AS trung_binh
     FROM danh_gia dg
     JOIN san_pham sp ON sp.id = dg.san_pham_id
     WHERE sp.shop_id = ? AND dg.ngay_tao >= ? AND dg.ngay_tao < ?",
    [$shopId, $tuNgay, $denNgay]
)->fetch();

$canNhapHang = q(
    "SELECT sp.id AS san_pham_id, sp.ten, pb.tinh_trang, pb.ton_kho, pb.nguong_canh_bao
     FROM phien_ban pb
     JOIN san_pham sp ON sp.id = pb.san_pham_id
     WHERE sp.shop_id = ?
       AND sp.trang_thai = 'dang_ban'
       AND pb.dinh_dang = 'ban_in'
       AND pb.hien_thi = 1
       AND pb.ton_kho <= pb.nguong_canh_bao
     ORDER BY pb.ton_kho ASC
     LIMIT 10",
    [$shopId]
)->fetchAll();

$spMoi = (int)q(
    "SELECT COUNT(*) FROM san_pham WHERE shop_id = ? AND ngay_tao >= ? AND ngay_tao < ?",
    [$shopId, $tuNgay, $denNgay]
)->fetchColumn();
