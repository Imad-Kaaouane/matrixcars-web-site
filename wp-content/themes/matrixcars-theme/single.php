<?php get_header(); ?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => get_the_title()),
            ),
        )); ?>
        <h1><?php the_title(); ?></h1>
    </div>
</section>

<section class="mc-section mc-section--ivory">
    <div class="container">
        <article class="mc-prose" style="margin-inline:auto;">
            <?php while (have_posts()) : the_post();
                the_content();
            endwhile; ?>
        </article>
    </div>
</section>

<?php get_footer(); ?>
