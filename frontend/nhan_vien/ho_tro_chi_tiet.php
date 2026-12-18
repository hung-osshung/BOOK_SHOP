<?php
require __DIR__ . '/../../backend/nhan_vien/ho_tro_chi_tiet.php';
require __DIR__ . '/../layout/header_admin.php';
require __DIR__ . '/../layout/nv_style.php';
$bt = fn($hd, $nhan, $cls = 'btn-outline', $xac_nhan = '') => '<form method="post" ' . ($xac_nhan ? 'onsubmit="return confirm(\'' . e($xac_nhan) . '\')"' : '') . '>'
    . csrf() . '<input type="hidden" name="hanh_dong" value="' . $hd . '"><button class="btn ' . $cls . '" type="submit">' . $nhan . '</button></form>';
?>
<div class="nv-page">
    <p><a href="<?= BASE ?>/nhan_vien/ho_tro.php">← Danh sách yêu cầu</a></p>
    <h2>#<?= (int)$t['id'] ?> — <?= e($t['tieu_de']) ?></h2>
    <p class="nv-sub">
        <span class="nv-tag <?= e($t['trang_thai']) ?>"><?= e(HO_TRO_TRANG_THAI[$t['trang_thai']]) ?></span>
        · <?= e(HO_TRO_LOAI[$t['loai']] ?? '') ?> · Nhân viên: <?= e($t['ten_nv'] ?? 'chưa có') ?>
    </p>

    <?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>

    <div class="nv-two">
        <div>
            <div class="nv-box">
                <?php foreach ($tin_nhan as $m): $minh = (int)$m['nguoi_gui_id'] !== (int)$t['nguoi_dung_id']; ?>
                    <div class="nv-msg <?= $minh ? 'minh' : '' ?>">
                        <small><?= e($m['ho_ten']) ?><?= $minh ? ' (hỗ trợ)' : '' ?> · <?= e($m['ngay_tao']) ?></small>
                        <?= e($m['noi_dung']) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($duoc_xu_ly): ?>
                <form method="post" class="nv-box nv-form"><?= csrf() ?>
                    <input type="hidden" name="hanh_dong" value="gui">
                    <label>Trả lời người dùng</label>
                    <textarea name="noi_dung" maxlength="5000" required></textarea>
                    <div class="nv-row"><button class="btn btn-primary" type="submit">Gửi trả lời</button></div>
                </form>
            <?php elseif ($t['trang_thai'] === 'moi'): ?>
                <div class="alert alert-info">Yêu cầu chưa có người nhận. Hãy nhận xử lý để trả lời.</div>
            <?php elseif ($t['trang_thai'] === 'dang_xu_ly'): ?>
                <div class="alert alert-info">Yêu cầu đang do <?= e($t['ten_nv']) ?> xử lý.</div>
            <?php endif; ?>

            <div class="nv-row">
                <?php if ($t['trang_thai'] === 'moi' && !$t['nhan_vien_id']) echo $bt('nhan', 'Nhận xử lý', 'btn-primary'); ?>
                <?php if ($duoc_xu_ly) echo $bt('tra_lai', 'Trả về hàng chờ', 'btn-outline', 'Trả yêu cầu này về hàng chờ?'); ?>
                <?php if ($duoc_xu_ly || ($la_admin && $t['trang_thai'] !== 'da_dong')) echo $bt('dong', 'Đóng yêu cầu', 'btn-danger', 'Đóng yêu cầu này?'); ?>
            </div>
        </div>

        <div>
            <div class="nv-box nv-info">
                <strong>Người dùng</strong>
                <p style="margin-top:10px"><b>Họ tên</b><?= e($t['ho_ten']) ?></p>
                <p><b>Email</b><?= e($t['email']) ?></p>
                <p><b>Điện thoại</b><?= e($t['so_dien_thoai'] ?? '—') ?></p>
                <p><b>Tham gia</b><?= e($t['nd_ngay_tao']) ?></p>
                <?php if ($t['don_hang_id']): ?><p><b>Đơn liên quan</b>#<?= (int)$t['don_hang_id'] ?></p><?php endif; ?>
            </div>
            <div class="nv-box nv-info">
                <strong>5 đơn mua gần nhất</strong>
                <?php if (!$don_gan_day): ?><p style="margin-top:10px">Chưa có đơn.</p><?php endif; ?>
                <?php foreach ($don_gan_day as $d): ?>
                    <p style="margin-top:10px"><b>#<?= (int)$d['id'] ?> · <?= e($d['trang_thai']) ?></b>
                        <?= e($d['ten_shop']) ?> — <?= tien($d['tong_tien']) ?><br><small><?= e($d['ngay_tao']) ?></small></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
