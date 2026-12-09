(function() {
    'use strict';

    if (!window.mcGallery) return;

    const gallery = window.mcGallery;
    let current = 0;

    const mainImg = document.getElementById('galleryMain');
    const thumbs = document.querySelectorAll('.gallery-thumb');
    const prevBtn = document.querySelector('.gallery-nav.prev');
    const nextBtn = document.querySelector('.gallery-nav.next');

    function showImage(index) {
        if (index < 0) index = gallery.length - 1;
        if (index >= gallery.length) index = 0;
        current = index;
        
        if (mainImg) mainImg.src = gallery[current];
        thumbs.forEach((t, i) => t.classList.toggle('active', i === current));
    }

    thumbs.forEach((thumb, i) => {
        thumb.addEventListener('click', () => showImage(i));
    });

    if (prevBtn) prevBtn.addEventListener('click', () => showImage(current - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => showImage(current + 1));

    // Keyboard nav
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') showImage(current - 1);
        if (e.key === 'ArrowRight') showImage(current + 1);
    });

    // Touch swipe
    let touchStartX = 0;
    const main = document.querySelector('.gallery-main');
    if (main) {
        main.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
        });
        main.addEventListener('touchend', (e) => {
            const diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                showImage(diff > 0 ? current + 1 : current - 1);
            }
        });
    }
})();