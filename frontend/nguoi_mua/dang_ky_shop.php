<?php
require __DIR__ . '/../../backend/nguoi_mua/dang_ky_shop.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Mở Shop</h2><p><?= e($loi) ?></p><?php if ($h): ?><p>Trạng thái hồ sơ: <?= e($h['trang_thai']) ?></p><?php else: ?>
<form method="post"><?= csrf() ?><input name="ten" placeholder="Tên Shop"><br><input name="dc" placeholder="Địa chỉ lấy hàng"><br><button>Gửi duyệt</button></form><?php endif; ?>
<?php require __DIR__ . '/../layout/footer.php';
