<?php
require __DIR__ . '/../../backend/public/tim_kiem.php';
require __DIR__ . '/../layout/header.php';

// Helper giữ tham số lọc hiện tại khi nhấn chip danh mục/định dạng/tình trạng
function tk_url(array $override = []): string {
    $params = [
        'tu'         => g('tu'),
        'danh_muc'   => g('danh_muc'),
        'truong'     => g('truong'),
        'nganh'      => g('nganh'),
        'mon_hoc'    => g('mon_hoc'),
        'sao'        => g('sao'),
        'gia_min'    => g('gia_min'),
        'gia_max'    => g('gia_max'),
        'dinh_dang'  => g('dinh_dang'),
        'tinh_trang' => g('tinh_trang'),
        'sap_xep'    => g('sap_xep'),
    ];
    foreach ($override as $k => $v) {
        $params[$k] = $v;
    }
    $clean = [];
    foreach ($params as $k => $v) {
        if ($v !== '' && $v !== null) $clean[$k] = $v;
    }
    return BASE . '/public/tim_kiem.php' . ($clean ? '?' . http_build_query($clean) : '');
}
?>

<div class="search-page">
    <div class="explore-head">
        <div>
            <span class="section-kicker">Kho sách &amp; Danh mục</span>
            <h1 class="page-title" style="margin:0">Khám phá sách</h1>
        </div>

        <form class="search-bar" method="get" action="">
            <?php if ($danh_muc_id): ?><input type="hidden" name="danh_muc" value="<?= (int)$danh_muc_id ?>"><?php endif; ?>
            <?php if ($sap_xep): ?><input type="hidden" name="sap_xep" value="<?= e($sap_xep) ?>"><?php endif; ?>
            <?php if ($dinh_dang): ?><input type="hidden" name="dinh_dang" value="<?= e($dinh_dang) ?>"><?php endif; ?>
            <?php if ($tinh_trang): ?><input type="hidden" name="tinh_trang" value="<?= e($tinh_trang) ?>"><?php endif; ?>
            <input type="search" name="tu" value="<?= e($tu) ?>" placeholder="Tìm tên sách, tác giả, ISBN, NXB...">
            <button type="submit" class="btn btn-primary">Tìm</button>
        </form>
    </div>

    <!-- ========== THANH LỌC NẰM NGANG (DANH MỤC + LỌC NHANH) ========== -->
    <section class="filter-topbar" aria-label="Bộ lọc nhanh nằm ngang">
        <div class="filter-cats">
            <a class="cat-pill <?= !$danh_muc_id ? 'active' : '' ?>" href="<?= e(tk_url(['danh_muc' => ''])) ?>">Tất cả</a>
            <?php foreach ($ds_danh_muc as $dm): ?>
                <a class="cat-pill <?= $danh_muc_id === (int)$dm['id'] ? 'active' : '' ?>"
                   href="<?= e(tk_url(['danh_muc' => (int)$dm['id']])) ?>">
                    <?= e($dm['ten']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="get" class="filter-quick-row">
            <input type="hidden" name="tu" value="<?= e($tu) ?>">
            <input type="hidden" name="danh_muc" value="<?= $danh_muc_id ? (int)$danh_muc_id : '' ?>">
            <input type="hidden" name="truong" value="<?= $truong_id ? (int)$truong_id : '' ?>">
            <input type="hidden" name="nganh" value="<?= $nganh_id ? (int)$nganh_id : '' ?>">
            <input type="hidden" name="mon_hoc" value="<?= $mon_id ? (int)$mon_id : '' ?>">
            <input type="hidden" name="sao" value="<?= $sao_min ? (int)$sao_min : '' ?>">
            <input type="hidden" name="gia_min" value="<?= $gia_min !== null ? (int)$gia_min : '' ?>">
            <input type="hidden" name="gia_max" value="<?= $gia_max !== null ? (int)$gia_max : '' ?>">

            <div class="quick-seg">
                <span>Định dạng:</span>
                <a class="seg-btn <?= $dinh_dang === '' ? 'active' : '' ?>" href="<?= e(tk_url(['dinh_dang' => ''])) ?>">Tất cả</a>
                <a class="seg-btn <?= $dinh_dang === 'ban_in' ? 'active' : '' ?>" href="<?= e(tk_url(['dinh_dang' => 'ban_in'])) ?>">Bản in</a>
                <a class="seg-btn <?= $dinh_dang === 'dien_tu' ? 'active' : '' ?>" href="<?= e(tk_url(['dinh_dang' => 'dien_tu'])) ?>">Điện tử</a>
            </div>

            <div class="quick-seg">
                <span>Tình trạng:</span>
                <a class="seg-btn <?= $tinh_trang === '' ? 'active' : '' ?>" href="<?= e(tk_url(['tinh_trang' => ''])) ?>">Tất cả</a>
                <a class="seg-btn <?= $tinh_trang === 'moi' ? 'active' : '' ?>" href="<?= e(tk_url(['tinh_trang' => 'moi'])) ?>">Mới</a>
                <a class="seg-btn <?= $tinh_trang === 'cu' ? 'active' : '' ?>" href="<?= e(tk_url(['tinh_trang' => 'cu'])) ?>">Cũ</a>
            </div>

            <div class="quick-sort">
                <label for="top-sort">Sắp xếp:</label>
                <select id="top-sort" name="sap_xep" onchange="this.form.submit()">
                    <option value="moi_nhat" <?= $sap_xep === 'moi_nhat' ? 'selected' : '' ?>>Mới nhất</option>
                    <option value="ban_chay" <?= $sap_xep === 'ban_chay' ? 'selected' : '' ?>>Bán chạy</option>
                    <option value="danh_gia" <?= $sap_xep === 'danh_gia' ? 'selected' : '' ?>>Đánh giá cao</option>
                    <option value="gia_tang" <?= $sap_xep === 'gia_tang' ? 'selected' : '' ?>>Giá tăng dần</option>
                    <option value="gia_giam" <?= $sap_xep === 'gia_giam' ? 'selected' : '' ?>>Giá giảm dần</option>
                </select>
            </div>

            <a href="<?= BASE ?>/public/tim_kiem.php" class="quick-reset">Xóa lọc</a>
        </form>
    </section>

    <!-- ========== THANH LỌC NẰM DỌC NGẮN + LƯỚI KẾT QUẢ ========== -->
    <div class="search-layout">
        <aside class="filter-sidebar">
            <form method="get" id="filter-form">
                <input type="hidden" name="tu" value="<?= e($tu) ?>">
                <input type="hidden" name="danh_muc" value="<?= $danh_muc_id ? (int)$danh_muc_id : '' ?>">
                <input type="hidden" name="dinh_dang" value="<?= e($dinh_dang) ?>">
                <input type="hidden" name="tinh_trang" value="<?= e($tinh_trang) ?>">
                <input type="hidden" name="sap_xep" value="<?= e($sap_xep) ?>">

                <div class="filter-sidebar-title">Lọc chuyên sâu</div>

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
                    <h3>Khoảng giá (₫)</h3>
                    <div class="price-range">
                        <input type="number" name="gia_min" value="<?= $gia_min !== null ? (int)$gia_min : '' ?>" placeholder="Từ" min="0">
                        <span>–</span>
                        <input type="number" name="gia_max" value="<?= $gia_max !== null ? (int)$gia_max : '' ?>" placeholder="Đến" min="0">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-sm">Áp dụng giá</button>
            </form>
        </aside>

        <div class="search-results">
            <div class="results-bar">
                <h2><?= $tu !== '' ? 'Kết quả cho “' . e($tu) . '”' : ($danh_muc_id ? 'Sách theo chủ đề' : 'Tất cả sách & tài liệu') ?></h2>
                <span class="badge"><?= (int)$tong ?> đầu sách</span>
            </div>

            <?php danh_sach_sp($sp, $tu !== '' ? 'Không tìm thấy sản phẩm phù hợp với từ khóa này' : 'Chưa có sản phẩm nào'); ?>
            <?= phan_trang($tong, $trang, $limit, $base_url) ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>