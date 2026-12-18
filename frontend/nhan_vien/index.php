<?php
require __DIR__ . '/../../backend/nhan_vien/index.php';
require __DIR__ . '/../layout/header_admin.php';
require __DIR__ . '/../layout/nv_style.php';
?>
<div class="nv-page">
    <h2>Xin chào, <?= e($u['ho_ten']) ?></h2>
    <p class="nv-sub">Các việc cần xử lý hôm nay.</p>

    <div class="nv-grid">
        <?php if ($u['vai_tro'] === 'nhan_vien'): ?>
        <a class="nv-card" href="<?= BASE ?>/nhan_vien/viec_duoc_giao.php"><b><?= (int)$gv['dang_mo'] ?></b><span>Việc được giao đang mở</span></a>
        <?php if ((int)$gv['qua_han'] > 0): ?>
        <a class="nv-card red" href="<?= BASE ?>/nhan_vien/viec_duoc_giao.php"><b><?= (int)$gv['qua_han'] ?></b><span>Việc được giao đã quá hạn</span></a>
        <?php endif; ?>
        <?php endif; ?>
        <a class="nv-card" href="<?= BASE ?>/nhan_vien/ho_tro.php?tab=chua_nhan"><b><?= (int)$viec['ho_tro_chua_nhan'] ?></b><span>Yêu cầu hỗ trợ chưa ai nhận</span></a>
        <a class="nv-card" href="<?= BASE ?>/nhan_vien/ho_tro.php?tab=cua_toi"><b><?= (int)$toi['cho_toi_tra_loi'] ?></b><span>Ticket đang chờ tôi trả lời (<?= (int)$toi['dang_giu'] ?> đang giữ)</span></a>
        <a class="nv-card" href="<?= BASE ?>/admin/duyet_san_pham.php"><b><?= (int)$viec['sp_cho_duyet'] ?></b><span>Sản phẩm chờ duyệt</span></a>
        <a class="nv-card" href="<?= BASE ?>/admin/shop.php?trang_thai=cho_duyet"><b><?= (int)$viec['shop_cho_duyet'] ?></b><span>Shop chờ duyệt</span></a>
        <a class="nv-card" href="<?= BASE ?>/admin/bao_cao.php?trang_thai=cho_xu_ly"><b><?= (int)$viec['bao_cao_cho'] ?></b><span>Báo cáo vi phạm chờ xử lý</span></a>
    </div>

    <?php if ($ds_gv): ?>
    <div class="nv-box">
        <strong>Việc được giao cho tôi</strong>
        <div class="nv-wrap"><table class="nv-table" style="margin-top:8px">
            <?php foreach ($ds_gv as $r): ?>
            <tr>
                <td>#<?= (int)$r['id'] ?></td>
                <td><a href="<?= BASE ?>/nhan_vien/viec_duoc_giao.php"><?= e($r['tieu_de']) ?></a></td>
                <td><span class="nv-tag <?= $r['do_uu_tien'] === 'cao' ? 'hot' : '' ?>"><?= e(GV_UU_TIEN[$r['do_uu_tien']] ?? '') ?></span></td>
                <td><?= $r['han_xu_ly'] ? e(date('d/m/Y H:i', strtotime($r['han_xu_ly']))) : 'Không đặt hạn' ?><?= gv_qua_han($r) ? ' <span class="nv-tag hot">Quá hạn</span>' : '' ?></td>
            </tr>
            <?php endforeach; ?>
        </table></div>
    </div>
    <?php endif; ?>

    <div class="nv-box">
        <strong>Tôi đã xử lý hôm nay</strong>
        <p class="nv-sub" style="margin:6px 0 0">
            <?= (int)$hom_nay['san_pham'] ?> sản phẩm · <?= (int)$hom_nay['shop'] ?> shop ·
            <?= (int)$hom_nay['kiem_duyet'] ?> báo cáo/đánh giá · <?= (int)$hom_nay['ho_tro_dong'] ?> ticket đã đóng
        </p>
    </div>

    <div class="nv-box">
        <strong>Ticket chờ tôi trả lời</strong>
        <?php if (!$ds_cho_toi): ?>
            <p class="nv-sub" style="margin:8px 0 0">Không có ticket nào đang chờ 🎉</p>
        <?php else: ?>
            <div class="nv-wrap"><table class="nv-table">
                <?php foreach ($ds_cho_toi as $r): ?>
                <tr>
                    <td>#<?= (int)$r['id'] ?></td>
                    <td><a href="<?= BASE ?>/nhan_vien/ho_tro_chi_tiet.php?id=<?= (int)$r['id'] ?>"><?= e($r['tieu_de']) ?></a></td>
                    <td><?= e($r['ho_ten']) ?></td>
                    <td><?= e($r['ngay_cap_nhat']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table></div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
