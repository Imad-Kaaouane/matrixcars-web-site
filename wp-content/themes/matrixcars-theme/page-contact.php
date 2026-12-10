<?php
/* Template Name: Contact */
get_header();

$lang   = mc_get_current_lang();
$wa_url = mc_get_whatsapp_url($lang === 'ar' ? 'مرحبا، أود التواصل مع فريق MatrixCars.' : 'Bonjour, je souhaite contacter l\'équipe MatrixCars.');
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => mc_t('contact')),
            ),
        )); ?>
        <h1><?php echo esc_html(mc_t('contact')); ?></h1>
        <p>
            <?php echo esc_html($lang === 'ar'
                ? 'فريقنا جاهز للإجابة على جميع أسئلتك وترتيب موعد لمعاينة السيارات.'
                : 'Notre équipe est à votre écoute pour toute demande d\'information, d\'essai ou de rendez-vous au showroom.'); ?>
        </p>
    </div>
</section>

<section class="mc-section mc-section--ivory">
    <div class="container">
        <div class="contact-grid">
            <div>
                <span class="mc-eyebrow"><?php echo esc_html(mc_t('showroom_location')); ?></span>
                <h2 style="margin-bottom:24px;">
                    <?php echo esc_html($lang === 'ar' ? 'معلومات الاتصال' : 'Nos coordonnées'); ?>
                </h2>

                <ul class="contact-list">
                    <?php if ($phone = mc_get_setting('contact_phone')) : ?>
                        <li>
                            <div class="contact-icon"><?php echo mc_icon('phone'); ?></div>
                            <div>
                                <h3><?php echo esc_html(mc_t('phone')); ?></h3>
                                <p><a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>" dir="ltr"><?php echo esc_html($phone); ?></a></p>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if ($wa_url && ($wa_raw = mc_get_setting('whatsapp'))) : ?>
                        <li>
                            <div class="contact-icon"><?php echo mc_icon('whatsapp'); ?></div>
                            <div>
                                <h3>WhatsApp</h3>
                                <p><a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer" dir="ltr"><?php echo esc_html($wa_raw); ?></a></p>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if ($email = mc_get_setting('contact_email')) : ?>
                        <li>
                            <div class="contact-icon"><?php echo mc_icon('mail'); ?></div>
                            <div>
                                <h3><?php echo esc_html(mc_t('email')); ?></h3>
                                <p><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if ($addr = mc_get_setting('address')) : ?>
                        <li>
                            <div class="contact-icon"><?php echo mc_icon('location'); ?></div>
                            <div>
                                <h3><?php echo esc_html($lang === 'ar' ? 'العنوان' : 'Adresse'); ?></h3>
                                <p><?php echo esc_html($addr); ?></p>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if ($hours = mc_get_setting('business_hours')) : ?>
                        <li>
                            <div class="contact-icon"><?php echo mc_icon('clock'); ?></div>
                            <div>
                                <h3><?php echo esc_html(mc_t('opening_hours')); ?></h3>
                                <p><?php echo esc_html($hours); ?></p>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>

                <?php if ($wa_url) : ?>
                    <div style="margin-top:20px;">
                        <a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp" style="width:100%;">
                            <?php echo mc_icon('whatsapp'); ?>
                            <?php echo esc_html(mc_t('contact_whatsapp')); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="contact-form">
                <h2><?php echo esc_html($lang === 'ar' ? 'أرسل لنا رسالة' : 'Envoyez-nous un message'); ?></h2>
                <form id="contactForm" novalidate>
                    <?php wp_nonce_field('mc_contact_nonce', 'mc_nonce'); ?>
                    <div id="contactAlert" aria-live="polite"></div>

                    <div class="form-grid">
                        <div class="form-field">
                            <label for="contactName"><?php echo esc_html(mc_t('name')); ?> *</label>
                            <input id="contactName" type="text" name="name" required autocomplete="name">
                        </div>
                        <div class="form-field">
                            <label for="contactPhone"><?php echo esc_html(mc_t('phone')); ?> *</label>
                            <input id="contactPhone" type="tel" name="phone" required autocomplete="tel" placeholder="06 XX XX XX XX">
                        </div>
                        <div class="form-field">
                            <label for="contactEmail"><?php echo esc_html(mc_t('email_optional')); ?></label>
                            <input id="contactEmail" type="email" name="email" autocomplete="email">
                        </div>
                        <div class="form-field">
                            <label for="contactSubject"><?php echo esc_html(mc_t('your_request')); ?> *</label>
                            <select id="contactSubject" name="subject" required>
                                <option value="">-- <?php echo esc_html(mc_t('choose_option')); ?> --</option>
                                <option value="sub_catalog"><?php echo esc_html(mc_t('sub_catalog')); ?></option>
                                <option value="sub_sell"><?php echo esc_html(mc_t('sub_sell')); ?></option>
                                <option value="sub_search"><?php echo esc_html(mc_t('sub_search')); ?></option>
                                <option value="sub_expertise"><?php echo esc_html(mc_t('sub_expertise')); ?></option>
                                <option value="sub_other"><?php echo esc_html(mc_t('sub_other')); ?></option>
                            </select>
                        </div>
                        <div class="form-field full">
                            <label for="contactMessage"><?php echo esc_html(mc_t('message')); ?> *</label>
                            <textarea id="contactMessage" name="message" rows="5" required></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="margin-top: 20px; width: 100%;">
                        <span id="contactSubmitText"><?php echo esc_html(mc_t('send')); ?></span>
                        <span id="contactSubmitLoader" class="loader" style="display:none;"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
