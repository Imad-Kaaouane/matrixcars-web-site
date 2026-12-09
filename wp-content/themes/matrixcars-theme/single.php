<!-- single.php -->
<?php get_header(); ?>
<div class="container" style="padding:120px 24px 80px;max-width:800px;">
    <h1><?php the_title(); ?></h1>
    <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
</div>
<?php get_footer(); ?>