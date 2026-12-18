<?php
require __DIR__ . '/../../backend/admin/nguoi_dung.php';
require __DIR__ . '/../layout/header_admin.php';

$ten_vai_tro = ['nguoi_mua' => 'Người mua', 'nguoi_ban' => 'Người bán', 'nhan_vien' => 'Nhân viên', 'admin' => 'Admin'];
?>
<div class="ad-page">

    <div class="ad-heading">
        <h2>Quản lý người dùng</h2>
        <p>Quản lý tài khoản người mua, người bán, nhân viên và quản trị viên trong hệ thống. Bấm tên hoặc “Chi tiết” để xem đầy đủ thông tin tài khoản.</p>
    </div>

    <form method="get" class="ad-filter">
        <input type="text" name="tu_khoa" placeholder="Tìm theo tên hoặc email..." value="<?= e($tu_khoa) ?>">

        <select name="vai_tro">
            <option value="">Tất cả vai trò</option>
            <?php foreach ($ten_vai_tro as $k => $nhan): ?>
                <option value="<?= e($k) ?>" <?= $vai_tro === $k ? 'selected' : '' ?>><?= e($nhan) ?></option>
            <?php endforeach; ?>
        </select>

        <select name="trang_thai">
            <option value="">Tất cả trạng thái</option>
            <option value="hoat_dong" <?= $trang_thai === 'hoat_dong' ? 'selected' : '' ?>>Hoạt động</option>
            <option value="bi_khoa" <?= $trang_thai === 'bi_khoa' ? 'selected' : '' ?>>Bị khóa</option>
        </select>

        <button type="submit" class="ad-btn ad-btn-primary">Tìm kiếm</button>
        <a href="nguoi_dung.php" class="ad-btn">Làm mới</a>
    </form>

    <div class="ad-section-title">
        <h3>Danh sách người dùng</h3>
        <span class="ad-count"><?= count($ds) ?> tài khoản</span>
    </div>

    <div class="ad-table-wrap">
        <table class="ad-table" style="min-width:950px">
            <thead>
                <tr>
                    <th>ID</th><th>Họ tên</th><th>Email</th><th>Số điện thoại</th><th>Vai trò</th><th>Trạng thái</th><th>Ngày tạo</th><th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$ds): ?>
                    <tr><td colspan="8" class="ad-empty">Không tìm thấy người dùng phù hợp.</td></tr>
                <?php endif; ?>

                <?php foreach ($ds as $r): ?>
                    <tr>
                        <td class="ad-id">#<?= (int)$r['id'] ?></td>
                        <td class="ad-name"><a href="<?= BASE ?>/admin/chi_tiet_nguoi_dung.php?id=<?= (int)$r['id'] ?>"><?= e($r['ho_ten']) ?></a></td>
                        <td><?= e($r['email']) ?></td>
                        <td><?= e($r['so_dien_thoai'] ?? '') ?></td>
                        <td><span class="ad-badge role"><?= e($ten_vai_tro[$r['vai_tro']] ?? $r['vai_tro']) ?></span></td>
                        <td>
                            <?php if ($r['trang_thai'] === 'hoat_dong'): ?>
                                <span class="ad-badge active">Hoạt động</span>
                            <?php else: ?>
                                <span class="ad-badge locked">Bị khóa</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($r['ngay_tao']) ?></td>
                        <td>
                            <div class="ad-actions">
                                <a class="ad-btn ad-btn-sm" href="<?= BASE ?>/admin/chi_tiet_nguoi_dung.php?id=<?= (int)$r['id'] ?>">Chi tiết</a>
                                <?php if ((int)$r['id'] !== (int)$u['id']): ?>
                                    <form method="post">
                                        <?= csrf() ?>
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <?php if ($r['trang_thai'] === 'hoat_dong'): ?>
                                            <button class="ad-btn ad-btn-sm ad-btn-danger" name="v" value="bi_khoa" onclick="return confirm('Bạn muốn khóa tài khoản này?')">Khóa</button>
                                        <?php else: ?>
                                            <button class="ad-btn ad-btn-sm ad-btn-primary" name="v" value="hoat_dong" onclick="return confirm('Bạn muốn mở khóa tài khoản này?')">Mở khóa</button>
                                        <?php endif; ?>
                                    </form>
                                <?php else: ?>
                                    <span class="ad-self">Tài khoản của bạn</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
