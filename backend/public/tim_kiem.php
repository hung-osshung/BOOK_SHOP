<?php
require_once __DIR__ . '/../core/app.php';

$tu = trim((string)($_GET['tu'] ?? ''));
$k  = '%' . $tu . '%';

if ($tu !== '') {
    $sp = q(
        SQL_SP . ' AND (s.ten LIKE ? OR s.tac_gia LIKE ? OR s.isbn LIKE ?) GROUP BY s.id, s.ten ORDER BY s.id DESC LIMIT 50',
        [$k, $k, $k]
    )->fetchAll();
} else {
    $sp = q(SQL_SP . ' GROUP BY s.id, s.ten ORDER BY s.id DESC LIMIT 24')->fetchAll();
}
