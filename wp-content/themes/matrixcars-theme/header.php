<?php
$lang         = mc_get_current_lang();
$site_name    = mc_get_setting('site_name', 'MatrixCars');
$logo         = mc_get_setting('logo_url');
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');
$search_url   = mc_get_page_url('page-search-car.php', 'recherchez-moi-une-voiture');
$sell_url     = mc_get_page_url('page-sell-your-car.php', 'sell-your-car');
$exp_url      = mc_get_page_url('page-our-expertise.php', 'our-expertise');
$about_url    = mc_get_page_url('page-about-us.php', 'about-us');
$contact_url  = mc_get_page_url('page-contact.php', 'contact');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="<?php echo $lang === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0B0D10">
    <script>document.documentElement.classList.add('mc-js');</script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php echo esc_html(mc_t('skip_to_content')); ?></a>

<header class="site-header" id="siteHeader">
    <div class="container">
        <div class="header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" aria-label="<?php echo esc_attr($site_name); ?>">
                <?php if ($logo) : ?>
                    <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($site_name); ?>">
                <?php else : ?>
                    <span class="logo-mark" aria-hidden="true">M</span>
                <?php endif; ?>
                <span><?php echo esc_html($site_name); ?></span>
            </a>

            <nav class="main-nav" id="mainNav" aria-label="<?php echo esc_attr($lang === 'ar' ? 'التنقل الرئيسي' : 'Navigation principale'); ?>">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo is_front_page() ? 'current' : ''; ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php echo esc_html(mc_t('home')); ?></a>
                <a href="<?php echo esc_url($vehicles_url); ?>" class="<?php echo (is_post_type_archive('mc_vehicle') || is_singular('mc_vehicle') || is_page_template('page-vehicles.php') || is_tax()) ? 'current' : ''; ?>"<?php echo (is_post_type_archive('mc_vehicle') || is_page_template('page-vehicles.php')) ? ' aria-current="page"' : ''; ?>><?php echo esc_html(mc_t('buy_car')); ?></a>
                <a href="<?php echo esc_url($search_url); ?>" class="<?php echo is_page_template('page-search-car.php') ? 'current' : ''; ?>"<?php echo is_page_template('page-search-car.php') ? ' aria-current="page"' : ''; ?>><?php echo esc_html(mc_t('search_for_me_btn')); ?></a>
                <a href="<?php echo esc_url($exp_url); ?>" class="<?php echo is_page_template('page-our-expertise.php') ? 'current' : ''; ?>"<?php echo is_page_template('page-our-expertise.php') ? ' aria-current="page"' : ''; ?>><?php echo esc_html(mc_t('expertise')); ?></a>
                <a href="<?php echo esc_url($about_url); ?>" class="<?php echo is_page_template('page-about-us.php') ? 'current' : ''; ?>"<?php echo is_page_template('page-about-us.php') ? ' aria-current="page"' : ''; ?>><?php echo esc_html(mc_t('about')); ?></a>
                <a href="<?php echo esc_url($contact_url); ?>" class="<?php echo is_page_template('page-contact.php') ? 'current' : ''; ?>"<?php echo is_page_template('page-contact.php') ? ' aria-current="page"' : ''; ?>><?php echo esc_html(mc_t('contact')); ?></a>
                <a href="<?php echo esc_url($sell_url); ?>" class="btn btn-primary mobile-nav-cta"><?php echo esc_html(mc_t('sell_car')); ?></a>
            </nav>

            <div class="header-actions">
                <div class="lang-switcher" role="group" aria-label="<?php echo esc_attr($lang === 'ar' ? 'تغيير اللغة' : 'Choix de langue'); ?>">
                    <button type="button" data-lang="fr" class="<?php echo $lang === 'fr' ? 'active' : ''; ?>" aria-pressed="<?php echo $lang === 'fr' ? 'true' : 'false'; ?>">FR</button>
                    <button type="button" data-lang="ar" class="<?php echo $lang === 'ar' ? 'active' : ''; ?>" aria-pressed="<?php echo $lang === 'ar' ? 'true' : 'false'; ?>">العربية</button>
                </div>

                <a href="<?php echo esc_url($sell_url); ?>" class="btn btn-primary btn-sm header-cta">
                    <?php echo esc_html(mc_t('sell_car')); ?>
                </a>

                <button type="button" class="mobile-toggle" id="mobileToggle" aria-label="<?php echo esc_attr($lang === 'ar' ? 'القائمة' : 'Menu'); ?>" aria-expanded="false" aria-controls="mainNav">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </div>
</header>

<main id="main-content">
