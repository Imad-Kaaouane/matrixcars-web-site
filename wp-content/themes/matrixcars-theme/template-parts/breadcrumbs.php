<?php
$items = $args['items'] ?? array();
if (empty($items)) {
    return;
}
$lang = mc_get_current_lang();
?>
<nav class="breadcrumbs" aria-label="<?php echo esc_attr($lang === 'ar' ? 'مسار التنقل' : 'Fil d\'Ariane'); ?>">
    <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(mc_t('home')); ?></a>
    <?php foreach ($items as $item) : ?>
        <span class="sep" aria-hidden="true">/</span>
        <?php if (!empty($item['url'])) : ?>
            <a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
        <?php else : ?>
            <span class="current" aria-current="page"><?php echo esc_html($item['label']); ?></span>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
