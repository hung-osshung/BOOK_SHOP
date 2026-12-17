<?php
require __DIR__ . '/../../backend/public/tim_kiem.php';
require __DIR__ . '/../layout/header.php';
?>

<div class="search-page">
    <h1 class="page-title">Tìm kiếm sản phẩm</h1>

    <form class="search-bar" method="get" action="">
        <input type="search" name="tu" value="<?= e($tu) ?>" placeholder="Tên sách, tác giả, ISBN, nhà xuất bản..." autofocus>
        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
    </form>

    <div class="search-layout">
        <aside class="filter-sidebar">
            <form method="get" id="filter-form">
                <input type="hidden" name="tu" value="<?= e($tu) ?>">

                <div class="filter-group">
                    <h3>Danh mục</h3>
                    <select name="danh_muc" onchange="this.form.submit()">
                        <option value="">Tất cả</option>
                        <?php foreach ($ds_danh_muc as $dm): ?>
                            <option value="<?= (int)$dm['id'] ?>" <?= $danh_muc_id === (int)$dm['id'] ? 'selected' : '' ?>>
                                <?= e($dm['ten']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php foreach ([
                    ['truong', 'Trường', $ds_truong, $truong_id, "this.form.nganh.value='';this.form.mon_hoc.value='';"],
                    ['nganh', 'Ngành', $ds_nganh, $nganh_id, "this.form.mon_hoc.value='';"],
                    ['mon_hoc', 'Môn học', $ds_mon, $mon_id, ''],
                ] as [$ten_loc, $nhan, $ds, $chon, $xoa_con]): ?>
                    <div class="filter-group">
                        <h3><?= $nhan ?></h3>
                        <select name="<?= $ten_loc ?>" onchange="<?= $xoa_con ?>this.form.submit()">
                            <option value="">Tất cả</option>
                            <?php foreach ($ds as $o): ?>
                                <option value="<?= (int)$o['id'] ?>" <?= $chon === (int)$o['id'] ? 'selected' : '' ?>><?= e($o['ten']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>

                <div class="filter-group">
                    <h3>Đánh giá</h3>
                    <select name="sao" onchange="this.form.submit()">
                        <option value="">Tất cả</option>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>" <?= $sao_min === $i ? 'selected' : '' ?>>Từ <?= $i ?> sao</option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <h3>Khoảng giá</h3>
                    <div class="price-range">
                        <input type="number" name="gia_min" value="<?= $gia_min !== null ? (int)$gia_min : '' ?>" placeholder="Từ" min="0">
                        <span>–</span>
                        <input type="number" name="gia_max" value="<?= $gia_max !== null ? (int)$gia_max : '' ?>" placeholder="Đến" min="0">
                    </div>
                </div>

                <div class="filter-group">
                    <h3>Định dạng</h3>
                    <label class="radio-label"><input type="radio" name="dinh_dang" value="" <?= $dinh_dang === '' ? 'checked' : '' ?> onchange="this.form.submit()"> Tất cả</label>
                    <label class="radio-label"><input type="radio" name="dinh_dang" value="ban_in" <?= $dinh_dang === 'ban_in' ? 'checked' : '' ?> onchange="this.form.submit()"> Bản in</label>
                    <label class="radio-label"><input type="radio" name="dinh_dang" value="dien_tu" <?= $dinh_dang === 'dien_tu' ? 'checked' : '' ?> onchange="this.form.submit()"> Bản điện tử</label>
                </div>

                <div class="filter-group">
                    <h3>Tình trạng</h3>
                    <label class="radio-label"><input type="radio" name="tinh_trang" value="" <?= $tinh_trang === '' ? 'checked' : '' ?> onchange="this.form.submit()"> Tất cả</label>
                    <label class="radio-label"><input type="radio" name="tinh_trang" value="moi" <?= $tinh_trang === 'moi' ? 'checked' : '' ?> onchange="this.form.submit()"> Mới</label>
                    <label class="radio-label"><input type="radio" name="tinh_trang" value="cu" <?= $tinh_trang === 'cu' ? 'checked' : '' ?> onchange="this.form.submit()"> Cũ</label>
                </div>

                <div class="filter-group">
                    <h3>Sắp xếp</h3>
                    <select name="sap_xep" onchange="this.form.submit()">
                        <option value="moi_nhat" <?= $sap_xep === 'moi_nhat' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="ban_chay" <?= $sap_xep === 'ban_chay' ? 'selected' : '' ?>>Bán chạy</option>
                        <option value="danh_gia" <?= $sap_xep === 'danh_gia' ? 'selected' : '' ?>>Đánh giá cao</option>
                        <option value="gia_tang" <?= $sap_xep === 'gia_tang' ? 'selected' : '' ?>>Giá tăng dần</option>
                        <option value="gia_giam" <?= $sap_xep === 'gia_giam' ? 'selected' : '' ?>>Giá giảm dần</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Áp dụng</button>
                <a href="<?= BASE ?>/public/tim_kiem.php" class="btn btn-outline btn-block" style="margin-top:8px">Xóa bộ lọc</a>
            </form>
        </aside>

        <div class="search-results">
            <?php if ($tu !== '' || $danh_muc_id || $gia_min !== null || $gia_max !== null || $dinh_dang || $tinh_trang || $truong_id || $nganh_id || $mon_id || $sao_min): ?>
                <div class="section-head">
                    <h2><?= $tu !== '' ? 'Kết quả cho “' . e($tu) . '”' : 'Sản phẩm đã lọc' ?></h2>
                    <span class="badge"><?= $tong ?> sản phẩm</span>
                </div>
            <?php else: ?>
                <div class="section-head"><h2>Gợi ý cho bạn</h2></div>
            <?php endif; ?>

            <?php danh_sach_sp($sp, $tu !== '' ? 'Không tìm thấy sản phẩm phù hợp với từ khóa này' : 'Chưa có sản phẩm nào'); ?>
            <?= phan_trang($tong, $trang, $limit, $base_url) ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>