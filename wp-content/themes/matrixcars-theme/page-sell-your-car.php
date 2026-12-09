<?php /* Template Name: Sell Your Car */ get_header(); ?>

<section class="sell-hero">
    <div class="container">
        <h1><?php echo esc_html(mc_t('sell_car')); ?></h1>
        <p>
            <?php echo mc_get_current_lang() === 'ar' 
                ? 'قدم سيارتك وسنتواصل معك لتقييمها وعرضها على منصتنا'
                : 'Soumettez votre véhicule et notre équipe vous contactera pour l\'évaluer et le présenter sur notre plateforme'; ?>
        </p>
    </div>
</section>

<form class="submission-form" id="submissionForm" enctype="multipart/form-data">
    <?php wp_nonce_field('mc_submit_nonce', 'mc_nonce'); ?>
    <div id="formAlert"></div>

    <div class="form-section">
        <h3><?php echo mc_get_current_lang() === 'ar' ? 'معلومات البائع' : 'Informations du vendeur'; ?></h3>
        <div class="form-grid">
            <div class="form-field">
                <label><?php echo esc_html(mc_t('name')); ?> *</label>
                <input type="text" name="seller_name" required>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('email')); ?> </label>
                <input type="email" name="seller_email" >
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('phone')); ?> *</label>
                <input type="tel" name="seller_phone" required>
            </div>
            <div class="form-field">
                <label><?php echo mc_get_current_lang() === 'ar' ? 'طريقة التواصل المفضلة' : 'Méthode de contact préférée'; ?></label>
                <select name="seller_contact_method">
                    <option value="phone"><?php echo esc_html(mc_t('phone')); ?></option>
                    <option value="whatsapp">WhatsApp</option>
                    <option value="email"><?php echo esc_html(mc_t('email')); ?></option>
                </select>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3><?php echo mc_get_current_lang() === 'ar' ? 'معلومات السيارة' : 'Informations du véhicule'; ?></h3>
        <div class="form-grid">
            <div class="form-field">
                <label><?php echo esc_html(mc_t('brand')); ?> *</label>
                <input type="text" name="sub_brand" required>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('model')); ?> *</label>
                <input type="text" name="sub_model" required>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('version')); ?></label>
                <input type="text" name="sub_version">
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('year')); ?> *</label>
                <input type="number" name="sub_year" min="1970" max="2030" required>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('mileage')); ?> (km) *</label>
                <input type="number" name="sub_mileage" min="0" required>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('price')); ?> (DH) *</label>
                <input type="number" name="sub_price" min="0" required>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('transmission')); ?>*</label>
                <select name="sub_transmission" required>
                    <option value="">-- Sélectionnez --</option>
                    <option value="Manual"><?php echo esc_html(mc_t('manual')); ?></option>
                    <option value="Automatic"><?php echo esc_html(mc_t('automatic')); ?></option>
                </select>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('fuel')); ?>*</label>
                <select name="sub_fuel" required>
                    <option value="">-- Sélectionnez --</option>
                    <option value="Petrol"><?php echo esc_html(mc_t('petrol')); ?></option>
                    <option value="Diesel"><?php echo esc_html(mc_t('diesel')); ?></option>
                    <option value="Hybrid"><?php echo esc_html(mc_t('hybrid')); ?></option>
                    <option value="Electric"><?php echo esc_html(mc_t('electric')); ?></option>
                </select>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('body_type')); ?></label>
                <select name="sub_body_type">
                    <option value="">-- Sélectionnez --</option>
                    <option value="Sedan"><?php echo esc_html(mc_t('sedan')); ?></option>
                    <option value="SUV">SUV</option>
                    <option value="Hatchback"><?php echo esc_html(mc_t('hatchback')); ?></option>
                    <option value="Coupe"><?php echo esc_html(mc_t('coupe')); ?></option>
                    <option value="Convertible"><?php echo esc_html(mc_t('convertible')); ?></option>
                    <option value="Pickup"><?php echo esc_html(mc_t('pickup')); ?></option>
                </select>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('city')); ?> *</label>
                <input type="text" name="sub_city" required>
            </div>
            <div class="form-field">
                <label><?php echo esc_html(mc_t('color')); ?></label>
                <input type="text" name="sub_color">
            </div>
            <div class="form-field full">
                <label><?php echo esc_html(mc_t('description')); ?></label>
                <textarea name="sub_description" rows="5"></textarea>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3><?php echo mc_get_current_lang() === 'ar' ? 'الصور' : 'Photos'; ?></h3>
        <div class="image-upload" id="imageUpload">
            <?php echo mc_icon('upload'); ?>
            <p><?php echo mc_get_current_lang() === 'ar' ? 'انقر لرفع الصور (JPG, PNG, WebP - حد أقصى 10 صور)' : 'Cliquez pour télécharger des photos (JPG, PNG, WebP - max 10 photos)'; ?></p>
            <input type="file" name="sub_images[]" id="imageInput" multiple accept="image/jpeg,image/png,image/webp" style="display:none;">
        </div>
        <div class="image-preview" id="imagePreview"></div>
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">
        <span id="submitText"><?php echo esc_html(mc_t('send')); ?></span>
        <span id="submitLoader" class="loader" style="display:none;"></span>
    </button>
</form>

<?php get_footer(); ?>