<?php

/* ==================== BASIC HELPERS ==================== */

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function tien($n) {
    return number_format((float)$n, 0, ',', '.') . 'đ';
}

function di($url) {
    $url = (string)$url;
    // URL ngoài
    if (preg_match('~^https?://~i', $url)) {
        header('Location: ' . $url);
        exit;
    }
    // Đã chứa BASE hoặc ROOT → giữ nguyên
    if (str_starts_with($url, BASE) || str_starts_with($url, ROOT)) {
        header('Location: ' . $url);
        exit;
    }
    // Đường dẫn tương đối
    if ($url === '' || $url[0] !== '/') {
        $url = '/' . $url;
    }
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

function g($k, $mac_dinh = '') {
    return trim((string)($_GET[$k] ?? $mac_dinh));
}

/* ==================== CSRF & POST ==================== */

function csrf() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function la_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    $token = $_SESSION['csrf'] ?? '';
    if ($token === '' || !hash_equals($token, p('csrf'))) {
        http_response_code(419);
        exit('Phiên không hợp lệ, hãy tải lại trang');
    }
    return true;
}

/* ==================== FLASH MESSAGES ==================== */

function flash_set($key, $msg) {
    $_SESSION['flash'][$key] = $msg;
}

function flash_get($key) {
    $m = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $m;
}

/* ==================== NEXT URL ==================== */

function chuan_hoa_next($next) {
    $next = trim((string)$next);
    if ($next === '' || $next[0] !== '/' || str_starts_with($next, '//')) {
        return '/index.php';
    }
    if (str_starts_with($next, BASE)) {
        $next = substr($next, strlen(BASE));
    } elseif (str_starts_with($next, ROOT)) {
        $next = substr($next, strlen(ROOT));
    }
    if ($next === '' || $next[0] !== '/') {
        $next = '/' . $next;
    }
    return $next;
}

/* ==================== ẢNH BÌA (SVG FALLBACK) ==================== */

function anh_bia_url($file, $ten = 'Sách', $seed = 1) {
    $file = trim((string)$file);
    if ($file !== '') {
        $baseFs = dirname(__DIR__, 2);
        $clean = ltrim(str_replace('\\', '/', $file), '/');
        foreach (['/uploads/san_pham/' . $clean, '/uploads/' . $clean, '/' . $clean] as $rel) {
            if (is_file($baseFs . $rel)) {
                return ROOT . $rel;
            }
        }
    }

    $palettes = [
        ['#0f766e', '#115e59', '#ccfbf1'],
        ['#1d4ed8', '#1e3a8a', '#dbeafe'],
        ['#b45309', '#78350f', '#fef3c7'],
        ['#9d174d', '#831843', '#fce7f3'],
        ['#4338ca', '#312e81', '#e0e7ff'],
        ['#c2410c', '#7c2d12', '#ffedd5'],
    ];
    $p = $palettes[abs((int)$seed) % count($palettes)];
    $short = mb_strimwidth((string)$ten, 0, 36, '…', 'UTF-8');
    $parts = preg_split('/\s+/u', $short);
    $line1 = implode(' ', array_slice($parts, 0, 3));
    $line2 = implode(' ', array_slice($parts, 3, 4));

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="540" viewBox="0 0 400 540">'
        . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
        . '<stop offset="0%" stop-color="' . $p[0] . '"/><stop offset="100%" stop-color="' . $p[1] . '"/>'
        . '</linearGradient></defs>'
        . '<rect width="400" height="540" fill="url(#g)"/>'
        . '<rect x="24" y="24" width="352" height="492" rx="12" fill="none" stroke="' . $p[2] . '" stroke-opacity=".35" stroke-width="2"/>'
        . '<text x="42" y="88" fill="' . $p[2] . '" font-family="sans-serif" font-size="15" font-weight="700" opacity=".85">BOOK SHOP</text>'
        . '<text x="42" y="230" fill="#ffffff" font-family="sans-serif" font-size="26" font-weight="700">' . e($line1) . '</text>'
        . ($line2 ? '<text x="42" y="268" fill="' . $p[2] . '" font-family="sans-serif" font-size="21" font-weight="600">' . e($line2) . '</text>' : '')
        . '<rect x="42" y="455" width="70" height="4" rx="2" fill="' . $p[2] . '"/>'
        . '<text x="42" y="486" fill="#ffffff" opacity=".8" font-family="sans-serif" font-size="13">Sách &amp; Giáo trình sinh viên</text>'
        . '</svg>';

    return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

/* ==================== PHÂN TRANG ==================== */

function phan_trang($tong, $trang, $limit, $base_url) {
    $so_trang = (int)ceil($tong / max(1, $limit));
    if ($so_trang <= 1) return '';

    $sep = str_contains($base_url, '?') ? '&' : '?';
    $link = fn($i, $nhan) => '<a class="page-btn' . ($i === $trang ? ' active' : '') . '" href="'
        . e($base_url . $sep . 'trang=' . $i) . '">' . $nhan . '</a>';

    $out = '<nav class="pagination">';
    if ($trang > 1) $out .= $link($trang - 1, '‹');
    for ($i = max(1, $trang - 2); $i <= min($so_trang, $trang + 2); $i++) {
        $out .= $link($i, $i);
    }
    if ($trang < $so_trang) $out .= $link($trang + 1, '›');
    return $out . '</nav>';
}

/* ==================== MẬT KHẨU ==================== */

function do_manh_mat_khau($mk) {
    if (strlen($mk) < 8) {
        return ['ok' => false, 'msg' => 'cần ít nhất 8 ký tự'];
    }
    if (!preg_match('/[A-Z]/', $mk) || !preg_match('/[a-z]/', $mk) || !preg_match('/[0-9]/', $mk)) {
        return ['ok' => false, 'msg' => 'cần có chữ hoa, chữ thường và số'];
    }
    return ['ok' => true, 'msg' => ''];
}

/* ==================== SAO ĐÁNH GIÁ ==================== */

function sao_html($diem, $size = 'sm') {
    $diem = max(0, min(5, (float)$diem));
    $full = (int)round($diem);
    $out = '<span class="stars stars-' . e($size) . '" aria-label="' . $diem . '/5">';
    for ($i = 1; $i <= 5; $i++) {
        $out .= ($i <= $full) ? '★' : '☆';
    }
    $out .= '</span>';
    return $out;
}

/* ==================== LƯỚI SẢN PHẨM ==================== */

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
        $anh = '<img src="' . e(anh_bia_url($r['anh'] ?? '', $r['ten'], $r['id'])) . '" alt="' . e($r['ten']) . '" loading="lazy">';
        $daBan = (int)($r['luot_ban'] ?? 0);
        $hot = $daBan >= 20 ? '<span class="badge-hot">🔥 Bán chạy</span>' : '';

        echo '<a class="the" href="' . BASE . '/public/san_pham.php?id=' . (int)$r['id'] . '">'
            . '<div class="anh-wrap">' . $anh . $hot . '</div>'
            . '<div class="the-body">'
            .   '<div class="ten">' . e($r['ten']) . '</div>'
            .   '<div class="tac-gia">' . e($r['tac_gia'] ?: 'Đang cập nhật') . '</div>'
            .   '<div class="gia">' . tien($r['gia']) . '</div>'
            . '</div>'
            . '</a>';
    }
    echo '</div>';
}

/* ==================== SQL SẢN PHẨM CÔNG KHAI ==================== */

const SQL_SP = "SELECT s.id, s.ten, s.tac_gia, s.nha_xuat_ban, s.nam_xuat_ban, s.isbn, s.mo_ta,
    s.danh_muc_id, s.mon_hoc_id, s.diem_tb, s.luot_ban, s.ngay_tao, s.shop_id,
    h.ten_shop, h.diem_tb AS shop_diem_tb,
    (SELECT mh.ma_mon FROM mon_hoc mh WHERE mh.id = s.mon_hoc_id LIMIT 1) AS ma_mon,
    (SELECT mh.ten FROM mon_hoc mh WHERE mh.id = s.mon_hoc_id LIMIT 1) AS ten_mon,
    (SELECT MIN(CASE
         WHEN b.gia_khuyen_mai IS NOT NULL
          AND (b.km_tu IS NULL OR b.km_tu <= NOW())
          AND (b.km_den IS NULL OR b.km_den >= NOW())
         THEN b.gia_khuyen_mai
         ELSE b.gia END)
     FROM phien_ban b
     WHERE b.san_pham_id = s.id AND b.hien_thi = 1
       AND (b.dinh_dang = 'dien_tu' OR b.ton_kho > 0)) AS gia,
    (SELECT COUNT(*) FROM phien_ban b WHERE b.san_pham_id = s.id AND b.hien_thi = 1 AND b.tinh_trang = 'cu') AS co_cu,
    (SELECT COUNT(*) FROM phien_ban b WHERE b.san_pham_id = s.id AND b.hien_thi = 1 AND b.dinh_dang = 'dien_tu') AS co_dien_tu,
    (SELECT COUNT(*) FROM danh_gia d WHERE d.san_pham_id = s.id AND d.hien_thi = 1) AS so_danh_gia,
    (SELECT a.duong_dan FROM san_pham_anh a WHERE a.san_pham_id = s.id ORDER BY a.id ASC LIMIT 1) AS anh
    FROM san_pham s
    JOIN shop h ON h.id = s.shop_id AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0
    WHERE s.trang_thai = 'dang_ban'
    AND EXISTS (SELECT 1 FROM phien_ban b WHERE b.san_pham_id = s.id AND b.hien_thi = 1
        AND (b.dinh_dang = 'dien_tu' OR b.ton_kho > 0))";

/* ==================== THÔNG BÁO ==================== */

function tao_thong_bao($nguoi_dung_id, $tieu_de, $noi_dung = '', $lien_ket = null) {
    q('INSERT INTO thong_bao (nguoi_dung_id, tieu_de, noi_dung, lien_ket) VALUES (?, ?, ?, ?)',
        [$nguoi_dung_id, $tieu_de, $noi_dung, $lien_ket]);
}