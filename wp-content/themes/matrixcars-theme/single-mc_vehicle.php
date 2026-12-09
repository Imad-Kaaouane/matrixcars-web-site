<?php get_header(); 

$post_id = get_the_ID();
$specs = mc_get_vehicle_specs($post_id);
$gallery_ids = [];
$thumb_id = get_post_thumbnail_id($post_id);
if ($thumb_id) $gallery_ids[] = $thumb_id;

// Get gallery from ACF or meta
$gallery_meta = get_post_meta($post_id, '_mc_gallery', true);
if ($gallery_meta) {
    $extra = array_filter(array_map('intval', explode(',', $gallery_meta)));
    $gallery_ids = array_merge($gallery_ids, $extra);
}
$gallery_ids = array_unique($gallery_ids);
?>

<div class="vehicle-detail container">
    <div class="vehicle-detail-header">
        <div class="vehicle-detail-title">
            <h1><?php the_title(); ?></h1>
            <div class="vehicle-detail-meta">
                <?php if ($specs['brand']) : ?><span><?php echo esc_html($specs['brand']); ?></span><?php endif; ?>
                <?php if ($specs['model']) : ?><span>· <?php echo esc_html($specs['model']); ?></span><?php endif; ?>
                <?php if ($specs['version']) : ?><span>· <?php echo esc_html($specs['version']); ?></span><?php endif; ?>
                <?php if ($specs['year']) : ?><span>· <?php echo esc_html($specs['year']); ?></span><?php endif; ?>
                <span class="badge badge-status-<?php echo esc_attr($specs['status']); ?>" style="padding: 4px 10px; font-size: 0.75rem;">
                    <?php echo esc_html(mc_vehicle_status_label($specs['status'])); ?>
                </span>
            </div>
        </div>
        <div class="vehicle-detail-price">
            <?php echo esc_html(mc_vehicle_price($post_id)); ?>
            <small>TTC</small>
        </div>
    </div>

    <div class="vehicle-detail-grid">
        <div>
            <?php if (!empty($gallery_ids)) : ?>
                <div class="gallery" id="vehicleGallery">
                    <div class="gallery-main">
                        <?php echo wp_get_attachment_image($gallery_ids[0], 'mc_vehicle_large', false, ['id' => 'galleryMain']); ?>
                        <button class="gallery-nav prev" data-dir="prev"><?php echo mc_icon('chevron-left'); ?></button>
                        <button class="gallery-nav next" data-dir="next"><?php echo mc_icon('chevron-right'); ?></button>
                    </div>
                    <?php if (count($gallery_ids) > 1) : ?>
                        <div class="gallery-thumbs">
                            <?php foreach ($gallery_ids as $i => $id) : ?>
                                <div class="gallery-thumb <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>">
                                    <?php echo wp_get_attachment_image($id, 'mc_vehicle_thumb'); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <script>
                    window.mcGallery = <?php echo json_encode(array_map(function($id) { 
                        return wp_get_attachment_image_url($id, 'mc_vehicle_large'); 
                    }, $gallery_ids)); ?>;
                </script>
            <?php else : ?>
                <div class="gallery">
                    <div class="gallery-main" style="display:flex;align-items:center;justify-content:center;min-height:400px;background:var(--light-bg);color:var(--steel);">
                        <div style="text-align:center;">
                            <?php echo mc_icon('car'); ?>
                            <p style="margin-top:12px;"><?php echo mc_get_current_lang() === 'ar' ? 'لا توجد صور' : 'Aucune image disponible'; ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (get_the_content()) : ?>
                <div class="vehicle-description">
                    <h2><?php echo esc_html(mc_t('description')); ?></h2>
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="vehicle-info-panel">
            <h3 style="margin-bottom: 20px;"><?php echo esc_html(mc_t('specifications')); ?></h3>
            <div class="specs-table">
                <?php 
                $spec_labels = [
                    'brand' => mc_t('brand'),
                    'model' => mc_t('model'),
                    'version' => mc_t('version'),
                    'year' => mc_t('year'),
                    'mileage' => mc_t('mileage'),
                    'fuel' => mc_t('fuel'),
                    'transmission' => mc_t('transmission'),
                    'body_type' => mc_t('body_type'),
                    'city' => mc_t('city'),
                    'color' => mc_t('color'),
                    'engine' => mc_t('engine'),
                    'power' => mc_t('power'),
                    'doors' => mc_t('doors'),
                ];
                foreach ($spec_labels as $key => $label) : 
                    $val = $specs[$key] ?? '';
                    if (!$val) continue;
                    if ($key === 'mileage') $val = mc_format_number($val) . ' km';
                    ?>
                    <div class="specs-table-row">
                        <span class="label"><?php echo esc_html($label); ?></span>
                        <span class="value"><?php echo esc_html($val); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="contact-actions">
                <?php if ($wa = mc_get_setting('whatsapp')) : 
                    $msg = urlencode((mc_get_current_lang() === 'ar' ? 'مرحبا، أنا مهتم بسيارة: ' : 'Bonjour, je suis intéressé(e) par le véhicule : ') . get_the_title());
                ?>
                    <a href="https://wa.me/<?php echo esc_attr($wa); ?>?text=<?php echo $msg; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">
                        <?php echo mc_icon('whatsapp'); ?>
                        <?php echo esc_html(mc_t('contact_whatsapp')); ?>
                    </a>
                <?php endif; ?>
                <?php if ($phone = mc_get_setting('contact_phone')) : ?>
                    <a href="tel:<?php echo esc_attr($phone); ?>" class="btn btn-dark">
                        <?php echo mc_icon('phone'); ?>
                        <?php echo esc_html(mc_t('contact_phone')); ?>
                    </a>
                <?php endif; ?>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-outline">
                    <?php echo mc_icon('mail'); ?>
                    <?php echo esc_html(mc_t('contact')); ?>
                </a>
            </div>
        </aside>
    </div>

    <?php 
    $related = mc_get_related_vehicles($post_id, 3);
    if (!empty($related)) : ?>
        <section style="margin-top: 80px;">
            <h2 class="section-title"><?php echo esc_html(mc_t('related_vehicles')); ?></h2>
            <div class="vehicles-grid">
                <?php foreach ($related as $vehicle) : 
                    get_template_part('template-parts/vehicle-card', null, ['vehicle' => $vehicle]);
                endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php get_footer(); ?>