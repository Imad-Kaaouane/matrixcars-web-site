<?php
$lang         = mc_get_current_lang();
$site_name    = mc_get_setting('site_name', 'MatrixCars');
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');
$search_url   = mc_get_page_url('page-search-car.php', 'recherchez-moi-une-voiture');
$sell_url     = mc_get_page_url('page-sell-your-car.php', 'sell-your-car');
$exp_url      = mc_get_page_url('page-our-expertise.php', 'our-expertise');
$about_url    = mc_get_page_url('page-about-us.php', 'about-us');
$contact_url  = mc_get_page_url('page-contact.php', 'contact');
$privacy_url  = mc_get_page_url('page-politique-confidentialite.php', 'politique-confidentialite');
$legal_url    = mc_get_page_url('page-mentions-legales.php', 'mentions-legales');
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                    <span class="logo-mark" aria-hidden="true">M</span>
                    <span><?php echo esc_html($site_name); ?></span>
                </a>
                <p>
                    <?php echo $lang === 'ar'
                        ? 'منصة ومعرض سيارات متميز في المغرب. سيارات مختارة، مفحوصة عبر 130 نقطة، بشفافية تامة ومرافقة شخصية.'
                        : 'Showroom automobile de référence au Maroc. Véhicules sélectionnés, inspectés sur 130 points de contrôle et accompagnement transparent.'; ?>
                </p>
                <div class="social-links">
                    <?php if ($fb = mc_get_setting('facebook')) : ?>
                        <a href="<?php echo esc_url($fb); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">FB</a>
                    <?php endif; ?>
                    <?php if ($ig = mc_get_setting('instagram')) : ?>
                        <a href="<?php echo esc_url($ig); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">IG</a>
                    <?php endif; ?>
                    <?php if ($yt = mc_get_setting('youtube')) : ?>
                        <a href="<?php echo esc_url($yt); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">YT</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-col">
                <h3><?php echo esc_html(mc_t('buy_car')); ?></h3>
                <ul>
                    <li><a href="<?php echo esc_url($vehicles_url); ?>"><?php echo esc_html(mc_t('all_vehicles')); ?></a></li>
                    <li><a href="<?php echo esc_url($search_url); ?>"><?php echo esc_html(mc_t('search_for_me_btn')); ?></a></li>
                    <?php
                    $brands = get_terms(array('taxonomy' => 'mc_brand', 'hide_empty' => true, 'number' => 5));
                    if (!is_wp_error($brands) && !empty($brands)) :
                        foreach ($brands as $brand) : ?>
                            <li><a href="<?php echo esc_url(get_term_link($brand)); ?>"><?php echo esc_html($brand->name); ?></a></li>
                        <?php endforeach;
                    endif; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h3><?php echo esc_html($site_name); ?></h3>
                <ul>
                    <li><a href="<?php echo esc_url($exp_url); ?>"><?php echo esc_html(mc_t('expertise')); ?></a></li>
                    <li><a href="<?php echo esc_url($sell_url); ?>"><?php echo esc_html(mc_t('sell_car')); ?></a></li>
                    <li><a href="<?php echo esc_url($about_url); ?>"><?php echo esc_html(mc_t('about')); ?></a></li>
                    <li><a href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html(mc_t('contact')); ?></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3><?php echo esc_html(mc_t('contact')); ?></h3>
                <ul>
                    <?php if ($phone = mc_get_setting('contact_phone')) : ?>
                        <li><a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>" dir="ltr"><?php echo esc_html($phone); ?></a></li>
                    <?php endif; ?>
                    <?php if ($email = mc_get_setting('contact_email')) : ?>
                        <li><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
                    <?php endif; ?>
                    <?php if ($addr = mc_get_setting('address')) : ?>
                        <li><?php echo esc_html($addr); ?></li>
                    <?php endif; ?>
                    <?php if ($hours = mc_get_setting('business_hours')) : ?>
                        <li><?php echo esc_html($hours); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div>&copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html($site_name); ?>. <?php echo esc_html(mc_t('copyright')); ?>.</div>
            <nav class="footer-legal-nav" aria-label="<?php echo esc_attr(mc_t('legal_nav_label')); ?>">
                <a href="<?php echo esc_url($legal_url); ?>"><?php echo esc_html(mc_t('legal_notice')); ?></a>
                <span aria-hidden="true">·</span>
                <a href="<?php echo esc_url($privacy_url); ?>"><?php echo esc_html(mc_t('privacy')); ?></a>
            </nav>
        </div>
    </div>
</footer>

<?php
$wa_default_msg = $lang === 'ar' ? 'مرحبا، أريد معلومات عن سياراتكم' : 'Bonjour, je souhaite avoir des informations sur vos véhicules.';
$wa_url = mc_get_whatsapp_url($wa_default_msg);
if ($wa_url) : ?>
<div class="whatsapp-float">
    <a href="<?php echo esc_url($wa_url); ?>"
       target="_blank"
       rel="noopener noreferrer"
       class="whatsapp-float-btn"
       aria-label="<?php echo esc_attr(mc_t('contact_whatsapp')); ?>">
        <?php echo mc_icon('whatsapp'); ?>
        <span class="whatsapp-tooltip"><?php echo esc_html($lang === 'ar' ? 'تواصل معنا' : 'Conseiller WhatsApp'); ?></span>
    </a>
</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
