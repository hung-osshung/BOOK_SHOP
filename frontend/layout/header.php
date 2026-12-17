<?php
$me = nguoi_dung();
$is_admin = $me && ($me['vai_tro'] ?? '') === 'admin';
$bs_page = basename($_SERVER['PHP_SELF'] ?? '');

$admin_pages = [
    'index.php' => 'Dashboard',
    'nguoi_dung.php' => 'Ng&#432;&#7901;i d&#249;ng',
    'shop.php' => 'Qu&#7843;n l&#253; Shop',
    'san_pham.php' => 'S&#7843;n ph&#7849;m',
    'danh_muc.php' => 'Danh m&#7909;c',
    'banner.php' => 'Banner',
    'duyet_san_pham.php' => 'Duy&#7879;t s&#7843;n ph&#7849;m',
    'bao_cao.php' => 'B&#225;o c&#225;o',
    'khieu_nai.php' => 'Khi&#7871;u n&#7841;i',
    'danh_gia.php' => '&#272;&#225;nh gi&#225;',
    'tai_chinh.php' => 'T&#224;i ch&#237;nh',
    'thong_ke.php' => 'Th&#7889;ng k&#234;',
    'cau_hinh.php' => 'C&#7845;u h&#236;nh'
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BOOK SHOP</title>
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">

    <style>
        /* ADMIN LAYOUT */
        body.bs-admin-body {
            display: block !important;
            width: 100%;
            min-width: 320px;
            min-height: 100vh;
            margin: 0 !important;
            padding: 0 !important;
            background: #f6f4ef !important;
        }

        .bs-admin-shell {
            display: grid !important;
            grid-template-columns: 250px minmax(0, 1fr);
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: #f6f4ef;
        }

        .bs-admin-sidebar {
            display: block !important;
            position: sticky;
            top: 0;
            width: 250px;
            height: 100vh;
            overflow-y: auto;
            box-sizing: border-box;
            padding: 24px 15px;
            background: #115e59;
            color: #fff;
            z-index: 100;
        }

        .bs-admin-brand {
            display: block;
            padding: 5px 12px 23px;
            color: #fff !important;
            text-decoration: none;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .bs-admin-brand small {
            display: block;
            margin-top: 5px;
            color: #99d5c9;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        .bs-admin-divider {
            height: 1px;
            margin: 0 10px 18px;
            background: rgba(255,255,255,.17);
        }

        /* QUAN TRONG: EP MENU HIEN THEO CHIEU DOC */
        .bs-admin-sidebar nav.bs-admin-menu {
            display: block !important;
            width: 100%;
            min-height: 0;
            padding: 0;
            margin: 0;
            background: transparent;
            border: 0;
            box-shadow: none;
        }

        .bs-admin-label {
            display: block;
            margin: 20px 12px 8px;
            color: #99c8bd;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .bs-admin-sidebar a.bs-admin-link {
            display: flex !important;
            align-items: center;
            width: 100%;
            box-sizing: border-box;
            gap: 11px;
            padding: 11px 12px;
            margin: 3px 0;
            border-radius: 9px;
            color: #e4f3ef !important;
            text-decoration: none !important;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .bs-admin-sidebar a.bs-admin-link:hover {
            background: rgba(255,255,255,.12);
            color: #fff !important;
        }

        .bs-admin-sidebar a.bs-admin-link.active {
            background: #ccfbf1;
            color: #115e59 !important;
            font-weight: 700;
        }

        .bs-admin-icon {
            display: inline-flex;
            flex: 0 0 20px;
            width: 20px;
            justify-content: center;
            text-align: center;
            font-size: 15px;
        }

        .bs-admin-main {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100vh;
        }

        .bs-admin-topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            min-height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 30px;
            box-sizing: border-box;
            background: #fff;
            border-bottom: 1px solid #e7e5e4;
        }

        .bs-admin-topbar-title {
            color: #292524;
            font-size: 14px;
            font-weight: 700;
        }

        .bs-admin-user {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #57534e;
            font-size: 13px;
        }

        .bs-admin-user-name {
            font-weight: 700;
            color: #292524;
        }

        .bs-admin-logout {
            display: inline-block;
            padding: 9px 13px;
            border: 1px solid #e7e5e4;
            border-radius: 8px;
            color: #b91c1c !important;
            text-decoration: none !important;
            font-weight: 600;
            white-space: nowrap;
        }

        .bs-admin-logout:hover {
            background: #fef2f2;
        }

        main.bs-admin-content {
            display: block;
            width: 100%;
            max-width: none !important;
            flex: 1;
            margin: 0 !important;
            padding: 30px !important;
            box-sizing: border-box;
        }

        footer.bs-admin-footer {
            display: block;
            padding: 17px 30px;
            margin: 0;
            background: #fff;
            border-top: 1px solid #e7e5e4;
            color: #78716c;
            font-size: 12px;
        }

        /* GIAO DIEN NGUOI DUNG THUONG */
        .bs-nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            min-height: 60px;
            padding: 10px 24px;
        }

        .bs-nav .nav-spacer {
            flex: 1;
        }

        .bs-nav .nav-user {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        @media (max-width: 850px) {
            .bs-admin-shell {
                grid-template-columns: 1fr;
            }

            .bs-admin-sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 15px;
            }

            .bs-admin-brand {
                padding-bottom: 12px;
            }

            .bs-admin-divider {
                margin-bottom: 10px;
            }

            .bs-admin-sidebar nav.bs-admin-menu {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 3px;
            }

            .bs-admin-label {
                grid-column: 1 / -1;
                margin-top: 12px;
            }

            .bs-admin-topbar {
                padding: 12px 16px;
            }

            main.bs-admin-content {
                padding: 20px 14px !important;
            }

            footer.bs-admin-footer {
                padding: 15px;
            }
        }

        @media (max-width: 480px) {
            .bs-admin-sidebar nav.bs-admin-menu {
                grid-template-columns: 1fr;
            }

            .bs-admin-topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .bs-admin-user {
                gap: 7px;
                font-size: 11px;
            }
        }
    </style>
</head>

<body class="<?= $is_admin ? 'bs-admin-body' : '' ?>">

<?php if ($is_admin): ?>

<div class="bs-admin-shell">

    <aside class="bs-admin-sidebar">
        <a class="bs-admin-brand" href="<?= BASE ?>/admin/index.php">
            BOOK SHOP
            <small>ADMINISTRATION</small>
        </a>

        <div class="bs-admin-divider"></div>

        <nav class="bs-admin-menu">

            <div class="bs-admin-label">T&#7892;NG QUAN</div>

            <a class="bs-admin-link <?= $bs_page === 'index.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/index.php">
                <span class="bs-admin-icon">&#9632;</span>
                Dashboard
            </a>

            <div class="bs-admin-label">QU&#7842;N L&#221; H&#7878; TH&#7888;NG</div>

            <a class="bs-admin-link <?= $bs_page === 'nguoi_dung.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/nguoi_dung.php">
                <span class="bs-admin-icon">&#9787;</span>
                Ng&#432;&#7901;i d&#249;ng
            </a>

            <a class="bs-admin-link <?= $bs_page === 'shop.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/shop.php">
                <span class="bs-admin-icon">&#9633;</span>
                Qu&#7843;n l&#253; Shop
            </a>

            <a class="bs-admin-link <?= $bs_page === 'san_pham.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/san_pham.php">
                <span class="bs-admin-icon">&#9638;</span>
                S&#7843;n ph&#7849;m
            </a>

            <a class="bs-admin-link <?= $bs_page === 'danh_muc.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/danh_muc.php">
                <span class="bs-admin-icon">&#9776;</span>
                Danh m&#7909;c
            </a>

            <a class="bs-admin-link <?= $bs_page === 'banner.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/banner.php">
                <span class="bs-admin-icon">&#9635;</span>
                Banner
            </a>

            <div class="bs-admin-label">KI&#7874;M DUY&#7878;T</div>

            <a class="bs-admin-link <?= $bs_page === 'duyet_san_pham.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/duyet_san_pham.php">
                <span class="bs-admin-icon">&#10003;</span>
                Duy&#7879;t s&#7843;n ph&#7849;m
            </a>

            <a class="bs-admin-link <?= $bs_page === 'bao_cao.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/bao_cao.php">
                <span class="bs-admin-icon">&#9888;</span>
                B&#225;o c&#225;o
            </a>

            <a class="bs-admin-link <?= $bs_page === 'khieu_nai.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/khieu_nai.php">
                <span class="bs-admin-icon">&#9993;</span>
                Khi&#7871;u n&#7841;i
            </a>

            <a class="bs-admin-link <?= $bs_page === 'danh_gia.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/danh_gia.php">
                <span class="bs-admin-icon">&#9733;</span>
                &#272;&#225;nh gi&#225;
            </a>

            <div class="bs-admin-label">T&#192;I CH&#205;NH &amp; B&#193;O C&#193;O</div>

            <a class="bs-admin-link <?= $bs_page === 'tai_chinh.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/tai_chinh.php">
                <span class="bs-admin-icon">&#8363;</span>
                T&#224;i ch&#237;nh
            </a>

            <a class="bs-admin-link <?= $bs_page === 'thong_ke.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/thong_ke.php">
                <span class="bs-admin-icon">&#9636;</span>
                Th&#7889;ng k&#234;
            </a>

            <div class="bs-admin-label">H&#7878; TH&#7888;NG</div>

            <a class="bs-admin-link <?= $bs_page === 'cau_hinh.php' ? 'active' : '' ?>"
               href="<?= BASE ?>/admin/cau_hinh.php">
                <span class="bs-admin-icon">&#9881;</span>
                C&#7845;u h&#236;nh
            </a>

        </nav>
    </aside>

    <div class="bs-admin-main">

        <header class="bs-admin-topbar">
            <div class="bs-admin-topbar-title">Khu v&#7921;c qu&#7843;n tr&#7883;</div>

            <div class="bs-admin-user">
                <span class="bs-admin-user-name">
                    <?= e($me['ho_ten'] ?? 'Qu&#7843;n tr&#7883; vi&#234;n') ?>
                </span>

                <a class="bs-admin-logout"
                   href="<?= ROOT ?>/backend/auth/dang_xuat.php">
                    &#272;&#259;ng xu&#7845;t
                </a>
            </div>
        </header>

        <main class="bs-admin-content">

<?php else: ?>

<nav class="bs-nav">
    <a class="logo" href="<?= BASE ?>/index.php">BOOK SHOP</a>
    <a href="<?= BASE ?>/index.php">Trang ch&#7911;</a>
    <a href="<?= BASE ?>/public/tim_kiem.php">T&#236;m ki&#7871;m</a>

    <div class="nav-spacer"></div>

    <div class="nav-user">
        <?php if (!$me): ?>
            <a href="<?= BASE ?>/auth/dang_nhap.php" class="btn-outline">&#272;&#259;ng nh&#7853;p</a>
            <a href="<?= BASE ?>/auth/dang_ky.php" class="btn-nav">&#272;&#259;ng k&#253;</a>
        <?php else: ?>

            <a href="<?= BASE ?>/nguoi_mua/gio_hang.php">Gi&#7887; h&#224;ng</a>
            <a href="<?= BASE ?>/nguoi_mua/don_hang.php">&#272;&#417;n mua</a>

            <?php if ($me['vai_tro'] === 'nguoi_mua'): ?>
                <a href="<?= BASE ?>/nguoi_mua/dang_ky_shop.php">M&#7903; Shop</a>
            <?php endif; ?>

            <?php if ($me['vai_tro'] === 'nguoi_ban'): ?>
                <a href="<?= BASE ?>/nguoi_ban/san_pham.php">S&#7843;n ph&#7849;m</a>
                <a href="<?= BASE ?>/nguoi_ban/don_hang.php">&#272;&#417;n b&#225;n</a>
            <?php endif; ?>

            <a href="<?= ROOT ?>/backend/auth/dang_xuat.php">&#272;&#259;ng xu&#7845;t</a>
        <?php endif; ?>
    </div>
</nav>

<main>

<?php endif; ?>
