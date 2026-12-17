<?php
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function tien($n) {
    return number_format((float)$n, 0, ',', '.') . 'đ';
}

function di($url) {
    header('Location: ' . BASE . $url);
    exit;
}

function q($sql, $p = []) {
    global $pdo;
    $s = $pdo->prepare($sql);
    $s->execute($p);
    return $s;
}

function p($k) {
    return trim((string)($_POST[$k] ?? ''));
}

function csrf() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function la_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (!hash_equals($_SESSION['csrf'] ?? '', p('csrf'))) {
        exit('Phiên không hợp lệ, hãy tải lại trang');
    }
    return true;
}

/**
 * Hiển thị lưới sản phẩm đẹp
 */
function danh_sach_sp($rows) {
    if (!$rows) {
        echo '<div class="empty-state">
                <div class="icon">📖</div>
                <p>Không có sản phẩm nào</p>
              </div>';
        return;
    }

    echo '<div class="luoi">';
    foreach ($rows as $r) {
        $anh = !empty($r['anh'])
            ? '<img src="' . ROOT . '/uploads/san_pham/' . e($r['anh']) . '" alt="' . e($r['ten']) . '" loading="lazy">'
            : '<div class="khong-anh">📖</div>';

        echo '<a class="the" href="' . BASE . '/public/san_pham.php?id=' . (int)$r['id'] . '">'
            . '<div class="anh-wrap">' . $anh . '</div>'
            . '<div class="the-body">'
            .   '<div class="ten">' . e($r['ten']) . '</div>'
            .   '<div class="gia">' . tien($r['gia']) . '</div>'
            . '</div>'
            . '</a>';
    }
    echo '</div>';
}

const SQL_SP = "SELECT s.id, s.ten, MIN(b.gia) gia,
    (SELECT a.duong_dan FROM san_pham_anh a WHERE a.san_pham_id = s.id LIMIT 1) anh
    FROM san_pham s
    JOIN phien_ban b ON b.san_pham_id = s.id AND b.hien_thi = 1
    JOIN shop h ON h.id = s.shop_id AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0
    WHERE s.trang_thai = 'dang_ban'";