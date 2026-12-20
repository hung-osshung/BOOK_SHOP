-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 20, 2026 lúc 05:58 PM
-- Phiên bản máy phục vụ: 10.11.16-MariaDB
-- Phiên bản PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `book_shop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `banner`
--

CREATE TABLE `banner` (
  `id` int(10) UNSIGNED NOT NULL,
  `tieu_de` varchar(200) NOT NULL,
  `hinh_anh` varchar(255) NOT NULL,
  `lien_ket` varchar(255) DEFAULT NULL,
  `bat_dau` datetime NOT NULL,
  `ket_thuc` datetime NOT NULL,
  `hien_thi` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bao_cao`
--

CREATE TABLE `bao_cao` (
  `id` int(10) UNSIGNED NOT NULL,
  `nguoi_bao_cao_id` int(10) UNSIGNED NOT NULL,
  `loai` enum('san_pham','shop','danh_gia') NOT NULL,
  `doi_tuong_id` int(10) UNSIGNED NOT NULL,
  `ly_do` varchar(255) NOT NULL,
  `bang_chung` text DEFAULT NULL,
  `trang_thai` enum('cho_xu_ly','da_xu_ly','bo_qua') NOT NULL DEFAULT 'cho_xu_ly',
  `ghi_chu_xu_ly` text DEFAULT NULL,
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cau_hinh`
--

CREATE TABLE `cau_hinh` (
  `khoa` varchar(50) NOT NULL,
  `gia_tri` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cau_hinh`
--

INSERT INTO `cau_hinh` (`khoa`, `gia_tri`) VALUES
('ngay_cho_tra_hang', '7'),
('ngay_tu_hoan_thanh', '7'),
('phi_san_phan_tram', '5'),
('rut_tien_toi_thieu', '50000');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_gia`
--

CREATE TABLE `danh_gia` (
  `id` int(10) UNSIGNED NOT NULL,
  `don_hang_ct_id` int(10) UNSIGNED NOT NULL,
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `san_pham_id` int(10) UNSIGNED NOT NULL,
  `so_sao` tinyint(3) UNSIGNED NOT NULL CHECK (`so_sao` between 1 and 5),
  `noi_dung` text DEFAULT NULL,
  `hinh_anh` text DEFAULT NULL,
  `phan_hoi_shop` text DEFAULT NULL,
  `hien_thi` tinyint(1) NOT NULL DEFAULT 1,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_gia`
--

INSERT INTO `danh_gia` (`id`, `don_hang_ct_id`, `nguoi_dung_id`, `san_pham_id`, `so_sao`, `noi_dung`, `hinh_anh`, `phan_hoi_shop`, `hien_thi`, `ngay_tao`) VALUES
(1, 2, 3, 1, 5, 'cc', NULL, NULL, 1, '2026-12-18 14:30:36');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_muc`
--

CREATE TABLE `danh_muc` (
  `id` int(10) UNSIGNED NOT NULL,
  `ten` varchar(100) NOT NULL,
  `cha_id` int(10) UNSIGNED DEFAULT NULL,
  `hien_thi` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_muc`
--

INSERT INTO `danh_muc` (`id`, `ten`, `cha_id`, `hien_thi`) VALUES
(1, 'Sách', NULL, 1),
(2, 'Giáo trình', NULL, 1),
(3, 'Tài liệu', NULL, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dat_hang`
--

CREATE TABLE `dat_hang` (
  `id` int(10) UNSIGNED NOT NULL,
  `nguoi_mua_id` int(10) UNSIGNED NOT NULL,
  `phuong_thuc` enum('cod','truc_tuyen') NOT NULL,
  `ma_giam_gia_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'mã toàn sàn',
  `tong_thanh_toan` decimal(12,0) UNSIGNED NOT NULL,
  `trang_thai_tt` enum('chua_thanh_toan','da_thanh_toan','that_bai','da_huy') NOT NULL DEFAULT 'chua_thanh_toan',
  `han_thanh_toan` datetime DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dat_hang`
--

INSERT INTO `dat_hang` (`id`, `nguoi_mua_id`, `phuong_thuc`, `ma_giam_gia_id`, `tong_thanh_toan`, `trang_thai_tt`, `han_thanh_toan`, `ngay_tao`) VALUES
(1, 2, 'cod', NULL, 50000, 'da_huy', NULL, '2026-12-18 10:11:00'),
(2, 3, 'cod', NULL, 75000, 'da_thanh_toan', NULL, '2026-12-18 14:29:22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dia_chi`
--

CREATE TABLE `dia_chi` (
  `id` int(10) UNSIGNED NOT NULL,
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `nguoi_nhan` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(15) NOT NULL,
  `tinh_thanh` varchar(100) NOT NULL,
  `phuong_xa` varchar(100) NOT NULL,
  `chi_tiet` varchar(255) NOT NULL,
  `mac_dinh` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang`
--

CREATE TABLE `don_hang` (
  `id` int(10) UNSIGNED NOT NULL,
  `dat_hang_id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(10) UNSIGNED NOT NULL,
  `nguoi_nhan` varchar(100) DEFAULT NULL,
  `so_dien_thoai` varchar(15) DEFAULT NULL,
  `dia_chi_giao` varchar(500) DEFAULT NULL COMMENT 'chép lại địa chỉ lúc đặt; NULL nếu chỉ có tài liệu điện tử',
  `ma_giam_gia_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'mã của Shop',
  `tien_hang` decimal(12,0) UNSIGNED NOT NULL,
  `phi_van_chuyen` decimal(12,0) UNSIGNED NOT NULL DEFAULT 0,
  `giam_gia` decimal(12,0) UNSIGNED NOT NULL DEFAULT 0,
  `tong_tien` decimal(12,0) UNSIGNED NOT NULL,
  `phi_san` decimal(12,0) UNSIGNED NOT NULL DEFAULT 0,
  `trang_thai` enum('cho_xac_nhan','dang_dong_goi','dang_giao','da_giao','hoan_thanh','da_huy','tra_hang') NOT NULL DEFAULT 'cho_xac_nhan',
  `ghi_chu` varchar(255) DEFAULT NULL,
  `ly_do_huy` varchar(255) DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp(),
  `ngay_hoan_thanh` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang`
--

INSERT INTO `don_hang` (`id`, `dat_hang_id`, `shop_id`, `nguoi_nhan`, `so_dien_thoai`, `dia_chi_giao`, `ma_giam_gia_id`, `tien_hang`, `phi_van_chuyen`, `giam_gia`, `tong_tien`, `phi_san`, `trang_thai`, `ghi_chu`, `ly_do_huy`, `ngay_tao`, `ngay_hoan_thanh`) VALUES
(1, 1, 1, 'kkk', 'kkk', 'kkk', NULL, 20000, 30000, 0, 50000, 0, 'da_huy', NULL, 'Người mua hủy đơn', '2026-12-18 10:11:00', NULL),
(2, 2, 1, 'Người mua mẫu', '0900000003', 'ff', NULL, 45000, 30000, 0, 75000, 0, 'hoan_thanh', NULL, NULL, '2026-12-18 14:29:22', '2026-12-18 14:30:32');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang_ct`
--

CREATE TABLE `don_hang_ct` (
  `id` int(10) UNSIGNED NOT NULL,
  `don_hang_id` int(10) UNSIGNED NOT NULL,
  `phien_ban_id` int(10) UNSIGNED NOT NULL,
  `ten_san_pham` varchar(255) NOT NULL,
  `don_gia` decimal(12,0) UNSIGNED NOT NULL,
  `so_luong` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang_ct`
--

INSERT INTO `don_hang_ct` (`id`, `don_hang_id`, `phien_ban_id`, `ten_san_pham`, `don_gia`, `so_luong`) VALUES
(1, 1, 3, 'Đề cương ôn tập Cơ sở dữ liệu (PDF)', 20000, 1),
(2, 2, 2, 'Giáo trình Cơ sở dữ liệu', 45000, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_vi_van_chuyen`
--

CREATE TABLE `don_vi_van_chuyen` (
  `id` int(10) UNSIGNED NOT NULL,
  `ten` varchar(100) NOT NULL,
  `phi_co_ban` decimal(12,0) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_vi_van_chuyen`
--

INSERT INTO `don_vi_van_chuyen` (`id`, `ten`, `phi_co_ban`) VALUES
(1, 'Giao hàng nhanh', 30000),
(2, 'Giao hàng tiết kiệm', 22000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giao_dich_thanh_toan`
--

CREATE TABLE `giao_dich_thanh_toan` (
  `id` int(10) UNSIGNED NOT NULL,
  `dat_hang_id` int(10) UNSIGNED NOT NULL,
  `cong_thanh_toan` varchar(50) NOT NULL,
  `ma_giao_dich` varchar(100) NOT NULL,
  `so_tien` decimal(12,0) UNSIGNED NOT NULL,
  `trang_thai` enum('cho_xu_ly','thanh_cong','that_bai') NOT NULL DEFAULT 'cho_xu_ly',
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giao_dich_vi`
--

CREATE TABLE `giao_dich_vi` (
  `id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(10) UNSIGNED NOT NULL,
  `don_hang_id` int(10) UNSIGNED DEFAULT NULL,
  `rut_tien_id` int(10) UNSIGNED DEFAULT NULL,
  `loai` enum('tien_don','phi_san','hoan_tien','rut_tien') NOT NULL,
  `so_tien` decimal(14,0) NOT NULL COMMENT 'âm = trừ tiền',
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giao_viec`
--

CREATE TABLE `giao_viec` (
  `id` int(10) UNSIGNED NOT NULL,
  `nhan_vien_id` int(10) UNSIGNED NOT NULL,
  `nguoi_giao_id` int(10) UNSIGNED NOT NULL,
  `tieu_de` varchar(200) NOT NULL,
  `noi_dung` text DEFAULT NULL,
  `loai` enum('duyet_san_pham','duyet_shop','bao_cao','ho_tro','khac') NOT NULL DEFAULT 'khac',
  `do_uu_tien` enum('thap','trung_binh','cao') NOT NULL DEFAULT 'trung_binh',
  `han_xu_ly` datetime DEFAULT NULL,
  `trang_thai` enum('moi','dang_lam','hoan_thanh','da_huy') NOT NULL DEFAULT 'moi',
  `ket_qua` text DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ngay_hoan_thanh` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `giao_viec`
--

INSERT INTO `giao_viec` (`id`, `nhan_vien_id`, `nguoi_giao_id`, `tieu_de`, `noi_dung`, `loai`, `do_uu_tien`, `han_xu_ly`, `trang_thai`, `ket_qua`, `ngay_tao`, `ngay_cap_nhat`, `ngay_hoan_thanh`) VALUES
(1, 4, 1, 'ưed', 'l,', 'bao_cao', 'trung_binh', NULL, 'hoan_thanh', 'lkjhgfds', '2026-12-18 16:00:11', '2026-12-18 16:02:12', '2026-12-18 16:02:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `gio_hang`
--

CREATE TABLE `gio_hang` (
  `id` int(10) UNSIGNED NOT NULL,
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `phien_ban_id` int(10) UNSIGNED NOT NULL,
  `so_luong` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `duoc_chon` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoi_thoai`
--

CREATE TABLE `hoi_thoai` (
  `id` int(10) UNSIGNED NOT NULL,
  `nguoi_mua_id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `hoi_thoai`
--

INSERT INTO `hoi_thoai` (`id`, `nguoi_mua_id`, `shop_id`) VALUES
(1, 4, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ho_tro`
--

CREATE TABLE `ho_tro` (
  `id` int(10) UNSIGNED NOT NULL,
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `tieu_de` varchar(200) NOT NULL,
  `loai` enum('don_hang','thanh_toan','tai_khoan','shop','khac') NOT NULL DEFAULT 'khac',
  `don_hang_id` int(10) UNSIGNED DEFAULT NULL,
  `trang_thai` enum('moi','dang_xu_ly','da_dong') NOT NULL DEFAULT 'moi',
  `nhan_vien_id` int(10) UNSIGNED DEFAULT NULL,
  `cho_phan_hoi_tu` enum('nhan_vien','khach') NOT NULL DEFAULT 'nhan_vien',
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ngay_dong` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ho_tro`
--

INSERT INTO `ho_tro` (`id`, `nguoi_dung_id`, `tieu_de`, `loai`, `don_hang_id`, `trang_thai`, `nhan_vien_id`, `cho_phan_hoi_tu`, `ngay_tao`, `ngay_cap_nhat`, `ngay_dong`) VALUES
(1, 3, 'l', 'don_hang', NULL, 'dang_xu_ly', 4, 'khach', '2026-12-18 15:40:14', '2026-12-18 15:40:38', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ho_tro_tin_nhan`
--

CREATE TABLE `ho_tro_tin_nhan` (
  `id` int(10) UNSIGNED NOT NULL,
  `ho_tro_id` int(10) UNSIGNED NOT NULL,
  `nguoi_gui_id` int(10) UNSIGNED NOT NULL,
  `noi_dung` text NOT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ho_tro_tin_nhan`
--

INSERT INTO `ho_tro_tin_nhan` (`id`, `ho_tro_id`, `nguoi_gui_id`, `noi_dung`, `ngay_tao`) VALUES
(1, 1, 3, 'l', '2026-12-18 15:40:14'),
(2, 1, 4, 'ko', '2026-12-18 15:40:38');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_don_hang`
--

CREATE TABLE `lich_su_don_hang` (
  `id` int(10) UNSIGNED NOT NULL,
  `don_hang_id` int(10) UNSIGNED NOT NULL,
  `trang_thai` varchar(30) NOT NULL,
  `ghi_chu` varchar(255) DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_don_hang`
--

INSERT INTO `lich_su_don_hang` (`id`, `don_hang_id`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES
(1, 2, 'cho_xac_nhan', 'Người mua đặt hàng', '2026-12-18 14:29:22'),
(2, 2, 'dang_dong_goi', 'Người bán cập nhật: Đang chuẩn bị hàng', '2026-12-18 14:29:45'),
(3, 2, 'dang_giao', 'Người bán cập nhật: Đang vận chuyển', '2026-12-18 14:29:48'),
(4, 2, 'da_giao', 'Người bán cập nhật: Sắp giao tới bạn', '2026-12-18 14:30:01'),
(5, 2, 'hoan_thanh', 'Người mua xác nhận đã nhận hàng', '2026-12-18 14:30:32'),
(6, 1, 'da_huy', 'Người mua hủy đơn', '2026-12-18 14:59:48');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_ton_kho`
--

CREATE TABLE `lich_su_ton_kho` (
  `id` int(10) UNSIGNED NOT NULL,
  `phien_ban_id` int(10) UNSIGNED NOT NULL,
  `so_luong_thay_doi` int(11) NOT NULL,
  `ly_do` varchar(255) NOT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_xu_ly`
--

CREATE TABLE `lich_su_xu_ly` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `loai_doi_tuong` varchar(30) NOT NULL,
  `doi_tuong_id` int(10) UNSIGNED NOT NULL,
  `hanh_dong` varchar(50) NOT NULL,
  `ly_do` varchar(255) DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_xu_ly`
--

INSERT INTO `lich_su_xu_ly` (`id`, `admin_id`, `loai_doi_tuong`, `doi_tuong_id`, `hanh_dong`, `ly_do`, `ngay_tao`) VALUES
(1, 4, 'ho_tro', 1, 'nhan', NULL, '2026-12-18 15:40:30'),
(2, 4, 'ho_tro', 1, 'tra_loi', 'ko', '2026-12-18 15:40:38'),
(3, 1, 'giao_viec', 1, 'giao', 'Nhân viên mẫu: ưed', '2026-12-18 16:00:11'),
(4, 4, 'giao_viec', 1, 'bat_dau', 'ưed', '2026-12-18 16:02:00'),
(5, 4, 'giao_viec', 1, 'hoan_thanh', 'ưed', '2026-12-18 16:02:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ma_giam_gia`
--

CREATE TABLE `ma_giam_gia` (
  `id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'NULL = mã toàn sàn',
  `ma` varchar(30) NOT NULL,
  `loai` enum('phan_tram','so_tien') NOT NULL,
  `gia_tri` decimal(12,0) UNSIGNED NOT NULL,
  `giam_toi_da` decimal(12,0) UNSIGNED DEFAULT NULL,
  `don_toi_thieu` decimal(12,0) UNSIGNED NOT NULL DEFAULT 0,
  `so_luot` int(10) UNSIGNED NOT NULL,
  `da_dung` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `bat_dau` datetime NOT NULL,
  `ket_thuc` datetime NOT NULL,
  `hoat_dong` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ma_xac_thuc`
--

CREATE TABLE `ma_xac_thuc` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(150) NOT NULL,
  `ma` varchar(100) NOT NULL,
  `loai` enum('dang_ky','quen_mat_khau','rut_tien') NOT NULL,
  `het_han` datetime NOT NULL,
  `da_dung` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_hoc`
--

CREATE TABLE `mon_hoc` (
  `id` int(10) UNSIGNED NOT NULL,
  `nganh_id` int(10) UNSIGNED NOT NULL,
  `ma_mon` varchar(20) NOT NULL,
  `ten` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mon_hoc`
--

INSERT INTO `mon_hoc` (`id`, `nganh_id`, `ma_mon`, `ten`) VALUES
(1, 1, 'IT001', 'Cơ sở dữ liệu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nganh`
--

CREATE TABLE `nganh` (
  `id` int(10) UNSIGNED NOT NULL,
  `truong_id` int(10) UNSIGNED NOT NULL,
  `ten` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nganh`
--

INSERT INTO `nganh` (`id`, `truong_id`, `ten`) VALUES
(1, 1, 'Công nghệ thông tin');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `id` int(10) UNSIGNED NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `so_dien_thoai` varchar(15) DEFAULT NULL,
  `mat_khau` varchar(255) DEFAULT NULL COMMENT 'password_hash(); NULL nếu chỉ dùng Google',
  `google_id` varchar(100) DEFAULT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `gioi_tinh` enum('nam','nu','khac') DEFAULT NULL,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `vai_tro` enum('nguoi_mua','nguoi_ban','nhan_vien','admin') NOT NULL DEFAULT 'nguoi_mua',
  `trang_thai` enum('hoat_dong','bi_khoa') NOT NULL DEFAULT 'hoat_dong',
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`id`, `ho_ten`, `email`, `so_dien_thoai`, `mat_khau`, `google_id`, `ngay_sinh`, `gioi_tinh`, `anh_dai_dien`, `vai_tro`, `trang_thai`, `ngay_tao`) VALUES
(1, 'Quản trị viên', 'admin@sansach.vn', '0900000001', '$2y$10$W6LVLlBQpjAoZIFks8pbQeuQKHjTzHAkkf9xxh2H0XAVJHZcO.BuC', NULL, NULL, NULL, NULL, 'admin', 'hoat_dong', '2026-12-16 14:56:43'),
(2, 'Người bán mẫu', 'shop@sansach.vn', '0900000002', '$2y$10$W6LVLlBQpjAoZIFks8pbQeuQKHjTzHAkkf9xxh2H0XAVJHZcO.BuC', NULL, NULL, NULL, NULL, 'nguoi_ban', 'hoat_dong', '2026-12-16 14:56:43'),
(3, 'Người mua mẫu', 'mua@sansach.vn', '0900000003', '$2y$10$W6LVLlBQpjAoZIFks8pbQeuQKHjTzHAkkf9xxh2H0XAVJHZcO.BuC', NULL, NULL, NULL, NULL, 'nguoi_mua', 'hoat_dong', '2026-12-16 14:56:43'),
(4, 'Nhân viên mẫu', 'nhanvien@sansach.vn', '0900000004', '$2y$10$W6LVLlBQpjAoZIFks8pbQeuQKHjTzHAkkf9xxh2H0XAVJHZcO.BuC', NULL, NULL, NULL, NULL, 'nhan_vien', 'hoat_dong', '2026-12-18 15:33:22'),
(5, 'Giao Huỳnh', 'trinhthiyennhi2020.dn@gmail.com', NULL, NULL, '117653900056902174415', NULL, NULL, NULL, 'nguoi_mua', 'hoat_dong', '2026-12-20 15:32:45'),
(6, 'Thi be Nguyen', 'nguyenthibedn22@gmail.com', NULL, NULL, '113157542169282705182', NULL, NULL, NULL, 'nguoi_mua', 'hoat_dong', '2026-12-20 23:27:38');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phien_ban`
--

CREATE TABLE `phien_ban` (
  `id` int(10) UNSIGNED NOT NULL,
  `san_pham_id` int(10) UNSIGNED NOT NULL,
  `dinh_dang` enum('ban_in','dien_tu') NOT NULL DEFAULT 'ban_in',
  `tinh_trang` enum('moi','cu') NOT NULL DEFAULT 'moi',
  `gia` decimal(12,0) UNSIGNED NOT NULL,
  `gia_khuyen_mai` decimal(12,0) UNSIGNED DEFAULT NULL,
  `km_tu` datetime DEFAULT NULL,
  `km_den` datetime DEFAULT NULL,
  `ton_kho` int(10) UNSIGNED DEFAULT NULL COMMENT 'NULL = tài liệu điện tử',
  `nguong_canh_bao` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `can_nang_gram` int(10) UNSIGNED DEFAULT NULL,
  `hien_thi` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phien_ban`
--

INSERT INTO `phien_ban` (`id`, `san_pham_id`, `dinh_dang`, `tinh_trang`, `gia`, `gia_khuyen_mai`, `km_tu`, `km_den`, `ton_kho`, `nguong_canh_bao`, `can_nang_gram`, `hien_thi`) VALUES
(1, 1, 'ban_in', 'moi', 85000, NULL, NULL, NULL, 50, 5, 400, 1),
(2, 1, 'ban_in', 'cu', 45000, NULL, NULL, NULL, 4, 5, 400, 1),
(3, 2, 'dien_tu', 'moi', 20000, NULL, NULL, NULL, NULL, 5, NULL, 1),
(4, 3, 'ban_in', 'moi', 125000, 99000, NULL, NULL, 30, 5, 450, 1),
(5, 4, 'ban_in', 'moi', 145000, 120000, NULL, NULL, 25, 5, 500, 1),
(6, 5, 'ban_in', 'moi', 135000, NULL, NULL, NULL, 20, 5, 480, 1),
(7, 6, 'ban_in', 'moi', 115000, 95000, NULL, NULL, 35, 5, 400, 1),
(8, 7, 'ban_in', 'moi', 155000, 130000, NULL, NULL, 20, 5, 550, 1),
(9, 8, 'ban_in', 'moi', 120000, NULL, NULL, NULL, 18, 5, 420, 1),
(10, 9, 'ban_in', 'moi', 140000, 119000, NULL, NULL, 22, 5, 460, 1),
(11, 10, 'ban_in', 'moi', 150000, NULL, NULL, NULL, 15, 5, 500, 1),
(12, 11, 'ban_in', 'moi', 165000, 145000, NULL, NULL, 25, 5, 520, 1),
(13, 12, 'ban_in', 'moi', 130000, NULL, NULL, NULL, 20, 5, 430, 1),
(14, 13, 'ban_in', 'moi', 85000, 69000, NULL, NULL, 40, 5, 300, 1),
(15, 14, 'ban_in', 'moi', 98000, 79000, NULL, NULL, 35, 5, 320, 1),
(16, 15, 'ban_in', 'moi', 79000, NULL, NULL, NULL, 30, 5, 280, 1),
(17, 16, 'ban_in', 'moi', 85000, 72000, NULL, NULL, 30, 5, 300, 1),
(18, 17, 'ban_in', 'moi', 110000, NULL, NULL, NULL, 25, 5, 350, 1),
(19, 18, 'ban_in', 'moi', 125000, 99000, NULL, NULL, 18, 5, 400, 1),
(20, 19, 'ban_in', 'moi', 180000, 155000, NULL, NULL, 20, 5, 600, 1),
(21, 20, 'ban_in', 'moi', 135000, NULL, NULL, NULL, 20, 5, 480, 1),
(22, 21, 'ban_in', 'moi', 190000, 165000, NULL, NULL, 25, 5, 550, 1),
(23, 22, 'ban_in', 'moi', 75000, NULL, NULL, NULL, 30, 5, 250, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phien_dang_nhap`
--

CREATE TABLE `phien_dang_nhap` (
  `token` char(64) NOT NULL,
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `het_han` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham`
--

CREATE TABLE `san_pham` (
  `id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(10) UNSIGNED NOT NULL,
  `danh_muc_id` int(10) UNSIGNED NOT NULL,
  `mon_hoc_id` int(10) UNSIGNED DEFAULT NULL,
  `ten` varchar(255) NOT NULL,
  `tac_gia` varchar(150) DEFAULT NULL,
  `nha_xuat_ban` varchar(150) DEFAULT NULL,
  `nam_xuat_ban` smallint(6) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `trang_thai` enum('cho_duyet','dang_ban','tu_choi','an','da_xoa') NOT NULL DEFAULT 'cho_duyet',
  `ly_do_tu_choi` varchar(255) DEFAULT NULL,
  `nguoi_duyet_id` int(10) UNSIGNED DEFAULT NULL,
  `diem_tb` decimal(2,1) NOT NULL DEFAULT 0.0,
  `luot_ban` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham`
--

INSERT INTO `san_pham` (`id`, `shop_id`, `danh_muc_id`, `mon_hoc_id`, `ten`, `tac_gia`, `nha_xuat_ban`, `nam_xuat_ban`, `isbn`, `mo_ta`, `trang_thai`, `ly_do_tu_choi`, `nguoi_duyet_id`, `diem_tb`, `luot_ban`, `ngay_tao`) VALUES
(1, 1, 2, 1, 'Giáo trình Cơ sở dữ liệu', 'Nhiều tác giả', NULL, NULL, NULL, NULL, 'dang_ban', NULL, NULL, 5.0, 1, '2026-12-16 14:56:43'),
(2, 1, 3, 1, 'Đề cương ôn tập Cơ sở dữ liệu (PDF)', 'Nhà sách Sinh Viên', NULL, NULL, NULL, NULL, 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-16 14:56:43'),
(3, 1, 2, NULL, 'Lap trinh PHP va MySQL', 'Nguyen Van A', 'NXB Thong Tin', 2024, NULL, 'Giao trinh PHP va MySQL', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(4, 1, 2, 1, 'Co so du lieu nang cao', 'Tran Van B', 'NXB Giao Duc', 2024, NULL, 'Tai lieu co so du lieu nang cao', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(5, 1, 2, NULL, 'Giao trinh Java co ban', 'Le Van C', 'NXB Khoa Hoc', 2023, NULL, 'Lap trinh Java', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(6, 1, 2, NULL, 'Lap trinh Python', 'Pham Van D', 'NXB Tre', 2025, NULL, 'Lap trinh Python co ban', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(7, 1, 2, NULL, 'Cau truc du lieu va giai thuat', 'Nguyen Van E', 'NXB Giao Duc', 2024, NULL, 'Giao trinh cau truc du lieu', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(8, 1, 2, NULL, 'Mang may tinh can ban', 'Tran Thi F', 'NXB Bach Khoa', 2023, NULL, 'Kien thuc mang may tinh', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(9, 1, 2, NULL, 'He dieu hanh', 'Le Van G', 'NXB Giao Duc', 2024, NULL, 'Giao trinh he dieu hanh', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(10, 1, 2, NULL, 'Phan tich va thiet ke he thong', 'Pham Thi H', 'NXB Thong Tin', 2025, NULL, 'Phan tich thiet ke he thong', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(11, 1, 2, NULL, 'Nhap mon tri tue nhan tao', 'Nguyen Van I', 'NXB Khoa Hoc', 2025, NULL, 'Tri tue nhan tao', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(12, 1, 2, NULL, 'An toan thong tin', 'Tran Van K', 'NXB Bach Khoa', 2024, NULL, 'An toan thong tin co ban', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(13, 1, 1, NULL, 'Ky nang giao tiep', 'Nguyen Thi L', 'NXB Tre', 2023, NULL, 'Ky nang giao tiep', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(14, 1, 1, NULL, 'Dac nhan tam', 'Dale Carnegie', 'NXB Tong Hop', 2022, NULL, 'Sach ky nang giao tiep', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(15, 1, 1, NULL, 'Nha gia kim', 'Paulo Coelho', 'NXB Van Hoc', 2023, NULL, 'Tieu thuyet truyen cam hung', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(16, 1, 1, NULL, 'Tuoi tre dang gia bao nhieu', 'Rosie Nguyen', 'NXB Hoi Nha Van', 2023, NULL, 'Sach danh cho nguoi tre', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(17, 1, 1, NULL, 'Toi thay hoa vang tren co xanh', 'Nguyen Nhat Anh', 'NXB Tre', 2022, NULL, 'Tieu thuyet tuoi tho', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(18, 1, 1, NULL, 'Khoi nghiep tinh gon', 'Eric Ries', 'NXB Tre', 2023, NULL, 'Sach khoi nghiep', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(19, 1, 1, NULL, 'Tu duy nhanh va cham', 'Daniel Kahneman', 'NXB The Gioi', 2022, NULL, 'Sach ve tu duy', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(20, 1, 2, NULL, 'Kinh te hoc vi mo', 'Nguyen Van M', 'NXB Dai Hoc', 2024, NULL, 'Giao trinh kinh te vi mo', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(21, 1, 1, NULL, 'English Grammar in Use', 'Raymond Murphy', 'Cambridge', 2023, NULL, 'Sach hoc ngu phap tieng Anh', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30'),
(22, 1, 1, NULL, 'Toan hoc vui cho tre em', 'Tran Thi N', 'NXB Kim Dong', 2024, NULL, 'Sach toan hoc cho tre em', 'dang_ban', NULL, NULL, 0.0, 0, '2026-12-20 23:41:30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham_anh`
--

CREATE TABLE `san_pham_anh` (
  `id` int(10) UNSIGNED NOT NULL,
  `san_pham_id` int(10) UNSIGNED NOT NULL,
  `duong_dan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham_anh`
--

INSERT INTO `san_pham_anh` (`id`, `san_pham_id`, `duong_dan`) VALUES
(1, 3, 'https://placehold.co/400x600?text=Lap+trinh+PHP+va+MySQL'),
(2, 4, 'https://placehold.co/400x600?text=Co+so+du+lieu+nang+cao'),
(3, 5, 'https://placehold.co/400x600?text=Giao+trinh+Java+co+ban'),
(4, 6, 'https://placehold.co/400x600?text=Lap+trinh+Python'),
(5, 7, 'https://placehold.co/400x600?text=Cau+truc+du+lieu+va+giai+thuat'),
(6, 8, 'https://placehold.co/400x600?text=Mang+may+tinh+can+ban'),
(7, 9, 'https://placehold.co/400x600?text=He+dieu+hanh'),
(8, 10, 'https://placehold.co/400x600?text=Phan+tich+va+thiet+ke+he+thong'),
(9, 11, 'https://placehold.co/400x600?text=Nhap+mon+tri+tue+nhan+tao'),
(10, 12, 'https://placehold.co/400x600?text=An+toan+thong+tin'),
(11, 13, 'https://placehold.co/400x600?text=Ky+nang+giao+tiep'),
(12, 14, 'https://placehold.co/400x600?text=Dac+nhan+tam'),
(13, 15, 'https://placehold.co/400x600?text=Nha+gia+kim'),
(14, 16, 'https://placehold.co/400x600?text=Tuoi+tre+dang+gia+bao+nhieu'),
(15, 17, 'https://placehold.co/400x600?text=Toi+thay+hoa+vang+tren+co+xanh'),
(16, 18, 'https://placehold.co/400x600?text=Khoi+nghiep+tinh+gon'),
(17, 19, 'https://placehold.co/400x600?text=Tu+duy+nhanh+va+cham'),
(18, 20, 'https://placehold.co/400x600?text=Kinh+te+hoc+vi+mo'),
(19, 21, 'https://placehold.co/400x600?text=English+Grammar+in+Use'),
(20, 22, 'https://placehold.co/400x600?text=Toan+hoc+vui+cho+tre+em');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shop`
--

CREATE TABLE `shop` (
  `id` int(10) UNSIGNED NOT NULL,
  `chu_shop_id` int(10) UNSIGNED NOT NULL,
  `ten_shop` varchar(150) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `dia_chi_lay_hang` varchar(255) NOT NULL,
  `trang_thai` enum('cho_duyet','hoat_dong','tu_choi','tam_khoa') NOT NULL DEFAULT 'cho_duyet',
  `tam_nghi` tinyint(1) NOT NULL DEFAULT 0,
  `ly_do` varchar(255) DEFAULT NULL,
  `diem_tb` decimal(2,1) NOT NULL DEFAULT 0.0,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `shop`
--

INSERT INTO `shop` (`id`, `chu_shop_id`, `ten_shop`, `logo`, `mo_ta`, `dia_chi_lay_hang`, `trang_thai`, `tam_nghi`, `ly_do`, `diem_tb`, `ngay_tao`) VALUES
(1, 2, 'Nhà sách Sinh Viên', NULL, NULL, 'TP. Hồ Chí Minh', 'hoat_dong', 0, NULL, 5.0, '2026-12-16 14:56:43');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shop_van_chuyen`
--

CREATE TABLE `shop_van_chuyen` (
  `shop_id` int(10) UNSIGNED NOT NULL,
  `don_vi_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `shop_van_chuyen`
--

INSERT INTO `shop_van_chuyen` (`shop_id`, `don_vi_id`) VALUES
(1, 1),
(1, 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_khoan_ngan_hang`
--

CREATE TABLE `tai_khoan_ngan_hang` (
  `id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(10) UNSIGNED NOT NULL,
  `ngan_hang` varchar(100) NOT NULL,
  `so_tai_khoan` varchar(30) NOT NULL,
  `chu_tai_khoan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_lieu_file`
--

CREATE TABLE `tai_lieu_file` (
  `phien_ban_id` int(10) UNSIGNED NOT NULL,
  `file_goc` varchar(255) NOT NULL,
  `file_doc_thu` varchar(255) DEFAULT NULL,
  `so_trang_doc_thu` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `cho_tai_xuong` tinyint(1) NOT NULL DEFAULT 0,
  `minh_chung_ban_quyen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_lieu_file`
--

INSERT INTO `tai_lieu_file` (`phien_ban_id`, `file_goc`, `file_doc_thu`, `so_trang_doc_thu`, `cho_tai_xuong`, `minh_chung_ban_quyen`) VALUES
(3, 'tai_lieu/de_cuong.pdf', 'tai_lieu/doc_thu_3.pdf', 3, 0, 'ban_quyen/cam_ket.pdf');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `theo_doi_shop`
--

CREATE TABLE `theo_doi_shop` (
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao`
--

CREATE TABLE `thong_bao` (
  `id` int(10) UNSIGNED NOT NULL,
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `tieu_de` varchar(200) NOT NULL,
  `noi_dung` text DEFAULT NULL,
  `lien_ket` varchar(255) DEFAULT NULL,
  `da_doc` tinyint(1) NOT NULL DEFAULT 0,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thong_bao`
--

INSERT INTO `thong_bao` (`id`, `nguoi_dung_id`, `tieu_de`, `noi_dung`, `lien_ket`, `da_doc`, `ngay_tao`) VALUES
(1, 2, 'Có đơn hàng mới #2', 'Khách Người mua mẫu vừa đặt đơn, hãy nhận đơn và chuẩn bị hàng.', '/nguoi_ban/don_hang.php', 1, '2026-12-18 14:29:22'),
(2, 3, 'Đặt hàng thành công #2', 'Đơn hàng đang chờ người bán nhận.', '/nguoi_mua/chi_tiet_don_hang.php?id=2', 0, '2026-12-18 14:29:22'),
(3, 3, 'Đơn #2: Đang chuẩn bị hàng', 'Người bán đã nhận đơn và đang chuẩn bị hàng cho bạn.', '/nguoi_mua/chi_tiet_don_hang.php?id=2', 0, '2026-12-18 14:29:45'),
(4, 3, 'Đơn #2: Đang vận chuyển', 'Đơn hàng của bạn đang được vận chuyển.', '/nguoi_mua/chi_tiet_don_hang.php?id=2', 0, '2026-12-18 14:29:48'),
(5, 3, 'Đơn #2: Sắp giao tới bạn', 'Đơn hàng sắp được giao tới bạn. Nhận hàng xong hãy bấm \"Đã nhận hàng\".', '/nguoi_mua/chi_tiet_don_hang.php?id=2', 1, '2026-12-18 14:30:01'),
(6, 2, 'Khách đã nhận đơn #2', 'Người mua đã xác nhận nhận hàng. Đơn hàng hoàn thành.', '/nguoi_ban/don_hang.php', 1, '2026-12-18 14:30:32'),
(7, 2, 'Có đánh giá mới', '5★ cho \"Giáo trình Cơ sở dữ liệu\"', NULL, 1, '2026-12-18 14:30:36'),
(8, 2, 'Đơn #1 đã bị hủy', 'Người mua đã hủy đơn trước khi bạn nhận.', '/nguoi_ban/don_hang.php', 1, '2026-12-18 14:59:48'),
(9, 3, 'Yêu cầu hỗ trợ đã được tiếp nhận', '#1 l — nhân viên Nhân viên mẫu đang xử lý.', '/tai_khoan/ho_tro_chi_tiet.php?id=1', 0, '2026-12-18 15:40:30'),
(10, 3, 'Hỗ trợ đã trả lời bạn', '#1 l', '/tai_khoan/ho_tro_chi_tiet.php?id=1', 0, '2026-12-18 15:40:38'),
(11, 4, 'Bạn được giao việc mới', 'ưed', '/nhan_vien/viec_duoc_giao.php', 1, '2026-12-18 16:00:11'),
(12, 1, 'Nhân viên đã hoàn thành việc được giao', 'Nhân viên mẫu — ưed', '/admin/giao_viec.php?nv=4', 0, '2026-12-18 16:02:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thu_vien`
--

CREATE TABLE `thu_vien` (
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `phien_ban_id` int(10) UNSIGNED NOT NULL,
  `don_hang_ct_id` int(10) UNSIGNED NOT NULL,
  `ngay_mua` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tin_nhan`
--

CREATE TABLE `tin_nhan` (
  `id` int(10) UNSIGNED NOT NULL,
  `hoi_thoai_id` int(10) UNSIGNED NOT NULL,
  `nguoi_gui_id` int(10) UNSIGNED NOT NULL,
  `noi_dung` text DEFAULT NULL,
  `tep_dinh_kem` varchar(255) DEFAULT NULL,
  `san_pham_id` int(10) UNSIGNED DEFAULT NULL,
  `don_hang_id` int(10) UNSIGNED DEFAULT NULL,
  `da_doc` tinyint(1) NOT NULL DEFAULT 0,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tmp_sach_mau`
--

CREATE TABLE `tmp_sach_mau` (
  `ten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tac_gia` varchar(150) DEFAULT NULL,
  `nha_xuat_ban` varchar(150) DEFAULT NULL,
  `nam_xuat_ban` smallint(6) DEFAULT NULL,
  `danh_muc_id` int(10) UNSIGNED DEFAULT NULL,
  `mon_hoc_id` int(10) UNSIGNED DEFAULT NULL,
  `mo_ta` text DEFAULT NULL,
  `gia` decimal(12,0) DEFAULT NULL,
  `gia_khuyen_mai` decimal(12,0) DEFAULT NULL,
  `ton_kho` int(10) UNSIGNED DEFAULT NULL,
  `can_nang_gram` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tmp_sach_mau`
--

INSERT INTO `tmp_sach_mau` (`ten`, `tac_gia`, `nha_xuat_ban`, `nam_xuat_ban`, `danh_muc_id`, `mon_hoc_id`, `mo_ta`, `gia`, `gia_khuyen_mai`, `ton_kho`, `can_nang_gram`) VALUES
('Lap trinh PHP va MySQL', 'Nguyen Van A', 'NXB Thong Tin', 2024, 2, NULL, 'Giao trinh PHP va MySQL', 125000, 99000, 30, 450),
('Co so du lieu nang cao', 'Tran Van B', 'NXB Giao Duc', 2024, 2, 1, 'Tai lieu co so du lieu nang cao', 145000, 120000, 25, 500),
('Giao trinh Java co ban', 'Le Van C', 'NXB Khoa Hoc', 2023, 2, NULL, 'Lap trinh Java', 135000, NULL, 20, 480),
('Lap trinh Python', 'Pham Van D', 'NXB Tre', 2025, 2, NULL, 'Lap trinh Python co ban', 115000, 95000, 35, 400),
('Cau truc du lieu va giai thuat', 'Nguyen Van E', 'NXB Giao Duc', 2024, 2, NULL, 'Giao trinh cau truc du lieu', 155000, 130000, 20, 550),
('Mang may tinh can ban', 'Tran Thi F', 'NXB Bach Khoa', 2023, 2, NULL, 'Kien thuc mang may tinh', 120000, NULL, 18, 420),
('He dieu hanh', 'Le Van G', 'NXB Giao Duc', 2024, 2, NULL, 'Giao trinh he dieu hanh', 140000, 119000, 22, 460),
('Phan tich va thiet ke he thong', 'Pham Thi H', 'NXB Thong Tin', 2025, 2, NULL, 'Phan tich thiet ke he thong', 150000, NULL, 15, 500),
('Nhap mon tri tue nhan tao', 'Nguyen Van I', 'NXB Khoa Hoc', 2025, 2, NULL, 'Tri tue nhan tao', 165000, 145000, 25, 520),
('An toan thong tin', 'Tran Van K', 'NXB Bach Khoa', 2024, 2, NULL, 'An toan thong tin co ban', 130000, NULL, 20, 430),
('Ky nang giao tiep', 'Nguyen Thi L', 'NXB Tre', 2023, 1, NULL, 'Ky nang giao tiep', 85000, 69000, 40, 300),
('Dac nhan tam', 'Dale Carnegie', 'NXB Tong Hop', 2022, 1, NULL, 'Sach ky nang giao tiep', 98000, 79000, 35, 320),
('Nha gia kim', 'Paulo Coelho', 'NXB Van Hoc', 2023, 1, NULL, 'Tieu thuyet truyen cam hung', 79000, NULL, 30, 280),
('Tuoi tre dang gia bao nhieu', 'Rosie Nguyen', 'NXB Hoi Nha Van', 2023, 1, NULL, 'Sach danh cho nguoi tre', 85000, 72000, 30, 300),
('Toi thay hoa vang tren co xanh', 'Nguyen Nhat Anh', 'NXB Tre', 2022, 1, NULL, 'Tieu thuyet tuoi tho', 110000, NULL, 25, 350),
('Khoi nghiep tinh gon', 'Eric Ries', 'NXB Tre', 2023, 1, NULL, 'Sach khoi nghiep', 125000, 99000, 18, 400),
('Tu duy nhanh va cham', 'Daniel Kahneman', 'NXB The Gioi', 2022, 1, NULL, 'Sach ve tu duy', 180000, 155000, 20, 600),
('Kinh te hoc vi mo', 'Nguyen Van M', 'NXB Dai Hoc', 2024, 2, NULL, 'Giao trinh kinh te vi mo', 135000, NULL, 20, 480),
('English Grammar in Use', 'Raymond Murphy', 'Cambridge', 2023, 1, NULL, 'Sach hoc ngu phap tieng Anh', 190000, 165000, 25, 550),
('Toan hoc vui cho tre em', 'Tran Thi N', 'NXB Kim Dong', 2024, 1, NULL, 'Sach toan hoc cho tre em', 75000, NULL, 30, 250);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tra_hang`
--

CREATE TABLE `tra_hang` (
  `id` int(10) UNSIGNED NOT NULL,
  `don_hang_ct_id` int(10) UNSIGNED NOT NULL,
  `ly_do` varchar(255) NOT NULL,
  `minh_chung` text DEFAULT NULL COMMENT 'các đường dẫn ảnh/video',
  `so_tien_hoan` decimal(12,0) UNSIGNED NOT NULL,
  `trang_thai` enum('cho_shop','shop_tu_choi','khieu_nai','chap_nhan','tu_choi','da_hoan_tien') NOT NULL DEFAULT 'cho_shop',
  `phan_hoi_shop` text DEFAULT NULL,
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `ket_luan_admin` text DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `truong`
--

CREATE TABLE `truong` (
  `id` int(10) UNSIGNED NOT NULL,
  `ten` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `truong`
--

INSERT INTO `truong` (`id`, `ten`) VALUES
(1, 'Đại học mẫu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `van_don`
--

CREATE TABLE `van_don` (
  `id` int(10) UNSIGNED NOT NULL,
  `don_hang_id` int(10) UNSIGNED NOT NULL,
  `don_vi_id` int(10) UNSIGNED NOT NULL,
  `ma_van_don` varchar(50) NOT NULL,
  `trang_thai` varchar(100) NOT NULL DEFAULT 'da_tao',
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vi_shop`
--

CREATE TABLE `vi_shop` (
  `shop_id` int(10) UNSIGNED NOT NULL,
  `so_du_cho` decimal(14,0) NOT NULL DEFAULT 0,
  `so_du_kha_dung` decimal(14,0) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vi_shop`
--

INSERT INTO `vi_shop` (`shop_id`, `so_du_cho`, `so_du_kha_dung`) VALUES
(1, 0, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `yeu_cau_rut_tien`
--

CREATE TABLE `yeu_cau_rut_tien` (
  `id` int(10) UNSIGNED NOT NULL,
  `shop_id` int(10) UNSIGNED NOT NULL,
  `tai_khoan_id` int(10) UNSIGNED NOT NULL,
  `so_tien` decimal(14,0) UNSIGNED NOT NULL,
  `trang_thai` enum('cho_duyet','da_chuyen','tu_choi') NOT NULL DEFAULT 'cho_duyet',
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `ly_do` varchar(255) DEFAULT NULL,
  `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `yeu_thich`
--

CREATE TABLE `yeu_thich` (
  `nguoi_dung_id` int(10) UNSIGNED NOT NULL,
  `san_pham_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `yeu_thich`
--

INSERT INTO `yeu_thich` (`nguoi_dung_id`, `san_pham_id`) VALUES
(3, 1);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `bao_cao`
--
ALTER TABLE `bao_cao`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nguoi_bao_cao_id` (`nguoi_bao_cao_id`,`loai`,`doi_tuong_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Chỉ mục cho bảng `cau_hinh`
--
ALTER TABLE `cau_hinh`
  ADD PRIMARY KEY (`khoa`);

--
-- Chỉ mục cho bảng `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `don_hang_ct_id` (`don_hang_ct_id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`),
  ADD KEY `san_pham_id` (`san_pham_id`);

--
-- Chỉ mục cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten` (`ten`),
  ADD KEY `cha_id` (`cha_id`);

--
-- Chỉ mục cho bảng `dat_hang`
--
ALTER TABLE `dat_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoi_mua_id` (`nguoi_mua_id`),
  ADD KEY `ma_giam_gia_id` (`ma_giam_gia_id`);

--
-- Chỉ mục cho bảng `dia_chi`
--
ALTER TABLE `dia_chi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Chỉ mục cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dat_hang_id` (`dat_hang_id`),
  ADD KEY `shop_id` (`shop_id`),
  ADD KEY `ma_giam_gia_id` (`ma_giam_gia_id`);

--
-- Chỉ mục cho bảng `don_hang_ct`
--
ALTER TABLE `don_hang_ct`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `don_hang_id` (`don_hang_id`,`phien_ban_id`),
  ADD KEY `phien_ban_id` (`phien_ban_id`);

--
-- Chỉ mục cho bảng `don_vi_van_chuyen`
--
ALTER TABLE `don_vi_van_chuyen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten` (`ten`);

--
-- Chỉ mục cho bảng `giao_dich_thanh_toan`
--
ALTER TABLE `giao_dich_thanh_toan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_giao_dich` (`ma_giao_dich`),
  ADD KEY `dat_hang_id` (`dat_hang_id`);

--
-- Chỉ mục cho bảng `giao_dich_vi`
--
ALTER TABLE `giao_dich_vi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shop_id` (`shop_id`),
  ADD KEY `don_hang_id` (`don_hang_id`),
  ADD KEY `rut_tien_id` (`rut_tien_id`);

--
-- Chỉ mục cho bảng `giao_viec`
--
ALTER TABLE `giao_viec`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_gv_nhan_vien` (`nhan_vien_id`,`trang_thai`),
  ADD KEY `idx_gv_nguoi_giao` (`nguoi_giao_id`);

--
-- Chỉ mục cho bảng `gio_hang`
--
ALTER TABLE `gio_hang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nguoi_dung_id` (`nguoi_dung_id`,`phien_ban_id`),
  ADD KEY `phien_ban_id` (`phien_ban_id`);

--
-- Chỉ mục cho bảng `hoi_thoai`
--
ALTER TABLE `hoi_thoai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nguoi_mua_id` (`nguoi_mua_id`,`shop_id`),
  ADD KEY `shop_id` (`shop_id`);

--
-- Chỉ mục cho bảng `ho_tro`
--
ALTER TABLE `ho_tro`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ht_hang_doi` (`trang_thai`,`nhan_vien_id`),
  ADD KEY `idx_ht_nguoi_dung` (`nguoi_dung_id`),
  ADD KEY `ho_tro_ibfk_2` (`nhan_vien_id`),
  ADD KEY `ho_tro_ibfk_3` (`don_hang_id`);

--
-- Chỉ mục cho bảng `ho_tro_tin_nhan`
--
ALTER TABLE `ho_tro_tin_nhan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_httn_ticket` (`ho_tro_id`),
  ADD KEY `ho_tro_tin_nhan_ibfk_2` (`nguoi_gui_id`);

--
-- Chỉ mục cho bảng `lich_su_don_hang`
--
ALTER TABLE `lich_su_don_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `don_hang_id` (`don_hang_id`);

--
-- Chỉ mục cho bảng `lich_su_ton_kho`
--
ALTER TABLE `lich_su_ton_kho`
  ADD PRIMARY KEY (`id`),
  ADD KEY `phien_ban_id` (`phien_ban_id`);

--
-- Chỉ mục cho bảng `lich_su_xu_ly`
--
ALTER TABLE `lich_su_xu_ly`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Chỉ mục cho bảng `ma_giam_gia`
--
ALTER TABLE `ma_giam_gia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma` (`ma`),
  ADD KEY `shop_id` (`shop_id`);

--
-- Chỉ mục cho bảng `ma_xac_thuc`
--
ALTER TABLE `ma_xac_thuc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`,`loai`);

--
-- Chỉ mục cho bảng `mon_hoc`
--
ALTER TABLE `mon_hoc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nganh_id` (`nganh_id`,`ma_mon`);

--
-- Chỉ mục cho bảng `nganh`
--
ALTER TABLE `nganh`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `truong_id` (`truong_id`,`ten`);

--
-- Chỉ mục cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `so_dien_thoai` (`so_dien_thoai`),
  ADD UNIQUE KEY `google_id` (`google_id`);

--
-- Chỉ mục cho bảng `phien_ban`
--
ALTER TABLE `phien_ban`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `san_pham_id` (`san_pham_id`,`dinh_dang`,`tinh_trang`);

--
-- Chỉ mục cho bảng `phien_dang_nhap`
--
ALTER TABLE `phien_dang_nhap`
  ADD PRIMARY KEY (`token`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Chỉ mục cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ten` (`ten`),
  ADD KEY `isbn` (`isbn`),
  ADD KEY `trang_thai` (`trang_thai`),
  ADD KEY `shop_id` (`shop_id`),
  ADD KEY `danh_muc_id` (`danh_muc_id`),
  ADD KEY `mon_hoc_id` (`mon_hoc_id`),
  ADD KEY `nguoi_duyet_id` (`nguoi_duyet_id`);

--
-- Chỉ mục cho bảng `san_pham_anh`
--
ALTER TABLE `san_pham_anh`
  ADD PRIMARY KEY (`id`),
  ADD KEY `san_pham_id` (`san_pham_id`);

--
-- Chỉ mục cho bảng `shop`
--
ALTER TABLE `shop`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `chu_shop_id` (`chu_shop_id`),
  ADD UNIQUE KEY `ten_shop` (`ten_shop`);

--
-- Chỉ mục cho bảng `shop_van_chuyen`
--
ALTER TABLE `shop_van_chuyen`
  ADD PRIMARY KEY (`shop_id`,`don_vi_id`),
  ADD KEY `don_vi_id` (`don_vi_id`);

--
-- Chỉ mục cho bảng `tai_khoan_ngan_hang`
--
ALTER TABLE `tai_khoan_ngan_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shop_id` (`shop_id`);

--
-- Chỉ mục cho bảng `tai_lieu_file`
--
ALTER TABLE `tai_lieu_file`
  ADD PRIMARY KEY (`phien_ban_id`);

--
-- Chỉ mục cho bảng `theo_doi_shop`
--
ALTER TABLE `theo_doi_shop`
  ADD PRIMARY KEY (`nguoi_dung_id`,`shop_id`),
  ADD KEY `shop_id` (`shop_id`);

--
-- Chỉ mục cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Chỉ mục cho bảng `thu_vien`
--
ALTER TABLE `thu_vien`
  ADD PRIMARY KEY (`nguoi_dung_id`,`phien_ban_id`),
  ADD KEY `phien_ban_id` (`phien_ban_id`),
  ADD KEY `don_hang_ct_id` (`don_hang_ct_id`);

--
-- Chỉ mục cho bảng `tin_nhan`
--
ALTER TABLE `tin_nhan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hoi_thoai_id` (`hoi_thoai_id`),
  ADD KEY `nguoi_gui_id` (`nguoi_gui_id`),
  ADD KEY `san_pham_id` (`san_pham_id`),
  ADD KEY `don_hang_id` (`don_hang_id`);

--
-- Chỉ mục cho bảng `tra_hang`
--
ALTER TABLE `tra_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `don_hang_ct_id` (`don_hang_ct_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Chỉ mục cho bảng `truong`
--
ALTER TABLE `truong`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten` (`ten`);

--
-- Chỉ mục cho bảng `van_don`
--
ALTER TABLE `van_don`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `don_hang_id` (`don_hang_id`),
  ADD UNIQUE KEY `ma_van_don` (`ma_van_don`),
  ADD KEY `don_vi_id` (`don_vi_id`);

--
-- Chỉ mục cho bảng `vi_shop`
--
ALTER TABLE `vi_shop`
  ADD PRIMARY KEY (`shop_id`);

--
-- Chỉ mục cho bảng `yeu_cau_rut_tien`
--
ALTER TABLE `yeu_cau_rut_tien`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shop_id` (`shop_id`),
  ADD KEY `tai_khoan_id` (`tai_khoan_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Chỉ mục cho bảng `yeu_thich`
--
ALTER TABLE `yeu_thich`
  ADD PRIMARY KEY (`nguoi_dung_id`,`san_pham_id`),
  ADD KEY `san_pham_id` (`san_pham_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `banner`
--
ALTER TABLE `banner`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `bao_cao`
--
ALTER TABLE `bao_cao`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `dat_hang`
--
ALTER TABLE `dat_hang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `dia_chi`
--
ALTER TABLE `dia_chi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `don_hang_ct`
--
ALTER TABLE `don_hang_ct`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `don_vi_van_chuyen`
--
ALTER TABLE `don_vi_van_chuyen`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `giao_dich_thanh_toan`
--
ALTER TABLE `giao_dich_thanh_toan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `giao_dich_vi`
--
ALTER TABLE `giao_dich_vi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `giao_viec`
--
ALTER TABLE `giao_viec`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `gio_hang`
--
ALTER TABLE `gio_hang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `hoi_thoai`
--
ALTER TABLE `hoi_thoai`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `ho_tro`
--
ALTER TABLE `ho_tro`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `ho_tro_tin_nhan`
--
ALTER TABLE `ho_tro_tin_nhan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `lich_su_don_hang`
--
ALTER TABLE `lich_su_don_hang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `lich_su_ton_kho`
--
ALTER TABLE `lich_su_ton_kho`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `lich_su_xu_ly`
--
ALTER TABLE `lich_su_xu_ly`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `ma_giam_gia`
--
ALTER TABLE `ma_giam_gia`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `ma_xac_thuc`
--
ALTER TABLE `ma_xac_thuc`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `mon_hoc`
--
ALTER TABLE `mon_hoc`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `nganh`
--
ALTER TABLE `nganh`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `phien_ban`
--
ALTER TABLE `phien_ban`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT cho bảng `san_pham_anh`
--
ALTER TABLE `san_pham_anh`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT cho bảng `shop`
--
ALTER TABLE `shop`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `tai_khoan_ngan_hang`
--
ALTER TABLE `tai_khoan_ngan_hang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `tin_nhan`
--
ALTER TABLE `tin_nhan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `tra_hang`
--
ALTER TABLE `tra_hang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `truong`
--
ALTER TABLE `truong`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `van_don`
--
ALTER TABLE `van_don`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `yeu_cau_rut_tien`
--
ALTER TABLE `yeu_cau_rut_tien`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `bao_cao`
--
ALTER TABLE `bao_cao`
  ADD CONSTRAINT `bao_cao_ibfk_1` FOREIGN KEY (`nguoi_bao_cao_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `bao_cao_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Ràng buộc cho bảng `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD CONSTRAINT `danh_gia_ibfk_1` FOREIGN KEY (`don_hang_ct_id`) REFERENCES `don_hang_ct` (`id`),
  ADD CONSTRAINT `danh_gia_ibfk_2` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `danh_gia_ibfk_3` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`id`);

--
-- Ràng buộc cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD CONSTRAINT `danh_muc_ibfk_1` FOREIGN KEY (`cha_id`) REFERENCES `danh_muc` (`id`);

--
-- Ràng buộc cho bảng `dat_hang`
--
ALTER TABLE `dat_hang`
  ADD CONSTRAINT `dat_hang_ibfk_1` FOREIGN KEY (`nguoi_mua_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `dat_hang_ibfk_2` FOREIGN KEY (`ma_giam_gia_id`) REFERENCES `ma_giam_gia` (`id`);

--
-- Ràng buộc cho bảng `dia_chi`
--
ALTER TABLE `dia_chi`
  ADD CONSTRAINT `dia_chi_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `don_hang_ibfk_1` FOREIGN KEY (`dat_hang_id`) REFERENCES `dat_hang` (`id`),
  ADD CONSTRAINT `don_hang_ibfk_2` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`),
  ADD CONSTRAINT `don_hang_ibfk_3` FOREIGN KEY (`ma_giam_gia_id`) REFERENCES `ma_giam_gia` (`id`);

--
-- Ràng buộc cho bảng `don_hang_ct`
--
ALTER TABLE `don_hang_ct`
  ADD CONSTRAINT `don_hang_ct_ibfk_1` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `don_hang_ct_ibfk_2` FOREIGN KEY (`phien_ban_id`) REFERENCES `phien_ban` (`id`);

--
-- Ràng buộc cho bảng `giao_dich_thanh_toan`
--
ALTER TABLE `giao_dich_thanh_toan`
  ADD CONSTRAINT `giao_dich_thanh_toan_ibfk_1` FOREIGN KEY (`dat_hang_id`) REFERENCES `dat_hang` (`id`);

--
-- Ràng buộc cho bảng `giao_dich_vi`
--
ALTER TABLE `giao_dich_vi`
  ADD CONSTRAINT `giao_dich_vi_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`),
  ADD CONSTRAINT `giao_dich_vi_ibfk_2` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`),
  ADD CONSTRAINT `giao_dich_vi_ibfk_3` FOREIGN KEY (`rut_tien_id`) REFERENCES `yeu_cau_rut_tien` (`id`);

--
-- Ràng buộc cho bảng `giao_viec`
--
ALTER TABLE `giao_viec`
  ADD CONSTRAINT `giao_viec_ibfk_1` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `giao_viec_ibfk_2` FOREIGN KEY (`nguoi_giao_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Ràng buộc cho bảng `gio_hang`
--
ALTER TABLE `gio_hang`
  ADD CONSTRAINT `gio_hang_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gio_hang_ibfk_2` FOREIGN KEY (`phien_ban_id`) REFERENCES `phien_ban` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `hoi_thoai`
--
ALTER TABLE `hoi_thoai`
  ADD CONSTRAINT `hoi_thoai_ibfk_1` FOREIGN KEY (`nguoi_mua_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `hoi_thoai_ibfk_2` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`);

--
-- Ràng buộc cho bảng `ho_tro`
--
ALTER TABLE `ho_tro`
  ADD CONSTRAINT `ho_tro_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `ho_tro_ibfk_2` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `ho_tro_ibfk_3` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `ho_tro_tin_nhan`
--
ALTER TABLE `ho_tro_tin_nhan`
  ADD CONSTRAINT `ho_tro_tin_nhan_ibfk_1` FOREIGN KEY (`ho_tro_id`) REFERENCES `ho_tro` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ho_tro_tin_nhan_ibfk_2` FOREIGN KEY (`nguoi_gui_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Ràng buộc cho bảng `lich_su_don_hang`
--
ALTER TABLE `lich_su_don_hang`
  ADD CONSTRAINT `lich_su_don_hang_ibfk_1` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `lich_su_ton_kho`
--
ALTER TABLE `lich_su_ton_kho`
  ADD CONSTRAINT `lich_su_ton_kho_ibfk_1` FOREIGN KEY (`phien_ban_id`) REFERENCES `phien_ban` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `lich_su_xu_ly`
--
ALTER TABLE `lich_su_xu_ly`
  ADD CONSTRAINT `lich_su_xu_ly_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Ràng buộc cho bảng `ma_giam_gia`
--
ALTER TABLE `ma_giam_gia`
  ADD CONSTRAINT `ma_giam_gia_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `mon_hoc`
--
ALTER TABLE `mon_hoc`
  ADD CONSTRAINT `mon_hoc_ibfk_1` FOREIGN KEY (`nganh_id`) REFERENCES `nganh` (`id`);

--
-- Ràng buộc cho bảng `nganh`
--
ALTER TABLE `nganh`
  ADD CONSTRAINT `nganh_ibfk_1` FOREIGN KEY (`truong_id`) REFERENCES `truong` (`id`);

--
-- Ràng buộc cho bảng `phien_ban`
--
ALTER TABLE `phien_ban`
  ADD CONSTRAINT `phien_ban_ibfk_1` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `phien_dang_nhap`
--
ALTER TABLE `phien_dang_nhap`
  ADD CONSTRAINT `phien_dang_nhap_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD CONSTRAINT `san_pham_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`),
  ADD CONSTRAINT `san_pham_ibfk_2` FOREIGN KEY (`danh_muc_id`) REFERENCES `danh_muc` (`id`),
  ADD CONSTRAINT `san_pham_ibfk_3` FOREIGN KEY (`mon_hoc_id`) REFERENCES `mon_hoc` (`id`),
  ADD CONSTRAINT `san_pham_ibfk_4` FOREIGN KEY (`nguoi_duyet_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Ràng buộc cho bảng `san_pham_anh`
--
ALTER TABLE `san_pham_anh`
  ADD CONSTRAINT `san_pham_anh_ibfk_1` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `shop`
--
ALTER TABLE `shop`
  ADD CONSTRAINT `shop_ibfk_1` FOREIGN KEY (`chu_shop_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Ràng buộc cho bảng `shop_van_chuyen`
--
ALTER TABLE `shop_van_chuyen`
  ADD CONSTRAINT `shop_van_chuyen_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shop_van_chuyen_ibfk_2` FOREIGN KEY (`don_vi_id`) REFERENCES `don_vi_van_chuyen` (`id`);

--
-- Ràng buộc cho bảng `tai_khoan_ngan_hang`
--
ALTER TABLE `tai_khoan_ngan_hang`
  ADD CONSTRAINT `tai_khoan_ngan_hang_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`);

--
-- Ràng buộc cho bảng `tai_lieu_file`
--
ALTER TABLE `tai_lieu_file`
  ADD CONSTRAINT `tai_lieu_file_ibfk_1` FOREIGN KEY (`phien_ban_id`) REFERENCES `phien_ban` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `theo_doi_shop`
--
ALTER TABLE `theo_doi_shop`
  ADD CONSTRAINT `theo_doi_shop_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `theo_doi_shop_ibfk_2` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD CONSTRAINT `thong_bao_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `thu_vien`
--
ALTER TABLE `thu_vien`
  ADD CONSTRAINT `thu_vien_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `thu_vien_ibfk_2` FOREIGN KEY (`phien_ban_id`) REFERENCES `phien_ban` (`id`),
  ADD CONSTRAINT `thu_vien_ibfk_3` FOREIGN KEY (`don_hang_ct_id`) REFERENCES `don_hang_ct` (`id`);

--
-- Ràng buộc cho bảng `tin_nhan`
--
ALTER TABLE `tin_nhan`
  ADD CONSTRAINT `tin_nhan_ibfk_1` FOREIGN KEY (`hoi_thoai_id`) REFERENCES `hoi_thoai` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tin_nhan_ibfk_2` FOREIGN KEY (`nguoi_gui_id`) REFERENCES `nguoi_dung` (`id`),
  ADD CONSTRAINT `tin_nhan_ibfk_3` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`id`),
  ADD CONSTRAINT `tin_nhan_ibfk_4` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`);

--
-- Ràng buộc cho bảng `tra_hang`
--
ALTER TABLE `tra_hang`
  ADD CONSTRAINT `tra_hang_ibfk_1` FOREIGN KEY (`don_hang_ct_id`) REFERENCES `don_hang_ct` (`id`),
  ADD CONSTRAINT `tra_hang_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Ràng buộc cho bảng `van_don`
--
ALTER TABLE `van_don`
  ADD CONSTRAINT `van_don_ibfk_1` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`),
  ADD CONSTRAINT `van_don_ibfk_2` FOREIGN KEY (`don_vi_id`) REFERENCES `don_vi_van_chuyen` (`id`);

--
-- Ràng buộc cho bảng `vi_shop`
--
ALTER TABLE `vi_shop`
  ADD CONSTRAINT `vi_shop_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`);

--
-- Ràng buộc cho bảng `yeu_cau_rut_tien`
--
ALTER TABLE `yeu_cau_rut_tien`
  ADD CONSTRAINT `yeu_cau_rut_tien_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`id`),
  ADD CONSTRAINT `yeu_cau_rut_tien_ibfk_2` FOREIGN KEY (`tai_khoan_id`) REFERENCES `tai_khoan_ngan_hang` (`id`),
  ADD CONSTRAINT `yeu_cau_rut_tien_ibfk_3` FOREIGN KEY (`admin_id`) REFERENCES `nguoi_dung` (`id`);

--
-- Ràng buộc cho bảng `yeu_thich`
--
ALTER TABLE `yeu_thich`
  ADD CONSTRAINT `yeu_thich_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `yeu_thich_ibfk_2` FOREIGN KEY (`san_pham_id`) REFERENCES `san_pham` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
