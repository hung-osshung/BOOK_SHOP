<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=book_shop;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Không kết nối được cơ sở dữ liệu');
}
