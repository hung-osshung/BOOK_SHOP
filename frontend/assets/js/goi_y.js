// Gợi ý tìm kiếm: gọi backend/public/goi_y.php?q=...
(function () {
    'use strict';

    const API = (window.ROOT || '') + '/backend/public/goi_y.php';
    const LABEL = { san_pham: 'Sách', tac_gia: 'Tác giả', mon_hoc: 'Mã môn' };

    const style = document.createElement('style');
    style.textContent =
        '.goi-y{position:absolute;z-index:9999;background:#fffdf9;color:#1c1917;border:1px solid #cfc4b0;border-radius:10px;box-shadow:0 12px 28px rgba(28,25,23,.14);max-height:360px;overflow-y:auto;padding:4px}' +
        '.goi-y div{display:flex;justify-content:space-between;gap:12px;padding:10px 12px;border-radius:7px;cursor:pointer;font-size:.9rem}' +
        '.goi-y div:hover,.goi-y div.active{background:#e3f1ee;color:#115e59}' +
        '.goi-y small{color:#8c8277;white-space:nowrap;font-style:italic}';
    document.head.appendChild(style);

    document.querySelectorAll('input[name="tu"]').forEach(function (input) {
        const box = document.createElement('div');
        box.className = 'goi-y';
        box.hidden = true;
        document.body.appendChild(box);

        let timer, controller, active = -1;

        function hide() {
            clearTimeout(timer);
            if (controller) controller.abort();
            box.hidden = true;
            active = -1;
        }

        function choose(text) {
            input.value = text;
            hide();
            if (input.form) input.form.submit();
        }

        function render(list) {
            box.textContent = '';
            active = -1;
            list.forEach(function (item) {
                const row = document.createElement('div');
                const name = document.createElement('span');
                const type = document.createElement('small');
                name.textContent = item.text;
                type.textContent = LABEL[item.type] || '';
                row.append(name, type);
                row.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    choose(item.text);
                });
                box.appendChild(row);
            });

            const r = input.getBoundingClientRect();
            box.style.left = (r.left + window.scrollX) + 'px';
            box.style.top = (r.bottom + window.scrollY + 6) + 'px';
            box.style.width = r.width + 'px';
            box.hidden = list.length === 0;
        }

        input.addEventListener('input', function () {
            hide();
            const q = input.value.trim();
            if (!q) return;
            timer = setTimeout(function () {
                controller = new AbortController();
                fetch(API + '?q=' + encodeURIComponent(q), { signal: controller.signal })
                    .then(function (res) {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(render)
                    .catch(function (err) {
                        if (err.name !== 'AbortError') console.error('Gợi ý tìm kiếm:', err);
                    });
            }, 250);
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') return hide();
            const rows = box.children;
            if (box.hidden || !rows.length) return;
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (e.key === 'ArrowDown') active = (active + 1) % rows.length;
                else active = active <= 0 ? rows.length - 1 : active - 1;
                Array.from(rows).forEach(function (row, i) { row.classList.toggle('active', i === active); });
                rows[active].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter' && active >= 0) {
                e.preventDefault();
                choose(rows[active].firstChild.textContent);
            }
        });

        input.addEventListener('blur', hide);
        window.addEventListener('resize', hide);
    });
})();
