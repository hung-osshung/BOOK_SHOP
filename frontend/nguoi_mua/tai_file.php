
<?php
// NOTE: Nạp core của hệ thống để sử dụng session, hàm chung và kiểm tra quyền.
// NOTE: Đây là phần tích hợp core, không phải Hồng tự viết backend.
require_once __DIR__ . '/../../backend/nguoi_mua/tai_file.php';

// NOTE: Kiểm tra quyền người mua hoặc người bán được truy cập trang.
// NOTE: Hàm kiểm tra quyền do Hưng phụ trách trong backend/core/auth.php.

// NOTE: Nạp header giao diện chung do Giao phụ trách.
require __DIR__ . '/../layout/header.php';
?>

<style>
/* NOTE: CSS FRONTEND - giới hạn chiều rộng và căn giữa trang tải file. */
.tai-file-page {
    max-width: 1050px;
    margin: 35px auto;
    padding: 0 16px;
}

.tai-file-page h2 {
    color: #243b53;
    margin-bottom: 10px;
}

/* NOTE: CSS FRONTEND - mô tả chức năng trang. */
.tai-file-desc {
    color: #64748b;
    margin-bottom: 24px;
}

/* NOTE: CSS FRONTEND - khu vực hiển thị khi chưa có tài liệu. */
.tai-file-empty {
    padding: 40px 20px;
    text-align: center;
    background: #f8fafc;
    border-radius: 10px;
    color: #64748b;
}

/* NOTE: CSS FRONTEND - khung lưu ý về quyền tải tài liệu. */
.tai-file-note {
    padding: 14px;
    background: #eff6ff;
    color: #1e40af;
    border-radius: 8px;
}
</style>

<!-- NOTE: FRONTEND - nội dung chính của trang tải sách điện tử. -->
<div class="tai-file-page">
    <h2>Tải sách điện tử</h2>

    <p class="tai-file-desc">
        Danh sách sách điện tử bạn đã mua và có quyền tải xuống.
    </p>

    <!-- NOTE: FRONTEND - trạng thái giao diện khi danh sách tài liệu trống.
         NOTE: Khi tích hợp backend, Hưng cần cung cấp danh sách tài liệu đủ điều kiện tải. -->
    <?php if (!empty($dsTai)): ?>
        <?php foreach ($dsTai as $s): ?>
            <div class="tai-file-note" style="margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
                <span><strong><?= e($s['ten']) ?></strong><?php if (!empty($s['tac_gia'])): ?> — <?= e($s['tac_gia']) ?><?php endif; ?></span>
                <a href="<?= e(BASE) ?>/nguoi_mua/tai_file.php?id=<?= (int) $s['phien_ban_id'] ?>"
                   style="padding:8px 16px;border-radius:7px;background:#2563eb;color:#fff;text-decoration:none">⬇ Tải xuống</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
    <div class="tai-file-empty">
        <h3>Chưa có tài liệu tải xuống</h3>
        <p>
            Khi bạn mua sách điện tử thành công,
            tài liệu sẽ xuất hiện tại đây.
        </p>
    </div>
    <?php endif; ?>

    <!-- NOTE: FRONTEND - thông báo quy định tải tài liệu cho người dùng. -->
    <div class="tai-file-note" style="margin-top:20px;">
        <strong>Lưu ý:</strong>
        Chỉ những sách điện tử đã mua thành công mới được phép tải xuống.
    </div>
</div>

<!-- NOTE: FRONTEND - nạp footer giao diện chung do Giao phụ trách. -->
<?php require __DIR__ . '/../layout/footer.php'; ?>
