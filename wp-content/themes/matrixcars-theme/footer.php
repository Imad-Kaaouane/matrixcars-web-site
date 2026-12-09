<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="site-logo">
                    <span class="logo-mark">M</span>
                    <span><?php echo esc_html(mc_get_setting('site_name', 'MatrixCars')); ?></span>
                </div>
                <p>
                    <?php 
                    $lang = mc_get_current_lang();
                    echo $lang === 'ar' 
                        ? 'منصة مغربية متخصصة في بيع وشراء السيارات بجودة عالية وثقة.'
                        : 'Plateforme marocaine dédiée à la vente et à l\'achat de véhicules premium en toute confiance.';
                    ?>
                </p>
                <div class="social-links">
                    <?php if ($fb = mc_get_setting('facebook')): ?>
                        <a href="<?php echo esc_url($fb); ?>" target="_blank" rel="noopener">f</a>
                    <?php endif; ?>
                    <?php if ($ig = mc_get_setting('instagram')): ?>
                        <a href="<?php echo esc_url($ig); ?>" target="_blank" rel="noopener">ig</a>
                    <?php endif; ?>
                    <?php if ($yt = mc_get_setting('youtube')): ?>
                        <a href="<?php echo esc_url($yt); ?>" target="_blank" rel="noopener">yt</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-col">
                <h4><?php echo esc_html(mc_t('buy_car')); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/vehicles/')); ?>"><?php echo esc_html(mc_t('all_vehicles')); ?></a></li>
                    <?php 
                    $brands = get_terms(['taxonomy' => 'mc_brand', 'hide_empty' => true, 'number' => 5]);
                    if (!is_wp_error($brands)) :
                        foreach ($brands as $brand) : ?>
                            <li><a href="<?php echo esc_url(get_term_link($brand)); ?>"><?php echo esc_html($brand->name); ?></a></li>
                        <?php endforeach;
                    endif; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h4><?php echo esc_html(mc_t('contact')); ?></h4>
                <ul>
                    <?php if ($email = mc_get_setting('contact_email')): ?>
                        <li><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
                    <?php endif; ?>
                    <?php if ($phone = mc_get_setting('contact_phone')): ?>
                        <li><a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a></li>
                    <?php endif; ?>
                    <?php if ($addr = mc_get_setting('address')): ?>
                        <li><?php echo esc_html($addr); ?></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h4>MatrixCars</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/our-expertise/')); ?>"><?php echo esc_html(mc_t('expertise')); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>"><?php echo esc_html(mc_t('about')); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/sell-your-car/')); ?>"><?php echo esc_html(mc_t('sell_car')); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo esc_html(mc_t('contact')); ?></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div>© <?php echo date('Y'); ?> <?php echo esc_html(mc_get_setting('site_name', 'MatrixCars')); ?>. <?php echo esc_html(mc_t('copyright')); ?>.</div>
            <div>
                <a href="#"><?php echo esc_html(mc_t('privacy')); ?></a> · 
                <a href="#"><?php echo esc_html(mc_t('terms')); ?></a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
<!-- Bouton WhatsApp Floating -->
<?php 
$whatsapp_number = mc_get_setting('whatsapp');
if ($whatsapp_number) : 
    $whatsapp_url = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp_number);
    $whatsapp_message = urlencode(mc_get_current_lang() === 'ar' ? 'مرحبا، أريد معلومات عن سياراتكم' : 'Bonjour, je souhaite avoir des informations sur vos véhicules');
?>
<div class="whatsapp-float" id="whatsappFloat">
    <a href="<?php echo esc_url($whatsapp_url); ?>?text=<?php echo $whatsapp_message; ?>" 
       target="_blank" 
       rel="noopener" 
       class="whatsapp-float-btn"
       aria-label="Contacter via WhatsApp">
        <span class="whatsapp-icon">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </span>
        <span class="whatsapp-tooltip"><?php echo esc_html(mc_get_current_lang() === 'ar' ? 'تواصل معنا' : 'Contactez-nous'); ?></span>
        <span class="whatsapp-pulse"></span>
    </a>
</div>
<?php endif; ?>
</body>
</html>