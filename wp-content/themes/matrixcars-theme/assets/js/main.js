(function() {
    'use strict';

    // Accessible mobile navigation drawer
    const mobileToggle = document.getElementById('mobileToggle');
    const mainNav = document.getElementById('mainNav');
    if (mobileToggle && mainNav) {
        const closeNav = () => {
            mainNav.classList.remove('open');
            mobileToggle.setAttribute('aria-expanded', 'false');
        };

        mobileToggle.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('open');
            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeNav);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mainNav.classList.contains('open')) {
                closeNav();
                mobileToggle.focus();
            }
        });

        document.addEventListener('click', (e) => {
            if (mainNav.classList.contains('open') && !mainNav.contains(e.target) && !mobileToggle.contains(e.target)) {
                closeNav();
            }
        });
    }

    // Language switcher (FR / AR)
    document.querySelectorAll('.lang-switcher button').forEach(btn => {
        btn.addEventListener('click', function() {
            const lang = this.dataset.lang;
            if (!lang || lang === mcData.lang) return;

            document.cookie = `mc_lang=${lang};path=/;max-age=${365 * 24 * 60 * 60};SameSite=Lax`;

            fetch(mcData.ajaxUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=mc_set_lang&lang=${encodeURIComponent(lang)}`
            })
            .catch(() => {})
            .finally(() => location.reload());
        });
    });

    // Contact form submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const alertBox = document.getElementById('contactAlert');
            const btn = this.querySelector('button[type="submit"]');
            const text = document.getElementById('contactSubmitText');
            const loader = document.getElementById('contactSubmitLoader');
            const fallbackErr = (mcData.strings && mcData.strings.error) || 'Erreur de connexion.';

            if (text) text.style.display = 'none';
            if (loader) loader.style.display = 'inline-block';
            if (btn) btn.disabled = true;
            if (alertBox) alertBox.innerHTML = '';

            const formData = new FormData(this);
            formData.append('action', 'mc_contact_form');

            fetch(mcData.ajaxUrl, {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data && data.success) {
                    alertBox.innerHTML = `<div class="alert alert-success" role="status">${data.data.message}</div>`;
                    this.reset();
                } else {
                    const msg = (data && data.data && data.data.message) ? data.data.message : fallbackErr;
                    alertBox.innerHTML = `<div class="alert alert-error" role="alert">${msg}</div>`;
                }
            })
            .catch(() => {
                alertBox.innerHTML = `<div class="alert alert-error" role="alert">${fallbackErr}</div>`;
            })
            .finally(() => {
                if (text) text.style.display = 'inline';
                if (loader) loader.style.display = 'none';
                if (btn) btn.disabled = false;
            });
        });
    }

    // Smooth scroll for local anchors
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (!href || href === '#') return;
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Scroll Reveal System (IntersectionObserver + stagger per grid container)
    const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));
    if (revealEls.length) {
        // Assign clean stagger within grid siblings (0ms, 55ms, 110ms, capped at 220ms)
        const parentSeen = new WeakMap();
        revealEls.forEach(el => {
            const parent = el.parentElement;
            if (!parent) return;
            const count = parentSeen.get(parent) || 0;
            parentSeen.set(parent, count + 1);
            if (count > 0) {
                el.style.setProperty('--reveal-delay', `${Math.min(count, 4) * 55}ms`);
            }
        });

        if (reducedMotion || !('IntersectionObserver' in window)) {
            revealEls.forEach(el => el.classList.add('is-revealed'));
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '0px 0px -6% 0px',
                threshold: 0.06
            });

            revealEls.forEach(el => observer.observe(el));
        }
    }

    // Subtle Desktop Hero Parallax (GPU translate3d, disabled on mobile/reduced motion)
    const heroSection = document.querySelector('.mc-hero');
    if (heroSection && !reducedMotion && window.innerWidth >= 960) {
        let ticking = false;
        const updateParallax = () => {
            ticking = false;
            const rect = heroSection.getBoundingClientRect();
            if (rect.bottom > 0 && rect.top < window.innerHeight) {
                const shift = Math.min(48, Math.max(0, -rect.top * 0.14));
                heroSection.style.setProperty('--mc-hero-shift', `${shift.toFixed(1)}px`);
            }
        };
        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });
    }

    // Touch toggle pause/resume on Moving Brand Marquee
    document.querySelectorAll('[data-marquee]').forEach(marquee => {
        marquee.addEventListener('touchstart', () => {
            marquee.classList.toggle('is-paused');
        }, { passive: true });
    });

    // Progressive Navigation Exit Transition (preserves bfcache & WP history)
    if (!reducedMotion) {
        window.addEventListener('pageshow', () => {
            document.body.classList.remove('mc-page-leaving');
        });

        document.addEventListener('click', (e) => {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            const link = e.target.closest('a[href]');
            if (!link) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

            let url;
            try {
                url = new URL(href, window.location.href);
            } catch (_) {
                return;
            }
            if (url.origin !== window.location.origin || url.pathname.includes('wp-admin')) return;
            if (url.href === window.location.href) return;

            document.body.classList.add('mc-page-leaving');
        });
    }
})();
