
<?php
require __DIR__ . '/../../backend/nguoi_ban/sua_san_pham.php';
require __DIR__ . '/../layout/header.php';
?>

<style>
.sua-sp{max-width:1000px;margin:25px auto;padding:20px}
.sua-sp .nhom{background:#fff;border:1px solid #e2dacb;border-radius:12px;padding:20px;margin:18px 0}
.sua-sp label{display:block;font-weight:600;margin:12px 0 6px}
.sua-sp input,.sua-sp select,.sua-sp textarea{width:100%;padding:10px;border:1px solid #cfc4b0;border-radius:7px}
.sua-sp .luoi{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
.sua-sp .nut{padding:11px 18px;border:0;border-radius:7px;background:#0f766e;color:white;cursor:pointer}
.sua-sp .nut-phu{background:#57534e}
.sua-sp .thong-bao{padding:12px;background:#dcfce7;color:#166534;border-radius:8px}
.sua-sp .loi{padding:12px;background:#fee2e2;color:#991b1b;border-radius:8px}
.sua-sp .phien-ban{border:1px solid #e2dacb;border-radius:10px;padding:16px;margin:15px 0}
.sua-sp .file-cu{font-size:13px;color:#57534e;overflow-wrap:anywhere}
@media(max-width:650px){.sua-sp .luoi{grid-template-columns:1fr}}
</style>

<div class="sua-sp">
    <h2>Chỉnh sửa sản phẩm</h2>

    <?php if ($thong_bao !== ''): ?>
        <p class="thong-bao"><?= e($thong_bao) ?></p>
    <?php endif; ?>

    <?php if ($loi !== ''): ?>
        <p class="loi"><?= e($loi) ?></p>
    <?php endif; ?>

    <?php
    $nhan_tt = [
        'cho_duyet' => 'Chờ duyệt', 'dang_ban' => 'Đang bán', 'tu_choi' => 'Bị từ chối',
        'an' => 'Đã ẩn', 'da_xoa' => 'Đã xóa'
    ];
    ?>
    <p>Trạng thái: <strong><?= e($nhan_tt[$sp['trang_thai']] ?? $sp['trang_thai']) ?></strong></p>
    <?php if ($sp['trang_thai'] === 'tu_choi' && !empty($sp['ly_do_tu_choi'])): ?>
        <p class="loi">Lý do bị từ chối: <?= e($sp['ly_do_tu_choi']) ?>. Hãy chỉnh sửa rồi lưu để gửi duyệt lại.</p>
    <?php endif; ?>
    <p class="file-cu">Đổi tên, mô tả, ISBN hoặc file/minh chứng bản quyền sẽ đưa sản phẩm về trạng thái chờ duyệt. Đổi giá, tồn kho không cần duyệt lại.</p>

    <form method="post" enctype="multipart/form-data">
        <?= csrf() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">

        <section class="nhom">
            <h3>Thông tin chung</h3>

            <label>Tên sản phẩm *</label>
            <input name="ten" required maxlength="255" value="<?= e($sp['ten']) ?>">

            <div class="luoi">
                <div>
                    <label>Tác giả</label>
                    <input name="tac_gia" value="<?= e($sp['tac_gia']) ?>">
                </div>
                <div>
                    <label>Nhà xuất bản</label>
                    <input name="nha_xuat_ban" value="<?= e($sp['nha_xuat_ban']) ?>">
                </div>
                <div>
                    <label>Năm xuất bản</label>
                    <input type="number" name="nam_xuat_ban" min="1000" max="2100"
                           value="<?= e($sp['nam_xuat_ban']) ?>">
                </div>
                <div>
                    <label>ISBN</label>
                    <input name="isbn" maxlength="20" value="<?= e($sp['isbn']) ?>">
                </div>
            </div>

            <label>Danh mục *</label>
            <select name="danh_muc_id" required>
                <?php foreach ($dms as $dm): ?>
                    <option value="<?= (int)$dm['id'] ?>"
                        <?= (int)$sp['danh_muc_id'] === (int)$dm['id'] ? 'selected' : '' ?>>
                        <?= e($dm['ten']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Ảnh bìa (không bắt buộc, JPG/PNG tối đa 2MB)</label>
            <?php if (!empty($anh_hien_tai)): ?>
                <p class="file-cu">Ảnh hiện tại: <?= e(basename($anh_hien_tai)) ?></p>
            <?php endif; ?>
            <input type="file" name="anh" accept=".jpg,.jpeg,.png,image/jpeg,image/png">

            <label>Mô tả</label>
            <textarea name="mo_ta" rows="5"><?= e($sp['mo_ta']) ?></textarea>
        </section>

        <section class="nhom">
            <h3>Quản lý phiên bản</h3>
            <p>Đánh dấu hiển thị để tiếp tục kinh doanh phiên bản. Bỏ đánh dấu để ngừng kinh doanh phiên bản đó.</p>

            <?php foreach ($phien_ban as $pv): ?>
                <div class="phien-ban">
                    <h4>
                        <?= $pv['dinh_dang'] === 'ban_in' ? 'Sách in' : 'Tài liệu điện tử' ?>
                        <?php if ($pv['dinh_dang'] === 'ban_in'): ?>
                            — <?= $pv['tinh_trang'] === 'moi' ? 'Sách mới' : 'Sách cũ' ?>
                        <?php endif; ?>
                    </h4>

                    <input type="hidden" name="phien_ban_ids[]" value="<?= (int)$pv['id'] ?>">

                    <label>Giá bán (đ)</label>
                    <input type="number" min="1" required
                           name="gia[<?= (int)$pv['id'] ?>]"
                           value="<?= (int)$pv['gia'] ?>">

                    <?php if ($pv['dinh_dang'] === 'ban_in'): ?>
                        <label>Tình trạng</label>
                        <select name="tinh_trang[<?= (int)$pv['id'] ?>]">
                            <option value="moi" <?= $pv['tinh_trang'] === 'moi' ? 'selected' : '' ?>>Mới</option>
                            <option value="cu" <?= $pv['tinh_trang'] === 'cu' ? 'selected' : '' ?>>Đã qua sử dụng</option>
                        </select>

                        <label>Số lượng tồn kho</label>
                        <input type="number" min="0"
                               name="ton_kho[<?= (int)$pv['id'] ?>]"
                               value="<?= (int)$pv['ton_kho'] ?>">

                        <label>Ngưỡng cảnh báo sắp hết hàng</label>
                        <input type="number" min="0"
                               name="nguong[<?= (int)$pv['id'] ?>]"
                               value="<?= (int)$pv['nguong_canh_bao'] ?>">

                        <label>Cân nặng (gram)</label>
                        <input type="number" min="1" max="50000" required
                               name="can_nang[<?= (int)$pv['id'] ?>]"
                               value="<?= (int)($pv['can_nang_gram'] ?: 300) ?>">
                    <?php else: ?>
                        <p class="file-cu">File hiện tại: <?= e(basename($pv['file_goc'] ?? 'Chưa có')) ?></p>
                        <label>Thay file PDF/EPUB (không bắt buộc)</label>
                        <input type="file" name="file_goc[<?= (int)$pv['id'] ?>]"
                               accept=".pdf,.epub">

                        <p class="file-cu">Minh chứng: <?= e(basename($pv['minh_chung_ban_quyen'] ?? 'Chưa có')) ?></p>
                        <label>Thay minh chứng bản quyền (không bắt buộc)</label>
                        <input type="file" name="minh_chung[<?= (int)$pv['id'] ?>]"
                               accept=".pdf,.jpg,.jpeg,.png">
                    <?php endif; ?>

                    <label>
                        <input type="checkbox"
                               name="hien_thi[<?= (int)$pv['id'] ?>]"
                               value="1"
                               <?= (int)$pv['hien_thi'] === 1 ? 'checked' : '' ?>
                               style="width:auto">
                        Đang kinh doanh phiên bản này
                    </label>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="nhom">
            <h3>Thêm phiên bản mới</h3>

            <label>Loại phiên bản</label>
            <select name="them_dinh_dang" id="them_dinh_dang">
                <option value="">Không thêm phiên bản</option>
                <option value="ban_in">Sách in</option>
                <option value="dien_tu">Tài liệu điện tử</option>
            </select>

            <div id="them_ban_in" style="display:none">
                <label>Tình trạng sách</label>
                <select name="them_tinh_trang">
                    <option value="moi">Sách mới</option>
                    <option value="cu">Sách cũ</option>
                </select>

                <label>Tồn kho</label>
                <input type="number" name="them_ton_kho" min="0" value="0">

                <label>Ngưỡng cảnh báo sắp hết hàng</label>
                <input type="number" name="them_nguong" min="0" value="5">

                <label>Cân nặng (gram) *</label>
                <input type="number" name="them_can_nang" min="1" max="50000" value="300">
            </div>

            <label>Giá phiên bản mới (đ)</label>
            <input type="number" name="them_gia" min="1" value="">

            <div id="them_dien_tu" style="display:none">
                <label>File tài liệu PDF/EPUB *</label>
                <input type="file" name="them_file_goc" accept=".pdf,.epub">

                <label>Minh chứng bản quyền *</label>
                <input type="file" name="them_minh_chung" accept=".pdf,.jpg,.jpeg,.png">
            </div>
        </section>

        <button class="nut" type="submit">Lưu thay đổi</button>
        <a class="nut nut-phu" href="san_pham.php" style="text-decoration:none">Quay lại</a>
    </form>
</div>

<script>
const loaiMoi = document.getElementById('them_dinh_dang');
const banIn = document.getElementById('them_ban_in');
const dienTu = document.getElementById('them_dien_tu');

function capNhatLoaiMoi() {
    banIn.style.display = loaiMoi.value === 'ban_in' ? 'block' : 'none';
    dienTu.style.display = loaiMoi.value === 'dien_tu' ? 'block' : 'none';
}
loaiMoi.addEventListener('change', capNhatLoaiMoi);
capNhatLoaiMoi();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
