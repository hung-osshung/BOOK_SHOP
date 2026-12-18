// Horizontal bookshelf carousel: prev/next arrows, mouse drag, and wheel scroll
(function () {
    'use strict';

    function initShelf(wrap) {
        const track = wrap.querySelector('.shelf-track') || wrap.querySelector('.luoi');
        if (!track) return;

        track.classList.add('shelf-track');

        const prevBtn = wrap.querySelector('.shelf-arrow-prev');
        const nextBtn = wrap.querySelector('.shelf-arrow-next');

        function updateArrows() {
            if (!prevBtn || !nextBtn) return;
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth - 2);
            const hasOverflow = maxScroll > 6;
            prevBtn.style.display = hasOverflow ? '' : 'none';
            nextBtn.style.display = hasOverflow ? '' : 'none';
            prevBtn.disabled = track.scrollLeft <= 2;
            nextBtn.disabled = track.scrollLeft >= maxScroll;
        }

        function scrollByAmount(dir) {
            const step = Math.max(220, Math.round(track.clientWidth * 0.78));
            track.scrollBy({ left: dir * step, behavior: 'smooth' });
        }

        if (prevBtn) prevBtn.addEventListener('click', () => scrollByAmount(-1));
        if (nextBtn) nextBtn.addEventListener('click', () => scrollByAmount(1));

        // Mouse wheel horizontal scroll inside shelf when overflowing
        track.addEventListener('wheel', function (e) {
            const maxScroll = track.scrollWidth - track.clientWidth;
            if (maxScroll <= 4) return;

            const delta = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
            if (delta === 0) return;

            const atStart = track.scrollLeft <= 0 && delta < 0;
            const atEnd = track.scrollLeft >= maxScroll - 1 && delta > 0;
            if (!atStart && !atEnd) {
                e.preventDefault();
                track.scrollLeft += delta;
            }
        }, { passive: false });

        // Click & drag with mouse
        let isDown = false;
        let startX = 0;
        let scrollStart = 0;
        let dragged = false;

        track.addEventListener('mousedown', function (e) {
            if (e.button !== 0) return;
            isDown = true;
            dragged = false;
            startX = e.pageX - track.offsetLeft;
            scrollStart = track.scrollLeft;
            track.classList.add('is-dragging');
        });

        window.addEventListener('mousemove', function (e) {
            if (!isDown) return;
            const x = e.pageX - track.offsetLeft;
            const walk = x - startX;
            if (Math.abs(walk) > 6) {
                dragged = true;
                e.preventDefault();
                track.scrollLeft = scrollStart - walk * 1.15;
            }
        });

        window.addEventListener('mouseup', function () {
            if (!isDown) return;
            isDown = false;
            track.classList.remove('is-dragging');
        });

        // Prevent accidental link click right after dragging
        track.addEventListener('click', function (e) {
            if (dragged) {
                e.preventDefault();
                e.stopPropagation();
                dragged = false;
            }
        }, true);

        track.addEventListener('scroll', updateArrows, { passive: true });
        window.addEventListener('resize', updateArrows);
        setTimeout(updateArrows, 60);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.shelf-wrap').forEach(initShelf);
    });
})();
