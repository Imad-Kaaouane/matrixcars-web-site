<?php
/* Template Name: Our Expertise */
get_header();
?>

<!-- HERO SECTION -->
<section class="expertise-hero">
    <div class="container">
        <div class="expertise-hero-content">
            <span class="expertise-badge">EXPERTISE 130 POINTS</span>
            <h1 class="expertise-hero-title"><?php echo esc_html(mc_t('expertise_hero_title')); ?></h1>
            <p class="expertise-hero-desc"><?php echo esc_html(mc_t('expertise_hero_desc')); ?></p>
        </div>
    </div>
</section>

<!-- 6 AXES D'EXPERTISE -->
<section class="expertise-axes">
    <div class="container">
        <div class="axes-grid">
            
            <!-- AXE 01: Mécanique -->
            <div class="axe-card">
                <div class="axe-header">
                    <span class="axe-number">AXE 01</span>
                    <div class="axe-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="axe-title"><?php echo esc_html(mc_t('expertise_axis_01')); ?></h3>
                <p class="axe-desc"><?php echo esc_html(mc_t('expertise_axis_01_desc')); ?></p>
            </div>

            <!-- AXE 02: Carrosserie -->
            <div class="axe-card">
                <div class="axe-header">
                    <span class="axe-number">AXE 02</span>
                    <div class="axe-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2M5 17l-1 3h16l-1-3M9 10h6"/>
                        </svg>
                    </div>
                </div>
                <h3 class="axe-title"><?php echo esc_html(mc_t('expertise_axis_02')); ?></h3>
                <p class="axe-desc"><?php echo esc_html(mc_t('expertise_axis_02_desc')); ?></p>
            </div>

            <!-- AXE 03: Freinage -->
            <div class="axe-card">
                <div class="axe-header">
                    <span class="axe-number">AXE 03</span>
                    <div class="axe-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M12 2v4M12 18v4M2 12h4M18 12h4"/>
                        </svg>
                    </div>
                </div>
                <h3 class="axe-title"><?php echo esc_html(mc_t('expertise_axis_03')); ?></h3>
                <p class="axe-desc"><?php echo esc_html(mc_t('expertise_axis_03_desc')); ?></p>
            </div>

            <!-- AXE 04: Pneumatiques -->
            <div class="axe-card">
                <div class="axe-header">
                    <span class="axe-number">AXE 04</span>
                    <div class="axe-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="12" r="6"/>
                            <circle cx="12" cy="12" r="2"/>
                        </svg>
                    </div>
                </div>
                <h3 class="axe-title"><?php echo esc_html(mc_t('expertise_axis_04')); ?></h3>
                <p class="axe-desc"><?php echo esc_html(mc_t('expertise_axis_04_desc')); ?></p>
            </div>

            <!-- AXE 05: Habitacle -->
            <div class="axe-card">
                <div class="axe-header">
                    <span class="axe-number">AXE 05</span>
                    <div class="axe-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 9V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v3"/>
                            <path d="M2 11v5a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v2H6v-2a2 2 0 0 0-4 0Z"/>
                            <path d="M4 18v2M20 18v2"/>
                        </svg>
                    </div>
                </div>
                <h3 class="axe-title"><?php echo esc_html(mc_t('expertise_axis_05')); ?></h3>
                <p class="axe-desc"><?php echo esc_html(mc_t('expertise_axis_05_desc')); ?></p>
            </div>

            <!-- AXE 06: Électronique -->
            <div class="axe-card">
                <div class="axe-header">
                    <span class="axe-number">AXE 06</span>
                    <div class="axe-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                            <line x1="8" y1="21" x2="16" y2="21"/>
                            <line x1="12" y1="17" x2="12" y2="21"/>
                            <path d="M7 8h2M11 8h2M15 8h2M7 12h10"/>
                        </svg>
                    </div>
                </div>
                <h3 class="axe-title"><?php echo esc_html(mc_t('expertise_axis_06')); ?></h3>
                <p class="axe-desc"><?php echo esc_html(mc_t('expertise_axis_06_desc')); ?></p>
            </div>

        </div>
    </div>
</section>

<!-- SYSTÈME DE NOTATION -->
<section class="expertise-rating">
    <div class="container">
        <div class="rating-content">
            <h2 class="rating-title"><?php echo esc_html(mc_t('expertise_rating_title')); ?></h2>
            <p class="rating-desc"><?php echo esc_html(mc_t('expertise_rating_desc')); ?></p>
            
            <div class="rating-scale">
                <div class="rating-item">
                    <div class="rating-stars">★★★★★</div>
                    <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_5')); ?></p>
                </div>
                <div class="rating-item">
                    <div class="rating-stars">★★★★☆</div>
                    <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_4')); ?></p>
                </div>
                <div class="rating-item">
                    <div class="rating-stars">★★★☆☆</div>
                    <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_3')); ?></p>
                </div>
                <div class="rating-item">
                    <div class="rating-stars">★★☆☆☆</div>
                    <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_2')); ?></p>
                </div>
                <div class="rating-item">
                    <div class="rating-stars">★☆☆☆☆</div>
                    <p class="rating-text"><?php echo esc_html(mc_t('expertise_rating_1')); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NOTE TRANSPARENTE -->
<section class="expertise-note-section">
    <div class="container">
        <div class="note-box">
            <div class="note-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="16" x2="12" y2="12"/>
                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
            </div>
            <p class="note-text"><?php echo esc_html(mc_t('expertise_note')); ?></p>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section class="expertise-cta">
    <div class="container">
        <h2 class="cta-title"><?php echo esc_html(mc_get_current_lang() === 'ar' ? 'مستعد لاكتشاف سياراتنا المفحوصة؟' : 'Prêt à découvrir nos véhicules expertisés ?'); ?></h2>
        <a href="<?php echo esc_url(home_url('/vehicles/')); ?>" class="btn btn-primary btn-large">
            <?php echo esc_html(mc_t('expertise_cta')); ?>
            <?php echo mc_icon('arrow-right'); ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>