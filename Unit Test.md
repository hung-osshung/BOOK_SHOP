# BÁO CÁO KIỂM THỬ PHẦN MỀM
# UNIT TEST – BOOK SHOP

**Học phần:** Xây dựng mô-đun thương mại điện tử  
**Lớp:** 24CNTT2 – Thứ 5, tiết 10–11–12  
**Nhóm:** G  
**Tên sản phẩm:** BOOK SHOP – Website thương mại điện tử sách  
**Phiên bản:** 1.0 – Final Course Project  
**Ngày kiểm thử:** ........................................  
**Người thực hiện:** ........................................

---

## 1. GIỚI THIỆU

### 1.1. Mục đích kiểm thử

Tài liệu này trình bày kế hoạch, phương pháp và kết quả kiểm thử phần mềm đối với hệ thống BOOK SHOP.

Mục tiêu kiểm thử:

- Kiểm tra tính chính xác của các hàm và chức năng riêng lẻ.
- Kiểm tra khả năng xử lý dữ liệu đầu vào hợp lệ và không hợp lệ.
- Phát hiện lỗi trong quá trình xử lý nghiệp vụ.
- Kiểm tra khả năng kết nối và tương tác giữa các thành phần.
- Kiểm tra các chức năng quan trọng trước khi bàn giao sản phẩm.
- Ghi nhận các lỗi, trường hợp kiểm thử bị bỏ qua và điều kiện môi trường cần thiết.

### 1.2. Phạm vi kiểm thử

Các khu vực được xem xét:

| STT | Khu vực | Nội dung kiểm thử |
|---:|---|---|
| 1 | Tài khoản | Đăng ký, đăng nhập, xác thực và phân quyền. |
| 2 | Người mua | Giỏ hàng, yêu thích, đặt hàng và theo dõi đơn hàng. |
| 3 | Người bán | Quản lý cửa hàng, sản phẩm và tồn kho. |
| 4 | Nhân viên | Công việc được giao và yêu cầu hỗ trợ. |
| 5 | Quản trị viên | Quản lý tài khoản, cửa hàng, sản phẩm và cấu hình. |
| 6 | Cơ sở dữ liệu | Kết nối, truy vấn và thao tác dữ liệu. |
| 7 | Giao diện | Hiển thị dữ liệu và xử lý các thành phần giao diện. |
| 8 | Tích hợp | Kiểm tra sự phối hợp giữa các thành phần và HTTP endpoint. |

### 1.3. Công cụ và môi trường kiểm thử

| Thành phần | Công cụ/Môi trường |
|---|---|
| Ngôn ngữ lập trình | PHP |
| Cơ sở dữ liệu | MySQL |
| Công cụ máy chủ | XAMPP |
| Công cụ kiểm thử | PHP CLI |
| Bộ chạy kiểm thử | `tests/run_tests.php` |
| Unit Test database | SQLite in-memory đối với các test có sử dụng |
| Integration Test database | MySQL database riêng `book_shop_test` |
| HTTP Integration Test | Apache và trình duyệt/HTTP request |

---

## 2. PHƯƠNG PHÁP KIỂM THỬ

### 2.1. Unit Test

Unit Test là phương pháp kiểm thử các đơn vị nhỏ trong chương trình như hàm, phương thức hoặc thành phần xử lý độc lập.

Mục tiêu:

- Kiểm tra kết quả trả về của hàm.
- Kiểm tra dữ liệu đầu vào.
- Kiểm tra các trường hợp ngoại lệ.
- Kiểm tra xử lý dữ liệu rỗng hoặc không hợp lệ.
- Đảm bảo chức năng nhỏ hoạt động đúng theo mong đợi.

Ví dụ: kiểm tra hàm tạo URL ảnh bìa có trả về đường dẫn hợp lệ hoặc ảnh SVG dự phòng khi dữ liệu không hợp lệ hay không.

### 2.2. Integration Test

Integration Test kiểm tra khả năng phối hợp giữa nhiều thành phần trong hệ thống.

Các nội dung có thể kiểm tra:

- Kết nối PHP với MySQL.
- Truy vấn và cập nhật dữ liệu.
- Sự phối hợp giữa các module.
- Quá trình xử lý nghiệp vụ có liên quan đến nhiều thành phần.
- Tính nhất quán dữ liệu khi thực hiện các thao tác liên tiếp.

### 2.3. HTTP Integration Test

HTTP Integration Test kiểm tra chức năng thông qua các yêu cầu HTTP thực tế đến website.

Nội dung kiểm tra:

- Truy cập các trang công khai.
- Kiểm tra quyền truy cập theo vai trò.
- Kiểm tra phản hồi của các endpoint.
- Kiểm tra chuyển hướng và trạng thái phản hồi.
- Kiểm tra các trang yêu cầu đăng nhập.

**Lưu ý:** HTTP Integration Test là kiểm thử tích hợp qua HTTP, không nên gộp chung và báo cáo như Unit Test thuần túy.

---

## 3. CẤU TRÚC BỘ KIỂM THỬ

Các tệp kiểm thử được đặt trong thư mục:

```text
BOOK_SHOP/
└── tests/
    ├── README.md
    ├── run_tests.php
    └── ...
```

Trong đó:

| Tệp/Thư mục | Vai trò |
|---|---|
| `tests/README.md` | Hướng dẫn sử dụng bộ kiểm thử. |
| `tests/run_tests.php` | Điểm chạy chính của bộ kiểm thử. |
| Các file test | Chứa những trường hợp kiểm thử theo từng chức năng. |
| `tests/bootstrap.php` | Khởi tạo môi trường kiểm thử nếu được sử dụng trong bộ test. |

Danh sách file kiểm thử cụ thể cần đối chiếu với thư mục `tests/` tại commit bàn giao.

---

## 4. CÁC TRƯỜNG HỢP KIỂM THỬ

Các trường hợp dưới đây mô tả những nhóm chức năng cần kiểm tra. Kết quả PASS/FAIL chỉ được xác nhận sau khi thực thi test tương ứng.

### 4.1. Kiểm thử tài khoản và xác thực

| Mã | Nội dung kiểm thử | Kết quả mong đợi |
|---|---|---|
| TC-AUTH-01 | Kiểm tra đăng nhập với thông tin hợp lệ. | Đăng nhập thành công và tạo phiên làm việc. |
| TC-AUTH-02 | Kiểm tra đăng nhập với mật khẩu không đúng. | Không cho đăng nhập và hiển thị thông báo phù hợp. |
| TC-AUTH-03 | Kiểm tra truy cập chức năng khi chưa đăng nhập. | Chặn truy cập hoặc chuyển đến trang đăng nhập. |
| TC-AUTH-04 | Kiểm tra quyền truy cập theo vai trò. | Chỉ người có quyền mới được sử dụng chức năng tương ứng. |
| TC-AUTH-05 | Kiểm tra đăng xuất. | Hủy phiên đăng nhập và không tiếp tục sử dụng phiên cũ. |

### 4.2. Kiểm thử chức năng người mua

| Mã | Nội dung kiểm thử | Kết quả mong đợi |
|---|---|---|
| TC-BUY-01 | Thêm sản phẩm vào giỏ hàng. | Sản phẩm được thêm đúng vào giỏ hàng. |
| TC-BUY-02 | Cập nhật số lượng sản phẩm. | Số lượng được cập nhật theo dữ liệu hợp lệ. |
| TC-BUY-03 | Xóa sản phẩm khỏi giỏ hàng. | Sản phẩm được loại khỏi giỏ hàng. |
| TC-BUY-04 | Thêm sản phẩm vào danh sách yêu thích. | Sản phẩm được lưu vào danh sách yêu thích. |
| TC-BUY-05 | Xem lịch sử đơn hàng. | Hiển thị các đơn hàng thuộc tài khoản hiện tại. |
| TC-BUY-06 | Kiểm tra trạng thái đơn hàng. | Trạng thái được hiển thị đúng theo dữ liệu. |
| TC-BUY-07 | Gửi đánh giá sản phẩm. | Đánh giá được xử lý theo điều kiện nghiệp vụ. |

### 4.3. Kiểm thử chức năng người bán

| Mã | Nội dung kiểm thử | Kết quả mong đợi |
|---|---|---|
| TC-SELL-01 | Thêm sản phẩm mới. | Sản phẩm được lưu nếu dữ liệu hợp lệ. |
| TC-SELL-02 | Cập nhật thông tin sản phẩm. | Thông tin được cập nhật chính xác. |
| TC-SELL-03 | Kiểm tra dữ liệu sản phẩm không hợp lệ. | Hệ thống từ chối dữ liệu không hợp lệ. |
| TC-SELL-04 | Cập nhật tồn kho. | Số lượng tồn kho được cập nhật đúng. |
| TC-SELL-05 | Xem danh sách đơn hàng của cửa hàng. | Chỉ hiển thị đơn hàng thuộc phạm vi cửa hàng được phép quản lý. |
| TC-SELL-06 | Cập nhật trạng thái đơn hàng. | Trạng thái được cập nhật theo quy tắc nghiệp vụ. |

### 4.4. Kiểm thử chức năng quản trị

| Mã | Nội dung kiểm thử | Kết quả mong đợi |
|---|---|---|
| TC-ADMIN-01 | Truy cập trang quản trị bằng tài khoản admin. | Truy cập thành công khi tài khoản hợp lệ. |
| TC-ADMIN-02 | Truy cập trang quản trị bằng tài khoản không có quyền. | Hệ thống từ chối truy cập. |
| TC-ADMIN-03 | Quản lý tài khoản người dùng. | Thao tác được xử lý theo quyền quản trị. |
| TC-ADMIN-04 | Kiểm duyệt sản phẩm. | Trạng thái sản phẩm được cập nhật chính xác. |
| TC-ADMIN-05 | Cập nhật cấu hình hệ thống. | Cấu hình được lưu và áp dụng theo thiết kế. |

### 4.5. Kiểm thử xử lý dữ liệu và giao diện

| Mã | Nội dung kiểm thử | Kết quả mong đợi |
|---|---|---|
| TC-DATA-01 | Kiểm tra dữ liệu đầu vào rỗng. | Hệ thống xử lý phù hợp, không phát sinh lỗi ngoài dự kiến. |
| TC-DATA-02 | Kiểm tra dữ liệu không đúng định dạng. | Hệ thống từ chối hoặc thông báo lỗi phù hợp. |
| TC-DATA-03 | Kiểm tra dữ liệu tiếng Việt. | Nội dung được xử lý và hiển thị đúng mã hóa. |
| TC-UI-01 | Kiểm tra URL ảnh bìa hợp lệ. | Trả về URL phù hợp. |
| TC-UI-02 | Kiểm tra URL ảnh bìa không hợp lệ. | Có phương án ảnh SVG dự phòng an toàn. |
| TC-UI-03 | Kiểm tra hiển thị thẻ sản phẩm. | Thông tin sản phẩm được hiển thị đúng. |

**Lưu ý:** Bảng trên là danh sách trường hợp kiểm thử theo yêu cầu chức năng, không khẳng định tất cả đều đã được tự động hóa trong `tests/run_tests.php`.

---

## 5. QUY TRÌNH THỰC HIỆN KIỂM THỬ

### 5.1. Chuẩn bị môi trường

1. Cài đặt XAMPP.
2. Khởi động Apache và MySQL nếu cần kiểm thử tích hợp.
3. Kiểm tra phiên bản PHP:

```powershell
php -v
```

4. Kiểm tra các extension:

```powershell
php -m
```

5. Mở PowerShell tại thư mục gốc dự án:

```powershell
cd "D:\app code\xampp\htdocs\BOOK_SHOP"
```

6. Kiểm tra các thư viện Composer:

```powershell
composer install
```

### 5.2. Chạy bộ kiểm thử

Chạy lệnh:

```powershell
php tests/run_tests.php
```

Hoặc sử dụng PHP của XAMPP:

```powershell
C:\xampp\php\php.exe tests/run_tests.php
```

### 5.3. Lưu kết quả kiểm thử

Để lưu kết quả chạy vào file:

```powershell
php tests/run_tests.php 2>&1 | Tee-Object -FilePath .\tests\test-result.txt
```

Nếu sử dụng PHP XAMPP:

```powershell
C:\xampp\php\php.exe tests/run_tests.php 2>&1 | Tee-Object -FilePath .\tests\test-result.txt
```

Sau khi chạy, lưu lại:

- Tổng số test.
- Số lượng PASS.
- Số lượng FAIL.
- Số lượng SKIP.
- Tổng assertions.
- Thời gian thực thi.
- Phiên bản PHP.
- Các extension đang bật.

### 5.4. Điều kiện chạy các nhóm kiểm thử

| Nhóm kiểm thử | Điều kiện |
|---|---|
| Unit Test thông thường | PHP CLI và các thư viện cần thiết. |
| Unit Test sử dụng SQLite | Cần extension `pdo_sqlite`. |
| Test xử lý chuỗi đa byte | Cần extension `mbstring`. |
| Integration Test với MySQL | Cần MySQL và database riêng `book_shop_test`. |
| HTTP Integration Test | Cần Apache hoạt động và website truy cập được. |

**Cảnh báo:** Không sử dụng database `book_shop` chứa dữ liệu website chính để chạy các test có thao tác ghi, sửa hoặc xóa dữ liệu. Phải xác minh cấu hình database kiểm thử trước khi chạy.

---

## 6. KẾT QUẢ KIỂM THỬ

### 6.1. Kết quả tổng hợp

Nhóm thực hiện chạy bộ kiểm thử bằng PHP CLI tại thư mục gốc dự án BOOK SHOP thông qua lệnh:

```powershell
php tests/run_tests.php
```

Kết quả ghi nhận:

| Chỉ tiêu | Kết quả |
|---|---:|
| Tổng số test | 71 |
| PASS | 49 |
| FAIL | 0 |
| SKIP | 22 |
| Tổng assertions | 263 |
| Thời gian chạy | 93,027.7 ms (~93 giây) |

**Tỷ lệ test PASS trên tổng số test:** 69,01%.

**Tỷ lệ test PASS trên số test thực sự được thực thi:** 100%.

Lưu ý: 22 trường hợp SKIP chưa được thực thi nên không được tính là PASS.

### 6.2. Kết quả theo nhóm kiểm thử

| Nhóm kiểm thử | Tổng số | PASS | FAIL | SKIP |
|---|---:|---:|---:|---:|
| AuthTest | 10 | 10 | 0 | 0 |
| BusinessLogicTest | 7 | 7 | 0 | 0 |
| FunctionsTest | 17 | 17 | 0 | 0 |
| GiaoViecTest | 4 | 4 | 0 | 0 |
| HoTroTest | 7 | 7 | 0 | 0 |
| IntegrationAdminAndStaffTest | 8 | 0 | 0 | 8 |
| IntegrationBuyerTest | 7 | 0 | 0 | 7 |
| IntegrationHttpAccessTest | 2 | 0 | 0 | 2 |
| IntegrationSellerTest | 5 | 0 | 0 | 5 |
| MailTest | 4 | 4 | 0 | 0 |
| **Tổng cộng** | **71** | **49** | **0** | **22** |

### 6.3. Kết quả kiểm thử chi tiết

**Các nhóm kiểm thử đã thực thi thành công:**

- AuthTest: 10/10 test PASS.
- BusinessLogicTest: 7/7 test PASS.
- FunctionsTest: 17/17 test PASS.
- GiaoViecTest: 4/4 test PASS.
- HoTroTest: 7/7 test PASS.
- MailTest: 4/4 test PASS.

Các nội dung được kiểm tra bao gồm:

- Xác thực người dùng và kiểm tra vai trò.
- Kiểm tra trạng thái tài khoản.
- Kiểm tra hành vi hash và xác minh mật khẩu.
- Kiểm tra quy tắc đăng ký.
- Kiểm tra chuẩn hóa URL chuyển hướng.
- Kiểm tra tính toán khuyến mãi và phần trăm.
- Kiểm tra định dạng ngày tháng.
- Kiểm tra xử lý chuỗi, tiền tệ và phân trang.
- Kiểm tra CSRF token và flash message.
- Kiểm tra xử lý URL ảnh bìa dự phòng.
- Kiểm tra xử lý giao việc và thời hạn.
- Kiểm tra tiếp nhận, xử lý và phân công yêu cầu hỗ trợ.
- Kiểm tra sự tồn tại của các hàm email và cấu trúc cấu hình email, Google OAuth.

**Kết quả:** Tất cả 49 test đã được thực thi đều PASS, không ghi nhận test FAIL.

### 6.4. Các trường hợp kiểm thử bị SKIP

Có 22 test bị SKIP do điều kiện môi trường chưa đáp ứng.

| Nhóm | Số lượng SKIP | Nguyên nhân |
|---|---:|---|
| IntegrationAdminAndStaffTest | 8 | Chưa có database MySQL `book_shop_test`. |
| IntegrationBuyerTest | 7 | Chưa có database MySQL `book_shop_test`. |
| IntegrationSellerTest | 5 | Chưa có database MySQL `book_shop_test`. |
| IntegrationHttpAccessTest | 2 | Apache chưa chạy tại `http://localhost/BOOK_SHOP`. |
| **Tổng cộng** | **22** | |

Các test Integration Test cần database riêng `book_shop_test` để kiểm tra thao tác dữ liệu và nghiệp vụ giữa các thành phần.

Hai test HTTP Integration cần Apache đang hoạt động và website có thể truy cập tại địa chỉ:

```text
http://localhost/BOOK_SHOP
```

Việc bị SKIP không đồng nghĩa chức năng bị lỗi. Tuy nhiên, các chức năng tương ứng chưa được xác nhận bằng lần chạy này.

### 6.5. Đánh giá kết quả

Kết quả kiểm thử ghi nhận:

- 49 test được thực thi và đều PASS.
- Không có test FAIL.
- Các chức năng xử lý xác thực, nghiệp vụ, hàm tiện ích, giao việc, hỗ trợ và kiểm tra cấu hình đã vượt qua các trường hợp kiểm thử hiện có.
- 22 test tích hợp chưa được thực thi do thiếu database kiểm thử và Apache chưa chạy.

Như vậy, bộ kiểm thử hiện tại không ghi nhận lỗi trong các test đã thực thi. Tuy nhiên, cần bổ sung môi trường Integration Test để đánh giá đầy đủ hơn khả năng phối hợp giữa các module, thao tác cơ sở dữ liệu và truy cập website qua HTTP.

### 6.6. Kết luận kiểm thử

Qua lần chạy bộ kiểm thử trên môi trường PHP CLI của nhóm, hệ thống BOOK SHOP đạt kết quả 49 PASS, 0 FAIL và 22 SKIP trên tổng số 71 test.

Kết quả cho thấy các trường hợp kiểm thử đã thực thi đều đạt yêu cầu mong đợi. Những trường hợp bị SKIP chủ yếu do chưa khởi tạo database `book_shop_test` và chưa khởi động Apache.

Nhóm cần tiếp tục thực hiện kiểm thử tích hợp trong môi trường đầy đủ trước khi đưa ra kết luận nghiệm thu toàn bộ hệ thống.

## 7. ĐÁNH GIÁ CHUNG

### 7.1. Những nội dung đã được kiểm tra

- Bộ kiểm thử có điểm chạy tập trung tại `tests/run_tests.php`.
- Có các nhóm kiểm thử cần môi trường PHP, SQLite, MySQL và Apache.
- Đã ghi nhận các điều kiện extension ảnh hưởng đến quá trình kiểm thử.
- Đã xác định các lỗi môi trường cần xử lý trước khi chạy kiểm thử đầy đủ.

### 7.2. Những nội dung cần tiếp tục xác nhận

- Chạy lại toàn bộ bộ test trên môi trường XAMPP của nhóm.
- Kiểm tra các test FAIL sau khi bật đầy đủ extension.
- Tạo database kiểm thử riêng nếu cần chạy Integration Test.
- Xác nhận các HTTP Integration Test thực sự được thực thi.
- Lưu lại log kiểm thử cuối cùng.
- Đối chiếu kết quả kiểm thử với phiên bản source bàn giao.

### 7.3. Kết luận

Kiểm thử là bước quan trọng nhằm đánh giá tính đúng đắn và độ ổn định của hệ thống BOOK SHOP trước khi bàn giao.

Bộ kiểm thử được tổ chức để kiểm tra các thành phần xử lý riêng lẻ và khả năng phối hợp giữa các thành phần. Tuy nhiên, kết quả kiểm thử phụ thuộc vào môi trường PHP, các extension, database và máy chủ web.

Nhóm cần hoàn thành lần chạy kiểm thử cuối cùng trên môi trường bàn giao, ghi nhận đầy đủ PASS, FAIL và SKIP, đồng thời lưu log để làm căn cứ đánh giá chất lượng sản phẩm.

---

## 8. TÀI LIỆU THAM CHIẾU

- Repository: https://github.com/hung-osshung/BOOK_SHOP
- Hướng dẫn kiểm thử: `tests/README.md`
- Test runner: `tests/run_tests.php`
- Cấu hình database: `backend/core/db.php`
- Cấu hình môi trường test: `tests/bootstrap.php` nếu có.
- PHP Manual: https://www.php.net/manual/en/
- PHPUnit Documentation: https://docs.phpunit.de/ (tham khảo phương pháp kiểm thử).

---
