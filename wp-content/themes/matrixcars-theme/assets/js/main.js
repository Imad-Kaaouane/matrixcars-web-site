(function() {
    'use strict';

    // Header scroll state
    const header = document.getElementById('siteHeader');
    if (header) {
        const updateHeader = () => {
            if (window.scrollY > 32) {
                header.classList.add('scrolled');
            } else if (!header.classList.contains('solid')) {
                header.classList.remove('scrolled');
            }
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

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
})();
