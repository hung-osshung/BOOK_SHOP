# BÁO CÁO DỰ ÁN CUỐI KỲ
# BOOK SHOP
## REQUIREMENT & DESIGN

**Học phần:** Xây dựng mô-đun thương mại điện tử
**Lớp:** 24CNTT2 - T5 (tiết 10-11-12)
**Nhóm thực hiện:** 
Huỳnh Thị Giao Giao - Nguyễn Khánh Hưng - Nguyễn Hoàng Phương  - Nguyễn Nhật Ánh Hồng


# THÔNG TIN TÀI LIỆU
| Thuộc tính | Giá trị |
|:---|:---|
| Tên hệ thống | BOOK SHOP – Website thương mại điện tử sách |
| Phiên bản tài liệu | 1.0 – Bản bàn giao cuối kỳ |
| Mã nguồn | [GitHub – BOOK_SHOP](https://github.com/hung-osshung/BOOK_SHOP) |
| Công nghệ chính | PHP, MySQL, HTML, CSS, JavaScript, PDO, XAMPP |
| Cơ sở dữ liệu | `book_shop` |

---

# 1. GIỚI THIỆU

BOOK SHOP là hệ thống thương mại điện tử hỗ trợ hoạt động mua bán sách trực tuyến. Hệ thống cung cấp các chức năng dành cho khách truy cập, người mua, người bán, nhân viên và quản trị viên.

Người dùng có thể tìm kiếm và xem sách; người mua quản lý giỏ hàng, đơn hàng và thư viện nội dung số; người bán quản lý cửa hàng, sản phẩm, tồn kho và đơn hàng; nhân viên tiếp nhận công việc và hỗ trợ; quản trị viên quản lý và giám sát hoạt động toàn hệ thống.

## 1.1. Mục tiêu

- Tin học hóa quy trình giới thiệu, tìm kiếm và kinh doanh sách trực tuyến.
- Hỗ trợ nhiều vai trò với các khu vực chức năng tương ứng.
- Quản lý tập trung sản phẩm, phiên bản sách, đơn hàng, thanh toán, đánh giá và hỗ trợ.
- Cung cấp công cụ quản trị để kiểm duyệt nội dung và theo dõi hoạt động.
- Đảm bảo dữ liệu được lưu trữ tập trung trong MySQL và thao tác thông qua PDO.

## 1.2. Phạm vi

Tài liệu mô tả các chức năng được thể hiện trong mã nguồn hiện có của dự án.

Các quy trình thanh toán trực tuyến, gửi email, OAuth Google hoặc tích hợp bên thứ ba phụ thuộc cấu hình môi trường và thông tin xác thực hợp lệ. Không mặc định rằng các dịch vụ bên ngoài đã được cấu hình trên mọi máy triển khai.

# 2. CÁC TÁC NHÂN

| Tác nhân | Mô tả | Nhóm chức năng chính |
|:---|:---|:---|
| Khách truy cập | Người dùng chưa đăng nhập | Xem trang chủ, tìm kiếm, xem thông tin sách/cửa hàng, đăng ký và đăng nhập. |
| Người mua | Tài khoản có vai trò `nguoi_mua` | Giỏ hàng, yêu thích, đặt hàng, theo dõi/hủy đơn theo điều kiện, đánh giá, trả hàng, thư viện và hỗ trợ. |
| Người bán | Tài khoản có vai trò `nguoi_ban` | Quản lý shop, sản phẩm, phiên bản, tồn kho, khuyến mãi, đơn hàng, vận chuyển, tài chính và báo cáo. |
| Nhân viên | Tài khoản có vai trò `nhan_vien` | Xem/nhận công việc được giao, xử lý yêu cầu hỗ trợ và các tác vụ được phân công. |
| Quản trị viên | Tài khoản có vai trò `admin` | Quản lý người dùng, nhân viên, shop, sản phẩm, danh mục, banner, cấu hình, tài chính, khiếu nại và thống kê. |

# 3. YÊU CẦU CHỨC NĂNG

## 3.1. Chức năng công khai và tài khoản

- Hiển thị trang chủ và danh sách sách/cửa hàng.
- Tìm kiếm, lọc và xem chi tiết sản phẩm.
- Đăng ký, đăng nhập, đăng xuất và khôi phục mật khẩu.
- Hỗ trợ đăng nhập Google khi đã cấu hình đầy đủ OAuth Client ID, Client Secret, Redirect URI và các thư viện cần thiết.
- Quản lý hồ sơ và thông tin tài khoản.

## 3.2. Chức năng người mua

- Thêm, cập nhật số lượng và xóa sản phẩm khỏi giỏ hàng.
- Quản lý danh sách yêu thích.
- Thực hiện quy trình đặt hàng và lựa chọn phương thức thanh toán theo cấu hình hệ thống.
- Xem đơn hàng, theo dõi trạng thái và hủy đơn khi thỏa điều kiện nghiệp vụ.
- Xác nhận đã nhận hàng, đánh giá sản phẩm và gửi yêu cầu trả hàng.
- Truy cập thư viện đối với sản phẩm điện tử đủ điều kiện.
- Xem thông báo và sử dụng chức năng hỗ trợ.

## 3.3. Chức năng người bán

- Quản lý thông tin cửa hàng và hồ sơ shop.
- Thêm/sửa sản phẩm, quản lý phiên bản bản in/điện tử và thông tin hiển thị.
- Quản lý tồn kho, ngưỡng cảnh báo và tình trạng kinh doanh.
- Quản lý mã giảm giá và chương trình khuyến mãi.
- Tiếp nhận và cập nhật trạng thái đơn hàng; theo dõi vận chuyển.
- Xem báo cáo, thống kê, doanh thu và thông tin tài chính.

## 3.4. Chức năng nhân viên

- Xem danh sách công việc được giao và cập nhật tiến độ/kết quả.
- Tiếp nhận, trao đổi và xử lý yêu cầu hỗ trợ theo quyền được cấp.
- Thực hiện các nghiệp vụ được quản trị viên phân công.

## 3.5. Chức năng quản trị

- Quản lý tài khoản người dùng và nhân viên.
- Kiểm duyệt sản phẩm và quản lý trạng thái cửa hàng.
- Quản lý danh mục, banner và cấu hình hệ thống.
- Quản lý đánh giá, khiếu nại, báo cáo và tài chính.
- Phân công công việc cho nhân viên và theo dõi thống kê.

# 4. YÊU CẦU PHI CHỨC NĂNG

| Nhóm | Yêu cầu |
|:---|:---|
| Bảo mật | Mật khẩu lưu dạng hash; truy vấn tham số hóa PDO; kiểm tra phiên đăng nhập và vai trò ở các khu vực cần bảo vệ; không công khai khóa bí mật OAuth. |
| Toàn vẹn dữ liệu | Các thao tác liên quan đơn hàng, tồn kho và tài chính cần duy trì tính nhất quán; sử dụng transaction ở các luồng phù hợp. |
| Tương thích | Chạy trên môi trường PHP 8.x, MySQL/MariaDB và Apache thông qua XAMPP; giao diện sử dụng trình duyệt hiện đại. |
| Khả năng sử dụng | Giao diện tiếng Việt, điều hướng theo vai trò, hiển thị trạng thái và thông báo phù hợp. |
| Bảo trì | Mã nguồn phân chia frontend, backend, core, database và tests; cấu hình môi trường tách khỏi thông tin bí mật. |

# 5. THIẾT KẾ TỔNG THỂ

## 5.1. Kiến trúc hệ thống

Hệ thống triển khai theo mô hình ứng dụng web PHP dạng phân lớp đơn giản.

Người dùng thao tác qua các trang giao diện trong `frontend`; các trang gọi hoặc require xử lý nghiệp vụ tương ứng trong `backend`; lớp `core` cung cấp kết nối cơ sở dữ liệu, hàm dùng chung, xác thực và kiểm soát vai trò. Dữ liệu được lưu trữ trong MySQL.

| Thành phần | Vai trò |
|:---|:---|
| `frontend/` | Các trang giao diện theo khu vực: admin, người mua, người bán, nhân viên, tài khoản, xác thực và trang công khai. |
| `backend/` | Xử lý nghiệp vụ, truy vấn dữ liệu và thao tác theo từng vai trò. |
| `backend/core/` | Khởi tạo ứng dụng, kết nối PDO, hàm dùng chung, xác thực, hỗ trợ và giao việc. |
| `backend/database/book_shop.sql` | Lược đồ và dữ liệu khởi tạo cơ sở dữ liệu. |
| `tests/` | Bộ kiểm thử PHP gồm Unit Test, Integration Test và kiểm tra HTTP. |

## 5.2. Thiết kế dữ liệu

Cơ sở dữ liệu `book_shop` được khởi tạo từ tệp:

`backend/database/book_shop.sql`

Các nhóm dữ liệu chính được nhận diện từ nghiệp vụ và bộ kiểm thử gồm:

| Nhóm dữ liệu | Các bảng/đối tượng tiêu biểu |
|:---|:---|
| Tài khoản và phân quyền | `nguoi_dung` |
| Cửa hàng và sản phẩm | `shop`, `san_pham`, `phien_ban`, `danh_muc`, `banner` |
| Mua bán | `gio_hang`, `yeu_thich`, `dat_hang`, `don_hang`, `don_hang_ct`, `ma_giam_gia` |
| Sau bán | `danh_gia`, `tra_hang`, `thu_vien`, `thong_bao` |
| Vận hành nội bộ | `giao_viec`, `ho_tro`, `lich_su_xu_ly`, `cau_hinh` |
| Tài chính | Các bảng ví, giao dịch và rút tiền được định nghĩa trong tệp SQL của dự án. |

**Lưu ý:** Danh sách trên mô tả các nhóm dữ liệu tiêu biểu, không thay thế lược đồ cơ sở dữ liệu chi tiết. Khi cập nhật thiết kế cần đối chiếu trực tiếp với tệp SQL hiện hành.

## 5.3. Luồng nghiệp vụ tiêu biểu

| Luồng nghiệp vụ | Các bước khái quát |
|:---|:---|
| Mua sách | Tìm kiếm → Xem chi tiết → Thêm giỏ → Cập nhật giỏ → Đặt hàng → Theo dõi đơn → Nhận hàng/Đánh giá. |
| Bán sách | Đăng ký/có shop → Tạo sản phẩm và phiên bản → Chờ kiểm duyệt nếu áp dụng → Quản lý tồn kho → Xử lý đơn → Theo dõi doanh thu. |
| Hỗ trợ | Người dùng gửi yêu cầu → Nhân viên tiếp nhận → Trao đổi/xử lý → Cập nhật kết quả và đóng yêu cầu. |
| Quản trị | Quản trị viên đăng nhập → Quản lý người dùng/shop/sản phẩm/danh mục → Phân công nhân viên → Giám sát báo cáo. |

# 6. GIẢ ĐỊNH VÀ GIỚI HẠN

- Cấu hình database mặc định trong mã nguồn sử dụng `localhost`, database `book_shop`, user `root`; mật khẩu cần điều chỉnh nếu môi trường thực tế khác.
- Tích hợp Google OAuth yêu cầu cấu hình riêng tại `backend/core/google_config.local.php`; không đưa `client_secret` vào kho mã nguồn công khai.
- Các cổng thanh toán, email hoặc dịch vụ bên ngoài chỉ hoạt động khi có cấu hình và tài khoản hợp lệ.
- Sơ đồ dữ liệu chi tiết cần đối chiếu trực tiếp với tệp SQL `backend/database/book_shop.sql` khi cập nhật phiên bản.

# 7. THAM CHIẾU

| Nội dung | Đường dẫn |
|:---|:---|
| Mã nguồn dự án | [GitHub – BOOK_SHOP](https://github.com/hung-osshung/BOOK_SHOP) |
| Tệp cơ sở dữ liệu | `backend/database/book_shop.sql` |
| Tài liệu bộ kiểm thử | `tests/README.md` |

---

**KẾT THÚC TÀI LIỆU REQUIREMENT & DESIGN**

