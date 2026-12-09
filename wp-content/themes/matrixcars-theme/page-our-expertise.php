<?php
/* Template Name: Our Expertise */
get_header();

$lang         = mc_get_current_lang();
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => mc_t('expertise')),
            ),
        )); ?>
        <span class="mc-eyebrow">EXPERTISE 130 POINTS</span>
        <h1><?php echo esc_html(mc_t('expertise_hero_title')); ?></h1>
        <p><?php echo esc_html(mc_t('expertise_hero_desc')); ?></p>
    </div>
</section>

<!-- 6 AXES D'EXPERTISE -->
<section class="mc-section mc-section--ivory">
    <div class="container">
        <div class="axes-grid">
            <?php
            $axes = array(
                array('num' => '01', 'icon' => 'gear', 'title' => mc_t('expertise_axis_01'), 'desc' => mc_t('expertise_axis_01_desc')),
                array('num' => '02', 'icon' => 'car', 'title' => mc_t('expertise_axis_02'), 'desc' => mc_t('expertise_axis_02_desc')),
                array('num' => '03', 'icon' => 'shield', 'title' => mc_t('expertise_axis_03'), 'desc' => mc_t('expertise_axis_03_desc')),
                array('num' => '04', 'icon' => 'gauge', 'title' => mc_t('expertise_axis_04'), 'desc' => mc_t('expertise_axis_04_desc')),
                array('num' => '05', 'icon' => 'check', 'title' => mc_t('expertise_axis_05'), 'desc' => mc_t('expertise_axis_05_desc')),
                array('num' => '06', 'icon' => 'search', 'title' => mc_t('expertise_axis_06'), 'desc' => mc_t('expertise_axis_06_desc')),
            );
            foreach ($axes as $axis) : ?>
                <article class="axe-card" data-reveal>
                    <div class="axe-header">
                        <span class="axe-number">AXE <?php echo esc_html($axis['num']); ?></span>
                        <div class="axe-icon"><?php echo mc_icon($axis['icon']); ?></div>
                    </div>
                    <h2 class="axe-title"><?php echo esc_html($axis['title']); ?></h2>
                    <p class="axe-desc"><?php echo esc_html($axis['desc']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SYSTÈME DE NOTATION -->
<section class="mc-section mc-section--white">
    <div class="container">
        <div class="mc-section-head" style="justify-content:center;text-align:center;">
            <div class="mc-section-head__text">
                <span class="mc-eyebrow" style="justify-content:center;"><?php echo esc_html($lang === 'ar' ? 'نظام التنقيط' : 'Échelle d\'évaluation'); ?></span>
                <h2 class="mc-section-head__title"><?php echo esc_html(mc_t('expertise_rating_title')); ?></h2>
                <p class="mc-section-head__desc"><?php echo esc_html(mc_t('expertise_rating_desc')); ?></p>
            </div>
        </div>

        <div class="rating-scale">
            <div class="rating-item" data-reveal>
                <div class="rating-stars" aria-label="5 / 5">★★★★★</div>
                <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_5')); ?></p>
            </div>
            <div class="rating-item" data-reveal>
                <div class="rating-stars" aria-label="4 / 5">★★★★☆</div>
                <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_4')); ?></p>
            </div>
            <div class="rating-item" data-reveal>
                <div class="rating-stars" aria-label="3 / 5">★★★☆☆</div>
                <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_3')); ?></p>
            </div>
            <div class="rating-item" data-reveal>
                <div class="rating-stars" aria-label="2 / 5">★★☆☆☆</div>
                <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_2')); ?></p>
            </div>
            <div class="rating-item" data-reveal>
                <div class="rating-stars" aria-label="1 / 5">★☆☆☆☆</div>
                <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_1')); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- NOTE TRANSPARENTE -->
<section class="mc-section mc-section--ivory">
    <div class="container">
        <div class="note-box">
            <div class="note-icon"><?php echo mc_icon('shield'); ?></div>
            <p class="note-text"><?php echo esc_html(mc_t('expertise_note')); ?></p>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section class="mc-section mc-section--dark" style="text-align:center;">
    <div class="container">
        <h2 style="margin-bottom:24px;">
            <?php echo esc_html($lang === 'ar' ? 'مستعد لاكتشاف سياراتنا المفحوصة؟' : 'Prêt à découvrir nos véhicules expertisés ?'); ?>
        </h2>
        <a href="<?php echo esc_url($vehicles_url); ?>" class="btn btn-primary btn-lg">
            <?php echo esc_html(mc_t('expertise_cta')); ?>
            <?php echo mc_icon('arrow-right'); ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>
