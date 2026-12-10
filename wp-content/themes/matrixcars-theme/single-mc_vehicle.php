<?php
get_header();

if (have_posts()) :
    the_post();
endif;

$lang         = mc_get_current_lang();
$post_id      = get_the_ID();
$specs        = mc_get_vehicle_specs($post_id);
$gallery_ids  = mc_get_vehicle_gallery_ids($post_id);
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');
$contact_url  = mc_get_page_url('page-contact.php', 'contact');
$exp_url      = mc_get_page_url('page-our-expertise.php', 'our-expertise');

$breadcrumb_items = array(
    array('label' => mc_t('buy_car'), 'url' => $vehicles_url),
);
$brand_terms = get_the_terms($post_id, 'mc_brand');
if (!is_wp_error($brand_terms) && !empty($brand_terms)) {
    $brand_link = get_term_link($brand_terms[0]);
    if (!is_wp_error($brand_link)) {
        $breadcrumb_items[] = array('label' => $brand_terms[0]->name, 'url' => $brand_link);
    }
}
$breadcrumb_items[] = array('label' => get_the_title());

$gallery_urls = array();
foreach ($gallery_ids as $gid) {
    $url = wp_get_attachment_image_url($gid, 'mc_vehicle_large');
    if ($url) {
        $gallery_urls[] = $url;
    }
}
?>

<div class="vehicle-detail container">
    <?php get_template_part('template-parts/breadcrumbs', null, array('items' => $breadcrumb_items)); ?>

    <div class="vehicle-detail-header">
        <div class="vehicle-detail-title">
            <h1><?php the_title(); ?></h1>
            <div class="vehicle-detail-meta">
                <?php if ($specs['brand']) : ?><span><?php echo esc_html($specs['brand']); ?></span><?php endif; ?>
                <?php if ($specs['model']) : ?><span aria-hidden="true">·</span><span><?php echo esc_html($specs['model']); ?></span><?php endif; ?>
                <?php if ($specs['version']) : ?><span aria-hidden="true">·</span><span><?php echo esc_html($specs['version']); ?></span><?php endif; ?>
                <?php if ($specs['year']) : ?><span aria-hidden="true">·</span><span><?php echo esc_html($specs['year']); ?></span><?php endif; ?>
                <?php if ($specs['city']) : ?><span aria-hidden="true">·</span><span><?php echo esc_html($specs['city']); ?></span><?php endif; ?>
                <span class="badge badge-status-<?php echo esc_attr($specs['status']); ?>">
                    <?php echo esc_html(mc_vehicle_status_label($specs['status'])); ?>
                </span>
            </div>
        </div>

        <div class="vehicle-detail-price">
            <?php
            $price_html = mc_vehicle_price_html($post_id);
            echo $price_html !== '' ? $price_html : esc_html(mc_t('contact'));
            ?>
            <small><?php echo esc_html(mc_t('ttc')); ?></small>
        </div>
    </div>

    <div class="vehicle-detail-grid">
        <div>
            <?php if (!empty($gallery_ids)) : ?>
                <div class="gallery" id="vehicleGallery">
                    <div class="gallery-main">
                        <?php echo wp_get_attachment_image($gallery_ids[0], 'mc_vehicle_large', false, array(
                            'id'  => 'galleryMain',
                            'alt' => esc_attr(get_the_title()),
                        )); ?>

                        <span class="gallery-counter" id="galleryCounter">
                            1 / <?php echo count($gallery_ids); ?>
                        </span>

                        <button type="button" class="gallery-expand" id="galleryExpand" aria-label="<?php echo esc_attr(mc_t('open_gallery')); ?>">
                            <?php echo mc_icon('expand'); ?>
                        </button>

                        <?php if (count($gallery_ids) > 1) : ?>
                            <button type="button" class="gallery-nav prev" data-dir="prev" aria-label="<?php echo esc_attr(mc_t('previous')); ?>">
                                <?php echo mc_icon('chevron-left'); ?>
                            </button>
                            <button type="button" class="gallery-nav next" data-dir="next" aria-label="<?php echo esc_attr(mc_t('next')); ?>">
                                <?php echo mc_icon('chevron-right'); ?>
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php if (count($gallery_ids) > 1) : ?>
                        <div class="gallery-thumbs">
                            <?php foreach ($gallery_ids as $i => $id) : ?>
                                <button type="button"
                                        class="gallery-thumb <?php echo $i === 0 ? 'active' : ''; ?>"
                                        data-index="<?php echo esc_attr($i); ?>"
                                        aria-label="<?php echo esc_attr(sprintf('%s %d', get_the_title(), $i + 1)); ?>">
                                    <?php echo wp_get_attachment_image($id, 'mc_vehicle_thumb', false, array('loading' => 'lazy')); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <script>
                    window.mcGallery = <?php echo wp_json_encode($gallery_urls); ?>;
                </script>
            <?php else : ?>
                <div class="gallery">
                    <div class="gallery-main" style="display:flex;align-items:center;justify-content:center;background:var(--mc-stone);color:var(--mc-ink-muted);">
                        <div style="text-align:center;">
                            <?php echo mc_icon('car'); ?>
                            <p style="margin-top:10px;font-size:0.92rem;">
                                <?php echo esc_html($lang === 'ar' ? 'لا توجد صور متاحة حالياً' : 'Aucune image disponible pour ce véhicule'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php
            $raw_content = trim(get_the_content());
            if ($raw_content !== '') : ?>
                <div class="vehicle-description">
                    <h2><?php echo esc_html(mc_t('description')); ?></h2>
                    <?php the_content(); ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="vehicle-info-panel" aria-label="<?php echo esc_attr(mc_t('specifications')); ?>">
            <h2><?php echo esc_html(mc_t('specifications')); ?></h2>
            <div class="specs-table">
                <?php
                $spec_labels = array(
                    'brand'        => mc_t('brand'),
                    'model'        => mc_t('model'),
                    'version'      => mc_t('version'),
                    'year'         => mc_t('year'),
                    'mileage'      => mc_t('mileage'),
                    'fuel'         => mc_t('fuel'),
                    'transmission' => mc_t('transmission'),
                    'body_type'    => mc_t('body_type'),
                    'engine'       => mc_t('engine'),
                    'power'        => mc_t('power'),
                    'doors'        => mc_t('doors'),
                    'color'        => mc_t('color'),
                    'city'         => mc_t('city'),
                );
                foreach ($spec_labels as $key => $label) :
                    $val = $specs[$key] ?? '';
                    if ($val === '' || $val === null) {
                        continue;
                    }
                    if ($key === 'mileage') {
                        $val_html = mc_format_quantity_html($val, mc_t('km'));
                    } elseif (in_array($key, array('year', 'doors', 'engine', 'power'), true)) {
                        $val_html = '<bdi dir="ltr" class="mc-num">' . esc_html($val) . '</bdi>';
                    } else {
                        $val_html = esc_html($val);
                    }
                    ?>
                    <div class="specs-table-row">
                        <span class="label"><?php echo esc_html($label); ?></span>
                        <span class="value"><?php echo $val_html; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mc-trust-callout">
                <?php echo mc_icon('shield'); ?>
                <div>
                    <strong><?php echo esc_html(mc_t('certified_130')); ?></strong><br>
                    <a href="<?php echo esc_url($exp_url); ?>" style="color:var(--mc-accent);font-weight:600;">
                        <?php echo esc_html(mc_t('expertise_section_link')); ?>
                    </a>
                </div>
            </div>

            <div class="contact-actions">
                <?php
                $wa_msg = ($lang === 'ar' ? 'مرحبا، أنا مهتم بسيارة: ' : 'Bonjour, je suis intéressé(e) par le véhicule : ') . get_the_title() . ' (' . get_permalink($post_id) . ')';
                $wa_url = mc_get_whatsapp_url($wa_msg);
                if ($wa_url) : ?>
                    <a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
                        <?php echo mc_icon('whatsapp'); ?>
                        <?php echo esc_html(mc_t('contact_whatsapp')); ?>
                    </a>
                <?php endif; ?>

                <?php if ($phone = mc_get_setting('contact_phone')) : ?>
                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>" class="btn btn-dark">
                        <?php echo mc_icon('phone'); ?>
                        <?php echo esc_html(mc_t('contact_phone')); ?> · <?php echo esc_html($phone); ?>
                    </a>
                <?php endif; ?>

                <a href="<?php echo esc_url($contact_url); ?>" class="btn btn-outline">
                    <?php echo mc_icon('mail'); ?>
                    <?php echo esc_html(mc_t('contact')); ?>
                </a>
            </div>
        </aside>
    </div>

    <?php
    $related = mc_get_related_vehicles($post_id, 3);
    if (!empty($related)) : ?>
        <section style="margin-top: clamp(56px, 7vw, 96px);">
            <div class="mc-section-head">
                <div class="mc-section-head__text">
                    <span class="mc-eyebrow"><?php echo esc_html($lang === 'ar' ? 'مقترحات' : 'Poursuivre la découverte'); ?></span>
                    <h2 class="mc-section-head__title"><?php echo esc_html(mc_t('related_vehicles')); ?></h2>
                </div>
                <a href="<?php echo esc_url($vehicles_url); ?>" class="btn btn-outline btn-sm">
                    <?php echo esc_html(mc_t('back_to_catalogue')); ?>
                </a>
            </div>
            <div class="vehicles-grid">
                <?php foreach ($related as $vehicle) :
                    get_template_part('template-parts/vehicle-card', null, array('vehicle' => $vehicle));
                endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php if (!empty($gallery_urls)) : ?>
<div class="mc-lightbox" id="mcLightbox" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr(get_the_title()); ?>">
    <button type="button" class="mc-lightbox__close" id="lightboxClose" aria-label="<?php echo esc_attr(mc_t('close')); ?>">
        <?php echo mc_icon('x'); ?>
    </button>
    <?php if (count($gallery_urls) > 1) : ?>
        <button type="button" class="mc-lightbox__nav prev" id="lightboxPrev" aria-label="<?php echo esc_attr(mc_t('previous')); ?>">
            <?php echo mc_icon('chevron-left'); ?>
        </button>
    <?php endif; ?>
    <img src="" alt="<?php echo esc_attr(get_the_title()); ?>" class="mc-lightbox__img" id="lightboxImg">
    <?php if (count($gallery_urls) > 1) : ?>
        <button type="button" class="mc-lightbox__nav next" id="lightboxNext" aria-label="<?php echo esc_attr(mc_t('next')); ?>">
            <?php echo mc_icon('chevron-right'); ?>
        </button>
    <?php endif; ?>
    <div class="mc-lightbox__caption" id="lightboxCaption"></div>
</div>
<?php endif; ?>

<?php get_footer(); ?>
