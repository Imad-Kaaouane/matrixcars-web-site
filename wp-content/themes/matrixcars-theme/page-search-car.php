<?php
/* Template Name: Recherche Voiture */
get_header();

$lang = mc_get_current_lang();
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => mc_t('search_page_title')),
            ),
        )); ?>
        <h1><?php echo esc_html(mc_t('search_page_title')); ?></h1>
        <p><?php echo esc_html(mc_t('search_page_subtitle')); ?></p>
    </div>
</section>

<section class="mc-section mc-section--ivory">
    <div class="container">
        <div class="mc-process-grid">
            <article class="mc-process-step">
                <span class="mc-process-step__num">01</span>
                <h3><?php echo esc_html(mc_t('search_feature_1')); ?></h3>
                <p><?php echo esc_html(mc_t('search_feature_1_desc')); ?></p>
            </article>
            <article class="mc-process-step">
                <span class="mc-process-step__num">02</span>
                <h3><?php echo esc_html(mc_t('search_feature_2')); ?></h3>
                <p><?php echo esc_html(mc_t('search_feature_2_desc')); ?></p>
            </article>
            <article class="mc-process-step">
                <span class="mc-process-step__num">03</span>
                <h3><?php echo esc_html(mc_t('search_feature_3')); ?></h3>
                <p><?php echo esc_html(mc_t('search_feature_3_desc')); ?></p>
            </article>
        </div>

        <div class="submission-form">
            <form id="searchRequestForm" novalidate>
                <div id="searchAlert" aria-live="polite"></div>

                <div class="form-section">
                    <h3><?php echo esc_html($lang === 'ar' ? 'معايير البحث المطلوبة' : 'Vos critères de recherche'); ?></h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="searchBrand"><?php echo esc_html(mc_t('search_field_brand')); ?></label>
                            <input id="searchBrand" type="text" name="search_brand" placeholder="Ex. Dacia, BMW, Mercedes">
                        </div>
                        <div class="form-field">
                            <label for="searchModel"><?php echo esc_html(mc_t('search_field_model')); ?></label>
                            <input id="searchModel" type="text" name="search_model" placeholder="Ex. Duster, X5">
                        </div>
                        <div class="form-field">
                            <label for="searchBudgetMin"><?php echo esc_html(mc_t('search_field_budget_min')); ?></label>
                            <input id="searchBudgetMin" type="number" name="search_budget_min" placeholder="Ex. 120000" min="0">
                        </div>
                        <div class="form-field">
                            <label for="searchBudgetMax"><?php echo esc_html(mc_t('search_field_budget_max')); ?></label>
                            <input id="searchBudgetMax" type="number" name="search_budget_max" placeholder="Ex. 350000" min="0">
                        </div>
                        <div class="form-field">
                            <label for="searchYearMin"><?php echo esc_html(mc_t('search_field_year_min')); ?></label>
                            <input id="searchYearMin" type="number" name="search_year_min" placeholder="Ex. 2019" min="1990" max="2030">
                        </div>
                        <div class="form-field">
                            <label for="searchYearMax"><?php echo esc_html(mc_t('search_field_year_max')); ?></label>
                            <input id="searchYearMax" type="number" name="search_year_max" placeholder="Ex. 2025" min="1990" max="2030">
                        </div>
                        <div class="form-field">
                            <label for="searchKmMin"><?php echo esc_html(mc_t('search_field_km_min')); ?></label>
                            <input id="searchKmMin" type="number" name="search_mileage_min" placeholder="Ex. 0" min="0">
                        </div>
                        <div class="form-field">
                            <label for="searchKmMax"><?php echo esc_html(mc_t('search_field_km_max')); ?></label>
                            <input id="searchKmMax" type="number" name="search_mileage_max" placeholder="Ex. 90000" min="0">
                        </div>
                        <div class="form-field">
                            <label for="searchFuel"><?php echo esc_html(mc_t('search_field_fuel')); ?></label>
                            <select id="searchFuel" name="search_fuel">
                                <option value="">-- <?php echo esc_html(mc_t('choose_option')); ?> --</option>
                                <option value="Essence"><?php echo esc_html(mc_t('petrol')); ?></option>
                                <option value="Diesel"><?php echo esc_html(mc_t('diesel')); ?></option>
                                <option value="Hybride"><?php echo esc_html(mc_t('hybrid')); ?></option>
                                <option value="Électrique"><?php echo esc_html(mc_t('electric')); ?></option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="searchTrans"><?php echo esc_html(mc_t('search_field_trans')); ?></label>
                            <select id="searchTrans" name="search_transmission">
                                <option value="">-- <?php echo esc_html(mc_t('choose_option')); ?> --</option>
                                <option value="Manuelle"><?php echo esc_html(mc_t('manual')); ?></option>
                                <option value="Automatique"><?php echo esc_html(mc_t('automatic')); ?></option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="searchCity"><?php echo esc_html(mc_t('search_field_city')); ?></label>
                            <input id="searchCity" type="text" name="search_city" placeholder="Ex. Casablanca">
                        </div>
                        <div class="form-field full">
                            <label for="searchDetails"><?php echo esc_html(mc_t('search_field_details')); ?></label>
                            <textarea id="searchDetails" name="search_details" rows="4" placeholder="<?php echo esc_attr($lang === 'ar' ? 'سقف بانورامي، لون محدد، مهلة...' : 'Ex. Toit ouvrant, finition spécifique, délai souhaité...'); ?>"></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><?php echo esc_html($lang === 'ar' ? 'معلومات الاتصال' : 'Vos coordonnées'); ?></h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="searchName"><?php echo esc_html(mc_t('name')); ?> *</label>
                            <input id="searchName" type="text" name="search_name" required autocomplete="name">
                        </div>
                        <div class="form-field">
                            <label for="searchPhone"><?php echo esc_html(mc_t('phone')); ?> *</label>
                            <input id="searchPhone" type="tel" name="search_phone" required autocomplete="tel" placeholder="06 XX XX XX XX">
                        </div>
                        <div class="form-field full">
                            <label for="searchEmail"><?php echo esc_html(mc_t('email_optional')); ?></label>
                            <input id="searchEmail" type="email" name="search_email" autocomplete="email" placeholder="votre@email.com">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    <span id="searchSubmitText"><?php echo esc_html(mc_t('search_for_me_btn')); ?></span>
                    <span id="searchSubmitLoader" class="loader" style="display:none;"></span>
                </button>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('searchRequestForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const alertBox = document.getElementById('searchAlert');
        const btn = form.querySelector('button[type="submit"]');
        const text = document.getElementById('searchSubmitText');
        const loader = document.getElementById('searchSubmitLoader');
        const fallbackErr = (mcData.strings && mcData.strings.error) || 'Erreur de connexion.';

        if (text) text.style.display = 'none';
        if (loader) loader.style.display = 'inline-block';
        if (btn) btn.disabled = true;
        if (alertBox) alertBox.innerHTML = '';

        const formData = new FormData(form);
        formData.append('action', 'mc_search_request');

        fetch(mcData.ajaxUrl, {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data && data.success) {
                alertBox.innerHTML = `<div class="alert alert-success" role="status">${data.data.message}</div>`;
                form.reset();
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                let msg = (data && data.data && data.data.message) ? data.data.message : fallbackErr;
                if (data && data.data && data.data.errors) {
                    msg = Object.values(data.data.errors).join('<br>');
                }
                alertBox.innerHTML = `<div class="alert alert-error" role="alert">${msg}</div>`;
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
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
});
</script>

<?php get_footer(); ?>
