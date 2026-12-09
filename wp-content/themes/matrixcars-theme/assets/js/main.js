(function($) {
    'use strict';

    // Header scroll
    const header = document.getElementById('siteHeader');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else if (!header.classList.contains('solid')) {
                header.classList.remove('scrolled');
            }
        });
    }

    // Mobile menu
    const mobileToggle = document.getElementById('mobileToggle');
    const mainNav = document.getElementById('mainNav');
    if (mobileToggle && mainNav) {
        mobileToggle.addEventListener('click', () => {
            mainNav.classList.toggle('open');
        });
    }

    // Language switcher
    document.querySelectorAll('.lang-switcher button').forEach(btn => {
        btn.addEventListener('click', function() {
            const lang = this.dataset.lang;
            document.cookie = `mc_lang=${lang};path=/;max-age=${365*24*60*60}`;
            
            fetch(mcData.ajaxUrl, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=mc_set_lang&lang=${lang}`
            }).then(() => location.reload());
        });
    });

    // Contact form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const alertBox = document.getElementById('contactAlert');
            const btn = this.querySelector('button[type="submit"]');
            const text = document.getElementById('contactSubmitText');
            const loader = document.getElementById('contactSubmitLoader');
            
            text.style.display = 'none';
            loader.style.display = 'inline-block';
            btn.disabled = true;

            const formData = new FormData(this);
            formData.append('action', 'mc_contact_form');

            fetch(mcData.ajaxUrl, {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alertBox.innerHTML = `<div class="alert alert-success">✓ ${data.data.message}</div>`;
                    this.reset();
                } else {
                    alertBox.innerHTML = `<div class="alert alert-error">✕ ${data.data.message}</div>`;
                }
            })
            .catch(() => {
                alertBox.innerHTML = `<div class="alert alert-error">✕ ${mcData.strings.error}</div>`;
            })
            .finally(() => {
                text.style.display = 'inline';
                loader.style.display = 'none';
                btn.disabled = false;
            });
        });
    }

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

})(jQuery);