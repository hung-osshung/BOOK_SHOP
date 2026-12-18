<?php
require __DIR__ . '/../../backend/nhan_vien/viec_duoc_giao.php';
require __DIR__ . '/../layout/header_admin.php';
require __DIR__ . '/../layout/nv_style.php';
$tabs = [
    'dang_mo'    => 'Đang mở (' . (int)$dem['dang_mo'] . ')',
    'hoan_thanh' => 'Đã hoàn thành (' . (int)$dem['hoan_thanh'] . ')',
    'tat_ca'     => 'Tất cả',
];
?>
<div class="ad-page">

    <div class="ad-heading">
        <h2>Việc được giao</h2>
        <p>Các công việc quản trị viên giao riêng cho bạn. Nhận việc, xử lý rồi báo kết quả khi hoàn thành.</p>
    </div>

    <?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
    <?php if ($m = flash_get('error')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>

    <div class="nv-tabs">
        <?php foreach ($tabs as $k => $nhan): ?>
            <a class="<?= $tab === $k ? 'active' : '' ?>" href="?tab=<?= e($k) ?>"><?= e($nhan) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (!$ds): ?>
        <div class="ad-card ad-empty" style="padding:36px">Không có việc nào<?= $tab === 'dang_mo' ? ' đang chờ bạn 🎉' : '' ?>.</div>
    <?php endif; ?>

    <?php foreach ($ds as $r): $qh = gv_qua_han($r); $mo = in_array($r['trang_thai'], ['moi', 'dang_lam'], true); ?>
        <div class="ad-card">
            <div class="ad-section-title">
                <h3>#<?= (int)$r['id'] ?> — <?= e($r['tieu_de']) ?></h3>
                <div class="ad-actions">
                    <span class="ad-badge <?= e($r['do_uu_tien']) ?>">Ưu tiên <?= e(mb_strtolower(GV_UU_TIEN[$r['do_uu_tien']] ?? '')) ?></span>
                    <span class="ad-badge <?= e($r['trang_thai']) ?>"><?= e(GV_TRANG_THAI[$r['trang_thai']] ?? '') ?></span>
                    <?php if ($qh): ?><span class="ad-badge danger">Quá hạn</span><?php endif; ?>
                </div>
            </div>

            <dl class="ad-info">
                <div><dt>Loại việc</dt><dd><?= e(GV_LOAI[$r['loai']] ?? '') ?></dd></div>
                <div><dt>Người giao</dt><dd><?= e($r['ten_nguoi_giao']) ?></dd></div>
                <div><dt>Ngày giao</dt><dd><?= e(date('d/m/Y H:i', strtotime($r['ngay_tao']))) ?></dd></div>
                <div><dt>Hạn xử lý</dt><dd><?= $r['han_xu_ly'] ? e(date('d/m/Y H:i', strtotime($r['han_xu_ly']))) : 'Không đặt hạn' ?></dd></div>
                <?php if ($r['ngay_hoan_thanh']): ?>
                    <div><dt>Hoàn thành lúc</dt><dd><?= e(date('d/m/Y H:i', strtotime($r['ngay_hoan_thanh']))) ?></dd></div>
                <?php endif; ?>
            </dl>

            <?php if ($r['noi_dung']): ?>
                <p style="white-space:pre-wrap;overflow-wrap:anywhere;margin:14px 0 0;font-size:14px"><?= e($r['noi_dung']) ?></p>
            <?php endif; ?>

            <?php if ($r['ket_qua']): ?>
                <div class="alert alert-success" style="margin:14px 0 0;white-space:pre-wrap"><strong>Kết quả:</strong> <?= e($r['ket_qua']) ?></div>
            <?php endif; ?>

            <?php if ($mo): ?>
                <form method="post" class="ad-form" style="margin-top:16px"><?= csrf() ?>
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <label>Kết quả xử lý (bắt buộc khi báo hoàn thành)</label>
                    <textarea name="ket_qua" maxlength="1000" placeholder="Đã làm gì, kết quả ra sao..."></textarea>
                    <div class="ad-actions" style="margin-top:12px">
                        <?php if ($r['trang_thai'] === 'moi'): ?>
                            <button class="ad-btn ad-btn-sm" type="submit" name="v" value="bat_dau" formnovalidate>Nhận việc</button>
                        <?php endif; ?>
                        <button class="ad-btn ad-btn-sm ad-btn-primary" type="submit" name="v" value="hoan_thanh">Báo hoàn thành</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
