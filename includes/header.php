<?php $me = nguoi_dung(); ?>
<!doctype html><html lang="vi"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>BOOK SHOP</title><link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css"></head><body>
<nav><a class="logo" href="<?= BASE ?>/index.php">📚 BOOK SHOP</a><a href="<?= BASE ?>/index.php">Trang chủ</a><a href="<?= BASE ?>/tim_kiem.php">Tìm kiếm</a>
<?php if (!$me): ?>
<a href="<?= BASE ?>/auth/dang_nhap.php">Đăng nhập</a><a href="<?= BASE ?>/auth/dang_ky.php">Đăng ký</a>
<?php else: ?>
<a href="<?= BASE ?>/nguoi_mua/gio_hang.php">Giỏ hàng</a><a href="<?= BASE ?>/nguoi_mua/don_hang.php">Đơn mua</a>
<?php if ($me['vai_tro'] === 'nguoi_mua'): ?><a href="<?= BASE ?>/nguoi_mua/dang_ky_shop.php">Mở Shop</a><?php endif; ?>
<?php if ($me['vai_tro'] === 'nguoi_ban'): ?><a href="<?= BASE ?>/nguoi_ban/san_pham.php">Sản phẩm</a><a href="<?= BASE ?>/nguoi_ban/don_hang.php">Đơn bán</a><?php endif; ?>
<?php if ($me['vai_tro'] === 'admin'): ?><a href="<?= BASE ?>/admin/duyet_san_pham.php">Duyệt sách</a><a href="<?= BASE ?>/admin/shop.php">Duyệt Shop</a><a href="<?= BASE ?>/admin/nguoi_dung.php">Người dùng</a><?php endif; ?>
<a href="<?= BASE ?>/auth/dang_xuat.php">Đăng xuất (<?= e($me['ho_ten']) ?>)</a>
<?php endif; ?></nav><main>
