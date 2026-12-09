<!-- archive-mc_vehicle.php -->
<?php get_header(); 
$tax = get_queried_object();
?>
<div class="page-header">
    <div class="container">
        <h1><?php echo esc_html($tax->name); ?></h1>
    </div>
</div>
<div class="container" style="padding:60px 24px 80px;">
    <?php if (have_posts()) : ?>
        <div class="vehicles-grid">
            <?php while (have_posts()) : the_post(); 
                get_template_part('template-parts/vehicle-card', null, ['vehicle' => get_post()]);
            endwhile; ?>
        </div>
        <div class="pagination">
            <?php echo paginate_links(); ?>
        </div>
    <?php else : ?>
        <div class="empty-state">
            <h3><?php echo esc_html(mc_t('no_results')); ?></h3>
        </div>
    <?php endif; ?>
</div>
<?php get_footer(); ?>