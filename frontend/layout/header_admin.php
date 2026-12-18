<?php
$me = nguoi_dung();
$la_admin_ = $me && ($me['vai_tro'] ?? '') === 'admin';
$la_nv_    = $me && ($me['vai_tro'] ?? '') === 'nhan_vien';
$is_admin  = $la_admin_ || $la_nv_;   // dùng chung layout quản trị cho admin + nhân viên
// key = "thu_muc/tep.php" (tính từ BASE)
$bs_page = basename(dirname($_SERVER['PHP_SELF'] ?? '')) . '/' . basename($_SERVER['PHP_SELF'] ?? '');
// trang con (chi tiết) tô sáng theo nhóm menu của trang cha
$bs_alias = ['admin/chi_tiet_nguoi_dung.php' => 'admin/nguoi_dung.php'];
$bs_page_nhom = $bs_alias[$bs_page] ?? $bs_page;

// số việc được giao còn mở (hiện huy hiệu đỏ trên menu nhân viên)
$nv_viec_mo_ = 0;
if ($la_nv_) {
    try {
        gv_dam_bao_bang();
        $nv_viec_mo_ = (int)q("SELECT COUNT(*) FROM giao_viec WHERE nhan_vien_id = ? AND trang_thai IN ('moi','dang_lam')", [$me['id']])->fetchColumn();
    } catch (Throwable $e_) { /* chưa chạy migration_giao_viec.sql */ }
}

if ($la_nv_) {
    // MENU NHÂN VIÊN: chỉ việc hằng ngày
    $admin_groups = [
        ['Tổng quan',         '■', ['nhan_vien/index.php' => 'Việc của tôi']],
        ['Việc được giao',    '✔', ['nhan_vien/viec_duoc_giao.php' => 'Việc được giao'], $nv_viec_mo_],
        ['Hỗ trợ người dùng', '☎', ['nhan_vien/ho_tro.php' => 'Yêu cầu hỗ trợ']],
        ['Duyệt',             '▦', ['admin/duyet_san_pham.php' => 'Duyệt sản phẩm', 'admin/shop.php' => 'Duyệt Shop']],
        ['Kiểm duyệt',        '⚠', ['admin/bao_cao.php' => 'Báo cáo vi phạm', 'admin/danh_gia.php' => 'Đánh giá']],
    ];
} else {
    // MENU ADMIN
    $admin_groups = [
        ['Dashboard',              '■', ['admin/index.php' => 'Tổng quan']],
        ['Người dùng',             '☻', ['admin/nguoi_dung.php' => 'Người dùng']],
        ['Nhân viên & Hỗ trợ',     '☎', ['admin/nhan_vien.php' => 'Nhân viên', 'admin/giao_viec.php' => 'Giao việc', 'nhan_vien/ho_tro.php' => 'Hỗ trợ người dùng']],
        ['Shop',                   '□', ['admin/shop.php' => 'Duyệt & quản lý Shop']],
        ['Sản phẩm',               '▦', ['admin/duyet_san_pham.php' => 'Chờ duyệt', 'admin/san_pham.php' => 'Tất cả sản phẩm']],
        ['Danh mục & Banner',      '☰', ['admin/danh_muc.php' => 'Danh mục', 'admin/banner.php' => 'Banner']],
        ['Kiểm duyệt',            '⚠', ['admin/bao_cao.php' => 'Báo cáo vi phạm', 'admin/danh_gia.php' => 'Đánh giá bị tố cáo', 'admin/khieu_nai.php' => 'Khiếu nại']],
        ['Thống kê & cấu hình',   '▤', ['admin/thong_ke.php' => 'Thống kê & phí sàn', 'admin/cau_hinh.php' => 'Cấu hình']],
    ];
}
$admin_group_hien_tai = null;
foreach ($admin_groups as $g_) {
    if (isset($g_[2][$bs_page_nhom])) { $admin_group_hien_tai = $g_; break; }
}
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

        .bs-admin-badge {
            margin-left: auto;
            min-width: 20px;
            padding: 2px 7px;
            border-radius: 20px;
            background: #dc2626;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            line-height: 1.4;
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

        .bs-admin-tabs { display:flex; gap:6px; flex-wrap:wrap; margin:0 0 20px; border-bottom:1px solid #e5e7eb; }
        .bs-admin-tabs a { padding:10px 16px; text-decoration:none; color:#64748b; font-weight:600; border-bottom:3px solid transparent; margin-bottom:-1px; }
        .bs-admin-tabs a:hover { color:#0f766e; }
        .bs-admin-tabs a.active { color:#0f766e; border-bottom-color:#0f766e; }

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
    <?php if ($is_admin) require __DIR__ . '/admin_ui.php'; ?>
</head>

<body class="<?= $is_admin ? 'bs-admin-body' : '' ?>">

<?php if ($is_admin): ?>

<div class="bs-admin-shell">

    <aside class="bs-admin-sidebar">
        <a class="bs-admin-brand" href="<?= BASE ?>/<?= $la_nv_ ? 'nhan_vien' : 'admin' ?>/index.php">
            BOOK SHOP
            <small><?= $la_nv_ ? 'STAFF' : 'ADMINISTRATION' ?></small>
        </a>

        <div class="bs-admin-divider"></div>

        <nav class="bs-admin-menu">
            <?php foreach ($admin_groups as $g_):
                $first_ = array_key_first($g_[2]);
                $active_ = $admin_group_hien_tai === $g_; ?>
                <a class="bs-admin-link <?= $active_ ? 'active' : '' ?>"
                   href="<?= BASE ?>/<?= $first_ ?>">
                    <span class="bs-admin-icon"><?= $g_[1] ?></span>
                    <?= e($g_[0]) ?>
                    <?php if (!empty($g_[3])): ?><span class="bs-admin-badge"><?= (int)$g_[3] ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <div class="bs-admin-main">

        <header class="bs-admin-topbar">
            <div class="bs-admin-topbar-title"><?= $la_nv_ ? 'Khu nh&#226;n vi&#234;n' : 'Khu v&#7921;c qu&#7843;n tr&#7883;' ?></div>

            <div class="bs-admin-user">
                <a class="bs-admin-logout" style="color:#0f766e !important" href="<?= BASE ?>/index.php">&#127968; Trang mua s&#7855;m</a>
                <span class="bs-admin-user-name">
                    <?= e($me['ho_ten'] ?? 'Qu&#7843;n tr&#7883; vi&#234;n') ?>
                </span>

                <a class="bs-admin-logout"
                   href="<?= BASE ?>/auth/dang_xuat.php">
                    &#272;&#259;ng xu&#7845;t
                </a>
            </div>
        </header>

        <main class="bs-admin-content">

<?php if ($admin_group_hien_tai && count($admin_group_hien_tai[2]) > 1): ?>
<div class="bs-admin-tabs">
    <?php foreach ($admin_group_hien_tai[2] as $file_ => $nhan_): ?>
        <a class="<?= $bs_page === $file_ ? 'active' : '' ?>" href="<?= BASE ?>/<?= $file_ ?>"><?= e($nhan_) ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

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

            <a href="<?= BASE ?>/auth/dang_xuat.php">&#272;&#259;ng xu&#7845;t</a>
        <?php endif; ?>
    </div>
</nav>

<main>

<?php endif; ?>