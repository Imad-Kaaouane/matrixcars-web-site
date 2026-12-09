<?php /* Template Name: About Us */ get_header(); ?>

<div class="page-header">
    <div class="container">
        <h1><?php echo esc_html(mc_t('about')); ?></h1>
        <p>
            <?php echo mc_get_current_lang() === 'ar' 
                ? 'منصة مغربية شغوفة بعالم السيارات'
                : 'Une plateforme marocaine passionnée par l\'automobile'; ?>
        </p>
    </div>
</div>

<section>
    <div class="container">
        <div class="about-content">
            <div class="about-image">
                <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--charcoal),var(--graphite));display:flex;align-items:center;justify-content:center;color:var(--white);font-size:4rem;font-weight:900;">M</div>
            </div>
            <div>
                <h2 style="margin-bottom:20px;">
                    <?php echo mc_get_current_lang() === 'ar' 
                        ? 'رؤيتنا' 
                        : 'Notre vision'; ?>
                </h2>
                <p style="color:var(--text-muted);font-size:1.05rem;line-height:1.8;margin-bottom:20px;">
                    <?php echo mc_get_current_lang() === 'ar' 
                        ? 'MatrixCars هي منصة مغربية متميزة مخصصة لعالم السيارات. هدفنا هو تقديم تجربة استثنائية لعشاق السيارات، من خلال عرض احترافي وشفاف للسيارات المتاحة.'
                        : 'MatrixCars est une plateforme marocaine premium dédiée à l\'univers automobile. Notre objectif est d\'offrir une expérience exceptionnelle aux passionnés, à travers une présentation professionnelle et transparente des véhicules disponibles.'; ?>
                </p>
                <p style="color:var(--text-muted);font-size:1.05rem;line-height:1.8;">
                    <?php echo mc_get_current_lang() === 'ar' 
                        ? 'نحن نؤمن بأن شراء سيارة يجب أن يكون تجربة سلسة وممتعة. لهذا نعمل على توفير معلومات واضحة، صور احترافية، وخدمة عملاء متميزة.'
                        : 'Nous croyons que l\'achat d\'une voiture doit être une expérience fluide et agréable. C\'est pourquoi nous nous efforçons de fournir des informations claires, des photos professionnelles et un service client exceptionnel.'; ?>
                </p>
            </div>
        </div>

        <div class="values-grid">
            <?php 
            $values = [
                ['num' => '01', 'title_fr' => 'Transparence', 'title_ar' => 'الشفافية', 'desc_fr' => 'Des informations honnêtes et vérifiées.', 'desc_ar' => 'معلومات صادقة ومُتحقق منها.'],
                ['num' => '02', 'title_fr' => 'Qualité', 'title_ar' => 'الجودة', 'desc_fr' => 'Une sélection rigoureuse des véhicules.', 'desc_ar' => 'اختيار دقيق للسيارات.'],
                ['num' => '03', 'title_fr' => 'Simplicité', 'title_ar' => 'البساطة', 'desc_fr' => 'Une expérience claire et intuitive.', 'desc_ar' => 'تجربة واضحة وبديهية.'],
                ['num' => '04', 'title_fr' => 'Confiance', 'title_ar' => 'الثقة', 'desc_fr' => 'Une relation de confiance avec nos clients.', 'desc_ar' => 'علاقة ثقة مع عملائنا.'],
            ];
            foreach ($values as $v) : ?>
                <div class="value-card">
                    <div class="num"><?php echo esc_html($v['num']); ?></div>
                    <h3><?php echo esc_html(mc_get_current_lang() === 'ar' ? $v['title_ar'] : $v['title_fr']); ?></h3>
                    <p><?php echo esc_html(mc_get_current_lang() === 'ar' ? $v['desc_ar'] : $v['desc_fr']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>