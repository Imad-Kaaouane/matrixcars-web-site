(function($) {
    'use strict';

    // Mobile filter toggle
    const filterToggle = document.getElementById('filterToggle');
    const filtersPanel = document.getElementById('filtersPanel');
    if (filterToggle && filtersPanel) {
        filterToggle.addEventListener('click', () => {
            filtersPanel.classList.toggle('open');
        });
    }

    // Dynamic models based on brand
    const brandSelect = document.getElementById('filterBrand');
    const modelSelect = document.getElementById('filterModel');
    
    if (brandSelect && modelSelect) {
        brandSelect.addEventListener('change', function() {
            const brandId = this.value;
            modelSelect.innerHTML = '<option value="">' + (mcData.lang === 'ar' ? 'الموديل' : 'Modèle') + '</option>';
            
            if (!brandId) return;

            fetch(mcData.ajaxUrl, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=mc_get_models&brand_id=${brandId}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success && data.data.length) {
                    data.data.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = m.name;
                        modelSelect.appendChild(opt);
                    });
                }
            });
        });
    }

})(jQuery);