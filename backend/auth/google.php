<?php
require_once __DIR__ . '/../core/app.php';

function loi_google($m) { flash_set('error', $m); di('/auth/dang_nhap.php'); }
$c = require __DIR__ . '/../core/google_config.php';
if ($c['client_id'] === '') loi_google('Đăng nhập Google chưa được cấu hình');

if (g('code') === '') {
    $_SESSION['g_state'] = bin2hex(random_bytes(16));
    di('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => $c['client_id'], 'redirect_uri' => $c['redirect_uri'],
        'response_type' => 'code', 'scope' => 'openid email profile', 'state' => $_SESSION['g_state']]));
}
$state = $_SESSION['g_state'] ?? '';
unset($_SESSION['g_state']);
if ($state === '' || !hash_equals($state, g('state'))) loi_google('Phiên Google không hợp lệ');

$res = @file_get_contents('https://oauth2.googleapis.com/token', false, stream_context_create(['http' => [
    'method' => 'POST', 'header' => 'Content-Type: application/x-www-form-urlencoded', 'timeout' => 15,
    'content' => http_build_query(['code' => g('code'), 'client_id' => $c['client_id'],
        'client_secret' => $c['client_secret'], 'redirect_uri' => $c['redirect_uri'], 'grant_type' => 'authorization_code'])]]));
$jwt = explode('.', json_decode((string)$res, true)['id_token'] ?? '');
// id_token nhận trực tiếp từ Google qua HTTPS nên chỉ cần giải mã phần payload
$d = json_decode(base64_decode(strtr($jwt[1] ?? '', '-_', '+/')), true);
if (empty($d['sub']) || empty($d['email_verified']) || ($d['aud'] ?? '') !== $c['client_id']) loi_google('Không xác thực được với Google');

$u = q('SELECT * FROM nguoi_dung WHERE google_id = ? OR email = ? ORDER BY google_id = ? DESC LIMIT 1',
    [$d['sub'], $d['email'], $d['sub']])->fetch();
if (!$u) {
    q('INSERT INTO nguoi_dung (ho_ten, email, google_id, vai_tro) VALUES (?, ?, ?, ?)',
        [mb_substr($d['name'] ?? $d['email'], 0, 100), $d['email'], $d['sub'], 'nguoi_mua']);
    $id = $pdo->lastInsertId();
} else {
    if ($u['trang_thai'] !== 'hoat_dong') loi_google('Tài khoản của bạn đã bị khóa');
    $id = $u['id'];
    q('UPDATE nguoi_dung SET google_id = ? WHERE id = ?', [$d['sub'], $id]);
}
session_regenerate_id(true);
$_SESSION['user_id'] = $id;
di('/index.php');