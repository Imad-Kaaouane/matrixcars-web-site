<?php
$lang       = mc_get_current_lang();
$search_url = mc_get_page_url('page-search-car.php', 'recherchez-moi-une-voiture');
$sell_url   = mc_get_page_url('page-sell-your-car.php', 'sell-your-car');
?>
<section class="mc-section mc-section--stone">
    <div class="container">
        <div class="mc-promo-split" data-reveal>
            <div class="mc-promo-split__body">
                <span class="mc-eyebrow">
                    <?php echo esc_html($lang === 'ar' ? 'خدمة الكونسيرج' : 'Conciergerie MatrixCars'); ?>
                </span>
                <h2><?php echo esc_html(mc_t('search_for_me_title')); ?></h2>
                <p><?php echo esc_html(mc_t('search_for_me_desc')); ?></p>
                <div class="mc-promo-split__actions">
                    <a href="<?php echo esc_url($search_url); ?>" class="btn btn-primary">
                        <?php echo esc_html(mc_t('search_for_me_btn')); ?>
                        <?php echo mc_icon('arrow-right'); ?>
                    </a>
                    <a href="<?php echo esc_url($sell_url); ?>" class="btn btn-secondary">
                        <?php echo esc_html(mc_t('sell_car')); ?>
                    </a>
                </div>
            </div>
            <div class="mc-promo-split__media">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/showroom-about.jpg'); ?>"
                     alt="<?php echo esc_attr($lang === 'ar' ? 'صالة عرض MatrixCars' : 'Atelier et showroom MatrixCars'); ?>"
                     loading="lazy">
            </div>
        </div>
    </div>
</section>
