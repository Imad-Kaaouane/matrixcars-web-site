<?php
/* Template Name: About Us */
get_header();

$lang         = mc_get_current_lang();
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');
$contact_url  = mc_get_page_url('page-contact.php', 'contact');
$showroom_img = get_template_directory_uri() . '/assets/images/showroom-about.jpg';
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => mc_t('about')),
            ),
        )); ?>
        <h1><?php echo esc_html(mc_t('about')); ?></h1>
        <p>
            <?php echo esc_html($lang === 'ar'
                ? 'منصة ومعرض مغربي شغوف بعالم السيارات والتميز.'
                : 'Un showroom automobile marocain guidé par l\'exigence, la transparence et la passion mécanique.'); ?>
        </p>
    </div>
</section>

<section class="mc-section mc-section--ivory">
    <div class="container">
        <div class="about-content">
            <div class="about-image" data-reveal>
                <img src="<?php echo esc_url($showroom_img); ?>"
                     alt="<?php echo esc_attr($lang === 'ar' ? 'معرض MatrixCars' : 'Showroom MatrixCars Casablanca'); ?>">
            </div>

            <div class="about-copy" data-reveal>
                <span class="mc-eyebrow"><?php echo esc_html($lang === 'ar' ? 'هويتنا' : 'Identité & Mission'); ?></span>
                <h2>
                    <?php echo esc_html($lang === 'ar' ? 'رؤيتنا لعالم السيارات' : 'Notre vision de l\'automobile'); ?>
                </h2>
                <p>
                    <?php echo esc_html($lang === 'ar'
                        ? 'MatrixCars هي منصة مغربية متميزة مخصصة لعالم السيارات. هدفنا هو تقديم تجربة استثنائية لعشاق السيارات، من خلال عرض احترافي وشفاف للسيارات المتاحة.'
                        : 'MatrixCars est née à Casablanca avec une conviction simple : acquérir ou céder un véhicule de standing au Maroc doit être une expérience claire, sereine et irréprochable.'); ?>
                </p>
                <p>
                    <?php echo esc_html($lang === 'ar'
                        ? 'نحن نؤمن بأن شراء سيارة يجب أن يكون تجربة سلسة وممتعة. لهذا نعمل على توفير معلومات واضحة، صور احترافية، وخدمة عملاء متميزة.'
                        : 'Chaque véhicule présenté dans notre showroom fait l\'objet d\'une sélection stricte et d\'un contrôle sur 130 points. Nous privilégions la précision des fiches techniques, la transparence historique et le conseil personnalisé.'); ?>
                </p>
                <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:24px;">
                    <a href="<?php echo esc_url($vehicles_url); ?>" class="btn btn-primary">
                        <?php echo esc_html(mc_t('explore_vehicles')); ?>
                        <?php echo mc_icon('arrow-right'); ?>
                    </a>
                    <a href="<?php echo esc_url($contact_url); ?>" class="btn btn-outline">
                        <?php echo esc_html(mc_t('contact')); ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="values-grid">
            <?php
            $values = array(
                array('num' => '01', 'title_fr' => 'Transparence', 'title_ar' => 'الشفافية', 'desc_fr' => 'Des informations honnêtes, vérifiées et documentées sur chaque véhicule.', 'desc_ar' => 'معلومات صادقة ومُتحقق منها لكل سيارة.'),
                array('num' => '02', 'title_fr' => 'Qualité', 'title_ar' => 'الجودة', 'desc_fr' => 'Une sélection rigoureuse des modèles, motorisations et finitions.', 'desc_ar' => 'اختيار دقيق للسيارات ومستويات التجهيز.'),
                array('num' => '03', 'title_fr' => 'Simplicité', 'title_ar' => 'البساطة', 'desc_fr' => 'Un parcours clair pour acheter, rechercher ou vendre votre voiture.', 'desc_ar' => 'مسار واضح وسهل للشراء أو البحث أو البيع.'),
                array('num' => '04', 'title_fr' => 'Confiance', 'title_ar' => 'الثقة', 'desc_fr' => 'Une relation durable avec nos clients avant, pendant et après la remise des clés.', 'desc_ar' => 'علاقة ثقة مستمرة مع عملائنا في كل مرحلة.'),
            );
            foreach ($values as $v) : ?>
                <article class="value-card" data-reveal>
                    <div class="num"><?php echo esc_html($v['num']); ?></div>
                    <h3><?php echo esc_html($lang === 'ar' ? $v['title_ar'] : $v['title_fr']); ?></h3>
                    <p><?php echo esc_html($lang === 'ar' ? $v['desc_ar'] : $v['desc_fr']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/search-cta'); ?>

<?php get_footer(); ?>
