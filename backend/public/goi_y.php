<?php
require_once __DIR__ . '/../core/app.php';
header('Content-Type: application/json; charset=utf-8');

$q = trim((string)($_GET['q'] ?? ''));
if (mb_strlen($q) < 1) {
    echo json_encode([]);
    exit;
}

$k = '%' . $q . '%';
$limit = 10;
$suggestions = [];

// Gợi ý theo tên sản phẩm
$rows = q(
    "SELECT DISTINCT s.ten AS text, 'san_pham' AS type
     FROM san_pham s
     JOIN shop h ON h.id = s.shop_id AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0
     WHERE s.trang_thai = 'dang_ban' AND s.ten LIKE ?
     ORDER BY s.luot_ban DESC, s.ten
     LIMIT $limit",
    [$k]
)->fetchAll();
foreach ($rows as $r) $suggestions[] = $r;

// Gợi ý theo tác giả
if (count($suggestions) < $limit) {
    $remain = $limit - count($suggestions);
    $rows = q(
        "SELECT DISTINCT s.tac_gia AS text, 'tac_gia' AS type
         FROM san_pham s
         JOIN shop h ON h.id = s.shop_id AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0
         WHERE s.trang_thai = 'dang_ban' AND s.tac_gia IS NOT NULL AND s.tac_gia LIKE ?
         ORDER BY s.tac_gia LIMIT $remain",
        [$k]
    )->fetchAll();
    foreach ($rows as $r) {
        $exists = false;
        foreach ($suggestions as $s) {
            if (mb_strtolower($s['text']) === mb_strtolower($r['text'])) { $exists = true; break; }
        }
        if (!$exists) $suggestions[] = $r;
    }
}

// Gợi ý theo mã môn / tên môn học
if (count($suggestions) < $limit) {
    $remain = $limit - count($suggestions);
    $rows = q(
        "SELECT ma_mon AS text, 'mon_hoc' AS type FROM mon_hoc
         WHERE ma_mon LIKE ? OR ten LIKE ? ORDER BY ma_mon LIMIT $remain",
        [$k, $k]
    )->fetchAll();
    foreach ($rows as $r) $suggestions[] = $r;
}

echo json_encode(array_slice($suggestions, 0, $limit), JSON_UNESCAPED_UNICODE);