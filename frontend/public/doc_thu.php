<?php
// Chỉ phát file đọc thử (bản rút gọn), không bao giờ phát file gốc
require_once __DIR__ . '/../../backend/core/app.php';

$r = q(
    "SELECT t.file_doc_thu, t.file_goc
     FROM tai_lieu_file t
     JOIN phien_ban b ON b.id = t.phien_ban_id AND b.hien_thi = 1
     JOIN san_pham s ON s.id = b.san_pham_id AND s.trang_thai = 'dang_ban'
     JOIN shop h ON h.id = s.shop_id AND h.trang_thai = 'hoat_dong' AND h.tam_nghi = 0
     WHERE t.phien_ban_id = ?",
    [(int)g('id')]
)->fetch();

$goc_dir = realpath(__DIR__ . '/../../storage/tai_lieu');
$file = $r && $r['file_doc_thu'] && $r['file_doc_thu'] !== $r['file_goc']
    ? realpath(__DIR__ . '/../../storage/' . $r['file_doc_thu']) : false;

if (!$file || !$goc_dir || !str_starts_with($file, $goc_dir . DIRECTORY_SEPARATOR)
    || strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'pdf') {
    http_response_code(404);
    exit('Chưa có bản đọc thử');
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="doc_thu.pdf"');
header('Content-Length: ' . filesize($file));
readfile($file);
