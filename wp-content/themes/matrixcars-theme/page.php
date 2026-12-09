<!-- page.php -->
<?php get_header(); ?>
<div class="page-header"><div class="container"><h1><?php the_title(); ?></h1></div></div>
<div class="container" style="padding:80px 24px;">
    <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
</div>
<?php get_footer(); ?>