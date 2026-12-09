<?php
if (!defined('ABSPATH')) exit;

class MC_Admin_Dashboard {
    public static function init() {
        add_action('wp_dashboard_setup', [__CLASS__, 'add_dashboard']);
        add_filter('manage_mc_vehicle_posts_columns', [__CLASS__, 'columns']);
        add_action('manage_mc_vehicle_posts_custom_column', [__CLASS__, 'column_content'], 10, 2);
        add_filter('manage_edit-mc_vehicle_sortable_columns', [__CLASS__, 'sortable']);
    }

    public static function add_dashboard() {
        wp_add_dashboard_widget(
            'mc_dashboard_widget',
            'MatrixCars - Aperçu',
            [__CLASS__, 'render_dashboard']
        );
    }

    public static function render_dashboard() {
        $total = wp_count_posts('mc_vehicle');
        $published = $total->publish ?? 0;
        $draft = $total->draft ?? 0;

        $available = count(get_posts(['post_type' => 'mc_vehicle', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_query' => [['key' => '_mc_status', 'value' => 'available']]]));
        $reserved = count(get_posts(['post_type' => 'mc_vehicle', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_query' => [['key' => '_mc_status', 'value' => 'reserved']]]));
        $sold = count(get_posts(['post_type' => 'mc_vehicle', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_query' => [['key' => '_mc_status', 'value' => 'sold']]]));

        $submissions = wp_count_posts('mc_submission');
        $pending = $submissions->publish ?? 0;

        echo '<div class="mc-dashboard-stats">';
        echo '<div class="mc-stat"><span class="num">' . $published . '</span><span class="lbl">Véhicules publiés</span></div>';
        echo '<div class="mc-stat"><span class="num">' . $available . '</span><span class="lbl">Disponibles</span></div>';
        echo '<div class="mc-stat"><span class="num">' . $reserved . '</span><span class="lbl">Réservées</span></div>';
        echo '<div class="mc-stat"><span class="num">' . $sold . '</span><span class="lbl">Vendues</span></div>';
        echo '<div class="mc-stat"><span class="num">' . $pending . '</span><span class="lbl">Soumissions</span></div>';
        echo '</div>';
    }

    public static function columns($columns) {
        $new = [];
        $new['cb'] = $columns['cb'];
        $new['thumbnail'] = __('Image', 'matrixcars');
        $new['title'] = $columns['title'];
        $new['mc_brand'] = __('Marque', 'matrixcars');
        $new['mc_price'] = __('Prix', 'matrixcars');
        $new['mc_status'] = __('Statut', 'matrixcars');
        $new['mc_featured'] = __('Vedette', 'matrixcars');
        $new['date'] = $columns['date'];
        return $new;
    }

    public static function column_content($column, $post_id) {
        switch ($column) {
            case 'thumbnail':
                echo get_the_post_thumbnail($post_id, [60, 40]);
                break;
            case 'mc_brand':
                $terms = get_the_terms($post_id, 'mc_brand');
                echo !is_wp_error($terms) && $terms ? esc_html($terms[0]->name) : '—';
                break;
            case 'mc_price':
                echo esc_html(mc_vehicle_price($post_id));
                break;
            case 'mc_status':
                $status = get_post_meta($post_id, '_mc_status', true) ?: 'available';
                echo '<span class="mc-status mc-status-' . esc_attr($status) . '">' . esc_html(mc_vehicle_status_label($status)) . '</span>';
                break;
            case 'mc_featured':
                $featured = get_post_meta($post_id, '_mc_featured', true);
                echo $featured === '1' ? '★' : '—';
                break;
        }
    }

    public static function sortable($columns) {
        $columns['mc_price'] = 'mc_price';
        return $columns;
    }
}