<?php
/**
 * FOOTER DÙNG CHUNG
 * - Nếu $is_admin truthy  → footer admin (layout có 2 wrapper div)
 * - Ngược lại             → footer user (trang thường)
 *
 * Yêu cầu: biến $is_admin phải được set TRƯỚC khi include file này
 * (thường set trong controller admin hoặc layout admin).
 */
?>

<?php if (!empty($is_admin)): ?>

        </main>

        <footer class="bs-admin-footer">
            <strong>BOOK SHOP</strong>
            &mdash; Hệ thống quản trị
            <span style="float:right">
                &copy; <?= date('Y') ?> BOOK SHOP
            </span>
        </footer>

    </div>
</div>

<?php else: ?>

</main>

<footer>
    <strong>BOOK SHOP</strong>
    &mdash; Sàn thương mại điện tử sách, giáo trình &amp; tài liệu dành cho sinh viên
    <br>
    <span style="opacity:.7;font-size:.85rem;display:inline-block;margin-top:6px">
        &copy; <?= date('Y') ?> BOOK SHOP. All rights reserved.
    </span>
</footer>

<?php endif; ?>

</body>
</html>