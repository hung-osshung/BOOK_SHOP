<?php
require_once __DIR__ . '/../backend/core/app.php';
$sp = q(SQL_SP . ' GROUP BY s.id, s.ten ORDER BY s.id DESC LIMIT 24')->fetchAll();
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

<div class="section-head">
    <h2>Sách mới nhất</h2>
    <a href="<?= BASE ?>/public/tim_kiem.php">Xem tất cả →</a>
</div>

<?php danh_sach_sp($sp); ?>

<?php require __DIR__ . '/layout/footer.php'; ?>