<?php
require_once __DIR__ . '/../../backend/nguoi_mua/danh_gia.php';
$pageTitle = 'Đánh giá sản phẩm - BOOK SHOP';
require __DIR__ . '/../layout/header.php';
$donId = (int) g('don');
$dong  = BASE . '/nguoi_mua/don_hang.php';      // nút X: bỏ qua, quay lại đơn hàng
?>
<style>
.dg-wrap{max-width:720px;margin:30px auto;padding:0 16px}
.dg-box{position:relative;background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px;box-shadow:0 6px 24px rgba(0,0,0,.08)}
.dg-close{position:absolute;top:12px;right:14px;width:34px;height:34px;line-height:34px;text-align:center;border-radius:50%;
          background:#f1f5f9;color:#475569;text-decoration:none;font-size:18px}
.dg-close:hover{background:#fee2e2;color:#b91c1c}
.dg-box h2{margin:0 36px 6px 0}
.dg-sub{color:#64748b;margin:0 0 18px}
.dg-item{display:flex;gap:14px;padding:16px 0;border-top:1px solid #eef2f7}
.dg-item img{width:70px;height:94px;object-fit:cover;border-radius:6px;background:#f1f5f9}
.dg-item form{flex:1}
.dg-name{font-weight:600;margin-bottom:6px}
.stars-input{display:inline-flex;flex-direction:row-reverse;gap:2px}
.stars-input input{display:none}
.stars-input label{font-size:30px;line-height:1;color:#cbd5e1;cursor:pointer}
.stars-input input:checked ~ label,.stars-input label:hover,.stars-input label:hover ~ label{color:#f59e0b}
.dg-item textarea{width:100%;box-sizing:border-box;margin-top:8px;padding:10px;border:1px solid #ddd;border-radius:8px;min-height:70px}
.dg-send{margin-top:8px;padding:9px 18px;border:0;border-radius:7px;background:#2563eb;color:#fff;cursor:pointer}
.dg-flash{padding:11px 14px;border-radius:8px;margin-bottom:12px}
.dg-ok{background:#dcfce7;color:#166534}.dg-err{background:#fee2e2;color:#991b1b}
.dg-empty{text-align:center;padding:30px 10px;color:#64748b}
.dg-skip{display:inline-block;margin-top:14px;color:#64748b}
</style>

<div class="dg-wrap">
  <div class="dg-box">
    <a class="dg-close" href="<?= e($dong) ?>" title="Bỏ qua, đánh giá sau" aria-label="Đóng">✕</a>
    <h2>⭐ Đánh giá sản phẩm</h2>
    <p class="dg-sub">Chia sẻ cảm nhận để giúp người mua khác. Bạn có thể bấm ✕ để bỏ qua và đánh giá sau trong chi tiết đơn hàng.</p>

    <?php if ($m = flash_get('success')): ?><div class="dg-flash dg-ok"><?= e($m) ?></div><?php endif; ?>
    <?php if ($m = flash_get('error')): ?><div class="dg-flash dg-err"><?= e($m) ?></div><?php endif; ?>

    <?php if (empty($ds)): ?>
      <div class="dg-empty">
        <p>🎉 Bạn không còn sản phẩm nào cần đánh giá.</p>
        <a class="dg-send" style="text-decoration:none;display:inline-block" href="<?= e($dong) ?>">Về đơn hàng của tôi</a>
      </div>
    <?php else: ?>
      <?php foreach ($ds as $sp): $cid = (int) $sp['don_hang_ct_id']; ?>
        <div class="dg-item">
          <img src="<?= e(anh_bia_url($sp['anh'] ?? '', $sp['ten_san_pham'], $sp['san_pham_id'])) ?>" alt="">
          <form method="post">
            <?= csrf() ?>
            <input type="hidden" name="don_hang_ct_id" value="<?= $cid ?>">
            <div class="dg-name"><?= e($sp['ten_san_pham']) ?> <small style="color:#94a3b8">· đơn #<?= (int) $sp['don_id'] ?></small></div>
            <div class="stars-input">
              <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" id="s<?= $cid ?>_<?= $i ?>" name="so_sao" value="<?= $i ?>" <?= $i === 5 ? 'checked' : '' ?>>
                <label for="s<?= $cid ?>_<?= $i ?>" title="<?= $i ?> sao">★</label>
              <?php endfor; ?>
            </div>
            <textarea name="noi_dung" placeholder="Nội dung sách, chất lượng in, đóng gói... (không bắt buộc)"></textarea>
            <button class="dg-send" type="submit">Gửi đánh giá</button>
          </form>
        </div>
      <?php endforeach; ?>
      <a class="dg-skip" href="<?= e($dong) ?>">Bỏ qua, đánh giá sau</a>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
