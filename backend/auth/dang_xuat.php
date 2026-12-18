<?php
/**
 * CONTROLLER — Đăng xuất
 * - Xóa toàn bộ dữ liệu session
 * - Xóa cookie PHPSESSID trên trình duyệt
 * - Hủy session phía server
 * - Redirect về trang chủ
 */
require_once __DIR__ . '/../core/app.php';

// 1) Xóa toàn bộ dữ liệu session trong RAM
$_SESSION = [];

// 2) Xóa cookie PHPSESSID trên trình duyệt (tránh session còn sót)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3) Hủy session phía server
session_destroy();

// 4) Quay về trang chủ
di('/index.php');