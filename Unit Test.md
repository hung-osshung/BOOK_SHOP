# BÁO CÁO KIỂM THỬ UNIT TEST
## DỰ ÁN BOOK_SHOP – WEBSITE THƯƠNG MẠI ĐIỆN TỬ NHÀ SÁCH

**Môn học:** Công nghệ phần mềm  
**Công nghệ:** PHP, MySQL, HTML, CSS, JavaScript  
**Môi trường kiểm thử:** PHP CLI 8.5.12  
**Công cụ:** Bộ kiểm thử PHP tự xây dựng

---

## 1. MỤC TIÊU KIỂM THỬ

Kiểm thử Unit Test nhằm xác minh tính chính xác của các hàm xử lý, quy tắc nghiệp vụ và các thành phần backend trong hệ thống BOOK_SHOP.

Các mục tiêu chính:

- Kiểm tra chức năng xác thực và phân quyền người dùng.
- Kiểm tra các hàm xử lý dữ liệu, định dạng tiền tệ và bảo mật.
- Kiểm tra các quy tắc tính toán khuyến mãi và trạng thái đơn hàng.
- Kiểm tra chức năng giao việc và hỗ trợ khách hàng.
- Kiểm tra cấu hình email và Google OAuth.
- Kiểm tra khả năng truy cập các trang công khai và trang yêu cầu đăng nhập.

## 2. MÔI TRƯỜNG KIỂM THỬ

| Thành phần | Thông tin |
|:---|:---|
| Hệ điều hành | Windows |
| Ngôn ngữ lập trình | PHP |
| Phiên bản PHP | 8.5.12 |
| Cơ sở dữ liệu | MySQL |
| Công cụ chạy test | PHP CLI |
| Bộ kiểm thử | `tests/` |
| Lệnh thực thi | `php tests/run_tests.php` |

Các Unit Test được thực thi bằng PHP CLI. Các Integration Test cần database kiểm thử riêng có tên `book_shop_test`.

## 3. KẾT QUẢ KIỂM THỬ TỔNG QUAN

| Chỉ tiêu | Kết quả |
|:---|---:|
| Tổng số test | 71 |
| PASS | 51 |
| FAIL | 0 |
| SKIP | 20 |
| Tổng assertions | 273 |
| Thời gian thực thi | Khoảng 10,5 giây |

**Nhận xét:** 51 bài kiểm thử được thực thi đều đạt yêu cầu, không có bài kiểm thử thất bại. Có 20 bài kiểm thử tích hợp được bỏ qua do chưa tạo cơ sở dữ liệu `book_shop_test`.

## 4. DANH SÁCH CÁC NHÓM KIỂM THỬ

### 4.1. AuthTest – Kiểm thử xác thực và phân quyền

**Nội dung:**

- Kiểm tra người dùng chưa đăng nhập.
- Kiểm tra tài khoản không tồn tại.
- Kiểm tra tài khoản bị khóa.
- Kiểm tra người dùng đang hoạt động.
- Kiểm tra quyền truy cập theo vai trò.
- Kiểm tra mã hóa và xác minh mật khẩu.
- Kiểm tra dữ liệu đăng ký.
- Kiểm tra URL chuyển hướng sau đăng nhập.

**Kết quả:** PASS.

### 4.2. BusinessLogicTest – Kiểm thử nghiệp vụ

**Nội dung:**

- Kiểm tra chuyển đổi ngày giờ khuyến mãi.
- Kiểm tra các trường hợp ngày giờ không hợp lệ.
- Kiểm tra tính toán phần trăm.
- Kiểm tra ngày hợp lệ.
- Kiểm tra quy trình trạng thái đơn hàng.
- Kiểm tra công thức tính giảm giá.
- Kiểm tra thẻ mở PHP của các file backend.

**Kết quả:** PASS.

### 4.3. FunctionsTest – Kiểm thử các hàm dùng chung

**Nội dung:**

- Kiểm tra escape HTML và phòng chống XSS.
- Kiểm tra định dạng tiền Việt Nam.
- Kiểm tra các hàm xử lý dữ liệu.
- Kiểm tra CSRF Token.
- Kiểm tra Flash Message.
- Kiểm tra chống Open Redirect.
- Kiểm tra đường dẫn ảnh bìa dự phòng.
- Kiểm tra phân trang.
- Kiểm tra độ mạnh mật khẩu.
- Kiểm tra hiển thị đánh giá sao.
- Kiểm tra danh sách sản phẩm.
- Kiểm tra truy vấn lọc sản phẩm.
- Kiểm tra tạo thông báo.

**Kết quả:** PASS.

### 4.4. GiaoViecTest – Kiểm thử chức năng giao việc

**Nội dung:**

- Kiểm tra các hằng số trạng thái.
- Kiểm tra phát hiện công việc quá hạn.
- Kiểm tra công việc đã đóng hoặc đã hủy.
- Kiểm tra công việc chưa đến hạn.

**Kết quả:** PASS.

### 4.5. HoTroTest – Kiểm thử chức năng hỗ trợ

**Nội dung:**

- Kiểm tra các hằng số hỗ trợ.
- Kiểm tra ghi lịch sử xử lý yêu cầu.
- Kiểm tra nhận yêu cầu hỗ trợ.
- Kiểm tra chống nhận trùng yêu cầu.
- Kiểm tra không nhận yêu cầu đã đóng.
- Kiểm tra danh sách yêu cầu theo nhân viên phụ trách.

**Kết quả:** PASS.

### 4.6. IntegrationHttpAccessTest – Kiểm thử truy cập HTTP

**Nội dung:**

- Kiểm tra các trang công khai trả về HTTP 200.
- Kiểm tra khách chưa đăng nhập không thể truy cập các trang được bảo vệ.

**Kết quả:** PASS.

### 4.7. MailTest – Kiểm thử cấu hình email và OAuth

**Nội dung:**

- Kiểm tra các hàm gửi email.
- Kiểm tra trạng thái cấu hình email.
- Kiểm tra các khóa cấu hình email.
- Kiểm tra các khóa cấu hình Google OAuth.

**Kết quả:** PASS.

### 4.8. Các nhóm Integration Test chưa thực thi

| Nhóm kiểm thử | Số bài | Trạng thái |
|:---|---:|:---|
| `IntegrationAdminAndStaffTest` | 8 | SKIP |
| `IntegrationBuyerTest` | 7 | SKIP |
| `IntegrationSellerTest` | 5 | SKIP |
| **Tổng** | **20** | **SKIP** |

**Nguyên nhân:** Chưa tạo database MySQL riêng `book_shop_test`.

## 5. MỘT SỐ TEST CASE TIÊU BIỂU

| Mã | Chức năng | Kết quả mong đợi | Thực tế |
|:---|:---|:---|:---|
| AUTH-01 | Người dùng chưa đăng nhập | Trả về null | PASS |
| AUTH-02 | Tài khoản không tồn tại | Trả về null | PASS |
| AUTH-03 | Tài khoản bị khóa | Không xác thực thành công | PASS |
| AUTH-04 | Kiểm tra phân quyền | Chỉ cho phép vai trò hợp lệ | PASS |
| FUNC-01 | Escape HTML | Dữ liệu nguy hiểm được mã hóa | PASS |
| FUNC-02 | Chống Open Redirect | Loại bỏ URL chuyển hướng không an toàn | PASS |
| FUNC-03 | Định dạng tiền | Hiển thị đúng định dạng VND | PASS |
| BIZ-01 | Tính giảm giá | Tính đúng số tiền giảm | PASS |
| BIZ-02 | Kiểm tra file PHP | Các file backend có thẻ mở PHP | PASS |
| HTTP-01 | Truy cập trang công khai | Trả về HTTP 200 | PASS |
| HTTP-02 | Truy cập trang cần đăng nhập | Khách bị chuyển hướng hoặc từ chối | PASS |
| MAIL-01 | Kiểm tra cấu hình Google OAuth | Có đủ các khóa cấu hình cần thiết | PASS |

## 6. LỖI PHÁT HIỆN VÀ CÁCH XỬ LÝ

Trong lần kiểm thử đầu tiên, bài kiểm thử:

`test_all_backend_php_files_exist_and_open_with_php_tag`

bị FAIL tại file:

`backend/core/google_config.php`

**Nguyên nhân:**

File được lưu dưới định dạng UTF-8 BOM, khiến ba byte BOM xuất hiện trước thẻ mở PHP `<?php`. Do đó, bộ kiểm thử không nhận diện được thẻ mở PHP ở đầu file.

**Cách xử lý:**

- Chuyển file về định dạng UTF-8 không BOM.
- Giữ nguyên nội dung cấu hình Google OAuth.
- Không thay đổi file cấu hình riêng `google_config.local.php`.
- Chạy lại toàn bộ bộ kiểm thử.

**Kết quả sau xử lý:** 51 PASS, 0 FAIL, 20 SKIP.

## 7. HẠN CHẾ KIỂM THỬ

- Có 20 bài Integration Test chưa được thực thi do chưa tạo database `book_shop_test`.
- Các luồng nghiệp vụ cần thao tác trực tiếp với MySQL chưa được xác nhận thông qua lần chạy này.
- Cần tiếp tục kiểm thử tích hợp trên cơ sở dữ liệu riêng để đánh giá đầy đủ hơn.

## 8. KẾT LUẬN

Bộ kiểm thử Unit Test của hệ thống BOOK_SHOP đã thực hiện thành công 51 bài kiểm thử với 273 lượt kiểm tra (assertions), không có bài kiểm thử thất bại.

Các chức năng xác thực, phân quyền, xử lý dữ liệu, quy tắc nghiệp vụ, giao việc, hỗ trợ, cấu hình email và kiểm tra truy cập HTTP đều đạt kết quả PASS trong lần chạy được ghi nhận.

Đối với 20 bài Integration Test đang ở trạng thái SKIP, nhóm cần bổ sung môi trường cơ sở dữ liệu kiểm thử riêng để tiếp tục đánh giá các luồng nghiệp vụ có tương tác với MySQL.

**ĐÁNH GIÁ CHUNG:** Bộ Unit Test đạt kết quả tốt trong phạm vi các bài kiểm thử đã thực thi.