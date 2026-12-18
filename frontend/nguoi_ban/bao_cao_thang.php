<?php
require __DIR__ . '/../../backend/nguoi_ban/bao_cao_thang.php';
require __DIR__ . '/../layout/header.php';

$tenTT = [
    'cho_xac_nhan' => 'Chờ xác nhận', 'dang_dong_goi' => 'Đang đóng gói', 'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao', 'hoan_thanh' => 'Hoàn thành', 'da_huy' => 'Đã hủy', 'tra_hang' => 'Trả hàng'
];

function bc_badge($pct)
{
    if ($pct === null) return '<small style="color:#16a34a">mới (tháng trước chưa có)</small>';
    if ($pct > 0) return '<small style="color:#16a34a">▲ ' . $pct . '% so với tháng trước</small>';
    if ($pct < 0) return '<small style="color:#c2410c">▼ ' . abs($pct) . '% so với tháng trước</small>';
    return '<small style="color:#57534e">= tháng trước</small>';
}

$nhanThang = $dau->format('m/Y');
?>
<style>
.bc{max-width:1100px;margin:25px auto;padding:0 16px}
.bc .luoi{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin:18px 0}
.bc .the{background:#fff;border:1px solid #e2dacb;border-radius:12px;padding:16px}
.bc .the b{display:block;font-size:22px;margin:6px 0}
.bc .hop{background:#fff;border:1px solid #e2dacb;border-radius:12px;padding:18px;margin:16px 0}
.bc table{width:100%;border-collapse:collapse}
.bc th,.bc td{padding:8px;border-bottom:1px solid #eef2f7;text-align:left}
.bc .cot{display:flex;align-items:flex-end;gap:3px;height:140px;overflow-x:auto}
.bc .cot div{flex:1;min-width:8px;background:#0f766e;border-radius:3px 3px 0 0}
.bc .nhan{display:flex;gap:3px;font-size:10px;color:#57534e}
.bc .nhan span{flex:1;min-width:8px;text-align:center}
.bc .hai{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:700px){.bc .hai{grid-template-columns:1fr}}
</style>

<div class="bc">
    <h2>Báo cáo kinh doanh tháng <?= e($nhanThang) ?></h2>

    <form method="get">
        <label>Chọn tháng:
            <select name="thang" onchange="this.form.submit()">
                <?php foreach ($dsThang as $t): ?>
                    <option value="<?= e($t) ?>" <?= $t === $thang ? 'selected' : '' ?>>
                        <?= e(substr($t, 5, 2) . '/' . substr($t, 0, 4)) ?>
                        <?= $t === date('Y-m') ? '(tháng này, chưa kết thúc)' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </form>

    <?php if ($thang === date('Y-m')): ?>
        <p style="color:#b45309">Tháng này chưa kết thúc nên số liệu chưa đầy đủ.</p>
    <?php endif; ?>

    <div class="luoi">
        <div class="the">Đơn hoàn thành<b><?= (int)$tongHop['so_don'] ?></b><?= bc_badge($soSanh['so_don']) ?></div>
        <div class="the">Doanh thu hàng hóa<b><?= tien($tongHop['doanh_thu']) ?></b><?= bc_badge($soSanh['doanh_thu']) ?></div>
        <div class="the">Thực nhận (sau phí sàn & hoàn tiền)<b><?= tien($tongHop['thuc_nhan']) ?></b><?= bc_badge($soSanh['thuc_nhan']) ?></div>
        <div class="the">Số sản phẩm đã bán<b><?= (int)$tongHop['so_san_pham'] ?></b><?= bc_badge($soSanh['so_san_pham']) ?></div>
        <div class="the">Khách hàng mua<b><?= (int)$tongHop['khach'] ?></b><?= bc_badge($soSanh['khach']) ?></div>
        <div class="the">Giá trị TB / đơn<b><?= tien($tongHop['gia_tri_tb']) ?></b></div>
        <div class="the">Phí sàn<b><?= tien($tongHop['phi_san']) ?></b></div>
        <div class="the">Tiền hoàn trả khách<b><?= tien($tongHop['hoan_tien']) ?></b></div>
    </div>

    <p style="font-size:13px;color:#57534e">
        Doanh thu hàng hóa = tiền hàng − giảm giá shop chịu (không gồm phí vận chuyển), tính theo ngày đơn hoàn thành.
    </p>

    <div class="hop">
        <h3>Doanh thu theo ngày</h3>
        <?php if ((float)$tongHop['doanh_thu'] == 0.0): ?>
            <p>Chưa có đơn hoàn thành trong tháng này.</p>
        <?php else: ?>
            <div class="cot">
                <?php foreach ($theoNgay as $ng => $v): ?>
                    <div title="Ngày <?= $ng ?>: <?= e(tien($v['doanh_thu'])) ?> (<?= $v['so_don'] ?> đơn)"
                         style="height:<?= max(2, round($v['doanh_thu'] / $maxNgay * 100)) ?>%"></div>
                <?php endforeach; ?>
            </div>
            <div class="nhan">
                <?php foreach ($theoNgay as $ng => $v): ?><span><?= $ng ?></span><?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="hai">
        <div class="hop">
            <h3>Đơn đặt trong tháng (<?= (int)$tongDonDat ?>)</h3>
            <table>
                <?php foreach ($tenTT as $k => $nhan): ?>
                    <?php if (!empty($theoTrangThai[$k])): ?>
                        <tr><td><?= e($nhan) ?></td><td><?= (int)$theoTrangThai[$k] ?></td></tr>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($tongDonDat == 0): ?><tr><td>Không có đơn.</td></tr><?php endif; ?>
            </table>
            <p>Tỷ lệ hủy: <b><?= $tyLeHuy ?>%</b> · Tỷ lệ trả hàng: <b><?= $tyLeTra ?>%</b></p>
        </div>

        <div class="hop">
            <h3>Theo loại sản phẩm</h3>
            <table>
                <tr><th>Loại</th><th>Số lượng</th><th>Doanh số</th></tr>
                <?php foreach (['ban_in' => 'Sách in', 'dien_tu' => 'Tài liệu điện tử'] as $k => $nhan): ?>
                    <tr>
                        <td><?= $nhan ?></td>
                        <td><?= (int)($theoLoai[$k]['so_luong'] ?? 0) ?></td>
                        <td><?= tien($theoLoai[$k]['doanh_so'] ?? 0) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <p>Đánh giá mới: <b><?= (int)$danhGia['so_luong'] ?></b>
                <?php if ($danhGia['so_luong'] > 0): ?>
                    (TB <?= number_format((float)$danhGia['trung_binh'], 1) ?>/5 ★)
                <?php endif; ?>
                · Sản phẩm mới đăng: <b><?= $spMoi ?></b></p>
        </div>
    </div>

    <div class="hop">
        <h3>Top 5 sản phẩm bán chạy</h3>
        <?php if (!$banChay): ?>
            <p>Chưa có dữ liệu.</p>
        <?php else: ?>
            <table>
                <tr><th>Sản phẩm</th><th>Đã bán</th><th>Doanh số</th></tr>
                <?php foreach ($banChay as $r): ?>
                    <tr>
                        <td><?= e($r['ten']) ?></td>
                        <td><?= (int)$r['so_luong'] ?></td>
                        <td><?= tien($r['doanh_so']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <div class="hai">
        <div class="hop">
            <h3>Cần nhập thêm hàng (hiện tại)</h3>
            <?php if (!$canNhapHang): ?>
                <p>Không có sản phẩm nào sắp hết hàng.</p>
            <?php else: ?>
                <table>
                    <?php foreach ($canNhapHang as $r): ?>
                        <tr>
                            <td><a href="<?= e(BASE) ?>/nguoi_ban/sua_san_pham.php?id=<?= (int)$r['san_pham_id'] ?>"><?= e($r['ten']) ?></a>
                                (<?= $r['tinh_trang'] === 'moi' ? 'mới' : 'cũ' ?>)</td>
                            <td>Còn <b><?= (int)$r['ton_kho'] ?></b></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

        <div class="hop">
            <h3>Đang bán nhưng không có đơn trong tháng</h3>
            <?php if (!$banCham): ?>
                <p>Tất cả sản phẩm đều có đơn.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($banCham as $r): ?>
                        <li><a href="<?= e(BASE) ?>/nguoi_ban/sua_san_pham.php?id=<?= (int)$r['id'] ?>"><?= e($r['ten']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
