(function() {
    'use strict';

    if (!Array.isArray(window.mcGallery) || window.mcGallery.length === 0) return;

    const gallery = window.mcGallery;
    let current = 0;

    const mainImg = document.getElementById('galleryMain');
    const counterEl = document.getElementById('galleryCounter');
    const thumbs = document.querySelectorAll('.gallery-thumb');
    const prevBtn = document.querySelector('.gallery-nav.prev');
    const nextBtn = document.querySelector('.gallery-nav.next');
    const expandBtn = document.getElementById('galleryExpand');

    const lightbox = document.getElementById('mcLightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxClose = document.getElementById('lightboxClose');
    const lightboxPrev = document.getElementById('lightboxPrev');
    const lightboxNext = document.getElementById('lightboxNext');
    const lightboxCaption = document.getElementById('lightboxCaption');

    function showImage(index) {
        if (index < 0) index = gallery.length - 1;
        if (index >= gallery.length) index = 0;
        current = index;

        if (mainImg) {
            mainImg.src = gallery[current];
            mainImg.removeAttribute('srcset');
            mainImg.removeAttribute('sizes');
        }
        if (counterEl) {
            counterEl.textContent = `${current + 1} / ${gallery.length}`;
        }
        if (lightbox && lightbox.classList.contains('open') && lightboxImg) {
            lightboxImg.src = gallery[current];
            if (lightboxCaption) {
                lightboxCaption.textContent = `${current + 1} / ${gallery.length}`;
            }
        }
        thumbs.forEach((t, i) => t.classList.toggle('active', i === current));
    }

    function openLightbox() {
        if (!lightbox || !lightboxImg) return;
        lightboxImg.src = gallery[current];
        if (lightboxCaption) {
            lightboxCaption.textContent = `${current + 1} / ${gallery.length}`;
        }
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
        if (lightboxClose) lightboxClose.focus();
    }

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
        if (expandBtn) expandBtn.focus();
    }

    thumbs.forEach((thumb, i) => {
        thumb.addEventListener('click', () => showImage(i));
    });

    if (prevBtn) prevBtn.addEventListener('click', () => showImage(current - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => showImage(current + 1));
    if (expandBtn) expandBtn.addEventListener('click', openLightbox);
    if (mainImg) mainImg.addEventListener('click', openLightbox);
    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    if (lightboxPrev) lightboxPrev.addEventListener('click', () => showImage(current - 1));
    if (lightboxNext) lightboxNext.addEventListener('click', () => showImage(current + 1));

    if (lightbox) {
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
    }

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox && lightbox.classList.contains('open')) {
            closeLightbox();
            return;
        }
        if (e.key === 'ArrowLeft') showImage(current - 1);
        if (e.key === 'ArrowRight') showImage(current + 1);
    });

    // Touch swipe on main gallery & lightbox
    [document.querySelector('.gallery-main'), lightbox].forEach(el => {
        if (!el) return;
        let touchStartX = 0;
        el.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
        }, { passive: true });
        el.addEventListener('touchend', (e) => {
            const diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 45) {
                showImage(diff > 0 ? current + 1 : current - 1);
            }
        }, { passive: true });
    });
})();
