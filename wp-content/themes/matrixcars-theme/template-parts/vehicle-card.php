<?php
$vehicle = $args['vehicle'] ?? null;
if (!$vehicle) {
    return;
}

$post_id    = $vehicle->ID;
$visibility = get_post_meta($post_id, '_mc_visibility', true);
if (in_array($visibility, array('hide_from_listings', 'detail_only'), true)) {
    return;
}

$specs      = mc_get_vehicle_specs($post_id);
$featured   = get_post_meta($post_id, '_mc_featured', true) === '1';
$status     = $specs['status'] ?: 'available';
$permalink  = get_permalink($post_id);
$title_text = trim($specs['brand'] . ' ' . $specs['model']);
if ($title_text === '') {
    $title_text = get_the_title($post_id);
}
$price_str  = mc_vehicle_price($post_id);
?>
<article class="vehicle-card" data-reveal>
    <a href="<?php echo esc_url($permalink); ?>" class="vehicle-card-image" aria-label="<?php echo esc_attr($title_text); ?>">
        <?php if (has_post_thumbnail($post_id)) : ?>
            <?php echo get_the_post_thumbnail($post_id, 'mc_vehicle_card', array(
                'alt'     => esc_attr(trim($title_text . ' ' . $specs['version'])),
                'loading' => 'lazy',
            )); ?>
        <?php else : ?>
            <div class="vehicle-card-placeholder">
                <?php echo mc_icon('car'); ?>
            </div>
        <?php endif; ?>

        <div class="vehicle-badges">
            <?php if ($featured) : ?>
                <span class="badge badge-featured"><?php echo esc_html(mc_t('featured')); ?></span>
            <?php else : ?>
                <span></span>
            <?php endif; ?>
            <span class="badge badge-status-<?php echo esc_attr($status); ?>">
                <?php echo esc_html(mc_vehicle_status_label($status)); ?>
            </span>
        </div>
    </a>

    <div class="vehicle-card-body">
        <?php if ($specs['city']) : ?>
            <div class="vehicle-card-kicker"><?php echo esc_html($specs['city']); ?></div>
        <?php endif; ?>

        <h3 class="vehicle-card-title">
            <a href="<?php echo esc_url($permalink); ?>">
                <?php echo esc_html($title_text); ?>
            </a>
        </h3>

        <?php if ($specs['version']) : ?>
            <div class="vehicle-card-version"><?php echo esc_html($specs['version']); ?></div>
        <?php endif; ?>

        <div class="vehicle-card-specs">
            <?php if ($specs['year']) : ?>
                <div class="spec-item" title="<?php echo esc_attr(mc_t('year')); ?>">
                    <?php echo mc_icon('calendar'); ?>
                    <strong><?php echo esc_html($specs['year']); ?></strong>
                </div>
            <?php endif; ?>

            <?php if ($specs['mileage'] !== '') : ?>
                <div class="spec-item" title="<?php echo esc_attr(mc_t('mileage')); ?>">
                    <?php echo mc_icon('gauge'); ?>
                    <strong><?php echo esc_html(mc_format_number($specs['mileage']) . ' ' . mc_t('km')); ?></strong>
                </div>
            <?php endif; ?>

            <?php if ($specs['fuel']) : ?>
                <div class="spec-item" title="<?php echo esc_attr(mc_t('fuel')); ?>">
                    <?php echo mc_icon('fuel'); ?>
                    <strong><?php echo esc_html($specs['fuel']); ?></strong>
                </div>
            <?php endif; ?>

            <?php if ($specs['transmission']) : ?>
                <div class="spec-item" title="<?php echo esc_attr(mc_t('transmission')); ?>">
                    <?php echo mc_icon('gear'); ?>
                    <strong><?php echo esc_html($specs['transmission']); ?></strong>
                </div>
            <?php endif; ?>
        </div>

        <div class="vehicle-card-footer">
            <div class="vehicle-price">
                <?php echo $price_str ? esc_html($price_str) : esc_html(mc_t('contact')); ?>
            </div>
            <a href="<?php echo esc_url($permalink); ?>" class="btn-details">
                <span><?php echo esc_html(mc_t('view_details')); ?></span>
                <?php echo mc_icon('arrow-right'); ?>
            </a>
        </div>
    </div>
</article>
