<?php
require_once __DIR__ . '/../core/app.php';

$u = yeu_cau_vai_tro(['admin']);

$loi = '';
$thong_bao = '';

$cau_hinh_mac_dinh = [
    'ngay_cho_tra_hang' => [
        'ten' => 'Số ngày cho phép trả hàng',
        'mo_ta' => 'Thời hạn trả hàng của đơn hàng.',
        'don_vi' => 'ngày',
        'min' => 1,
        'max' => 365,
        'step' => 1
    ],
    'ngay_tu_hoan_thanh' => [
        'ten' => 'Số ngày tự động hoàn thành',
        'mo_ta' => 'Số ngày trước khi đơn hàng được tự động hoàn thành.',
        'don_vi' => 'ngày',
        'min' => 1,
        'max' => 365,
        'step' => 1
    ],
    'phi_san_phan_tram' => [
        'ten' => 'Phí sàn',
        'mo_ta' => 'Phần trăm phí nền tảng thu từ giao dịch.',
        'don_vi' => '%',
        'min' => 0,
        'max' => 100,
        'step' => 0.1
    ]
];

if (la_post()) {
    try {
        $gia_tri_gui = $_POST['gia_tri'] ?? [];

        foreach ($cau_hinh_mac_dinh as $khoa => $thong_tin) {
            if (!isset($gia_tri_gui[$khoa]) || !is_numeric($gia_tri_gui[$khoa])) {
                throw new Exception('Giá trị cấu hình không hợp lệ.');
            }

            $gia_tri = (float)$gia_tri_gui[$khoa];

            if (
                $gia_tri < $thong_tin['min'] ||
                $gia_tri > $thong_tin['max']
            ) {
                throw new Exception(
                    $thong_tin['ten'] . ' nằm ngoài giới hạn cho phép.'
                );
            }

            if ($thong_tin['step'] == 1 && floor($gia_tri) != $gia_tri) {
                throw new Exception($thong_tin['ten'] . ' phải là số nguyên.');
            }

            $gia_tri_luu = (string)$gia_tri;

            q(
                "INSERT INTO cau_hinh (khoa, gia_tri)
                 VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE gia_tri = VALUES(gia_tri)",
                [$khoa, $gia_tri_luu]
            );
        }

        $thong_bao = 'Cập nhật cấu hình thành công.';
    } catch (Exception $e) {
        $loi = $e->getMessage();
    }
}

$ds_cau_hinh = q("SELECT khoa, gia_tri FROM cau_hinh")->fetchAll();

$gia_tri_hien_tai = [];

foreach ($ds_cau_hinh as $dong) {
    $gia_tri_hien_tai[$dong['khoa']] = $dong['gia_tri'];
}