<?php
/**
 * Moving Automotive Brand Showcase — 2-Row Architectural Marquee
 * Self-contained geometric vector emblems (0 external CDN dependencies, 100% crisp SVG)
 * Dynamically integrated with real mc_brand taxonomy terms where available.
 */
$lang         = mc_get_current_lang();
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');

$terms_by_key = array();
$wp_brands    = get_terms(array('taxonomy' => 'mc_brand', 'hide_empty' => false));
if (!is_wp_error($wp_brands) && !empty($wp_brands)) {
    foreach ($wp_brands as $term) {
        $terms_by_key[strtolower($term->name)]                  = $term;
        $terms_by_key[strtolower(remove_accents($term->name))] = $term;
        $terms_by_key[$term->slug]                              = $term;
    }
}

$emblems = array(
    'mercedes-benz' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><circle cx="16" cy="16" r="13" stroke="currentColor" stroke-width="1.6"/><circle cx="16" cy="16" r="10.5" stroke="currentColor" stroke-width="0.8" opacity="0.5"/><path d="M16 3.5V16m0 0l10.8 6.4M16 16L5.2 22.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
    'bmw' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><circle cx="16" cy="16" r="13" stroke="currentColor" stroke-width="1.6"/><circle cx="16" cy="16" r="8.2" stroke="currentColor" stroke-width="1.2"/><path d="M16 7.8v16.4M7.8 16h16.4" stroke="currentColor" stroke-width="1.1"/><path d="M16 7.8A8.2 8.2 0 0 1 24.2 16H16V7.8zM7.8 16H16v8.2A8.2 8.2 0 0 1 7.8 16z" fill="currentColor" fill-opacity="0.38"/></svg>',
    'audi' => '<svg viewBox="0 0 54 24" fill="none" aria-hidden="true"><circle cx="10.5" cy="12" r="7.5" stroke="currentColor" stroke-width="1.6"/><circle cx="21.5" cy="12" r="7.5" stroke="currentColor" stroke-width="1.6"/><circle cx="32.5" cy="12" r="7.5" stroke="currentColor" stroke-width="1.6"/><circle cx="43.5" cy="12" r="7.5" stroke="currentColor" stroke-width="1.6"/></svg>',
    'volkswagen' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><circle cx="16" cy="16" r="13" stroke="currentColor" stroke-width="1.6"/><path d="M9 8.5l4.8 11.2 2.2-4.6 2.2 4.6L23 8.5M11.2 6.8L16 15.8l4.8-9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'range-rover' => '<svg viewBox="0 0 38 24" fill="none" aria-hidden="true"><ellipse cx="19" cy="12" rx="17" ry="10" stroke="currentColor" stroke-width="1.5"/><path d="M7.5 14.5h9l-1-5h-7v5zm14-5h9l-1 5h-7l-1-5z" stroke="currentColor" stroke-width="1.1" opacity="0.8"/></svg>',
    'toyota' => '<svg viewBox="0 0 38 26" fill="none" aria-hidden="true"><ellipse cx="19" cy="13" rx="16" ry="10.5" stroke="currentColor" stroke-width="1.5"/><ellipse cx="19" cy="13" rx="5.2" ry="10.2" stroke="currentColor" stroke-width="1.4"/><ellipse cx="19" cy="9" rx="10.5" ry="4" stroke="currentColor" stroke-width="1.4"/></svg>',
    'ford' => '<svg viewBox="0 0 40 24" fill="none" aria-hidden="true"><ellipse cx="20" cy="12" rx="18" ry="9.5" stroke="currentColor" stroke-width="1.6"/><path d="M9.5 13.5c3.5-3.2 8-4.5 13-3.8 3.5.5 6.2-.2 8.2-2M12 16c4.2-1.8 9-1.8 14-1.2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
    'peugeot' => '<svg viewBox="0 0 30 32" fill="none" aria-hidden="true"><path d="M5 4h20v12.5c0 6.5-10 11.5-10 11.5S5 23 5 16.5V4z" stroke="currentColor" stroke-width="1.6"/><path d="M11.5 11.5L15 8.5l4.2 3.2-1.8 6.8h-4.8l-1.1-7z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg>',
    'renault' => '<svg viewBox="0 0 28 32" fill="none" aria-hidden="true"><path d="M14 2.5L24.5 16 14 29.5 3.5 16 14 2.5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M14 8l5.8 8-5.8 8-5.8-8L14 8z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>',
    'dacia' => '<svg viewBox="0 0 42 22" fill="none" aria-hidden="true"><path d="M3 5h10.5l7.5 6-7.5 6H3M39 5H28.5L21 11l7.5 6H39" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'citroen' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><circle cx="16" cy="16" r="13" stroke="currentColor" stroke-width="1.5"/><path d="M9.5 14.2L16 8.5l6.5 5.7M9.5 20.8L16 15l6.5 5.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'hyundai' => '<svg viewBox="0 0 38 24" fill="none" aria-hidden="true"><ellipse cx="19" cy="12" rx="16.5" ry="9.5" stroke="currentColor" stroke-width="1.5"/><path d="M11 16.5l5-9M27 7.5l-5 9M14 13.5l10-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
    'kia' => '<svg viewBox="0 0 44 20" fill="none" aria-hidden="true"><path d="M4 16V4l10 12V4l8.5 12L31 4v12l8.5-9.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'nissan' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M6.5 10.5A12 12 0 0 1 25.5 10.5M25.5 21.5A12 12 0 0 1 6.5 21.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M3.5 14h25v4h-25z" stroke="currentColor" stroke-width="1.4"/></svg>',
    'opel' => '<svg viewBox="0 0 36 30" fill="none" aria-hidden="true"><circle cx="18" cy="15" r="11" stroke="currentColor" stroke-width="1.6"/><path d="M3 16.5l15.5-5L17.5 16 33 13.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'fiat' => '<svg viewBox="0 0 34 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="28" height="18" rx="4" stroke="currentColor" stroke-width="1.5"/><path d="M10.5 6.5l-3 11m8-11l-3 11m8-11l-3 11m8-11l-3 11" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
    'jeep' => '<svg viewBox="0 0 40 24" fill="none" aria-hidden="true"><rect x="2" y="4" width="36" height="16" rx="4" stroke="currentColor" stroke-width="1.5"/><circle cx="7.5" cy="12" r="2.6" stroke="currentColor" stroke-width="1.3"/><circle cx="32.5" cy="12" r="2.6" stroke="currentColor" stroke-width="1.3"/><path d="M13 8v8m2.8-8v8m2.8-8v8m2.8-8v8m2.8-8v8m2.8-8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
    'volvo' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><circle cx="14" cy="18" r="10" stroke="currentColor" stroke-width="1.6"/><path d="M21 11l6.8-6.8m-5.8 0h5.8v5.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'porsche' => '<svg viewBox="0 0 28 32" fill="none" aria-hidden="true"><path d="M4.5 3.5h19v13.5c0 6-9.5 11.5-9.5 11.5S4.5 23 4.5 17V3.5z" stroke="currentColor" stroke-width="1.5"/><path d="M4.5 11.5h19M14 3.5v16" stroke="currentColor" stroke-width="1.2"/><rect x="10.5" y="10" width="7" height="8" rx="1" stroke="currentColor" stroke-width="1.1"/></svg>',
    'lexus' => '<svg viewBox="0 0 36 26" fill="none" aria-hidden="true"><ellipse cx="18" cy="13" rx="15.5" ry="10.5" stroke="currentColor" stroke-width="1.5"/><path d="M21.5 6.8L11.5 18.8h12.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'jaguar' => '<svg viewBox="0 0 42 22" fill="none" aria-hidden="true"><path d="M4 15.5C9.5 12 16 9 23.5 9.5c4.5.3 8.5-2 13-4-2 3-5.2 5.2-8 6.2 3.2 1.2 5.5 3.2 7.5 5.3-5-2.2-9-2.8-14-2.2-5 .6-9.5 1.8-18 .7z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>',
    'maserati' => '<svg viewBox="0 0 28 32" fill="none" aria-hidden="true"><path d="M14 4v24M7.5 8v8.5c0 3.5 2.8 5.5 6.5 5.5s6.5-2 6.5-5.5V8M10 25h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.2 6.5L14 4l1.8 2.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
    'bentley' => '<svg viewBox="0 0 46 22" fill="none" aria-hidden="true"><path d="M3 6h14M5 9.5h11M7 13h9M43 6H29M41 9.5H30M39 13h-9" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><circle cx="23" cy="11" r="7.2" stroke="currentColor" stroke-width="1.5"/><path d="M21 7.8v6.4h2.5a1.6 1.6 0 0 0 0-3.2H21h2.2a1.5 1.5 0 0 0 0-3.2H21z" stroke="currentColor" stroke-width="1.2"/></svg>',
    'aston-martin' => '<svg viewBox="0 0 48 20" fill="none" aria-hidden="true"><path d="M2.5 6.5h43l-4.5 3.5H7L2.5 6.5zM9 12.5h30l-3.5 3H12.5l-3.5-3z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>',
    'ferrari' => '<svg viewBox="0 0 26 32" fill="none" aria-hidden="true"><path d="M4.5 5h17v13c0 5.5-8.5 10.5-8.5 10.5S4.5 23.5 4.5 18V5z" stroke="currentColor" stroke-width="1.5"/><path d="M4.5 8.5h17" stroke="currentColor" stroke-width="1.2"/><path d="M10.5 22c0-3 1.8-5.5 4-7.5l1.8 2.2-1.8 1.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'lamborghini' => '<svg viewBox="0 0 28 32" fill="none" aria-hidden="true"><path d="M5 6.5L14 3l9 3.5v11.2c0 5.5-9 11.3-9 11.3S5 23.2 5 17.7V6.5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M10 17.5l2.5-4.5 2.5 1 2.2-3.5 1.8 4-2.5 3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'rolls-royce' => '<svg viewBox="0 0 26 32" fill="none" aria-hidden="true"><rect x="4.5" y="3.5" width="17" height="25" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M4.5 9.5h17M4.5 22.5h17M10 12.5v7M14.5 12.5v7" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
    'mclaren' => '<svg viewBox="0 0 44 20" fill="none" aria-hidden="true"><path d="M4 15.5C12.5 9.5 24 5.5 39.5 5c-4.5 3-11 6.5-18.5 9.5 5-3.2 9.5-5.8 14-7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'alfa-romeo' => '<svg viewBox="0 0 32 32" fill="none" aria-hidden="true"><circle cx="16" cy="16" r="13" stroke="currentColor" stroke-width="1.6"/><circle cx="16" cy="16" r="9.2" stroke="currentColor" stroke-width="1.2"/><path d="M16 6.8v18.4M11.5 7.2v17.6M7.2 16H16" stroke="currentColor" stroke-width="1.3"/><path d="M18.8 10c1.8 1.5 1.8 4 0 5.5s-1.8 4 0 5.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>',
    'mini' => '<svg viewBox="0 0 46 22" fill="none" aria-hidden="true"><path d="M3 7h12M5 11h10M7 15h8M43 7H31M41 11H31M39 15h-8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><circle cx="23" cy="11" r="7.5" stroke="currentColor" stroke-width="1.5"/></svg>',
    'tesla' => '<svg viewBox="0 0 28 30" fill="none" aria-hidden="true"><path d="M4.5 6.5a26 26 0 0 1 19 0M5.5 10c5-1.5 12-1.5 17 0M14 10.5V26" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
    'mazda' => '<svg viewBox="0 0 34 26" fill="none" aria-hidden="true"><ellipse cx="17" cy="13" rx="14" ry="10.5" stroke="currentColor" stroke-width="1.5"/><path d="M6.5 8.5C10.5 11 14 13.5 17 16.5c3-3 6.5-5.5 10.5-8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'honda' => '<svg viewBox="0 0 32 28" fill="none" aria-hidden="true"><rect x="4.5" y="4" width="23" height="20" rx="5" stroke="currentColor" stroke-width="1.5"/><path d="M10.5 8l1.2 12m9.8-12l-1.2 12M11.2 15h9.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
    'chevrolet' => '<svg viewBox="0 0 42 20" fill="none" aria-hidden="true"><path d="M3 7.5h11V4.5h14v3h11l-2.5 5H28v3H14v-3H5.5L3 7.5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>',
);

$brands_row_1 = array(
    array('name' => 'Mercedes-Benz', 'slug' => 'mercedes-benz'),
    array('name' => 'BMW',           'slug' => 'bmw'),
    array('name' => 'Audi',          'slug' => 'audi'),
    array('name' => 'Volkswagen',    'slug' => 'volkswagen'),
    array('name' => 'Range Rover',   'slug' => 'range-rover'),
    array('name' => 'Toyota',        'slug' => 'toyota'),
    array('name' => 'Ford',          'slug' => 'ford'),
    array('name' => 'Peugeot',       'slug' => 'peugeot'),
    array('name' => 'Renault',       'slug' => 'renault'),
    array('name' => 'Dacia',         'slug' => 'dacia'),
    array('name' => 'Citroën',       'slug' => 'citroen'),
    array('name' => 'Hyundai',       'slug' => 'hyundai'),
    array('name' => 'Kia',           'slug' => 'kia'),
    array('name' => 'Nissan',        'slug' => 'nissan'),
    array('name' => 'Opel',          'slug' => 'opel'),
    array('name' => 'Fiat',          'slug' => 'fiat'),
    array('name' => 'Jeep',          'slug' => 'jeep'),
    array('name' => 'Volvo',         'slug' => 'volvo'),
);

$brands_row_2 = array(
    array('name' => 'Porsche',      'slug' => 'porsche'),
    array('name' => 'Lexus',        'slug' => 'lexus'),
    array('name' => 'Jaguar',       'slug' => 'jaguar'),
    array('name' => 'Maserati',     'slug' => 'maserati'),
    array('name' => 'Bentley',      'slug' => 'bentley'),
    array('name' => 'Aston Martin', 'slug' => 'aston-martin'),
    array('name' => 'Ferrari',      'slug' => 'ferrari'),
    array('name' => 'Lamborghini',  'slug' => 'lamborghini'),
    array('name' => 'Rolls-Royce',  'slug' => 'rolls-royce'),
    array('name' => 'McLaren',      'slug' => 'mclaren'),
    array('name' => 'Alfa Romeo',   'slug' => 'alfa-romeo'),
    array('name' => 'Mini',         'slug' => 'mini'),
    array('name' => 'Tesla',        'slug' => 'tesla'),
    array('name' => 'Mazda',        'slug' => 'mazda'),
    array('name' => 'Honda',        'slug' => 'honda'),
    array('name' => 'Chevrolet',    'slug' => 'chevrolet'),
);

$render_brand_row = function ($brands, $direction_class) use ($terms_by_key, $emblems, $vehicles_url) {
    ?>
    <div class="mc-brands-marquee <?php echo esc_attr($direction_class); ?>" data-marquee>
        <div class="mc-brands-track">
            <?php for ($loop = 0; $loop < 2; $loop++) :
                $is_dup = ($loop === 1);
                ?>
                <div class="mc-brands-group<?php echo $is_dup ? ' mc-brands-group--duplicate' : ''; ?>"<?php echo $is_dup ? ' aria-hidden="true"' : ''; ?>>
                    <?php foreach ($brands as $brand) :
                        $norm_name = strtolower(remove_accents($brand['name']));
                        $term      = $terms_by_key[strtolower($brand['name'])] ?? ($terms_by_key[$norm_name] ?? ($terms_by_key[$brand['slug']] ?? null));
                        $emblem    = $emblems[$brand['slug']] ?? '';
                        if ($term) :
                            $brand_url = add_query_arg('brand', $term->term_id, $vehicles_url);
                            ?>
                            <a href="<?php echo esc_url($brand_url); ?>"
                               class="mc-brand-item"
                               <?php echo $is_dup ? 'tabindex="-1"' : 'aria-label="' . esc_attr(mc_t('brands_filter_aria') . ' ' . $brand['name']) . '"'; ?>>
                                <span class="mc-brand-item__emblem"><?php echo $emblem; ?></span>
                                <span class="mc-brand-item__name"><?php echo esc_html($brand['name']); ?></span>
                            </a>
                        <?php else : ?>
                            <div class="mc-brand-item mc-brand-item--static"
                                 <?php echo $is_dup ? '' : 'aria-label="' . esc_attr($brand['name']) . '"'; ?>>
                                <span class="mc-brand-item__emblem"><?php echo $emblem; ?></span>
                                <span class="mc-brand-item__name"><?php echo esc_html($brand['name']); ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
    <?php
};
?>

<section class="mc-brands-section" aria-label="<?php echo esc_attr(mc_t('brands_showcase_aria')); ?>">
    <div class="container">
        <div class="mc-brands-head" data-reveal>
            <span class="mc-eyebrow"><?php echo esc_html(mc_t('brands_showcase_eyebrow')); ?></span>
            <h2 class="mc-brands-heading"><?php echo esc_html(mc_t('brands_showcase_title')); ?></h2>
        </div>
    </div>

    <div class="mc-brands-rows">
        <?php
        $render_brand_row($brands_row_1, 'mc-brands-marquee--left');
        $render_brand_row($brands_row_2, 'mc-brands-marquee--right');
        ?>
    </div>
</section>
