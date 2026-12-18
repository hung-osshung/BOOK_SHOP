
<?php
require __DIR__ . '/../../backend/nguoi_ban/tai_chinh.php';

$pageTitle = 'Ví và đối soát tài chính — BOOK SHOP';

require __DIR__ . '/../layout/header.php';

$baseLoc = [
    'tu_ngay' => $tuNgay,
    'den_ngay' => $denNgay,
    'loai' => $loaiLoc
];

$linkXuat = BASE . '/nguoi_ban/tai_chinh.php?' .
    http_build_query($baseLoc + ['xuat' => 'csv']);

$soDuCho = (float)$vi['so_du_cho'];
$soDuKhaDung = (float)$vi['so_du_kha_dung'];
?>

<style>
.finance-page {
    max-width: 1200px;
    margin: 28px auto 60px;
    padding: 0 18px;
    color: #243044;
}

.finance-heading {
    margin-bottom: 22px;
}

.finance-heading h1 {
    margin: 0 0 8px;
    font-size: 26px;
}

.finance-heading p {
    margin: 0;
    color: #718096;
    font-size: 14px;
}

.finance-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.finance-card {
    background: #fff;
    border: 1px solid #e5eaf1;
    border-radius: 12px;
    padding: 20px;
    min-width: 0;
}

.finance-card-label {
    color: #718096;
    font-size: 13px;
    margin-bottom: 12px;
}

.finance-card-value {
    font-size: 22px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.finance-card-note {
    color: #8a94a6;
    font-size: 12px;
    margin-top: 9px;
}

.finance-section {
    background: #fff;
    border: 1px solid #e5eaf1;
    border-radius: 12px;
    padding: 22px;
    margin-bottom: 22px;
}

.finance-section h2 {
    margin: 0 0 18px;
    font-size: 18px;
}

.finance-filter {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 12px;
    margin-bottom: 20px;
}

.finance-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.finance-field label {
    font-size: 13px;
    color: #536176;
}

.finance-field input,
.finance-field select {
    min-width: 160px;
    height: 40px;
    padding: 0 10px;
    border: 1px solid #d9e0ea;
    border-radius: 7px;
    background: #fff;
}

.finance-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 40px;
    padding: 0 15px;
    border: 0;
    border-radius: 7px;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
}

.finance-btn-primary {
    background: #2457c5;
    color: #fff;
}

.finance-btn-light {
    background: #edf1f7;
    color: #344054;
}

.finance-table-wrap {
    overflow-x: auto;
}

.finance-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
}

.finance-table th,
.finance-table td {
    padding: 13px 12px;
    text-align: left;
    border-bottom: 1px solid #edf0f4;
    font-size: 13px;
}

.finance-table th {
    background: #f7f9fc;
    color: #596579;
    font-weight: 600;
}

.finance-table td {
    color: #344054;
}

.finance-amount {
    font-weight: 700;
    white-space: nowrap;
}

.finance-positive {
    color: #16834a;
}

.finance-negative {
    color: #d04444;
}

.finance-type {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    background: #eef2f8;
    font-size: 12px;
    white-space: nowrap;
}

.finance-empty {
    text-align: center !important;
    color: #8993a3 !important;
    padding: 35px !important;
}

.finance-note {
    padding: 13px 15px;
    border-radius: 8px;
    background: #f5f7fb;
    color: #596579;
    font-size: 13px;
    line-height: 1.6;
    margin-top: 16px;
}

@media (max-width: 900px) {
    .finance-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 520px) {
    .finance-grid {
        grid-template-columns: 1fr;
    }

    .finance-section {
        padding: 15px;
    }
}
</style>

<main class="finance-page">

    <div class="finance-heading">
        <h1>Ví và đối soát tài chính</h1>
        <p>
            Theo dõi số dư shop, phí sàn và lịch sử giao dịch.
        </p>
    </div>

    <section class="finance-grid">

        <div class="finance-card">
            <div class="finance-card-label">
                Số dư chờ đối soát
            </div>

            <div class="finance-card-value">
                <?= tien($soDuCho) ?>
            </div>

            <div class="finance-card-note">
                Theo dữ liệu hiện tại của ví shop
            </div>
        </div>

        <div class="finance-card">
            <div class="finance-card-label">
                Số dư khả dụng
            </div>

            <div class="finance-card-value">
                <?= tien($soDuKhaDung) ?>
            </div>

            <div class="finance-card-note">
                Theo dữ liệu hiện tại của ví shop
            </div>
        </div>

        <div class="finance-card">
            <div class="finance-card-label">
                Tổng tiền đơn hàng ghi nhận
            </div>

            <div class="finance-card-value finance-positive">
                <?= tien((float)$tongHop['tong_tien_don']) ?>
            </div>

            <div class="finance-card-note">
                Tổng các giao dịch loại tiền đơn hàng
            </div>
        </div>

        <div class="finance-card">
            <div class="finance-card-label">
                Tổng phí sàn ghi nhận
            </div>

            <div class="finance-card-value finance-negative">
                <?= tien((float)$tongHop['tong_phi_san']) ?>
            </div>

            <div class="finance-card-note">
                Tổng các giao dịch loại phí sàn
            </div>
        </div>

    </section>

    <section class="finance-grid">

        <div class="finance-card">
            <div class="finance-card-label">
                Tổng tiền hoàn ghi nhận
            </div>

            <div class="finance-card-value">
                <?= tien((float)$tongHop['tong_hoan_tien']) ?>
            </div>

            <div class="finance-card-note">
                Tổng các giao dịch loại hoàn tiền
            </div>
        </div>

        <div class="finance-card">
            <div class="finance-card-label">
                Tổng số giao dịch
            </div>

            <div class="finance-card-value">
                <?= number_format((int)$tongHop['tong_giao_dich']) ?>
            </div>

            <div class="finance-card-note">
                Toàn bộ giao dịch của shop
            </div>
        </div>

    </section>

    <section class="finance-section">

        <h2>Lịch sử giao dịch</h2>

        <form method="get"
              action="<?= BASE ?>/nguoi_ban/tai_chinh.php"
              class="finance-filter">

            <div class="finance-field">
                <label for="tu_ngay">Từ ngày</label>
                <input
                    type="date"
                    id="tu_ngay"
                    name="tu_ngay"
                    value="<?= e($tuNgay) ?>"
                >
            </div>

            <div class="finance-field">
                <label for="den_ngay">Đến ngày</label>
                <input
                    type="date"
                    id="den_ngay"
                    name="den_ngay"
                    value="<?= e($denNgay) ?>"
                >
            </div>

            <div class="finance-field">
                <label for="loai">Loại giao dịch</label>

                <select id="loai" name="loai">
                    <option value="">Tất cả giao dịch</option>

                    <?php foreach ($nhanLoaiGiaoDich as $key => $label): ?>
                        <option
                            value="<?= e($key) ?>"
                            <?= $loaiLoc === $key ? 'selected' : '' ?>
                        >
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="finance-btn finance-btn-primary"
                    type="submit">
                Lọc giao dịch
            </button>

            <a class="finance-btn finance-btn-light"
               href="<?= BASE ?>/nguoi_ban/tai_chinh.php">
                Xóa lọc
            </a>

            <a class="finance-btn finance-btn-light"
               href="<?= e($linkXuat) ?>">
                Xuất Excel (CSV)
            </a>

        </form>

        <div class="finance-table-wrap">
            <table class="finance-table">

                <thead>
                    <tr>
                        <th>Mã giao dịch</th>
                        <th>Mã đơn hàng</th>
                        <th>Loại giao dịch</th>
                        <th>Số tiền</th>
                        <th>Thời gian</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!$dsGiaoDich): ?>

                        <tr>
                            <td colspan="5" class="finance-empty">
                                Chưa có giao dịch phù hợp.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($dsGiaoDich as $gd): ?>

                            <?php
                            $soTien = (float)$gd['so_tien'];
                            $laTienVao = $soTien >= 0;
                            ?>

                            <tr>
                                <td>#<?= (int)$gd['id'] ?></td>

                                <td>
                                    <?= $gd['ma_don_hang']
                                        ? '#' . (int)$gd['ma_don_hang']
                                        : '—' ?>
                                </td>

                                <td>
                                    <span class="finance-type">
                                        <?= e(
                                            $nhanLoaiGiaoDich[$gd['loai']]
                                            ?? 'Khác'
                                        ) ?>
                                    </span>
                                </td>

                                <td class="finance-amount
                                    <?= $laTienVao
                                        ? 'finance-positive'
                                        : 'finance-negative' ?>">
                                    <?= $laTienVao ? '+' : '' ?>
                                    <?= tien($soTien) ?>
                                </td>

                                <td>
                                    <?= e(date(
                                        'd/m/Y H:i',
                                        strtotime($gd['ngay_tao'])
                                    )) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

        <div class="finance-note">
            Hệ thống hiển thị tối đa 200 giao dịch mới nhất theo bộ lọc.
            File CSV được mã hóa UTF-8 để mở bằng Microsoft Excel.
            Số dư và lịch sử giao dịch được đọc từ dữ liệu hiện có,
            trang này không tự điều chỉnh số dư ví.
        </div>

    </section>

</main>

<?php require __DIR__ . '/../layout/footer.php'; ?>
