<?php
require __DIR__ . '/../../backend/nhan_vien/ho_tro.php';
require __DIR__ . '/../layout/header_admin.php';
require __DIR__ . '/../layout/nv_style.php';
$tabs = ['chua_nhan' => 'Chưa nhận (' . (int)$dem['chua_nhan'] . ')', 'cua_toi' => 'Của tôi (' . (int)$dem['cua_toi'] . ')', 'da_dong' => 'Đã đóng', 'tat_ca' => 'Tất cả'];
?>
<div class="nv-page">
    <h2>Hỗ trợ người dùng</h2>
    <p class="nv-sub">Nhận yêu cầu từ hàng chờ, trả lời và đóng khi đã giải quyết xong.</p>

    <?php if ($m = flash_get('error')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>
    <?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>

    <div class="nv-tabs">
        <?php foreach ($tabs as $k => $nhan): ?>
            <a class="<?= $tab === $k ? 'active' : '' ?>" href="?tab=<?= $k ?>"><?= e($nhan) ?></a>
        <?php endforeach; ?>
    </div>

    <form method="get" class="nv-form" style="display:flex;gap:10px;align-items:center;margin-bottom:16px;padding:12px 14px;background:var(--surface,#fffdf9);border:1px solid var(--border,#e2dacb);border-radius:12px;box-shadow:0 2px 8px rgba(28,25,23,.04)">
        <input type="hidden" name="tab" value="<?= e($tab) ?>">
        <input type="text" name="q" value="<?= e($tu_khoa) ?>" placeholder="Tìm theo mã, tiêu đề, tên hoặc email người gửi..." style="flex:1;margin:0">
        <button class="btn btn-primary" type="submit" style="white-space:nowrap">Tìm kiếm</button>
    </form>

    <div class="nv-box nv-wrap">
    <table class="nv-table">
        <thead><tr><th>#</th><th>Tiêu đề</th><th>Người gửi</th><th>Loại</th><th>Trạng thái</th><th>Nhân viên</th><th>Cập nhật</th><th></th></tr></thead>
        <tbody>
        <?php if (!$ds): ?><tr><td colspan="8" style="text-align:center;color:#78716c;padding:28px">Không có yêu cầu nào.</td></tr><?php endif; ?>
        <?php foreach ($ds as $r): ?>
            <tr>
                <td>#<?= (int)$r['id'] ?></td>
                <td>
                    <a href="<?= BASE ?>/nhan_vien/ho_tro_chi_tiet.php?id=<?= (int)$r['id'] ?>"><?= e($r['tieu_de']) ?></a>
                    <?php if ($r['trang_thai'] === 'dang_xu_ly' && $r['cho_phan_hoi_tu'] === 'nhan_vien'): ?><span class="nv-tag hot">Chờ NV trả lời</span><?php endif; ?>
                </td>
                <td><?= e($r['ho_ten']) ?><br><small><?= e($r['email']) ?></small></td>
                <td><?= e(HO_TRO_LOAI[$r['loai']] ?? $r['loai']) ?></td>
                <td><span class="nv-tag <?= e($r['trang_thai']) ?>"><?= e(HO_TRO_TRANG_THAI[$r['trang_thai']] ?? '') ?></span></td>
                <td><?= e($r['ten_nv'] ?? '—') ?></td>
                <td><?= e($r['ngay_cap_nhat']) ?></td>
                <td>
                    <?php if ($r['trang_thai'] === 'moi' && !$r['nhan_vien_id']): ?>
                        <form method="post"><?= csrf() ?>
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <input type="hidden" name="hanh_dong" value="nhan">
                            <button class="btn btn-primary" type="submit">Nhận</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
