<?php
require __DIR__ . '/../../backend/nguoi_ban/chi_tiet_san_pham.php';
require __DIR__ . '/../layout/header.php';

$nhan_tt = [
    'cho_duyet' => 'Chờ duyệt', 'dang_ban' => 'Đang bán', 'tu_choi' => 'Bị từ chối',
    'an' => 'Đã ẩn', 'da_xoa' => 'Đã xóa'
];
?>
<style>
.ct-sp{max-width:1000px;margin:25px auto;padding:0 16px}
.ct-sp .hop{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:18px;margin:16px 0}
.ct-sp .dau{display:flex;gap:18px;flex-wrap:wrap}
.ct-sp .dau img{width:150px;border-radius:8px;border:1px solid #e5e7eb}
.ct-sp table{width:100%;border-collapse:collapse}
.ct-sp th,.ct-sp td{padding:8px;border-bottom:1px solid #eef2f7;text-align:left;vertical-align:top}
.ct-sp .nut{display:inline-block;padding:9px 16px;border-radius:7px;background:#2563eb;color:#fff;text-decoration:none}
.ct-sp .nut.phu{background:#64748b}
.ct-sp .luoi{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px}
.ct-sp .the{background:#f8fafc;border-radius:10px;padding:12px}
.ct-sp .the b{display:block;font-size:20px}
</style>

<div class="ct-sp">
    <h2>Chi tiết sản phẩm</h2>

    <p>
        <a class="nut phu" href="<?= e(BASE) ?>/nguoi_ban/san_pham.php">← Danh sách</a>
        <?php if ($sp['trang_thai'] !== 'da_xoa'): ?>
            <a class="nut" href="<?= e(BASE) ?>/nguoi_ban/sua_san_pham.php?id=<?= (int) $sp['id'] ?>">Chỉnh sửa thông tin</a>
        <?php endif; ?>
    </p>

    <?php if ($sp['trang_thai'] === 'tu_choi' && !empty($sp['ly_do_tu_choi'])): ?>
        <p style="padding:12px;background:#fee2e2;color:#991b1b;border-radius:8px">
            Bị từ chối: <?= e($sp['ly_do_tu_choi']) ?>. Hãy chỉnh sửa rồi lưu để gửi duyệt lại.
        </p>
    <?php endif; ?>
    <?php if ($sp['trang_thai'] === 'cho_duyet'): ?>
        <p style="padding:12px;background:#fef3c7;color:#92400e;border-radius:8px">Sản phẩm đang chờ quản trị viên duyệt.</p>
    <?php endif; ?>

    <div class="hop">
        <div class="dau">
            <img src="<?= e(anh_bia_url($anh[0] ?? '', $sp['ten'], (int) $sp['id'])) ?>" alt="Ảnh bìa">
            <div style="flex:1;min-width:240px">
                <h3 style="margin-top:0"><?= e($sp['ten']) ?></h3>
                <table>
                    <tr><th>Trạng thái</th><td><?= e($nhan_tt[$sp['trang_thai']] ?? $sp['trang_thai']) ?></td></tr>
                    <tr><th>Danh mục</th><td><?= e($sp['ten_danh_muc'] ?? 'Chưa phân loại') ?></td></tr>
                    <tr><th>Tác giả</th><td><?= e($sp['tac_gia'] ?: '—') ?></td></tr>
                    <tr><th>Nhà xuất bản</th><td><?= e($sp['nha_xuat_ban'] ?: '—') ?></td></tr>
                    <tr><th>Năm xuất bản</th><td><?= e($sp['nam_xuat_ban'] ?: '—') ?></td></tr>
                    <tr><th>ISBN</th><td><?= e($sp['isbn'] ?: '—') ?></td></tr>
                    <tr><th>Ngày tạo</th><td><?= e(date('d/m/Y H:i', strtotime($sp['ngay_tao']))) ?></td></tr>
                </table>
            </div>
        </div>
        <h4>Mô tả</h4>
        <p><?= nl2br(e($sp['mo_ta'] ?: 'Chưa có mô tả.')) ?></p>
    </div>

    <div class="hop">
        <h3>Kết quả kinh doanh</h3>
        <div class="luoi">
            <div class="the">Đã bán (đơn hoàn thành)<b><?= (int) $tong_da_ban ?></b></div>
            <div class="the">Doanh số<b><?= tien($tong_doanh_so) ?></b></div>
            <div class="the">Đơn đang xử lý<b><?= (int) $don_dang_xu_ly ?></b></div>
            <div class="the">Đánh giá<b><?= (int) $danh_gia_tk['so_luong'] ?>
                <?php if ($danh_gia_tk['so_luong'] > 0): ?>
                    <small>(<?= number_format((float) $danh_gia_tk['trung_binh'], 1) ?> ★)</small>
                <?php endif; ?></b></div>
        </div>
    </div>

    <div class="hop">
        <h3>Các phiên bản</h3>
        <table>
            <tr><th>Loại</th><th>Giá</th><th>Khuyến mãi</th><th>Tồn kho</th><th>Đã bán</th><th>Hiển thị</th></tr>
            <?php foreach ($phien_ban as $pb): ?>
                <?php $la_in = $pb['dinh_dang'] === 'ban_in'; ?>
                <tr>
                    <td>
                        <?= $la_in ? 'Sách in — ' . ($pb['tinh_trang'] === 'moi' ? 'mới' : 'cũ') : 'Tài liệu điện tử' ?>
                        <?php if ($la_in && $pb['can_nang_gram']): ?>
                            <br><small><?= (int) $pb['can_nang_gram'] ?> g</small>
                        <?php endif; ?>
                        <?php if (!$la_in): ?>
                            <br><small>File: <?= e(basename((string) $pb['file_goc'])) ?></small>
                            <br><small>Đọc thử: <?= (int) $pb['so_trang_doc_thu'] ?> trang · Cho tải xuống: <?= $pb['cho_tai_xuong'] ? 'có' : 'không' ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= tien($pb['gia']) ?></td>
                    <td>
                        <?php if ($pb['gia_khuyen_mai'] !== null): ?>
                            <?= tien($pb['gia_khuyen_mai']) ?>
                            <?php if ($pb['km_tu'] || $pb['km_den']): ?>
                                <br><small><?= e($pb['km_tu'] ? date('d/m/Y', strtotime($pb['km_tu'])) : '...') ?>
                                    → <?= e($pb['km_den'] ? date('d/m/Y', strtotime($pb['km_den'])) : '...') ?></small>
                            <?php endif; ?>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td>
                        <?php if ($la_in): ?>
                            <?= (int) $pb['ton_kho'] ?>
                            <?php if ((int) $pb['ton_kho'] <= (int) $pb['nguong_canh_bao']): ?>
                                <br><small style="color:#b45309">⚠ ≤ ngưỡng <?= (int) $pb['nguong_canh_bao'] ?></small>
                            <?php endif; ?>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?= (int) $pb['da_ban'] ?></td>
                    <td><?= $pb['hien_thi'] ? 'Đang kinh doanh' : 'Ngừng kinh doanh' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="hop">
        <h3>Lịch sử tồn kho gần đây</h3>
        <?php if (!$lich_su_kho): ?>
            <p>Chưa có thay đổi tồn kho.</p>
        <?php else: ?>
            <table>
                <tr><th>Thời gian</th><th>Phiên bản</th><th>Thay đổi</th><th>Lý do</th></tr>
                <?php foreach ($lich_su_kho as $r): ?>
                    <tr>
                        <td><?= e(date('d/m/Y H:i', strtotime($r['ngay_tao']))) ?></td>
                        <td><?= $r['tinh_trang'] === 'moi' ? 'Mới' : 'Cũ' ?></td>
                        <td><?= ((int) $r['so_luong_thay_doi'] > 0 ? '+' : '') . (int) $r['so_luong_thay_doi'] ?></td>
                        <td><?= e($r['ly_do']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <div class="hop">
        <h3>Đánh giá mới nhất</h3>
        <?php if (!$danh_gia): ?>
            <p>Chưa có đánh giá.</p>
        <?php else: ?>
            <?php foreach ($danh_gia as $r): ?>
                <p><b><?= str_repeat('★', (int) $r['so_sao']) . str_repeat('☆', 5 - (int) $r['so_sao']) ?></b>
                    <small><?= e(date('d/m/Y', strtotime($r['ngay_tao']))) ?></small><br>
                    <?= e($r['noi_dung'] ?: '(không có nội dung)') ?>
                    <?php if (!empty($r['phan_hoi_shop'])): ?>
                        <br><small style="color:#2563eb">Shop phản hồi: <?= e($r['phan_hoi_shop']) ?></small>
                    <?php endif; ?>
                </p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>