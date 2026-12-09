<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header <?php echo is_front_page() ? '' : 'solid'; ?>" id="siteHeader">
    <div class="container">
        <div class="header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                <?php 
                $logo = mc_get_setting('logo_url');
                if ($logo) : ?>
                    <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(mc_get_setting('site_name', 'MatrixCars')); ?>">
                <?php else : ?>
                    <span class="logo-mark">M</span>
                <?php endif; ?>
                <span><?php echo esc_html(mc_get_setting('site_name', 'MatrixCars')); ?></span>
            </a>

            <nav class="main-nav" id="mainNav">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo is_front_page() ? 'current' : ''; ?>"><?php echo esc_html(mc_t('home')); ?></a>
                <a href="<?php echo esc_url(home_url('/vehicles/')); ?>" class="<?php echo (is_post_type_archive('mc_vehicle') || is_singular('mc_vehicle') || is_page_template('page-vehicles.php')) ? 'current' : ''; ?>"><?php echo esc_html(mc_t('buy_car')); ?></a>
                <a href="<?php echo esc_url(home_url('/recherchez-moi-une-voiture/')); ?>" class="<?php echo is_page_template('page-search-car.php') ? 'current' : ''; ?>"><?php echo esc_html(mc_t('search_for_me_btn')); ?></a>
                <a href="<?php echo esc_url(home_url('/sell-your-car/')); ?>" class="<?php echo is_page_template('page-sell-your-car.php') ? 'current' : ''; ?>"><?php echo esc_html(mc_t('sell_car')); ?></a>
                <a href="<?php echo esc_url(home_url('/our-expertise/')); ?>" class="<?php echo is_page_template('page-our-expertise.php') ? 'current' : ''; ?>"><?php echo esc_html(mc_t('expertise')); ?></a>
                <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="<?php echo is_page_template('page-about-us.php') ? 'current' : ''; ?>"><?php echo esc_html(mc_t('about')); ?></a>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="<?php echo is_page_template('page-contact.php') ? 'current' : ''; ?>"><?php echo esc_html(mc_t('contact')); ?></a>
            </nav>

            <div class="header-actions">
                <div class="lang-switcher">
                    <button data-lang="fr" class="<?php echo mc_get_current_lang() === 'fr' ? 'active' : ''; ?>">FR</button>
                    <button data-lang="ar" class="<?php echo mc_get_current_lang() === 'ar' ? 'active' : ''; ?>">العربية</button>
                </div>
                <a href="<?php echo esc_url(home_url('/sell-your-car/')); ?>" class="btn btn-primary" style="padding: 10px 20px; font-size: 0.88rem;">
                    <?php echo esc_html(mc_t('sell_car')); ?>
                </a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </div>
</header>