<?php
require __DIR__ . '/../../backend/admin/chi_tiet_nguoi_dung.php';
require __DIR__ . '/../layout/header_admin.php';

$la_minh = (int)$nd['id'] === (int)$u['id'];
$gt = ['nam' => 'Nam', 'nu' => 'Nữ', 'khac' => 'Khác'];
$tt_shop = ['cho_duyet' => 'Chờ duyệt', 'hoat_dong' => 'Hoạt động', 'tu_choi' => 'Từ chối', 'tam_khoa' => 'Tạm khóa'];
?>
<div class="ad-page">

    <a class="ad-back" href="<?= BASE ?>/admin/<?= $nd['vai_tro'] === 'nhan_vien' ? 'nhan_vien' : 'nguoi_dung' ?>.php">← Quay lại danh sách</a>

    <?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>

    <div class="ad-profile">
        <?php if ($nd['anh_dai_dien']): ?>
            <img class="ad-avatar" src="<?= ROOT ?>/uploads/avatar/<?= e(basename($nd['anh_dai_dien'])) ?>" alt="Ảnh đại diện">
        <?php else: ?>
            <span class="ad-avatar"><?= e(mb_strtoupper(mb_substr($nd['ho_ten'], 0, 1))) ?></span>
        <?php endif; ?>

        <div class="grow">
            <h2><?= e($nd['ho_ten']) ?></h2>
            <div class="ad-actions">
                <span class="ad-badge role"><?= e(CT_VAI_TRO[$nd['vai_tro']] ?? $nd['vai_tro']) ?></span>
                <?php if ($nd['trang_thai'] === 'hoat_dong'): ?>
                    <span class="ad-badge active">Hoạt động</span>
                <?php else: ?>
                    <span class="ad-badge locked">Bị khóa</span>
                <?php endif; ?>
                <span class="ad-count">#<?= (int)$nd['id'] ?> · tham gia <?= e(date('d/m/Y', strtotime($nd['ngay_tao']))) ?></span>
            </div>
        </div>

        <div class="ad-actions">
            <?php if ($nd['vai_tro'] === 'nhan_vien' && $nd['trang_thai'] === 'hoat_dong'): ?>
                <a class="ad-btn ad-btn-primary" href="<?= BASE ?>/admin/giao_viec.php?nv=<?= (int)$nd['id'] ?>">Giao việc</a>
            <?php endif; ?>
            <?php if (!$la_minh): ?>
                <form method="post"><?= csrf() ?>
                    <?php if ($nd['trang_thai'] === 'hoat_dong'): ?>
                        <button class="ad-btn ad-btn-danger" name="v" value="bi_khoa" onclick="return confirm('Bạn muốn khóa tài khoản này?')">Khóa tài khoản</button>
                    <?php else: ?>
                        <button class="ad-btn ad-btn-primary" name="v" value="hoat_dong" onclick="return confirm('Bạn muốn mở khóa tài khoản này?')">Mở khóa</button>
                    <?php endif; ?>
                </form>
            <?php else: ?>
                <span class="ad-self">Tài khoản của bạn</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="ad-two">
        <!-- Cột trái: thông tin tài khoản -->
        <div>
            <div class="ad-card">
                <h3>Thông tin tài khoản</h3>
                <dl class="ad-info">
                    <div><dt>Email</dt><dd><?= e($nd['email']) ?></dd></div>
                    <div><dt>Số điện thoại</dt><dd><?= e($nd['so_dien_thoai'] ?: '—') ?></dd></div>
                    <div><dt>Ngày sinh</dt><dd><?= $nd['ngay_sinh'] ? e(date('d/m/Y', strtotime($nd['ngay_sinh']))) : '—' ?></dd></div>
                    <div><dt>Giới tính</dt><dd><?= e($gt[$nd['gioi_tinh']] ?? '—') ?></dd></div>
                    <div><dt>Đăng nhập bằng</dt><dd><?= $nd['co_mat_khau'] ? 'Mật khẩu' : '' ?><?= ($nd['co_mat_khau'] && $nd['co_google']) ? ' + ' : '' ?><?= $nd['co_google'] ? 'Google' : '' ?></dd></div>
                    <div><dt>Báo cáo đã gửi</dt><dd><?= (int)$so_bao_cao ?></dd></div>
                </dl>
            </div>

            <div class="ad-card">
                <h3>Địa chỉ nhận hàng (<?= count($dia_chi) ?>)</h3>
                <?php if (!$dia_chi): ?>
                    <p class="ad-count" style="margin:0">Chưa có địa chỉ nào.</p>
                <?php endif; ?>
                <?php foreach ($dia_chi as $dc): ?>
                    <div style="padding:10px 0;border-bottom:1px solid var(--border-soft,#f0eeea);font-size:13px">
                        <strong><?= e($dc['nguoi_nhan']) ?></strong> · <?= e($dc['so_dien_thoai']) ?>
                        <?php if ($dc['mac_dinh']): ?><span class="ad-badge role" style="margin-left:6px">Mặc định</span><?php endif; ?><br>
                        <small><?= e($dc['chi_tiet'] . ', ' . $dc['phuong_xa'] . ', ' . $dc['tinh_thanh']) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Cột phải: hoạt động -->
        <div>
            <?php if ($nv): ?>
                <div class="ad-card">
                    <h3>Hiệu suất nhân viên <small class="ad-count">— 30 ngày gần nhất</small></h3>
                    <div class="ad-stats" style="margin-bottom:0">
                        <div class="ad-stat"><b><?= (int)$nv['sp'] ?></b><span>Sản phẩm đã xử lý</span></div>
                        <div class="ad-stat"><b><?= (int)$nv['shop'] ?></b><span>Shop đã xử lý</span></div>
                        <div class="ad-stat"><b><?= (int)$nv['kiem_duyet'] ?></b><span>Báo cáo / đánh giá</span></div>
                        <div class="ad-stat"><b><?= (int)$nv['ho_tro_dong'] ?></b><span>Yêu cầu đã đóng</span></div>
                        <div class="ad-stat"><b><?= (int)$nv['dang_giu'] ?></b><span>Yêu cầu đang giữ</span></div>
                    </div>
                </div>
                <?php if ($viec): ?>
                <div class="ad-card">
                    <h3>Việc được giao</h3>
                    <div class="ad-stats" style="margin-bottom:0">
                        <div class="ad-stat"><b><?= (int)$viec['dang_mo'] ?></b><span>Đang mở</span></div>
                        <div class="ad-stat red"><b><?= (int)$viec['qua_han'] ?></b><span>Quá hạn</span></div>
                        <div class="ad-stat"><b><?= (int)$viec['hoan_thanh'] ?></b><span>Đã hoàn thành</span></div>
                    </div>
                    <p style="margin:14px 0 0"><a class="ad-btn ad-btn-sm" href="<?= BASE ?>/admin/giao_viec.php?nv=<?= (int)$nd['id'] ?>">Xem danh sách việc</a></p>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($ds_shop): ?>
                <div class="ad-card">
                    <h3>Shop sở hữu</h3>
                    <?php foreach ($ds_shop as $s): ?>
                        <div style="padding:8px 0;font-size:13px">
                            <strong><?= e($s['ten_shop']) ?></strong>
                            <span class="ad-badge <?= $s['trang_thai'] === 'hoat_dong' ? 'active' : ($s['trang_thai'] === 'cho_duyet' ? 'warning' : 'locked') ?>" style="margin-left:6px"><?= e($tt_shop[$s['trang_thai']] ?? $s['trang_thai']) ?></span><br>
                            <small><?= e($s['dia_chi_lay_hang']) ?></small>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($ban): ?>
                    <div class="ad-stats" style="margin:12px 0 0">
                        <div class="ad-stat"><b><?= (int)$ban['sp_dang_ban'] ?></b><span>Sản phẩm đang bán</span></div>
                        <div class="ad-stat"><b><?= (int)$ban['sp_cho_duyet'] ?></b><span>Sản phẩm chờ duyệt</span></div>
                        <div class="ad-stat"><b><?= (int)$ban['don_ban'] ?></b><span>Đơn bán</span></div>
                        <div class="ad-stat"><b><?= e(tien($ban['doanh_thu'])) ?></b><span>Doanh thu thực nhận</span></div>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="ad-card">
                <h3>Mua hàng <small class="ad-count">— <?= (int)$mua['so_don'] ?> đơn · <?= e(tien($mua['tong_chi'])) ?></small></h3>
                <?php if (!$don_gan_day): ?>
                    <p class="ad-count" style="margin:0">Chưa có đơn hàng nào.</p>
                <?php else: ?>
                <div class="ad-table-wrap"><table class="ad-table">
                    <thead><tr><th>Đơn</th><th>Shop</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày</th></tr></thead>
                    <tbody>
                    <?php foreach ($don_gan_day as $d): ?>
                        <tr>
                            <td class="ad-id">#<?= (int)$d['id'] ?></td>
                            <td><?= e($d['ten_shop']) ?></td>
                            <td><?= e(tien($d['tong_tien'])) ?></td>
                            <td><span class="ad-badge <?= $d['trang_thai'] === 'hoan_thanh' ? 'xong' : ($d['trang_thai'] === 'da_huy' ? 'muted' : 'info') ?>"><?= e(CT_TT_DON[$d['trang_thai']] ?? $d['trang_thai']) ?></span></td>
                            <td><?= e(date('d/m/Y', strtotime($d['ngay_tao']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>
            </div>

            <div class="ad-card">
                <h3>Yêu cầu hỗ trợ đã gửi</h3>
                <?php if (!$ho_tro): ?>
                    <p class="ad-count" style="margin:0">Chưa gửi yêu cầu nào.</p>
                <?php else: ?>
                <div class="ad-table-wrap"><table class="ad-table">
                    <tbody>
                    <?php foreach ($ho_tro as $h): ?>
                        <tr>
                            <td class="ad-id">#<?= (int)$h['id'] ?></td>
                            <td><a href="<?= BASE ?>/nhan_vien/ho_tro_chi_tiet.php?id=<?= (int)$h['id'] ?>"><?= e($h['tieu_de']) ?></a></td>
                            <td><span class="ad-badge <?= $h['trang_thai'] === 'da_dong' ? 'muted' : ($h['trang_thai'] === 'moi' ? 'warning' : 'info') ?>"><?= e(HO_TRO_TRANG_THAI[$h['trang_thai']] ?? '') ?></span></td>
                            <td><?= e(date('d/m/Y', strtotime($h['ngay_tao']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php endif; ?>
            </div>

            <?php if ($nhat_ky): ?>
                <div class="ad-card">
                    <h3>Nhật ký xử lý gần đây</h3>
                    <div class="ad-table-wrap"><table class="ad-table">
                        <thead><tr><th>Thời gian</th><th>Đối tượng</th><th>Hành động</th><th>Ghi chú</th></tr></thead>
                        <tbody>
                        <?php foreach ($nhat_ky as $l): ?>
                            <tr>
                                <td><?= e(date('d/m H:i', strtotime($l['ngay_tao']))) ?></td>
                                <td><?= e($l['loai_doi_tuong']) ?> #<?= (int)$l['doi_tuong_id'] ?></td>
                                <td><span class="ad-badge"><?= e($l['hanh_dong']) ?></span></td>
                                <td><?= e($l['ly_do'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
