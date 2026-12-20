<?php
$me = nguoi_dung();

$headerPageTitle = $pageTitle ?? 'BOOK SHOP — Hiệu sách, giáo trình & tài liệu';

/* ---- Danh mục (dùng cho mobile drawer & menu khám phá) ---- */
$menuDanhMuc = [];
try {
    $menuDanhMuc = q("SELECT id, ten FROM danh_muc WHERE hien_thi = 1 ORDER BY ten ASC")->fetchAll();
} catch (Throwable $e) {
    $menuDanhMuc = [];
}

/* ---- Badge counters ---- */
$cartCount = 0;
$notifCount = 0;
if ($me) {
    try {
        $cartCount  = (int)q('SELECT COALESCE(SUM(so_luong),0) FROM gio_hang WHERE nguoi_dung_id = ?', [$me['id']])->fetchColumn();
        $notifCount = (int)q('SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id = ? AND da_doc = 0', [$me['id']])->fetchColumn();
    } catch (Throwable $e) {}
}

/* ---- Active state ---- */
$curDir    = basename(dirname($_SERVER['PHP_SELF'] ?? ''));
$curPage   = basename($_SERVER['PHP_SELF'] ?? '');
$isHome    = $curDir !== 'nguoi_ban' && $curDir !== 'nguoi_mua' && $curDir !== 'tai_khoan' && $curPage === 'index.php';
$isSearch  = $curPage === 'tim_kiem.php';
$isDonHang = $curDir === 'nguoi_mua' && in_array($curPage, ['don_hang.php', 'chi_tiet_don_hang.php'], true);
$isYeuThich = $curDir === 'nguoi_mua' && $curPage === 'yeu_thich.php';
$isChat    = $curDir === 'nguoi_mua' && $curPage === 'chat.php';
$isHoTro   = $curDir === 'tai_khoan' && in_array($curPage, ['ho_tro.php', 'ho_tro_chi_tiet.php'], true);
$isShopArea = $curDir === 'nguoi_ban';

$searchVal = g('tu');
$firstChar = $me ? strtoupper(mb_substr($me['ho_ten'] ?? 'U', 0, 1)) : '';
$loginUrl  = BASE . '/auth/dang_nhap.php?return=' . urlencode($_SERVER['REQUEST_URI'] ?? '');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($headerPageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Lora:ital,wght@0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body>

<div class="top-notice">
    <div class="top-notice-inner">
        <span>Ưu đãi sinh viên: <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay"><strong>Miễn phí vận chuyển</strong></a> từ 200.000₫ &middot; Đọc thử bản điện tử</span>
        <div class="top-notice-links">
            <a href="<?= BASE ?>/public/tim_kiem.php?dinh_dang=dien_tu">Thư viện số</a>
            <a href="<?= BASE ?>/public/tim_kiem.php?tinh_trang=cu">Sách cũ tuyển chọn</a>
            <a href="<?= BASE ?>/tai_khoan/ho_tro.php">Hỗ trợ</a>
        </div>
    </div>
</div>

<header class="site-header" id="site-header">

    <!-- ========== TẦNG 1: LOGO + SEARCH + ACTIONS ========== -->
    <div class="header-main">
        <div class="header-container">

            <button class="hamburger" id="btn-hamburger" type="button" aria-label="Mở menu">
                <span></span><span></span><span></span>
            </button>

            <a class="logo" href="<?= BASE ?>/index.php" aria-label="BOOK SHOP — Trang chủ">
                <span class="logo-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H10a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H4.5A2.5 2.5 0 0 0 2 19.5z"/>
                        <path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H14a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h5.5a2.5 2.5 0 0 1 2.5 2.5z"/>
                    </svg>
                </span>
                <span class="logo-text-wrap">
                    <span class="logo-text">BOOK<strong>SHOP</strong></span>
                    <span class="logo-sub">Hiệu sách cổ điển</span>
                </span>
            </a>

            <form class="header-search" action="<?= BASE ?>/public/tim_kiem.php" method="get" role="search">
                <input type="search" name="tu" value="<?= e($searchVal) ?>"
                       placeholder="Tìm sách, tác giả, NXB, ISBN hoặc mã môn..." autocomplete="off"
                       aria-label="Tìm kiếm sản phẩm">
                <button type="submit" aria-label="Tìm kiếm">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                    <span>Tìm</span>
                </button>
            </form>

            <div class="header-actions">
                <?php if ($me): ?>

                    <?php if ($me['vai_tro'] === 'nguoi_ban'): ?>
                        <a class="btn-role <?= $isShopArea ? 'active' : '' ?>" href="<?= BASE ?>/nguoi_ban/tong_quan.php">Kênh Shop</a>
                    <?php endif; ?>

                    <?php if ($me['vai_tro'] === 'admin'): ?>
                        <a class="btn-role <?= $isShopArea ? 'active' : '' ?>" href="<?= BASE ?>/nguoi_ban/tong_quan.php">Kênh Shop</a>
                    <?php endif; ?>

                    <?php if ($me['vai_tro'] === 'nhan_vien'): ?>
                        <a class="btn-role" href="<?= BASE ?>/nhan_vien/index.php">Nhân viên</a>
                    <?php endif; ?>

                    <?php if ($me['vai_tro'] === 'admin'): ?>
                        <a class="btn-role" href="<?= BASE ?>/admin/index.php">Quản trị</a>
                    <?php endif; ?>

                    <a class="action-icon" href="<?= BASE ?>/tai_khoan/thong_bao.php" title="Thông báo">
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        <?php if ($notifCount > 0): ?>
                            <span class="count-badge"><?= $notifCount > 99 ? '99+' : $notifCount ?></span>
                        <?php endif; ?>
                    </a>

                    <a class="action-icon" href="<?= BASE ?>/nguoi_mua/gio_hang.php" title="Giỏ hàng">
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                        <?php if ($cartCount > 0): ?>
                            <span class="count-badge count-badge-accent"><?= $cartCount > 99 ? '99+' : $cartCount ?></span>
                        <?php endif; ?>
                    </a>

                    <div class="user-menu" id="user-menu">
                        <button class="user-menu-btn" type="button" id="user-menu-btn" aria-haspopup="true" aria-expanded="false">
                            <span class="user-avatar"><?= e($firstChar) ?></span>
                            <span class="user-name"><?= e($me['ho_ten']) ?></span>
                            <svg class="caret" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>

                        <!-- Đã bỏ các mục trùng lặp với nút Kênh Shop / Nhân viên / Quản trị và thanh nav chính -->
                        <div class="user-menu-dropdown" id="user-menu-dropdown" role="menu">
                            <div class="menu-head">
                                <div class="menu-avatar"><?= e($firstChar) ?></div>
                                <div class="menu-head-info">
                                    <div class="menu-name"><?= e($me['ho_ten']) ?></div>
                                    <div class="menu-email"><?= e($me['email']) ?></div>
                                </div>
                            </div>
                            <div class="menu-divider"></div>

                            <a class="menu-item" href="<?= BASE ?>/tai_khoan/ho_so.php"><span class="mi-icon">👤</span> Hồ sơ cá nhân</a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/gio_hang.php">
                                <span class="mi-icon">🛒</span> Giỏ hàng
                                <?php if ($cartCount > 0): ?><span class="mi-badge"><?= $cartCount ?></span><?php endif; ?>
                            </a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/thu_vien.php"><span class="mi-icon">📚</span> Thư viện sách điện tử</a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/tra_hang.php"><span class="mi-icon">↩️</span> Trả hàng</a>

                            <?php if ($me['vai_tro'] === 'nguoi_mua'): ?>
                                <div class="menu-divider"></div>
                                <a class="menu-item" href="<?= BASE ?>/nguoi_mua/dang_ky_shop.php"><span class="mi-icon">🏪</span> Mở Shop bán sách</a>
                            <?php endif; ?>

                            <div class="menu-divider"></div>
                            <a class="menu-item menu-item-danger" href="<?= BASE ?>/auth/dang_xuat.php">
                                <span class="mi-icon">↪</span> Đăng xuất
                            </a>
                        </div>
                    </div>

                <?php else: ?>
                    <a class="btn-auth btn-auth-login" href="<?= BASE ?>/auth/dang_nhap.php">Đăng nhập</a>
                    <a class="btn-auth btn-auth-register" href="<?= BASE ?>/auth/dang_ky.php">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ========== TẦNG 2: NAVIGATION (Đã chuyển Đơn hàng, Yêu thích, Tin nhắn, Hỗ trợ ra ngoài) ========== -->
    <div class="header-nav">
        <div class="header-container">
            <a href="<?= BASE ?>/index.php" class="nav-link <?= $isHome ? 'active' : '' ?>">Trang chủ</a>

            <div class="nav-dropdown" id="nav-cat-dropdown">
                <a href="<?= BASE ?>/public/tim_kiem.php" class="nav-link <?= $isSearch ? 'active' : '' ?>" id="nav-cat-link">
                    Khám phá
                </a>
                <button class="nav-link nav-drop-caret" type="button" id="nav-cat-btn" aria-label="Mở nhanh danh mục trong Khám phá" aria-haspopup="true" aria-expanded="false">
                    <svg class="caret" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <div class="nav-dropdown-panel nav-mega-panel">
                    <a class="nav-drop-item nav-drop-all" href="<?= BASE ?>/public/tim_kiem.php"><strong>Tất cả sách &amp; tài liệu</strong> →</a>
                    <div class="nav-drop-divider"></div>
                    <div class="nav-drop-quick" style="margin-bottom:4px">
                        <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=moi_nhat">Sách mới</a>
                        <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay">Bán chạy</a>
                        <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=danh_gia">Tuyển chọn</a>
                    </div>
                    <?php if ($menuDanhMuc): ?>
                        <div class="nav-drop-divider"></div>
                        <div class="nav-drop-grid">
                            <?php foreach ($menuDanhMuc as $dm): ?>
                                <a class="nav-drop-item" href="<?= BASE ?>/public/tim_kiem.php?danh_muc=<?= (int)$dm['id'] ?>">
                                    <?= e($dm['ten']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="nav-drop-divider"></div>
                    <div class="nav-drop-quick">
                        <a href="<?= BASE ?>/public/tim_kiem.php?dinh_dang=dien_tu">Tài liệu điện tử</a>
                        <a href="<?= BASE ?>/public/tim_kiem.php?tinh_trang=cu">Sách cũ tiết kiệm</a>
                    </div>
                </div>
            </div>

            <a href="<?= e($me ? BASE . '/nguoi_mua/don_hang.php' : $loginUrl) ?>" class="nav-link <?= $isDonHang ? 'active' : '' ?>">Đơn hàng của tôi</a>
            <a href="<?= e($me ? BASE . '/nguoi_mua/yeu_thich.php' : $loginUrl) ?>" class="nav-link <?= $isYeuThich ? 'active' : '' ?>">Yêu thích</a>
            <a href="<?= e($me ? BASE . '/nguoi_mua/chat.php' : $loginUrl) ?>" class="nav-link <?= $isChat ? 'active' : '' ?>">Tin nhắn</a>
            <a href="<?= e($me ? BASE . '/tai_khoan/ho_tro.php' : $loginUrl) ?>" class="nav-link <?= $isHoTro ? 'active' : '' ?>">Hỗ trợ</a>

            <div class="nav-spacer"></div>

            <a class="nav-promo" href="<?= BASE ?>/public/tim_kiem.php?sap_xep=danh_gia">“Mỗi cuốn sách là một thế giới tĩnh lặng”</a>
        </div>
    </div>
</header>

<!-- ========== MOBILE DRAWER ========== -->
<div class="mobile-overlay" id="mobile-overlay"></div>
<aside class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
    <div class="drawer-head">
        <a class="logo" href="<?= BASE ?>/index.php">
            <span class="logo-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H10a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H4.5A2.5 2.5 0 0 0 2 19.5z"/>
                    <path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H14a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h5.5a2.5 2.5 0 0 1 2.5 2.5z"/>
                </svg>
            </span>
            <span class="logo-text-wrap">
                <span class="logo-text">BOOK<strong>SHOP</strong></span>
            </span>
        </a>
        <button class="drawer-close" id="drawer-close" type="button" aria-label="Đóng menu">✕</button>
    </div>

    <?php if (!$me): ?>
        <div class="drawer-auth">
            <a class="btn-auth btn-auth-login" href="<?= BASE ?>/auth/dang_nhap.php">Đăng nhập</a>
            <a class="btn-auth btn-auth-register" href="<?= BASE ?>/auth/dang_ky.php">Đăng ký</a>
        </div>
    <?php else: ?>
        <div class="drawer-user">
            <div class="menu-avatar"><?= e($firstChar) ?></div>
            <div>
                <div class="menu-name"><?= e($me['ho_ten']) ?></div>
                <div class="menu-email"><?= e($me['email']) ?></div>
            </div>
        </div>
    <?php endif; ?>

    <div class="drawer-search">
        <form action="<?= BASE ?>/public/tim_kiem.php" method="get">
            <input type="search" name="tu" value="<?= e($searchVal) ?>" placeholder="Tìm sách, tác giả, ISBN...">
            <button type="submit">Tìm</button>
        </form>
    </div>

    <nav class="drawer-nav">
        <a href="<?= BASE ?>/index.php">Trang chủ</a>
        <a href="<?= BASE ?>/public/tim_kiem.php">Khám phá</a>
        <a href="<?= e($me ? BASE . '/nguoi_mua/don_hang.php' : $loginUrl) ?>">Đơn hàng của tôi</a>
        <a href="<?= e($me ? BASE . '/nguoi_mua/yeu_thich.php' : $loginUrl) ?>">Yêu thích</a>
        <a href="<?= e($me ? BASE . '/nguoi_mua/chat.php' : $loginUrl) ?>">Tin nhắn</a>
        <a href="<?= e($me ? BASE . '/tai_khoan/ho_tro.php' : $loginUrl) ?>">Hỗ trợ</a>

        <?php if ($menuDanhMuc): ?>
            <div class="drawer-divider"></div>
            <div class="drawer-label">Chủ đề trong Khám phá</div>
            <?php foreach ($menuDanhMuc as $dm): ?>
                <a href="<?= BASE ?>/public/tim_kiem.php?danh_muc=<?= (int)$dm['id'] ?>"><?= e($dm['ten']) ?></a>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($me): ?>
            <div class="drawer-divider"></div>
            <div class="drawer-label">Tài khoản</div>
            <a href="<?= BASE ?>/tai_khoan/ho_so.php">Hồ sơ cá nhân</a>
            <a href="<?= BASE ?>/nguoi_mua/gio_hang.php">Giỏ hàng<?php if ($cartCount > 0): ?> (<?= $cartCount ?>)<?php endif; ?></a>
            <a href="<?= BASE ?>/nguoi_mua/thu_vien.php">Thư viện sách</a>
            <a href="<?= BASE ?>/nguoi_mua/tra_hang.php">Trả hàng</a>
            <?php if ($me['vai_tro'] === 'nguoi_mua'): ?>
                <a href="<?= BASE ?>/nguoi_mua/dang_ky_shop.php">Mở Shop bán sách</a>
            <?php endif; ?>
            <a href="<?= BASE ?>/auth/dang_xuat.php" class="menu-item-danger">Đăng xuất</a>
        <?php endif; ?>
    </nav>
</aside>

<main>
<?php
/* ---- Thanh điều hướng cố định cho MỌI trang trong Kênh Người Bán (nguoi_ban/) ---- */
if ($isShopArea):
    $shopNavItems = [
        'tong_quan.php'     => 'Tổng quan',
        'san_pham.php'      => 'Sản phẩm',
        'don_hang.php'      => 'Đơn hàng',
        'ton_kho.php'       => 'Tồn kho',
        'khuyen_mai.php'    => 'Khuyến mãi',
        'tai_chinh.php'     => 'Tài chính',
        'thong_ke.php'      => 'Thống kê',
        'bao_cao_thang.php' => 'Báo cáo tháng',
        'van_chuyen.php'    => 'Vận chuyển',
        'chat.php'          => 'Tin nhắn',
        'ho_so_shop.php'    => 'Hồ sơ Shop',
    ];
    $shopActivePage = $curPage;
    if (in_array($curPage, ['sua_san_pham.php', 'chi_tiet_san_pham.php'], true)) {
        $shopActivePage = 'san_pham.php';
    }
?>
    <nav class="shop-quick-nav shop-quick-nav-sticky" aria-label="Menu người bán">
        <?php foreach ($shopNavItems as $sFile => $sLabel): ?>
            <a class="<?= $shopActivePage === $sFile ? 'active' : '' ?>" href="<?= BASE ?>/nguoi_ban/<?= $sFile ?>">
                <?= e($sLabel) ?>
            </a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>

<?php
if ($msgOk = flash_get('success')) {
    echo '<div class="alert alert-success">✅ ' . e($msgOk) . '</div>';
}
if ($msgErr = flash_get('error')) {
    echo '<div class="alert alert-error">⚠️ ' . e($msgErr) . '</div>';
}
?>

<script>
(function () {
    'use strict';
    const userBtn   = document.getElementById('user-menu-btn');
    const userMenu  = document.getElementById('user-menu');
    const catBtn    = document.getElementById('nav-cat-btn');
    const catDrop   = document.getElementById('nav-cat-dropdown');
    const hamburger = document.getElementById('btn-hamburger');
    const drawer    = document.getElementById('mobile-drawer');
    const overlay   = document.getElementById('mobile-overlay');
    const closeBtn  = document.getElementById('drawer-close');

    function closeAllMenus() {
        document.querySelectorAll('.user-menu.open, .nav-dropdown.open').forEach(el => {
            el.classList.remove('open');
            const btn = el.querySelector('[aria-expanded]');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        });
    }

    function openDrawer() {
        drawer.classList.add('open');
        overlay.classList.add('open');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
        drawer.classList.remove('open');
        overlay.classList.remove('open');
        drawer.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    if (userBtn && userMenu) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const willOpen = !userMenu.classList.contains('open');
            closeAllMenus();
            if (willOpen) {
                userMenu.classList.add('open');
                userBtn.setAttribute('aria-expanded', 'true');
            }
        });
    }

    if (catBtn && catDrop) {
        catBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const willOpen = !catDrop.classList.contains('open');
            closeAllMenus();
            if (willOpen) {
                catDrop.classList.add('open');
                catBtn.setAttribute('aria-expanded', 'true');
            }
        });
    }

    document.addEventListener('click', closeAllMenus);
    if (hamburger) hamburger.addEventListener('click', openDrawer);
    if (closeBtn)  closeBtn.addEventListener('click', closeDrawer);
    if (overlay)   overlay.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllMenus();
            closeDrawer();
        }
    });
})();
</script>

<script>window.BASE = "<?= BASE ?>"; window.ROOT = "<?= ROOT ?>";</script>
<script src="<?= BASE ?>/assets/js/goi_y.js" defer></script>
<script src="<?= BASE ?>/assets/js/shelf.js" defer></script>