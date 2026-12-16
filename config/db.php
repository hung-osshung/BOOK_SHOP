<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=san_sach;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Không kết nối được cơ sở dữ liệu');
}
