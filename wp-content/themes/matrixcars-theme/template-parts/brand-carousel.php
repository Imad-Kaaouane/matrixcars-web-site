<?php
/**
 * Moving Automotive Brand Logo Showcase Marquee
 * Seamless endless CSS horizontal loop, integrated with real mc_brand taxonomy terms where available.
 */
$lang         = mc_get_current_lang();
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');

$terms_by_key = array();
$wp_brands    = get_terms(array('taxonomy' => 'mc_brand', 'hide_empty' => false));
if (!is_wp_error($wp_brands) && !empty($wp_brands)) {
    foreach ($wp_brands as $term) {
        $terms_by_key[strtolower($term->name)] = $term;
        $terms_by_key[$term->slug]             = $term;
    }
}

$showcase_brands = array(
    array(
        'name' => 'Mercedes-Benz',
        'slug' => 'mercedes-benz',
        'svg'  => '<svg viewBox="0 0 156 32" fill="none" aria-hidden="true"><circle cx="16" cy="16" r="13.5" stroke="currentColor" stroke-width="1.6"/><path d="M16 3v13m0 0l11.2 6.8M16 16L4.8 22.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><text x="38" y="20.5" fill="currentColor" font-family="Georgia, serif" font-size="13.5" font-weight="600" letter-spacing="0.06em">MERCEDES</text></svg>',
    ),
    array(
        'name' => 'BMW',
        'slug' => 'bmw',
        'svg'  => '<svg viewBox="0 0 112 32" fill="none" aria-hidden="true"><circle cx="16" cy="16" r="13.5" stroke="currentColor" stroke-width="1.6"/><circle cx="16" cy="16" r="8.5" stroke="currentColor" stroke-width="1.2"/><path d="M16 7.5v17M7.5 16h17" stroke="currentColor" stroke-width="1.2"/><path d="M16 7.5A8.5 8.5 0 0 1 24.5 16H16V7.5zM7.5 16H16v8.5A8.5 8.5 0 0 1 7.5 16z" fill="currentColor" fill-opacity="0.35"/><text x="38" y="21.5" fill="currentColor" font-family="sans-serif" font-size="15.5" font-weight="700" letter-spacing="0.16em">BMW</text></svg>',
    ),
    array(
        'name' => 'Audi',
        'slug' => 'audi',
        'svg'  => '<svg viewBox="0 0 128 32" fill="none" aria-hidden="true"><circle cx="18" cy="16" r="9.5" stroke="currentColor" stroke-width="1.7"/><circle cx="32" cy="16" r="9.5" stroke="currentColor" stroke-width="1.7"/><circle cx="46" cy="16" r="9.5" stroke="currentColor" stroke-width="1.7"/><circle cx="60" cy="16" r="9.5" stroke="currentColor" stroke-width="1.7"/><text x="79" y="20.5" fill="currentColor" font-family="sans-serif" font-size="13.5" font-weight="700" letter-spacing="0.12em">AUDI</text></svg>',
    ),
    array(
        'name' => 'Porsche',
        'slug' => 'porsche',
        'svg'  => '<svg viewBox="0 0 144 32" fill="none" aria-hidden="true"><path d="M16 4h12v14.5c0 5-6 9.5-6 9.5s-6-4.5-6-9.5V4z" stroke="currentColor" stroke-width="1.5"/><path d="M16 11h12M22 4v14" stroke="currentColor" stroke-width="1.2"/><text x="38" y="20.5" fill="currentColor" font-family="sans-serif" font-size="13" font-weight="700" letter-spacing="0.2em">PORSCHE</text></svg>',
    ),
    array(
        'name' => 'Range Rover',
        'slug' => 'range-rover',
        'svg'  => '<svg viewBox="0 0 162 32" fill="none" aria-hidden="true"><ellipse cx="21" cy="16" rx="17" ry="10.5" stroke="currentColor" stroke-width="1.5"/><text x="21" y="19" text-anchor="middle" fill="currentColor" font-family="sans-serif" font-size="7.5" font-weight="700" letter-spacing="0.12em">LR</text><text x="46" y="20.5" fill="currentColor" font-family="sans-serif" font-size="11.5" font-weight="700" letter-spacing="0.18em">RANGE ROVER</text></svg>',
    ),
    array(
        'name' => 'Volkswagen',
        'slug' => 'volkswagen',
        'svg'  => '<svg viewBox="0 0 156 32" fill="none" aria-hidden="true"><circle cx="16" cy="16" r="13.5" stroke="currentColor" stroke-width="1.6"/><path d="M9.2 8.2L14 19l2-4.2 2 4.2 4.8-10.8M11 6.8L16 16l5-9.2" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"/><text x="38" y="20.5" fill="currentColor" font-family="sans-serif" font-size="12.5" font-weight="700" letter-spacing="0.1em">VOLKSWAGEN</text></svg>',
    ),
    array(
        'name' => 'Lexus',
        'slug' => 'lexus',
        'svg'  => '<svg viewBox="0 0 128 32" fill="none" aria-hidden="true"><ellipse cx="20" cy="16" rx="16" ry="11.5" stroke="currentColor" stroke-width="1.5"/><path d="M23.5 9.5L13.5 21.5h13" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><text x="45" y="20.5" fill="currentColor" font-family="sans-serif" font-size="13.5" font-weight="700" letter-spacing="0.18em">LEXUS</text></svg>',
    ),
    array(
        'name' => 'Volvo',
        'slug' => 'volvo',
        'svg'  => '<svg viewBox="0 0 124 32" fill="none" aria-hidden="true"><circle cx="15" cy="18" r="9.5" stroke="currentColor" stroke-width="1.6"/><path d="M21.8 11.2L28 5m-5.5 0H28v5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><text x="38" y="20.5" fill="currentColor" font-family="Georgia, serif" font-size="14" font-weight="700" letter-spacing="0.18em">VOLVO</text></svg>',
    ),
    array(
        'name' => 'Toyota',
        'slug' => 'toyota',
        'svg'  => '<svg viewBox="0 0 138 32" fill="none" aria-hidden="true"><ellipse cx="20" cy="16" rx="15" ry="10.5" stroke="currentColor" stroke-width="1.5"/><ellipse cx="20" cy="16" rx="5.2" ry="10.2" stroke="currentColor" stroke-width="1.4"/><ellipse cx="20" cy="12" rx="10.2" ry="4.2" stroke="currentColor" stroke-width="1.4"/><text x="44" y="20.5" fill="currentColor" font-family="sans-serif" font-size="13.5" font-weight="700" letter-spacing="0.14em">TOYOTA</text></svg>',
    ),
    array(
        'name' => 'Ford',
        'slug' => 'ford',
        'svg'  => '<svg viewBox="0 0 110 32" fill="none" aria-hidden="true"><ellipse cx="26" cy="16" rx="22" ry="11.5" stroke="currentColor" stroke-width="1.6"/><text x="26" y="20.5" text-anchor="middle" fill="currentColor" font-family="Georgia, serif" font-style="italic" font-size="14.5" font-weight="700">Ford</text><text x="58" y="20.5" fill="currentColor" font-family="sans-serif" font-size="13" font-weight="700" letter-spacing="0.14em">FORD</text></svg>',
    ),
    array(
        'name' => 'Peugeot',
        'slug' => 'peugeot',
        'svg'  => '<svg viewBox="0 0 138 32" fill="none" aria-hidden="true"><path d="M16 4h14v13c0 5.5-7 10.5-7 10.5S16 22.5 16 17V4z" stroke="currentColor" stroke-width="1.5"/><path d="M20 11l3-3 3 3-1.5 6h-3L20 11z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/><text x="40" y="20.5" fill="currentColor" font-family="sans-serif" font-size="13" font-weight="700" letter-spacing="0.15em">PEUGEOT</text></svg>',
    ),
    array(
        'name' => 'Renault',
        'slug' => 'renault',
        'svg'  => '<svg viewBox="0 0 138 32" fill="none" aria-hidden="true"><path d="M21 3l9 13-9 13-9-13 9-13zm0 5.5L16 16l5 7.5 5-7.5-5-7.5z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><text x="39" y="20.5" fill="currentColor" font-family="sans-serif" font-size="13" font-weight="700" letter-spacing="0.14em">RENAULT</text></svg>',
    ),
);
?>
<section class="mc-brands-section" aria-label="<?php echo esc_attr(mc_t('brands_showcase_aria')); ?>">
    <div class="container">
        <div class="mc-brands-head">
            <span class="mc-eyebrow"><?php echo esc_html(mc_t('brands_showcase_eyebrow')); ?></span>
            <h2 class="mc-brands-heading"><?php echo esc_html(mc_t('brands_showcase_title')); ?></h2>
        </div>
    </div>

    <div class="mc-brands-marquee" data-marquee>
        <div class="mc-brands-track">
            <?php for ($loop = 0; $loop < 2; $loop++) :
                $is_dup = ($loop === 1);
                ?>
                <div class="mc-brands-group<?php echo $is_dup ? ' mc-brands-group--duplicate' : ''; ?>"<?php echo $is_dup ? ' aria-hidden="true"' : ''; ?>>
                    <?php foreach ($showcase_brands as $brand) :
                        $key  = strtolower($brand['name']);
                        $term = $terms_by_key[$key] ?? ($terms_by_key[$brand['slug']] ?? null);
                        if ($term) :
                            $brand_url = add_query_arg('brand', $term->term_id, $vehicles_url);
                            ?>
                            <a href="<?php echo esc_url($brand_url); ?>"
                               class="mc-brand-item"
                               <?php echo $is_dup ? 'tabindex="-1"' : 'aria-label="' . esc_attr(mc_t('brands_filter_aria') . ' ' . $brand['name']) . '"'; ?>>
                                <?php echo $brand['svg']; ?>
                            </a>
                        <?php else : ?>
                            <span class="mc-brand-item"
                                  <?php echo $is_dup ? '' : 'role="img" aria-label="' . esc_attr($brand['name']) . '"'; ?>>
                                <?php echo $brand['svg']; ?>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
