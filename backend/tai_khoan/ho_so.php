<?php
require_once __DIR__ . '/../core/app.php';
$u = yeu_cau_vai_tro();
$loi = '';
if (la_post()) {
    $ten = p('ho_ten'); $sdt = p('so_dien_thoai'); $ns = p('ngay_sinh'); $gt = p('gioi_tinh');
    $anh = $u['anh_dai_dien'];
    $d = DateTime::createFromFormat('Y-m-d', $ns);
    if (mb_strlen($ten) < 2 || mb_strlen($ten) > 100) $loi = 'Họ tên từ 2 đến 100 ký tự';
    elseif ($sdt !== '' && !preg_match('/^(0|\+84)[0-9]{9,10}$/', $sdt)) $loi = 'Số điện thoại không hợp lệ';
    elseif ($sdt !== '' && q('SELECT id FROM nguoi_dung WHERE so_dien_thoai = ? AND id <> ?', [$sdt, $u['id']])->fetch()) $loi = 'Số điện thoại đã được sử dụng';
    elseif ($ns !== '' && (!$d || $d->format('Y-m-d') !== $ns || $ns > date('Y-m-d') || $ns < '1900-01-01')) $loi = 'Ngày sinh không hợp lệ';
    elseif (!in_array($gt, ['', 'nam', 'nu', 'khac'], true)) $loi = 'Giới tính không hợp lệ';

    $f = $_FILES['anh'] ?? null;
    if (!$loi && $f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        $info = $f['error'] === UPLOAD_ERR_OK ? @getimagesize($f['tmp_name']) : false;
        $duoi = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? '';
        if (!$duoi || $f['size'] > 2 * 1024 * 1024) $loi = 'Ảnh phải là JPG, PNG, WEBP và tối đa 2MB';
        else {
            $dir = __DIR__ . '/../../uploads/avatar';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $moi = bin2hex(random_bytes(12)) . '.' . $duoi;
            if (move_uploaded_file($f['tmp_name'], "$dir/$moi")) $anh = $moi;
            else $loi = 'Không lưu được ảnh';
        }
    }
    if (!$loi) {
        q('UPDATE nguoi_dung SET ho_ten = ?, so_dien_thoai = ?, ngay_sinh = ?, gioi_tinh = ?, anh_dai_dien = ? WHERE id = ?',
            [$ten, $sdt ?: null, $ns ?: null, $gt ?: null, $anh, $u['id']]);
        flash_set('success', 'Đã cập nhật hồ sơ');
        di('/tai_khoan/ho_so.php');
    }
    $u = array_merge($u, ['ho_ten' => $ten, 'so_dien_thoai' => $sdt, 'ngay_sinh' => $ns, 'gioi_tinh' => $gt]);
}