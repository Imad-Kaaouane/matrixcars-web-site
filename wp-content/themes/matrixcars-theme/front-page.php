<?php get_header(); ?>

<?php 
$hero_img = get_template_directory_uri() . '/assets/images/hero.jpg';
?>

<section class="hero">
    <div class="hero-bg" style="background-image: url('<?php echo esc_url($hero_img); ?>');"></div>
    <div class="container">
        <div class="hero-content">
            <span class="hero-eyebrow">MatrixCars · Morocco</span>
            <h1>
                <?php echo mc_get_current_lang() === 'ar' 
                    ? 'اكتشف سيارة <span class="accent">أحلامك</span> اليوم' 
                    : 'Trouvez la voiture <span class="accent">de vos rêves</span>'; ?>
            </h1>
            <p class="hero-description">
                <?php echo mc_get_current_lang() === 'ar' 
                    ? 'منصة مغربية متميزة لاكتشاف وشراء أفضل السيارات. جودة، شفافية، واحترافية.'
                    : 'La plateforme marocaine premium pour découvrir et acheter les meilleurs véhicules. Qualité, transparence et professionnalisme.'; ?>
            </p>
            <div class="hero-actions">
                <a href="<?php echo esc_url(home_url('/vehicles/')); ?>" class="btn btn-primary">
                    <?php echo esc_html(mc_t('explore_vehicles')); ?>
                    <?php echo mc_icon('arrow-right'); ?>
                </a>
                <a href="<?php echo esc_url(home_url('/sell-your-car/')); ?>" class="btn btn-secondary">
                    <?php echo esc_html(mc_t('sell_car')); ?>
                </a>
            </div>

            <form class="hero-search" action="<?php echo esc_url(home_url('/vehicles/')); ?>" method="get">
                <input type="text" name="s" placeholder="<?php echo esc_attr(mc_t('search_placeholder')); ?>" value="<?php echo esc_attr(get_search_query()); ?>">
                <button type="submit">
                    <?php echo mc_icon('search'); ?>
                    <span><?php echo esc_html(mc_t('search')); ?></span>
                </button>
            </form>
        </div>
    </div>
</section>

<?php 
$featured = mc_get_featured_vehicles(6);
if (!empty($featured)) : ?>
<section>
    <div class="container">
        <h2 class="section-title"><?php echo esc_html(mc_t('featured')); ?></h2>
        <p class="section-subtitle">
            <?php echo mc_get_current_lang() === 'ar' 
                ? 'سيارات مختارة بعناية من مجموعتنا'
                : 'Une sélection de véhicules choisis avec soin dans notre inventaire'; ?>
        </p>
        <div class="vehicles-grid">
            <?php foreach ($featured as $vehicle) : 
                get_template_part('template-parts/vehicle-card', null, ['vehicle' => $vehicle]);
            endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: 48px;">
            <a href="<?php echo esc_url(home_url('/vehicles/')); ?>" class="btn btn-outline">
                <?php echo esc_html(mc_t('all_vehicles')); ?>
                <?php echo mc_icon('arrow-right'); ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="alt-bg">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html(mc_t('why_choose')); ?></h2>
        <p class="section-subtitle">
            <?php echo mc_get_current_lang() === 'ar' 
                ? 'نقدم لكم تجربة استثنائية في عالم السيارات'
                : 'Une expérience automobile exceptionnelle à chaque étape'; ?>
        </p>
        <div class="features-grid">
            <?php 
            $features = [
                ['icon' => 'shield', 'title_fr' => 'Transparence totale', 'title_ar' => 'شفافية كاملة', 'desc_fr' => 'Informations claires et vérifiées sur chaque véhicule.', 'desc_ar' => 'معلومات واضحة ومُتحقق منها لكل سيارة.'],
                ['icon' => 'star', 'title_fr' => 'Sélection premium', 'title_ar' => 'اختيار متميز', 'desc_fr' => 'Des véhicules soigneusement sélectionnés pour leur qualité.', 'desc_ar' => 'سيارات مختارة بعناية لجودتها العالية.'],
                ['icon' => 'check', 'title_fr' => 'Présentation professionnelle', 'title_ar' => 'عرض احترافي', 'desc_fr' => 'Galerie photos HD et fiches techniques détaillées.', 'desc_ar' => 'معرض صور عالية الجودة ومواصفات تقنية مفصلة.'],
                ['icon' => 'phone', 'title_fr' => 'Accompagnement direct', 'title_ar' => 'مرافقة مباشرة', 'desc_fr' => 'Communication directe avec notre équipe.', 'desc_ar' => 'تواصل مباشر مع فريقنا.'],
            ];
            foreach ($features as $f) : ?>
                <div class="feature-card">
                    <div class="feature-icon"><?php echo mc_icon($f['icon']); ?></div>
                    <h3><?php echo esc_html(mc_get_current_lang() === 'ar' ? $f['title_ar'] : $f['title_fr']); ?></h3>
                    <p><?php echo esc_html(mc_get_current_lang() === 'ar' ? $f['desc_ar'] : $f['desc_fr']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php 
$latest = mc_get_latest_vehicles(6);
if (!empty($latest)) : ?>
<section>
    <div class="container">
        <h2 class="section-title"><?php echo esc_html(mc_t('latest_vehicles')); ?></h2>
        <div class="vehicles-grid">
            <?php foreach ($latest as $vehicle) : 
                get_template_part('template-parts/vehicle-card', null, ['vehicle' => $vehicle]);
            endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<!-- ============================================
     SECTION: EXPERTISE 130 POINTS
     ============================================ -->
<section class="expertise-preview-section">
    <div class="container">
        <div class="expertise-preview-layout">
            
            <!-- Colonne Gauche: Contenu -->
            <div class="expertise-preview-content">
                <span class="expertise-preview-eyebrow">
                    <?php echo mc_get_current_lang() === 'ar' ? 'خبرتنا' : 'Notre expertise'; ?>
                </span>

                <h2 class="expertise-preview-title">
                    <?php echo esc_html(mc_t('expertise_section_title')); ?>
                </h2>

                <p class="expertise-preview-desc">
                    <?php echo esc_html(mc_t('expertise_section_desc')); ?>
                </p>

                <a href="<?php echo esc_url(home_url('/our-expertise/')); ?>" class="btn btn-primary expertise-preview-btn">
                    <?php echo esc_html(mc_t('expertise_section_link')); ?>
                    <?php echo mc_icon('arrow-right'); ?>
                </a>
            </div>

            <!-- Colonne Droite: 6 Axes Grid -->
            <div class="expertise-preview-axes">
                <div class="expertise-preview-axes-grid">
                    <?php 
                    $preview_axes = [
                        ['icon' => 'gear', 'fr' => 'Mécanique', 'ar' => 'الميكانيك'],
                        ['icon' => 'car', 'fr' => 'Carrosserie', 'ar' => 'الهيكل'],
                        ['icon' => 'shield', 'fr' => 'Freinage', 'ar' => 'الفرملة'],
                        ['icon' => 'gauge', 'fr' => 'Pneumatiques', 'ar' => 'الإطارات'],
                        ['icon' => 'check', 'fr' => 'Habitacle', 'ar' => 'المقصورة'],
                        ['icon' => 'search', 'fr' => 'Électronique', 'ar' => 'الإلكترونيات'],
                    ];
                    foreach ($preview_axes as $axis) : ?>
                        <div class="expertise-preview-axis-item">
                            <div class="expertise-preview-axis-icon">
                                <?php echo mc_icon($axis['icon']); ?>
                            </div>
                            <span><?php echo esc_html(mc_get_current_lang() === 'ar' ? $axis['ar'] : $axis['fr']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2 class="section-title" style="color: var(--white);">
            <?php echo mc_get_current_lang() === 'ar' 
                ? 'هل تريد بيع سيارتك؟' 
                : 'Vous souhaitez vendre votre véhicule ?'; ?>
        </h2>
        <p>
            <?php echo mc_get_current_lang() === 'ar' 
                ? 'قدم سيارتك الآن وسنتواصل معك في أقرب وقت ممكن'
                : 'Soumettez votre véhicule et notre équipe vous contactera rapidement'; ?>
        </p>
        <a href="<?php echo esc_url(home_url('/sell-your-car/')); ?>" class="btn btn-primary">
            <?php echo esc_html(mc_t('sell_car')); ?>
            <?php echo mc_icon('arrow-right'); ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>