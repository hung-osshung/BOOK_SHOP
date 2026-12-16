<?php
require_once __DIR__ . '/config/app.php';
$h = q("SELECT * FROM shop WHERE id = ? AND trang_thai = 'hoat_dong'", [(int)($_GET['id'] ?? 0)])->fetch();
if (!$h) exit('Không tìm thấy Shop');
$sp = q(SQL_SP . ' AND s.shop_id = ? GROUP BY s.id, s.ten', [$h['id']])->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<h2><?= e($h['ten_shop']) ?></h2><?php danh_sach_sp($sp); ?>
<?php require __DIR__ . '/includes/footer.php';
