# REQUIREMENT & DESIGN
# BOOK SHOP – WEBSITE THƯƠNG MẠI ĐIỆN TỬ SÁCH

**Học phần:** Xây dựng mô-đun thương mại điện tử  
**Lớp:** 24CNTT2 – Thứ 5, tiết 10–11–12   
**Nhóm:** 4   
**Thành viên:** Huỳnh Thị Giao Giao, Nguyễn Khánh Hưng, Nguyễn Nhật Ánh Hồng, Nguyễn Hoàng Phương  
**Phiên bản tài liệu:** 1.0 – Final Course Project  
**Năm thực hiện:** 2026

---

## 1. GIỚI THIỆU DỰ ÁN

### 1.1. Tổng quan

BOOK SHOP là hệ thống website thương mại điện tử được xây dựng nhằm hỗ trợ hoạt động mua bán sách trực tuyến. Hệ thống cho phép người dùng tìm kiếm, xem thông tin và mua sách; đồng thời hỗ trợ người bán quản lý cửa hàng, sản phẩm, tồn kho và đơn hàng.

Bên cạnh các chức năng mua bán, hệ thống còn cung cấp khu vực quản trị dành cho nhân viên và quản trị viên nhằm hỗ trợ quản lý tài khoản, kiểm duyệt sản phẩm, xử lý yêu cầu hỗ trợ và theo dõi hoạt động kinh doanh.

Hệ thống được phát triển bằng PHP, MySQL, HTML, CSS và JavaScript, sử dụng PDO để kết nối và thao tác với cơ sở dữ liệu.

### 1.2. Mục tiêu

- Xây dựng website thương mại điện tử chuyên về sách.
- Hỗ trợ quy trình mua và bán sách trực tuyến.
- Quản lý tập trung tài khoản, sản phẩm, đơn hàng và dữ liệu liên quan.
- Phân chia chức năng theo từng vai trò người dùng.
- Hỗ trợ quản trị viên kiểm soát hoạt động của hệ thống.
- Xây dựng cấu trúc mã nguồn dễ quản lý, kiểm thử và bảo trì.

### 1.3. Phạm vi hệ thống

Hệ thống bao gồm các nhóm chức năng:

- Chức năng dành cho khách truy cập.
- Chức năng dành cho người mua.
- Chức năng dành cho người bán.
- Chức năng dành cho nhân viên.
- Chức năng dành cho quản trị viên.

Các dịch vụ bên ngoài như Google OAuth và email phụ thuộc vào cấu hình tương ứng. Việc mã nguồn có xử lý tích hợp không đồng nghĩa dịch vụ đã được cấu hình và kiểm thử thành công trên mọi môi trường.

## 2. ĐỐI TƯỢNG SỬ DỤNG

| Đối tượng | Mô tả |
|---|---|
| Khách truy cập | Người chưa đăng nhập, có thể xem và tìm kiếm sách, đăng ký và đăng nhập. |
| Người mua | Người dùng có vai trò `nguoi_mua`, thực hiện các hoạt động mua sắm và quản lý đơn hàng. |
| Người bán | Người dùng có vai trò `nguoi_ban`, quản lý cửa hàng, sản phẩm và hoạt động kinh doanh. |
| Nhân viên | Người dùng có vai trò `nhan_vien`, xử lý công việc được giao và yêu cầu hỗ trợ. |
| Quản trị viên | Người dùng có vai trò `admin`, quản lý và giám sát toàn bộ hệ thống theo quyền được cấp. |

## 3. YÊU CẦU CHỨC NĂNG

### 3.1. Chức năng khách truy cập

- Xem trang chủ.
- Xem danh sách sản phẩm.
- Tìm kiếm và lọc sách.
- Xem thông tin chi tiết sản phẩm.
- Xem thông tin cửa hàng.
- Đăng ký tài khoản.
- Đăng nhập và đăng xuất.

### 3.2. Chức năng người mua

- Quản lý thông tin cá nhân.
- Thêm, cập nhật và xóa sản phẩm trong giỏ hàng.
- Quản lý danh sách yêu thích.
- Đặt hàng và lựa chọn phương thức thanh toán được hệ thống hỗ trợ.
- Xem danh sách đơn hàng.
- Theo dõi trạng thái đơn hàng.
- Hủy đơn hàng khi đáp ứng điều kiện nghiệp vụ.
- Xác nhận nhận hàng.
- Đánh giá sản phẩm.
- Gửi yêu cầu trả hàng.
- Truy cập thư viện đối với sản phẩm điện tử đủ điều kiện.
- Xem thông báo.
- Gửi và theo dõi yêu cầu hỗ trợ.

### 3.3. Chức năng người bán

- Quản lý thông tin cửa hàng.
- Thêm, sửa và quản lý sản phẩm.
- Quản lý các phiên bản sản phẩm.
- Quản lý số lượng tồn kho.
- Quản lý mã giảm giá và chương trình khuyến mãi.
- Xem và xử lý đơn hàng.
- Cập nhật trạng thái xử lý và vận chuyển.
- Theo dõi doanh thu.
- Xem thống kê và báo cáo kinh doanh.
- Quản lý các thông tin tài chính theo chức năng được triển khai.

### 3.4. Chức năng nhân viên

- Xem danh sách công việc được giao.
- Tiếp nhận và cập nhật tiến độ công việc.
- Xử lý yêu cầu hỗ trợ.
- Theo dõi trạng thái các yêu cầu được phân công.
- Thực hiện các nghiệp vụ được quản trị viên cấp quyền.

### 3.5. Chức năng quản trị viên

- Quản lý tài khoản người dùng.
- Quản lý nhân viên.
- Quản lý cửa hàng.
- Kiểm duyệt sản phẩm.
- Quản lý danh mục.
- Quản lý banner.
- Quản lý cấu hình hệ thống.
- Theo dõi và quản lý hoạt động tài chính.
- Quản lý khiếu nại.
- Phân công công việc cho nhân viên.
- Theo dõi thống kê và báo cáo toàn hệ thống.

## 4. YÊU CẦU PHI CHỨC NĂNG

| Nhóm yêu cầu | Nội dung | Tiêu chí kiểm chứng |
|---|---|---|
| Bảo mật | Kiểm soát truy cập theo vai trò. | Người không có quyền không thể truy cập trực tiếp URL hoặc chức năng quản trị. |
| Bảo mật | Bảo vệ mật khẩu người dùng. | Mật khẩu trong cơ sở dữ liệu phải được lưu dưới dạng hash, không lưu văn bản thuần. |
| Bảo mật | Truy vấn dữ liệu an toàn. | Các truy vấn có dữ liệu đầu vào phải sử dụng PDO prepared statements hoặc cơ chế tham số hóa tương đương. |
| Bảo mật | Bảo vệ thông tin cấu hình. | Không công khai mật khẩu, API key, Client Secret và thông tin xác thực trong repository. |
| Toàn vẹn dữ liệu | Đảm bảo tính nhất quán của đơn hàng và tồn kho. | Khi đặt hoặc hủy đơn, dữ liệu đơn hàng và số lượng tồn kho phải được cập nhật nhất quán. |
| Toàn vẹn dữ liệu | Đảm bảo tính nguyên tử của thao tác dữ liệu. | Các nhóm thao tác cần tính nguyên tử phải sử dụng transaction và rollback khi phát sinh lỗi. |
| Kiểm tra dữ liệu | Kiểm tra dữ liệu đầu vào. | Dữ liệu phải được kiểm tra hợp lệ trước khi ghi vào database. |
| Hiển thị dữ liệu | Bảo vệ nội dung hiển thị. | Dữ liệu người dùng nhập phải được escape phù hợp trước khi hiển thị trên giao diện. |
| Tương thích | Hỗ trợ môi trường PHP và MySQL phù hợp. | Website có thể chạy trong môi trường đáp ứng phiên bản PHP, MySQL và extension cần thiết. |
| Khả năng sử dụng | Giao diện dễ sử dụng. | Các chức năng được phân chia theo vai trò, có điều hướng và thông báo trạng thái rõ ràng. |
| Bảo trì | Tổ chức mã nguồn. | Mã nguồn được phân chia thành các khu vực frontend, backend, core, database và tests. |

## 5. THIẾT KẾ HỆ THỐNG

### 5.1. Kiến trúc tổng thể

Hệ thống được tổ chức theo mô hình ứng dụng web PHP có phân chia trách nhiệm giữa giao diện, xử lý nghiệp vụ và các thành phần dùng chung.

Quy trình xử lý tổng quát:

1. Người dùng thao tác trên trình duyệt.
2. Các trang trong thư mục `frontend/` tiếp nhận thao tác và hiển thị giao diện.
3. Frontend gọi hoặc nạp các xử lý PHP tương ứng thông qua cơ chế xử lý phía máy chủ.
4. Các thành phần trong `backend/` thực hiện nghiệp vụ, xác thực và kiểm tra quyền.
5. Các thành phần dùng chung trong `backend/core/` cung cấp kết nối PDO, Auth, Session và các hàm tiện ích.
6. Dữ liệu được truy vấn hoặc cập nhật trong cơ sở dữ liệu MySQL `book_shop`.
7. Kết quả được trả về giao diện để hiển thị cho người dùng.

**Sơ đồ kiến trúc hệ thống:**

```mermaid
flowchart TD
    A[Người dùng] --> B[Trình duyệt]
    B --> C[Frontend<br/>HTML, CSS, JavaScript, PHP]
    C --> D[Backend<br/>Xử lý nghiệp vụ và phân quyền]
    D --> E[Core<br/>PDO, Auth, Session, Functions]
    E --> F[(MySQL Database<br/>book_shop)]
    F --> E
    E --> D
    D --> C
    C --> B
```

### 5.2. Mô tả các thành phần

| Thành phần | Vai trò |
|---|---|
| `frontend/` | Chứa các trang giao diện website theo từng khu vực người dùng. |
| `backend/` | Chứa các xử lý nghiệp vụ, xác thực và thao tác dữ liệu. |
| `backend/core/` | Chứa các thành phần dùng chung như kết nối database, Auth, Session và Functions. |
| `backend/database/` | Chứa tệp SQL phục vụ khởi tạo cơ sở dữ liệu. |
| `tests/` | Chứa các bộ kiểm thử tự động của hệ thống. |
| `vendor/` | Chứa các thư viện được cài đặt thông qua Composer. |

### 5.3. Sơ đồ Use Case tổng quan

Sơ đồ thể hiện các nhóm chức năng chính theo từng tác nhân.

```mermaid
flowchart TD
    Guest[Khách truy cập]
    Buyer[Người mua]
    Seller[Người bán]
    Staff[Nhân viên]
    Admin[Quản trị viên]

    Public[Trang chủ, tìm kiếm, xem sách]
    Account[Đăng ký, đăng nhập]
    Shopping[Giỏ hàng, yêu thích, đặt hàng]
    AfterSale[Theo dõi đơn, đánh giá, trả hàng]
    Library[Thư viện, thông báo, hỗ trợ]
    Shop[Quản lý cửa hàng và sản phẩm]
    Inventory[Quản lý phiên bản và tồn kho]
    SellerOrder[Quản lý đơn hàng và báo cáo]
    Task[Quản lý công việc được giao]
    Support[Xử lý yêu cầu hỗ trợ]
    UserAdmin[Quản lý người dùng và nhân viên]
    Moderation[Kiểm duyệt shop, sản phẩm]
    SystemAdmin[Quản lý cấu hình, tài chính, khiếu nại, thống kê]

    Guest --> Public
    Guest --> Account

    Buyer --> Shopping
    Buyer --> AfterSale
    Buyer --> Library

    Seller --> Shop
    Seller --> Inventory
    Seller --> SellerOrder

    Staff --> Task
    Staff --> Support

    Admin --> UserAdmin
    Admin --> Moderation
    Admin --> SystemAdmin
```

## 6. THIẾT KẾ CƠ SỞ DỮ LIỆU

### 6.1. Tổng quan

Hệ thống sử dụng MySQL với tên cơ sở dữ liệu mặc định là `book_shop`.

Tệp SQL khởi tạo:

```text
backend/database/book_shop.sql
```

Theo thông tin kiểm tra schema của nhóm, cơ sở dữ liệu có 44 bảng. Danh sách bảng, khóa chính, khóa ngoại và các mối quan hệ phải được đối chiếu trực tiếp từ tệp SQL của phiên bản bàn giao.

### 6.2. Các nhóm dữ liệu chính

| Nhóm dữ liệu | Nội dung |
|---|---|
| Tài khoản và phân quyền | Thông tin người dùng, vai trò và trạng thái tài khoản. |
| Cửa hàng | Thông tin cửa hàng và trạng thái hoạt động. |
| Sản phẩm | Thông tin sách, danh mục và các phiên bản sản phẩm. |
| Mua sắm | Giỏ hàng, danh sách yêu thích và dữ liệu đặt hàng. |
| Đơn hàng | Thông tin đơn hàng, chi tiết đơn hàng và trạng thái xử lý. |
| Khuyến mãi | Mã giảm giá và chương trình khuyến mãi. |
| Đánh giá và trả hàng | Đánh giá sản phẩm và yêu cầu trả hàng. |
| Thư viện điện tử | Dữ liệu phục vụ truy cập sản phẩm điện tử. |
| Thông báo và hỗ trợ | Thông báo, yêu cầu hỗ trợ và lịch sử xử lý. |
| Quản trị và tài chính | Giao việc, giao dịch, tài chính và các dữ liệu quản trị liên quan. |

### 6.3. Sơ đồ ERD

ERD phải được xây dựng trực tiếp từ schema SQL thực tế, bao gồm đầy đủ 44 bảng theo phiên bản bàn giao.

**Nguyên tắc xây dựng:**

- Xác định bảng từ các câu lệnh `CREATE TABLE`.
- Xác định khóa chính từ khai báo `PRIMARY KEY`.
- Xác định khóa ngoại từ khai báo `FOREIGN KEY`.
- Thể hiện đúng quan hệ 1-1, 1-n hoặc n-n theo cấu trúc dữ liệu thực tế.
- Không tự suy diễn quan hệ chỉ dựa vào tên bảng hoặc tên cột.
- Đối chiếu ERD với file `backend/database/book_shop.sql` trước khi nộp.

**Vị trí chèn hình ERD:** Chèn ảnh ERD được xuất từ schema thực tế tại đây.

## 7. THIẾT KẾ LUỒNG NGHIỆP VỤ

### 7.1. Luồng đặt hàng

```mermaid
flowchart TD
    A[Người mua truy cập website] --> B[Tìm kiếm và xem sản phẩm]
    B --> C[Thêm sản phẩm vào giỏ hàng]
    C --> D[Cập nhật giỏ hàng]
    D --> E[Kiểm tra thông tin đơn hàng]
    E --> F{Thông tin hợp lệ?}
    F -- Không --> G[Hiển thị thông báo]
    G --> E
    F -- Có --> H[Thực hiện đặt hàng]
    H --> I[Hệ thống xử lý đơn hàng]
    I --> J[Theo dõi trạng thái đơn hàng]
    J --> K[Nhận hàng]
    K --> L[Đánh giá sản phẩm]
```

### 7.2. Luồng quản lý sản phẩm của người bán

```mermaid
flowchart TD
    A[Người bán đăng nhập] --> B[Truy cập quản lý shop]
    B --> C[Thêm hoặc cập nhật sản phẩm]
    C --> D[Quản lý phiên bản sản phẩm]
    D --> E[Quản lý tồn kho]
    E --> F[Theo dõi trạng thái sản phẩm]
    F --> G[Tiếp nhận đơn hàng]
    G --> H[Cập nhật trạng thái xử lý]
    H --> I[Theo dõi doanh thu và báo cáo]
```

### 7.3. Luồng xử lý yêu cầu hỗ trợ

```mermaid
flowchart TD
    A[Người dùng gửi yêu cầu hỗ trợ] --> B[Hệ thống ghi nhận yêu cầu]
    B --> C[Nhân viên xem yêu cầu được giao]
    C --> D[Tiếp nhận xử lý]
    D --> E[Cập nhật tiến độ và kết quả]
    E --> F{Đã xử lý xong?}
    F -- Chưa --> D
    F -- Rồi --> G[Hoàn tất yêu cầu]
```

### 7.4. Luồng quản trị hệ thống

Quản trị viên đăng nhập vào hệ thống, thực hiện các chức năng quản lý tài khoản, nhân viên, cửa hàng, sản phẩm, danh mục, banner và cấu hình. Ngoài ra, quản trị viên có thể phân công công việc, theo dõi khiếu nại, tài chính và thống kê.

## 8. THIẾT KẾ SEQUENCE DIAGRAM

### 8.1. Sequence Diagram – Đăng nhập

Sơ đồ thể hiện luồng tổng quát của chức năng đăng nhập. Tên hàm và thành phần cụ thể cần đối chiếu với mã nguồn xác thực của phiên bản bàn giao.

```mermaid
sequenceDiagram
    actor User as Người dùng
    participant Browser as Trình duyệt
    participant Frontend as Frontend
    participant Backend as Backend/Auth
    participant DB as MySQL

    User->>Browser: Nhập email và mật khẩu
    Browser->>Frontend: Gửi yêu cầu đăng nhập
    Frontend->>Backend: Chuyển dữ liệu đăng nhập
    Backend->>DB: Truy vấn tài khoản
    DB-->>Backend: Trả về thông tin tài khoản
    Backend->>Backend: Kiểm tra trạng thái và mật khẩu

    alt Thông tin hợp lệ
        Backend->>Backend: Khởi tạo session
        Backend-->>Frontend: Trả kết quả đăng nhập thành công
        Frontend-->>Browser: Điều hướng theo vai trò
        Browser-->>User: Hiển thị trang tương ứng
    else Thông tin không hợp lệ
        Backend-->>Frontend: Trả thông báo lỗi
        Frontend-->>Browser: Hiển thị thông báo
        Browser-->>User: Đăng nhập không thành công
    end
```

### 8.2. Sequence Diagram – Đặt hàng và thanh toán

Sơ đồ dưới đây mô tả luồng đặt hàng tổng quát. Phương thức thanh toán cụ thể phải căn cứ vào chức năng thực sự có trong source. Không mặc định hệ thống có cổng thanh toán trực tuyến nếu chưa triển khai và kiểm thử.

```mermaid
sequenceDiagram
    actor Buyer as Người mua
    participant Browser as Trình duyệt
    participant Frontend as Frontend
    participant Backend as Backend
    participant DB as MySQL

    Buyer->>Browser: Xác nhận giỏ hàng
    Browser->>Frontend: Gửi yêu cầu đặt hàng
    Frontend->>Backend: Chuyển thông tin đơn hàng
    Backend->>Backend: Kiểm tra dữ liệu và điều kiện nghiệp vụ
    Backend->>DB: Kiểm tra sản phẩm và tồn kho
    DB-->>Backend: Trả thông tin sản phẩm

    alt Dữ liệu hợp lệ
        Backend->>DB: Thực hiện xử lý tạo đơn
        Backend->>DB: Cập nhật dữ liệu liên quan
        DB-->>Backend: Kết quả xử lý
        Backend-->>Frontend: Trả kết quả đặt hàng
        Frontend-->>Browser: Hiển thị thông tin đơn
        Browser-->>Buyer: Thông báo kết quả
    else Dữ liệu không hợp lệ
        Backend-->>Frontend: Trả thông báo lỗi
        Frontend-->>Browser: Hiển thị thông báo
        Browser-->>Buyer: Yêu cầu kiểm tra lại
    end
```

## 9. GIẢ ĐỊNH VÀ GIỚI HẠN

- Môi trường phát triển sử dụng XAMPP trên Windows.
- Database mặc định có tên `book_shop`.
- Thông tin kết nối database phải phù hợp với cấu hình thực tế của từng máy.
- Google OAuth cần cấu hình riêng và không được mặc định hoạt động khi chưa có Client ID, Client Secret và Redirect URI hợp lệ.
- Email và các dịch vụ bên ngoài phụ thuộc cấu hình tương ứng.
- Các chức năng thanh toán chỉ được mô tả theo phương thức thực sự có trong source.
- ERD phải được đối chiếu với SQL thực tế, không suy diễn quan hệ.
- Các yêu cầu phi chức năng cần được kiểm chứng bằng test hoặc bằng chứng thực tế trước khi kết luận đạt.

## 10. TÀI LIỆU THAM CHIẾU

- Repository: https://github.com/hung-osshung/BOOK_SHOP
- Database schema: `backend/database/book_shop.sql`
- Test documentation: `tests/README.md`
- Test runner: `tests/run_tests.php`
- Source code: các thư mục `frontend/`, `backend/` và `backend/core/`.

---
