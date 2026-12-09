<!-- 404.php -->
<?php get_header(); ?>
<div class="error-404">
    <div>
        <div class="code">404</div>
        <h1><?php echo mc_get_current_lang() === 'ar' ? 'الصفحة غير موجودة' : 'Page introuvable'; ?></h1>
        <p><?php echo mc_get_current_lang() === 'ar' ? 'الصفحة التي تبحث عنها غير موجودة أو تم نقلها' : 'La page que vous recherchez n\'existe pas ou a été déplacée'; ?></p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary"><?php echo esc_html(mc_t('home')); ?></a>
    </div>
</div>
<?php get_footer(); ?>