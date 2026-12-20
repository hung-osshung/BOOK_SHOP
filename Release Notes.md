# BÁO CÁO PHÁT HÀNH SẢN PHẨM
## RELEASE NOTES – BOOK SHOP

**Học phần:** Xây dựng mô-đun thương mại điện tử

| Thông tin | Nội dung |
|:---|:---|
| Tên sản phẩm | BOOK SHOP – Website thương mại điện tử sách |
| Phiên bản | 1.0 – Final Course Project |
| Lớp | 24CNTT2 – Thứ 5, tiết 10–11–12 |
| Nhóm | Huỳnh Thị Giao Giao – Nguyễn Khánh Hưng – Nguyễn Nhật Ánh Hồng – Nguyễn Hoàng Phương |
| Mã nguồn | https://github.com/hung-osshung/BOOK_SHOP |
| Môi trường phát triển | Windows, XAMPP, PHP 8.5.12, Composer 2.11.2, MySQL |

---

## 1. Mục đích tài liệu

Release Notes cung cấp thông tin về phiên bản sản phẩm được bàn giao, phân công công việc và tỷ lệ đóng góp của từng thành viên, đồng thời hướng dẫn cài đặt và khởi chạy BOOK SHOP trên máy tính Windows sử dụng XAMPP.

Tài liệu được trình bày theo trình tự từng bước, nêu rõ đường dẫn, tên cơ sở dữ liệu, câu lệnh và kết quả cần đạt nhằm giúp giảng viên hoặc người tiếp nhận có thể tự cài đặt và kiểm tra hệ thống.

## 2. Thông tin nhóm và phân công công việc

Nhóm gồm 04 thành viên. Bảng phân công dưới đây thể hiện phạm vi công việc chính trong quá trình phát triển dự án. Các thành viên có thể phối hợp kiểm thử, tích hợp và hỗ trợ lẫn nhau trong quá trình thực hiện.

| Thành viên | Vai trò | Nhiệm vụ chính | Tỷ lệ đóng góp* |
|:---|:---|:---|---:|
| Huỳnh Thị Giao Giao | Trưởng nhóm – Admin & tích hợp | Điều phối nhóm; tích hợp khu vực quản trị; phụ trách các chức năng quản lý người dùng, shop, banner, báo cáo, khiếu nại và tài chính theo phân công; tổng hợp và hoàn thiện hồ sơ bàn giao. | 34% |
| Nguyễn Khánh Hưng | Cơ sở dữ liệu – phối hợp Admin | Thiết kế và chuẩn bị cơ sở dữ liệu, SQL; phối hợp tích hợp trang quản trị, trang tổng quan và thống kê; hỗ trợ kiểm tra dữ liệu và kết nối chức năng. | 27% |
| Nguyễn Nhật Ánh Hồng | Người mua | Phát triển khu vực người mua và các nghiệp vụ liên quan như giỏ hàng, yêu thích, đặt hàng, thanh toán, theo dõi đơn hàng, đánh giá và các chức năng sau mua theo phạm vi source code. | 22% |
| Nguyễn Hoàng Phương | Người bán | Phát triển khu vực người bán gồm quản lý shop, sản phẩm, phiên bản, tồn kho, đơn hàng, khuyến mãi, vận chuyển, báo cáo và các chức năng liên quan. | 17% |
| **Tổng cộng** | | | **100%** |

**Lưu ý về tỷ lệ đóng góp:** Các tỷ lệ 30% – 25% – 25% – 20% hiện là tỷ lệ đề xuất để nhóm thảo luận, chưa phải số liệu đã được xác nhận. Trước khi nộp, nhóm cần thống nhất tỷ lệ dựa trên khối lượng công việc thực tế, mức độ hoàn thành, thời gian tham gia và đóng góp trong quá trình tích hợp, kiểm thử. Tổng tỷ lệ sau khi thống nhất phải bằng 100%.

Nhóm cần bổ sung họ tên đầy đủ của Hưng, Hồng và Phương theo danh sách lớp.

## 3. Giới thiệu phiên bản bàn giao

BOOK SHOP là website thương mại điện tử hỗ trợ hoạt động mua bán sách trực tuyến. Hệ thống cung cấp các khu vực chức năng dành cho khách truy cập, người mua, người bán, nhân viên và quản trị viên.

Phiên bản bàn giao bao gồm mã nguồn PHP, giao diện website, cơ sở dữ liệu MySQL và bộ kiểm thử được tổ chức trong thư mục `tests/`.

### 3.1. Các nhóm chức năng chính

- **Khách truy cập và tài khoản:** Xem trang chủ, tìm kiếm và xem thông tin sách, đăng ký, đăng nhập, đăng xuất và quản lý tài khoản.
- **Người mua:** Quản lý giỏ hàng, danh sách yêu thích, đặt hàng, theo dõi đơn hàng, đánh giá, trả hàng, thư viện nội dung số và thông báo.
- **Người bán:** Quản lý shop, sản phẩm, phiên bản, tồn kho, đơn hàng, khuyến mãi, vận chuyển, tài chính và báo cáo.
- **Nhân viên:** Xem công việc được giao và hỗ trợ, xử lý yêu cầu theo quyền được cấp.
- **Quản trị viên:** Quản lý người dùng, nhân viên, shop, sản phẩm, danh mục, banner, tài chính, khiếu nại, cấu hình và thống kê.

## 4. Yêu cầu trước khi cài đặt

| Thành phần | Yêu cầu |
|:---|:---|
| Hệ điều hành | Windows 10/11 |
| Web server và PHP | XAMPP có Apache và PHP 8.x. Môi trường phát triển sử dụng PHP 8.5.12. |
| Cơ sở dữ liệu | MySQL đi kèm XAMPP |
| Composer | Composer 2.x để cài đặt thư viện PHP. Môi trường phát triển sử dụng Composer 2.11.2. |
| Trình duyệt | Google Chrome, Microsoft Edge hoặc trình duyệt hiện đại tương đương |
| Mã nguồn | Thư mục `BOOK_SHOP` được đặt trong thư mục `htdocs` của XAMPP |

## 5. Hướng dẫn cài đặt và chạy Source Code trên Windows/XAMPP

Thực hiện lần lượt theo đúng thứ tự dưới đây.

**Đường dẫn cài đặt XAMPP được sử dụng trong tài liệu:** `C:\xampp`

Nếu XAMPP được cài ở ổ đĩa hoặc thư mục khác, thay `C:\xampp` bằng đường dẫn thực tế trên máy tính.

### Bước 1. Cài đặt và khởi động XAMPP

1. Cài đặt XAMPP có Apache, MySQL và PHP 8.x.
2. Mở **XAMPP Control Panel**.
3. Nhấn **Start** tại hai dòng Apache và MySQL.
4. Chờ cả hai dịch vụ chuyển sang trạng thái **Running**.
5. Mở trình duyệt và truy cập:

   `http://localhost/`

**Kết quả mong đợi:** Trang XAMPP xuất hiện, chứng tỏ Apache đã hoạt động.

Nếu Apache hoặc MySQL không khởi động được, cần kiểm tra log và xử lý xung đột cổng trước khi tiếp tục.

### Bước 2. Đưa mã nguồn vào thư mục htdocs

Có hai cách lấy mã nguồn.

**Cách A – Clone bằng Git**

Mở PowerShell và chạy:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/hung-osshung/BOOK_SHOP.git
```

**Cách B – Tải ZIP từ GitHub**

1. Truy cập repository: https://github.com/hung-osshung/BOOK_SHOP
2. Chọn **Code**.
3. Chọn **Download ZIP**.
4. Giải nén và đổi tên thư mục dự án thành `BOOK_SHOP`.

Sau khi hoàn tất, đường dẫn cần có dạng:

```text
C:\xampp\htdocs\BOOK_SHOP\index.php
```

Không để thư mục bị lồng hai lần thành:

```text
C:\xampp\htdocs\BOOK_SHOP\BOOK_SHOP\index.php
```

**Lưu ý:** Nếu nhóm có thay đổi chỉ tồn tại trên máy cá nhân nhưng chưa cập nhật lên GitHub, bản clone hoặc ZIP tải từ GitHub sẽ chưa chứa những thay đổi đó. Cần bàn giao đúng phiên bản source code cuối cùng đã được kiểm tra.

### Bước 3. Tạo cơ sở dữ liệu book_shop

1. Mở trình duyệt.
2. Truy cập:

   `http://localhost/phpmyadmin/`

3. Chọn mục **New (Mới)** ở thanh bên trái.
4. Nhập tên cơ sở dữ liệu:

   `book_shop`

5. Nếu giao diện yêu cầu chọn bộ đối chiếu, chọn:

   `utf8mb4_unicode_ci`

6. Nhấn **Create (Tạo)**.

**Kết quả mong đợi:** Database `book_shop` xuất hiện trong danh sách bên trái của phpMyAdmin.

### Bước 4. Import cấu trúc và dữ liệu SQL

1. Trong phpMyAdmin, chọn database `book_shop`.
2. Chọn tab **Import (Nhập)**.
3. Nhấn **Choose File (Chọn tệp)**.
4. Chọn file:

   `BOOK_SHOP\backend\database\book_shop.sql`

5. Giữ định dạng SQL.
6. Kéo xuống cuối trang và nhấn **Import/Go (Thực hiện)**.
7. Chờ thông báo nhập dữ liệu thành công.

**Kết quả mong đợi:** Các bảng được tạo và hiển thị trong database `book_shop`.

Nếu file SQL vượt quá giới hạn tải lên của phpMyAdmin, có thể sử dụng dòng lệnh MySQL hoặc điều chỉnh giới hạn upload của PHP. Không tự ý bỏ qua các bảng trong file SQL.

### Bước 5. Kiểm tra cấu hình kết nối database

Mở file bằng VS Code hoặc trình soạn thảo mã nguồn:

```text
BOOK_SHOP\backend\core\db.php
```

Kiểm tra thông tin kết nối:

| Thông số | Giá trị mặc định của môi trường phát triển |
|:---|:---|
| Host | `localhost` |
| Database | `book_shop` |
| Username | `root` |
| Password | Để trống, chỉ đúng nếu MySQL trên máy không đặt mật khẩu |

Nếu máy tính đã đặt mật khẩu cho MySQL hoặc sử dụng cổng khác, cập nhật cấu hình tương ứng với môi trường thực tế.

Không đổi tên database thành `book_shop_test` khi chạy website thông thường.

### Bước 6. Cài đặt thư viện PHP bằng Composer

1. Mở PowerShell.
2. Di chuyển đến thư mục gốc dự án:

```powershell
cd "C:\xampp\htdocs\BOOK_SHOP"
```

3. Chạy lệnh:

```powershell
composer install
```

4. Chờ Composer tải và cài đặt các package được khai báo trong `composer.json` và `composer.lock`.

Sau khi hoàn tất, thư mục `vendor/` và file `vendor/autoload.php` sẽ được tạo.

**Kiểm tra thư viện Google API Client:**

```powershell
php -r "require 'vendor/autoload.php'; echo class_exists('Google\Client') ? 'GOOGLE CLIENT OK' : 'GOOGLE CLIENT MISSING';"
```

**Kết quả mong đợi:**

```text
GOOGLE CLIENT OK
```

Nếu PowerShell không nhận lệnh `composer` hoặc `php`, cần kiểm tra Composer/PHP đã được cài đặt và thêm vào biến môi trường `PATH`. Sau khi cập nhật, mở cửa sổ PowerShell mới.

### Bước 7. Cấu hình đăng nhập Google (không bắt buộc)

Bước này chỉ cần thực hiện nếu muốn sử dụng chức năng đăng nhập bằng Google.

1. Truy cập Google Cloud Console bằng tài khoản Google của nhóm.
2. Tạo hoặc chọn một project.
3. Cấu hình OAuth consent screen.
4. Tạo OAuth Client ID với loại **Web application**.
5. Thêm Authorized redirect URI:

   `http://localhost/BOOK_SHOP/backend/auth/google.php`

6. Tạo file cấu hình riêng:

   `BOOK_SHOP\backend\core\google_config.local.php`

7. Điền `client_id`, `client_secret` và `redirect_uri` theo cấu trúc mà file `google_config.php` yêu cầu.

**Lưu ý bảo mật:**

- Không đăng `client_secret` lên GitHub hoặc báo cáo công khai.
- Không gửi API key, mật khẩu hoặc thông tin xác thực trong nhóm chat không an toàn.
- File `google_config.local.php` phải được giữ ngoài Git.

Nếu không cấu hình Google OAuth, các chức năng tài khoản thông thường vẫn có thể sử dụng; riêng chức năng đăng nhập Google có thể không hoạt động.

### Bước 8. Khởi chạy website

1. Mở lại XAMPP Control Panel.
2. Bảo đảm Apache và MySQL đang ở trạng thái **Running**.
3. Mở Google Chrome hoặc Microsoft Edge.
4. Nhập địa chỉ:

   `http://localhost/BOOK_SHOP/`

5. Kiểm tra trang chủ BOOK SHOP.
6. Thử mở trang đăng nhập và kiểm tra các đường dẫn điều hướng.
7. Nếu có tài khoản kiểm thử do nhóm chuẩn bị, đăng nhập để kiểm tra các chức năng theo vai trò.

**Địa chỉ website:**

`http://localhost/BOOK_SHOP/`

Không sử dụng tài khoản cá nhân hoặc mật khẩu thật trong buổi chấm.

### Bước 9. Tắt hệ thống sau khi sử dụng

1. Đăng xuất khỏi tài khoản thử nghiệm.
2. Quay lại XAMPP Control Panel.
3. Nhấn **Stop** tại Apache.
4. Nhấn **Stop** tại MySQL.
5. Đóng trình duyệt nếu không còn sử dụng.

## 6. Kiểm tra nhanh sau khi cài đặt

| STT | Nội dung cần kiểm tra | Kết quả mong đợi |
|---:|:---|:---|
| 1 | Truy cập `http://localhost/` | Apache hoạt động. |
| 2 | Database `book_shop` xuất hiện trong phpMyAdmin | Database đã được tạo. |
| 3 | Các bảng được import từ `book_shop.sql` | Cấu trúc dữ liệu đã có. |
| 4 | Chạy `composer install` | Thư mục `vendor/` được tạo, không có lỗi dependency. |
| 5 | Truy cập `http://localhost/BOOK_SHOP/` | Trang chủ hiển thị. |
| 6 | Đăng ký/đăng nhập tài khoản thử nghiệm | Tài khoản được xử lý đúng theo luồng hệ thống. |
| 7 | Đăng nhập Google (nếu đã cấu hình OAuth) | Google xác thực và chuyển về ứng dụng. |
| 8 | Truy cập các khu vực theo vai trò | Chức năng hiển thị và xử lý theo quyền được thiết kế. |

## 7. Hướng dẫn chạy bộ kiểm thử

Bộ kiểm thử được đặt trong thư mục `tests/` của dự án.

**Bước 1:** Mở PowerShell.

**Bước 2:** Di chuyển đến thư mục gốc dự án:

```powershell
cd "C:\xampp\htdocs\BOOK_SHOP"
```

**Bước 3:** Chạy bộ kiểm thử:

```powershell
php tests/run_tests.php
```

**Bước 4:** Đọc phần tổng kết kết quả mà chương trình in ra, ghi nhận số lượng:

- `PASS`: Các trường hợp kiểm thử đạt yêu cầu.
- `FAIL`: Các trường hợp kiểm thử không đạt yêu cầu.
- `SKIP`: Các trường hợp kiểm thử bị bỏ qua do thiếu điều kiện thực thi.

Không xem `SKIP` là `PASS`.

Một số integration test cần MySQL và database kiểm thử riêng. Nếu muốn chạy đầy đủ các integration test, thực hiện theo hướng dẫn trong `tests/README.md` và sử dụng database kiểm thử theo cấu hình bộ test.

**Cảnh báo:** Tuyệt đối không chạy các bài kiểm thử có khả năng thay đổi hoặc xóa dữ liệu trên database đang sử dụng thật.

Trước khi nộp báo cáo, nhóm cần lưu lại ảnh chụp màn hình hoặc log kết quả chạy test thực tế.

## 8. Xử lý một số lỗi thường gặp

| Hiện tượng | Nguyên nhân thường gặp | Cách xử lý |
|:---|:---|:---|
| Không mở được `localhost` | Apache chưa chạy hoặc cổng 80/443 bị chương trình khác chiếm. | Mở XAMPP, kiểm tra log Apache; xử lý xung đột cổng và truy cập đúng URL. |
| Không mở được `localhost/BOOK_SHOP` | Đặt sai thư mục hoặc thư mục `BOOK_SHOP` bị lồng hai lần. | Kiểm tra có file `index.php` tại `htdocs/BOOK_SHOP/index.php`. |
| Lỗi kết nối database | MySQL chưa chạy hoặc sai tên database, tài khoản, mật khẩu. | Start MySQL; kiểm tra database `book_shop` và thông tin trong `backend/core/db.php`. |
| Không tìm thấy bảng | Chưa import SQL hoặc import nhầm database. | Chọn đúng database `book_shop` và import lại `backend/database/book_shop.sql`. |
| PowerShell không nhận lệnh Composer | Composer chưa được cài hoặc chưa có trong `PATH`. | Cài Composer, mở PowerShell mới và chạy `composer --version`. |
| Thiếu `vendor/autoload.php` | Chưa chạy `composer install` hoặc cài package thất bại. | Chạy `composer install` tại thư mục chứa `composer.json`. |
| Đăng nhập Google báo lỗi `redirect_uri` | Redirect URI trong Google Cloud không trùng URI ứng dụng. | Đối chiếu chính xác `http://localhost/BOOK_SHOP/backend/auth/google.php`. |
| Lỗi 404 khi mở trang | Sai URL gốc hoặc `ROOT`/`BASE` không khớp đường dẫn cài đặt. | Đặt dự án trong `htdocs/BOOK_SHOP` và kiểm tra cấu hình đường dẫn trong `backend/core/app.php`. |

## 9. Cấu trúc thư mục bàn giao

| Đường dẫn | Chức năng |
|:---|:---|
| `backend/` | Các xử lý nghiệp vụ và truy cập dữ liệu. |
| `backend/core/` | Khởi tạo ứng dụng, kết nối database, hàm dùng chung và xác thực. |
| `backend/database/book_shop.sql` | File SQL tạo cấu trúc và dữ liệu ban đầu. |
| `frontend/` | Các trang giao diện website theo vai trò. |
| `tests/` | Unit test, integration test và kiểm thử HTTP. |
| `uploads/` | Tệp được tải lên trong quá trình sử dụng (nếu có). |
| `storage/` | Dữ liệu lưu trữ nội bộ của ứng dụng (nếu có). |
| `vendor/` | Thư viện được Composer cài đặt; có thể tạo lại bằng `composer install`. |
| `composer.json` / `composer.lock` | Khai báo và khóa phiên bản thư viện PHP. |

## 10. Lưu ý khi bàn giao và phát hành

1. Source code bàn giao phải là phiên bản cuối cùng đã được nhóm kiểm tra.
2. Cần kèm file `backend/database/book_shop.sql` để giảng viên có thể tạo database.
3. Cần kèm `composer.json` và `composer.lock`. Không bắt buộc đưa thư mục `vendor/` lên repository nếu người tiếp nhận có thể chạy `composer install`.
4. Không đưa `google_config.local.php`, mật khẩu, Client Secret, API key hoặc dữ liệu cá nhân lên GitHub.
5. Nếu giảng viên yêu cầu tài khoản demo theo từng vai trò, nhóm cung cấp qua kênh riêng. Không ghi mật khẩu thật vào repository công khai.
6. Điền ngày phát hành, họ tên đầy đủ của các thành viên và tỷ lệ đóng góp đã được nhóm thống nhất.
7. Cập nhật kết quả kiểm thử thực tế trước khi xuất bản PDF và nộp sản phẩm.

## 11. Xác nhận của nhóm

Các thành viên xác nhận nội dung phân công và tỷ lệ đóng góp trong Release Notes phản ánh đúng quá trình thực hiện dự án.
