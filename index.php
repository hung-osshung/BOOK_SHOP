<?php
require_once __DIR__ . '/config/app.php';
$sp = q(SQL_SP . ' GROUP BY s.id, s.ten ORDER BY s.id DESC LIMIT 24')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="hero"><h2>Sách, giáo trình, tài liệu cho sinh viên</h2>
<form action="tim_kiem.php"><input name="tu" placeholder="Tên sách, tác giả, ISBN"> <button>Tìm kiếm</button></form></div>
<h2>Sách mới</h2><?php danh_sach_sp($sp); ?>
<?php require __DIR__ . '/includes/footer.php';
