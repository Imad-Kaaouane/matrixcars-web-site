<?php
if (!defined('ABSPATH')) exit;

class MC_Meta_Boxes {
    public static function init() {
        add_action('add_meta_boxes', [__CLASS__, 'add_boxes']);
        add_action('save_post_mc_vehicle', [__CLASS__, 'save'], 10, 2);
        add_action('save_post_mc_submission', [__CLASS__, 'save_submission'], 10, 2);
    }

    public static function add_boxes() {
        add_meta_box(
            'mc_vehicle_details',
            __('Détails du véhicule', 'matrixcars'),
            [__CLASS__, 'render_vehicle'],
            'mc_vehicle',
            'normal',
            'high'
        );
        add_meta_box(
            'mc_submission_details',
            __('Détails de la soumission', 'matrixcars'),
            [__CLASS__, 'render_submission'],
            'mc_submission',
            'normal',
            'high'
        );
    }

    public static function render_vehicle($post) {
        wp_nonce_field('mc_vehicle_save', 'mc_vehicle_nonce');
        $fields = [
            '_mc_price' => ['label' => 'Prix (DH)', 'type' => 'number'],
            '_mc_year' => ['label' => 'Année', 'type' => 'number'],
            '_mc_mileage' => ['label' => 'Kilométrage (km)', 'type' => 'number'],
            '_mc_engine' => ['label' => 'Cylindrée', 'type' => 'text'],
            '_mc_power' => ['label' => 'Puissance (ch)', 'type' => 'text'],
            '_mc_doors' => ['label' => 'Nombre de portes', 'type' => 'number'],
            '_mc_color' => ['label' => 'Couleur', 'type' => 'text'],
            '_mc_version' => ['label' => 'Version / Finition', 'type' => 'text'],
            '_mc_status' => [
                'label' => 'Statut',
                'type' => 'select',
                'options' => [
                    'available' => 'Disponible',
                    'reserved' => 'Réservée',
                    'sold' => 'Vendue',
                ]
            ],
            '_mc_visibility' => [
                'label' => 'Visibilité publique',
                'type' => 'select',
                'options' => [
                    'show_with_label' => 'Afficher avec étiquette',
                    'hide_from_listings' => 'Masquer des listes',
                    'detail_only' => 'Page détail uniquement',
                ]
            ],
            '_mc_featured' => ['label' => 'Véhicule mis en avant', 'type' => 'checkbox'],
        ];

        echo '<div class="mc-meta-grid">';
        foreach ($fields as $key => $field) {
            $value = get_post_meta($post->ID, $key, true);
            echo '<div class="mc-meta-field">';
            echo '<label>' . esc_html($field['label']) . '</label>';
            if ($field['type'] === 'select') {
                echo '<select name="' . esc_attr($key) . '">';
                foreach ($field['options'] as $opt_val => $opt_label) {
                    echo '<option value="' . esc_attr($opt_val) . '" ' . selected($value, $opt_val, false) . '>' . esc_html($opt_label) . '</option>';
                }
                echo '</select>';
            } elseif ($field['type'] === 'checkbox') {
                echo '<input type="checkbox" name="' . esc_attr($key) . '" value="1" ' . checked($value, '1', false) . ' />';
            } else {
                echo '<input type="' . esc_attr($field['type']) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" />';
            }
            echo '</div>';
        }
        echo '</div>';
    }

    public static function save($post_id, $post) {
        if (!isset($_POST['mc_vehicle_nonce']) || !wp_verify_nonce($_POST['mc_vehicle_nonce'], 'mc_vehicle_save')) return;
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;

        $fields = ['_mc_price', '_mc_year', '_mc_mileage', '_mc_engine', '_mc_power', '_mc_doors', '_mc_color', '_mc_version', '_mc_status', '_mc_visibility'];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
        update_post_meta($post_id, '_mc_featured', isset($_POST['_mc_featured']) ? '1' : '0');
    }

    public static function render_submission($post) {
        $fields = [
            '_mc_seller_name', '_mc_seller_email', '_mc_seller_phone', '_mc_seller_contact_method',
            '_mc_sub_brand', '_mc_sub_model', '_mc_sub_version', '_mc_sub_year', '_mc_sub_mileage',
            '_mc_sub_price', '_mc_sub_transmission', '_mc_sub_fuel', '_mc_sub_body_type',
            '_mc_sub_city', '_mc_sub_color', '_mc_sub_description', '_mc_sub_status', '_mc_sub_images'
        ];
        $labels = [
            '_mc_seller_name' => 'Nom du vendeur',
            '_mc_seller_email' => 'Email',
            '_mc_seller_phone' => 'Téléphone',
            '_mc_seller_contact_method' => 'Méthode de contact préférée',
            '_mc_sub_brand' => 'Marque',
            '_mc_sub_model' => 'Modèle',
            '_mc_sub_version' => 'Version',
            '_mc_sub_year' => 'Année',
            '_mc_sub_mileage' => 'Kilométrage',
            '_mc_sub_price' => 'Prix (DH)',
            '_mc_sub_transmission' => 'Transmission',
            '_mc_sub_fuel' => 'Carburant',
            '_mc_sub_body_type' => 'Carrosserie',
            '_mc_sub_city' => 'Ville',
            '_mc_sub_color' => 'Couleur',
            '_mc_sub_description' => 'Description',
            '_mc_sub_status' => 'Statut',
            '_mc_sub_images' => 'Images (IDs séparés par virgule)',
        ];

        echo '<div class="mc-meta-grid">';
        foreach ($fields as $field) {
            $value = get_post_meta($post->ID, $field, true);
            $label = isset($labels[$field]) ? $labels[$field] : $field;
            echo '<div class="mc-meta-field">';
            echo '<label>' . esc_html($label) . '</label>';
            if ($field === '_mc_sub_description') {
                echo '<textarea name="' . esc_attr($field) . '" rows="4" style="width:100%">' . esc_textarea($value) . '</textarea>';
            } else {
                echo '<input type="text" name="' . esc_attr($field) . '" value="' . esc_attr($value) . '" style="width:100%" />';
            }
            echo '</div>';
        }
        echo '</div>';

        // Display images
        $images = get_post_meta($post->ID, '_mc_sub_images', true);
        if ($images) {
            $ids = array_filter(array_map('intval', explode(',', $images)));
            echo '<h4>Photos soumises</h4><div style="display:flex;gap:10px;flex-wrap:wrap;">';
            foreach ($ids as $id) {
                echo wp_get_attachment_image($id, 'thumbnail');
            }
            echo '</div>';
        }
    }

    public static function save_submission($post_id, $post) {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;

        $fields = [
            '_mc_seller_name', '_mc_seller_email', '_mc_seller_phone', '_mc_seller_contact_method',
            '_mc_sub_brand', '_mc_sub_model', '_mc_sub_version', '_mc_sub_year', '_mc_sub_mileage',
            '_mc_sub_price', '_mc_sub_transmission', '_mc_sub_fuel', '_mc_sub_body_type',
            '_mc_sub_city', '_mc_sub_color', '_mc_sub_description', '_mc_sub_status', '_mc_sub_images'
        ];
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }
}