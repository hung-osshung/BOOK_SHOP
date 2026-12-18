(() => {
  'use strict';

  const findTrack = (button) => button.closest('.section-head')?.parentElement?.querySelector('.product-rail .luoi, .product-rail');

  document.querySelectorAll('.rail-controls [data-rail-dir]').forEach((button) => {
    button.addEventListener('click', () => {
      const track = findTrack(button);
      if (!track) return;
      const direction = Number(button.dataset.railDir) || 1;
      track.scrollBy({ left: direction * Math.max(280, track.clientWidth * 0.78), behavior: 'smooth' });
    });
  });

  // Cho phép kéo ngang danh sách bằng chuột như một carousel tự nhiên.
  document.querySelectorAll('.product-rail .luoi').forEach((track) => {
    let isDown = false;
    let startX = 0;
    let startScroll = 0;
    let moved = false;

    track.addEventListener('pointerdown', (event) => {
      if (event.pointerType === 'touch' || event.button !== 0) return;
      isDown = true;
      moved = false;
      startX = event.clientX;
      startScroll = track.scrollLeft;
      track.classList.add('is-dragging');
    });

    window.addEventListener('pointermove', (event) => {
      if (!isDown) return;
      const delta = event.clientX - startX;
      if (Math.abs(delta) > 4) moved = true;
      track.scrollLeft = startScroll - delta;
    });

    const stopDrag = () => {
      isDown = false;
      track.classList.remove('is-dragging');
      // Click event (nếu có) chạy trước callback này; tránh chặn nhầm lần bấm kế tiếp.
      window.setTimeout(() => { moved = false; }, 0);
    };
    window.addEventListener('pointerup', stopDrag);
    window.addEventListener('pointercancel', stopDrag);

    track.addEventListener('click', (event) => {
      if (moved) {
        event.preventDefault();
        event.stopPropagation();
        moved = false;
      }
    }, true);

    // Lăn chuột dọc sẽ chuyển thành cuộn ngang khi rê trên dải sách.
    track.addEventListener('wheel', (event) => {
      if (Math.abs(event.deltaY) > Math.abs(event.deltaX)) {
        event.preventDefault();
        track.scrollLeft += event.deltaY;
      }
    }, { passive: false });
  });

  // Làm nổi ảnh thumbnail đang chọn trong trang chi tiết sách.
  const mainImage = document.getElementById('main-img');
  document.querySelectorAll('.thumb-list .thumb').forEach((thumb) => {
    thumb.addEventListener('click', () => {
      if (!mainImage) return;
      mainImage.src = thumb.src;
      document.querySelectorAll('.thumb-list .thumb').forEach((item) => item.classList.remove('active'));
      thumb.classList.add('active');
    });
  });
})();
