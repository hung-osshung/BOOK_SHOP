<?php
$me = nguoi_dung();
$la_admin_ = $me && ($me['vai_tro'] ?? '') === 'admin';
$la_nv_    = $me && ($me['vai_tro'] ?? '') === 'nhan_vien';
$is_admin  = $la_admin_ || $la_nv_;
$bs_page = basename(dirname($_SERVER['PHP_SELF'] ?? '')) . '/' . basename($_SERVER['PHP_SELF'] ?? '');
$bs_alias = ['admin/chi_tiet_nguoi_dung.php' => 'admin/nguoi_dung.php'];
$bs_page_nhom = $bs_alias[$bs_page] ?? $bs_page;

$nv_viec_mo_ = 0;
if ($la_nv_) {
    try {
        gv_dam_bao_bang();
        $nv_viec_mo_ = (int)q("SELECT COUNT(*) FROM giao_viec WHERE nhan_vien_id = ? AND trang_thai IN ('moi','dang_lam')", [$me['id']])->fetchColumn();
    } catch (Throwable $e_) {}
}

$firstCharAd = $me ? strtoupper(mb_substr($me['ho_ten'] ?? 'A', 0, 1)) : 'A';

if ($la_nv_) {
    $admin_groups = [
        ['Tổng quan',         '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>', ['nhan_vien/index.php' => 'Việc của tôi']],
        ['Việc được giao',    '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>', ['nhan_vien/viec_duoc_giao.php' => 'Việc được giao'], $nv_viec_mo_],
        ['Hỗ trợ người dùng', '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>', ['nhan_vien/ho_tro.php' => 'Yêu cầu hỗ trợ']],
        ['Duyệt nội dung',    '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>', ['admin/duyet_san_pham.php' => 'Duyệt sản phẩm', 'admin/shop.php' => 'Duyệt Shop']],
        ['Kiểm duyệt',        '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>', ['admin/bao_cao.php' => 'Báo cáo vi phạm', 'admin/danh_gia.php' => 'Đánh giá']],
    ];
} else {
    $admin_groups = [
        ['Tổng quan',           '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>', ['admin/index.php' => 'Tổng quan']],
        ['Người dùng',          '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>', ['admin/nguoi_dung.php' => 'Người dùng']],
        ['Nhân viên & Hỗ trợ',  '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>', ['admin/nhan_vien.php' => 'Nhân viên', 'admin/giao_viec.php' => 'Giao việc', 'nhan_vien/ho_tro.php' => 'Hỗ trợ người dùng']],
        ['Cửa hàng (Shop)',     '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 9l2-5h14l2 5"/><path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/></svg>', ['admin/shop.php' => 'Duyệt & quản lý Shop']],
        ['Sản phẩm',            '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>', ['admin/duyet_san_pham.php' => 'Chờ duyệt', 'admin/san_pham.php' => 'Tất cả sản phẩm']],
        ['Danh mục & Banner',   '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>', ['admin/danh_muc.php' => 'Danh mục', 'admin/banner.php' => 'Banner']],
        ['Kiểm duyệt',          '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>', ['admin/bao_cao.php' => 'Báo cáo vi phạm', 'admin/danh_gia.php' => 'Đánh giá bị tố cáo', 'admin/khieu_nai.php' => 'Khiếu nại']],
        ['Thống kê & cấu hình', '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>', ['admin/thong_ke.php' => 'Thống kê & phí sàn', 'admin/cau_hinh.php' => 'Cấu hình']],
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
    <title>BOOK SHOP — <?= $la_nv_ ? 'Khu nhân viên' : 'Trang quản trị' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">

    <style>
        body.bs-admin-body {
            display: block !important; width: 100%; min-width: 320px; min-height: 100vh;
            margin: 0 !important; padding: 0 !important; background: #f6f4ef !important;
        }
        .bs-admin-shell {
            display: grid !important; grid-template-columns: 256px minmax(0, 1fr);
            width: 100%; min-height: 100vh; margin: 0; padding: 0; background: #f6f4ef;
        }
        .bs-admin-sidebar {
            display: flex !important; flex-direction: column;
            position: sticky; top: 0; width: 256px; height: 100vh; overflow-y: auto;
            box-sizing: border-box; padding: 20px 14px;
            background: linear-gradient(180deg, #0b3f3c 0%, #115e59 100%);
            color: #faf8f4; z-index: 100;
            border-right: 1px solid rgba(246, 231, 203, 0.14);
        }
        .bs-admin-brand {
            display: flex; align-items: center; gap: 11px;
            padding: 6px 10px 18px; color: #fffdf9 !important; text-decoration: none;
        }
        .bs-admin-brand-mark {
            width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
            background: rgba(246, 231, 203, 0.14); color: #f6e7cb;
            border: 1px solid rgba(246, 231, 203, 0.3);
            display: inline-flex; align-items: center; justify-content: center;
        }
        .bs-admin-brand-text { font-family: var(--font-serif); font-size: 19px; font-weight: 700; line-height: 1.08; letter-spacing: .03em; }
        .bs-admin-brand-text small {
            display: block; margin-top: 3px; color: #f6e7cb;
            font-family: var(--font); font-size: 9.5px; font-weight: 600; letter-spacing: 2px;
        }
        .bs-admin-divider { height: 1px; margin: 0 8px 14px; background: rgba(246,231,203,.16); }
        .bs-admin-sidebar nav.bs-admin-menu {
            display: flex !important; flex-direction: column; gap: 3px;
            width: 100%; padding: 0; margin: 0; background: transparent; border: 0;
        }
        .bs-admin-sidebar a.bs-admin-link {
            display: flex !important; align-items: center; width: 100%; box-sizing: border-box;
            gap: 11px; padding: 10px 12px; border-radius: 9px;
            color: rgba(250, 248, 244, 0.86) !important; text-decoration: none !important;
            font-size: 13.5px; font-weight: 500; transition: all .18s;
        }
        .bs-admin-sidebar a.bs-admin-link:hover {
            background: rgba(255,255,255,.11); color: #fffdf9 !important; transform: translateX(2px);
        }
        .bs-admin-sidebar a.bs-admin-link.active {
            background: #f6e7cb; color: #0b3f3c !important; font-weight: 700;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.16);
        }
        .bs-admin-badge {
            margin-left: auto; min-width: 20px; padding: 2px 7px; border-radius: 20px;
            background: #c2410c; color: #fff; font-size: 11px; font-weight: 700; text-align: center;
        }
        .bs-admin-icon { display: inline-flex; flex: 0 0 20px; width: 20px; justify-content: center; opacity: .9; }
        .bs-admin-side-foot {
            margin-top: auto; padding-top: 14px; border-top: 1px solid rgba(246,231,203,.15);
            display: flex; align-items: center; gap: 10px; padding-left: 6px; padding-right: 6px;
        }
        .bs-admin-side-avatar {
            width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
            background: #f6e7cb; color: #0b3f3c; font-family: var(--font-serif);
            font-weight: 700; display: inline-flex; align-items: center; justify-content: center;
        }
        .bs-admin-side-meta { min-width: 0; }
        .bs-admin-side-meta strong { display: block; font-size: 12.5px; color: #fffdf9; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .bs-admin-side-meta span { display: block; font-size: 11px; color: rgba(246,231,203,.75); }

        .bs-admin-main { display: flex; flex-direction: column; min-width: 0; min-height: 100vh; }
        .bs-admin-topbar {
            position: sticky; top: 0; z-index: 50; min-height: 64px;
            display: flex; align-items: center; justify-content: space-between; gap: 15px;
            padding: 10px 28px; box-sizing: border-box;
            background: #fffdf9; border-bottom: 1px solid #e2dacb;
            box-shadow: 0 2px 10px rgba(28,25,23,.04);
        }
        .bs-admin-topbar-title {
            font-family: var(--font-serif); color: #0b3f3c; font-size: 16px; font-weight: 700;
        }
        .bs-admin-user { display: flex; align-items: center; gap: 10px; font-size: 13px; }
        .bs-admin-pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 13px; border: 1px solid #cfc4b0; border-radius: 8px;
            background: #faf8f4; color: #115e59 !important; font-weight: 600; white-space: nowrap;
            transition: all .16s;
        }
        .bs-admin-pill:hover { background: #e3f1ee; border-color: #0f766e; }
        .bs-admin-logout {
            display: inline-flex; align-items: center; padding: 7px 13px;
            border: 1px solid #f5bcbc; border-radius: 8px; background: #fffdf9;
            color: #991b1b !important; font-weight: 600; white-space: nowrap; transition: all .16s;
        }
        .bs-admin-logout:hover { background: #fde8e8; }

        .bs-admin-tabs {
            display: flex; gap: 6px; flex-wrap: wrap; margin: 0 0 20px;
            background: #fffdf9; border: 1px solid #e2dacb; border-radius: 10px; padding: 6px;
        }
        .bs-admin-tabs a {
            padding: 7px 14px; border-radius: 7px; text-decoration: none;
            color: #57534e; font-size: 13px; font-weight: 600; transition: all .16s;
        }
        .bs-admin-tabs a:hover { background: #efe9dc; color: #115e59; }
        .bs-admin-tabs a.active { background: #0f766e; color: #fffdf9; }

        main.bs-admin-content {
            display: block; width: 100%; max-width: none !important;
            flex: 1; margin: 0 !important; padding: 26px 28px !important; box-sizing: border-box;
        }
        footer.bs-admin-footer {
            display: block; padding: 14px 28px; margin: 0;
            background: #fffdf9; border-top: 1px solid #e2dacb;
            color: #8c8277; font-size: 12px;
        }

        /* --- Shared Rich Dashboard Components (Admin + Nhân viên) --- */
        .ops-hero {
            background: linear-gradient(135deg, #0b3f3c 0%, #115e59 55%, #0f766e 100%);
            color: #fffdf9; border-radius: 15px; padding: 24px 28px;
            margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between;
            gap: 20px; flex-wrap: wrap; position: relative; overflow: hidden;
            border: 1px solid rgba(246,231,203,.2);
            box-shadow: 0 16px 34px -16px rgba(11,63,60,.45);
        }
        .ops-hero::before {
            content: ""; position: absolute; inset: 8px;
            border: 1px solid rgba(246,231,203,.15); border-radius: 9px; pointer-events: none;
        }
        .ops-hero-text { position: relative; z-index: 1; max-width: 620px; }
        .ops-kicker {
            display: inline-block; font-size: 10.5px; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; color: #f6e7cb; margin-bottom: 6px;
        }
        .ops-hero h2 { margin: 0 0 6px; font-family: var(--font-serif); font-size: 24px; color: #fffdf9 !important; }
        .ops-hero p { margin: 0; font-size: 13.5px; color: rgba(250,248,244,.90) !important; }
        .ops-hero-actions { display: flex; gap: 9px; flex-wrap: wrap; position: relative; z-index: 1; }

        .ops-kpi-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 13px; margin-bottom: 20px;
        }
        .ops-kpi {
            display: flex; flex-direction: column; gap: 6px;
            background: #fffdf9; border: 1px solid #e2dacb; border-top: 3px solid #0f766e;
            border-radius: 12px; padding: 15px 16px; text-decoration: none;
            transition: all .18s; box-shadow: 0 2px 6px rgba(28,25,23,.04);
        }
        .ops-kpi:hover { transform: translateY(-3px); border-color: #0f766e; box-shadow: 0 10px 22px -10px rgba(15,118,110,.26); }
        .ops-kpi.is-danger { border-top-color: #b91c1c; }
        .ops-kpi.is-accent { border-top-color: #c2410c; }
        .ops-kpi-top { display: flex; align-items: center; justify-content: space-between; }
        .ops-kpi-label { font-size: 12px; font-weight: 600; color: #57534e; }
        .ops-kpi-ico {
            width: 30px; height: 30px; border-radius: 8px;
            background: #e3f1ee; color: #115e59;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .ops-kpi.is-danger .ops-kpi-ico { background: #fde8e8; color: #991b1b; }
        .ops-kpi.is-accent .ops-kpi-ico { background: #f9eadf; color: #c2410c; }
        .ops-kpi-num { font-family: var(--font-serif); font-size: 27px; font-weight: 700; color: #0b3f3c; line-height: 1.1; }
        .ops-kpi.is-danger .ops-kpi-num { color: #991b1b; }
        .ops-kpi.is-accent .ops-kpi-num { color: #c2410c; font-size: 21px; }
        .ops-kpi-cta { font-size: 11.5px; font-weight: 600; color: #0f766e; }

        .ops-two { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 18px; margin-bottom: 20px; }
        .ops-panel {
            background: #fffdf9; border: 1px solid #e2dacb; border-radius: 13px;
            padding: 18px 20px; box-shadow: 0 2px 8px rgba(28,25,23,.04);
        }
        .ops-panel-head {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #ece6d9;
        }
        .ops-panel-head h3 { margin: 0; font-family: var(--font-serif); font-size: 17px; color: #0b3f3c; }
        .ops-panel-head a { font-size: 12px; font-weight: 600; color: #0f766e; }

        .ops-queue-list { display: flex; flex-direction: column; gap: 9px; }
        .ops-queue-item {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 12px 14px; border-radius: 10px;
            background: #faf8f4; border: 1px solid #ece6d9; transition: all .16s;
        }
        .ops-queue-item:hover { background: #e3f1ee; border-color: #0f766e; }
        .ops-queue-item strong { display: block; font-size: 13.5px; color: #1c1917; }
        .ops-queue-item span { font-size: 12px; color: #8c8277; }
        .ops-queue-badge {
            min-width: 34px; height: 28px; padding: 0 10px; border-radius: 999px;
            background: #e3f1ee; color: #115e59; font-weight: 700; font-size: 13px;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .ops-queue-badge.is-hot { background: #fde8e8; color: #991b1b; }

        .ops-mini-stats {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px;
        }
        .ops-mini-stat {
            background: #faf8f4; border: 1px solid #ece6d9; border-radius: 10px; padding: 12px 14px; text-align: center;
        }
        .ops-mini-stat b { display: block; font-family: var(--font-serif); font-size: 22px; color: #0f766e; }
        .ops-mini-stat span { font-size: 12px; color: #57534e; }

        @media (max-width: 1024px) {
            .ops-two { grid-template-columns: 1fr; }
            .ops-mini-stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 850px) {
            .bs-admin-shell { grid-template-columns: 1fr; }
            .bs-admin-sidebar { position: relative; width: 100%; height: auto; padding: 14px; }
            .bs-admin-sidebar nav.bs-admin-menu { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 4px; }
            .bs-admin-side-foot { display: none; }
            main.bs-admin-content { padding: 18px 14px !important; }
            .bs-admin-topbar { padding: 10px 14px; }
        }
        @media (max-width: 480px) {
            .bs-admin-sidebar nav.bs-admin-menu { grid-template-columns: 1fr; }
            .ops-hero { padding: 18px; }
            .ops-mini-stats { grid-template-columns: 1fr 1fr; }
        }
    </style>
    <?php if ($is_admin) require __DIR__ . '/admin_ui.php'; ?>
</head>

<body class="<?= $is_admin ? 'bs-admin-body' : '' ?>">

<?php if ($is_admin): ?>

<div class="bs-admin-shell">

    <aside class="bs-admin-sidebar">
        <a class="bs-admin-brand" href="<?= BASE ?>/<?= $la_nv_ ? 'nhan_vien' : 'admin' ?>/index.php">
            <span class="bs-admin-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H10a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H4.5A2.5 2.5 0 0 0 2 19.5z"/>
                    <path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H14a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h5.5a2.5 2.5 0 0 1 2.5 2.5z"/>
                </svg>
            </span>
            <span class="bs-admin-brand-text">
                BOOK SHOP
                <small><?= $la_nv_ ? 'NHÂN VIÊN' : 'QUẢN TRỊ VIÊN' ?></small>
            </span>
        </a>

        <div class="bs-admin-divider"></div>

        <nav class="bs-admin-menu">
            <?php foreach ($admin_groups as $g_):
                $first_ = array_key_first($g_[2]);
                $active_ = $admin_group_hien_tai === $g_; ?>
                <a class="bs-admin-link <?= $active_ ? 'active' : '' ?>" href="<?= BASE ?>/<?= $first_ ?>">
                    <span class="bs-admin-icon"><?= $g_[1] ?></span>
                    <?= e($g_[0]) ?>
                    <?php if (!empty($g_[3])): ?><span class="bs-admin-badge"><?= (int)$g_[3] ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="bs-admin-side-foot">
            <span class="bs-admin-side-avatar"><?= e($firstCharAd) ?></span>
            <div class="bs-admin-side-meta">
                <strong><?= e($me['ho_ten'] ?? 'Quản trị') ?></strong>
                <span><?= $la_nv_ ? 'Nhân viên vận hành' : 'Quản trị hệ thống' ?></span>
            </div>
        </div>
    </aside>

    <div class="bs-admin-main">
        <header class="bs-admin-topbar">
            <div class="bs-admin-topbar-title"><?= $la_nv_ ? 'Không gian làm việc Nhân viên' : 'Trung tâm quản trị BOOK SHOP' ?></div>
            <div class="bs-admin-user">
                <a class="bs-admin-pill" href="<?= BASE ?>/index.php">Trang mua sắm</a>
                <a class="bs-admin-logout" href="<?= BASE ?>/auth/dang_xuat.php">Đăng xuất</a>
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
<main>
<?php endif; ?>