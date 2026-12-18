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
$phi_san_thang = (float)q("SELECT COALESCE(SUM(phi_san),0) FROM don_hang WHERE trang_thai = 'hoan_thanh' AND ngay_hoan_thanh >= DATE_FORMAT(CURDATE(), '%Y-%m-01')")->fetchColumn();
$bao_cao = (int)q("SELECT COUNT(*) FROM bao_cao WHERE trang_thai = 'cho_xu_ly'")->fetchColumn();

require __DIR__ . '/../layout/header_admin.php';
?>

<div class="ad-page">
    <!-- ========== HERO CHÀO MỪNG ========== -->
    <section class="ops-hero">
        <div class="ops-hero-text">
            <span class="ops-kicker">Trung tâm điều hành &middot; <?= date('d/m/Y') ?></span>
            <h2>Xin chào, <?= e($me['ho_ten'] ?? 'Quản trị viên') ?></h2>
            <p>Hiện có <strong><?= $cho_duyet_sach ?></strong> sách, <strong><?= $cho_duyet_shop ?></strong> cửa hàng và <strong><?= $bao_cao ?></strong> báo cáo đang chờ kiểm duyệt.</p>
        </div>
        <div class="ops-hero-actions">
            <a class="btn btn-parchment btn-sm" href="<?= BASE ?>/admin/duyet_san_pham.php">Duyệt sản phẩm</a>
            <a class="btn btn-outline-light btn-sm" href="<?= BASE ?>/admin/shop.php?trang_thai=cho_duyet">Duyệt Shop</a>
            <a class="btn btn-outline-light btn-sm" href="<?= BASE ?>/admin/thong_ke.php">Thống kê</a>
        </div>
    </section>

    <!-- ========== KPI TOÀN HỆ THỐNG (MỌI Ô ĐỀU NHẤN ĐƯỢC) ========== -->
    <div class="ops-kpi-grid">
        <a class="ops-kpi" href="<?= BASE ?>/admin/nguoi_dung.php">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Người dùng</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= $nguoi_dung ?></div>
            <span class="ops-kpi-cta">Quản lý →</span>
        </a>

        <a class="ops-kpi" href="<?= BASE ?>/admin/shop.php">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Cửa hàng</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l2-5h14l2 5"/><path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= $shop ?></div>
            <span class="ops-kpi-cta">Xem danh sách →</span>
        </a>

        <a class="ops-kpi" href="<?= BASE ?>/admin/san_pham.php">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Đầu sách</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= $sach ?></div>
            <span class="ops-kpi-cta">Tất cả sách →</span>
        </a>

        <a class="ops-kpi" href="<?= BASE ?>/admin/danh_muc.php">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Danh mục</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= $danh_muc ?></div>
            <span class="ops-kpi-cta">Chỉnh sửa →</span>
        </a>

        <a class="ops-kpi" href="<?= BASE ?>/admin/thong_ke.php">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Đơn hàng</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= $don_hang ?></div>
            <span class="ops-kpi-cta">Xem chi tiết →</span>
        </a>

        <a class="ops-kpi is-accent" href="<?= BASE ?>/admin/thong_ke.php">
            <div class="ops-kpi-top">
                <span class="ops-kpi-label">Phí sàn tháng</span>
                <span class="ops-kpi-ico"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <div class="ops-kpi-num"><?= tien($phi_san_thang) ?></div>
            <span class="ops-kpi-cta">Báo cáo doanh thu →</span>
        </a>
    </div>

    <!-- ========== 2 CỘT: HÀNG ĐỢI KIỂM DUYỆT & LỐI TẮT QUẢN TRỊ ========== -->
    <div class="ops-two">
        <section class="ops-panel">
            <div class="ops-panel-head">
                <h3>Hàng đợi cần xử lý</h3>
                <a href="<?= BASE ?>/admin/duyet_san_pham.php">Mở duyệt →</a>
            </div>
            <div class="ops-queue-list">
                <a class="ops-queue-item" href="<?= BASE ?>/admin/duyet_san_pham.php">
                    <div>
                        <strong>Sản phẩm chờ duyệt</strong>
                        <span>Kiểm tra thông tin, giá bán và ảnh bìa</span>
                    </div>
                    <span class="ops-queue-badge <?= $cho_duyet_sach > 0 ? 'is-hot' : '' ?>"><?= $cho_duyet_sach ?></span>
                </a>
                <a class="ops-queue-item" href="<?= BASE ?>/admin/shop.php?trang_thai=cho_duyet">
                    <div>
                        <strong>Cửa hàng chờ duyệt</strong>
                        <span>Xác minh hồ sơ mở Shop mới</span>
                    </div>
                    <span class="ops-queue-badge <?= $cho_duyet_shop > 0 ? 'is-hot' : '' ?>"><?= $cho_duyet_shop ?></span>
                </a>
                <a class="ops-queue-item" href="<?= BASE ?>/admin/bao_cao.php?trang_thai=cho_xu_ly">
                    <div>
                        <strong>Báo cáo vi phạm</strong>
                        <span>Xem xét khiếu nại và phản ánh người dùng</span>
                    </div>
                    <span class="ops-queue-badge <?= $bao_cao > 0 ? 'is-hot' : '' ?>"><?= $bao_cao ?></span>
                </a>
                <a class="ops-queue-item" href="<?= BASE ?>/admin/danh_gia.php">
                    <div>
                        <strong>Đánh giá sản phẩm</strong>
                        <span>Tổng cộng <?= $danh_gia ?> đánh giá trên toàn sàn</span>
                    </div>
                    <span class="ops-queue-badge"><?= $danh_gia ?></span>
                </a>
            </div>
        </section>

        <section class="ops-panel">
            <div class="ops-panel-head">
                <h3>Truy cập nhanh</h3>
                <a href="<?= BASE ?>/admin/cau_hinh.php">Cấu hình →</a>
            </div>
            <div class="ad-quick-grid">
                <a class="ad-quick-tile" href="<?= BASE ?>/admin/nhan_vien.php"><strong>Quản lý nhân viên</strong><span>Tài khoản &amp; phân quyền →</span></a>
                <a class="ad-quick-tile" href="<?= BASE ?>/admin/giao_viec.php"><strong>Giao việc</strong><span>Phân công hằng ngày →</span></a>
                <a class="ad-quick-tile" href="<?= BASE ?>/admin/banner.php"><strong>Banner trang chủ</strong><span>Hình ảnh quảng bá →</span></a>
                <a class="ad-quick-tile" href="<?= BASE ?>/admin/khieu_nai.php"><strong>Khiếu nại</strong><span>Giải quyết tranh chấp →</span></a>
                <a class="ad-quick-tile" href="<?= BASE ?>/admin/cau_hinh.php"><strong>Cấu hình sàn</strong><span>Thiết lập phí &amp; quy định →</span></a>
                <a class="ad-quick-tile" href="<?= BASE ?>/nhan_vien/ho_tro.php"><strong>Hỗ trợ người dùng</strong><span>Trả lời yêu cầu →</span></a>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>