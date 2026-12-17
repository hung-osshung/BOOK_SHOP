<?php
require_once __DIR__ . '/../../backend/core/app.php';
yeu_cau_vai_tro(['admin']);

$nguoi_dung = (int)q("SELECT COUNT(*) FROM nguoi_dung")->fetchColumn();
$shop = (int)q("SELECT COUNT(*) FROM shop")->fetchColumn();
$sach = (int)q("SELECT COUNT(*) FROM san_pham")->fetchColumn();
$don_hang = (int)q("SELECT COUNT(*) FROM don_hang")->fetchColumn();
$danh_muc = (int)q("SELECT COUNT(*) FROM danh_muc")->fetchColumn();
$danh_gia = (int)q("SELECT COUNT(*) FROM danh_gia")->fetchColumn();

$cho_duyet_shop = (int)q("SELECT COUNT(*) FROM shop WHERE trang_thai = 'cho_duyet'")->fetchColumn();
$cho_duyet_sach = (int)q("SELECT COUNT(*) FROM san_pham WHERE trang_thai = 'cho_duyet'")->fetchColumn();
$bao_cao = (int)q("SELECT COUNT(*) FROM bao_cao WHERE trang_thai = 'cho_xu_ly'")->fetchColumn();

require __DIR__ . '/../layout/header_admin.php';
?>

<style>
.dashboard-title { margin-bottom: 8px; }
.dashboard-subtitle { color: #64748b; margin-bottom: 25px; }
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 16px;
    margin: 20px 0 30px;
}
.dashboard-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
}
.dashboard-card h3 {
    font-size: 15px;
    color: #64748b;
    margin: 0 0 12px;
}
.dashboard-number {
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
}
.dashboard-section { margin: 30px 0; }
.dashboard-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px;
}
.dashboard-link {
    display: block;
    padding: 16px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    background: #fff;
    text-decoration: none;
    color: #1e293b;
}
.dashboard-link:hover {
    border-color: #64748b;
    background: #f8fafc;
}
.dashboard-link strong { display: block; margin-bottom: 5px; }
.dashboard-link span { color: #64748b; font-size: 13px; }
</style>

<h2 class="dashboard-title">Dashboard qu&#7843;n tr&#7883; BOOK SHOP</h2>
<p class="dashboard-subtitle">
    Xin ch&#224;o qu&#7843;n tr&#7883; vi&#234;n! &#272;&#226;y l&#224; t&#7893;ng quan ho&#7841;t &#273;&#7897;ng c&#7911;a h&#7879; th&#7889;ng.
</p>

<h3>T&#7893;ng quan h&#7879; th&#7889;ng</h3>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <h3>Ng&#432;&#7901;i d&#249;ng</h3>
        <div class="dashboard-number"><?= $nguoi_dung ?></div>
    </div>
    <div class="dashboard-card">
        <h3>Shop</h3>
        <div class="dashboard-number"><?= $shop ?></div>
    </div>
    <div class="dashboard-card">
        <h3>S&#7843;n ph&#7849;m</h3>
        <div class="dashboard-number"><?= $sach ?></div>
    </div>
    <div class="dashboard-card">
        <h3>&#272;&#417;n h&#224;ng</h3>
        <div class="dashboard-number"><?= $don_hang ?></div>
    </div>
    <div class="dashboard-card">
        <h3>Danh m&#7909;c</h3>
        <div class="dashboard-number"><?= $danh_muc ?></div>
    </div>
    <div class="dashboard-card">
        <h3>&#272;&#225;nh gi&#225;</h3>
        <div class="dashboard-number"><?= $danh_gia ?></div>
    </div>
</div>

<h3>&#272;ang ch&#7901; x&#7917; l&#253;</h3>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <h3>Shop ch&#7901; duy&#7879;t</h3>
        <div class="dashboard-number"><?= $cho_duyet_shop ?></div>
        <a href="<?= BASE ?>/admin/shop.php">Xem chi ti&#7871;t</a>
    </div>
    <div class="dashboard-card">
        <h3>S&#7843;n ph&#7849;m ch&#7901; duy&#7879;t</h3>
        <div class="dashboard-number"><?= $cho_duyet_sach ?></div>
        <a href="<?= BASE ?>/admin/duyet_san_pham.php">Xem chi ti&#7871;t</a>
    </div>
    <div class="dashboard-card">
        <h3>B&#225;o c&#225;o ch&#7901; x&#7917; l&#253;</h3>
        <div class="dashboard-number"><?= $bao_cao ?></div>
        <a href="<?= BASE ?>/admin/bao_cao.php">Xem chi ti&#7871;t</a>
    </div>
</div>

<div class="dashboard-section">
    <h3>Qu&#7843;n l&#253; h&#7879; th&#7889;ng</h3>

    <div class="dashboard-links">
        <a class="dashboard-link" href="<?= BASE ?>/admin/nguoi_dung.php">
            <strong>Qu&#7843;n l&#253; ng&#432;&#7901;i d&#249;ng</strong>
            <span>Xem v&#224; qu&#7843;n l&#253; t&#224;i kho&#7843;n.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/shop.php">
            <strong>Qu&#7843;n l&#253; Shop</strong>
            <span>Qu&#7843;n l&#253; v&#224; ki&#7875;m tra ho&#7841;t &#273;&#7897;ng Shop.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/duyet_san_pham.php">
            <strong>Duy&#7879;t s&#7843;n ph&#7849;m</strong>
            <span>Ki&#7875;m tra v&#224; ph&#234; duy&#7879;t s&#7843;n ph&#7849;m.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/san_pham.php">
            <strong>Qu&#7843;n l&#253; s&#7843;n ph&#7849;m</strong>
            <span>Tra c&#7913;u v&#224; qu&#7843;n l&#253; s&#225;ch tr&#234;n h&#7879; th&#7889;ng.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/danh_muc.php">
            <strong>Qu&#7843;n l&#253; danh m&#7909;c</strong>
            <span>Qu&#7843;n l&#253; danh m&#7909;c s&#225;ch.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/banner.php">
            <strong>Qu&#7843;n l&#253; banner</strong>
            <span>Qu&#7843;n l&#253; banner trang ch&#7911;.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/bao_cao.php">
            <strong>Qu&#7843;n l&#253; b&#225;o c&#225;o</strong>
            <span>Ti&#7871;p nh&#7853;n v&#224; x&#7917; l&#253; b&#225;o c&#225;o.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/khieu_nai.php">
            <strong>Qu&#7843;n l&#253; khi&#7871;u n&#7841;i</strong>
            <span>Xem v&#224; x&#7917; l&#253; khi&#7871;u n&#7841;i, tr&#7843; h&#224;ng.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/danh_gia.php">
            <strong>Qu&#7843;n l&#253; &#273;&#225;nh gi&#225;</strong>
            <span>Ki&#7875;m so&#225;t &#273;&#225;nh gi&#225; s&#7843;n ph&#7849;m.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/tai_chinh.php">
            <strong>Qu&#7843;n l&#253; t&#224;i ch&#237;nh</strong>
            <span>Qu&#7843;n l&#253; v&#237; v&#224; y&#234;u c&#7847;u r&#250;t ti&#7873;n.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/thong_ke.php">
            <strong>Th&#7889;ng k&#234;</strong>
            <span>Xem s&#7889; li&#7879;u ho&#7841;t &#273;&#7897;ng h&#7879; th&#7889;ng.</span>
        </a>

        <a class="dashboard-link" href="<?= BASE ?>/admin/cau_hinh.php">
            <strong>C&#7845;u h&#236;nh h&#7879; th&#7889;ng</strong>
            <span>&#272;i&#7873;u ch&#7881;nh c&#225;c th&#244;ng s&#7889; v&#7853;n h&#224;nh.</span>
        </a>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer_admin.php'; ?>
