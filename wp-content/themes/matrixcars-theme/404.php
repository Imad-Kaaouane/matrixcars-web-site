<?php
get_header();
$lang         = mc_get_current_lang();
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');
?>

<div class="error-404">
    <div>
        <div class="code">404</div>
        <h1><?php echo esc_html($lang === 'ar' ? 'الصفحة غير موجودة' : 'Page introuvable'); ?></h1>
        <p>
            <?php echo esc_html($lang === 'ar'
                ? 'الصفحة التي تبحث عنها غير موجودة أو تم نقلها.'
                : 'La page que vous recherchez n\'existe pas ou a été déplacée.'); ?>
        </p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                <?php echo esc_html(mc_t('home')); ?>
            </a>
            <a href="<?php echo esc_url($vehicles_url); ?>" class="btn btn-outline">
                <?php echo esc_html(mc_t('explore_vehicles')); ?>
            </a>
        </div>
    </div>
</div>

<?php get_footer(); ?>
