<?php
get_header();

global $wp_query;
$lang         = mc_get_current_lang();
$queried      = get_queried_object();
$vehicles_url = mc_get_page_url('page-vehicles.php', 'vehicles');
$is_taxonomy  = is_tax();
$locked_tax   = $is_taxonomy && isset($queried->taxonomy) ? $queried->taxonomy : '';

if ($is_taxonomy && isset($queried->name)) {
    $archive_title = $queried->name;
    $archive_desc  = !empty($queried->description)
        ? wp_strip_all_tags($queried->description)
        : ($lang === 'ar' ? 'تصفح جميع المركبات المتوفرة في هذه الفئة.' : 'Découvrez les véhicules disponibles pour cette sélection.');
    $archive_url   = get_term_link($queried);
    $breadcrumbs   = array(
        array('label' => mc_t('buy_car'), 'url' => $vehicles_url),
        array('label' => $archive_title),
    );
} else {
    $archive_title = mc_t('all_vehicles');
    $archive_desc  = $lang === 'ar'
        ? 'مركبات مفحوصة ومعتمدة من طرف خبرائنا، متاحة للمعاينة الفورية.'
        : 'Des véhicules rigoureusement inspectés sur 130 points de contrôle, prêts à prendre la route.';
    $archive_url   = get_post_type_archive_link('mc_vehicle') ?: $vehicles_url;
    $breadcrumbs   = array(
        array('label' => mc_t('buy_car')),
    );
}

$paged = max(1, get_query_var('paged', 1));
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
);
?>

<section class="page-header">
    <div class="container">
        <?php get_template_part('template-parts/breadcrumbs', null, array('items' => $breadcrumbs)); ?>
        <h1><?php echo esc_html($archive_title); ?></h1>
        <p><?php echo esc_html($archive_desc); ?></p>
    </div>
</section>

<?php
get_template_part('template-parts/catalogue-content', null, array(
    'query'       => $wp_query,
    'filter_args' => $args,
    'form_action' => is_wp_error($archive_url) ? $vehicles_url : $archive_url,
    'reset_url'   => is_wp_error($archive_url) ? $vehicles_url : $archive_url,
    'paged'       => $paged,
    'locked_tax'  => $locked_tax,
));

get_template_part('template-parts/search-cta');

get_footer();
