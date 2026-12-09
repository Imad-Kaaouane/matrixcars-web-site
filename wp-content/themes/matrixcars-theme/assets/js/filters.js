(function() {
    'use strict';

    // Mobile filter drawer toggle
    const filterToggle = document.getElementById('filterToggle');
    const filtersPanel = document.getElementById('filtersPanel');
    if (filterToggle && filtersPanel) {
        filterToggle.addEventListener('click', () => {
            const isOpen = filtersPanel.classList.toggle('open');
            filterToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Sort select navigation
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            if (this.value) {
                window.location.href = this.value;
            }
        });
    }

    // Dynamic models dropdown based on selected brand
    const brandSelect = document.getElementById('filterBrand');
    const modelSelect = document.getElementById('filterModel');

    if (brandSelect && modelSelect) {
        const defaultLabel = (mcData.strings && mcData.strings.allModels) || 'Tous les modèles';

        brandSelect.addEventListener('change', function() {
            const brandId = this.value;
            modelSelect.innerHTML = `<option value="">${defaultLabel}</option>`;

            if (!brandId) return;

            modelSelect.disabled = true;

            fetch(mcData.ajaxUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=mc_get_models&brand_id=${encodeURIComponent(brandId)}`
            })
            .then(r => r.json())
            .then(data => {
                if (data && data.success && Array.isArray(data.data)) {
                    data.data.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = m.name;
                        modelSelect.appendChild(opt);
                    });
                }
            })
            .catch(() => {})
            .finally(() => {
                modelSelect.disabled = false;
            });
        });
    }
})();
