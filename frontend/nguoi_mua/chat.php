<?php
require_once __DIR__ . '/../../backend/nguoi_mua/chat.php';
$pageTitle = 'Tin nhắn - BOOK SHOP';
require __DIR__ . '/../layout/header.php';
?>
<style>
/* NOTE: Khung chính của trang trò chuyện */
.chat-page {
    max-width: 1100px;
    margin: 30px auto;
    padding: 20px;
}

/* NOTE: Định dạng tiêu đề trang */
.chat-page h2 {
    margin-bottom: 20px;
}

/* NOTE: Chia giao diện thành hai khu vực: danh sách chat và nội dung hội thoại */
.chat-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    min-height: 520px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
}

/* NOTE: Khu vực bên trái hiển thị danh sách cuộc trò chuyện */
.chat-sidebar {
    border-right: 1px solid #e5e7eb;
    padding: 18px;
    background: #f9fafb;
}

/* NOTE: Định dạng tiêu đề trong khu vực chat */
.chat-sidebar h3,
.chat-main h3 {
    margin-top: 0;
}

/* NOTE: Ô tìm kiếm cuộc trò chuyện */
.chat-search {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 7px;
    box-sizing: border-box;
    margin-bottom: 15px;
}

/* NOTE: Thông báo khi chưa có cuộc trò chuyện */
.chat-empty {
    color: #777;
    text-align: center;
    padding: 25px 10px;
}

/* NOTE: Khu vực bên phải hiển thị nội dung hội thoại */
.chat-main {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

/* NOTE: Phần đầu hội thoại, hiển thị tên người đang trò chuyện */
.chat-header {
    padding: 18px;
    border-bottom: 1px solid #e5e7eb;
}

/* NOTE: Khu vực hiển thị nội dung tin nhắn */
.chat-content {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
    color: #777;
    text-align: center;
}

/* NOTE: Khu vực nhập và gửi tin nhắn */
.chat-form {
    display: flex;
    gap: 10px;
    padding: 15px;
    border-top: 1px solid #e5e7eb;
}

/* NOTE: Ô nhập nội dung tin nhắn */
.chat-form input {
    flex: 1;
    min-width: 0;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
}

/* NOTE: Nút gửi tin nhắn */
.chat-form button {
    padding: 10px 18px;
    border: none;
    border-radius: 7px;
    background: #2563eb;
    color: white;
    cursor: pointer;
}

/* NOTE: Điều chỉnh giao diện trên điện thoại và màn hình nhỏ */
@media (max-width: 650px) {
    /* NOTE: Chuyển hai khu vực thành bố cục một cột */
    .chat-layout {
        grid-template-columns: 1fr;
    }

    /* NOTE: Chuyển đường viền sidebar xuống phía dưới */
    .chat-sidebar {
        border-right: none;
        border-bottom: 1px solid #e5e7eb;
    }

    /* NOTE: Đảm bảo khu vực hội thoại có chiều cao tối thiểu */
    .chat-main {
        min-height: 350px;
    }
}

.chat-conv{display:block;padding:10px 12px;border-radius:8px;text-decoration:none;color:#111;margin-bottom:6px;background:#fff;border:1px solid #e5e7eb}
.chat-conv.active{border-color:#2563eb;background:#eff6ff}
.chat-conv small{display:block;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.chat-conv b.badge{float:right;background:#dc2626;color:#fff;border-radius:10px;padding:0 7px;font-size:12px}
.chat-msgs{flex:1;padding:16px;overflow-y:auto;max-height:420px;display:flex;flex-direction:column;gap:8px;background:#f8fafc}
.msg{max-width:72%;padding:9px 13px;border-radius:14px;background:#fff;border:1px solid #e5e7eb;word-break:break-word}
.msg.me{align-self:flex-end;background:#2563eb;color:#fff;border-color:#2563eb}
.msg time{display:block;font-size:11px;opacity:.65;margin-top:3px}
.chat-flash{padding:10px 14px;border-radius:8px;background:#fee2e2;color:#991b1b;margin-bottom:12px}
</style>
<div class="chat-page">
    <h2>Trò chuyện</h2>
    <?php if ($m = flash_get('error')): ?><div class="chat-flash"><?= e($m) ?></div><?php endif; ?>
    <div class="chat-layout">
        <aside class="chat-sidebar">
            <h3>Tin nhắn</h3>
            <?php if (empty($dsHoiThoai)): ?>
                <div class="chat-empty">Chưa có cuộc trò chuyện.<br>Vào trang sản phẩm và bấm "Chat với Shop".</div>
            <?php endif; ?>
            <?php foreach ($dsHoiThoai as $c): ?>
                <a class="chat-conv <?= $hoiThoai && (int) $hoiThoai['id'] === (int) $c['id'] ? 'active' : '' ?>"
                   href="<?= e(BASE) ?>/nguoi_mua/chat.php?hoi_thoai=<?= (int) $c['id'] ?>">
                    <?php if ((int) $c['chua_doc'] > 0): ?><b class="badge"><?= (int) $c['chua_doc'] ?></b><?php endif; ?>
                    <strong><?= e($c['ten_shop']) ?></strong>
                    <small><?= e($c['tin_cuoi'] ?? 'Chưa có tin nhắn') ?></small>
                </a>
            <?php endforeach; ?>
        </aside>
        <section class="chat-main">
            <?php if (!$hoiThoai): ?>
                <div class="chat-header"><h3>Hội thoại</h3></div>
                <div class="chat-content"><p>Chọn một cuộc trò chuyện để xem tin nhắn.</p></div>
            <?php else: ?>
                <div class="chat-header"><h3>🏪 <?= e($hoiThoai['ten_shop']) ?></h3></div>
                <div class="chat-msgs" id="chatMsgs">
                    <?php if (!$tinNhan): ?><p style="color:#777;text-align:center">Hãy gửi lời chào đầu tiên 👋</p><?php endif; ?>
                    <?php foreach ($tinNhan as $t): ?>
                        <div class="msg <?= (int) $t['nguoi_gui_id'] === (int) $u['id'] ? 'me' : '' ?>">
                            <?= nl2br(e($t['noi_dung'])) ?>
                            <time><?= e(date('d/m H:i', strtotime($t['ngay_tao']))) ?></time>
                        </div>
                    <?php endforeach; ?>
                </div>
                <form class="chat-form" method="post">
                    <?= csrf() ?>
                    <input type="hidden" name="hoi_thoai_id" value="<?= (int) $hoiThoai['id'] ?>">
                    <input type="text" name="noi_dung" placeholder="Nhập tin nhắn..." maxlength="2000" required autocomplete="off">
                    <button type="submit">Gửi</button>
                </form>
                <script>var b=document.getElementById('chatMsgs');if(b)b.scrollTop=b.scrollHeight;</script>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
