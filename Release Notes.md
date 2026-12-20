# BÁO CÁO PHÁT HÀNH SẢN PHẨM
# RELEASE NOTES – BOOK SHOP

**Học phần:** Xây dựng mô-đun thương mại điện tử  
**Lớp:** 24CNTT2 – Thứ 5, tiết 10–11–12  
**Nhóm:** G  
**Phiên bản:** 1.0 – Final Course Project  
**Ngày phát hành:** ................................................  
**Commit Git bàn giao:** ................................................

---

## 1. THÔNG TIN SẢN PHẨM

| Thuộc tính | Nội dung |
|---|---|
| Tên sản phẩm | BOOK SHOP – Website thương mại điện tử sách |
| Phiên bản | 1.0 – Final Course Project |
| Học phần | Xây dựng mô-đun thương mại điện tử |
| Lớp | 24CNTT2 – Thứ 5, tiết 10–11–12 |
| Nhóm | G |
| Repository | https://github.com/hung-osshung/BOOK_SHOP |
| Ngôn ngữ lập trình | PHP |
| Cơ sở dữ liệu | MySQL |
| Giao diện | HTML, CSS, JavaScript |
| Công nghệ kết nối dữ liệu | PDO |
| Môi trường phát triển | Windows, XAMPP |

## 2. THÔNG TIN NHÓM VÀ PHÂN CÔNG CÔNG VIỆC

| STT | Họ và tên | Công việc đảm nhận | Tỷ lệ đóng góp |
|---:|---|---|---:|
| 1 | Huỳnh Thị Giao Giao | Nhóm trưởng; điều phối công việc, tích hợp chức năng, phát triển và quản lý các chức năng quản trị, kiểm tra và hoàn thiện sản phẩm, tài liệu báo cáo. | 34% |
| 2 | Nguyễn Khánh Hưng | Phát triển và hỗ trợ các chức năng backend, cơ sở dữ liệu và các nghiệp vụ thuộc phạm vi được phân công. | 27% |
| 3 | Nguyễn Nhật Ánh Hồng | Phát triển các chức năng khu vực người mua như giỏ hàng, yêu thích, đặt hàng, theo dõi đơn hàng và các chức năng sau mua. | 22% |
| 4 | Nguyễn Hoàng Phương | Phát triển các chức năng khu vực người bán như quản lý shop, sản phẩm, phiên bản, tồn kho, đơn hàng, khuyến mãi và báo cáo. | 17% |
| | **Tổng cộng** | | **100%** |

*Tỷ lệ đóng góp được nhóm thống nhất và cần được các thành viên xác nhận trước khi nộp.*

## 3. GIỚI THIỆU PHIÊN BẢN 1.0

BOOK SHOP là website thương mại điện tử hỗ trợ hoạt động mua bán sách trực tuyến. Hệ thống được xây dựng nhằm cung cấp môi trường mua sắm trực tuyến cho người mua, công cụ quản lý kinh doanh cho người bán và các chức năng quản trị cho nhân viên, quản trị viên.

### 3.1. Các nhóm chức năng

**Khách truy cập và tài khoản**
- Xem trang chủ.
- Tìm kiếm và xem thông tin sách.
- Xem thông tin cửa hàng.
- Đăng ký và đăng nhập.
- Quản lý tài khoản theo chức năng được triển khai.

**Người mua**
- Quản lý giỏ hàng.
- Quản lý danh sách yêu thích.
- Đặt hàng.
- Theo dõi và quản lý đơn hàng.
- Hủy đơn khi đáp ứng điều kiện nghiệp vụ.
- Đánh giá sản phẩm.
- Gửi yêu cầu trả hàng.
- Truy cập thư viện nội dung số.
- Xem thông báo và sử dụng chức năng hỗ trợ.

**Người bán**
- Quản lý cửa hàng.
- Quản lý sản phẩm và phiên bản.
- Quản lý tồn kho.
- Quản lý khuyến mãi.
- Xử lý đơn hàng.
- Theo dõi vận chuyển.
- Xem báo cáo và doanh thu.

**Nhân viên**
- Xem công việc được giao.
- Cập nhật trạng thái công việc.
- Tiếp nhận và xử lý yêu cầu hỗ trợ theo quyền được cấp.

**Quản trị viên**
- Quản lý tài khoản.
- Quản lý nhân viên.
- Quản lý cửa hàng và sản phẩm.
- Quản lý danh mục và banner.
- Quản lý cấu hình hệ thống.
- Theo dõi tài chính và khiếu nại.
- Phân công công việc.
- Theo dõi thống kê.

## 4. YÊU CẦU MÔI TRƯỜNG

### 4.1. Phần mềm cần thiết

| Thành phần | Yêu cầu |
|---|---|
| Hệ điều hành | Windows 10/11 hoặc môi trường tương thích. |
| XAMPP | Có Apache, MySQL và PHP. |
| PHP | PHP 8.x tương thích với source. Môi trường phát triển của nhóm sử dụng PHP 8.5.12. |
| Composer | Composer 2.x. Môi trường phát triển sử dụng Composer 2.11.2. |
| Trình duyệt | Google Chrome, Microsoft Edge hoặc trình duyệt hiện đại tương đương. |
| Database | MySQL/MariaDB tương thích với file SQL. |
| Git | Dùng để clone source code nếu lựa chọn cài đặt bằng Git. |

### 4.2. PHP Extensions

Cần kiểm tra các PHP extension sau:

| Extension | Mục đích |
|---|---|
| `mbstring` | Xử lý chuỗi đa byte, ví dụ các hàm `mb_strimwidth()`. |
| `PDO` | Kết nối và thao tác cơ sở dữ liệu. |
| `pdo_mysql` | Kết nối MySQL thông qua PDO. |
| `fileinfo` | Nhận diện thông tin tệp tải lên. |
| `curl` | Hỗ trợ các thao tác HTTP và tích hợp dịch vụ khi được sử dụng. |
| `pdo_sqlite` | Cần thiết cho các Unit Test sử dụng SQLite in-memory. |

**Kiểm tra PHP và extension:**

Mở PowerShell và chạy:

```powershell
php -v
php -m
```

Nếu muốn kiểm tra PHP đi kèm XAMPP:

```powershell
C:\xampp\php\php.exe -v
C:\xampp\php\php.exe -m
```

Lưu ý kiểm tra đúng PHP mà Apache và PHP CLI đang sử dụng. Việc bật extension ở một bản PHP khác không đảm bảo bản PHP đang chạy website cũng đã được bật extension đó.

## 5. HƯỚNG DẪN CÀI ĐẶT SOURCE CODE

Ví dụ XAMPP được cài đặt tại:

```text
C:\xampp
```

Nếu cài đặt ở ổ đĩa khác, thay đổi đường dẫn cho phù hợp.

### Bước 1. Cài đặt và khởi động XAMPP

1. Cài đặt XAMPP.
2. Mở XAMPP Control Panel.
3. Nhấn **Start** tại Apache.
4. Nhấn **Start** tại MySQL.
5. Chờ cả hai dịch vụ hiển thị trạng thái Running.
6. Mở trình duyệt và truy cập:

```text
http://localhost/
```

Kết quả mong đợi: trang localhost/XAMPP hiển thị bình thường.

### Bước 2. Tải mã nguồn BOOK SHOP

Có hai cách lấy mã nguồn.

**Cách 1: Clone bằng Git**

Mở PowerShell:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/hung-osshung/BOOK_SHOP.git
```

**Cách 2: Tải ZIP**

1. Truy cập repository:

   https://github.com/hung-osshung/BOOK_SHOP

2. Chọn **Code**.
3. Chọn **Download ZIP**.
4. Giải nén file vừa tải.
5. Đảm bảo tên thư mục là `BOOK_SHOP`.
6. Đặt thư mục vào `C:\xampp\htdocs`.

Sau khi hoàn tất, cấu trúc đường dẫn phải có dạng:

```text
C:\xampp\htdocs\BOOK_SHOP\index.php
```

Không để thư mục bị lồng hai lần:

```text
C:\xampp\htdocs\BOOK_SHOP\BOOK_SHOP\index.php
```

### Bước 3. Tạo cơ sở dữ liệu

1. Mở trình duyệt.
2. Truy cập:

```text
http://localhost/phpmyadmin/
```

3. Chọn **New**.
4. Nhập tên database:

```text
book_shop
```

5. Chọn collation phù hợp, ưu tiên `utf8mb4_unicode_ci` nếu được yêu cầu.
6. Nhấn **Create**.

Kết quả mong đợi: database `book_shop` xuất hiện trong danh sách bên trái.

### Bước 4. Import file SQL

1. Chọn database `book_shop`.
2. Chọn tab **Import**.
3. Nhấn **Choose File**.
4. Chọn file:

```text
BOOK_SHOP\backend\database\book_shop.sql
```

5. Giữ định dạng SQL.
6. Kéo xuống cuối trang.
7. Nhấn **Import** hoặc **Go**.
8. Chờ thông báo import thành công.
9. Kiểm tra các bảng đã xuất hiện trong database.

**Lưu ý:** Phải import đúng file SQL của phiên bản source bàn giao. Không tự ý bỏ qua các bảng trong file.

### Bước 5. Kiểm tra cấu hình kết nối database

Mở file:

```text
BOOK_SHOP\backend\core\db.php
```

Cấu hình kết nối mặc định trong source:

```php
$pdo = new PDO(
    'mysql:host=localhost;dbname=book_shop;charset=utf8mb4',
    'root',
    ''
);
```

Thông tin mặc định:

| Thông số | Giá trị |
|---|---|
| Host | `localhost` |
| Database | `book_shop` |
| Username | `root` |
| Password | Để trống |

Đây là cấu hình dành cho môi trường XAMPP mặc định. Nếu máy cài MySQL với mật khẩu hoặc cổng khác, cần điều chỉnh cấu hình cho phù hợp.

Không sử dụng database `book_shop_test` thay cho database website.

### Bước 6. Cài đặt thư viện Composer

Mở PowerShell tại thư mục gốc dự án:

```powershell
cd "C:\xampp\htdocs\BOOK_SHOP"
```

Chạy:

```powershell
composer install
```

Chờ Composer tải và cài đặt các thư viện được khai báo trong `composer.json` và `composer.lock`.

Dự án hiện khai báo thư viện:

```json
{
    "require": {
        "google/apiclient": "^2.20"
    }
}
```

Sau khi cài đặt thành công, thư mục `vendor/` và file `vendor/autoload.php` sẽ được tạo.

Có thể kiểm tra thư viện Google Client:

```powershell
php -r "require 'vendor/autoload.php'; echo class_exists('Google\\Client') ? 'GOOGLE CLIENT OK' : 'GOOGLE CLIENT MISSING';"
```

Kết quả mong đợi:

```text
GOOGLE CLIENT OK
```

**Lưu ý:** `composer.json` hiện khai báo thư viện `google/apiclient`; các extension PHP cần thiết phải được kiểm tra riêng theo môi trường chạy.

### Bước 7. Cấu hình Google OAuth (không bắt buộc)

Bước này chỉ cần thực hiện khi sử dụng chức năng đăng nhập bằng Google.

1. Truy cập Google Cloud Console.
2. Tạo hoặc chọn project.
3. Cấu hình OAuth consent screen.
4. Tạo OAuth Client ID loại Web application.
5. Thêm Redirect URI:

```text
http://localhost/BOOK_SHOP/backend/auth/google.php
```

6. Tạo file cấu hình riêng:

```text
BOOK_SHOP\backend\core\google_config.local.php
```

7. Khai báo thông tin theo đúng cấu trúc được sử dụng trong:

```text
BOOK_SHOP\backend\core\google_config.php
```

8. Điền Client ID, Client Secret và Redirect URI do Google cấp.

**Lưu ý bảo mật:**

- Không đưa `google_config.local.php` lên GitHub.
- Không công khai Client Secret.
- Không ghi thông tin bí mật vào tài liệu phát hành.
- Nếu chưa cấu hình OAuth, chức năng đăng nhập Google có thể chưa sử dụng được.

### Bước 8. Truy cập website

1. Mở XAMPP Control Panel.
2. Kiểm tra Apache và MySQL đang chạy.
3. Mở Chrome hoặc Edge.
4. Truy cập:

```text
http://localhost/BOOK_SHOP/
```

5. Kiểm tra trang chủ.
6. Kiểm tra các trang đăng nhập, đăng ký và chức năng theo vai trò.

**Địa chỉ website:**

`http://localhost/BOOK_SHOP/`

### Bước 9. Kết thúc sử dụng

1. Đăng xuất khỏi tài khoản thử nghiệm.
2. Mở XAMPP Control Panel.
3. Nhấn Stop tại Apache.
4. Nhấn Stop tại MySQL nếu không còn sử dụng.

## 6. HƯỚNG DẪN KIỂM THỬ

Bộ kiểm thử được đặt trong thư mục:

```text
BOOK_SHOP\tests\
```

### 6.1. Chạy bộ kiểm thử

Mở PowerShell tại thư mục gốc:

```powershell
cd "C:\xampp\htdocs\BOOK_SHOP"
```

Chạy:

```powershell
php tests/run_tests.php
```

Nếu muốn dùng PHP CLI của XAMPP:

```powershell
C:\xampp\php\php.exe tests/run_tests.php
```

### 6.2. Điều kiện kiểm thử

**Unit Test:**

- Cần PHP CLI phù hợp.
- Cần bật extension `pdo_sqlite` đối với các test sử dụng SQLite in-memory.
- Cần bật `mbstring` đối với các test sử dụng hàm xử lý chuỗi đa byte.

**Integration Test:**

- Cần MySQL đang hoạt động.
- Cần tạo database riêng `book_shop_test`.
- Cần kiểm tra cấu hình trong `tests/bootstrap.php` và các file liên quan.
- Không được chạy test ghi dữ liệu trên database thật.

**HTTP Integration Test:**

- Cần Apache đang chạy.
- Source phải được đặt đúng đường dẫn.
- Website phải truy cập được qua HTTP.

### 6.3. Tạo database dành riêng cho kiểm thử

1. Mở phpMyAdmin.
2. Tạo database tên:

```text
book_shop_test
```

3. Kiểm tra cấu hình database trong:

```text
tests/bootstrap.php
```

4. Đảm bảo các test tích hợp sử dụng database `book_shop_test`.
5. Chỉ import schema/dữ liệu kiểm thử theo hướng dẫn trong `tests/README.md`.

**CẢNH BÁO:** Không chạy các Integration Test có thao tác thêm, sửa hoặc xóa dữ liệu nếu chưa xác minh database đích. Tuyệt đối không để test trỏ vào database `book_shop` đang sử dụng cho website.

### 6.4. Lưu kết quả kiểm thử

Có thể lưu log bằng lệnh:

```powershell
php tests/run_tests.php 2>&1 | Tee-Object -FilePath .\tests\test-result.txt
```

Hoặc:

```powershell
C:\xampp\php\php.exe tests/run_tests.php 2>&1 | Tee-Object -FilePath .\tests\test-result.txt
```

Sau khi chạy, ghi nhận:

- Tổng số test.
- Số test PASS.
- Số test FAIL.
- Số test SKIP.
- Tổng assertions.
- Thời gian chạy.
- Phiên bản PHP và các extension đã bật.

Không tính SKIP là PASS.

### 6.5. Kết quả kiểm thử bàn giao

| Chỉ tiêu | Kết quả |
|---|---|
| Tổng số test | Chờ cập nhật từ log chạy cuối cùng |
| PASS | Chờ cập nhật |
| FAIL | Chờ cập nhật |
| SKIP | Chờ cập nhật |
| Assertions | Chờ cập nhật |
| Thời gian chạy | Chờ cập nhật |
| PHP CLI | Chờ ghi nhận |
| Extension | Chờ ghi nhận |
| File log | Đính kèm khi hoàn tất |

Không sử dụng số liệu từ môi trường kiểm thử khác để thay thế kết quả thực tế của máy nhóm.

## 7. LỖI CÓ THỂ GẶP VÀ CÁCH KHẮC PHỤC

| STT | Lỗi | Nguyên nhân có thể | Cách xử lý |
|---:|---|---|---|
| 1 | Không truy cập được `localhost` | Apache chưa chạy hoặc bị trùng cổng | Khởi động Apache, kiểm tra cổng 80/443. |
| 2 | Không truy cập được website | Sai vị trí thư mục hoặc sai đường dẫn | Kiểm tra source nằm đúng trong `htdocs/BOOK_SHOP`. |
| 3 | Lỗi kết nối database | MySQL chưa chạy hoặc sai thông tin kết nối | Kiểm tra MySQL và file `backend/core/db.php`. |
| 4 | Lỗi không tìm thấy bảng | Chưa import SQL hoặc import thiếu | Import lại đúng file `backend/database/book_shop.sql` vào database `book_shop`. |
| 5 | Lỗi thiếu `vendor/autoload.php` | Chưa chạy Composer | Chạy `composer install` tại thư mục gốc dự án. |
| 6 | Không nhận diện được `Google\Client` | Chưa cài thư viện Google API Client | Chạy lại `composer install` và kiểm tra `vendor/`. |
| 7 | Lỗi `mb_strimwidth()` | PHP chưa bật extension `mbstring` | Bật `mbstring` trong đúng cấu hình PHP đang chạy. |
| 8 | Unit Test bị SKIP | Thiếu `pdo_sqlite` | Bật extension `pdo_sqlite`. |
| 9 | Integration Test bị SKIP | Chưa tạo hoặc cấu hình sai `book_shop_test` | Kiểm tra database và `tests/bootstrap.php`. |
| 10 | HTTP Integration Test bị SKIP | Apache chưa chạy hoặc website chưa truy cập được | Khởi động Apache và kiểm tra URL website. |
| 11 | Google OAuth không hoạt động | Sai Client ID, Client Secret hoặc Redirect URI | Kiểm tra cấu hình OAuth trong Google Cloud Console và file cấu hình local. |

## 8. LỖI CÒN TỒN TẠI VÀ GIỚI HẠN PHIÊN BẢN

Các vấn đề dưới đây cần được nhóm xác nhận sau lần chạy cuối cùng:

| Nội dung | Ghi chú |
|---|---|
| PHP thiếu `mbstring` | Có thể gây lỗi ở các chức năng sử dụng hàm xử lý chuỗi đa byte. |
| PHP thiếu `pdo_sqlite` | Các Unit Test sử dụng SQLite in-memory có thể không chạy. |
| Chưa tạo database `book_shop_test` | Các Integration Test phụ thuộc MySQL có thể bị SKIP hoặc thất bại. |
| Apache chưa chạy | Các HTTP Integration Test không thể thực hiện bình thường. |
| Google OAuth | Cần cấu hình thông tin OAuth riêng trên từng môi trường. |
| Email | Phụ thuộc cấu hình email thực tế; kiểm tra cấu trúc cấu hình không chứng minh email đã gửi thành công. |
| Thanh toán | Chỉ nghiệm thu theo phương thức thực sự được triển khai và kiểm thử trong source. |

**Lỗi còn tồn tại tại thời điểm phát hành:**

....................................................................................

....................................................................................

Nếu không ghi nhận lỗi trong phạm vi đã kiểm tra, có thể ghi:

“Chưa ghi nhận lỗi còn tồn tại trong phạm vi kiểm tra đã thực hiện.”

Chỉ sử dụng nội dung này khi đã có kết quả kiểm tra thực tế.

## 9. CẤU TRÚC THƯ MỤC BÀN GIAO

| Thư mục/File | Chức năng |
|---|---|
| `backend/` | Xử lý nghiệp vụ và truy cập dữ liệu. |
| `backend/core/` | Kết nối database, xác thực và các thành phần dùng chung. |
| `backend/database/book_shop.sql` | File SQL khởi tạo database. |
| `frontend/` | Các trang giao diện theo từng vai trò. |
| `tests/` | Bộ kiểm thử tự động. |
| `uploads/` | Khu vực lưu trữ file tải lên nếu có. |
| `storage/` | Khu vực lưu trữ dữ liệu nội bộ nếu có. |
| `vendor/` | Thư viện Composer được cài đặt. |
| `composer.json` | Khai báo các thư viện phụ thuộc. |
| `composer.lock` | Khóa phiên bản thư viện. |

## 10. THÔNG TIN PHÁT HÀNH

| Thuộc tính | Nội dung |
|---|---|
| Phiên bản | 1.0 – Final Course Project |
| Ngày phát hành | ................................................ |
| Repository | https://github.com/hung-osshung/BOOK_SHOP |
| Commit Git bàn giao | ................................................ |
| Người phụ trách phát hành | Huỳnh Thị Giao Giao |
| Trạng thái | Chờ xác nhận kết quả kiểm thử cuối cùng |

## 11. LƯU Ý KHI BÀN GIAO

- Bàn giao đầy đủ mã nguồn.
- Bàn giao file SQL `backend/database/book_shop.sql`.
- Bàn giao `composer.json` và `composer.lock`.
- Có thể cài lại thư viện bằng `composer install`.
- Không công khai file chứa Client Secret, mật khẩu hoặc API key.
- Không đưa dữ liệu cá nhân hoặc dữ liệu thử nghiệm nhạy cảm lên repository công khai.
- Cung cấp tài khoản demo theo từng vai trò qua kênh riêng nếu giảng viên yêu cầu.
- Đính kèm kết quả kiểm thử thực tế.
- Đảm bảo commit bàn giao là phiên bản source cuối cùng đã kiểm tra.

## 12. XÁC NHẬN CỦA NHÓM

Các thành viên xác nhận thông tin phân công và tỷ lệ đóng góp trong tài liệu phản ánh đúng quá trình thực hiện dự án.

| STT | Họ và tên | Xác nhận |
|---:|---|---|
| 1 | Huỳnh Thị Giao Giao | Đã xác nhận |
| 2 | Nguyễn Khánh Hưng | Đã xác nhận |
| 3 | Nguyễn Nhật Ánh Hồng | Đã xác nhận |
| 4 | Nguyễn Hoàng Phương | Đã xác nhận |

---
