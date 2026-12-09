<?php
/* Template Name: Vehicles Catalogue */
get_header();

$paged = max(1, get_query_var('paged', 1));
$args = [
    's' => $_GET['s'] ?? '',
    'brand' => $_GET['brand'] ?? '',
    'model' => $_GET['model'] ?? '',
    'body_type' => $_GET['body_type'] ?? '',
    'fuel' => $_GET['fuel'] ?? '',
    'transmission' => $_GET['transmission'] ?? '',
    'city' => $_GET['city'] ?? '',
    'price_min' => $_GET['price_min'] ?? '',
    'price_max' => $_GET['price_max'] ?? '',
    'mileage_min' => $_GET['mileage_min'] ?? '',
    'mileage_max' => $_GET['mileage_max'] ?? '',
    'year_min' => $_GET['year_min'] ?? '',
    'year_max' => $_GET['year_max'] ?? '',
    'sort' => $_GET['sort'] ?? 'newest',
    'status' => $_GET['status'] ?? 'available',
    'paged' => $paged,
    'per_page' => 12,
];

$query_args = mc_build_vehicle_query($args);
$vehicles = new WP_Query($query_args);
?>

<div class="catalogue-layout container">
    <button class="mobile-filter-toggle" id="filterToggle">
        <?php echo mc_icon('filter'); ?>
        <?php echo esc_html(mc_t('filters')); ?>
    </button>

    <aside class="filters-panel" id="filtersPanel">
        <h3><?php echo esc_html(mc_t('filters')); ?></h3>
        <form method="get" action="<?php echo esc_url(home_url('/vehicles/')); ?>" id="filtersForm">
            
            <div class="filter-group">
                <label><?php echo esc_html(mc_t('brand')); ?></label>
                <select name="brand" id="filterBrand">
                    <option value=""><?php echo esc_html(mc_t('brand')); ?></option>
                    <?php 
                    $brands = get_terms(['taxonomy' => 'mc_brand', 'hide_empty' => true]);
                    if (!is_wp_error($brands)) :
                        foreach ($brands as $b) : ?>
                            <option value="<?php echo esc_attr($b->term_id); ?>" <?php selected($args['brand'], $b->term_id); ?>>
                                <?php echo esc_html($b->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('model')); ?></label>
                <select name="model" id="filterModel">
                    <option value=""><?php echo esc_html(mc_t('model')); ?></option>
                    <?php 
                    if ($args['brand']) :
                        $models = get_terms(['taxonomy' => 'mc_model', 'hide_empty' => true]);
                        if (!is_wp_error($models)) :
                            foreach ($models as $m) : ?>
                                <option value="<?php echo esc_attr($m->term_id); ?>" <?php selected($args['model'], $m->term_id); ?>>
                                    <?php echo esc_html($m->name); ?>
                                </option>
                            <?php endforeach;
                        endif;
                    endif; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('body_type')); ?></label>
                <select name="body_type">
                    <option value=""><?php echo esc_html(mc_t('body_type')); ?></option>
                    <?php 
                    $body_types = get_terms(['taxonomy' => 'mc_body_type', 'hide_empty' => true]);
                    if (!is_wp_error($body_types)) :
                        foreach ($body_types as $bt) : ?>
                            <option value="<?php echo esc_attr($bt->term_id); ?>" <?php selected($args['body_type'], $bt->term_id); ?>>
                                <?php echo esc_html($bt->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('transmission')); ?></label>
                <select name="transmission">
                 <option value="">-- Sélectionnez --</option>
                    <?php 
                    $trans = get_terms(['taxonomy' => 'mc_transmission', 'hide_empty' => true]);
                    if (!is_wp_error($trans)) :
                        foreach ($trans as $t) : ?>
                            <option value="<?php echo esc_attr($t->term_id); ?>" <?php selected($args['transmission'], $t->term_id); ?>>
                                <?php echo esc_html($t->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('fuel')); ?></label>
                <select name="fuel">
                      <option value="">-- Sélectionnez --</option> 
                    <?php 
                    $fuels = get_terms(['taxonomy' => 'mc_fuel_type', 'hide_empty' => true]);
                    if (!is_wp_error($fuels)) :
                        foreach ($fuels as $f) : ?>
                            <option value="<?php echo esc_attr($f->term_id); ?>" <?php selected($args['fuel'], $f->term_id); ?>>
                                <?php echo esc_html($f->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('year')); ?></label>
                <div class="filter-range">
                    <input type="number" name="year_min" placeholder="<?php echo esc_attr(mc_t('min')); ?>" value="<?php echo esc_attr($args['year_min']); ?>" min="1990" max="2030">
                    <input type="number" name="year_max" placeholder="<?php echo esc_attr(mc_t('max')); ?>" value="<?php echo esc_attr($args['year_max']); ?>" min="1990" max="2030">
                </div>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('mileage')); ?> (km)</label>
                <div class="filter-range">
                    <input type="number" name="mileage_min" placeholder="<?php echo esc_attr(mc_t('min')); ?>" value="<?php echo esc_attr($args['mileage_min']); ?>" min="0" step="1000">
                    <input type="number" name="mileage_max" placeholder="<?php echo esc_attr(mc_t('max')); ?>" value="<?php echo esc_attr($args['mileage_max']); ?>" min="0" step="1000">
                </div>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('price')); ?> (DH)</label>
                <div class="filter-range">
                    <input type="number" name="price_min" placeholder="<?php echo esc_attr(mc_t('min')); ?>" value="<?php echo esc_attr($args['price_min']); ?>" min="0" step="1000">
                    <input type="number" name="price_max" placeholder="<?php echo esc_attr(mc_t('max')); ?>" value="<?php echo esc_attr($args['price_max']); ?>" min="0" step="1000">
                </div>
            </div>

            <div class="filter-group">
                <label><?php echo esc_html(mc_t('city')); ?></label>
                <select name="city">
                    <option value=""><?php echo esc_html(mc_t('city')); ?></option>
                    <?php 
                    $cities = get_terms(['taxonomy' => 'mc_city', 'hide_empty' => true]);
                    if (!is_wp_error($cities)) :
                        foreach ($cities as $c) : ?>
                            <option value="<?php echo esc_attr($c->term_id); ?>" <?php selected($args['city'], $c->term_id); ?>>
                                <?php echo esc_html($c->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>

            <input type="hidden" name="s" value="<?php echo esc_attr($args['s']); ?>">
            <input type="hidden" name="sort" value="<?php echo esc_attr($args['sort']); ?>">

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary"><?php echo esc_html(mc_t('apply_filters')); ?></button>
                <a href="<?php echo esc_url(home_url('/vehicles/')); ?>" class="btn btn-outline"><?php echo esc_html(mc_t('clear_filters')); ?></a>
            </div>
        </form>
    </aside>

    <div class="catalogue-main">
        <div class="catalogue-header">
            <div class="results-count">
                <strong><?php echo esc_html($vehicles->found_posts); ?></strong> 
                <?php echo esc_html(sprintf(mc_t('results_count'), $vehicles->found_posts)); ?>
            </div>
            <select class="sort-select" id="sortSelect" onchange="location.href=this.value">
                <?php 
                $base_url = remove_query_arg('sort');
                $sorts = [
                    'newest' => mc_t('newest'),
                    'oldest' => mc_t('oldest'),
                    'price_asc' => mc_t('price_low_high'),
                    'price_desc' => mc_t('price_high_low'),
                    'mileage_asc' => mc_t('mileage_low_high'),
                ];
                foreach ($sorts as $key => $label) : ?>
                    <option value="<?php echo esc_url(add_query_arg('sort', $key, $base_url)); ?>" <?php selected($args['sort'], $key); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($vehicles->have_posts()) : ?>
            <div class="vehicles-grid">
                <?php while ($vehicles->have_posts()) : $vehicles->the_post(); 
                    get_template_part('template-parts/vehicle-card', null, ['vehicle' => get_post()]);
                endwhile; ?>
            </div>

            <?php 
            $total_pages = $vehicles->max_num_pages;
            if ($total_pages > 1) : ?>
                <div class="pagination">
                    <?php 
                    echo paginate_links([
                        'total' => $total_pages,
                        'current' => $paged,
                        'prev_text' => mc_icon('chevron-left'),
                        'next_text' => mc_icon('chevron-right'),
                        'add_args' => array_filter([
                            's' => $args['s'],
                            'brand' => $args['brand'],
                            'model' => $args['model'],
                            'sort' => $args['sort'],
                        ]),
                    ]);
                    ?>
                </div>
            <?php endif; ?>
        <?php else : ?>
            <div class="empty-state">
                <?php echo mc_icon('search'); ?>
                <h3><?php echo esc_html(mc_t('no_results')); ?></h3>
                <p>
                    <?php echo mc_get_current_lang() === 'ar' 
                        ? 'جرب تغيير الفلاتر أو كلمات البحث'
                        : 'Essayez de modifier vos filtres ou votre recherche'; ?>
                </p>
                <a href="<?php echo esc_url(home_url('/vehicles/')); ?>" class="btn btn-outline" style="margin-top: 20px;">
                    <?php echo esc_html(mc_t('clear_filters')); ?>
                </a>
            </div>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</div>
<!-- SECTION: Recherche Personnalisée -->
<section class="dark-bg" style="text-align:center;">
    <div class="container">
        <h2 class="section-title" style="color:var(--white); margin:0 auto 16px;"><?php echo esc_html(mc_t('search_for_me_title')); ?></h2>
        <p style="color:rgba(255,255,255,0.8); max-width:700px; margin:0 auto 32px; font-size:1.1rem; line-height:1.6;">
            <?php echo esc_html(mc_t('search_for_me_desc')); ?>
        </p>
        <a href="<?php echo esc_url(home_url('/recherchez-moi-une-voiture/')); ?>" class="btn btn-primary" style="padding: 16px 32px; font-size: 1.1rem;">
            <?php echo esc_html(mc_t('search_for_me_btn')); ?>
            <?php echo mc_icon('arrow-right'); ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>