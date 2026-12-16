<?php
require_once __DIR__ . '/config/app.php';
$tu = trim((string)($_GET['tu'] ?? ''));
$k = "%$tu%";
$sp = q(SQL_SP . ' AND (s.ten LIKE ? OR s.tac_gia LIKE ? OR s.isbn LIKE ?) GROUP BY s.id, s.ten LIMIT 50', [$k, $k, $k])->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<form><input name="tu" value="<?= e($tu) ?>" placeholder="Tên sách, tác giả, ISBN"><button>Tìm</button></form><?php danh_sach_sp($sp); ?>
<?php require __DIR__ . '/includes/footer.php';
