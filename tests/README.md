# Bộ Test Toàn Diện Backend — BOOK_SHOP (Unit + Integration + HTTP)

Bộ test thuần PHP (không cần Composer / PHPUnit) phủ **toàn bộ 4 đối tượng** (**Người mua, Người bán, Nhân viên, Admin**) cộng thêm **Core, Auth, Public, Tài khoản** và **kiểm tra phân quyền HTTP**.

## 1. Chạy ngay (Unit Test — không cần tạo thêm DB)

1. Giải nén thư mục `tests/` vào gốc dự án:
   ```text
   C:\xampp\htdocs\BOOK_SHOP\tests\
   ```
2. Chạy lệnh:
   ```bash
   C:\xampp\php\php.exe tests/run_tests.php
   ```
   Các bài Unit Test chạy trên **SQLite in-memory** nên không đụng tới MySQL thật. Các bài Integration sẽ tự hiện `[SKIP]` nếu bạn chưa tạo `book_shop_test` hoặc chưa bật Apache.

## 2. Chạy ĐẦY ĐỦ cả Integration Test (MySQL + HTTP)

1. Bật **Apache** và **MySQL** trong XAMPP Control Panel.
2. Mở phpMyAdmin (`http://localhost/phpmyadmin`) → tạo database trống tên **`book_shop_test`** → **Import** file `backend/database/book_shop.sql`.
   *(Tách riêng `book_shop_test` để an toàn tuyệt đối cho dữ liệu thật; mọi test cũng đều tự `rollback` sau khi chạy xong.)*
3. Chạy lại:
   ```bash
   C:\xampp\php\php.exe tests/run_tests.php
   ```
   Tất cả test Unit + Integration (Người mua, Người bán, Nhân viên, Admin, Tài khoản, Public) + HTTP phân quyền sẽ chạy đủ.

## 3. Bản đồ độ phủ theo từng đối tượng

| File test | Vai trò / Module | Nội dung kiểm thử |
| --- | --- | --- |
| `FunctionsTest.php` | Core (`functions.php`) | `e`, `tien`, `p`, `g`, `csrf`, `flash_set`/`flash_get`, `chuan_hoa_next`, `anh_bia_url`, `phan_trang`, `do_manh_mat_khau`, `sao_html`, `danh_sach_sp`, `SQL_SP`, `tao_thong_bao` |
| `AuthTest.php` | Auth & Phân quyền | `nguoi_dung`, `yeu_cau_vai_tro`, `la_noi_bo` (đủ 4 vai trò + khóa + khách), hash/verify mật khẩu, regex SĐT VN, email, chống open-redirect |
| `HoTroTest.php` | Nhân viên (`ho_tro.php`) | Hằng số, `ghi_lich_su_xu_ly`, `ho_tro_nhan` (chống 2 nhân viên nhận trùng), `ho_tro_tra_ve_hang_doi` |
| `GiaoViecTest.php` | Nhân viên (`giao_viec.php`) | Hằng số và `gv_qua_han` với mọi trạng thái & hạn xử lý |
| `MailTest.php` | Mail & OAuth Config | `mail_da_cau_hinh`, `gui_mail`, cấu trúc `mail_config.php` & `google_config.php` |
| `BusinessLogicTest.php` | Logic thuần | `km_chuyen_ngay_gio`, `bc_so_sanh`, kiểm tra ngày hợp lệ, công thức giảm giá, 7 trạng thái đơn hàng, kiểm tra thẻ `<?php` cho toàn bộ 68 file backend |
| `IntegrationBuyerTest.php` | **Người mua** | Giỏ hàng CRUD + giá KM, yêu thích chống trùng, hủy đơn hoàn tồn kho, chặn hủy khi đang đóng gói / sai chủ đơn, xác nhận đã nhận (ebook vào thư viện, cộng lượt bán, COD đã thanh toán), đánh giá, trả hàng, đăng ký shop chờ duyệt |
| `IntegrationSellerTest.php` | **Người bán** | Tạo sản phẩm + phiên bản in/điện tử, tồn kho & ngưỡng cảnh báo, tạm nghỉ shop ẩn khỏi `SQL_SP`, mã giảm giá + giới hạn lượt dùng, chuyển trạng thái đơn, báo cáo doanh thu/thực nhận tháng |
| `IntegrationAdminAndStaffTest.php` | **Admin, Nhân viên, Tài khoản** | Duyệt/từ chối sản phẩm, duyệt/khóa shop, khóa user chặn phiên đăng nhập ngay, danh mục/banner/cấu hình, giao việc & hoàn thành việc, vòng đời ticket hỗ trợ, đổi mật khẩu, đánh dấu đã đọc thông báo, duyệt khiếu nại & ẩn đánh giá |
| `IntegrationHttpAccessTest.php` | **Phân quyền HTTP** | Trang công khai trả `200`; khách chưa đăng nhập bị chặn (`302`/`401`/`403`) ở toàn bộ route `nguoi_mua`, `nguoi_ban`, `nhan_vien`, `admin`, `tai_khoan` |
