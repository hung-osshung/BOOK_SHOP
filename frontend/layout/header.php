<?php
$me = nguoi_dung();

$headerPageTitle = $pageTitle ?? 'BOOK SHOP — Sách, giáo trình & tài liệu';

/* ---- Danh mục cho dropdown ---- */
$menuDanhMuc = [];
try {
    $menuDanhMuc = q("SELECT id, ten FROM danh_muc WHERE hien_thi = 1 ORDER BY ten ASC")->fetchAll();
} catch (Throwable $e) {
    $menuDanhMuc = [];
}

/* ---- Badge counters (chỉ khi đã đăng nhập) ---- */
$cartCount = 0;
$notifCount = 0;
if ($me) {
    try {
        $cartCount  = (int)q('SELECT COALESCE(SUM(so_luong),0) FROM gio_hang WHERE nguoi_dung_id = ?', [$me['id']])->fetchColumn();
        $notifCount = (int)q('SELECT COUNT(*) FROM thong_bao WHERE nguoi_dung_id = ? AND da_doc = 0', [$me['id']])->fetchColumn();
    } catch (Throwable $e) {}
}

/* ---- Active state cho nav ---- */
$curPage   = basename($_SERVER['PHP_SELF'] ?? '');
$sapXep    = g('sap_xep');
$isHome    = $curPage === 'index.php';
$isSearch  = $curPage === 'tim_kiem.php';
$isKhamPha = $isSearch && !in_array($sapXep, ['moi_nhat', 'ban_chay'], true);
$isMoi     = $isSearch && $sapXep === 'moi_nhat';
$isBanChay = $isSearch && $sapXep === 'ban_chay';

$searchVal = g('tu');
$firstChar = $me ? strtoupper(mb_substr($me['ho_ten'] ?? 'U', 0, 1)) : '';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($headerPageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body>

<header class="site-header" id="site-header">

    <!-- ========== TẦNG 1: LOGO + SEARCH + ACTIONS ========== -->
    <div class="header-main">
        <div class="header-container">

            <button class="hamburger" id="btn-hamburger" type="button" aria-label="Mở menu">
                <span></span><span></span><span></span>
            </button>

            <a class="logo" href="<?= BASE ?>/index.php" aria-label="BOOK SHOP — Trang chủ">
                <span class="logo-icon">📚</span>
                <span class="logo-text">BOOK<strong>SHOP</strong></span>
            </a>

            <form class="header-search" action="<?= BASE ?>/public/tim_kiem.php" method="get" role="search">
                <input type="search" name="tu" value="<?= e($searchVal) ?>"
                       placeholder="Tìm sách, tác giả, NXB, ISBN, mã môn..." autocomplete="off"
                       aria-label="Tìm kiếm sản phẩm">
                <button type="submit" aria-label="Tìm kiếm">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </button>
            </form>

            <div class="header-actions">
                <?php if ($me): ?>

                    <?php if ($me['vai_tro'] === 'nhan_vien'): ?>
                        <a class="btn btn-accent" href="<?= BASE ?>/nhan_vien/index.php" style="padding:8px 14px;font-size:13px;white-space:nowrap">🧑‍💼 Khu nhân viên</a>
                    <?php endif; ?>

                    <?php if ($me['vai_tro'] === 'admin'): ?>
                        <a class="btn btn-accent" href="<?= BASE ?>/admin/index.php" style="padding:8px 14px;font-size:13px;white-space:nowrap">⚙️ Khu admin</a>
                    <?php endif; ?>

                    <a class="action-icon" href="<?= BASE ?>/tai_khoan/thong_bao.php" title="Thông báo" aria-label="Thông báo">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        <?php if ($notifCount > 0): ?>
                            <span class="count-badge"><?= $notifCount > 99 ? '99+' : $notifCount ?></span>
                        <?php endif; ?>
                    </a>

                    <a class="action-icon" href="<?= BASE ?>/nguoi_mua/gio_hang.php" title="Giỏ hàng" aria-label="Giỏ hàng">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                            <svg class="caret" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>

                        <div class="user-menu-dropdown" id="user-menu-dropdown" role="menu">
                            <div class="menu-head">
                                <div class="menu-avatar"><?= e($firstChar) ?></div>
                                <div class="menu-head-info">
                                    <div class="menu-name"><?= e($me['ho_ten']) ?></div>
                                    <div class="menu-email"><?= e($me['email']) ?></div>
                                </div>
                            </div>
                            <div class="menu-divider"></div>

                            <a class="menu-item" href="<?= BASE ?>/tai_khoan/ho_so.php">
                                <span class="mi-icon">👤</span> Hồ sơ cá nhân
                            </a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/don_hang.php">
                                <span class="mi-icon">📦</span> Đơn hàng của tôi
                            </a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/gio_hang.php">
                                <span class="mi-icon">🛒</span> Giỏ hàng
                                <?php if ($cartCount > 0): ?><span class="mi-badge"><?= $cartCount ?></span><?php endif; ?>
                            </a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/yeu_thich.php"><span class="mi-icon">❤️</span> Yêu thích</a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/thu_vien.php"><span class="mi-icon">📚</span> Thư viện sách điện tử</a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/tra_hang.php"><span class="mi-icon">↩️</span> Trả hàng</a>
                            <a class="menu-item" href="<?= BASE ?>/nguoi_mua/chat.php"><span class="mi-icon">💬</span> Tin nhắn</a>
                            <a class="menu-item" href="<?= BASE ?>/tai_khoan/ho_tro.php"><span class="mi-icon">🎧</span> Hỗ trợ</a>

                            <?php if ($me['vai_tro'] === 'nguoi_mua'): ?>
                                <a class="menu-item" href="<?= BASE ?>/nguoi_mua/dang_ky_shop.php">
                                    <span class="mi-icon">🏪</span> Mở Shop bán sách
                                </a>
                            <?php endif; ?>

                            <?php if ($me['vai_tro'] === 'nguoi_ban'): ?>
                                <div class="menu-divider"></div>
                                <div class="menu-label">Kênh người bán</div>
                                <a class="menu-item" href="<?= BASE ?>/nguoi_ban/san_pham.php">
                                    <span class="mi-icon">📚</span> Quản lý sản phẩm
                                </a>
                                <a class="menu-item" href="<?= BASE ?>/nguoi_ban/don_hang.php">
                                    <span class="mi-icon">📋</span> Đơn bán
                                </a>
                                <a class="menu-item" href="<?= BASE ?>/nguoi_ban/bao_cao_thang.php">
                                    <span class="mi-icon">📈</span> Báo cáo tháng
                                </a>
                            <?php endif; ?>

                            <?php if ($me['vai_tro'] === 'nhan_vien'): ?>
                                <div class="menu-divider"></div>
                                <a class="menu-item" href="<?= BASE ?>/nhan_vien/index.php"><span class="mi-icon">🧑‍💼</span> Khu nhân viên</a>
                            <?php endif; ?>
                            <?php if ($me['vai_tro'] === 'admin'): ?>
                                <div class="menu-divider"></div>
                                <a class="menu-item" href="<?= BASE ?>/admin/index.php">
                                    <span class="mi-icon">⚙️</span> Trang quản trị
                                </a>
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

    <!-- ========== TẦNG 2: NAVIGATION ========== -->
    <div class="header-nav" role="navigation" aria-label="Menu chính">
        <div class="header-container">

            <a href="<?= BASE ?>/index.php" class="nav-link <?= $isHome ? 'active' : '' ?>">
                <span>🏠</span> Trang chủ
            </a>

            <div class="nav-dropdown" id="nav-cat-dropdown">
                <button class="nav-link nav-drop-btn" type="button" id="nav-cat-btn" aria-haspopup="true" aria-expanded="false">
                    <span>📂</span> Danh mục
                    <svg class="caret" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <div class="nav-dropdown-panel" role="menu">
                    <a class="nav-drop-item" href="<?= BASE ?>/public/tim_kiem.php">
                        <span class="ndi">📖</span> Tất cả sản phẩm
                    </a>
                    <?php foreach ($menuDanhMuc as $dm): ?>
                        <a class="nav-drop-item" href="<?= BASE ?>/public/tim_kiem.php?danh_muc=<?= (int)$dm['id'] ?>">
                            <span class="ndi">📚</span> <?= e($dm['ten']) ?>
                        </a>
                    <?php endforeach; ?>
                    <div class="nav-drop-divider"></div>
                    <a class="nav-drop-item" href="<?= BASE ?>/public/tim_kiem.php?dinh_dang=dien_tu">
                        <span class="ndi">📱</span> Tài liệu điện tử
                    </a>
                    <a class="nav-drop-item" href="<?= BASE ?>/public/tim_kiem.php?tinh_trang=cu">
                        <span class="ndi">♻️</span> Sách cũ tiết kiệm
                    </a>
                </div>
            </div>

            <a href="<?= BASE ?>/public/tim_kiem.php" class="nav-link <?= $isKhamPha ? 'active' : '' ?>">
                <span>🔍</span> Khám phá
            </a>
            <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=moi_nhat" class="nav-link <?= $isMoi ? 'active' : '' ?>">
                <span>🆕</span> Sách mới
            </a>
            <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay" class="nav-link <?= $isBanChay ? 'active' : '' ?>">
                <span>🔥</span> Bán chạy
            </a>

            <div class="nav-spacer"></div>

            <div class="nav-promo">
                <span>🎓</span> Ưu đãi sinh viên — Miễn phí vận chuyển từ 200K
            </div>
        </div>
    </div>
</header>

<!-- ========== MOBILE DRAWER ========== -->
<div class="mobile-overlay" id="mobile-overlay"></div>
<aside class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
    <div class="drawer-head">
        <a class="logo" href="<?= BASE ?>/index.php">
            <span class="logo-icon">📚</span>
            <span class="logo-text">BOOK<strong>SHOP</strong></span>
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
            <button type="submit" aria-label="Tìm">🔍</button>
        </form>
    </div>

    <nav class="drawer-nav">
        <a href="<?= BASE ?>/index.php">🏠 Trang chủ</a>
        <a href="<?= BASE ?>/public/tim_kiem.php">🔍 Khám phá</a>
        <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=moi_nhat">🆕 Sách mới</a>
        <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay">🔥 Bán chạy</a>
        <a href="<?= BASE ?>/public/tim_kiem.php?dinh_dang=dien_tu">📱 Tài liệu số</a>
        <a href="<?= BASE ?>/public/tim_kiem.php?tinh_trang=cu">♻️ Sách cũ</a>

        <div class="drawer-divider"></div>
        <div class="drawer-label">Danh mục</div>
        <?php foreach ($menuDanhMuc as $dm): ?>
            <a href="<?= BASE ?>/public/tim_kiem.php?danh_muc=<?= (int)$dm['id'] ?>">📚 <?= e($dm['ten']) ?></a>
        <?php endforeach; ?>

        <?php if ($me): ?>
            <div class="drawer-divider"></div>
            <div class="drawer-label">Tài khoản</div>
            <a href="<?= BASE ?>/tai_khoan/ho_so.php">👤 Hồ sơ</a>
            <a href="<?= BASE ?>/nguoi_mua/don_hang.php">📦 Đơn hàng</a>
            <a href="<?= BASE ?>/nguoi_mua/gio_hang.php">🛒 Giỏ hàng<?php if ($cartCount > 0): ?> (<?= $cartCount ?>)<?php endif; ?></a>
            <a href="<?= BASE ?>/nguoi_mua/yeu_thich.php">❤️ Yêu thích</a>
            <a href="<?= BASE ?>/nguoi_mua/thu_vien.php">📚 Thư viện sách</a>
            <a href="<?= BASE ?>/nguoi_mua/tra_hang.php">↩️ Trả hàng</a>
            <a href="<?= BASE ?>/nguoi_mua/chat.php">💬 Tin nhắn</a>
            <a href="<?= BASE ?>/tai_khoan/ho_tro.php">🎧 Hỗ trợ</a>
            <?php if ($me['vai_tro'] === 'nguoi_ban'): ?>
                <a href="<?= BASE ?>/nguoi_ban/san_pham.php">📚 SP của tôi</a>
                <a href="<?= BASE ?>/nguoi_ban/don_hang.php">📋 Đơn bán</a>
                <a href="<?= BASE ?>/nguoi_ban/bao_cao_thang.php">📈 Báo cáo tháng</a>
            <?php endif; ?>
            <?php if ($me['vai_tro'] === 'nhan_vien'): ?>
                <a href="<?= BASE ?>/nhan_vien/index.php">🧑‍💼 Khu nhân viên</a>
            <?php endif; ?>
            <?php if ($me['vai_tro'] === 'admin'): ?>
                <a href="<?= BASE ?>/admin/index.php">⚙️ Trang quản trị</a>
            <?php endif; ?>
            <a href="<?= BASE ?>/auth/dang_xuat.php" class="menu-item-danger">↪ Đăng xuất</a>
        <?php endif; ?>
    </nav>
</aside>

<main>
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

    const userBtn  = document.getElementById('user-menu-btn');
    const userMenu = document.getElementById('user-menu');
    const catBtn   = document.getElementById('nav-cat-btn');
    const catDrop  = document.getElementById('nav-cat-dropdown');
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