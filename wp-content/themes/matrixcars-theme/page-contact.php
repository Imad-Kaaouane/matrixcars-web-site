<?php /* Template Name: Contact */ get_header(); ?>

<div class="container">
    <div class="contact-grid">
        <div class="contact-info">
            <h1><?php echo esc_html(mc_t('contact')); ?></h1>
            <p>
                <?php echo mc_get_current_lang() === 'ar' 
                    ? 'فريقنا جاهز للإجابة على جميع أسئلتك'
                    : 'Notre équipe est à votre disposition pour répondre à toutes vos questions'; ?>
            </p>

            <ul class="contact-list">
                <?php if ($email = mc_get_setting('contact_email')) : ?>
                    <li>
                        <div class="contact-icon"><?php echo mc_icon('mail'); ?></div>
                        <div>
                            <h4>Email</h4>
                            <p><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
                        </div>
                    </li>
                <?php endif; ?>
                <?php if ($phone = mc_get_setting('contact_phone')) : ?>
                    <li>
                        <div class="contact-icon"><?php echo mc_icon('phone'); ?></div>
                        <div>
                            <h4><?php echo esc_html(mc_t('phone')); ?></h4>
                            <p><a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a></p>
                        </div>
                    </li>
                <?php endif; ?>
                <?php if ($wa = mc_get_setting('whatsapp')) : ?>
                    <li>
                        <div class="contact-icon"><?php echo mc_icon('whatsapp'); ?></div>
                        <div>
                            <h4>WhatsApp</h4>
                            <p><a href="https://wa.me/<?php echo esc_attr($wa); ?>" target="_blank"><?php echo esc_html($wa); ?></a></p>
                        </div>
                    </li>
                <?php endif; ?>
                <?php if ($addr = mc_get_setting('address')) : ?>
                    <li>
                        <div class="contact-icon"><?php echo mc_icon('location'); ?></div>
                        <div>
                            <h4>Adresse</h4>
                            <p><?php echo esc_html($addr); ?></p>
                        </div>
                    </li>
                <?php endif; ?>
                <?php if ($hours = mc_get_setting('business_hours')) : ?>
                    <li>
                        <div class="contact-icon"><?php echo mc_icon('calendar'); ?></div>
                        <div>
                            <h4>Horaires</h4>
                            <p><?php echo esc_html($hours); ?></p>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="contact-form">
            <h2 style="margin-bottom: 24px;"><?php echo mc_get_current_lang() === 'ar' ? 'أرسل لنا رسالة' : 'Envoyez-nous un message'; ?></h2>
            <form id="contactForm">
                <?php wp_nonce_field('mc_contact_nonce', 'mc_nonce'); ?>
                <div id="contactAlert"></div>
                <div class="form-grid">
                    <div class="form-field">
                        <label><?php echo esc_html(mc_t('name')); ?> *</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-field">
                        <label><?php echo esc_html(mc_t('phone')); ?> *</label>
                        <input type="tel" name="phone" required>
                    </div>
                    <div class="form-field">
                        <label><?php echo mc_get_current_lang() === 'ar' ? 'البريد الإلكتروني (اختياري)' : 'Email (optionnel)'; ?></label>
                        <input type="email" name="email">
                    </div>
                    <!-- Votre demande (Dropdown Bilingue) -->
                    <div class="form-field">
                        <label><?php echo esc_html(mc_t('your_request')); ?> *</label>
                        <select name="subject" required>
                            <option value=""><?php echo esc_html(mc_t('choose_option')); ?></option>
                            <option value="sub_catalog"><?php echo esc_html(mc_t('sub_catalog')); ?></option>
                            <option value="sub_sell"><?php echo esc_html(mc_t('sub_sell')); ?></option>
                            <option value="sub_search"><?php echo esc_html(mc_t('sub_search')); ?></option>
                            <option value="sub_expertise"><?php echo esc_html(mc_t('sub_expertise')); ?></option>
                            <option value="sub_other"><?php echo esc_html(mc_t('sub_other')); ?></option>
                        </select>
                    </div>
                    <div class="form-field full">
                        <label><?php echo esc_html(mc_t('message')); ?> *</label>
                        <textarea name="message" rows="6" required></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 20px; width: 100%;">
                    <span id="contactSubmitText"><?php echo esc_html(mc_t('send')); ?></span>
                    <span id="contactSubmitLoader" class="loader" style="display:none;"></span>
                </button>
            </form>
        </div>
    </div>
</div>

<?php get_footer(); ?>