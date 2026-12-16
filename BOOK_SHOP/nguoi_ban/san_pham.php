<?php
require_once __DIR__ . '/../config/app.php';
$u = yeu_cau_vai_tro(['nguoi_ban']);
$h = q("SELECT * FROM shop WHERE chu_shop_id = ? AND trang_thai = 'hoat_dong'", [$u['id']])->fetch();
if (!$h) exit('Shop chưa được duyệt hoặc đang bị khóa');
$loi = '';
if (la_post()) {
    $dm = (int)p('dm'); $gia = (int)p('gia'); $sl = (int)p('sl');
    if (p('ten') === '' || $gia <= 0 || $sl < 0) $loi = 'Dữ liệu không hợp lệ';
    else {
        $pdo->beginTransaction();
        q('INSERT INTO san_pham (shop_id, danh_muc_id, ten, tac_gia, mo_ta) VALUES (?,?,?,?,?)', [$h['id'], $dm, p('ten'), p('tg'), p('mt')]);
        $id = $pdo->lastInsertId();
        q('INSERT INTO phien_ban (san_pham_id, gia, ton_kho) VALUES (?,?,?)', [$id, $gia, $sl]);
        $f = $_FILES['anh'] ?? null;
        if ($f && $f['error'] === UPLOAD_ERR_OK && $f['size'] <= 2000000) {
            $info = getimagesize($f['tmp_name']);
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$info['mime'] ?? ''] ?? null;
            if ($ext) {
                $ten = bin2hex(random_bytes(8)) . '.' . $ext;
                if (move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/san_pham/' . $ten))
                    q('INSERT INTO san_pham_anh (san_pham_id, duong_dan) VALUES (?,?)', [$id, $ten]);
            }
        }
        $pdo->commit();
        di('/nguoi_ban/san_pham.php');
    }
}
$dms = q('SELECT * FROM danh_muc WHERE hien_thi = 1')->fetchAll();
$ds = q('SELECT ten, trang_thai FROM san_pham WHERE shop_id = ? ORDER BY id DESC', [$h['id']])->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h2>Đăng sách</h2><p><?= e($loi) ?></p><form method="post" enctype="multipart/form-data"><?= csrf() ?>
<input name="ten" placeholder="Tên sách"> <input name="tg" placeholder="Tác giả">
<select name="dm"><?php foreach ($dms as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['ten']) ?></option><?php endforeach; ?></select><br>
<input name="gia" type="number" min="1" placeholder="Giá"> <input name="sl" type="number" min="0" placeholder="Số lượng"> <input name="anh" type="file" accept="image/*"><br>
<textarea name="mt" cols="60" placeholder="Mô tả"></textarea><br><button>Gửi duyệt</button></form>
<table><?php foreach ($ds as $s): ?><tr><td><?= e($s['ten']) ?></td><td><?= e($s['trang_thai']) ?></td></tr><?php endforeach; ?></table>
<?php require __DIR__ . '/../includes/footer.php';
