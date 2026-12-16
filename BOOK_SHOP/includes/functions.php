<?php
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function tien($n) { return number_format((float)$n, 0, ',', '.') . 'đ'; }
function di($url) { header('Location: ' . BASE . $url); exit; }
function q($sql, $p = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($p); return $s; }
function p($k) { return trim((string)($_POST[$k] ?? '')); }
function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function la_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return false;
    if (!hash_equals($_SESSION['csrf'] ?? '', p('csrf'))) exit('Phiên không hợp lệ, hãy tải lại trang');
    return true;
}
function danh_sach_sp($rows) {
    echo '<div class="luoi">';
    foreach ($rows as $r) echo '<a class="the" href="' . BASE . '/san_pham.php?id=' . $r['id'] . '"><b>' . e($r['ten']) . '</b><br>' . tien($r['gia']) . '</a>';
    echo $rows ? '</div>' : 'Không có sản phẩm</div>';
}
const SQL_SP = "SELECT s.id, s.ten, MIN(b.gia) gia FROM san_pham s
    JOIN phien_ban b ON b.san_pham_id = s.id AND b.hien_thi = 1
    JOIN shop h ON h.id = s.shop_id AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0
    WHERE s.trang_thai = 'dang_ban'";
