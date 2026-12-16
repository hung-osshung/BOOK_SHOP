<?php
require_once __DIR__ . '/config/app.php';
$sp = q(SQL_SP . ' GROUP BY s.id, s.ten ORDER BY s.id DESC LIMIT 24')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<h2>Sách mới</h2><?php danh_sach_sp($sp); ?>
<?php require __DIR__ . '/includes/footer.php';
