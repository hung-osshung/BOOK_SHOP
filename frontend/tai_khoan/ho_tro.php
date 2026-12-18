<?php
require __DIR__ . '/../../backend/tai_khoan/ho_tro.php';
require __DIR__ . '/../layout/header.php';
require __DIR__ . '/../layout/nv_style.php';
?>
<div class="nv-page">
    <h2>Hỗ trợ</h2>
    <p class="nv-sub">Gặp vấn đề với đơn hàng, thanh toán hay tài khoản? Gửi yêu cầu, nhân viên sẽ phản hồi cho bạn.</p>

    <?php if ($m = flash_get('error')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>
    <?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
    <?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>

    <form method="post" class="nv-box nv-form"><?= csrf() ?>
        <strong>Gửi yêu cầu mới</strong>
        <label>Tiêu đề</label>
        <input type="text" name="tieu_de" maxlength="200" required value="<?= e($cu['tieu_de']) ?>">
        <label>Loại vấn đề</label>
        <select name="loai"><?php foreach (HO_TRO_LOAI as $k => $nhan): ?>
            <option value="<?= $k ?>" <?= $cu['loai'] === $k ? 'selected' : '' ?>><?= e($nhan) ?></option>
        <?php endforeach; ?></select>
        <label>Mã đơn hàng liên quan (nếu có)</label>
        <input type="text" name="don_hang_id" inputmode="numeric" value="<?= e($cu['don_hang_id']) ?>">
        <label>Nội dung</label>
        <textarea name="noi_dung" maxlength="5000" required><?= e($cu['noi_dung']) ?></textarea>
        <div class="nv-row"><button class="btn btn-primary" type="submit">Gửi yêu cầu</button></div>
    </form>

    <div class="nv-box nv-wrap">
        <strong>Yêu cầu của tôi</strong>
        <table class="nv-table" style="margin-top:10px">
            <thead><tr><th>#</th><th>Tiêu đề</th><th>Loại</th><th>Trạng thái</th><th>Cập nhật</th></tr></thead>
            <tbody>
            <?php if (!$ds): ?><tr><td colspan="5" style="color:#78716c;text-align:center;padding:20px">Bạn chưa gửi yêu cầu nào.</td></tr><?php endif; ?>
            <?php foreach ($ds as $r): ?>
                <tr>
                    <td>#<?= (int)$r['id'] ?></td>
                    <td><a href="<?= BASE ?>/tai_khoan/ho_tro_chi_tiet.php?id=<?= (int)$r['id'] ?>"><?= e($r['tieu_de']) ?></a>
                        <?php if ($r['trang_thai'] === 'dang_xu_ly' && $r['cho_phan_hoi_tu'] === 'khach'): ?><span class="nv-tag hot">Có phản hồi mới</span><?php endif; ?></td>
                    <td><?= e(HO_TRO_LOAI[$r['loai']] ?? '') ?></td>
                    <td><span class="nv-tag <?= e($r['trang_thai']) ?>"><?= e(HO_TRO_TRANG_THAI[$r['trang_thai']]) ?></span></td>
                    <td><?= e($r['ngay_cap_nhat']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
