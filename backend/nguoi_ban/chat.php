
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
$nguoiBanId = (int)$u['id'];

/*
|--------------------------------------------------------------------------
| XỬ LÝ CÁC THAO TÁC POST
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST' && la_post()) {
    $hanhDong = $_POST['hanh_dong'] ?? '';

    // Gửi tin nhắn trong hội thoại.
    if ($hanhDong === 'gui_tin_nhan') {
        $hoiThoaiId = (int)($_POST['hoi_thoai_id'] ?? 0);
        $noiDung = trim($_POST['noi_dung'] ?? '');

        $hoiThoai = q(
            "SELECT id
             FROM hoi_thoai
             WHERE id = ?
               AND shop_id = ?
             LIMIT 1",
            [$hoiThoaiId, $shopId]
        )->fetch();

        if (!$hoiThoai) {
            http_response_code(403);
            exit('Bạn không có quyền gửi tin nhắn trong hội thoại này.');
        }

        if ($noiDung === '') {
            header('Location: ' . ROOT . '/frontend/nguoi_ban/chat.php?hoi_thoai_id=' . $hoiThoaiId);
            exit;
        }

        if (mb_strlen($noiDung, 'UTF-8') > 5000) {
            exit('Tin nhắn không được vượt quá 5000 ký tự.');
        }

        q(
            "INSERT INTO tin_nhan
                (hoi_thoai_id, nguoi_gui_id, noi_dung, da_doc)
             VALUES (?, ?, ?, 0)",
            [$hoiThoaiId, $nguoiBanId, $noiDung]
        );

        header('Location: ' . ROOT . '/frontend/nguoi_ban/chat.php?hoi_thoai_id=' . $hoiThoaiId);
        exit;
    }

    // Phản hồi hoặc cập nhật phản hồi đánh giá.
    if ($hanhDong === 'phan_hoi_danh_gia') {
        $danhGiaId = (int)($_POST['danh_gia_id'] ?? 0);
        $phanHoi = trim($_POST['phan_hoi_shop'] ?? '');

        if ($danhGiaId <= 0) {
            http_response_code(400);
            exit('Đánh giá không hợp lệ.');
        }

        if ($phanHoi === '') {
            header('Location: ' . ROOT . '/frontend/nguoi_ban/chat.php?tab=danh_gia&loi=trong');
            exit;
        }

        if (mb_strlen($phanHoi, 'UTF-8') > 2000) {
            exit('Phản hồi không được vượt quá 2000 ký tự.');
        }

        // Chỉ cho phép phản hồi đánh giá thuộc sản phẩm của shop hiện tại.
        $danhGia = q(
            "SELECT dg.id
             FROM danh_gia dg
             JOIN san_pham sp ON sp.id = dg.san_pham_id
             WHERE dg.id = ?
               AND sp.shop_id = ?
             LIMIT 1",
            [$danhGiaId, $shopId]
        )->fetch();

        if (!$danhGia) {
            http_response_code(403);
            exit('Bạn không có quyền phản hồi đánh giá này.');
        }

        q(
            "UPDATE danh_gia
             SET phan_hoi_shop = ?
             WHERE id = ?",
            [$phanHoi, $danhGiaId]
        );

        header('Location: ' . ROOT . '/frontend/nguoi_ban/chat.php?tab=danh_gia&thanh_cong=1');
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| LẤY DANH SÁCH HỘI THOẠI
|--------------------------------------------------------------------------
*/

$danhSachHoiThoai = q(
    "SELECT
        ht.id,
        ht.nguoi_mua_id,
        nd.ho_ten,
        nd.email,
        nd.anh_dai_dien,

        (
            SELECT tn.noi_dung
            FROM tin_nhan tn
            WHERE tn.hoi_thoai_id = ht.id
            ORDER BY tn.id DESC
            LIMIT 1
        ) AS tin_nhan_cuoi,

        (
            SELECT tn.ngay_tao
            FROM tin_nhan tn
            WHERE tn.hoi_thoai_id = ht.id
            ORDER BY tn.id DESC
            LIMIT 1
        ) AS thoi_gian_cuoi,

        (
            SELECT COUNT(*)
            FROM tin_nhan tn
            WHERE tn.hoi_thoai_id = ht.id
              AND tn.nguoi_gui_id <> ?
              AND tn.da_doc = 0
        ) AS so_tin_chua_doc

     FROM hoi_thoai ht
     JOIN nguoi_dung nd ON nd.id = ht.nguoi_mua_id
     WHERE ht.shop_id = ?
     ORDER BY
        thoi_gian_cuoi IS NULL ASC,
        thoi_gian_cuoi DESC,
        ht.id DESC",
    [$nguoiBanId, $shopId]
)->fetchAll();

/*
|--------------------------------------------------------------------------
| XÁC ĐỊNH HỘI THOẠI ĐANG ĐƯỢC CHỌN
|--------------------------------------------------------------------------
*/

$hoiThoaiId = (int)($_GET['hoi_thoai_id'] ?? 0);
$hoiThoaiDangChon = null;

if ($hoiThoaiId > 0) {
    $hoiThoaiDangChon = q(
        "SELECT
            ht.id,
            ht.nguoi_mua_id,
            nd.ho_ten,
            nd.email,
            nd.anh_dai_dien
         FROM hoi_thoai ht
         JOIN nguoi_dung nd ON nd.id = ht.nguoi_mua_id
         WHERE ht.id = ?
           AND ht.shop_id = ?
         LIMIT 1",
        [$hoiThoaiId, $shopId]
    )->fetch();
}

// Nếu chưa chọn hội thoại, tự động chọn hội thoại đầu tiên.
if (!$hoiThoaiDangChon && !empty($danhSachHoiThoai)) {
    $hoiThoaiId = (int)$danhSachHoiThoai[0]['id'];

    $hoiThoaiDangChon = q(
        "SELECT
            ht.id,
            ht.nguoi_mua_id,
            nd.ho_ten,
            nd.email,
            nd.anh_dai_dien
         FROM hoi_thoai ht
         JOIN nguoi_dung nd ON nd.id = ht.nguoi_mua_id
         WHERE ht.id = ?
           AND ht.shop_id = ?
         LIMIT 1",
        [$hoiThoaiId, $shopId]
    )->fetch();
}

/*
|--------------------------------------------------------------------------
| ĐÁNH DẤU TIN NHẮN CỦA KHÁCH LÀ ĐÃ ĐỌC
|--------------------------------------------------------------------------
*/

if ($hoiThoaiDangChon) {
    q(
        "UPDATE tin_nhan
         SET da_doc = 1
         WHERE hoi_thoai_id = ?
           AND nguoi_gui_id <> ?
           AND da_doc = 0",
        [$hoiThoaiId, $nguoiBanId]
    );

    foreach ($danhSachHoiThoai as &$item) {
        if ((int)$item['id'] === $hoiThoaiId) {
            $item['so_tin_chua_doc'] = 0;
        }
    }
    unset($item);
}

/*
|--------------------------------------------------------------------------
| LẤY LỊCH SỬ TIN NHẮN
|--------------------------------------------------------------------------
*/

$danhSachTinNhan = [];

if ($hoiThoaiDangChon) {
    $danhSachTinNhan = q(
        "SELECT
            tn.*,
            nd.ho_ten AS ten_nguoi_gui
         FROM tin_nhan tn
         JOIN nguoi_dung nd ON nd.id = tn.nguoi_gui_id
         WHERE tn.hoi_thoai_id = ?
         ORDER BY tn.id ASC",
        [$hoiThoaiId]
    )->fetchAll();
}

/*
|--------------------------------------------------------------------------
| LẤY TOÀN BỘ ĐÁNH GIÁ CỦA SHOP
|--------------------------------------------------------------------------
*/

$danhSachDanhGia = q(
    "SELECT
        dg.id,
        dg.so_sao,
        dg.noi_dung,
        dg.hinh_anh,
        dg.phan_hoi_shop,
        dg.ngay_tao,
        nd.ho_ten AS ten_nguoi_danh_gia,
        sp.id AS san_pham_id,
        sp.ten AS ten_san_pham

     FROM danh_gia dg
     JOIN san_pham sp ON sp.id = dg.san_pham_id
     JOIN nguoi_dung nd ON nd.id = dg.nguoi_dung_id

     WHERE sp.shop_id = ?
       AND dg.hien_thi = 1

     ORDER BY dg.ngay_tao DESC, dg.id DESC",
    [$shopId]
)->fetchAll();

$soDanhGia = count($danhSachDanhGia);

$soDanhGiaChuaPhanHoi = 0;

foreach ($danhSachDanhGia as $danhGia) {
    if (trim($danhGia['phan_hoi_shop'] ?? '') === '') {
        $soDanhGiaChuaPhanHoi++;
    }
}
