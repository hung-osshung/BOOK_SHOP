<?php
require __DIR__ . '/../../backend/admin/giao_viec.php';
require __DIR__ . '/../layout/header_admin.php';
?>
<div class="ad-page">

    <div class="ad-heading">
        <h2>Giao việc cho nhân viên</h2>
        <p>Giao việc cụ thể cho từng nhân viên, đặt hạn xử lý và theo dõi tiến độ. Nhân viên sẽ nhận thông báo và báo cáo kết quả khi hoàn thành.</p>
    </div>

    <?php if ($m = flash_get('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
    <?php if ($loi): ?><div class="alert alert-danger"><?= e($loi) ?></div><?php endif; ?>

    <div class="ad-stats">
        <div class="ad-stat"><b><?= (int)$dem['moi'] ?></b><span>Mới giao, chưa bắt đầu</span></div>
        <div class="ad-stat"><b><?= (int)$dem['dang_lam'] ?></b><span>Đang làm</span></div>
        <div class="ad-stat red"><b><?= (int)$dem['qua_han'] ?></b><span>Quá hạn</span></div>
        <div class="ad-stat"><b><?= (int)$dem['hoan_thanh'] ?></b><span>Đã hoàn thành</span></div>
    </div>

    <form method="post" class="ad-card ad-form">
        <?= csrf() ?>
        <input type="hidden" name="v" value="tao">
        <h3>Giao việc mới</h3>

        <?php if (!$ds_nv): ?>
            <div class="alert alert-info">Chưa có nhân viên đang hoạt động. Hãy tạo tài khoản ở tab <a href="<?= BASE ?>/admin/nhan_vien.php">Nhân viên</a>.</div>
        <?php else: ?>
        <div class="ad-form-grid">
            <div>
                <label>Giao cho</label>
                <select name="nhan_vien_id" required>
                    <option value="">— Chọn nhân viên —</option>
                    <?php foreach ($ds_nv as $n): ?>
                        <option value="<?= (int)$n['id'] ?>" <?= (int)$cu['nhan_vien_id'] === (int)$n['id'] ? 'selected' : '' ?>>
                            <?= e($n['ho_ten']) ?> (<?= (int)$n['dang_mo'] ?> việc đang mở)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Loại việc</label>
                <select name="loai">
                    <?php foreach (GV_LOAI as $k => $nhan): ?>
                        <option value="<?= e($k) ?>" <?= $cu['loai'] === $k ? 'selected' : '' ?>><?= e($nhan) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="full">
                <label>Tiêu đề</label>
                <input type="text" name="tieu_de" maxlength="200" required value="<?= e($cu['tieu_de']) ?>" placeholder="VD: Duyệt hết sản phẩm chờ duyệt của Shop A">
            </div>
            <div class="full">
                <label>Nội dung / hướng dẫn (không bắt buộc)</label>
                <textarea name="noi_dung" maxlength="2000"><?= e($cu['noi_dung']) ?></textarea>
            </div>
            <div>
                <label>Độ ưu tiên</label>
                <select name="do_uu_tien">
                    <?php foreach (GV_UU_TIEN as $k => $nhan): ?>
                        <option value="<?= e($k) ?>" <?= $cu['do_uu_tien'] === $k ? 'selected' : '' ?>><?= e($nhan) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Hạn xử lý (không bắt buộc)</label>
                <input type="datetime-local" name="han_xu_ly" value="<?= e($cu['han_xu_ly']) ?>">
            </div>
        </div>
        <div class="ad-actions" style="margin-top:16px">
            <button class="ad-btn ad-btn-primary" type="submit">Giao việc</button>
        </div>
        <?php endif; ?>
    </form>

    <form method="get" class="ad-filter">
        <select name="nv">
            <option value="">Tất cả nhân viên</option>
            <?php foreach ($ds_nv as $n): ?>
                <option value="<?= (int)$n['id'] ?>" <?= $loc_nv === (int)$n['id'] ? 'selected' : '' ?>><?= e($n['ho_ten']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="trang_thai">
            <option value="">Tất cả trạng thái</option>
            <?php foreach (GV_TRANG_THAI as $k => $nhan): ?>
                <option value="<?= e($k) ?>" <?= $loc_tt === $k ? 'selected' : '' ?>><?= e($nhan) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="ad-btn ad-btn-primary">Lọc</button>
        <a href="giao_viec.php" class="ad-btn">Làm mới</a>
    </form>

    <div class="ad-section-title">
        <h3>Danh sách việc đã giao</h3>
        <span class="ad-count"><?= count($ds) ?> việc</span>
    </div>

    <div class="ad-table-wrap">
        <table class="ad-table" style="min-width:980px">
            <thead>
                <tr>
                    <th>ID</th><th>Công việc</th><th>Nhân viên</th><th>Ưu tiên</th><th>Hạn</th><th>Trạng thái</th><th>Kết quả</th><th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$ds): ?>
                <tr><td colspan="8" class="ad-empty">Chưa có việc nào được giao.</td></tr>
            <?php endif; ?>
            <?php foreach ($ds as $r): $qh = gv_qua_han($r); ?>
                <tr>
                    <td class="ad-id">#<?= (int)$r['id'] ?></td>
                    <td style="max-width:280px">
                        <div class="ad-name"><?= e($r['tieu_de']) ?></div>
                        <small><?= e(GV_LOAI[$r['loai']] ?? '') ?></small>
                        <?php if ($r['noi_dung']): ?><br><small><?= e(mb_strimwidth($r['noi_dung'], 0, 110, '…')) ?></small><?php endif; ?>
                    </td>
                    <td class="ad-name"><a href="<?= BASE ?>/admin/chi_tiet_nguoi_dung.php?id=<?= (int)$r['nhan_vien_id'] ?>"><?= e($r['ten_nv']) ?></a><br><small><?= e($r['email_nv']) ?></small></td>
                    <td><span class="ad-badge <?= e($r['do_uu_tien']) ?>"><?= e(GV_UU_TIEN[$r['do_uu_tien']] ?? '') ?></span></td>
                    <td>
                        <?php if ($r['han_xu_ly']): ?>
                            <?= e(date('d/m/Y H:i', strtotime($r['han_xu_ly']))) ?>
                            <?php if ($qh): ?><br><span class="ad-badge danger">Quá hạn</span><?php endif; ?>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><span class="ad-badge <?= e($r['trang_thai']) ?>"><?= e(GV_TRANG_THAI[$r['trang_thai']] ?? '') ?></span></td>
                    <td style="max-width:220px"><?= $r['ket_qua'] ? e(mb_strimwidth($r['ket_qua'], 0, 140, '…')) : '—' ?></td>
                    <td>
                        <div class="ad-actions">
                        <?php if (in_array($r['trang_thai'], ['moi', 'dang_lam'], true)): ?>
                            <form method="post" onsubmit="return confirm('Hủy việc này?')"><?= csrf() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="v" value="huy">
                                <button class="ad-btn ad-btn-sm ad-btn-danger" type="submit">Hủy việc</button>
                            </form>
                        <?php else: ?>
                            <form method="post" onsubmit="return confirm('Xóa hẳn việc này khỏi danh sách?')"><?= csrf() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="v" value="xoa">
                                <button class="ad-btn ad-btn-sm ad-btn-danger" type="submit">Xóa</button>
                            </form>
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
