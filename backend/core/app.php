<?php
define('ROOT', '/BOOK_SHOP');          // thư mục gốc (uploads, backend)
define('BASE', ROOT . '/frontend');   // đường dẫn các trang giao diện
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/ho_tro.php';
require_once __DIR__ . '/giao_viec.php';
