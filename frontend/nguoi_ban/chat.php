
<?php
require __DIR__ . '/../../backend/nguoi_ban/chat.php';

$pageTitle = 'Tin nhắn và đánh giá khách hàng — BOOK SHOP';

require __DIR__ . '/../layout/header.php';

$tabHienTai = ($_GET['tab'] ?? 'tin_nhan') === 'danh_gia'
    ? 'danh_gia'
    : 'tin_nhan';

$thongBaoThanhCong = isset($_GET['thanh_cong']);
$loiPhanHoi = ($_GET['loi'] ?? '') === 'trong';
?>

<style>
.chat-page {
    padding: 24px 0 40px;
}

.chat-heading {
    margin-bottom: 20px;
}

.chat-heading h2 {
    margin: 0 0 6px;
    font-size: 25px;
    color: #222;
}

.chat-heading p {
    margin: 0;
    color: #777;
    font-size: 14px;
}

/* TAB */
.chat-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 18px;
    border-bottom: 1px solid #eee;
}

.chat-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 12px 18px;
    color: #666;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    border-bottom: 3px solid transparent;
    margin-bottom: -1px;
}

.chat-tab:hover {
    color: #e95d2a;
}

.chat-tab.active {
    color: #e95d2a;
    border-bottom-color: #e95d2a;
}

.chat-tab-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 20px;
    background: #f1f1f1;
    color: #666;
    font-size: 11px;
}

.chat-tab.active .chat-tab-count {
    background: #fff0e9;
    color: #e95d2a;
}

/* CHAT */
.chat-container {
    display: grid;
    grid-template-columns: 320px minmax(0, 1fr);
    height: 650px;
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 12px;
    overflow: hidden;
}

.chat-sidebar {
    border-right: 1px solid #eee;
    overflow-y: auto;
}

.chat-sidebar-title {
    padding: 18px;
    border-bottom: 1px solid #eee;
    font-size: 17px;
    font-weight: 700;
}

.chat-conversation {
    display: flex;
    gap: 12px;
    padding: 15px;
    text-decoration: none;
    color: inherit;
    border-bottom: 1px solid #f2f2f2;
    transition: background .2s;
}

.chat-conversation:hover {
    background: #f8f9fa;
}

.chat-conversation.active {
    background: #fff3ed;
}

.chat-avatar {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #eee;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.chat-conversation-info {
    flex: 1;
    min-width: 0;
}

.chat-conversation-top {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 5px;
}

.chat-customer-name {
    font-weight: 600;
    font-size: 14px;
    color: #222;
}

.chat-time {
    color: #999;
    font-size: 11px;
    white-space: nowrap;
}

.chat-last-message {
    color: #888;
    font-size: 13px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.chat-unread {
    display: inline-flex;
    min-width: 19px;
    height: 19px;
    align-items: center;
    justify-content: center;
    padding: 0 5px;
    margin-top: 5px;
    border-radius: 20px;
    background: #e74c3c;
    color: #fff;
    font-size: 11px;
}

.chat-main {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.chat-main-header {
    padding: 17px 20px;
    border-bottom: 1px solid #eee;
    font-weight: 700;
    font-size: 16px;
}

.chat-main-header small {
    display: block;
    margin-top: 4px;
    font-size: 12px;
    font-weight: 400;
    color: #888;
}

.chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f8f9fb;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.chat-message-row {
    display: flex;
    flex-direction: column;
    max-width: 75%;
    align-self: flex-start;
}

.chat-message-row.mine {
    align-self: flex-end;
}

.chat-message-sender {
    font-size: 11px;
    color: #999;
    margin-bottom: 4px;
}

.chat-message-bubble {
    padding: 11px 14px;
    border-radius: 12px;
    background: #fff;
    border: 1px solid #eee;
    color: #333;
    font-size: 14px;
    line-height: 1.5;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
}

.chat-message-row.mine .chat-message-bubble {
    background: #e95d2a;
    color: #fff;
    border-color: #e95d2a;
}

.chat-message-time {
    margin-top: 5px;
    font-size: 10px;
    color: #aaa;
}

.chat-message-row.mine .chat-message-time {
    text-align: right;
}

.chat-input-area {
    padding: 15px;
    border-top: 1px solid #eee;
    background: #fff;
}

.chat-input-form {
    display: flex;
    gap: 10px;
}

.chat-input-form textarea {
    flex: 1;
    min-width: 0;
    min-height: 44px;
    max-height: 120px;
    resize: vertical;
    padding: 11px 13px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    font-family: inherit;
    font-size: 14px;
}

.chat-input-form textarea:focus {
    border-color: #e95d2a;
}

.chat-send-button {
    padding: 0 22px;
    border: none;
    border-radius: 8px;
    background: #e95d2a;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
}

.chat-send-button:hover {
    background: #d94c1b;
}

.chat-empty {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: #999;
    text-align: center;
    padding: 25px;
}

.chat-empty-icon {
    font-size: 42px;
    margin-bottom: 12px;
}

.chat-no-conversation {
    padding: 30px 15px;
    color: #999;
    text-align: center;
    font-size: 14px;
}

/* ĐÁNH GIÁ */
.review-container {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 12px;
    padding: 20px;
}

.review-summary {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
}

.review-summary-item {
    color: #666;
    font-size: 14px;
}

.review-summary-item strong {
    color: #222;
    font-size: 20px;
}

.review-card {
    padding: 20px 0;
    border-top: 1px solid #eee;
}

.review-card:first-of-type {
    border-top: none;
}

.review-card-header {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 10px;
}

.review-customer {
    font-weight: 700;
    color: #333;
    font-size: 14px;
}

.review-date {
    color: #999;
    font-size: 12px;
}

.review-product {
    margin-bottom: 8px;
    color: #777;
    font-size: 13px;
}

.review-stars {
    color: #f5a623;
    letter-spacing: 2px;
    font-size: 17px;
    margin-bottom: 9px;
}

.review-content {
    color: #444;
    font-size: 14px;
    line-height: 1.6;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.review-reply-box {
    margin-top: 15px;
    padding: 14px;
    background: #fff8f4;
    border-left: 3px solid #e95d2a;
    border-radius: 5px;
}

.review-reply-title {
    color: #d94c1b;
    font-weight: 700;
    font-size: 13px;
    margin-bottom: 8px;
}

.review-reply-content {
    color: #444;
    font-size: 14px;
    line-height: 1.6;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.review-reply-form {
    margin-top: 14px;
}

.review-reply-form textarea {
    display: block;
    width: 100%;
    min-height: 85px;
    resize: vertical;
    padding: 11px 13px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    font-family: inherit;
    font-size: 14px;
    box-sizing: border-box;
}

.review-reply-form textarea:focus {
    border-color: #e95d2a;
}

.review-reply-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 9px;
}

.review-reply-button {
    padding: 10px 18px;
    border: none;
    border-radius: 7px;
    background: #e95d2a;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
}

.review-reply-button:hover {
    background: #d94c1b;
}

.review-empty {
    padding: 55px 20px;
    text-align: center;
    color: #999;
}

.review-alert {
    padding: 12px 15px;
    margin-bottom: 15px;
    border-radius: 7px;
    font-size: 14px;
}

.review-alert.success {
    color: #237a45;
    background: #eaf7ef;
}

.review-alert.error {
    color: #b33b2e;
    background: #fff0ee;
}

@media (max-width: 768px) {
    .chat-container {
        grid-template-columns: 1fr;
        height: auto;
        min-height: 600px;
    }

    .chat-sidebar {
        max-height: 250px;
        border-right: none;
        border-bottom: 1px solid #eee;
    }

    .chat-main {
        min-height: 500px;
    }

    .chat-message-row {
        max-width: 90%;
    }

    .review-container {
        padding: 15px;
    }

    .chat-tab {
        padding: 11px 12px;
    }
}
</style>

<div class="chat-page">

    <div class="chat-heading">
        <h2>Trao đổi với khách hàng</h2>
        <p>Quản lý tin nhắn và phản hồi đánh giá của khách hàng.</p>
    </div>

    <!-- THANH CHUYỂN TAB -->
    <div class="chat-tabs">

        <a
            href="<?= BASE ?>/nguoi_ban/chat.php?tab=tin_nhan"
            class="chat-tab <?= $tabHienTai === 'tin_nhan' ? 'active' : '' ?>"
        >
            💬 Tin nhắn
            <span class="chat-tab-count">
                <?= count($danhSachHoiThoai) ?>
            </span>
        </a>

        <a
            href="<?= BASE ?>/nguoi_ban/chat.php?tab=danh_gia"
            class="chat-tab <?= $tabHienTai === 'danh_gia' ? 'active' : '' ?>"
        >
            ⭐ Đánh giá
            <span class="chat-tab-count">
                <?= $soDanhGia ?>
            </span>
        </a>

    </div>

    <?php if ($tabHienTai === 'tin_nhan'): ?>

        <!-- TAB TIN NHẮN -->
        <div class="chat-container">

            <!-- DANH SÁCH HỘI THOẠI -->
            <div class="chat-sidebar">

                <div class="chat-sidebar-title">
                    Hội thoại (<?= count($danhSachHoiThoai) ?>)
                </div>

                <?php if (empty($danhSachHoiThoai)): ?>

                    <div class="chat-no-conversation">
                        Chưa có cuộc trò chuyện nào.
                    </div>

                <?php else: ?>

                    <?php foreach ($danhSachHoiThoai as $item): ?>
                        <?php
                        $itemId = (int)$item['id'];
                        $isActive = $itemId === $hoiThoaiId;

                        $tinCuoi = $item['tin_nhan_cuoi'] ?? '';
                        $tinCuoi = $tinCuoi !== ''
                            ? $tinCuoi
                            : 'Chưa có tin nhắn';
                        ?>

                        <a
                            class="chat-conversation <?= $isActive ? 'active' : '' ?>"
                            href="<?= BASE ?>/nguoi_ban/chat.php?tab=tin_nhan&hoi_thoai_id=<?= $itemId ?>"
                        >
                            <div class="chat-avatar">👤</div>

                            <div class="chat-conversation-info">

                                <div class="chat-conversation-top">
                                    <span class="chat-customer-name">
                                        <?= e($item['ho_ten']) ?>
                                    </span>

                                    <?php if (!empty($item['thoi_gian_cuoi'])): ?>
                                        <span class="chat-time">
                                            <?= date('H:i d/m', strtotime($item['thoi_gian_cuoi'])) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="chat-last-message">
                                    <?= e($tinCuoi) ?>
                                </div>

                                <?php if ((int)$item['so_tin_chua_doc'] > 0): ?>
                                    <span class="chat-unread">
                                        <?= (int)$item['so_tin_chua_doc'] ?>
                                    </span>
                                <?php endif; ?>

                            </div>
                        </a>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

            <!-- KHUNG CHAT -->
            <div class="chat-main">

                <?php if ($hoiThoaiDangChon): ?>

                    <div class="chat-main-header">
                        <?= e($hoiThoaiDangChon['ho_ten']) ?>

                        <small>
                            <?= e($hoiThoaiDangChon['email'] ?? '') ?>
                        </small>
                    </div>

                    <div class="chat-messages" id="chatMessages">

                        <?php if (empty($danhSachTinNhan)): ?>

                            <div class="chat-empty">
                                <div class="chat-empty-icon">💬</div>
                                <div>Chưa có tin nhắn trong cuộc trò chuyện này.</div>
                            </div>

                        <?php else: ?>

                            <?php foreach ($danhSachTinNhan as $message): ?>
                                <?php
                                $isMine = (int)$message['nguoi_gui_id'] === $nguoiBanId;
                                ?>

                                <div class="chat-message-row <?= $isMine ? 'mine' : '' ?>">

                                    <div class="chat-message-sender">
                                        <?= $isMine ? 'Bạn' : e($message['ten_nguoi_gui']) ?>
                                    </div>

                                    <div class="chat-message-bubble"><?=
                                        e($message['noi_dung'] ?? '')
                                    ?></div>

                                    <div class="chat-message-time">
                                        <?= date('H:i d/m/Y', strtotime($message['ngay_tao'])) ?>
                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                    <div class="chat-input-area">

                        <form
                            method="POST"
                            action="<?= BASE ?>/nguoi_ban/chat.php?tab=tin_nhan&hoi_thoai_id=<?= $hoiThoaiId ?>"
                            class="chat-input-form"
                        >
                            <?= csrf() ?>

                            <input
                                type="hidden"
                                name="hanh_dong"
                                value="gui_tin_nhan"
                            >

                            <input
                                type="hidden"
                                name="hoi_thoai_id"
                                value="<?= $hoiThoaiId ?>"
                            >

                            <textarea
                                name="noi_dung"
                                placeholder="Nhập tin nhắn..."
                                maxlength="5000"
                                required
                            ></textarea>

                            <button type="submit" class="chat-send-button">
                                Gửi
                            </button>
                        </form>

                    </div>

                <?php else: ?>

                    <div class="chat-empty">
                        <div class="chat-empty-icon">💬</div>
                        <div>Chọn một cuộc trò chuyện để bắt đầu nhắn tin.</div>
                    </div>

                <?php endif; ?>

            </div>
        </div>

    <?php else: ?>

        <!-- TAB ĐÁNH GIÁ -->
        <div class="review-container">

            <div class="review-summary">

                <div class="review-summary-item">
                    Tổng số đánh giá:
                    <strong><?= $soDanhGia ?></strong>
                </div>

                <div class="review-summary-item">
                    Chưa phản hồi:
                    <strong><?= $soDanhGiaChuaPhanHoi ?></strong>
                </div>

            </div>

            <?php if ($thongBaoThanhCong): ?>
                <div class="review-alert success">
                    Phản hồi đánh giá đã được lưu thành công.
                </div>
            <?php endif; ?>

            <?php if ($loiPhanHoi): ?>
                <div class="review-alert error">
                    Nội dung phản hồi không được để trống.
                </div>
            <?php endif; ?>

            <?php if (empty($danhSachDanhGia)): ?>

                <div class="review-empty">
                    <div style="font-size: 42px; margin-bottom: 12px;">⭐</div>
                    <div>Shop chưa có đánh giá nào.</div>
                </div>

            <?php else: ?>

                <?php foreach ($danhSachDanhGia as $danhGia): ?>

                    <?php
                    $daPhanHoi = trim($danhGia['phan_hoi_shop'] ?? '') !== '';
                    $soSao = max(1, min(5, (int)$danhGia['so_sao']));
                    ?>

                    <div class="review-card">

                        <div class="review-card-header">

                            <div class="review-customer">
                                👤 <?= e($danhGia['ten_nguoi_danh_gia']) ?>
                            </div>

                            <div class="review-date">
                                <?= date('H:i d/m/Y', strtotime($danhGia['ngay_tao'])) ?>
                            </div>

                        </div>

                        <div class="review-product">
                            Sản phẩm:
                            <strong><?= e($danhGia['ten_san_pham']) ?></strong>
                        </div>

                        <div class="review-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?= $i <= $soSao ? '★' : '☆' ?>
                            <?php endfor; ?>

                            <span style="color: #777; font-size: 12px; letter-spacing: 0;">
                                (<?= $soSao ?>/5)
                            </span>
                        </div>

                        <div class="review-content">
                            <?= e($danhGia['noi_dung'] ?: 'Khách hàng không để lại nội dung.') ?>
                        </div>

                        <?php if ($daPhanHoi): ?>

                            <div class="review-reply-box">
                                <div class="review-reply-title">
                                    Phản hồi hiện tại của shop
                                </div>

                                <div class="review-reply-content">
                                    <?= e($danhGia['phan_hoi_shop']) ?>
                                </div>
                            </div>

                        <?php endif; ?>

                        <form
                            method="POST"
                            action="<?= BASE ?>/nguoi_ban/chat.php?tab=danh_gia"
                            class="review-reply-form"
                        >
                            <?= csrf() ?>

                            <input
                                type="hidden"
                                name="hanh_dong"
                                value="phan_hoi_danh_gia"
                            >

                            <input
                                type="hidden"
                                name="danh_gia_id"
                                value="<?= (int)$danhGia['id'] ?>"
                            >

                            <textarea
                                name="phan_hoi_shop"
                                maxlength="2000"
                                placeholder="Nhập phản hồi của shop..."
                                required
                            ><?= e($danhGia['phan_hoi_shop'] ?? '') ?></textarea>

                            <div class="review-reply-actions">
                                <button
                                    type="submit"
                                    class="review-reply-button"
                                >
                                    <?= $daPhanHoi ? 'Cập nhật phản hồi' : 'Gửi phản hồi' ?>
                                </button>
                            </div>

                        </form>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatMessages = document.getElementById('chatMessages');

    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
});
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
