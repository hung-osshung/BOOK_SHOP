<?php
require __DIR__ . '/../../backend/nguoi_ban/san_pham.php';
require __DIR__ . '/../layout/header.php';
?>
<h2>Đăng sách</h2><p><?= e($loi) ?></p><form method="post" enctype="multipart/form-data"><?= csrf() ?>
<input name="ten" placeholder="Tên sách"> <input name="tg" placeholder="Tác giả">
<select name="dm"><?php foreach ($dms as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['ten']) ?></option><?php endforeach; ?></select><br>
<input name="gia" type="number" min="1" placeholder="Giá"> <input name="sl" type="number" min="0" placeholder="Số lượng"> <input name="anh" type="file" accept="image/*"><br>
<textarea name="mt" cols="60" placeholder="Mô tả"></textarea><br><button>Gửi duyệt</button></form>
<table><?php foreach ($ds as $s): ?><tr><td><?= e($s['ten']) ?></td><td><?= e($s['trang_thai']) ?></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../layout/footer.php';
