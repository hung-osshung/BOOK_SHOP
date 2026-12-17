
<?php
// NOTE: Gọi backend để lấy danh sách sách điện tử trong thư viện.
// NOTE: Hưng phụ trách truy vấn dữ liệu từ bảng thu_vien và các bảng liên quan.
require_once __DIR__ . '/../../backend/nguoi_mua/thu_vien.php';

// NOTE: Nạp header giao diện chung do Giao phụ trách.
require __DIR__ . '/../layout/header.php';

// NOTE: FRONTEND - khởi tạo giá trị mặc định để tránh lỗi khi backend chưa trả dữ liệu.
$loi = $loi ?? null;
$dsThuVien = $dsThuVien ?? [];
?>

<!-- NOTE: FRONTEND - container chính của trang thư viện sách điện tử. -->
<div class="container py-4">
    <h2>Thư viện sách điện tử</h2>
    <p>Danh sách sách điện tử bạn đã mua.</p>

    <!-- NOTE: FRONTEND - hiển thị thông báo lỗi do backend cung cấp. -->
    <?php if ($loi): ?>
        <div class="alert alert-danger">
            <?= e($loi) ?>
        </div>

    <!-- NOTE: FRONTEND - hiển thị trạng thái khi thư viện chưa có sách. -->
    <?php elseif (empty($dsThuVien)): ?>
        <div class="alert alert-info">
            Bạn chưa có sách điện tử nào trong thư viện.
        </div>

    <?php else: ?>

        <!-- NOTE: FRONTEND - bố trí danh sách sách theo dạng lưới Bootstrap. -->
        <div class="row">

            <!-- NOTE: FRONTEND - lặp qua danh sách sách do backend cung cấp. -->
            <?php foreach ($dsThuVien as $sach): ?>

                <?php
                // NOTE: FRONTEND - xác định trạng thái để hiển thị nút tải sách.
                // NOTE: Đây chỉ là điều kiện hiển thị giao diện.
                // NOTE: Backend Hưng vẫn phải tự xác minh quyền tải khi người dùng truy cập file.
                $duocTai = (
                    ($sach['trang_thai_tt'] ?? '') === 'da_thanh_toan'
                    && (int) ($sach['cho_tai_xuong'] ?? 0) === 1
                );
                ?>

                <!-- NOTE: FRONTEND - mỗi sách được hiển thị trong một thẻ Bootstrap. -->
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">

                            <!-- NOTE: FRONTEND - hiển thị tên sách. -->
                            <h5 class="card-title">
                                <?= e($sach['ten'] ?? '') ?>
                            </h5>

                            <!-- NOTE: FRONTEND - hiển thị tên tác giả. -->
                            <p>
                                Tác giả:
                                <?= e($sach['tac_gia'] ?? 'Chưa cập nhật') ?>
                            </p>

                            <!-- NOTE: FRONTEND - hiển thị nhà xuất bản. -->
                            <p>
                                Nhà xuất bản:
                                <?= e($sach['nha_xuat_ban'] ?? 'Chưa cập nhật') ?>
                            </p>

                            <!-- NOTE: FRONTEND - hiển thị ngày mua sách. -->
                            <p>
                                Ngày mua:
                                <?= e($sach['ngay_mua'] ?? '') ?>
                            </p>

                            <!-- NOTE: FRONTEND - hiển thị nút tải hoặc trạng thái chưa thể tải. -->
                            <?php if ($duocTai): ?>
                                <a
                                    class="btn btn-primary"
                                    href="<?= BASE ?>/nguoi_mua/tai_file.php?id=<?= (int) $sach['phien_ban_id'] ?>"
                                >
                                    Tải sách
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary" disabled>
                                    Chưa thể tải
                                </button>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- NOTE: FRONTEND - nạp footer giao diện chung do Giao phụ trách. -->
<?php require __DIR__ . '/../layout/footer.php'; ?>
