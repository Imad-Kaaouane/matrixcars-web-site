<?php
/**
 * Shared Catalogue View used by page-vehicles.php and archive-mc_vehicle.php
 */
$vehicles_query = $args['query'] ?? null;
$filter_args    = $args['filter_args'] ?? array();
$form_action    = $args['form_action'] ?? mc_get_page_url('page-vehicles.php', 'vehicles');
$reset_url      = $args['reset_url'] ?? mc_get_page_url('page-vehicles.php', 'vehicles');
$paged          = $args['paged'] ?? 1;
$hide_tax       = $args['locked_tax'] ?? '';

if (!$vehicles_query) {
    return;
}

$lang = mc_get_current_lang();

// Build active filter chips
$active_chips = array();
$chip_labels  = array(
    's'            => mc_t('search'),
    'brand'        => mc_t('brand'),
    'model'        => mc_t('model'),
    'body_type'    => mc_t('body_type'),
    'transmission' => mc_t('transmission'),
    'fuel'         => mc_t('fuel'),
    'city'         => mc_t('city'),
    'status'       => mc_t('status'),
    'year_min'     => mc_t('year') . ' ' . mc_t('min'),
    'year_max'     => mc_t('year') . ' ' . mc_t('max'),
    'mileage_min'  => mc_t('mileage') . ' ' . mc_t('min'),
    'mileage_max'  => mc_t('mileage') . ' ' . mc_t('max'),
    'price_min'    => mc_t('price') . ' ' . mc_t('min'),
    'price_max'    => mc_t('price') . ' ' . mc_t('max'),
);
$tax_lookup = array(
    'brand'        => 'mc_brand',
    'model'        => 'mc_model',
    'body_type'    => 'mc_body_type',
    'transmission' => 'mc_transmission',
    'fuel'         => 'mc_fuel_type',
    'city'         => 'mc_city',
);

foreach ($chip_labels as $param => $label) {
    if (!empty($filter_args[$param])) {
        $raw_val = $filter_args[$param];
        $display = $raw_val;
        $html = esc_html($display);
        if (isset($tax_lookup[$param]) && is_numeric($raw_val)) {
            $term = get_term(intval($raw_val), $tax_lookup[$param]);
            if ($term && !is_wp_error($term)) {
                $display = $term->name;
                $html    = esc_html($display);
            }
        } elseif ($param === 'status') {
            $display = mc_vehicle_status_label($raw_val);
            $html    = esc_html($display);
        } elseif (in_array($param, array('price_min', 'price_max'), true)) {
            $display = mc_format_number($raw_val) . ' ' . mc_t('dh');
            $html    = mc_format_quantity_html($raw_val, mc_t('dh'));
        } elseif (in_array($param, array('mileage_min', 'mileage_max'), true)) {
            $display = mc_format_number($raw_val) . ' ' . mc_t('km');
            $html    = mc_format_quantity_html($raw_val, mc_t('km'));
        }
        $active_chips[] = array(
            'label'      => $label . ': ' . $display,
            'html'       => esc_html($label . ': ') . $html,
            'remove_url' => remove_query_arg($param),
        );
    }
}

$pagination_add_args = array_filter(array(
    's'            => $filter_args['s'] ?? '',
    'brand'        => $filter_args['brand'] ?? '',
    'model'        => $filter_args['model'] ?? '',
    'body_type'    => $filter_args['body_type'] ?? '',
    'fuel'         => $filter_args['fuel'] ?? '',
    'transmission' => $filter_args['transmission'] ?? '',
    'city'         => $filter_args['city'] ?? '',
    'price_min'    => $filter_args['price_min'] ?? '',
    'price_max'    => $filter_args['price_max'] ?? '',
    'mileage_min'  => $filter_args['mileage_min'] ?? '',
    'mileage_max'  => $filter_args['mileage_max'] ?? '',
    'year_min'     => $filter_args['year_min'] ?? '',
    'year_max'     => $filter_args['year_max'] ?? '',
    'status'       => $filter_args['status'] ?? '',
    'sort'         => ($filter_args['sort'] ?? 'newest') !== 'newest' ? $filter_args['sort'] : '',
));
?>

<div class="catalogue-layout container">
    <button type="button" class="mobile-filter-toggle" id="filterToggle" aria-expanded="false" aria-controls="filtersPanel">
        <?php echo mc_icon('filter'); ?>
        <span><?php echo esc_html(mc_t('filters')); ?></span>
    </button>

    <aside class="filters-panel" id="filtersPanel" aria-label="<?php echo esc_attr(mc_t('filters')); ?>">
        <div class="filters-panel__head">
            <h2><?php echo esc_html(mc_t('filters')); ?></h2>
            <?php if (!empty($active_chips)) : ?>
                <a href="<?php echo esc_url($reset_url); ?>" style="font-size:0.84rem;color:var(--mc-accent);font-weight:600;">
                    <?php echo esc_html(mc_t('clear_filters')); ?>
                </a>
            <?php endif; ?>
        </div>

        <form method="get" action="<?php echo esc_url($form_action); ?>" id="filtersForm">
            <div class="filter-group">
                <label for="filterKeyword"><?php echo esc_html(mc_t('search')); ?></label>
                <input id="filterKeyword"
                       type="text"
                       name="s"
                       placeholder="<?php echo esc_attr(mc_t('search_placeholder')); ?>"
                       value="<?php echo esc_attr($filter_args['s'] ?? ''); ?>">
            </div>

            <?php if ($hide_tax !== 'mc_brand') : ?>
            <div class="filter-group">
                <label for="filterBrand"><?php echo esc_html(mc_t('brand')); ?></label>
                <select name="brand" id="filterBrand">
                    <option value=""><?php echo esc_html(mc_t('all_brands')); ?></option>
                    <?php
                    $brands = get_terms(array('taxonomy' => 'mc_brand', 'hide_empty' => true, 'orderby' => 'name'));
                    if (!is_wp_error($brands)) :
                        foreach ($brands as $b) : ?>
                            <option value="<?php echo esc_attr($b->term_id); ?>" <?php selected($filter_args['brand'] ?? '', $b->term_id); ?>>
                                <?php echo esc_html($b->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>
            <?php endif; ?>

            <?php if ($hide_tax !== 'mc_model') : ?>
            <div class="filter-group">
                <label for="filterModel"><?php echo esc_html(mc_t('model')); ?></label>
                <select name="model" id="filterModel">
                    <option value=""><?php echo esc_html(mc_t('all_models')); ?></option>
                    <?php
                    if (!empty($filter_args['brand'])) :
                        $models = mc_get_models_for_brand($filter_args['brand']);
                        foreach ($models as $m) : ?>
                            <option value="<?php echo esc_attr($m->term_id); ?>" <?php selected($filter_args['model'] ?? '', $m->term_id); ?>>
                                <?php echo esc_html($m->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>
            <?php endif; ?>

            <?php if ($hide_tax !== 'mc_body_type') : ?>
            <div class="filter-group">
                <label for="filterBodyType"><?php echo esc_html(mc_t('body_type')); ?></label>
                <select id="filterBodyType" name="body_type">
                    <option value=""><?php echo esc_html(mc_t('all_categories')); ?></option>
                    <?php
                    $body_types = get_terms(array('taxonomy' => 'mc_body_type', 'hide_empty' => true, 'orderby' => 'name'));
                    if (!is_wp_error($body_types)) :
                        foreach ($body_types as $bt) : ?>
                            <option value="<?php echo esc_attr($bt->term_id); ?>" <?php selected($filter_args['body_type'] ?? '', $bt->term_id); ?>>
                                <?php echo esc_html($bt->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>
            <?php endif; ?>

            <?php if ($hide_tax !== 'mc_transmission') : ?>
            <div class="filter-group">
                <label for="filterTransmission"><?php echo esc_html(mc_t('transmission')); ?></label>
                <select id="filterTransmission" name="transmission">
                    <option value=""><?php echo esc_html(mc_t('choose_option')); ?></option>
                    <?php
                    $trans = get_terms(array('taxonomy' => 'mc_transmission', 'hide_empty' => true, 'orderby' => 'name'));
                    if (!is_wp_error($trans)) :
                        foreach ($trans as $t) : ?>
                            <option value="<?php echo esc_attr($t->term_id); ?>" <?php selected($filter_args['transmission'] ?? '', $t->term_id); ?>>
                                <?php echo esc_html($t->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>
            <?php endif; ?>

            <?php if ($hide_tax !== 'mc_fuel_type') : ?>
            <div class="filter-group">
                <label for="filterFuel"><?php echo esc_html(mc_t('fuel')); ?></label>
                <select id="filterFuel" name="fuel">
                    <option value=""><?php echo esc_html(mc_t('choose_option')); ?></option>
                    <?php
                    $fuels = get_terms(array('taxonomy' => 'mc_fuel_type', 'hide_empty' => true, 'orderby' => 'name'));
                    if (!is_wp_error($fuels)) :
                        foreach ($fuels as $f) : ?>
                            <option value="<?php echo esc_attr($f->term_id); ?>" <?php selected($filter_args['fuel'] ?? '', $f->term_id); ?>>
                                <?php echo esc_html($f->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('year')); ?></label>
                <div class="filter-range">
                    <input type="number" name="year_min" aria-label="<?php echo esc_attr(mc_t('year') . ' ' . mc_t('min')); ?>" placeholder="<?php echo esc_attr(mc_t('min')); ?>" value="<?php echo esc_attr($filter_args['year_min'] ?? ''); ?>" min="1990" max="2030">
                    <input type="number" name="year_max" aria-label="<?php echo esc_attr(mc_t('year') . ' ' . mc_t('max')); ?>" placeholder="<?php echo esc_attr(mc_t('max')); ?>" value="<?php echo esc_attr($filter_args['year_max'] ?? ''); ?>" min="1990" max="2030">
                </div>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('mileage')); ?> (<?php echo esc_html(mc_t('km')); ?>)</label>
                <div class="filter-range">
                    <input type="number" name="mileage_min" aria-label="<?php echo esc_attr(mc_t('mileage') . ' ' . mc_t('min')); ?>" placeholder="<?php echo esc_attr(mc_t('min')); ?>" value="<?php echo esc_attr($filter_args['mileage_min'] ?? ''); ?>" min="0" step="1000">
                    <input type="number" name="mileage_max" aria-label="<?php echo esc_attr(mc_t('mileage') . ' ' . mc_t('max')); ?>" placeholder="<?php echo esc_attr(mc_t('max')); ?>" value="<?php echo esc_attr($filter_args['mileage_max'] ?? ''); ?>" min="0" step="1000">
                </div>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('price')); ?> (<?php echo esc_html(mc_t('dh')); ?>)</label>
                <div class="filter-range">
                    <input type="number" name="price_min" aria-label="<?php echo esc_attr(mc_t('price') . ' ' . mc_t('min')); ?>" placeholder="<?php echo esc_attr(mc_t('min')); ?>" value="<?php echo esc_attr($filter_args['price_min'] ?? ''); ?>" min="0" step="5000">
                    <input type="number" name="price_max" aria-label="<?php echo esc_attr(mc_t('price') . ' ' . mc_t('max')); ?>" placeholder="<?php echo esc_attr(mc_t('max')); ?>" value="<?php echo esc_attr($filter_args['price_max'] ?? ''); ?>" min="0" step="5000">
                </div>
            </div>

            <?php if ($hide_tax !== 'mc_city') : ?>
            <div class="filter-group">
                <label for="filterCity"><?php echo esc_html(mc_t('city')); ?></label>
                <select id="filterCity" name="city">
                    <option value=""><?php echo esc_html(mc_t('all_cities')); ?></option>
                    <?php
                    $cities = get_terms(array('taxonomy' => 'mc_city', 'hide_empty' => true, 'orderby' => 'name'));
                    if (!is_wp_error($cities)) :
                        foreach ($cities as $c) : ?>
                            <option value="<?php echo esc_attr($c->term_id); ?>" <?php selected($filter_args['city'] ?? '', $c->term_id); ?>>
                                <?php echo esc_html($c->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="filter-group">
                <label for="filterStatus"><?php echo esc_html(mc_t('status')); ?></label>
                <select id="filterStatus" name="status">
                    <option value=""><?php echo esc_html(mc_t('all_statuses')); ?></option>
                    <option value="available" <?php selected($filter_args['status'] ?? '', 'available'); ?>><?php echo esc_html(mc_t('available')); ?></option>
                    <option value="reserved" <?php selected($filter_args['status'] ?? '', 'reserved'); ?>><?php echo esc_html(mc_t('reserved')); ?></option>
                    <option value="sold" <?php selected($filter_args['status'] ?? '', 'sold'); ?>><?php echo esc_html(mc_t('sold')); ?></option>
                </select>
            </div>

            <input type="hidden" name="sort" value="<?php echo esc_attr($filter_args['sort'] ?? 'newest'); ?>">

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm"><?php echo esc_html(mc_t('apply_filters')); ?></button>
                <a href="<?php echo esc_url($reset_url); ?>" class="btn btn-outline btn-sm"><?php echo esc_html(mc_t('clear_filters')); ?></a>
            </div>
        </form>
    </aside>

    <div class="catalogue-main">
        <div class="catalogue-header">
            <div class="results-count" role="status" aria-live="polite">
                <?php echo esc_html(sprintf(mc_t('results_count'), (int) $vehicles_query->found_posts)); ?>
            </div>

            <div class="catalogue-sort">
                <label for="sortSelect"><?php echo esc_html(mc_t('sort_by')); ?></label>
                <select class="sort-select" id="sortSelect">
                    <?php
                    $base_url = remove_query_arg(array('sort', 'paged'));
                    $sorts = array(
                        'newest'      => mc_t('newest'),
                        'oldest'      => mc_t('oldest'),
                        'price_asc'   => mc_t('price_low_high'),
                        'price_desc'  => mc_t('price_high_low'),
                        'mileage_asc' => mc_t('mileage_low_high'),
                    );
                    foreach ($sorts as $key => $label) : ?>
                        <option value="<?php echo esc_url(add_query_arg('sort', $key, $base_url)); ?>" <?php selected($filter_args['sort'] ?? 'newest', $key); ?>>
                            <?php echo esc_html($label); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <?php if (!empty($active_chips)) : ?>
            <div class="active-filters" aria-label="<?php echo esc_attr(mc_t('filters')); ?>">
                <?php foreach ($active_chips as $chip) : ?>
                    <span class="filter-chip">
                        <span><?php echo $chip['html']; ?></span>
                        <a href="<?php echo esc_url($chip['remove_url']); ?>" aria-label="<?php echo esc_attr(mc_t('remove') . ' ' . $chip['label']); ?>">&times;</a>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($vehicles_query->have_posts()) : ?>
            <div class="vehicles-grid">
                <?php while ($vehicles_query->have_posts()) : $vehicles_query->the_post();
                    get_template_part('template-parts/vehicle-card', null, array('vehicle' => get_post()));
                endwhile; ?>
            </div>

            <?php
            $total_pages = (int) $vehicles_query->max_num_pages;
            if ($total_pages > 1) : ?>
                <nav class="pagination" aria-label="Pagination">
                    <?php
                    echo paginate_links(array(
                        'total'     => $total_pages,
                        'current'   => max(1, (int) $paged),
                        'prev_text' => mc_icon('chevron-left'),
                        'next_text' => mc_icon('chevron-right'),
                        'add_args'  => $pagination_add_args,
                    ));
                    ?>
                </nav>
            <?php endif; ?>
        <?php else : ?>
            <div class="empty-state">
                <?php echo mc_icon('search'); ?>
                <h3><?php echo esc_html(mc_t('no_results')); ?></h3>
                <p>
                    <?php echo $lang === 'ar'
                        ? 'جرب تعديل الفلاتر أو إطلاق بحث مخصص وسيتكفل فريقنا بالعثور على السيارة المناسبة.'
                        : 'Essayez de modifier vos filtres ou confiez-nous votre recherche sur mesure.'; ?>
                </p>
                <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:22px;">
                    <a href="<?php echo esc_url($reset_url); ?>" class="btn btn-outline btn-sm">
                        <?php echo esc_html(mc_t('clear_filters')); ?>
                    </a>
                    <a href="<?php echo esc_url(mc_get_page_url('page-search-car.php', 'recherchez-moi-une-voiture')); ?>" class="btn btn-primary btn-sm">
                        <?php echo esc_html(mc_t('search_for_me_btn')); ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</div>
