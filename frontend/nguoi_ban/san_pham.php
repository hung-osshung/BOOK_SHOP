<?php
require __DIR__ . '/../../backend/nguoi_ban/san_pham.php';
require __DIR__ . '/../layout/header.php';

$nhan_trang_thai = [
    'cho_duyet' => 'Chờ duyệt',
    'dang_ban' => 'Đang bán',
    'tu_choi' => 'Bị từ chối',
    'an' => 'Đã ẩn',
    'da_xoa' => 'Đã xóa'
];
?>

<style>
.quan-ly-sp {
    max-width: 1200px;
    margin: 25px auto;
    padding: 0 16px;
}
.quan-ly-sp h2 {
    margin-bottom: 18px;
}
.sp-box {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 22px;
}
.sp-box h3 {
    margin: 0 0 16px;
}
.sp-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
.sp-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.sp-field.full {
    grid-column: 1 / -1;
}
.sp-field label {
    font-weight: 600;
}
.sp-field input,
.sp-field select,
.sp-field textarea,
.sp-filter input,
.sp-filter select {
    width: 100%;
    box-sizing: border-box;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
}
.sp-field textarea {
    min-height: 95px;
    resize: vertical;
}
.sp-note {
    color: #6b7280;
    font-size: 13px;
}
.sp-button {
    display: inline-block;
    padding: 9px 13px;
    border: 0;
    border-radius: 7px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    background: #2563eb;
    color: #fff;
}
.sp-button:hover {
    opacity: .88;
}
.sp-button.gray {
    background: #64748b;
}
.sp-button.orange {
    background: #d97706;
}
.sp-button.red {
    background: #dc2626;
}
.sp-button.green {
    background: #15803d;
}
.sp-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
}
.sp-actions form {
    margin: 0;
}
.sp-message {
    padding: 12px 15px;
    margin-bottom: 16px;
    border-radius: 8px;
    background: #ecfdf5;
    color: #166534;
}
.sp-error {
    padding: 12px 15px;
    margin-bottom: 16px;
    border-radius: 8px;
    background: #fef2f2;
    color: #b91c1c;
}
.sp-filter {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 10px;
    margin-bottom: 16px;
}
.sp-table-wrap {
    overflow-x: auto;
}
.sp-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}
.sp-table th,
.sp-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #e5e7eb;
    text-align: left;
    vertical-align: middle;
}
.sp-table th {
    background: #f8fafc;
    white-space: nowrap;
}
.sp-status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 12px;
    background: #f1f5f9;
}
.sp-status.dang_ban {
    background: #dcfce7;
    color: #166534;
}
.sp-status.cho_duyet {
    background: #fef3c7;
    color: #92400e;
}
.sp-status.tu_choi,
.sp-status.da_xoa {
    background: #fee2e2;
    color: #991b1b;
}
.sp-status.an {
    background: #e0e7ff;
    color: #3730a3;
}
.sp-hidden {
    display: none !important;
}
@media (max-width: 700px) {
    .sp-grid {
        grid-template-columns: 1fr;
    }
    .sp-filter {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="quan-ly-sp">

    <h2>Quản lý sản phẩm</h2>

    <?php if ($thong_bao !== ''): ?>
        <div class="sp-message"><?= e($thong_bao) ?></div>
    <?php endif; ?>

    <?php if ($loi !== ''): ?>
        <div class="sp-error"><?= e($loi) ?></div>
    <?php endif; ?>

    <!-- ================= THÊM SẢN PHẨM ================= -->

    <section class="sp-box">
        <h3>Thêm sản phẩm mới</h3>

        <form method="post" enctype="multipart/form-data">
            <?= csrf() ?>
            <input type="hidden" name="hanh_dong" value="tao">

            <div class="sp-grid">

                <div class="sp-field">
                    <label>Loại sản phẩm *</label>
                    <select name="loai_sp" id="loai_sp" required>
                        <option value="ban_in">Sách bản in</option>
                        <option value="dien_tu">Sách điện tử / Tài liệu số</option>
                    </select>
                </div>

                <div class="sp-field">
                    <label>Tên sản phẩm *</label>
                    <input type="text" name="ten" required maxlength="255"
                           value="<?= e(p('ten')) ?>"
                           placeholder="Nhập tên sách hoặc tài liệu">
                </div>

                <div class="sp-field">
                    <label>Tác giả</label>
                    <input type="text" name="tg" value="<?= e(p('tg')) ?>">
                </div>

                <div class="sp-field">
                    <label>Danh mục *</label>
                    <select name="dm" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($dms as $d): ?>
                            <option value="<?= (int)$d['id'] ?>"
                                <?= (string)p('dm') === (string)$d['id'] ? 'selected' : '' ?>>
                                <?= e($d['ten']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sp-field">
                    <label>Nhà xuất bản</label>
                    <input type="text" name="nha_xuat_ban"
                           value="<?= e(p('nha_xuat_ban')) ?>">
                </div>

                <div class="sp-field">
                    <label>Năm xuất bản</label>
                    <input type="number" name="nam_xuat_ban"
                           min="1900" max="2100"
                           value="<?= e(p('nam_xuat_ban')) ?>">
                </div>

                <div class="sp-field">
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="<?= e(p('isbn')) ?>">
                </div>

                <div class="sp-field">
                    <label>Giá bán (VNĐ) *</label>
                    <input type="number" name="gia" min="1" required
                           value="<?= e(p('gia')) ?>">
                </div>

                <!-- Trường dành cho sách bản in -->
                <div id="phan-ban-in" class="sp-grid full">
                    <div class="sp-field">
                        <label>Tình trạng sách *</label>
                        <select name="tinh_trang" id="tinh_trang">
                            <option value="moi">Sách mới</option>
                            <option value="cu">Sách đã qua sử dụng</option>
                        </select>
                    </div>

                    <div class="sp-field">
                        <label>Số lượng tồn kho *</label>
                        <input type="number" name="sl" id="so_luong"
                               min="0" value="1">
                    </div>

                    <div class="sp-field">
                        <label>Cân nặng (gram) *</label>
                        <input type="number" name="can_nang" id="can_nang"
                               min="1" max="50000" value="<?= e(p('can_nang') ?: '300') ?>">
                        <span class="sp-note">Dùng để tính phí vận chuyển.</span>
                    </div>

                    <div class="sp-field">
                        <label>Ngưỡng cảnh báo sắp hết hàng</label>
                        <input type="number" name="nguong" min="0"
                               value="<?= e(p('nguong') !== '' ? p('nguong') : '5') ?>">
                    </div>
                </div>

                <!-- Trường dành cho sách điện tử -->
                <div id="phan-dien-tu" class="sp-grid full sp-hidden">
                    <div class="sp-field full">
                        <label>File tài liệu gốc *</label>
                        <input type="file" name="file_goc" id="file_goc"
                               accept=".pdf,.epub">
                        <span class="sp-note">PDF hoặc EPUB, tối đa 30MB.</span>
                    </div>

                    <div class="sp-field full">
                        <label>Minh chứng bản quyền *</label>
                        <input type="file" name="minh_chung_ban_quyen"
                               id="minh_chung_ban_quyen"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <span class="sp-note">PDF, JPG hoặc PNG, tối đa 10MB.</span>
                    </div>
                </div>

                <div class="sp-field full">
                    <label>Ảnh bìa</label>
                    <input type="file" name="anh" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    <span class="sp-note">JPG hoặc PNG, tối đa 2MB.</span>
                </div>

                <div class="sp-field full">
                    <label>Mô tả sản phẩm</label>
                    <textarea name="mt"
                              placeholder="Nhập nội dung mô tả..."><?= e(p('mt')) ?></textarea>
                </div>

                <div class="sp-field full">
                    <div>
                        <button type="submit" class="sp-button">
                            Thêm sản phẩm
                        </button>
                    </div>
                    <span class="sp-note">
                        Sản phẩm mới sẽ được gửi đến quản trị viên để xét duyệt.
                    </span>
                </div>

            </div>
        </form>
    </section>

    <!-- ================= DANH SÁCH SẢN PHẨM ================= -->

    <section class="sp-box">
        <h3>Danh sách sản phẩm của shop</h3>

        <form method="get" class="sp-filter">
            <input type="text" name="tu_khoa"
                   value="<?= e($tu_khoa) ?>"
                   placeholder="Tìm theo tên sản phẩm...">

            <select name="loai">
                <option value="">Tất cả loại sản phẩm</option>
                <option value="ban_in" <?= $loai === 'ban_in' ? 'selected' : '' ?>>
                    Sách bản in
                </option>
                <option value="dien_tu" <?= $loai === 'dien_tu' ? 'selected' : '' ?>>
                    Sách điện tử
                </option>
            </select>

            <select name="trang_thai">
                <option value="">Tất cả trạng thái</option>
                <?php foreach ($nhan_trang_thai as $key => $label): ?>
                    <option value="<?= e($key) ?>"
                        <?= $trang_thai === $key ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="sp-button">Lọc</button>
        </form>

        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Loại</th>
                        <th>Giá thấp nhất</th>
                        <th>Tồn kho</th>
                        <th>Đã bán</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!$ds): ?>
                        <tr>
                            <td colspan="10" style="text-align:center;padding:25px">
                                Không tìm thấy sản phẩm nào.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($ds as $sp): ?>
                            <?php
                            $cac_loai = $sp['cac_loai'] ?? '';
                            $la_ban_in = str_contains($cac_loai, 'ban_in');
                            $la_dien_tu = str_contains($cac_loai, 'dien_tu');

                            if ($la_ban_in && $la_dien_tu) {
                                $ten_loai = 'Bản in + Điện tử';
                            } elseif ($la_dien_tu) {
                                $ten_loai = 'Điện tử';
                            } elseif ($la_ban_in) {
                                $ten_loai = 'Bản in';
                            } else {
                                $ten_loai = 'Chưa có phiên bản';
                            }

                            $status = $sp['trang_thai'];
                            ?>

                            <tr>
                                <td><?= (int)$sp['id'] ?></td>

                                <td>
                                    <a href="<?= e(BASE) ?>/nguoi_ban/chi_tiet_san_pham.php?id=<?= (int)$sp['id'] ?>"><strong><?= e($sp['ten']) ?></strong></a>
                                </td>

                                <td><?= e($sp['ten_danh_muc'] ?? 'Chưa phân loại') ?></td>

                                <td><?= e($ten_loai) ?></td>

                                <td>
                                    <?= $sp['gia_thap_nhat'] !== null
                                        ? tien($sp['gia_thap_nhat'])
                                        : '—' ?>
                                </td>

                                <td>
                                    <?php if ($la_ban_in): ?>
                                        <?= (int)$sp['ton_kho'] ?>
                                        <?php if ((int)$sp['so_pb_sap_het'] > 0): ?>
                                            <span style="color:#b45309;font-size:12px">⚠ sắp hết</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>

                                <td><?= (int)$sp['da_ban'] ?></td>

                                <td>
                                    <span class="sp-status <?= e($status) ?>">
                                        <?= e($nhan_trang_thai[$status] ?? $status) ?>
                                    </span>
                                    <?php if ($status === 'tu_choi' && !empty($sp['ly_do_tu_choi'])): ?>
                                        <div style="font-size:12px;color:#991b1b;margin-top:4px">
                                            Lý do: <?= e($sp['ly_do_tu_choi']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= e(date('d/m/Y', strtotime($sp['ngay_tao']))) ?>
                                </td>

                                <td>
                                    <div class="sp-actions">

                                        <a class="sp-button gray"
                                           href="<?= e(BASE) ?>/nguoi_ban/chi_tiet_san_pham.php?id=<?= (int)$sp['id'] ?>">
                                            Chi tiết
                                        </a>

                                        <?php if ($status !== 'da_xoa'): ?>
                                            <a class="sp-button gray"
                                               href="<?= e(BASE) ?>/nguoi_ban/sua_san_pham.php?id=<?= (int)$sp['id'] ?>">
                                                Sửa
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($status === 'dang_ban'): ?>
                                            <form method="post"
                                                  onsubmit="return confirm('Bạn có chắc muốn ẩn sản phẩm này?')">
                                                <?= csrf() ?>
                                                <input type="hidden" name="hanh_dong" value="an">
                                                <input type="hidden" name="san_pham_id"
                                                       value="<?= (int)$sp['id'] ?>">
                                                <button class="sp-button orange" type="submit">
                                                    Ẩn
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($status === 'an'): ?>
                                            <form method="post"
                                                  onsubmit="return confirm('Bạn muốn hiển thị lại sản phẩm này?')">
                                                <?= csrf() ?>
                                                <input type="hidden" name="hanh_dong" value="hien">
                                                <input type="hidden" name="san_pham_id"
                                                       value="<?= (int)$sp['id'] ?>">
                                                <button class="sp-button green" type="submit">
                                                    Hiển thị
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($status !== 'da_xoa'): ?>
                                            <form method="post"
                                                  onsubmit="return confirm('Bạn chắc chắn muốn xóa sản phẩm này? Sản phẩm sẽ được chuyển vào mục Đã xóa, không xóa vĩnh viễn dữ liệu.')">
                                                <?= csrf() ?>
                                                <input type="hidden" name="hanh_dong" value="xoa">
                                                <input type="hidden" name="san_pham_id"
                                                       value="<?= (int)$sp['id'] ?>">
                                                <button class="sp-button red" type="submit">
                                                    Xóa
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <form method="post"
                                                  onsubmit="return confirm('Khôi phục sản phẩm này?')">
                                                <?= csrf() ?>
                                                <input type="hidden" name="hanh_dong" value="khoi_phuc">
                                                <input type="hidden" name="san_pham_id"
                                                       value="<?= (int)$sp['id'] ?>">
                                                <button class="sp-button green" type="submit">
                                                    Khôi phục
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(function () {
    const loai = document.getElementById('loai_sp');
    const banIn = document.getElementById('phan-ban-in');
    const dienTu = document.getElementById('phan-dien-tu');

    const tinhTrang = document.getElementById('tinh_trang');
    const soLuong = document.getElementById('so_luong');
    const canNang = document.getElementById('can_nang');
    const fileGoc = document.getElementById('file_goc');
    const minhChung = document.getElementById('minh_chung_ban_quyen');

    function capNhatLoaiSanPham() {
        const laDienTu = loai.value === 'dien_tu';

        banIn.classList.toggle('sp-hidden', laDienTu);
        dienTu.classList.toggle('sp-hidden', !laDienTu);

        tinhTrang.required = !laDienTu;
        soLuong.required = !laDienTu;
        canNang.required = !laDienTu;

        fileGoc.required = laDienTu;
        minhChung.required = laDienTu;
    }

    loai.addEventListener('change', capNhatLoaiSanPham);
    capNhatLoaiSanPham();
})();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>