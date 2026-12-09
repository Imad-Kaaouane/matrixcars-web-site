<?php
/* Template Name: Sell Your Car */
get_header();

$lang = mc_get_current_lang();
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => mc_t('sell_car')),
            ),
        )); ?>
        <h1><?php echo esc_html(mc_t('sell_car')); ?></h1>
        <p>
            <?php echo $lang === 'ar'
                ? 'قدم سيارتك وسيتواصل معك فريقنا لتقييمها وعرضها على منصتنا باحترافية تامة.'
                : 'Soumettez votre véhicule en quelques minutes. Notre équipe l\'évalue et le présente aux acheteurs les plus sérieux.'; ?>
        </p>
    </div>
</section>

<section class="mc-section mc-section--ivory">
    <div class="container">
        <div class="mc-section-head">
            <div class="mc-section-head__text">
                <span class="mc-eyebrow"><?php echo esc_html($lang === 'ar' ? 'عملية واضحة' : 'Processus'); ?></span>
                <h2 class="mc-section-head__title"><?php echo esc_html(mc_t('sell_process_title')); ?></h2>
            </div>
        </div>

        <div class="mc-process-grid">
            <article class="mc-process-step" data-reveal>
                <span class="mc-process-step__num">01</span>
                <h3><?php echo esc_html($lang === 'ar' ? 'أرسل تفاصيل سيارتك' : 'Décrivez votre véhicule'); ?></h3>
                <p><?php echo esc_html($lang === 'ar' ? 'أدخل المعلومات الأساسية والصور وسعر البيع المطلوب عبر الاستمارة أسفله.' : 'Renseignez les caractéristiques clés, ajoutez jusqu\'à 10 photos et indiquez votre prix souhaité.'); ?></p>
            </article>
            <article class="mc-process-step" data-reveal>
                <span class="mc-process-step__num">02</span>
                <h3><?php echo esc_html($lang === 'ar' ? 'معاينة وفحص 130 نقطة' : 'Évaluation & expertise 130 pts'); ?></h3>
                <p><?php echo esc_html($lang === 'ar' ? 'يتواصل معك مستشارونا لتأكيد القيمة وتحديد موعد الفحص التقني.' : 'Un conseiller vous contacte rapidement pour valider la valorisation et planifier le contrôle technique.'); ?></p>
            </article>
            <article class="mc-process-step" data-reveal>
                <span class="mc-process-step__num">03</span>
                <h3><?php echo esc_html($lang === 'ar' ? 'عرض احترافي وبيع سريع' : 'Mise en vitrine & cession sereine'); ?></h3>
                <p><?php echo esc_html($lang === 'ar' ? 'نعرض سيارتك بأعلى جودة وندير التواصل مع المشترين حتى إتمام البيع.' : 'Nous prenons en charge la présentation, la qualification des acheteurs et la transaction.'); ?></p>
            </article>
        </div>

        <form class="submission-form" id="submissionForm" enctype="multipart/form-data" novalidate>
            <?php wp_nonce_field('mc_submit_nonce', 'mc_nonce'); ?>
            <div id="formAlert" aria-live="polite"></div>

            <div class="form-section">
                <h3><?php echo esc_html($lang === 'ar' ? 'معلومات البائع' : 'Informations du vendeur'); ?></h3>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="sellerName"><?php echo esc_html(mc_t('name')); ?> *</label>
                        <input id="sellerName" type="text" name="seller_name" required autocomplete="name">
                    </div>
                    <div class="form-field">
                        <label for="sellerEmail"><?php echo esc_html(mc_t('email_optional')); ?></label>
                        <input id="sellerEmail" type="email" name="seller_email" autocomplete="email">
                    </div>
                    <div class="form-field">
                        <label for="sellerPhone"><?php echo esc_html(mc_t('phone')); ?> *</label>
                        <input id="sellerPhone" type="tel" name="seller_phone" required autocomplete="tel" placeholder="06 XX XX XX XX">
                    </div>
                    <div class="form-field">
                        <label for="sellerContactMethod"><?php echo esc_html($lang === 'ar' ? 'طريقة التواصل المفضلة' : 'Méthode de contact préférée'); ?></label>
                        <select id="sellerContactMethod" name="seller_contact_method">
                            <option value="phone"><?php echo esc_html(mc_t('phone')); ?></option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email"><?php echo esc_html(mc_t('email')); ?></option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><?php echo esc_html($lang === 'ar' ? 'معلومات السيارة' : 'Informations du véhicule'); ?></h3>
                <div class="form-grid">
                    <div class="form-field">
                        <label for="subBrand"><?php echo esc_html(mc_t('brand')); ?> *</label>
                        <input id="subBrand" type="text" name="sub_brand" required placeholder="Ex. BMW">
                    </div>
                    <div class="form-field">
                        <label for="subModel"><?php echo esc_html(mc_t('model')); ?> *</label>
                        <input id="subModel" type="text" name="sub_model" required placeholder="Ex. X5">
                    </div>
                    <div class="form-field">
                        <label for="subVersion"><?php echo esc_html(mc_t('version')); ?></label>
                        <input id="subVersion" type="text" name="sub_version" placeholder="Ex. M Sport">
                    </div>
                    <div class="form-field">
                        <label for="subYear"><?php echo esc_html(mc_t('year')); ?> *</label>
                        <input id="subYear" type="number" name="sub_year" min="1970" max="2030" required placeholder="Ex. 2022">
                    </div>
                    <div class="form-field">
                        <label for="subMileage"><?php echo esc_html(mc_t('mileage')); ?> (<?php echo esc_html(mc_t('km')); ?>) *</label>
                        <input id="subMileage" type="number" name="sub_mileage" min="0" required placeholder="Ex. 45000">
                    </div>
                    <div class="form-field">
                        <label for="subPrice"><?php echo esc_html(mc_t('price')); ?> (<?php echo esc_html(mc_t('dh')); ?>) *</label>
                        <input id="subPrice" type="number" name="sub_price" min="0" required placeholder="Ex. 320000">
                    </div>
                    <div class="form-field">
                        <label for="subTransmission"><?php echo esc_html(mc_t('transmission')); ?> *</label>
                        <select id="subTransmission" name="sub_transmission" required>
                            <option value="">-- <?php echo esc_html(mc_t('choose_option')); ?> --</option>
                            <option value="Manual"><?php echo esc_html(mc_t('manual')); ?></option>
                            <option value="Automatic"><?php echo esc_html(mc_t('automatic')); ?></option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="subFuel"><?php echo esc_html(mc_t('fuel')); ?> *</label>
                        <select id="subFuel" name="sub_fuel" required>
                            <option value="">-- <?php echo esc_html(mc_t('choose_option')); ?> --</option>
                            <option value="Petrol"><?php echo esc_html(mc_t('petrol')); ?></option>
                            <option value="Diesel"><?php echo esc_html(mc_t('diesel')); ?></option>
                            <option value="Hybrid"><?php echo esc_html(mc_t('hybrid')); ?></option>
                            <option value="Electric"><?php echo esc_html(mc_t('electric')); ?></option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="subBodyType"><?php echo esc_html(mc_t('body_type')); ?></label>
                        <select id="subBodyType" name="sub_body_type">
                            <option value="">-- <?php echo esc_html(mc_t('choose_option')); ?> --</option>
                            <option value="Sedan"><?php echo esc_html(mc_t('sedan')); ?></option>
                            <option value="SUV">SUV</option>
                            <option value="Hatchback"><?php echo esc_html(mc_t('hatchback')); ?></option>
                            <option value="Coupe"><?php echo esc_html(mc_t('coupe')); ?></option>
                            <option value="Convertible"><?php echo esc_html(mc_t('convertible')); ?></option>
                            <option value="Pickup"><?php echo esc_html(mc_t('pickup')); ?></option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="subCity"><?php echo esc_html(mc_t('city')); ?> *</label>
                        <input id="subCity" type="text" name="sub_city" required placeholder="Ex. Casablanca">
                    </div>
                    <div class="form-field">
                        <label for="subColor"><?php echo esc_html(mc_t('color')); ?></label>
                        <input id="subColor" type="text" name="sub_color">
                    </div>
                    <div class="form-field full">
                        <label for="subDescription"><?php echo esc_html(mc_t('description')); ?></label>
                        <textarea id="subDescription" name="sub_description" rows="4" placeholder="<?php echo esc_attr($lang === 'ar' ? 'الصيانة، الخيارات، الحالة العامة...' : 'Entretien, options principales, état général...'); ?>"></textarea>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><?php echo esc_html($lang === 'ar' ? 'صور السيارة' : 'Photos du véhicule'); ?></h3>
                <div class="image-upload" id="imageUpload" role="button" tabindex="0" aria-label="<?php echo esc_attr($lang === 'ar' ? 'رفع الصور' : 'Télécharger des photos'); ?>">
                    <?php echo mc_icon('upload'); ?>
                    <p><?php echo esc_html($lang === 'ar' ? 'انقر أو اسحب الصور هنا (JPG, PNG, WebP — بحد أقصى 10 صور، 5 ميجابايت لكل صورة)' : 'Cliquez ou déposez vos photos ici (JPG, PNG, WebP · max 10 photos · 5 Mo max/photo)'); ?></p>
                    <div class="image-upload__status" id="imageUploadStatus"></div>
                    <input type="file" name="sub_images[]" id="imageInput" multiple accept="image/jpeg,image/png,image/webp" style="display:none;">
                </div>
                <div class="image-preview" id="imagePreview"></div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                <span id="submitText"><?php echo esc_html(mc_t('send')); ?></span>
                <span id="submitLoader" class="loader" style="display:none;"></span>
            </button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
