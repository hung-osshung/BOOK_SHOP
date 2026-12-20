<?php
require_once __DIR__ . '/../core/app.php';
// vendor/ (composer) là tuỳ chọn: có thì xác minh bằng Google\Client, không có thì tự kiểm tra claim.
$autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
}

function loi_google($m) {
    flash_set('error', $m);
    di('/auth/dang_nhap.php');
}

$c = require __DIR__ . '/../core/google_config.php';

if (
    empty($c['client_id']) ||
    empty($c['client_secret']) ||
    empty($c['redirect_uri'])
) {
    loi_google('Đăng nhập Google chưa được cấu hình');
}

// Bắt đầu OAuth
if (g('code') === '') {
    $_SESSION['g_state'] = bin2hex(random_bytes(32));

    di('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => $c['client_id'],
        'redirect_uri' => $c['redirect_uri'],
        'response_type' => 'code',
        'scope' => 'openid email profile',
        'state' => $_SESSION['g_state']
    ]));
}

// Kiểm tra OAuth state
$state = $_SESSION['g_state'] ?? '';
unset($_SESSION['g_state']);

if ($state === '' || !hash_equals($state, g('state'))) {
    loi_google('Phiên Google không hợp lệ');
}

// Đổi authorization code lấy token
$ch = curl_init('https://oauth2.googleapis.com/token');

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'code' => g('code'),
        'client_id' => $c['client_id'],
        'client_secret' => $c['client_secret'],
        'redirect_uri' => $c['redirect_uri'],
        'grant_type' => 'authorization_code'
    ]),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/x-www-form-urlencoded'
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2
]);

$res = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($res === false || $status !== 200) {
    loi_google('Không thể kết nối xác thực với Google');
}

$tokenData = json_decode($res, true);
$idToken = $tokenData['id_token'] ?? '';

if (!is_string($idToken) || $idToken === '') {
    loi_google('Google không trả về ID Token hợp lệ');
}

// Xác minh ID Token
$d = false;
if (class_exists('Google\\Client')) {
    // Có thư viện: xác minh chữ ký, issuer, audience và thời hạn
    try {
        $client = new Google\Client(['client_id' => $c['client_id']]);
        $d = $client->verifyIdToken($idToken);
    } catch (Throwable $e) {
        $d = false;
    }
} else {
    // Không có thư viện: token nhận trực tiếp từ Google qua HTTPS (đã verify SSL),
    // nên chỉ cần giải mã payload và kiểm tra issuer, audience, thời hạn.
    $parts = explode('.', $idToken);
    $p = json_decode((string) base64_decode(strtr($parts[1] ?? '', '-_', '+/')), true);
    if (
        is_array($p) &&
        in_array($p['iss'] ?? '', ['https://accounts.google.com', 'accounts.google.com'], true) &&
        ($p['aud'] ?? '') === $c['client_id'] &&
        (int) ($p['exp'] ?? 0) > time()
    ) {
        $d = $p;
    }
}

if (
    !is_array($d) ||
    empty($d['sub']) ||
    empty($d['email']) ||
    empty($d['email_verified']) ||
    !filter_var($d['email'], FILTER_VALIDATE_EMAIL)
) {
    loi_google('Không xác thực được tài khoản Google');
}

$googleId = (string) $d['sub'];
$email = (string) $d['email'];

// Tìm tài khoản đã tồn tại
$u = q(
    'SELECT * FROM nguoi_dung
     WHERE google_id = ? OR email = ?
     ORDER BY google_id = ? DESC
     LIMIT 1',
    [$googleId, $email, $googleId]
)->fetch();

if (!$u) {
    // Tạo tài khoản người mua mới
    q(
        'INSERT INTO nguoi_dung
         (ho_ten, email, google_id, vai_tro)
         VALUES (?, ?, ?, ?)',
        [
            mb_substr($d['name'] ?? $email, 0, 100),
            $email,
            $googleId,
            'nguoi_mua'
        ]
    );

    $id = $pdo->lastInsertId();
} else {
    if (($u['trang_thai'] ?? '') !== 'hoat_dong') {
        loi_google('Tài khoản của bạn đã bị khóa');
    }

    // Không tự ý ghi đè Google ID đã liên kết với tài khoản khác
    if (
        !empty($u['google_id']) &&
        !hash_equals((string) $u['google_id'], $googleId)
    ) {
        loi_google('Email này đã được liên kết với tài khoản Google khác');
    }

    $id = $u['id'];

    if (empty($u['google_id'])) {
        q(
            'UPDATE nguoi_dung SET google_id = ? WHERE id = ?',
            [$googleId, $id]
        );
    }
}

// Tạo phiên đăng nhập mới
session_regenerate_id(true);
$_SESSION['user_id'] = $id;

di('/index.php');