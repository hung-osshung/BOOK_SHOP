<?php
require __DIR__ . '/../../backend/tai_khoan/thong_bao.php';
require __DIR__ . '/../layout/header.php';

$chua_doc = isset($chua_doc) ? (int) $chua_doc : 0;
$ds       = (isset($ds) && is_array($ds)) ? $ds : [];
$tong     = isset($tong) ? (int) $tong : count($ds);
$trang    = (isset($trang) && $trang >= 1) ? (int) $trang : 1;
$baseUrl  = defined('BASE') ? BASE : '';
?>
<div class="container">
    <h1>Thông báo (<?= $chua_doc ?> chưa đọc)</h1>

    <?php if ($chua_doc > 0): ?>
        <form method="post" style="display:inline-block;margin-bottom:10px">
            <?= csrf() ?>
            <button class="btn btn-outline" name="tat_ca" value="1">Đánh dấu tất cả đã đọc</button>
        </form>
    <?php endif; ?>

    <?php if (empty($ds)): ?>
        <p>Chưa có thông báo nào.</p>
    <?php else: ?>

    <!-- Form chọn nhiều để xóa -->
    <form method="post" id="form-xoa" action="<?= e($baseUrl) ?>/tai_khoan/thong_bao.php?trang=<?= $trang ?>">
        <?= csrf() ?>
        <input type="hidden" name="hanh_dong" value="xoa_chon">

        <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin:10px 0;padding:10px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:8px">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer">
                <input type="checkbox" id="chon-tat-ca"> Chọn tất cả (trang này)
            </label>
            <span id="dem-chon" style="color:#64748b">Đã chọn 0</span>
            <button type="submit" id="nut-xoa-chon" class="btn btn-outline" disabled
                    style="color:#b91c1c;border-color:#b91c1c">Xóa đã chọn</button>
            <button type="submit" form="form-xoa-het" class="btn btn-outline"
                    style="color:#b91c1c;border-color:#b91c1c;margin-left:auto"
                    onclick="return confirm('Xóa TOÀN BỘ <?= $tong ?> thông báo (tất cả các trang)? Không thể hoàn tác.')">
                Xóa tất cả (<?= $tong ?>)
            </button>
        </div>

        <?php foreach ($ds as $t): ?>
            <?php
            $id       = (int) ($t['id'] ?? 0);
            $da_doc   = !empty($t['da_doc']) ? 1 : 0;
            $ngay_tao = !empty($t['ngay_tao']) ? strtotime($t['ngay_tao']) : false;
            ?>
            <div class="alert <?= $da_doc ? '' : 'alert-info' ?>" style="border:1px solid #ddd;display:flex;gap:12px;align-items:flex-start">
                <input type="checkbox" class="chon-tb" name="ids[]" value="<?= $id ?>" style="margin-top:6px">
                <div style="flex:1">
                    <strong><?= e($t['tieu_de'] ?? '') ?></strong>
                    <p><?= e($t['noi_dung'] ?? '') ?></p>
                    <small><?= $ngay_tao ? date('d/m/Y H:i', $ngay_tao) : '' ?></small>

                    <!-- Nút Xem/Đã đọc dùng form riêng (formaction) để không lẫn với form xóa -->
                    <div style="margin-top:6px">
                        <?php if (($t['lien_ket'] ?? '') !== ''): ?>
                            <button type="submit" class="btn btn-primary" form="mo-<?= $id ?>" name="mo" value="1">Xem</button>
                        <?php endif; ?>
                        <?php if (!$da_doc): ?>
                            <button type="submit" class="btn btn-outline" form="mo-<?= $id ?>">Đã đọc</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </form>

    <!-- Form phụ (đặt ngoài form chính vì HTML không cho lồng form) -->
    <form method="post" id="form-xoa-het">
        <?= csrf() ?>
        <input type="hidden" name="hanh_dong" value="xoa_tat_ca">
    </form>
    <?php foreach ($ds as $t): ?>
        <form method="post" id="mo-<?= (int) $t['id'] ?>" action="<?= e($baseUrl) ?>/tai_khoan/thong_bao.php?trang=<?= $trang ?>">
            <?= csrf() ?>
            <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
        </form>
    <?php endforeach; ?>

    <?php endif; ?>

    <?= phan_trang($tong, $trang, 10, $baseUrl . '/tai_khoan/thong_bao.php') ?>
</div>

<script>
(function () {
    const all = document.getElementById('chon-tat-ca');
    if (!all) return;
    const boxes = Array.from(document.querySelectorAll('.chon-tb'));
    const dem = document.getElementById('dem-chon');
    const nut = document.getElementById('nut-xoa-chon');
    const form = document.getElementById('form-xoa');

    function capNhat() {
        const n = boxes.filter(b => b.checked).length;
        dem.textContent = 'Đã chọn ' + n;
        nut.disabled = n === 0;
        all.checked = n > 0 && n === boxes.length;
        all.indeterminate = n > 0 && n < boxes.length;
    }

    all.addEventListener('change', () => {
        boxes.forEach(b => b.checked = all.checked);
        capNhat();
    });
    boxes.forEach(b => b.addEventListener('change', capNhat));

    form.addEventListener('submit', e => {
        const n = boxes.filter(b => b.checked).length;
        if (n === 0 || !confirm('Xóa ' + n + ' thông báo đã chọn?')) e.preventDefault();
    });
    capNhat();
})();
</script>
<?php require __DIR__ . '/../layout/footer.php'; ?>