<?php
$vehicle = $args['vehicle'] ?? null;
if (!$vehicle) return;

$post_id = $vehicle->ID;
$specs = mc_get_vehicle_specs($post_id);
$featured = get_post_meta($post_id, '_mc_featured', true) === '1';
$status = $specs['status'] ?: 'available';
$visibility = get_post_meta($post_id, '_mc_visibility', true);

// Respect visibility rules
if ($visibility === 'hide_from_listings') return;
?>

<article class="vehicle-card">
    <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="vehicle-card-image">
        <?php if (has_post_thumbnail($post_id)) : ?>
            <?php echo get_the_post_thumbnail($post_id, 'mc_vehicle_card'); ?>
        <?php else : ?>
            <div style="width:100%;height:100%;background:var(--light-bg);display:flex;align-items:center;justify-content:center;color:var(--steel);">
                <?php echo mc_icon('car'); ?>
            </div>
        <?php endif; ?>
        <div class="vehicle-badges">
            <?php if ($featured) : ?>
                <span class="badge badge-featured"><?php echo esc_html(mc_t('featured')); ?></span>
            <?php endif; ?>
            <span class="badge badge-status-<?php echo esc_attr($status); ?>">
                <?php echo esc_html(mc_vehicle_status_label($status)); ?>
            </span>
        </div>
    </a>

    <div class="vehicle-card-body">
        <h3 class="vehicle-card-title">
            <a href="<?php echo esc_url(get_permalink($post_id)); ?>">
                <?php echo esc_html($specs['brand'] . ' ' . $specs['model']); ?>
            </a>
        </h3>
        <?php if ($specs['version']) : ?>
            <div class="vehicle-card-version"><?php echo esc_html($specs['version']); ?></div>
        <?php endif; ?>

        <div class="vehicle-card-specs">
            <?php if ($specs['year']) : ?>
                <div class="spec-item">
                    <?php echo mc_icon('calendar'); ?>
                    <strong><?php echo esc_html($specs['year']); ?></strong>
                </div>
            <?php endif; ?>
            <?php if ($specs['mileage']) : ?>
                <div class="spec-item">
                    <?php echo mc_icon('gauge'); ?>
                    <strong><?php echo esc_html(mc_format_number($specs['mileage'])); ?> km</strong>
                </div>
            <?php endif; ?>
            <?php if ($specs['fuel']) : ?>
                <div class="spec-item">
                    <?php echo mc_icon('fuel'); ?>
                    <strong><?php echo esc_html($specs['fuel']); ?></strong>
                </div>
            <?php endif; ?>
            <?php if ($specs['transmission']) : ?>
                <div class="spec-item">
                    <?php echo mc_icon('gear'); ?>
                    <strong><?php echo esc_html($specs['transmission']); ?></strong>
                </div>
            <?php endif; ?>
        </div>

        <div class="vehicle-card-footer">
            <div class="vehicle-price">
                <?php echo esc_html(mc_vehicle_price($post_id)); ?>
            </div>
            <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="btn-details">
                <?php echo esc_html(mc_t('view_details')); ?>
            </a>
        </div>
    </div>
</article>