<?php
require_once __DIR__ . '/../config/app.php';
$u = yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);
$loi = '';
$h = q('SELECT * FROM shop WHERE chu_shop_id = ?', [$u['id']])->fetch();
if (!$h && la_post()) {
    if (p('ten') === '' || p('dc') === '') $loi = 'Nhập đủ thông tin';
    else try {
        q('INSERT INTO shop (chu_shop_id, ten_shop, dia_chi_lay_hang) VALUES (?,?,?)', [$u['id'], p('ten'), p('dc')]);
        di('/nguoi_mua/dang_ky_shop.php');
    } catch (PDOException $ex) { $loi = 'Tên Shop đã tồn tại'; }
}
require __DIR__ . '/../includes/header.php';
?>
<h2>Mở Shop</h2><p><?= e($loi) ?></p><?php if ($h): ?><p>Trạng thái hồ sơ: <?= e($h['trang_thai']) ?></p><?php else: ?>
<form method="post"><?= csrf() ?><input name="ten" placeholder="Tên Shop"><br><input name="dc" placeholder="Địa chỉ lấy hàng"><br><button>Gửi duyệt</button></form><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php';
