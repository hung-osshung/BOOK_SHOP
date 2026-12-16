-- CSDL SÀN MUA BÁN SÁCH, GIÁO TRÌNH, TÀI LIỆU (XAMPP: MariaDB/MySQL)
-- Cách chạy: phpMyAdmin > Import > chọn file này > Go
-- Khách (chưa đăng nhập) không lưu trong CSDL, chỉ đọc sản phẩm trạng thái 'dang_ban'.

SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS book_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_shop;

-- ========== 1. TÀI KHOẢN ==========
CREATE TABLE IF NOT EXISTS nguoi_dung (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ho_ten VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  so_dien_thoai VARCHAR(15) NULL UNIQUE,
  mat_khau VARCHAR(255) NULL COMMENT 'password_hash(); NULL nếu chỉ dùng Google',
  google_id VARCHAR(100) NULL UNIQUE,
  ngay_sinh DATE NULL,
  gioi_tinh ENUM('nam','nu','khac') NULL,
  anh_dai_dien VARCHAR(255) NULL,
  vai_tro ENUM('nguoi_mua','nguoi_ban','admin') NOT NULL DEFAULT 'nguoi_mua' COMMENT 'nguoi_ban vẫn mua hàng được',
  trang_thai ENUM('hoat_dong','bi_khoa') NOT NULL DEFAULT 'hoat_dong',
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ma_xac_thuc (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL,
  ma VARCHAR(100) NOT NULL,
  loai ENUM('dang_ky','quen_mat_khau','rut_tien') NOT NULL,
  het_han DATETIME NOT NULL,
  da_dung TINYINT(1) NOT NULL DEFAULT 0,
  KEY (email, loai)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS phien_dang_nhap (
  token CHAR(64) PRIMARY KEY,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  het_han DATETIME NOT NULL,
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS thong_bao (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  tieu_de VARCHAR(200) NOT NULL,
  noi_dung TEXT NULL,
  lien_ket VARCHAR(255) NULL,
  da_doc TINYINT(1) NOT NULL DEFAULT 0,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS dia_chi (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  nguoi_nhan VARCHAR(100) NOT NULL,
  so_dien_thoai VARCHAR(15) NOT NULL,
  tinh_thanh VARCHAR(100) NOT NULL,
  phuong_xa VARCHAR(100) NOT NULL,
  chi_tiet VARCHAR(255) NOT NULL,
  mac_dinh TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========== 2. SHOP ==========
CREATE TABLE IF NOT EXISTS shop (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  chu_shop_id INT UNSIGNED NOT NULL UNIQUE,
  ten_shop VARCHAR(150) NOT NULL UNIQUE,
  logo VARCHAR(255) NULL,
  mo_ta TEXT NULL,
  dia_chi_lay_hang VARCHAR(255) NOT NULL,
  trang_thai ENUM('cho_duyet','hoat_dong','tu_choi','tam_khoa') NOT NULL DEFAULT 'cho_duyet',
  tam_nghi TINYINT(1) NOT NULL DEFAULT 0,
  ly_do VARCHAR(255) NULL,
  diem_tb DECIMAL(2,1) NOT NULL DEFAULT 0,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (chu_shop_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS don_vi_van_chuyen (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ten VARCHAR(100) NOT NULL UNIQUE,
  phi_co_ban DECIMAL(12,0) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS shop_van_chuyen (
  shop_id INT UNSIGNED NOT NULL,
  don_vi_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (shop_id, don_vi_id),
  FOREIGN KEY (shop_id) REFERENCES shop(id) ON DELETE CASCADE,
  FOREIGN KEY (don_vi_id) REFERENCES don_vi_van_chuyen(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS theo_doi_shop (
  nguoi_dung_id INT UNSIGNED NOT NULL,
  shop_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (nguoi_dung_id, shop_id),
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE,
  FOREIGN KEY (shop_id) REFERENCES shop(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========== 3. DANH MỤC, SẢN PHẨM ==========
CREATE TABLE IF NOT EXISTS danh_muc (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ten VARCHAR(100) NOT NULL UNIQUE,
  cha_id INT UNSIGNED NULL,
  hien_thi TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (cha_id) REFERENCES danh_muc(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS truong (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ten VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS nganh (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  truong_id INT UNSIGNED NOT NULL,
  ten VARCHAR(150) NOT NULL,
  UNIQUE (truong_id, ten),
  FOREIGN KEY (truong_id) REFERENCES truong(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mon_hoc (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nganh_id INT UNSIGNED NOT NULL,
  ma_mon VARCHAR(20) NOT NULL,
  ten VARCHAR(150) NOT NULL,
  UNIQUE (nganh_id, ma_mon),
  FOREIGN KEY (nganh_id) REFERENCES nganh(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS san_pham (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  shop_id INT UNSIGNED NOT NULL,
  danh_muc_id INT UNSIGNED NOT NULL,
  mon_hoc_id INT UNSIGNED NULL,
  ten VARCHAR(255) NOT NULL,
  tac_gia VARCHAR(150) NULL,
  nha_xuat_ban VARCHAR(150) NULL,
  nam_xuat_ban SMALLINT NULL,
  isbn VARCHAR(20) NULL,
  mo_ta TEXT NULL,
  trang_thai ENUM('cho_duyet','dang_ban','tu_choi','an','da_xoa') NOT NULL DEFAULT 'cho_duyet',
  ly_do_tu_choi VARCHAR(255) NULL,
  nguoi_duyet_id INT UNSIGNED NULL,
  diem_tb DECIMAL(2,1) NOT NULL DEFAULT 0,
  luot_ban INT UNSIGNED NOT NULL DEFAULT 0,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY (ten), KEY (isbn), KEY (trang_thai),
  FOREIGN KEY (shop_id) REFERENCES shop(id),
  FOREIGN KEY (danh_muc_id) REFERENCES danh_muc(id),
  FOREIGN KEY (mon_hoc_id) REFERENCES mon_hoc(id),
  FOREIGN KEY (nguoi_duyet_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS san_pham_anh (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  san_pham_id INT UNSIGNED NOT NULL,
  duong_dan VARCHAR(255) NOT NULL,
  FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Mỗi sản phẩm có ít nhất 1 phiên bản (mới / cũ / điện tử); giá và tồn kho nằm ở đây
CREATE TABLE IF NOT EXISTS phien_ban (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  san_pham_id INT UNSIGNED NOT NULL,
  dinh_dang ENUM('ban_in','dien_tu') NOT NULL DEFAULT 'ban_in',
  tinh_trang ENUM('moi','cu') NOT NULL DEFAULT 'moi',
  gia DECIMAL(12,0) UNSIGNED NOT NULL,
  gia_khuyen_mai DECIMAL(12,0) UNSIGNED NULL,
  km_tu DATETIME NULL,
  km_den DATETIME NULL,
  ton_kho INT UNSIGNED NULL COMMENT 'NULL = tài liệu điện tử',
  nguong_canh_bao INT UNSIGNED NOT NULL DEFAULT 5,
  can_nang_gram INT UNSIGNED NULL,
  hien_thi TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE (san_pham_id, dinh_dang, tinh_trang),
  FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tai_lieu_file (
  phien_ban_id INT UNSIGNED PRIMARY KEY,
  file_goc VARCHAR(255) NOT NULL,
  file_doc_thu VARCHAR(255) NULL,
  so_trang_doc_thu INT UNSIGNED NOT NULL DEFAULT 0,
  cho_tai_xuong TINYINT(1) NOT NULL DEFAULT 0,
  minh_chung_ban_quyen VARCHAR(255) NOT NULL,
  FOREIGN KEY (phien_ban_id) REFERENCES phien_ban(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lich_su_ton_kho (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  phien_ban_id INT UNSIGNED NOT NULL,
  so_luong_thay_doi INT NOT NULL,
  ly_do VARCHAR(255) NOT NULL,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (phien_ban_id) REFERENCES phien_ban(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========== 4. GIỎ HÀNG, YÊU THÍCH, MÃ GIẢM GIÁ ==========
CREATE TABLE IF NOT EXISTS gio_hang (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  phien_ban_id INT UNSIGNED NOT NULL,
  so_luong INT UNSIGNED NOT NULL DEFAULT 1,
  duoc_chon TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE (nguoi_dung_id, phien_ban_id),
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE,
  FOREIGN KEY (phien_ban_id) REFERENCES phien_ban(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS yeu_thich (
  nguoi_dung_id INT UNSIGNED NOT NULL,
  san_pham_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (nguoi_dung_id, san_pham_id),
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE,
  FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ma_giam_gia (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  shop_id INT UNSIGNED NULL COMMENT 'NULL = mã toàn sàn',
  ma VARCHAR(30) NOT NULL UNIQUE,
  loai ENUM('phan_tram','so_tien') NOT NULL,
  gia_tri DECIMAL(12,0) UNSIGNED NOT NULL,
  giam_toi_da DECIMAL(12,0) UNSIGNED NULL,
  don_toi_thieu DECIMAL(12,0) UNSIGNED NOT NULL DEFAULT 0,
  so_luot INT UNSIGNED NOT NULL,
  da_dung INT UNSIGNED NOT NULL DEFAULT 0,
  bat_dau DATETIME NOT NULL,
  ket_thuc DATETIME NOT NULL,
  hoat_dong TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (shop_id) REFERENCES shop(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========== 5. ĐẶT HÀNG, THANH TOÁN ==========
-- 1 lần đặt hàng tách thành nhiều đơn, mỗi Shop 1 đơn
CREATE TABLE IF NOT EXISTS dat_hang (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nguoi_mua_id INT UNSIGNED NOT NULL,
  phuong_thuc ENUM('cod','truc_tuyen') NOT NULL,
  ma_giam_gia_id INT UNSIGNED NULL COMMENT 'mã toàn sàn',
  tong_thanh_toan DECIMAL(12,0) UNSIGNED NOT NULL,
  trang_thai_tt ENUM('chua_thanh_toan','da_thanh_toan','that_bai','da_huy') NOT NULL DEFAULT 'chua_thanh_toan',
  han_thanh_toan DATETIME NULL,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (nguoi_mua_id) REFERENCES nguoi_dung(id),
  FOREIGN KEY (ma_giam_gia_id) REFERENCES ma_giam_gia(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS giao_dich_thanh_toan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dat_hang_id INT UNSIGNED NOT NULL,
  cong_thanh_toan VARCHAR(50) NOT NULL,
  ma_giao_dich VARCHAR(100) NOT NULL UNIQUE,
  so_tien DECIMAL(12,0) UNSIGNED NOT NULL,
  trang_thai ENUM('cho_xu_ly','thanh_cong','that_bai') NOT NULL DEFAULT 'cho_xu_ly',
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (dat_hang_id) REFERENCES dat_hang(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS don_hang (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dat_hang_id INT UNSIGNED NOT NULL,
  shop_id INT UNSIGNED NOT NULL,
  nguoi_nhan VARCHAR(100) NULL,
  so_dien_thoai VARCHAR(15) NULL,
  dia_chi_giao VARCHAR(500) NULL COMMENT 'chép lại địa chỉ lúc đặt; NULL nếu chỉ có tài liệu điện tử',
  ma_giam_gia_id INT UNSIGNED NULL COMMENT 'mã của Shop',
  tien_hang DECIMAL(12,0) UNSIGNED NOT NULL,
  phi_van_chuyen DECIMAL(12,0) UNSIGNED NOT NULL DEFAULT 0,
  giam_gia DECIMAL(12,0) UNSIGNED NOT NULL DEFAULT 0,
  tong_tien DECIMAL(12,0) UNSIGNED NOT NULL,
  phi_san DECIMAL(12,0) UNSIGNED NOT NULL DEFAULT 0,
  trang_thai ENUM('cho_xac_nhan','dang_dong_goi','dang_giao','da_giao','hoan_thanh','da_huy','tra_hang') NOT NULL DEFAULT 'cho_xac_nhan',
  ghi_chu VARCHAR(255) NULL,
  ly_do_huy VARCHAR(255) NULL,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ngay_hoan_thanh DATETIME NULL,
  FOREIGN KEY (dat_hang_id) REFERENCES dat_hang(id),
  FOREIGN KEY (shop_id) REFERENCES shop(id),
  FOREIGN KEY (ma_giam_gia_id) REFERENCES ma_giam_gia(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS don_hang_ct (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  don_hang_id INT UNSIGNED NOT NULL,
  phien_ban_id INT UNSIGNED NOT NULL,
  ten_san_pham VARCHAR(255) NOT NULL,
  don_gia DECIMAL(12,0) UNSIGNED NOT NULL,
  so_luong INT UNSIGNED NOT NULL,
  UNIQUE (don_hang_id, phien_ban_id),
  FOREIGN KEY (don_hang_id) REFERENCES don_hang(id) ON DELETE CASCADE,
  FOREIGN KEY (phien_ban_id) REFERENCES phien_ban(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lich_su_don_hang (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  don_hang_id INT UNSIGNED NOT NULL,
  trang_thai VARCHAR(30) NOT NULL,
  ghi_chu VARCHAR(255) NULL,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (don_hang_id) REFERENCES don_hang(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS van_don (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  don_hang_id INT UNSIGNED NOT NULL UNIQUE,
  don_vi_id INT UNSIGNED NOT NULL,
  ma_van_don VARCHAR(50) NOT NULL UNIQUE,
  trang_thai VARCHAR(100) NOT NULL DEFAULT 'da_tao',
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (don_hang_id) REFERENCES don_hang(id),
  FOREIGN KEY (don_vi_id) REFERENCES don_vi_van_chuyen(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS thu_vien (
  nguoi_dung_id INT UNSIGNED NOT NULL,
  phien_ban_id INT UNSIGNED NOT NULL,
  don_hang_ct_id INT UNSIGNED NOT NULL,
  ngay_mua DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (nguoi_dung_id, phien_ban_id),
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id),
  FOREIGN KEY (phien_ban_id) REFERENCES phien_ban(id),
  FOREIGN KEY (don_hang_ct_id) REFERENCES don_hang_ct(id)
) ENGINE=InnoDB;

-- Trả hàng và khiếu nại lên Admin dùng chung 1 bảng
CREATE TABLE IF NOT EXISTS tra_hang (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  don_hang_ct_id INT UNSIGNED NOT NULL,
  ly_do VARCHAR(255) NOT NULL,
  minh_chung TEXT NULL COMMENT 'các đường dẫn ảnh/video',
  so_tien_hoan DECIMAL(12,0) UNSIGNED NOT NULL,
  trang_thai ENUM('cho_shop','shop_tu_choi','khieu_nai','chap_nhan','tu_choi','da_hoan_tien') NOT NULL DEFAULT 'cho_shop',
  phan_hoi_shop TEXT NULL,
  admin_id INT UNSIGNED NULL,
  ket_luan_admin TEXT NULL,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (don_hang_ct_id) REFERENCES don_hang_ct(id),
  FOREIGN KEY (admin_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- ========== 6. TƯƠNG TÁC ==========
CREATE TABLE IF NOT EXISTS danh_gia (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  don_hang_ct_id INT UNSIGNED NOT NULL UNIQUE,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  san_pham_id INT UNSIGNED NOT NULL,
  so_sao TINYINT UNSIGNED NOT NULL CHECK (so_sao BETWEEN 1 AND 5),
  noi_dung TEXT NULL,
  hinh_anh TEXT NULL,
  phan_hoi_shop TEXT NULL,
  hien_thi TINYINT(1) NOT NULL DEFAULT 1,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (don_hang_ct_id) REFERENCES don_hang_ct(id),
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id),
  FOREIGN KEY (san_pham_id) REFERENCES san_pham(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS hoi_thoai (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nguoi_mua_id INT UNSIGNED NOT NULL,
  shop_id INT UNSIGNED NOT NULL,
  UNIQUE (nguoi_mua_id, shop_id),
  FOREIGN KEY (nguoi_mua_id) REFERENCES nguoi_dung(id),
  FOREIGN KEY (shop_id) REFERENCES shop(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tin_nhan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  hoi_thoai_id INT UNSIGNED NOT NULL,
  nguoi_gui_id INT UNSIGNED NOT NULL,
  noi_dung TEXT NULL,
  tep_dinh_kem VARCHAR(255) NULL,
  san_pham_id INT UNSIGNED NULL,
  don_hang_id INT UNSIGNED NULL,
  da_doc TINYINT(1) NOT NULL DEFAULT 0,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (hoi_thoai_id) REFERENCES hoi_thoai(id) ON DELETE CASCADE,
  FOREIGN KEY (nguoi_gui_id) REFERENCES nguoi_dung(id),
  FOREIGN KEY (san_pham_id) REFERENCES san_pham(id),
  FOREIGN KEY (don_hang_id) REFERENCES don_hang(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bao_cao (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nguoi_bao_cao_id INT UNSIGNED NOT NULL,
  loai ENUM('san_pham','shop','danh_gia') NOT NULL,
  doi_tuong_id INT UNSIGNED NOT NULL,
  ly_do VARCHAR(255) NOT NULL,
  bang_chung TEXT NULL,
  trang_thai ENUM('cho_xu_ly','da_xu_ly','bo_qua') NOT NULL DEFAULT 'cho_xu_ly',
  ghi_chu_xu_ly TEXT NULL,
  admin_id INT UNSIGNED NULL,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (nguoi_bao_cao_id, loai, doi_tuong_id),
  FOREIGN KEY (nguoi_bao_cao_id) REFERENCES nguoi_dung(id),
  FOREIGN KEY (admin_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- ========== 7. TÀI CHÍNH ==========
CREATE TABLE IF NOT EXISTS vi_shop (
  shop_id INT UNSIGNED PRIMARY KEY,
  so_du_cho DECIMAL(14,0) NOT NULL DEFAULT 0,
  so_du_kha_dung DECIMAL(14,0) NOT NULL DEFAULT 0,
  FOREIGN KEY (shop_id) REFERENCES shop(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tai_khoan_ngan_hang (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  shop_id INT UNSIGNED NOT NULL,
  ngan_hang VARCHAR(100) NOT NULL,
  so_tai_khoan VARCHAR(30) NOT NULL,
  chu_tai_khoan VARCHAR(100) NOT NULL,
  FOREIGN KEY (shop_id) REFERENCES shop(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS yeu_cau_rut_tien (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  shop_id INT UNSIGNED NOT NULL,
  tai_khoan_id INT UNSIGNED NOT NULL,
  so_tien DECIMAL(14,0) UNSIGNED NOT NULL,
  trang_thai ENUM('cho_duyet','da_chuyen','tu_choi') NOT NULL DEFAULT 'cho_duyet',
  admin_id INT UNSIGNED NULL,
  ly_do VARCHAR(255) NULL,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (shop_id) REFERENCES shop(id),
  FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoan_ngan_hang(id),
  FOREIGN KEY (admin_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS giao_dich_vi (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  shop_id INT UNSIGNED NOT NULL,
  don_hang_id INT UNSIGNED NULL,
  rut_tien_id INT UNSIGNED NULL,
  loai ENUM('tien_don','phi_san','hoan_tien','rut_tien') NOT NULL,
  so_tien DECIMAL(14,0) NOT NULL COMMENT 'âm = trừ tiền',
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (shop_id) REFERENCES shop(id),
  FOREIGN KEY (don_hang_id) REFERENCES don_hang(id),
  FOREIGN KEY (rut_tien_id) REFERENCES yeu_cau_rut_tien(id)
) ENGINE=InnoDB;

-- ========== 8. QUẢN TRỊ ==========
CREATE TABLE IF NOT EXISTS cau_hinh (
  khoa VARCHAR(50) PRIMARY KEY,
  gia_tri VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS banner (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tieu_de VARCHAR(200) NOT NULL,
  hinh_anh VARCHAR(255) NOT NULL,
  lien_ket VARCHAR(255) NULL,
  bat_dau DATETIME NOT NULL,
  ket_thuc DATETIME NOT NULL,
  hien_thi TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lich_su_xu_ly (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NOT NULL,
  loai_doi_tuong VARCHAR(30) NOT NULL,
  doi_tuong_id INT UNSIGNED NOT NULL,
  hanh_dong VARCHAR(50) NOT NULL,
  ly_do VARCHAR(255) NULL,
  ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- ========== DỮ LIỆU MẪU (mật khẩu chung: 123456) ==========
INSERT IGNORE INTO nguoi_dung (id,ho_ten,email,so_dien_thoai,mat_khau,vai_tro) VALUES
(1,'Quản trị viên','admin@sansach.vn','0900000001','$2y$10$abcdefghijklmnopqrstuuxD0vCwu/f2ahNVJLL35ZYA2xuiRyPH6','admin'),
(2,'Người bán mẫu','shop@sansach.vn','0900000002','$2y$10$abcdefghijklmnopqrstuuxD0vCwu/f2ahNVJLL35ZYA2xuiRyPH6','nguoi_ban'),
(3,'Người mua mẫu','mua@sansach.vn','0900000003','$2y$10$abcdefghijklmnopqrstuuxD0vCwu/f2ahNVJLL35ZYA2xuiRyPH6','nguoi_mua');
INSERT IGNORE INTO shop (id,chu_shop_id,ten_shop,dia_chi_lay_hang,trang_thai) VALUES
(1,2,'Nhà sách Sinh Viên','TP. Hồ Chí Minh','hoat_dong');
INSERT IGNORE INTO vi_shop (shop_id) VALUES (1);
INSERT IGNORE INTO don_vi_van_chuyen (id,ten,phi_co_ban) VALUES (1,'Giao hàng nhanh',30000),(2,'Giao hàng tiết kiệm',22000);
INSERT IGNORE INTO shop_van_chuyen VALUES (1,1),(1,2);
INSERT IGNORE INTO danh_muc (id,ten) VALUES (1,'Sách'),(2,'Giáo trình'),(3,'Tài liệu');
INSERT IGNORE INTO truong (id,ten) VALUES (1,'Đại học mẫu');
INSERT IGNORE INTO nganh (id,truong_id,ten) VALUES (1,1,'Công nghệ thông tin');
INSERT IGNORE INTO mon_hoc (id,nganh_id,ma_mon,ten) VALUES (1,1,'IT001','Cơ sở dữ liệu');
INSERT IGNORE INTO san_pham (id,shop_id,danh_muc_id,mon_hoc_id,ten,tac_gia,trang_thai) VALUES
(1,1,2,1,'Giáo trình Cơ sở dữ liệu','Nhiều tác giả','dang_ban'),
(2,1,3,1,'Đề cương ôn tập Cơ sở dữ liệu (PDF)','Nhà sách Sinh Viên','dang_ban');
INSERT IGNORE INTO phien_ban (id,san_pham_id,dinh_dang,tinh_trang,gia,ton_kho,can_nang_gram) VALUES
(1,1,'ban_in','moi',85000,50,400),
(2,1,'ban_in','cu',45000,5,400),
(3,2,'dien_tu','moi',20000,NULL,NULL);
INSERT IGNORE INTO tai_lieu_file (phien_ban_id,file_goc,so_trang_doc_thu,minh_chung_ban_quyen) VALUES
(3,'tai_lieu/de_cuong.pdf',3,'ban_quyen/cam_ket.pdf');
INSERT IGNORE INTO cau_hinh VALUES ('phi_san_phan_tram','5'),('rut_tien_toi_thieu','50000'),('ngay_tu_hoan_thanh','7'),('ngay_cho_tra_hang','7');
