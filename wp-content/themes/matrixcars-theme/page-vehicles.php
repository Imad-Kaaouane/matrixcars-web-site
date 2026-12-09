<?php
/* Template Name: Vehicles Catalogue */
get_header();

$lang  = mc_get_current_lang();
$paged = max(1, get_query_var('paged', 1), get_query_var('page', 1));
$args  = array(
    's'            => sanitize_text_field($_GET['s'] ?? ''),
    'brand'        => sanitize_text_field($_GET['brand'] ?? ''),
    'model'        => sanitize_text_field($_GET['model'] ?? ''),
    'body_type'    => sanitize_text_field($_GET['body_type'] ?? ''),
    'fuel'         => sanitize_text_field($_GET['fuel'] ?? ''),
    'transmission' => sanitize_text_field($_GET['transmission'] ?? ''),
    'city'         => sanitize_text_field($_GET['city'] ?? ''),
    'price_min'    => sanitize_text_field($_GET['price_min'] ?? ''),
    'price_max'    => sanitize_text_field($_GET['price_max'] ?? ''),
    'mileage_min'  => sanitize_text_field($_GET['mileage_min'] ?? ''),
    'mileage_max'  => sanitize_text_field($_GET['mileage_max'] ?? ''),
    'year_min'     => sanitize_text_field($_GET['year_min'] ?? ''),
    'year_max'     => sanitize_text_field($_GET['year_max'] ?? ''),
    'sort'         => sanitize_text_field($_GET['sort'] ?? 'newest'),
    'status'       => sanitize_text_field($_GET['status'] ?? ''),
    'paged'        => $paged,
    'per_page'     => 12,
);

$query_args = mc_build_vehicle_query($args);
$vehicles   = new WP_Query($query_args);
$page_url   = get_permalink() ?: mc_get_page_url('page-vehicles.php', 'vehicles');
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array(
            'items' => array(
                array('label' => mc_t('buy_car')),
            ),
        )); ?>
        <h1><?php echo esc_html(mc_t('all_vehicles')); ?></h1>
        <p>
            <?php echo $lang === 'ar'
                ? 'مركبات مفحوصة ومعتمدة من طرف خبرائنا، متاحة للمعاينة الفورية.'
                : 'Des véhicules rigoureusement inspectés sur 130 points de contrôle, prêts à prendre la route.'; ?>
        </p>
    </div>
</section>

<?php
get_template_part('template-parts/catalogue-content', null, array(
    'query'       => $vehicles,
    'filter_args' => $args,
    'form_action' => $page_url,
    'reset_url'   => $page_url,
    'paged'       => $paged,
));

get_template_part('template-parts/search-cta');

get_footer();
