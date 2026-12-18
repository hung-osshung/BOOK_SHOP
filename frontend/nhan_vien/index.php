<?php
require __DIR__ . '/../../backend/nhan_vien/index.php';
require __DIR__ . '/../layout/header_admin.php';
require __DIR__ . '/../layout/nv_style.php';

$tong_xu_ly = (int)$hom_nay['san_pham'] + (int)$hom_nay['shop'] + (int)$hom_nay['kiem_duyet'] + (int)$hom_nay['ho_tro_dong'];
?>
<div class="nv-page">
    <!-- ========== HERO CHÀO MỪNG NHÂN VIÊN ========== -->
    <section class="ops-hero">
        <div class="ops-hero-text">
            <span class="ops-kicker">Không gian vận hành &middot; <?= date('d/m/Y') ?></span>
            <h2>Xin chào, <?= e($u['ho_ten']) ?></h2>
            <p>Hôm nay bạn đã hoàn thành <strong><?= $tong_xu_ly ?></strong> đầu việc. Hãy ưu tiên các yêu cầu hỗ trợ đang chờ và hồ sơ chờ duyệt bên dưới.</p>
        </div>
        <div class="ops-hero-actions">
            <a class="btn btn-parchment btn-sm" href="<?= BASE ?>/nhan_vien/ho_tro.php?tab=chua_nhan">Nhận yêu cầu mới</a>
            <a class="btn btn-outline-light btn-sm" href="<?= BASE ?>/admin/duyet_san_pham.php">Duyệt sản phẩm</a>
            <a class="btn btn-outline-light btn-sm" href="<?= BASE ?>/nhan_vien/viec_duoc_giao.php">Việc của tôi</a>
        </div>
    </section>

    <!-- ========== KPI NHÂN VIÊN (MỌI Ô ĐỀU NHẤN ĐƯỢC) ========== -->
    <div class="ops-kpi-grid">
        <?php if ($u['vai_tro'] === 'nhan_vien'): ?>
            <a class="ops-kpi" href="<?= BASE ?>/nhan_vien/viec_duoc_giao.php">
                <div class="ops-kpi-top">
                    <span class="ops-kpi-label">Việc đang mở</span>
                    <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
                </div>
                <div class="ops-kpi-num"><?= (int)$gv['dang_mo'] ?></div>
                <span class="ops-kpi-cta">Xem chi tiết →</span>
            </a>
            <?php if ((int)$gv['qua_han'] > 0): ?>
                <a class="ops-kpi is-danger" href="<?= BASE ?>/nhan_vien/viec_duoc_giao.php">
                    <div class="ops-kpi-top">
                        <span class="ops-kpi-label">Việc quá hạn</span>
                        <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
                    </div>
                    <div class="ops-kpi-num"><?= (int)$gv['qua_han'] ?></div>
                    <span class="ops-kpi-cta">Xử lý ngay →</span>
                </a>
            <?php endif; ?>
        <?php endif; ?>

        <a class="ops-kpi" href="<?= BASE ?>/nhan_vien/ho_tro.php?tab=chua_nhan">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Yêu cầu chưa nhận</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= (int)$viec['ho_tro_chua_nhan'] ?></div>
            <span class="ops-kpi-cta">Nhận hỗ trợ →</span>
        </a>

        <a class="ops-kpi is-accent" href="<?= BASE ?>/nhan_vien/ho_tro.php?tab=cua_toi">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Chờ tôi trả lời</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= (int)$toi['cho_toi_tra_loi'] ?></div>
            <span class="ops-kpi-cta">Đang giữ <?= (int)$toi['dang_giu'] ?> yêu cầu →</span>
        </a>

        <a class="ops-kpi" href="<?= BASE ?>/admin/duyet_san_pham.php">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Sách chờ duyệt</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= (int)$viec['sp_cho_duyet'] ?></div>
            <span class="ops-kpi-cta">Mở duyệt sách →</span>
        </a>

        <a class="ops-kpi" href="<?= BASE ?>/admin/shop.php?trang_thai=cho_duyet">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Shop chờ duyệt</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l2-5h14l2 5"/><path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= (int)$viec['shop_cho_duyet'] ?></div>
            <span class="ops-kpi-cta">Duyệt cửa hàng →</span>
        </a>

        <a class="ops-kpi <?= (int)$viec['bao_cao_cho'] > 0 ? 'is-danger' : '' ?>" href="<?= BASE ?>/admin/bao_cao.php?trang_thai=cho_xu_ly">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Báo cáo vi phạm</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= (int)$viec['bao_cao_cho'] ?></div>
            <span class="ops-kpi-cta">Kiểm duyệt →</span>
        </a>
    </div>

    <!-- ========== 2 CỘT: VIỆC ĐƯỢC GIAO & YÊU CẦU CHỜ TRẢ LỜI ========== -->
    <div class="ops-two">
        <section class="ops-panel">
            <div class="ops-panel-head">
                <h3>Việc được giao cho tôi</h3>
                <a href="<?= BASE ?>/nhan_vien/viec_duoc_giao.php">Tất cả →</a>
            </div>
            <?php if (!$ds_gv): ?>
                <p class="nv-sub" style="margin:6px 0 0">Hiện chưa có đầu việc mới nào được giao.</p>
            <?php else: ?>
                <div class="nv-wrap">
                    <table class="nv-table">
                        <thead>
                            <tr><th>Mã</th><th>Nội dung</th><th>Ưu tiên</th><th>Hạn</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ds_gv as $r): ?>
                            <tr onclick="location.href='<?= BASE ?>/nhan_vien/viec_duoc_giao.php'" style="cursor:pointer">
                                <td>#<?= (int)$r['id'] ?></td>
                                <td><strong><?= e($r['tieu_de']) ?></strong></td>
                                <td><span class="nv-tag <?= $r['do_uu_tien'] === 'cao' ? 'hot' : '' ?>"><?= e(GV_UU_TIEN[$r['do_uu_tien']] ?? '') ?></span></td>
                                <td><?= $r['han_xu_ly'] ? e(date('d/m/Y H:i', strtotime($r['han_xu_ly']))) : 'Không hạn' ?><?= gv_qua_han($r) ? ' <span class="nv-tag hot">Quá hạn</span>' : '' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="ops-panel">
            <div class="ops-panel-head">
                <h3>Yêu cầu chờ tôi trả lời</h3>
                <a href="<?= BASE ?>/nhan_vien/ho_tro.php?tab=cua_toi">Mở hỗ trợ →</a>
            </div>
            <?php if (!$ds_cho_toi): ?>
                <p class="nv-sub" style="margin:6px 0 0">Không có yêu cầu hỗ trợ nào đang chờ trả lời.</p>
            <?php else: ?>
                <div class="ops-queue-list">
                    <?php foreach ($ds_cho_toi as $r): ?>
                        <a class="ops-queue-item" href="<?= BASE ?>/nhan_vien/ho_tro_chi_tiet.php?id=<?= (int)$r['id'] ?>">
                            <div>
                                <strong>#<?= (int)$r['id'] ?> · <?= e($r['tieu_de']) ?></strong>
                                <span><?= e($r['ho_ten']) ?> &middot; <?= e($r['ngay_cap_nhat']) ?></span>
                            </div>
                            <span class="ops-queue-badge">Trả lời →</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- ========== TỔNG KẾT HÔM NAY ========== -->
    <section class="ops-panel">
        <div class="ops-panel-head">
            <h3>Tôi đã xử lý hôm nay</h3>
            <span style="font-size:12px;color:var(--text-muted)">Tổng cộng: <strong><?= $tong_xu_ly ?></strong></span>
        </div>
        <div class="ops-mini-stats">
            <a class="ops-mini-stat" href="<?= BASE ?>/admin/duyet_san_pham.php">
                <b><?= (int)$hom_nay['san_pham'] ?></b>
                <span>Sản phẩm</span>
            </a>
            <a class="ops-mini-stat" href="<?= BASE ?>/admin/shop.php">
                <b><?= (int)$hom_nay['shop'] ?></b>
                <span>Cửa hàng</span>
            </a>
            <a class="ops-mini-stat" href="<?= BASE ?>/admin/bao_cao.php">
                <b><?= (int)$hom_nay['kiem_duyet'] ?></b>
                <span>Báo cáo / đánh giá</span>
            </a>
            <a class="ops-mini-stat" href="<?= BASE ?>/nhan_vien/ho_tro.php">
                <b><?= (int)$hom_nay['ho_tro_dong'] ?></b>
                <span>Yêu cầu đã đóng</span>
            </a>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
