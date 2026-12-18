
<?php
// NOTE: Kết nối file khởi tạo hệ thống để sử dụng session, cấu hình và các hàm chung.
require_once __DIR__ . '/../../backend/core/app.php';

// NOTE: Yêu cầu người dùng đăng nhập với vai trò người mua hoặc người bán mới được truy cập.
yeu_cau_vai_tro(['nguoi_mua', 'nguoi_ban']);

// NOTE: Nạp header giao diện chung của website.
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
</style>

<!-- NOTE: Nội dung chính của trang trò chuyện -->
<div class="chat-page">

    <!-- NOTE: Tiêu đề chức năng chat -->
    <h2>Trò chuyện</h2>

    <!-- NOTE: Bố cục tổng thể gồm danh sách hội thoại và khung nhắn tin -->
    <div class="chat-layout">

        <!-- NOTE: Khu vực danh sách các cuộc trò chuyện -->
        <aside class="chat-sidebar">

            <h3>Tin nhắn</h3>

            <!-- NOTE: Ô tìm kiếm cuộc trò chuyện.
                 Hiện đang disabled vì chức năng tìm kiếm chưa được triển khai. -->
            <input
                type="search"
                class="chat-search"
                placeholder="Tìm cuộc trò chuyện..."
                disabled
            >

            <!-- NOTE: Hiển thị thông báo khi danh sách hội thoại đang trống -->
            <div class="chat-empty">
                Chưa có cuộc trò chuyện.
            </div>
        </aside>

        <!-- NOTE: Khu vực nội dung hội thoại -->
        <section class="chat-main">

            <!-- NOTE: Phần tiêu đề của hội thoại đang chọn -->
            <div class="chat-header">
                <h3>Hội thoại</h3>
            </div>

            <!-- NOTE: Thông báo hướng dẫn khi chưa chọn cuộc trò chuyện -->
            <div class="chat-content">
                <p>
                    Chọn một cuộc trò chuyện để xem tin nhắn.
                    <br>
                    Chức năng nhắn tin đang được phát triển.
                </p>
            </div>

            <!-- NOTE: Form nhập và gửi tin nhắn.
                 Hiện chưa hoạt động vì chưa có chức năng xử lý gửi tin. -->
            <form class="chat-form" onsubmit="return false;">

                <!-- NOTE: Ô nhập nội dung tin nhắn, tạm khóa -->
                <input
                    type="text"
                    placeholder="Nhập tin nhắn..."
                    disabled
                >

                <!-- NOTE: Nút gửi tin nhắn, tạm khóa -->
                <button type="button" disabled>
                    Gửi
                </button>
            </form>
        </section>
    </div>
</div>

<!-- NOTE: Nạp footer giao diện chung của website -->
<?php require __DIR__ . '/../layout/footer.php'; ?>
