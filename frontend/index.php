<?php
require_once __DIR__ . '/../backend/core/app.php';

$banners = q("SELECT * FROM banner WHERE hien_thi = 1 AND bat_dau <= NOW() AND ket_thuc >= NOW() ORDER BY id DESC LIMIT 5")->fetchAll();
$danh_muc = q("SELECT * FROM danh_muc WHERE hien_thi = 1 AND cha_id IS NULL ORDER BY id")->fetchAll();
$sp_moi = q(SQL_SP . ' GROUP BY s.id, s.ten, s.tac_gia, s.diem_tb, s.luot_ban ORDER BY s.id DESC LIMIT 12')->fetchAll();
$sp_ban_chay = q(SQL_SP . ' GROUP BY s.id, s.ten, s.tac_gia, s.diem_tb, s.luot_ban ORDER BY s.luot_ban DESC, s.id DESC LIMIT 12')->fetchAll();
$sp_noi_bat = q(SQL_SP . ' GROUP BY s.id, s.ten, s.tac_gia, s.diem_tb, s.luot_ban ORDER BY s.diem_tb DESC, s.luot_ban DESC LIMIT 12')->fetchAll();

$sp_tam_diem = $sp_noi_bat[0] ?? ($sp_ban_chay[0] ?? ($sp_moi[0] ?? null));

require __DIR__ . '/layout/header.php';
?>

<!-- ========== 1. COMPACT EDITORIAL SPLIT HERO ========== -->
<section class="hero">
    <div class="hero-grid">
        <div class="hero-inner">
            <span class="hero-badge">Hiệu sách &amp; Giáo trình sinh viên</span>
            <h1>Góc sách ấm áp cho những trang <em>tri thức bền lâu</em></h1>
            <p>Khám phá sách, giáo trình và tài liệu học tập tuyển chọn. Lướt kệ ngang gọn gàng, mua bản in hoặc mở đọc ngay bản điện tử.</p>

            <form class="hero-search" action="<?= BASE ?>/public/tim_kiem.php" method="get">
                <input type="search" name="tu" placeholder="Tìm tên sách, tác giả, ISBN, mã môn..." autocomplete="off">
                <button type="submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    Tìm sách
                </button>
            </form>

            <div class="hero-quick-links">
                <span>Nhanh:</span>
                <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay">Bán chạy</a>
                <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=moi_nhat">Mới lên kệ</a>
                <a href="<?= BASE ?>/public/tim_kiem.php?dinh_dang=dien_tu">Tài liệu số</a>
                <a href="<?= BASE ?>/public/tim_kiem.php?tinh_trang=cu">Sách cũ</a>
            </div>
        </div>

        <?php if ($sp_tam_diem): ?>
            <a class="hero-showcase hero-showcase-link" href="<?= BASE ?>/public/san_pham.php?id=<?= (int)$sp_tam_diem['id'] ?>" aria-label="Xem sách tâm điểm <?= e($sp_tam_diem['ten']) ?>">
                <div class="hero-showcase-label">
                    <span>Kệ sách đề cử</span>
                    <em>Tâm điểm →</em>
                </div>
                <div class="hero-book-pick">
                    <div class="hero-book-cover">
                        <img src="<?= e(anh_bia_url($sp_tam_diem['anh'] ?? '', $sp_tam_diem['ten'], $sp_tam_diem['id'])) ?>"
                             alt="<?= e($sp_tam_diem['ten']) ?>">
                    </div>
                    <div class="hero-book-info">
                        <h3><?= e($sp_tam_diem['ten']) ?></h3>
                        <div class="hero-book-author"><?= e($sp_tam_diem['tac_gia'] ?: 'Tác giả đang cập nhật') ?></div>
                        <div class="hero-book-price"><?= tien($sp_tam_diem['gia']) ?></div>
                        <span class="hero-book-cta">Xem chi tiết →</span>
                    </div>
                </div>
            </a>
        <?php else: ?>
            <a class="hero-showcase hero-showcase-link" href="<?= BASE ?>/public/tim_kiem.php">
                <div class="hero-quote-fallback">
                    <blockquote>“Một cuốn sách hay là người bạn đồng hành qua nhiều mùa thi.”</blockquote>
                    <cite>Khám phá kho sách →</cite>
                </div>
            </a>
        <?php endif; ?>
    </div>
</section>

<!-- ========== 2. CLICKABLE TRUST STRIP (Mọi ô đều nhấn được) ========== -->
<section class="trust-strip" aria-label="Lối tắt hiệu sách">
    <a class="trust-item" href="<?= BASE ?>/public/tim_kiem.php">
        <span class="trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </span>
        <div>
            <strong>Sách &amp; giáo trình</strong>
            <span>Xem toàn bộ kho sách →</span>
        </div>
    </a>
    <a class="trust-item" href="<?= BASE ?>/public/tim_kiem.php?sap_xep=danh_gia">
        <span class="trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        </span>
        <div>
            <strong>Đọc thử &amp; đánh giá</strong>
            <span>Đầu sách được chấm cao →</span>
        </div>
    </a>
    <a class="trust-item" href="<?= BASE ?>/public/tim_kiem.php?dinh_dang=dien_tu">
        <span class="trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
        </span>
        <div>
            <strong>Bản điện tử tiện lợi</strong>
            <span>Lưu thư viện cá nhân →</span>
        </div>
    </a>
    <a class="trust-item" href="<?= BASE ?>/public/tim_kiem.php?tinh_trang=cu">
        <span class="trust-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
        </span>
        <div>
            <strong>Sách cũ tiết kiệm</strong>
            <span>Giá tốt cho sinh viên →</span>
        </div>
    </a>
</section>

<!-- ========== 3. THANH DANH MỤC NẰM NGANG GỌN GÀNG ========== -->
<?php if ($danh_muc): ?>
<section class="cat-strip-wrap" aria-label="Chủ đề sách">
    <div class="cat-strip-label">Khám phá nhanh:</div>
    <div class="cat-strip">
        <a href="<?= BASE ?>/public/tim_kiem.php" class="cat-pill active">Tất cả</a>
        <?php foreach ($danh_muc as $dm): ?>
            <a href="<?= BASE ?>/public/tim_kiem.php?danh_muc=<?= (int)$dm['id'] ?>" class="cat-pill">
                <?= e($dm['ten']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ========== 4. BANNER GỌN ========== -->
<?php if ($banners): ?>
<section class="banner-slider">
    <?php foreach ($banners as $b): ?>
        <a href="<?= e($b['lien_ket'] ?: BASE . '/public/tim_kiem.php') ?>" class="banner-item">
            <img src="<?= ROOT ?>/uploads/banner/<?= e($b['hinh_anh']) ?>" alt="<?= e($b['tieu_de']) ?>" loading="lazy">
            <span class="banner-title"><?= e($b['tieu_de']) ?></span>
        </a>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<!-- ========== 5. KỆ SÁCH NỔI BẬT (LƯỚT NGANG BẰNG CHUỘT) ========== -->
<?php if ($sp_noi_bat): ?>
<section class="spotlight-band">
    <div class="section-head">
        <div>
            <span class="section-kicker">Tuyển chọn</span>
            <h2>Đầu sách nổi bật</h2>
        </div>
        <div class="section-head-right">
            <span class="shelf-hint">Lướt ngang bằng chuột</span>
            <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=danh_gia">Xem tất cả →</a>
        </div>
    </div>
    <div class="shelf-wrap">
        <button class="shelf-arrow shelf-arrow-prev" type="button" aria-label="Xem sách trước">‹</button>
        <?php danh_sach_sp($sp_noi_bat); ?>
        <button class="shelf-arrow shelf-arrow-next" type="button" aria-label="Xem sách tiếp">›</button>
    </div>
</section>
<?php endif; ?>

<!-- ========== 6. KỆ SÁCH MỚI LÊN KỆ (LƯỚT NGANG BẰNG CHUỘT) ========== -->
<section class="product-section shelf-box">
    <div class="section-head">
        <div>
            <span class="section-kicker">Vừa nhập kho</span>
            <h2>Sách mới lên kệ</h2>
        </div>
        <div class="section-head-right">
            <span class="shelf-hint">Lướt ngang bằng chuột</span>
            <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=moi_nhat">Xem tất cả →</a>
        </div>
    </div>
    <div class="shelf-wrap">
        <button class="shelf-arrow shelf-arrow-prev" type="button" aria-label="Xem sách trước">‹</button>
        <?php danh_sach_sp($sp_moi); ?>
        <button class="shelf-arrow shelf-arrow-next" type="button" aria-label="Xem sách tiếp">›</button>
    </div>
</section>

<!-- ========== 7. KỆ SÁCH BÁN CHẠY (LƯỚT NGANG BẰNG CHUỘT) ========== -->
<?php if ($sp_ban_chay): ?>
<section class="product-section shelf-box">
    <div class="section-head">
        <div>
            <span class="section-kicker">Được yêu thích nhất</span>
            <h2>Tác phẩm bán chạy</h2>
        </div>
        <div class="section-head-right">
            <span class="shelf-hint">Lướt ngang bằng chuột</span>
            <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay">Xem tất cả →</a>
        </div>
    </div>
    <div class="shelf-wrap">
        <button class="shelf-arrow shelf-arrow-prev" type="button" aria-label="Xem sách trước">‹</button>
        <?php danh_sach_sp($sp_ban_chay); ?>
        <button class="shelf-arrow shelf-arrow-next" type="button" aria-label="Xem sách tiếp">›</button>
    </div>
</section>
<?php endif; ?>

<!-- ========== 8. QUOTE & CTA BAND ========== -->
<section class="quote-band">
    <div class="quote-band-text">
        <blockquote>“Người đọc sống ngàn cuộc đời trước khi nhắm mắt. Kẻ không đọc chỉ sống một cuộc đời duy nhất.”</blockquote>
        <cite>Góc đọc sách &middot; BOOK SHOP</cite>
    </div>
    <div class="quote-band-actions">
        <a class="btn btn-parchment" href="<?= BASE ?>/public/tim_kiem.php">Khám phá kho sách</a>
        <a class="btn btn-outline-light" href="<?= BASE ?>/nguoi_mua/dang_ky_shop.php">Mở Shop bán sách</a>
    </div>
</section>

<?php require __DIR__ . '/layout/footer.php'; ?>