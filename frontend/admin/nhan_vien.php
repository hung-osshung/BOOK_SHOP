<?php
require __DIR__ . '/../../backend/admin/nhan_vien.php';
require __DIR__ . '/../layout/header_admin.php';
?>
<div class="ad-page">

    <div class="ad-heading">
        <h2>Quản lý nhân viên</h2>
        <p>Nhân viên xử lý việc hằng ngày: duyệt sản phẩm/shop, báo cáo vi phạm, đánh giá và hỗ trợ người dùng. Không có quyền tài chính, khiếu nại hoàn tiền, cấu hình, tạm khóa shop. Bạn có thể <a href="<?= BASE ?>/admin/giao_viec.php">giao việc riêng</a> cho từng nhân viên.</p>
    </div>

    <?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
    <?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>

    <form method="post" class="ad-card ad-form">
        <?= csrf() ?>
        <input type="hidden" name="v" value="tao">
        <h3>Tạo tài khoản nhân viên</h3>
        <div class="ad-form-grid">
            <div><label>Họ tên</label><input type="text" name="ho_ten" required maxlength="100" value="<?= e($cu['ho_ten']) ?>"></div>
            <div><label>Email đăng nhập</label><input type="email" name="email" required value="<?= e($cu['email']) ?>"></div>
            <div><label>Số điện thoại</label><input type="text" name="so_dien_thoai" value="<?= e($cu['so_dien_thoai']) ?>"></div>
            <div><label>Mật khẩu (≥ 8 ký tự, có chữ hoa, chữ thường, số)</label><input type="password" name="mat_khau" required autocomplete="new-password"></div>
        </div>
        <div class="ad-actions" style="margin-top:16px">
            <button class="ad-btn ad-btn-primary" type="submit">Tạo nhân viên</button>
        </div>
    </form>

    <div class="ad-section-title">
        <h3>Danh sách nhân viên</h3>
        <span class="ad-count"><?= count($ds) ?> nhân viên · số liệu 30 ngày gần nhất</span>
    </div>

    <div class="ad-table-wrap">
        <table class="ad-table" style="min-width:1000px">
            <thead>
                <tr><th>Nhân viên</th><th>Trạng thái</th><th>Sản phẩm</th><th>Shop</th><th>Báo cáo/ĐG</th><th>Yêu cầu đã đóng</th><th>Đang xử lý</th><th>Thao tác</th></tr>
            </thead>
            <tbody>
            <?php if (!$ds): ?><tr><td colspan="8" class="ad-empty">Chưa có nhân viên.</td></tr><?php endif; ?>
            <?php foreach ($ds as $r): ?>
                <tr>
                    <td>
                        <span class="ad-name"><a href="<?= BASE ?>/admin/chi_tiet_nguoi_dung.php?id=<?= (int)$r['id'] ?>"><?= e($r['ho_ten']) ?></a></span><br>
                        <small><?= e($r['email']) ?></small>
                    </td>
                    <td>
                        <?php if ($r['trang_thai'] === 'hoat_dong'): ?>
                            <span class="ad-badge active">Hoạt động</span>
                        <?php else: ?>
                            <span class="ad-badge locked">Bị khóa</span>
                        <?php endif; ?>
                    </td>
                    <td><?= (int)$r['sp'] ?></td><td><?= (int)$r['shop'] ?></td><td><?= (int)$r['kiem_duyet'] ?></td>
                    <td><?= (int)$r['ho_tro_dong'] ?></td><td><?= (int)$r['dang_giu'] ?></td>
                    <td>
                        <div class="ad-actions">
                            <a class="ad-btn ad-btn-sm" href="<?= BASE ?>/admin/chi_tiet_nguoi_dung.php?id=<?= (int)$r['id'] ?>">Chi tiết</a>
                            <?php if ($r['trang_thai'] === 'hoat_dong'): ?>
                                <a class="ad-btn ad-btn-sm ad-btn-primary" href="<?= BASE ?>/admin/giao_viec.php?nv=<?= (int)$r['id'] ?>">Giao việc</a>
                            <?php endif; ?>
                            <form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <?php if ($r['trang_thai'] === 'hoat_dong'): ?>
                                    <input type="hidden" name="v" value="bi_khoa">
                                    <button class="ad-btn ad-btn-sm ad-btn-danger" type="submit" onclick="return confirm('Khóa nhân viên này? Các yêu cầu đang xử lý sẽ trả về hàng chờ.')">Khóa</button>
                                <?php else: ?>
                                    <input type="hidden" name="v" value="hoat_dong">
                                    <button class="ad-btn ad-btn-sm ad-btn-primary" type="submit">Mở khóa</button>
                                <?php endif; ?>
                            </form>
                            <form method="post" onsubmit="return confirm('Thu hồi quyền nhân viên (về người mua thường)?')"><?= csrf() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="v" value="ha_cap">
                                <button class="ad-btn ad-btn-sm ad-btn-danger" type="submit">Thu hồi quyền</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
