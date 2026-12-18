
<?php
// NOTE: Gọi file backend để nhận dữ liệu giỏ hàng và xử lý thêm, sửa, xóa, chọn sản phẩm.
// NOTE: Đây là điểm tích hợp backend, không có nghĩa Hồng phải tự viết nghiệp vụ backend.
require __DIR__ . '/../../backend/nguoi_mua/gio_hang.php';

// NOTE: Nạp header giao diện chung do Giao phụ trách.
require __DIR__ . '/../layout/header.php';

// NOTE: Lấy thông báo để hiển thị trên giao diện.
// NOTE: Hàm flash_get() là hàm dùng chung từ backend/core.
$thong_bao_loi = flash_get('error');
$thong_bao_ok = flash_get('success');
?>

<style>
/* NOTE: CSS frontend - giới hạn chiều rộng và căn giữa trang giỏ hàng. */
.gio-hang-page {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 16px;
}

.gio-hang-page h2 {
    margin-bottom: 22px;
    color: #243b53;
}

/* NOTE: CSS frontend - định dạng bảng giỏ hàng. */
.gio-hang-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    min-width: 850px;
}

.gio-hang-table th,
.gio-hang-table td {
    padding: 14px 10px;
    border-bottom: 1px solid #e5e7eb;
    text-align: left;
    vertical-align: middle;
}

.gio-hang-table th {
    background: #f3f6f9;
}

/* NOTE: CSS frontend - khu vực ảnh và thông tin sách. */
.sach-trong-gio {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 220px;
}

.sach-trong-gio img {
    width: 65px;
    height: 85px;
    object-fit: cover;
    border-radius: 6px;
}

/* NOTE: CSS frontend - ô nhập số lượng. */
.gio-hang-table input[type="number"] {
    width: 65px;
    padding: 7px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
}

/* NOTE: CSS frontend - kiểu dáng các nút thao tác. */
.btn-gio-hang {
    display: inline-block;
    border: 0;
    border-radius: 6px;
    padding: 8px 12px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
}

.btn-cap-nhat {
    background: #e8f0fe;
    color: #1d4ed8;
}

.btn-xoa {
    background: #fee2e2;
    color: #b91c1c;
}

.btn-thanh-toan {
    background: #0f766e;
    color: #fff;
    padding: 12px 22px;
}

/* NOTE: CSS frontend - khung tổng kết giỏ hàng. */
.tong-ket-gio {
    margin-top: 22px;
    margin-left: auto;
    max-width: 380px;
    padding: 20px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    background: #fff;
}

.tong-ket-gio .tong-tien {
    display: flex;
    justify-content: space-between;
    margin-bottom: 16px;
    font-size: 19px;
    font-weight: bold;
}

/* NOTE: CSS frontend - thông báo thành công, lỗi và cảnh báo sản phẩm. */
.thong-bao-gio {
    padding: 12px 15px;
    margin-bottom: 15px;
    border-radius: 6px;
}

.thong-bao-loi {
    color: #991b1b;
    background: #fee2e2;
}

.thong-bao-ok {
    color: #166534;
    background: #dcfce7;
}

.thong-bao-san-pham {
    color: #92400e;
    background: #fef3c7;
    padding: 7px;
    border-radius: 5px;
    font-size: 12px;
    margin-top: 6px;
}

/* NOTE: CSS frontend - giao diện khi giỏ hàng trống. */
.gio-hang-rong {
    padding: 45px 15px;
    text-align: center;
    background: #f8fafc;
    border-radius: 10px;
}

/* NOTE: CSS frontend - hiển thị giá khuyến mãi và giá cũ. */
.gia-cu {
    text-decoration: line-through;
    color: #94a3b8;
    font-size: 12px;
}

.gia-moi {
    color: #dc2626;
    font-weight: bold;
}

/* NOTE: CSS frontend - điều chỉnh giao diện trên điện thoại. */
@media (max-width: 700px) {
    .sach-trong-gio {
        min-width: 150px;
        gap: 7px;
    }

    .sach-trong-gio img {
        width: 45px;
        height: 62px;
    }
}
</style>

<!-- NOTE: FRONTEND - khu vực nội dung chính của trang giỏ hàng. -->
<div class="gio-hang-page">
    <h2>Giỏ hàng của tôi</h2>

    <!-- NOTE: FRONTEND - hiển thị thông báo lỗi từ backend trả về. -->
    <?php if ($thong_bao_loi): ?>
        <div class="thong-bao-gio thong-bao-loi">
            <?= e($thong_bao_loi) ?>
        </div>
    <?php endif; ?>

    <!-- NOTE: FRONTEND - hiển thị thông báo thành công từ backend trả về. -->
    <?php if ($thong_bao_ok): ?>
        <div class="thong-bao-gio thong-bao-ok">
            <?= e($thong_bao_ok) ?>
        </div>
    <?php endif; ?>

    <!-- NOTE: FRONTEND - kiểm tra dữ liệu để hiển thị trạng thái giỏ hàng trống. -->
    <?php if (empty($ds)): ?>

        <div class="gio-hang-rong">
            <h3>Giỏ hàng đang trống</h3>
            <p>Bạn chưa thêm sản phẩm nào vào giỏ hàng.</p>

                        <!-- NOTE: FRONTEND - chuyển người mua đến trang khám phá
                    để tiếp tục xem và chọn sản phẩm khi giỏ hàng trống. -->
                <a class="btn-gio-hang btn-thanh-toan"
                href="<?= BASE ?>/public/tim_kiem.php">
                    Tiếp tục mua sắm
                </a>
                </div>

    <?php else: ?>

        <!-- NOTE: FRONTEND - bảng hiển thị danh sách sản phẩm trong giỏ. -->
        <div style="overflow-x:auto;">
            <table class="gio-hang-table">
                <thead>
                    <tr>
                        <th>Chọn</th>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                <!-- NOTE: FRONTEND - lặp qua danh sách sản phẩm do backend cung cấp. -->
                <?php foreach ($ds as $sp): ?>
                    <tr>
                        <td>
                            <!-- NOTE: FRONTEND - form gửi yêu cầu chọn/bỏ chọn sản phẩm.
                                 NOTE: Backend Hưng xử lý cập nhật trạng thái duoc_chon. -->
                            <form method="post">
                                <?= csrf() ?>

                                <input type="hidden"
                                       name="gio_hang_id"
                                       value="<?= (int) $sp['id'] ?>">

                                <button
                                    class="btn-gio-hang btn-cap-nhat"
                                    type="submit"
                                    name="doi_chon"
                                    value="1"
                                    aria-label="Chọn hoặc bỏ chọn sản phẩm"
                                >
                                    <?= (int) $sp['duoc_chon'] === 1 ? '✓' : '○' ?>
                                </button>
                            </form>
                        </td>

                        <td>
                            <!-- NOTE: FRONTEND - hiển thị ảnh và thông tin sách. -->
                            <div class="sach-trong-gio">
                                <img
                                    src="<?= e(anh_bia_url(
                                        $sp['anh'] ?? '',
                                        $sp['ten'],
                                        $sp['san_pham_id']
                                    )) ?>"
                                    alt="<?= e($sp['ten']) ?>"
                                >

                                <div>
                                    <strong><?= e($sp['ten']) ?></strong>

                                    <?php if (!empty($sp['tac_gia'])): ?>
                                        <div style="color:#64748b;font-size:13px;">
                                            Tác giả: <?= e($sp['tac_gia']) ?>
                                        </div>
                                    <?php endif; ?>

                                    <div style="color:#64748b;font-size:13px;">
                                        <?= $sp['dinh_dang'] === 'dien_tu'
                                            ? 'Sách điện tử'
                                            : 'Sách in' ?>
                                        ·
                                        <?= $sp['tinh_trang'] === 'cu'
                                            ? 'Sách cũ'
                                            : 'Sách mới' ?>
                                    </div>

                                    <!-- NOTE: FRONTEND - cảnh báo nếu backend đánh dấu sản phẩm không thể mua. -->
                                    <?php if (!empty($sp['khong_the_mua'])): ?>
                                        <div class="thong-bao-san-pham">
                                            Sản phẩm hiện không đủ điều kiện mua.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>

                        <td>
                            <!-- NOTE: FRONTEND - hiển thị giá hiện tại và giá khuyến mãi. -->
                            <?php if (
                                $sp['gia_khuyen_mai'] !== null
                                && $sp['gia_ap_dung'] < (float) $sp['gia']
                            ): ?>
                                <div class="gia-moi">
                                    <?= tien($sp['gia_ap_dung']) ?>
                                </div>

                                <div class="gia-cu">
                                    <?= tien($sp['gia']) ?>
                                </div>
                            <?php else: ?>
                                <?= tien($sp['gia_ap_dung']) ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <!-- NOTE: FRONTEND - form nhập và gửi số lượng mới.
                                 NOTE: Backend Hưng xử lý kiểm tra tồn kho và cập nhật số lượng. -->
                            <form method="post"
                                  style="display:flex;gap:5px;align-items:center;flex-wrap:wrap;">
                                <?= csrf() ?>

                                <input type="hidden"
                                       name="gio_hang_id"
                                       value="<?= (int) $sp['id'] ?>">

                                <input
                                    type="number"
                                    name="so_luong"
                                    min="1"
                                    <?php if ($sp['ton_kho'] !== null): ?>
                                        max="<?= (int) $sp['ton_kho'] ?>"
                                    <?php endif; ?>
                                    value="<?= (int) $sp['so_luong'] ?>"
                                    required
                                >

                                <button
                                    class="btn-gio-hang btn-cap-nhat"
                                    type="submit"
                                    name="cap_nhat"
                                    value="1"
                                >
                                    Lưu
                                </button>
                            </form>

                            <!-- NOTE: FRONTEND - hiển thị thông tin tồn kho do backend cung cấp. -->
                            <?php if ($sp['ton_kho'] !== null): ?>
                                <small style="color:#64748b;">
                                    Còn <?= (int) $sp['ton_kho'] ?> sản phẩm
                                </small>
                            <?php else: ?>
                                <small style="color:#64748b;">
                                    Sản phẩm điện tử
                                </small>
                            <?php endif; ?>
                        </td>

                        <td>
                            <!-- NOTE: FRONTEND - hiển thị thành tiền do backend tính toán. -->
                            <strong><?= tien($sp['thanh_tien']) ?></strong>
                        </td>

                        <td>
                            <!-- NOTE: FRONTEND - form gửi yêu cầu xóa sản phẩm.
                                 NOTE: Backend Hưng xử lý xóa sản phẩm khỏi giỏ hàng. -->
                            <form method="post"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?');">
                                <?= csrf() ?>

                                <button
                                    class="btn-gio-hang btn-xoa"
                                    type="submit"
                                    name="xoa"
                                    value="<?= (int) $sp['id'] ?>"
                                >
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- NOTE: FRONTEND - khu vực tổng kết và chuyển sang thanh toán. -->
        <div class="tong-ket-gio">
            <div class="tong-tien">
                <span>Tổng tiền:</span>

                <!-- NOTE: Hiển thị tổng tiền do backend cung cấp. -->
                <span style="color:#dc2626;">
                    <?= tien($tong_tien) ?>
                </span>
            </div>

            <p style="color:#64748b;font-size:14px;">
                Đã chọn <?= (int) $tong_so_luong ?> sản phẩm để thanh toán.
            </p>

            <!-- NOTE: FRONTEND - kiểm tra dữ liệu để quyết định trạng thái nút thanh toán.
                 NOTE: Đây chỉ là kiểm tra hiển thị; backend phải kiểm tra lại khi đặt hàng. -->
            <?php
            $coSanPhamLoi = false;

            foreach ($ds as $sp) {
                if (
                    (int) $sp['duoc_chon'] === 1
                    && !empty($sp['khong_the_mua'])
                ) {
                    $coSanPhamLoi = true;
                    break;
                }
            }
            ?>

            <!-- NOTE: FRONTEND - chỉ hiển thị liên kết thanh toán khi có sản phẩm hợp lệ. -->
            <?php if ($tong_so_luong > 0 && !$coSanPhamLoi): ?>
                <a
                    class="btn-gio-hang btn-thanh-toan"
                    href="<?= BASE ?>/nguoi_mua/thanh_toan.php"
                    style="display:block;text-align:center;"
                >
                    Tiến hành thanh toán
                </a>
            <?php else: ?>
                <button
                    class="btn-gio-hang"
                    disabled
                    style="width:100%;background:#cbd5e1;color:#475569;"
                >
                    Hãy chọn sản phẩm hợp lệ để mua
                </button>
            <?php endif; ?>
        </div>

    <?php endif; ?>
</div>

<!-- NOTE: FRONTEND - nạp footer giao diện chung do Giao phụ trách. -->
<?php require __DIR__ . '/../layout/footer.php'; ?>
