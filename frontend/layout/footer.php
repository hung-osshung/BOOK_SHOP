<?php if (!empty($is_admin)): ?>

        </main>

        <footer class="bs-admin-footer">
            <strong>BOOK SHOP</strong>
            &mdash; H&#7879; th&#7889;ng qu&#7843;n tr&#7883;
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
    &mdash; S&#224;n th&#432;&#417;ng m&#7841;i &#273;i&#7879;n t&#7917;
    s&#225;ch, gi&#225;o tr&#236;nh &amp; t&#224;i li&#7879;u d&#224;nh cho sinh vi&#234;n
    <br>
    <span style="opacity:.7;font-size:.85rem;display:inline-block;margin-top:6px">
        &copy; <?= date('Y') ?> BOOK SHOP. All rights reserved.
    </span>
</footer>

<?php endif; ?>

</body>
</html>
