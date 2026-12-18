<?php
require __DIR__ . '/../../backend/tai_khoan/ho_tro_chi_tiet.php';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/nv_style.php';
?>
<div class="nv-page" style="max-width:800px">
    <p><a href="<?= BASE ?>/tai_khoan/ho_tro.php">← Yêu cầu của tôi</a></p>
    <h2>#<?= (int)$t['id'] ?> — <?= e($t['tieu_de']) ?></h2>
    <p class="nv-sub">
        <span class="nv-tag <?= e($t['trang_thai']) ?>"><?= e(HO_TRO_TRANG_THAI[$t['trang_thai']]) ?></span>
        <?php if ($t['ten_nv'] && $t['trang_thai'] !== 'moi'): ?> · Nhân viên: <?= e($t['ten_nv']) ?><?php endif; ?>
    </p>

    <?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
    <?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>

    <div class="nv-box">
        <?php foreach ($tin_nhan as $m): $minh = (int)$m['nguoi_gui_id'] === (int)$u['id']; ?>
            <div class="nv-msg <?= $minh ? 'minh' : '' ?>">
                <small><?= $minh ? 'Bạn' : e($m['ho_ten']) . ' (hỗ trợ)' ?> · <?= e($m['ngay_tao']) ?></small>
                <?= e($m['noi_dung']) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($t['trang_thai'] !== 'da_dong'): ?>
        <form method="post" class="nv-box nv-form"><?= csrf() ?>
            <input type="hidden" name="hanh_dong" value="gui">
            <label>Trả lời</label>
            <textarea name="noi_dung" maxlength="5000" required></textarea>
            <div class="nv-row"><button class="btn btn-primary" type="submit">Gửi</button></div>
        </form>
        <form method="post" onsubmit="return confirm('Đóng yêu cầu này?')"><?= csrf() ?>
            <input type="hidden" name="hanh_dong" value="dong">
            <button class="btn btn-outline" type="submit">Vấn đề đã được giải quyết — đóng yêu cầu</button>
        </form>
    <?php else: ?>
        <form method="post"><?= csrf() ?>
            <input type="hidden" name="hanh_dong" value="mo_lai">
            <button class="btn btn-primary" type="submit">Mở lại yêu cầu</button>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
