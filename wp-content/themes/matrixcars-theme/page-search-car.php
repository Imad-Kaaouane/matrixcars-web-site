<?php
/* Template Name: Recherche Voiture */
get_header();
?>

<div class="page-header">
    <div class="container">
        <h1><?php echo esc_html(mc_t('search_page_title')); ?></h1>
        <p><?php echo esc_html(mc_t('search_page_subtitle')); ?></p>
    </div>
</div>

<section>
    <div class="container">
        <!-- Features Grid -->
        <div class="features-grid" style="margin-bottom: 60px; text-align:center;">
            <div class="feature-card">
                <div class="feature-icon" style="margin:0 auto 20px;"><?php echo mc_icon('location'); ?></div>
                <h3><?php echo esc_html(mc_t('search_feature_1')); ?></h3>
                <p><?php echo esc_html(mc_t('search_feature_1_desc')); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="margin:0 auto 20px;"><?php echo mc_icon('shield'); ?></div>
                <h3><?php echo esc_html(mc_t('search_feature_2')); ?></h3>
                <p><?php echo esc_html(mc_t('search_feature_2_desc')); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="margin:0 auto 20px;"><?php echo mc_icon('check'); ?></div>
                <h3><?php echo esc_html(mc_t('search_feature_3')); ?></h3>
                <p><?php echo esc_html(mc_t('search_feature_3_desc')); ?></p>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="submission-form" style="margin-top:0;">
            <h3 style="text-align:center; margin-bottom:30px;"><?php echo esc_html(mc_get_current_lang() === 'ar' ? 'أخبرنا بمعاييرك' : 'Vos critères de recherche'); ?></h3>
            <form id="searchRequestForm">
                <div id="searchAlert"></div>
                
                <div class="form-section">
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_brand')); ?></label>
                            <input type="text" name="search_brand" placeholder="Ex. Dacia">
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_model')); ?></label>
                            <input type="text" name="search_model" placeholder="Ex. Duster">
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_budget_min')); ?></label>
                            <input type="number" name="search_budget_min" placeholder="Ex. 80000" min="0">
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_budget_max')); ?></label>
                            <input type="number" name="search_budget_max" placeholder="Ex. 140000" min="0">
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_year_min')); ?></label>
                            <input type="number" name="search_year_min" placeholder="Ex. 2017" min="1990" max="2030">
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_year_max')); ?></label>
                            <input type="number" name="search_year_max" placeholder="Ex. 2022" min="1990" max="2030">
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_km_min')); ?></label>
                            <input type="number" name="search_mileage_min" placeholder="Ex. 0" min="0">
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_km_max')); ?></label>
                            <input type="number" name="search_mileage_max" placeholder="Ex. 120000" min="0">
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_fuel')); ?></label>
                            <select name="search_fuel">
                                <option value="">-- <?php echo esc_html(mc_t('search_field_fuel')); ?> --</option>
                                <option value="Essence"><?php echo esc_html(mc_t('petrol')); ?></option>
                                <option value="Diesel"><?php echo esc_html(mc_t('diesel')); ?></option>
                                <option value="Hybride"><?php echo esc_html(mc_t('hybrid')); ?></option>
                                <option value="Électrique"><?php echo esc_html(mc_t('electric')); ?></option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_trans')); ?></label>
                            <select name="search_transmission">
                                <option value="">-- <?php echo esc_html(mc_t('search_field_trans')); ?> --</option>
                                <option value="Manuelle"><?php echo esc_html(mc_t('manual')); ?></option>
                                <option value="Automatique"><?php echo esc_html(mc_t('automatic')); ?></option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('search_field_city')); ?></label>
                            <input type="text" name="search_city" placeholder="Ex. Casablanca">
                        </div>
                        <div class="form-field full">
                            <label><?php echo esc_html(mc_t('search_field_details')); ?></label>
                            <textarea name="search_details" rows="4" placeholder="Ex. Toit ouvrant, 5 portes, livraison avant fin du mois..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-section" style="border-top: 1px solid var(--border); padding-top: 30px;">
                    <h4 style="margin-bottom: 20px;"><?php echo esc_html(mc_get_current_lang() === 'ar' ? 'معلومات الاتصال' : 'Vos coordonnées'); ?></h4>
                    <div class="form-grid">
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('name')); ?> *</label>
                            <input type="text" name="search_name" required>
                        </div>
                        <div class="form-field">
                            <label><?php echo esc_html(mc_t('phone')); ?> *</label>
                            <input type="tel" name="search_phone" required placeholder="06 XX XX XX XX">
                        </div>
                        <div class="form-field full">
                            <label><?php echo esc_html(mc_t('email')); ?></label>
                            <input type="email" name="search_email" placeholder="votre@email.com">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px; padding: 16px;">
                    <span id="searchSubmitText"><?php echo esc_html(mc_t('search_for_me_btn')); ?></span>
                    <span id="searchSubmitLoader" class="loader" style="display:none;"></span>
                </button>
            </form>
        </div>
    </div>
</section>

<script>
jQuery(document).ready(function($) {
    $('#searchRequestForm').on('submit', function(e) {
        e.preventDefault();
        const alertBox = $('#searchAlert');
        const btn = $(this).find('button[type="submit"]');
        const text = $('#searchSubmitText');
        const loader = $('#searchSubmitLoader');
        
        text.hide(); loader.show(); btn.prop('disabled', true);
        alertBox.empty();

        const formData = new FormData(this);
        formData.append('action', 'mc_search_request');

        $.ajax({
            url: mcData.ajaxUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alertBox.html('<div class="alert alert-success">✓ ' + response.data.message + '</div>');
                    $('#searchRequestForm')[0].reset();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    let msg = response.data.message || 'Erreur';
                    if (response.data.errors) msg = Object.values(response.data.errors).join('<br>');
                    alertBox.html('<div class="alert alert-error">✕ ' + msg + '</div>');
                }
            },
            error: function() {
                alertBox.html('<div class="alert alert-error">✕ Erreur de connexion</div>');
            },
            complete: function() {
                text.show(); loader.hide(); btn.prop('disabled', false);
            }
        });
    });
});
</script>

<?php get_footer(); ?>