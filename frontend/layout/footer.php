<?php
/**
 * FOOTER DÙNG CHUNG
 * - Nếu $is_admin truthy  → footer admin (layout có 2 wrapper div)
 * - Ngược lại             → footer user (hiệu sách cổ điển 3 cột)
 */
?>

<?php if (!empty($is_admin)): ?>

        </main>

        <footer class="bs-admin-footer">
            <strong>BOOK SHOP</strong>
            &mdash; Hệ thống quản trị hiệu sách
            <span style="float:right">
                &copy; <?= date('Y') ?> BOOK SHOP
            </span>
        </footer>

    </div>
</div>

<?php else: ?>

</main>

<footer class="site-footer">
    <div class="footer-grid">
        <div class="footer-brand">
            <div class="footer-brand-title">BOOK SHOP</div>
            <p>Không gian sách, giáo trình và tài liệu chọn lọc dành cho sinh viên. Gìn giữ nét ấm áp của hiệu sách cổ điển, kết hợp tiện ích tìm kiếm và đọc sách điện tử hiện đại.</p>
        </div>

        <div class="footer-col">
            <h4>Khám phá kệ sách</h4>
            <a href="<?= BASE ?>/public/tim_kiem.php">Tất cả đầu sách</a>
            <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=moi_nhat">Sách mới lên kệ</a>
            <a href="<?= BASE ?>/public/tim_kiem.php?sap_xep=ban_chay">Tác phẩm bán chạy</a>
            <a href="<?= BASE ?>/public/tim_kiem.php?dinh_dang=dien_tu">Tài liệu điện tử</a>
            <a href="<?= BASE ?>/public/tim_kiem.php?tinh_trang=cu">Sách cũ tiết kiệm</a>
        </div>

        <div class="footer-col">
            <h4>Độc giả &amp; Người bán</h4>
            <a href="<?= BASE ?>/nguoi_mua/don_hang.php">Theo dõi đơn hàng</a>
            <a href="<?= BASE ?>/nguoi_mua/thu_vien.php">Thư viện sách điện tử</a>
            <a href="<?= BASE ?>/nguoi_mua/dang_ky_shop.php">Mở Shop bán sách</a>
            <a href="<?= BASE ?>/tai_khoan/ho_tro.php">Trung tâm hỗ trợ</a>
        </div>
    </div>

    <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> <strong>BOOK SHOP</strong>. Sàn sách, giáo trình &amp; tài liệu cho sinh viên.</span>
        <span>Đọc sách mỗi ngày &middot; Kết nối tri thức</span>
    </div>
</footer>

<?php endif; ?>

</body>
</html>