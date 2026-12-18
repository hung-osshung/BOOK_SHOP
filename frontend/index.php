<?php
require_once __DIR__ . '/../backend/core/app.php';

$banners = q("SELECT * FROM banner WHERE hien_thi = 1 AND bat_dau <= NOW() AND ket_thuc >= NOW() ORDER BY id DESC LIMIT 5")->fetchAll();
$danh_muc = q("SELECT * FROM danh_muc WHERE hien_thi = 1 AND cha_id IS NULL ORDER BY id")->fetchAll();
$sp_moi = q(SQL_SP . ' GROUP BY s.id, s.ten, s.tac_gia, s.diem_tb, s.luot_ban ORDER BY s.id DESC LIMIT 12')->fetchAll();
$sp_ban_chay = q(SQL_SP . ' GROUP BY s.id, s.ten, s.tac_gia, s.diem_tb, s.luot_ban ORDER BY s.luot_ban DESC, s.id DESC LIMIT 12')->fetchAll();
$sp_noi_bat = q(SQL_SP . ' GROUP BY s.id, s.ten, s.tac_gia, s.diem_tb, s.luot_ban ORDER BY s.diem_tb DESC, s.luot_ban DESC LIMIT 8')->fetchAll();

require __DIR__ . '/layout/header.php';
?>

<section class="hero">
    <h1>Sách, giáo trình & tài liệu cho sinh viên</h1>
    <p>Khám phá hàng ngàn đầu sách, giáo trình và tài liệu học tập từ các Shop uy tín. Mua nhanh, giao tận nơi hoặc đọc ngay bản điện tử.</p>
    <form class="hero-search" action="<?= BASE ?>/public/tim_kiem.php" method="get">
        <input type="search" name="tu" placeholder="Tìm theo tên sách, tác giả, ISBN, mã môn..." autocomplete="off">
        <button type="submit">Tìm kiếm</button>
    </form>
</section>

<?php if ($banners): ?>
<section class="banner-slider">
    <?php foreach ($banners as $b): ?>
        <a href="<?= e($b['lien_ket'] ?: '#') ?>" class="banner-item">
            <img src="<?= ROOT ?>/uploads/banner/<?= e($b['hinh_anh']) ?>" alt="<?= e($b['tieu_de']) ?>">
            <span class="banner-title"><?= e($b['tieu_de']) ?></span>
        </a>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php if ($danh_muc): ?>
<section class="categories">
    <div class="section-head"><h2>Danh mục</h2></div>
    <div class="cat-grid">
        <?php
        $icons = ['📚', '📖', '📄', '📝', '🎓', '💡'];
        foreach ($danh_muc as $i => $dm):
        ?>
            <a href="<?= BASE ?>/public/tim_kiem.php?danh_muc=<?= (int)$dm['id'] ?>" class="cat-card">
                <span class="cat-icon"><?= $icons[$i % count($icons)] ?></span>
                <span class="cat-name"><?= e($dm['ten']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<div class="section-head">
    <h2>Sách mới nhất</h2>
    <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=moi_nhat">Xem tất cả →</a>
</div>
<?php danh_sach_sp($sp_moi); ?>

<?php if ($sp_ban_chay): ?>
<div class="section-head" style="margin-top:48px">
    <h2>Bán chạy</h2>
    <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay">Xem tất cả →</a>
</div>
<?php danh_sach_sp($sp_ban_chay); ?>
<?php endif; ?>

<?php if ($sp_noi_bat): ?>
<div class="section-head" style="margin-top:48px">
    <h2>Nổi bật</h2>
    <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=danh_gia">Xem tất cả →</a>
</div>
<?php danh_sach_sp($sp_noi_bat); ?>
<?php endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>