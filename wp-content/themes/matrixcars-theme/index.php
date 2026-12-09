<?php
get_header();
$lang = mc_get_current_lang();
?>

<section class="page-header">
    <div class="container">
        <h1><?php echo esc_html(mc_get_setting('site_name', 'MatrixCars')); ?></h1>
        <p><?php echo esc_html(get_bloginfo('description')); ?></p>
    </div>
</section>

<section class="mc-section mc-section--ivory">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="vehicles-grid">
                <?php while (have_posts()) : the_post();
                    if (get_post_type() === 'mc_vehicle') :
                        get_template_part('template-parts/vehicle-card', null, array('vehicle' => get_post()));
                    else : ?>
                        <article class="mc-pillar" style="border:1px solid var(--mc-border);border-radius:var(--mc-radius);">
                            <h2 style="font-size:1.25rem;margin-bottom:8px;">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <div style="color:var(--mc-ink-muted);font-size:0.92rem;margin-bottom:16px;">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm">
                                <?php echo esc_html(mc_t('view_details')); ?>
                            </a>
                        </article>
                    <?php endif;
                endwhile; ?>
            </div>
            <div class="pagination">
                <?php echo paginate_links(); ?>
            </div>
        <?php else : ?>
            <div class="empty-state">
                <?php echo mc_icon('search'); ?>
                <h3><?php echo esc_html(mc_t('no_results')); ?></h3>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary btn-sm" style="margin-top:20px;">
                    <?php echo esc_html(mc_t('home')); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
