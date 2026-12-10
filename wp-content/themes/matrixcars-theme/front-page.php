<?php
get_header();

$lang         = mc_get_current_lang();
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');
$sell_url     = mc_get_page_url('page-sell-your-car.php', 'sell-your-car');
$exp_url      = mc_get_page_url('page-our-expertise.php', 'our-expertise');
$hero_img     = get_template_directory_uri() . '/assets/images/hero.jpg';
$brands       = get_terms(array('taxonomy' => 'mc_brand', 'hide_empty' => false, 'orderby' => 'name'));
$body_types   = get_terms(array('taxonomy' => 'mc_body_type', 'hide_empty' => false, 'orderby' => 'term_id'));
?>

<!-- 1. CINEMATIC SHOWROOM HERO -->
<section class="mc-hero" data-enter>
    <div class="mc-hero__bg">
        <img src="<?php echo esc_url($hero_img); ?>"
             alt="<?php echo esc_attr($lang === 'ar' ? 'معرض MatrixCars للسيارات الفاخرة' : 'Showroom MatrixCars Casablanca'); ?>"
             fetchpriority="high"
             decoding="async">
    </div>

    <div class="container mc-hero__inner">
        <div class="mc-hero__copy">
            <span class="mc-eyebrow">Casablanca · Inspection 130 points</span>
            <h1 class="mc-hero__title">
                <?php echo $lang === 'ar'
                    ? 'سيارات فاخرة ومفحوصة <span class="accent">في المغرب</span>'
                    : 'Showroom automobile de sélection <span class="accent">au Maroc</span>'; ?>
            </h1>
            <p class="mc-hero__desc">
                <?php echo $lang === 'ar'
                    ? 'تشكيلة منتقاة بعناية من السيارات الفاخرة والموثوقة. كل مركبة تخضع لفحص تقني من 130 نقطة قبل دخول صالة العرض.'
                    : 'Véhicules d\'exception inspectés sur 130 points de contrôle, présentés avec historique vérifié et accompagnement direct à Casablanca.'; ?>
            </p>
            <div class="mc-hero__actions">
                <a href="<?php echo esc_url($vehicles_url); ?>" class="btn btn-primary">
                    <?php echo esc_html(mc_t('explore_vehicles')); ?>
                    <?php echo mc_icon('arrow-right'); ?>
                </a>
                <a href="<?php echo esc_url($sell_url); ?>" class="btn btn-secondary">
                    <?php echo esc_html(mc_t('sell_car')); ?>
                </a>
            </div>
        </div>

        <!-- Integrated Showroom Search Dock -->
        <form class="mc-search-dock" action="<?php echo esc_url($vehicles_url); ?>" method="get" role="search" aria-label="<?php echo esc_attr(mc_t('search')); ?>">
            <div class="mc-search-dock__field">
                <label for="heroSearchInput"><?php echo esc_html(mc_t('search')); ?></label>
                <input id="heroSearchInput"
                       type="text"
                       name="s"
                       placeholder="<?php echo esc_attr(mc_t('search_placeholder')); ?>"
                       value="<?php echo esc_attr(get_search_query()); ?>">
            </div>

            <div class="mc-search-dock__field">
                <label for="heroBrandSelect"><?php echo esc_html(mc_t('brand')); ?></label>
                <select id="heroBrandSelect" name="brand">
                    <option value=""><?php echo esc_html(mc_t('all_brands')); ?></option>
                    <?php if (!is_wp_error($brands) && !empty($brands)) :
                        foreach ($brands as $brand) : ?>
                            <option value="<?php echo esc_attr($brand->term_id); ?>">
                                <?php echo esc_html($brand->name); ?>
                            </option>
                        <?php endforeach;
                    endif; ?>
                </select>
            </div>

            <div class="mc-search-dock__field">
                <label for="heroBudgetSelect"><?php echo esc_html(mc_t('budget_max')); ?></label>
                <select id="heroBudgetSelect" name="price_max">
                    <option value=""><?php echo esc_html(mc_t('max')); ?></option>
                    <?php foreach (array(200000, 350000, 500000, 750000, 1000000) as $budget_step) : ?>
                        <option value="<?php echo esc_attr($budget_step); ?>">
                            <?php echo esc_html(mc_format_number($budget_step) . ' ' . mc_t('dh')); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary mc-search-dock__submit">
                <?php echo mc_icon('search'); ?>
                <span><?php echo esc_html(mc_t('search')); ?></span>
            </button>
        </form>
    </div>
</section>

<!-- 2. MOVING CAR BRAND LOGO SHOWCASE -->
<!-- <?php get_template_part('template-parts/brand-carousel'); ?> -->
<!-- SECTION SHOWROOM DES MARQUES (2 RANGÉES) -->
<section class="mc-brands-showcase">
    <div class="container">
        <h3 class="mc-brands-title">MARQUES DISPONIBLES</h3>
    </div>

    <div class="mc-marquee-wrapper">
        
        <!-- Rangée 1 : Marques Populaires -->
        <div class="mc-marquee-track mc-marquee-track--left">
            <div class="mc-marquee-content">
                <?php
                $brands_row_1 = [
                    ['name' => 'Mercedes-Benz', 'slug' => 'mercedes'],
                    ['name' => 'BMW', 'slug' => 'bmw'],
                    ['name' => 'Audi', 'slug' => 'audi'],
                    ['name' => 'Volkswagen', 'slug' => 'volkswagen'],
                    ['name' => 'Toyota', 'slug' => 'toyota'],
                    ['name' => 'Renault', 'slug' => 'renault'],
                    ['name' => 'Peugeot', 'slug' => 'peugeot'],
                    ['name' => 'Citroën', 'slug' => 'citroen'],
                    ['name' => 'Ford', 'slug' => 'ford'],
                    ['name' => 'Hyundai', 'slug' => 'hyundai'],
                    ['name' => 'Kia', 'slug' => 'kia'],
                    ['name' => 'Nissan', 'slug' => 'nissan'],
                    ['name' => 'Opel', 'slug' => 'opel'],
                    ['name' => 'Fiat', 'slug' => 'fiat'],
                    ['name' => 'Honda', 'slug' => 'honda'],
                    ['name' => 'Mazda', 'slug' => 'mazda'],
                    ['name' => 'Suzuki', 'slug' => 'suzuki'],
                    ['name' => 'Volvo', 'slug' => 'volvo'],
                ];
                
                $loop_brands = array_merge($brands_row_1, $brands_row_1);
                foreach ($loop_brands as $brand) {
                    $slug = sanitize_title($brand['name']);
                    $catalog_url = add_query_arg('brand', $slug, home_url('/vehicles/'));
                    echo '<a href="' . esc_url($catalog_url) . '" class="mc-brand-item">';
                    echo '<img src="https://cdn.simpleicons.org/' . esc_attr($brand['slug']) . '/FFFFFF" alt="' . esc_attr($brand['name']) . '" loading="lazy" onerror="this.style.display=\'none\'">';
                    echo '</a>';
                }
                ?>
            </div>
        </div>

        <!-- Rangée 2 : Premium + Luxe -->
        <div class="mc-marquee-track mc-marquee-track--right">
            <div class="mc-marquee-content">
                <?php
                $brands_row_2 = [
                    ['name' => 'Porsche', 'slug' => 'porsche'],
                    ['name' => 'Lexus', 'slug' => 'lexus'],
                    ['name' => 'Land Rover', 'slug' => 'landrover'],
                    ['name' => 'Jaguar', 'slug' => 'jaguar'],
                    ['name' => 'Tesla', 'slug' => 'tesla'],
                    ['name' => 'Ferrari', 'slug' => 'ferrari'],
                    ['name' => 'Lamborghini', 'slug' => 'lamborghini'],
                    ['name' => 'Bentley', 'slug' => 'bentley'],
                    ['name' => 'Rolls-Royce', 'slug' => 'rollsroyce'],
                    ['name' => 'Maserati', 'slug' => 'maserati'],
                    ['name' => 'Aston Martin', 'slug' => 'astonmartin'],
                    ['name' => 'McLaren', 'slug' => 'mclaren'],
                    ['name' => 'Bugatti', 'slug' => 'bugatti'],
                    ['name' => 'Alfa Romeo', 'slug' => 'alfaromeo'],
                    ['name' => 'Mini', 'slug' => 'mini'],
                    ['name' => 'Jeep', 'slug' => 'jeep'],
                    ['name' => 'Subaru', 'slug' => 'subaru'],
                    ['name' => 'Chevrolet', 'slug' => 'chevrolet'],
                ];
                
                $loop_brands = array_merge($brands_row_2, $brands_row_2);
                foreach ($loop_brands as $brand) {
                    $slug = sanitize_title($brand['name']);
                    $catalog_url = add_query_arg('brand', $slug, home_url('/vehicles/'));
                    echo '<a href="' . esc_url($catalog_url) . '" class="mc-brand-item">';
                    echo '<img src="https://cdn.simpleicons.org/' . esc_attr($brand['slug']) . '/FFFFFF" alt="' . esc_attr($brand['name']) . '" loading="lazy" onerror="this.style.display=\'none\'">';
                    echo '</a>';
                }
                ?>
            </div>
        </div>

    </div>
</section>

<!-- 3. FEATURED VEHICLES -->
<?php
$featured = mc_get_featured_vehicles(6);
if (!empty($featured)) : ?>
<section class="mc-section mc-section--ivory">
    <div class="container">
        <div class="mc-section-head" data-reveal>
            <div class="mc-section-head__text">
                <span class="mc-eyebrow"><?php echo esc_html($lang === 'ar' ? 'صالة العرض' : 'Sélection du showroom'); ?></span>
                <h2 class="mc-section-head__title"><?php echo esc_html(mc_t('featured')); ?></h2>
                <p class="mc-section-head__desc">
                    <?php echo $lang === 'ar'
                        ? 'سيارات مختارة بعناية من مخزوننا، جاهزة للتجربة والتسليم الفوري.'
                        : 'Des véhicules sélectionnés pour leur historique limpide, leur finition et leur état irréprochable.'; ?>
                </p>
            </div>
            <a href="<?php echo esc_url($vehicles_url); ?>" class="btn btn-outline">
                <?php echo esc_html(mc_t('all_vehicles')); ?>
                <?php echo mc_icon('arrow-right'); ?>
            </a>
        </div>

        <div class="vehicles-grid">
            <?php foreach ($featured as $vehicle) :
                get_template_part('template-parts/vehicle-card', null, array('vehicle' => $vehicle));
            endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 4. BROWSE BY VEHICLE CATEGORY -->
<?php if (!is_wp_error($body_types) && !empty($body_types)) :
    $display_categories = array_slice($body_types, 0, 5);
?>
<section class="mc-section mc-section--white">
    <div class="container">
        <div class="mc-section-head" data-reveal>
            <div class="mc-section-head__text">
                <span class="mc-eyebrow"><?php echo esc_html(mc_t('body_type')); ?></span>
                <h2 class="mc-section-head__title"><?php echo esc_html(mc_t('browse_by_category')); ?></h2>
                <p class="mc-section-head__desc"><?php echo esc_html(mc_t('browse_by_category_sub')); ?></p>
            </div>
        </div>

        <div class="mc-categories-grid">
            <?php foreach ($display_categories as $cat) :
                $cat_url = add_query_arg('body_type', $cat->term_id, $vehicles_url);
                ?>
                <a href="<?php echo esc_url($cat_url); ?>" class="mc-category-tile" data-reveal>
                    <svg class="mc-category-tile__icon" aria-hidden="true" viewBox="0 0 48 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19h40M8 19l3-7.5C12.2 8.8 14.6 7 17.5 7h11.2c2.8 0 5.3 1.6 6.8 4l3.5 3.5c1.5 1 2.5 2.6 2.5 4.5H8z"/>
                        <circle cx="13.5" cy="20" r="3.5" fill="var(--mc-canvas)"/>
                        <circle cx="35.5" cy="20" r="3.5" fill="var(--mc-canvas)"/>
                    </svg>
                    <span class="mc-category-tile__name"><?php echo esc_html($cat->name); ?></span>
                    <span class="mc-category-tile__count">
                        <?php echo esc_html((int) $cat->count . ' ' . mc_t('vehicles_count_label')); ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 5. LATEST ARRIVALS -->
<?php
$latest = mc_get_latest_vehicles(6);
if (!empty($latest)) : ?>
<section class="mc-section mc-section--ivory">
    <div class="container">
        <div class="mc-section-head" data-reveal>
            <div class="mc-section-head__text">
                <span class="mc-eyebrow"><?php echo esc_html($lang === 'ar' ? 'وصل حديثاً' : 'Nouveautés'); ?></span>
                <h2 class="mc-section-head__title"><?php echo esc_html(mc_t('latest_vehicles')); ?></h2>
            </div>
            <a href="<?php echo esc_url($vehicles_url); ?>" class="btn btn-outline">
                <?php echo esc_html(mc_t('explore_vehicles')); ?>
                <?php echo mc_icon('arrow-right'); ?>
            </a>
        </div>

        <div class="vehicles-grid">
            <?php foreach ($latest as $vehicle) :
                get_template_part('template-parts/vehicle-card', null, array('vehicle' => $vehicle));
            endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 6. WHY CHOOSE MATRIXCARS (TRUST PILLARS) -->
<section class="mc-section mc-section--white">
    <div class="container">
        <div class="mc-section-head" data-reveal>
            <div class="mc-section-head__text">
                <span class="mc-eyebrow"><?php echo esc_html($lang === 'ar' ? 'الالتزام والجودة' : 'Engagements'); ?></span>
                <h2 class="mc-section-head__title"><?php echo esc_html(mc_t('why_choose')); ?></h2>
                <p class="mc-section-head__desc">
                    <?php echo $lang === 'ar'
                        ? 'معايير واضحة لتجربة شراء وبيع سيارات خالية من المفاجآت.'
                        : 'Des standards rigoureux pour acheter ou céder un véhicule en toute sérénité.'; ?>
                </p>
            </div>
        </div>

        <div class="mc-pillars-grid">
            <?php
            $pillars = array(
                array(
                    'num'      => '01',
                    'title_fr' => 'Transparence documentée',
                    'title_ar' => 'شفافية موثقة',
                    'desc_fr'  => 'Historique vérifié, kilométrage certifié et fiche complète publiée sans omission.',
                    'desc_ar'  => 'تاريخ موثق، مسافة سير حقيقية ومواصفات دقيقة بدون أي غموض.',
                ),
                array(
                    'num'      => '02',
                    'title_fr' => 'Inspection 130 points',
                    'title_ar' => 'فحص 130 نقطة',
                    'desc_fr'  => 'Chaque véhicule passe entre les mains de nos techniciens sur six axes de contrôle.',
                    'desc_ar'  => 'كل مركبة تخضع لمراقبة تقنية دقيقة عبر ستة محاور أساسية.',
                ),
                array(
                    'num'      => '03',
                    'title_fr' => 'Sélection rigoureuse',
                    'title_ar' => 'انتقاء صارم',
                    'desc_fr'  => 'Seuls les véhicules répondant à nos critères esthétiques et mécaniques rejoignent le showroom.',
                    'desc_ar'  => 'فقط السيارات المطابقة لمعاييرنا الميكانيكية والجمالية تدخل المعرض.',
                ),
                array(
                    'num'      => '04',
                    'title_fr' => 'Conseil personnalisé',
                    'title_ar' => 'مرافقة مخصصة',
                    'desc_fr'  => 'Un interlocuteur dédié par téléphone, WhatsApp ou sur rendez-vous à Casablanca.',
                    'desc_ar'  => 'مستشار مخصص لمرافقتك عبر الهاتف أو واتساب أو في صالة العرض بالدار البيضاء.',
                ),
            );
            foreach ($pillars as $p) : ?>
                <article class="mc-pillar" data-reveal>
                    <span class="mc-pillar__num"><?php echo esc_html($p['num']); ?></span>
                    <h3 class="mc-pillar__title"><?php echo esc_html($lang === 'ar' ? $p['title_ar'] : $p['title_fr']); ?></h3>
                    <p class="mc-pillar__desc"><?php echo esc_html($lang === 'ar' ? $p['desc_ar'] : $p['desc_fr']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 7. EXPERTISE 130 POINTS ARCHITECTURAL SHOWCASE -->
<section class="mc-section mc-section--dark">
    <div class="container">
        <div class="mc-expertise-split">
            <div data-reveal>
                <span class="mc-eyebrow"><?php echo esc_html(mc_t('expertise')); ?></span>
                <h2 class="mc-section-head__title"><?php echo esc_html(mc_t('expertise_section_title')); ?></h2>
                <p class="mc-section-head__desc" style="margin-bottom: 28px;">
                    <?php echo esc_html(mc_t('expertise_section_desc')); ?>
                </p>
                <a href="<?php echo esc_url($exp_url); ?>" class="btn btn-primary">
                    <?php echo esc_html(mc_t('expertise_section_link')); ?>
                    <?php echo mc_icon('arrow-right'); ?>
                </a>
            </div>

            <div class="mc-axes-compact">
                <?php
                $axes = array(
                    array('num' => '01', 'fr' => mc_t('expertise_axis_01'), 'ar' => mc_t('expertise_axis_01')),
                    array('num' => '02', 'fr' => mc_t('expertise_axis_02'), 'ar' => mc_t('expertise_axis_02')),
                    array('num' => '03', 'fr' => mc_t('expertise_axis_03'), 'ar' => mc_t('expertise_axis_03')),
                    array('num' => '04', 'fr' => mc_t('expertise_axis_04'), 'ar' => mc_t('expertise_axis_04')),
                    array('num' => '05', 'fr' => mc_t('expertise_axis_05'), 'ar' => mc_t('expertise_axis_05')),
                    array('num' => '06', 'fr' => mc_t('expertise_axis_06'), 'ar' => mc_t('expertise_axis_06')),
                );
                foreach ($axes as $axis) : ?>
                    <div class="mc-axis-chip" data-reveal>
                        <span class="mc-axis-chip__num"><?php echo esc_html($axis['num']); ?></span>
                        <span class="mc-axis-chip__label"><?php echo esc_html($lang === 'ar' ? $axis['ar'] : $axis['fr']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 7. PROMOTIONAL CONCIERGE & SELL CTA -->
<?php get_template_part('template-parts/search-cta'); ?>

<?php get_footer(); ?>
