<?php
require_once __DIR__ . '/config/app.php';
$s = q("SELECT s.*, h.ten_shop FROM san_pham s JOIN shop h ON h.id = s.shop_id
    WHERE s.id = ? AND s.trang_thai = 'dang_ban' AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0", [(int)($_GET['id'] ?? 0)])->fetch();
if (!$s) exit('Không tìm thấy sản phẩm');
$pb = q('SELECT * FROM phien_ban WHERE san_pham_id = ? AND hien_thi = 1', [$s['id']])->fetchAll();
$anh = q('SELECT duong_dan FROM san_pham_anh WHERE san_pham_id = ?', [$s['id']])->fetchColumn();
require __DIR__ . '/includes/header.php';
?>
<h2><?= e($s['ten']) ?></h2>
<?php if ($anh): ?><img src="<?= BASE ?>/uploads/san_pham/<?= e($anh) ?>" width="220" alt=""><?php endif; ?>
<p>Tác giả: <?= e($s['tac_gia']) ?> | Shop: <a href="shop.php?id=<?= $s['shop_id'] ?>"><?= e($s['ten_shop']) ?></a></p>
<p><?= nl2br(e($s['mo_ta'])) ?></p>
<?php foreach ($pb as $b): ?>
<form method="post" action="nguoi_mua/gio_hang.php"><?= csrf() ?><input type="hidden" name="them" value="<?= $b['id'] ?>">
<?= $b['dinh_dang'] === 'dien_tu' ? 'Bản điện tử (chưa mở bán)' : 'Bản in ' . ($b['tinh_trang'] === 'moi' ? 'mới' : 'cũ') . ', còn ' . $b['ton_kho'] ?> - <b><?= tien($b['gia']) ?></b>
<?php if ($b['dinh_dang'] === 'ban_in' && $b['ton_kho'] > 0): ?><button>Thêm vào giỏ</button><?php endif; ?></form>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php';
