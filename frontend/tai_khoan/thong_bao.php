<?php
require __DIR__ . '/../../backend/tai_khoan/thong_bao.php';
require __DIR__ . '/../layout/header.php';
?>
<div class="container">
<h1>Thông báo (<?= $chua_doc ?> chưa đọc)</h1>
<?php if ($chua_doc): ?><form method="post"><?= csrf() ?><button class="btn btn-outline" name="tat_ca" value="1">Đánh dấu tất cả đã đọc</button></form><?php endif; ?>
<?php if (!$ds): ?><p>Chưa có thông báo nào.</p><?php endif; ?>
<?php foreach ($ds as $t): ?>
<div class="alert <?= $t['da_doc'] ? '' : 'alert-info' ?>" style="border:1px solid #ddd">
    <strong><?= e($t['tieu_de']) ?></strong>
    <p><?= e($t['noi_dung']) ?></p>
    <small><?= date('d/m/Y H:i', strtotime($t['ngay_tao'])) ?></small>
    <form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
        <?php if ($t['lien_ket']): ?><button class="btn btn-primary" name="mo" value="1">Xem</button><?php endif; ?>
        <?php if (!$t['da_doc']): ?><button class="btn btn-outline">Đã đọc</button><?php endif; ?>
    </form>
</div>
<?php endforeach; ?>
<?= phan_trang($tong, $trang, 10, BASE . '/tai_khoan/thong_bao.php') ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>