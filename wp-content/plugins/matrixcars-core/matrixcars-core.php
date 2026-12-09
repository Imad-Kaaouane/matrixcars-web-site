<?php
/**
 * Plugin Name: MatrixCars Core
 * Description: Core business logic for MatrixCars automotive marketplace
 * Version: 1.0.0
 * Author: MatrixCars
 * Text Domain: matrixcars
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

// 1. Enregistrer le Custom Post Type "Véhicules"
function mc_register_vehicle_post_type() {
    $labels = array(
        'name'               => 'Véhicules',
        'singular_name'      => 'Véhicule',
        'menu_name'          => 'MatrixCars',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter un véhicule',
        'edit_item'          => 'Modifier le véhicule',
        'all_items'          => 'Tous les véhicules',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true, 
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'vehicle' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20, 
        'menu_icon'          => 'dashicons-car', 
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'mc_vehicle', $args );
}
add_action( 'init', 'mc_register_vehicle_post_type' );

// 2. Enregistrer les Taxonomies (Marques, Modèles, Villes...)
function mc_register_taxonomies() {
    $taxonomies = array(
        'mc_brand'        => 'Marques',
        'mc_model'        => 'Modèles',
        'mc_body_type'    => 'Carrosserie',
        'mc_fuel_type'    => 'Carburant',
        'mc_transmission' => 'Boîte de vitesses',
        'mc_city'         => 'Villes',
    );

    foreach ( $taxonomies as $tax => $label ) {
        register_taxonomy( $tax, 'mc_vehicle', array(
            'labels'            => array(
                'name'              => $label,
                'singular_name'     => $label,
                'menu_name'         => $label,
            ),
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => $tax ),
            'show_in_rest'      => true,
        ) );
    }
}
add_action( 'init', 'mc_register_taxonomies' );

// 3. Flush rewrite rules 3la 7ssab l'activation
function mc_activate_plugin() {
    mc_register_vehicle_post_type();
    mc_register_taxonomies();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'mc_activate_plugin' );
// ============================================
// MÉTABOX: Détails du véhicule
// ============================================
function mc_add_vehicle_meta_box() {
    add_meta_box(
        'mc_vehicle_details',
        'Détails du véhicule',
        'mc_render_vehicle_meta_box',
        'mc_vehicle',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'mc_add_vehicle_meta_box');

function mc_render_vehicle_meta_box($post) {
    wp_nonce_field('mc_vehicle_save', 'mc_vehicle_nonce');
    
    $fields = array(
        '_mc_price'      => array('label' => 'Prix (DH)', 'type' => 'number'),
        '_mc_year'       => array('label' => 'Année', 'type' => 'number'),
        '_mc_mileage'    => array('label' => 'Kilométrage (km)', 'type' => 'number'),
        '_mc_engine'     => array('label' => 'Cylindrée', 'type' => 'text'),
        '_mc_power'      => array('label' => 'Puissance (ch)', 'type' => 'text'),
        '_mc_doors'      => array('label' => 'Nombre de portes', 'type' => 'number'),
        '_mc_color'      => array('label' => 'Couleur', 'type' => 'text'),
        '_mc_version'    => array('label' => 'Version / Finition', 'type' => 'text'),
        '_mc_status'     => array(
            'label' => 'Statut',
            'type' => 'select',
            'options' => array(
                'available' => 'Disponible',
                'reserved'  => 'Réservée',
                'sold'      => 'Vendue',
            )
        ),
        '_mc_visibility' => array(
            'label' => 'Visibilité publique',
            'type' => 'select',
            'options' => array(
                'show_with_label'    => 'Afficher avec étiquette',
                'hide_from_listings' => 'Masquer des listes',
                'detail_only'        => 'Page détail uniquement',
            )
        ),
        '_mc_featured'   => array('label' => 'Véhicule mis en avant', 'type' => 'checkbox'),
    );
    
    echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">';
    foreach ($fields as $key => $field) {
        $value = get_post_meta($post->ID, $key, true);
        echo '<div style="padding:10px 0;">';
        echo '<label style="display:block;font-weight:600;margin-bottom:5px;">' . esc_html($field['label']) . '</label>';
        
        if ($field['type'] === 'select') {
            echo '<select name="' . esc_attr($key) . '" style="width:100%;padding:8px;">';
            foreach ($field['options'] as $opt_val => $opt_label) {
                $selected = ($value === $opt_val) ? 'selected' : '';
                echo '<option value="' . esc_attr($opt_val) . '" ' . $selected . '>' . esc_html($opt_label) . '</option>';
            }
            echo '</select>';
        } elseif ($field['type'] === 'checkbox') {
            echo '<input type="checkbox" name="' . esc_attr($key) . '" value="1" ' . checked($value, '1', false) . ' />';
        } else {
            echo '<input type="' . esc_attr($field['type']) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" style="width:100%;padding:8px;" />';
        }
        echo '</div>';
    }
    echo '</div>';
}

function mc_save_vehicle_meta($post_id) {
    if (!isset($_POST['mc_vehicle_nonce']) || !wp_verify_nonce($_POST['mc_vehicle_nonce'], 'mc_vehicle_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    
    $fields = array('_mc_price', '_mc_year', '_mc_mileage', '_mc_engine', '_mc_power', '_mc_doors', '_mc_color', '_mc_version', '_mc_status', '_mc_visibility');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
    update_post_meta($post_id, '_mc_featured', isset($_POST['_mc_featured']) ? '1' : '0');
}
add_action('save_post_mc_vehicle', 'mc_save_vehicle_meta');

// ============================================
// MÉTABOX: Galerie d'images
// ============================================
function mc_add_gallery_meta_box() {
    add_meta_box(
        'mc_vehicle_gallery',
        'Galerie d\'images',
        'mc_render_gallery_box',
        'mc_vehicle',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'mc_add_gallery_meta_box');

function mc_render_gallery_box($post) {
    wp_nonce_field('mc_gallery_save', 'mc_gallery_nonce');
    $gallery_ids = get_post_meta($post->ID, '_mc_gallery', true);
    ?>
    <div id="mc_gallery_container" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:15px;">
        <?php if ($gallery_ids) : 
            $ids = array_filter(array_map('intval', explode(',', $gallery_ids)));
            foreach ($ids as $id) : 
                $img = wp_get_attachment_image($id, 'thumbnail');
                if ($img) : ?>
                    <div class="mc-gallery-item" style="position:relative;display:inline-block;">
                        <?php echo $img; ?>
                        <input type="hidden" name="mc_gallery_ids[]" value="<?php echo esc_attr($id); ?>">
                        <button type="button" class="mc-remove-img" style="position:absolute;top:-5px;right:-5px;background:red;color:white;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;font-size:12px;">×</button>
                    </div>
                <?php endif;
            endforeach;
        endif; ?>
    </div>
    <button type="button" class="button" id="mc_add_gallery">+ Ajouter des images</button>
    <input type="hidden" name="mc_gallery" id="mc_gallery_field" value="<?php echo esc_attr($gallery_ids); ?>">
    
    <script>
    jQuery(document).ready(function($) {
        var frame;
        $('#mc_add_gallery').on('click', function(e) {
            e.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({
                title: 'Sélectionner des images',
                button: { text: 'Ajouter' },
                multiple: true
            });
            frame.on('select', function() {
                var attachments = frame.state().get('selection').toJSON();
                var currentIds = $('#mc_gallery_field').val() ? $('#mc_gallery_field').val().split(',') : [];
                attachments.forEach(function(att) {
                    if (currentIds.indexOf(att.id.toString()) === -1) {
                        currentIds.push(att.id);
                        var thumbUrl = att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url;
                        $('#mc_gallery_container').append(
                            '<div class="mc-gallery-item" style="position:relative;display:inline-block;">' +
                            '<img src="' + thumbUrl + '" style="width:100px;height:100px;object-fit:cover;">' +
                            '<input type="hidden" name="mc_gallery_ids[]" value="' + att.id + '">' +
                            '<button type="button" class="mc-remove-img" style="position:absolute;top:-5px;right:-5px;background:red;color:white;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;font-size:12px;">×</button>' +
                            '</div>'
                        );
                    }
                });
                $('#mc_gallery_field').val(currentIds.join(','));
            });
            frame.open();
        });
        
        $(document).on('click', '.mc-remove-img', function() {
            $(this).parent().remove();
            var ids = [];
            $('input[name="mc_gallery_ids[]"]').each(function() { ids.push($(this).val()); });
            $('#mc_gallery_field').val(ids.join(','));
        });
    });
    </script>
    <?php
}

function mc_save_gallery($post_id) {
    if (!isset($_POST['mc_gallery_nonce']) || !wp_verify_nonce($_POST['mc_gallery_nonce'], 'mc_gallery_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    
    if (isset($_POST['mc_gallery_ids']) && is_array($_POST['mc_gallery_ids'])) {
        $ids = array_map('intval', $_POST['mc_gallery_ids']);
        $ids = array_filter($ids);
        update_post_meta($post_id, '_mc_gallery', implode(',', $ids));
    } else {
        delete_post_meta($post_id, '_mc_gallery');
    }
}
add_action('save_post_mc_vehicle', 'mc_save_gallery');

// ============================================
// AJAX: Soumission véhicule (Sell Your Car)
// ============================================
function mc_ajax_submit_vehicle() {
    $errors = array();
    
    // Validation champs requis
    $required = array(
        'seller_name'      => 'Nom requis',
        'seller_phone'     => 'Téléphone requis',
        'sub_brand'        => 'Marque requise',
        'sub_model'        => 'Modèle requis',
        'sub_year'         => 'Année requise',
        'sub_price'        => 'Prix requis',
        'sub_city'         => 'Ville requise',
        'sub_mileage'      => 'Kilométrage requis',
        'sub_fuel'         => 'Carburant requis',
        'sub_transmission' => 'Transmission requise',
    );
    
    foreach ($required as $key => $msg) {
        if (empty($_POST[$key])) {
            $errors[$key] = $msg;
        }
    }
    
    if (!empty($_POST['seller_email']) && !is_email($_POST['seller_email'])) {
        $errors['seller_email'] = 'Email invalide';
    }
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors, 'message' => 'Veuillez remplir tous les champs requis'));
    }
    
    // ============================================
    // UPLOAD DES IMAGES
    // ============================================
    $image_ids = array();
    
    if (!empty($_FILES['sub_images'])) {
        // Charger les fonctions WordPress pour upload
        if (!function_exists('wp_handle_upload')) {
            require_once(ABSPATH . 'wp-admin/includes/file.php');
        }
        if (!function_exists('wp_generate_attachment_metadata')) {
            require_once(ABSPATH . 'wp-admin/includes/image.php');
        }
        
        $files = $_FILES['sub_images'];
        $max_files = 10;
        $max_size = 5 * 1024 * 1024; // 5MB
        $allowed_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/webp');
        
        // Normaliser la structure des fichiers
        $file_count = is_array($files['name']) ? count($files['name']) : 1;
        $file_count = min($file_count, $max_files);
        
        for ($i = 0; $i < $file_count; $i++) {
            $file = array(
                'name'     => is_array($files['name']) ? $files['name'][$i] : $files['name'],
                'type'     => is_array($files['type']) ? $files['type'][$i] : $files['type'],
                'tmp_name' => is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'],
                'error'    => is_array($files['error']) ? $files['error'][$i] : $files['error'],
                'size'     => is_array($files['size']) ? $files['size'][$i] : $files['size'],
            );
            
            // Vérifier erreurs upload
            if ($file['error'] !== UPLOAD_ERR_OK) continue;
            if ($file['size'] > $max_size) continue;
            if (!in_array($file['type'], $allowed_types)) continue;
            
            // Vérifier le vrai MIME type (sécurité)
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $real_mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            if (!in_array($real_mime, $allowed_types)) continue;
            
            // Upload via WordPress
            $upload = wp_handle_upload($file, array('test_form' => false));
            
            if (isset($upload['error'])) continue;
            
            // Créer l'attachment
            $attachment = array(
                'post_mime_type' => $upload['type'],
                'post_title'     => sanitize_file_name(pathinfo($upload['file'], PATHINFO_FILENAME)),
                'post_content'   => '',
                'post_status'    => 'inherit',
            );
            
            $attach_id = wp_insert_attachment($attachment, $upload['file']);
            
            if ($attach_id && !is_wp_error($attach_id)) {
                $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
                wp_update_attachment_metadata($attach_id, $attach_data);
                $image_ids[] = $attach_id;
            }
        }
    }
    
    // ============================================
    // CRÉER LA SOUMISSION
    // ============================================
    $data = array(
        '_mc_seller_name'           => sanitize_text_field($_POST['seller_name']),
        '_mc_seller_email'          => sanitize_email($_POST['seller_email']),
        '_mc_seller_phone'          => sanitize_text_field($_POST['seller_phone']),
        '_mc_seller_contact_method' => sanitize_text_field($_POST['seller_contact_method'] ?? ''),
        '_mc_sub_brand'             => sanitize_text_field($_POST['sub_brand']),
        '_mc_sub_model'             => sanitize_text_field($_POST['sub_model']),
        '_mc_sub_version'           => sanitize_text_field($_POST['sub_version'] ?? ''),
        '_mc_sub_year'              => intval($_POST['sub_year']),
        '_mc_sub_mileage'           => intval($_POST['sub_mileage'] ?? 0),
        '_mc_sub_price'             => intval($_POST['sub_price']),
        '_mc_sub_transmission'      => sanitize_text_field($_POST['sub_transmission'] ?? ''),
        '_mc_sub_fuel'              => sanitize_text_field($_POST['sub_fuel'] ?? ''),
        '_mc_sub_body_type'         => sanitize_text_field($_POST['sub_body_type'] ?? ''),
        '_mc_sub_city'              => sanitize_text_field($_POST['sub_city']),
        '_mc_sub_color'             => sanitize_text_field($_POST['sub_color'] ?? ''),
        '_mc_sub_description'       => sanitize_textarea_field($_POST['sub_description'] ?? ''),
        '_mc_sub_status'            => 'pending',
    );
    
    $title = $data['_mc_sub_brand'] . ' ' . $data['_mc_sub_model'] . ' - ' . $data['_mc_seller_name'];
    
    $post_id = wp_insert_post(array(
        'post_type'   => 'mc_submission',
        'post_title'  => wp_strip_all_tags($title),
        'post_status' => 'publish',
    ));
    
    if (is_wp_error($post_id)) {
        wp_send_json_error(array('message' => 'Erreur lors de la soumission'));
    }
    
    // Sauvegarder les métadonnées
    foreach ($data as $key => $value) {
        update_post_meta($post_id, $key, $value);
    }
    
    // Sauvegarder les IDs d'images
    if (!empty($image_ids)) {
        update_post_meta($post_id, '_mc_sub_images', implode(',', $image_ids));
    }
    
    // Email notification à l'admin
    $admin_email = mc_get_setting('contact_email', get_option('admin_email'));
    $subject = '[MatrixCars] Nouvelle soumission de véhicule';
    $message = "Une nouvelle soumission a été reçue.\n\n";
    $message .= "Vendeur: " . $data['_mc_seller_name'] . "\n";
    $message .= "Email: " . $data['_mc_seller_email'] . "\n";
    $message .= "Téléphone: " . $data['_mc_seller_phone'] . "\n\n";
    $message .= "Véhicule: " . $data['_mc_sub_brand'] . " " . $data['_mc_sub_model'] . "\n";
    $message .= "Année: " . $data['_mc_sub_year'] . "\n";
    $message .= "Prix: " . number_format($data['_mc_sub_price'], 0, ',', ' ') . " DH\n";
    $message .= "Ville: " . $data['_mc_sub_city'] . "\n";
    $message .= "Images: " . count($image_ids) . " photo(s)\n\n";
    $message .= "Voir la soumission:\n";
    $message .= admin_url('post.php?post=' . $post_id . '&action=edit');
    
    wp_mail($admin_email, $subject, $message);
    
    wp_send_json_success(array('message' => 'Soumission reçue avec succès. Notre équipe vous contactera bientôt.'));
}
add_action('wp_ajax_mc_submit_vehicle', 'mc_ajax_submit_vehicle');
add_action('wp_ajax_nopriv_mc_submit_vehicle', 'mc_ajax_submit_vehicle');

// ============================================
// SOUS-MENU: Réglages MatrixCars
// ============================================
function mc_admin_menu() {
    add_submenu_page(
        'edit.php?post_type=mc_vehicle',
        'Réglages MatrixCars',
        'Réglages',
        'manage_options',
        'mc-settings',
        'mc_settings_page'
    );
}
add_action('admin_menu', 'mc_admin_menu');

function mc_settings_page() {
    if (isset($_POST['mc_save_settings']) && wp_verify_nonce($_POST['mc_settings_nonce'], 'mc_settings_save')) {
        $settings = array(
            'site_name'      => sanitize_text_field($_POST['site_name']),
            'contact_email'  => sanitize_email($_POST['contact_email']),
            'contact_phone'  => sanitize_text_field($_POST['contact_phone']),
            'whatsapp'       => sanitize_text_field($_POST['whatsapp']),
            'address'        => sanitize_textarea_field($_POST['address']),
            'business_hours' => sanitize_text_field($_POST['business_hours']),
            'facebook'       => esc_url_raw($_POST['facebook']),
            'instagram'      => esc_url_raw($_POST['instagram']),
            'youtube'        => esc_url_raw($_POST['youtube']),
        );
        update_option('mc_settings', $settings);
        echo '<div class="notice notice-success"><p>✅ Réglages enregistrés!</p></div>';
    }
    
    $options = get_option('mc_settings', array());
    wp_nonce_field('mc_settings_save', 'mc_settings_nonce');
    ?>
    <div class="wrap">
        <h1>Réglages MatrixCars</h1>
        <form method="post">
            <?php wp_nonce_field('mc_settings_save', 'mc_settings_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th>Nom du site</th>
                    <td><input type="text" name="site_name" value="<?php echo esc_attr($options['site_name'] ?? 'MatrixCars'); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Email de contact</th>
                    <td><input type="email" name="contact_email" value="<?php echo esc_attr($options['contact_email'] ?? ''); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Téléphone</th>
                    <td><input type="text" name="contact_phone" value="<?php echo esc_attr($options['contact_phone'] ?? ''); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>WhatsApp</th>
                    <td><input type="text" name="whatsapp" value="<?php echo esc_attr($options['whatsapp'] ?? ''); ?>" class="regular-text" placeholder="212600000000"></td>
                </tr>
                <tr>
                    <th>Adresse</th>
                    <td><textarea name="address" rows="3" class="large-text"><?php echo esc_textarea($options['address'] ?? ''); ?></textarea></td>
                </tr>
                <tr>
                    <th>Heures d'ouverture</th>
                    <td><input type="text" name="business_hours" value="<?php echo esc_attr($options['business_hours'] ?? ''); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Facebook URL</th>
                    <td><input type="url" name="facebook" value="<?php echo esc_attr($options['facebook'] ?? ''); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Instagram URL</th>
                    <td><input type="url" name="instagram" value="<?php echo esc_attr($options['instagram'] ?? ''); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>YouTube URL</th>
                    <td><input type="url" name="youtube" value="<?php echo esc_attr($options['youtube'] ?? ''); ?>" class="regular-text"></td>
                </tr>
            </table>
            <p><input type="submit" name="mc_save_settings" class="button-primary" value="Enregistrer les réglages"></p>
        </form>
    </div>
    <?php
}

// ============================================
// COLONNES ADMIN
// ============================================
function mc_vehicle_columns($columns) {
    $new = array();
    $new['cb'] = $columns['cb'];
    $new['thumbnail'] = 'Image';
    $new['title'] = $columns['title'];
    $new['mc_brand'] = 'Marque';
    $new['mc_price'] = 'Prix';
    $new['mc_status'] = 'Statut';
    $new['mc_featured'] = 'Vedette';
    $new['date'] = $columns['date'];
    return $new;
}
add_filter('manage_mc_vehicle_posts_columns', 'mc_vehicle_columns');

function mc_vehicle_column_content($column, $post_id) {
    switch ($column) {
        case 'thumbnail':
            echo get_the_post_thumbnail($post_id, array(60, 40));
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
            $labels = array('available' => 'Disponible', 'reserved' => 'Réservée', 'sold' => 'Vendue');
            echo esc_html($labels[$status] ?? $status);
            break;
        case 'mc_featured':
            $featured = get_post_meta($post_id, '_mc_featured', true);
            echo $featured === '1' ? '★' : '—';
            break;
    }
}
add_action('manage_mc_vehicle_posts_custom_column', 'mc_vehicle_column_content', 10, 2);
// ============================================
// SUBMISSIONS: Sell Your Car data
// ============================================

function mc_register_submission_post_type_fixed() {
    $labels = array(
        'name'          => 'Soumissions',
        'singular_name' => 'Soumission',
        'menu_name'     => 'Soumissions',
        'all_items'     => 'Toutes les soumissions',
        'edit_item'     => 'Voir la soumission',
    );

    register_post_type('mc_submission', array(
        'labels'          => $labels,
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => 'edit.php?post_type=mc_vehicle',
        'supports'        => array('title'),
        'capability_type' => 'post',
        'map_meta_cap'    => true,
    ));
}
add_action('init', 'mc_register_submission_post_type_fixed');


// ============================================
// ADMIN META BOX: Show submitted data
// ============================================

function mc_add_submission_details_box() {
    add_meta_box(
        'mc_submission_details_box',
        'Détails de la soumission',
        'mc_render_submission_details_box',
        'mc_submission',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'mc_add_submission_details_box');

function mc_render_submission_details_box($post) {
    wp_nonce_field('mc_submission_status_save', 'mc_submission_status_nonce');

    $fields = array(
        '_mc_seller_name'           => 'Nom du vendeur',
        '_mc_seller_email'          => 'Email',
        '_mc_seller_phone'          => 'Téléphone',
        '_mc_seller_contact_method' => 'Méthode de contact préférée',
        '_mc_sub_brand'             => 'Marque',
        '_mc_sub_model'             => 'Modèle',
        '_mc_sub_version'           => 'Version',
        '_mc_sub_year'              => 'Année',
        '_mc_sub_mileage'           => 'Kilométrage',
        '_mc_sub_price'             => 'Prix (DH)',
        '_mc_sub_transmission'      => 'Transmission',
        '_mc_sub_fuel'              => 'Carburant',
        '_mc_sub_body_type'         => 'Carrosserie',
        '_mc_sub_city'              => 'Ville',
        '_mc_sub_color'             => 'Couleur',
        '_mc_sub_description'       => 'Description',
    );

    echo '<table class="widefat striped" style="margin-top:15px;">';
    echo '<tbody>';

    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);

        echo '<tr>';
        echo '<th style="width:220px;">' . esc_html($label) . '</th>';
        echo '<td>' . nl2br(esc_html($value)) . '</td>';
        echo '</tr>';
    }

    $status = get_post_meta($post->ID, '_mc_sub_status', true);
    if (!$status) $status = 'pending';

    echo '<tr>';
    echo '<th>Statut admin</th>';
    echo '<td>';
    echo '<select name="_mc_sub_status">';
    $statuses = array(
        'pending'   => 'Pending Review',
        'contacted' => 'Contacted',
        'accepted'  => 'Accepted',
        'rejected'  => 'Rejected',
        'converted' => 'Converted to Vehicle Listing',
    );

    foreach ($statuses as $key => $label) {
        echo '<option value="' . esc_attr($key) . '" ' . selected($status, $key, false) . '>' . esc_html($label) . '</option>';
    }

    echo '</select>';
    echo '</td>';
    echo '</tr>';

    echo '</tbody>';
    echo '</table>';

    $images = get_post_meta($post->ID, '_mc_sub_images', true);
    if ($images) {
        echo '<h3>Photos soumises</h3>';
        $ids = array_filter(array_map('intval', explode(',', $images)));
        echo '<div style="display:flex;gap:10px;flex-wrap:wrap;">';
        foreach ($ids as $id) {
            echo wp_get_attachment_image($id, 'thumbnail');
        }
        echo '</div>';
    }
}

function mc_save_submission_status_fixed($post_id) {
    if (!isset($_POST['mc_submission_status_nonce']) || !wp_verify_nonce($_POST['mc_submission_status_nonce'], 'mc_submission_status_save')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['_mc_sub_status'])) {
        update_post_meta($post_id, '_mc_sub_status', sanitize_text_field($_POST['_mc_sub_status']));
    }
}
add_action('save_post_mc_submission', 'mc_save_submission_status_fixed');


// ============================================
// ADMIN COLUMNS: Soumissions list
// ============================================

function mc_submission_columns_fixed($columns) {
    return array(
        'cb'       => $columns['cb'],
        'title'    => 'Soumission',
        'seller'   => 'Vendeur',
        'phone'    => 'Téléphone',
        'car'      => 'Véhicule',
        'city'     => 'Ville',
        'price'    => 'Prix',
        'status'   => 'Statut',
        'date'     => 'Date',
    );
}
add_filter('manage_mc_submission_posts_columns', 'mc_submission_columns_fixed');

function mc_submission_column_content_fixed($column, $post_id) {
    switch ($column) {
        case 'seller':
            echo esc_html(get_post_meta($post_id, '_mc_seller_name', true));
            break;

        case 'phone':
            echo esc_html(get_post_meta($post_id, '_mc_seller_phone', true));
            break;

        case 'car':
            echo esc_html(get_post_meta($post_id, '_mc_sub_brand', true) . ' ' . get_post_meta($post_id, '_mc_sub_model', true));
            break;

        case 'city':
            echo esc_html(get_post_meta($post_id, '_mc_sub_city', true));
            break;

        case 'price':
            $price = get_post_meta($post_id, '_mc_sub_price', true);
            echo $price ? esc_html(number_format($price, 0, ',', ' ') . ' DH') : '—';
            break;

        case 'status':
            $status = get_post_meta($post_id, '_mc_sub_status', true) ?: 'pending';
            $labels = array(
                'pending'   => 'Pending',
                'contacted' => 'Contacted',
                'accepted'  => 'Accepted',
                'rejected'  => 'Rejected',
                'converted' => 'Converted',
            );
            echo esc_html($labels[$status] ?? $status);
            break;
    }
}
add_action('manage_mc_submission_posts_custom_column', 'mc_submission_column_content_fixed', 10, 2);
// ============================================
// 1. POST TYPE: Recherche de voiture
// ============================================
function mc_register_search_request_post_type() {
    $labels = array(
        'name'          => 'Recherches Voiture',
        'singular_name' => 'Recherche Voiture',
        'menu_name'     => 'Recherches',
        'all_items'     => 'Toutes les recherches',
        'edit_item'     => 'Voir la recherche',
    );
    register_post_type('mc_search_request', array(
        'labels'          => $labels,
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => 'edit.php?post_type=mc_vehicle', // Ta7t MatrixCars
        'supports'        => array('title'),
        'capability_type' => 'post',
        'map_meta_cap'    => true,
    ));
}
add_action('init', 'mc_register_search_request_post_type');

// ============================================
// 2. AJAX: Traitement du formulaire de recherche
// ============================================
function mc_ajax_search_request() {
    $errors = array();
    
    // Validation
    if (empty($_POST['search_name'])) $errors['search_name'] = 'Nom requis';
    if (empty($_POST['search_phone'])) $errors['search_phone'] = 'Téléphone requis';
    
    if (!empty($errors)) {
        wp_send_json_error(array('errors' => $errors, 'message' => 'Veuillez remplir les champs obligatoires.'));
    }

    // Sanitization
    $data = array(
        'search_brand'        => sanitize_text_field($_POST['search_brand'] ?? ''),
        'search_model'        => sanitize_text_field($_POST['search_model'] ?? ''),
        'search_budget_min'   => intval($_POST['search_budget_min'] ?? 0),
        'search_budget_max'   => intval($_POST['search_budget_max'] ?? 0),
        'search_year_min'     => intval($_POST['search_year_min'] ?? 0),
        'search_year_max'     => intval($_POST['search_year_max'] ?? 0),
        'search_mileage_min'  => intval($_POST['search_mileage_min'] ?? 0),
        'search_mileage_max'  => intval($_POST['search_mileage_max'] ?? 0),
        'search_fuel'         => sanitize_text_field($_POST['search_fuel'] ?? ''),
        'search_transmission' => sanitize_text_field($_POST['search_transmission'] ?? ''),
        'search_city'         => sanitize_text_field($_POST['search_city'] ?? ''),
        'search_details'      => sanitize_textarea_field($_POST['search_details'] ?? ''),
        'search_name'         => sanitize_text_field($_POST['search_name']),
        'search_phone'        => sanitize_text_field($_POST['search_phone']),
        'search_email'        => sanitize_email($_POST['search_email'] ?? ''),
    );

    // Créer la demande
    $title = 'Recherche: ' . ($data['search_brand'] ?: 'Toutes marques') . ' - ' . $data['search_name'];
    $post_id = wp_insert_post(array(
        'post_type'   => 'mc_search_request',
        'post_title'  => wp_strip_all_tags($title),
        'post_status' => 'publish',
    ));

    if (is_wp_error($post_id)) {
        wp_send_json_error(array('message' => 'Erreur système.'));
    }

    // Sauvegarder les métadonnées
    foreach ($data as $key => $value) {
        update_post_meta($post_id, $key, $value);
    }

    // Email Notification à l'admin
    $admin_email = mc_get_setting('contact_email', get_option('admin_email'));
    $subject = '[MatrixCars] Nouvelle demande de recherche de véhicule';
    
    $body = "🆕 Une nouvelle demande de recherche a été soumise.\n\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= "👤 CLIENT:\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= "Nom: {$data['search_name']}\n";
    $body .= "Téléphone: {$data['search_phone']}\n";
    $body .= "Email: " . (!empty($data['search_email']) ? $data['search_email'] : 'Non fourni') . "\n\n";
    
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= "🚗 CRITÈRES RECHERCHÉS:\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= "Marque: " . ($data['search_brand'] ?: 'Indifférent') . "\n";
    $body .= "Modèle: " . ($data['search_model'] ?: 'Indifférent') . "\n";
    $body .= "Budget: " . ($data['search_budget_min'] ? number_format($data['search_budget_min'], 0, ',', ' ') : '0') . " - " . ($data['search_budget_max'] ? number_format($data['search_budget_max'], 0, ',', ' ') : 'Illimité') . " DH\n";
    $body .= "Année: " . ($data['search_year_min'] ?: '...') . " à " . ($data['search_year_max'] ?: '...') . "\n";
    $body .= "Kilométrage: " . ($data['search_mileage_min'] ?: '0') . " à " . ($data['search_mileage_max'] ?: 'Illimité') . " km\n";
    $body .= "Carburant: " . ($data['search_fuel'] ?: 'Indifférent') . "\n";
    $body .= "Boîte: " . ($data['search_transmission'] ?: 'Indifférent') . "\n";
    $body .= "Ville: " . ($data['search_city'] ?: 'Indifférent') . "\n\n";
    
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= "📝 PRÉCISIONS:\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= $data['search_details'] . "\n\n";
    
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= "📊 STATUT INITIAL: 🕐 En attente\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    $body .= "👉 Voir la demande: " . admin_url('post.php?post=' . $post_id . '&action=edit');

    wp_mail($admin_email, $subject, $body);

    $success_msg = (isset($_COOKIE['mc_lang']) && $_COOKIE['mc_lang'] === 'ar')
        ? 'تم إرسال طلب البحث بنجاح. سيتواصل معك فريقنا قريباً.'
        : 'Votre demande de recherche a bien été enregistrée. Notre équipe vous contactera rapidement.';
    wp_send_json_success(array('message' => $success_msg));
}
add_action('wp_ajax_mc_search_request', 'mc_ajax_search_request');
add_action('wp_ajax_nopriv_mc_search_request', 'mc_ajax_search_request');

// ============================================
// 3. ADMIN: Afficher les détails de la recherche
// ============================================
function mc_add_search_request_meta_box() {
    add_meta_box('mc_search_details', 'Détails de la recherche', 'mc_render_search_details_box', 'mc_search_request', 'normal', 'high');
}
add_action('add_meta_boxes', 'mc_add_search_request_meta_box');

function mc_render_search_details_box($post) {
    $fields = array(
        'search_name' => 'Nom du client', 'search_phone' => 'Téléphone', 'search_email' => 'Email',
        'search_brand' => 'Marque souhaitée', 'search_model' => 'Modèle souhaité',
        'search_budget_min' => 'Budget Min (DH)', 'search_budget_max' => 'Budget Max (DH)',
        'search_year_min' => 'Année Min', 'search_year_max' => 'Année Max',
        'search_mileage_min' => 'Km Min', 'search_mileage_max' => 'Km Max',
        'search_fuel' => 'Carburant', 'search_transmission' => 'Boîte', 'search_city' => 'Ville',
        'search_details' => 'Précisions / Options',
    );
    echo '<table class="widefat striped" style="margin-top:15px;"><tbody>';
    foreach ($fields as $key => $label) {
        $val = get_post_meta($post->ID, $key, true);
        $display_val = empty($val) || $val === '0' ? '<em>Indifférent / Non spécifié</em>' : nl2br(esc_html($val));
        echo "<tr><th style='width:200px;'>$label</th><td>$display_val</td></tr>";
    }
    echo '</tbody></table>';
}
// ============================================
// STATUS: Suivi des recherches de voiture
// ============================================

// 1. Remplacer l'ancien métabox b jdid (fiha Status + Notes)
remove_action('add_meta_boxes', 'mc_add_search_request_meta_box');

function mc_update_search_details_box_new() {
    add_meta_box(
        'mc_search_details_new',
        'Détails de la recherche',
        'mc_render_search_details_box_new',
        'mc_search_request',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'mc_update_search_details_box_new', 20);

function mc_render_search_details_box_new($post) {
    wp_nonce_field('mc_search_status_save', 'mc_search_status_nonce');
    
    $fields = array(
        'search_name' => 'Nom du client',
        'search_phone' => 'Téléphone',
        'search_email' => 'Email',
        'search_brand' => 'Marque souhaitée',
        'search_model' => 'Modèle souhaité',
        'search_budget_min' => 'Budget Min (DH)',
        'search_budget_max' => 'Budget Max (DH)',
        'search_year_min' => 'Année Min',
        'search_year_max' => 'Année Max',
        'search_mileage_min' => 'Km Min',
        'search_mileage_max' => 'Km Max',
        'search_fuel' => 'Carburant',
        'search_transmission' => 'Boîte',
        'search_city' => 'Ville',
        'search_details' => 'Précisions / Options',
    );
    
    echo '<table class="widefat striped" style="margin-top:15px;"><tbody>';
    
    foreach ($fields as $key => $label) {
        $val = get_post_meta($post->ID, $key, true);
        $display_val = empty($val) || $val === '0' ? '<em>Indifférent / Non spécifié</em>' : nl2br(esc_html($val));
        echo '<tr><th style="width:200px;">' . esc_html($label) . '</th><td>' . $display_val . '</td></tr>';
    }
    
    // Champ Status
    $status = get_post_meta($post->ID, '_mc_search_status', true);
    if (!$status) $status = 'pending';
    
    echo '<tr>';
    echo '<th>Statut de la recherche</th>';
    echo '<td>';
    echo '<select name="_mc_search_status" style="width:100%;padding:8px;font-size:14px;">';
    
    $statuses = array(
        'pending'     => '🕐 En attente',
        'in_progress' => '🔍 En cours de recherche',
        'found'       => '🚗 Véhicule trouvé',
        'contacted'   => '📞 Client contacté',
        'completed'   => '✅ Recherche terminée (Véhicule vendu)',
        'cancelled'   => '❌ Annulée',
    );
    
    foreach ($statuses as $key => $label) {
        $selected = ($status === $key) ? 'selected' : '';
        echo '<option value="' . esc_attr($key) . '" ' . $selected . '>' . esc_html($label) . '</option>';
    }
    
    echo '</select>';
    echo '</td>';
    echo '</tr>';
    
    // Notes admin
    $notes = get_post_meta($post->ID, '_mc_search_notes', true);
    echo '<tr>';
    echo '<th>Notes internes</th>';
    echo '<td>';
    echo '<textarea name="_mc_search_notes" rows="4" style="width:100%;" placeholder="Ajoutez des notes pour le suivi (ex: client préfère couleur blanche, budget négociable...)">' . esc_textarea($notes) . '</textarea>';
    echo '</td>';
    echo '</tr>';
    
    echo '</tbody></table>';
}

// 2. Sauvegarder le status + notes
function mc_save_search_status_new($post_id) {
    if (!isset($_POST['mc_search_status_nonce']) || !wp_verify_nonce($_POST['mc_search_status_nonce'], 'mc_search_status_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['_mc_search_status'])) {
        update_post_meta($post_id, '_mc_search_status', sanitize_text_field($_POST['_mc_search_status']));
    }
    if (isset($_POST['_mc_search_notes'])) {
        update_post_meta($post_id, '_mc_search_notes', sanitize_textarea_field($_POST['_mc_search_notes']));
    }
}
add_action('save_post_mc_search_request', 'mc_save_search_status_new');

// 3. Ajouter colonnes dans la liste
function mc_search_request_columns_new($columns) {
    return array(
        'cb'       => $columns['cb'],
        'title'    => 'Recherche',
        'client'   => 'Client',
        'phone'    => 'Téléphone',
        'car'      => 'Voiture recherchée',
        'budget'   => 'Budget',
        'status'   => 'Statut',
        'date'     => 'Date',
    );
}
add_filter('manage_mc_search_request_posts_columns', 'mc_search_request_columns_new');

function mc_search_request_column_content_new($column, $post_id) {
    switch ($column) {
        case 'client':
            echo esc_html(get_post_meta($post_id, 'search_name', true));
            break;
        case 'phone':
            $phone = get_post_meta($post_id, 'search_phone', true);
            if ($phone) {
                echo '<a href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a>';
            } else {
                echo '—';
            }
            break;
        case 'car':
            $brand = get_post_meta($post_id, 'search_brand', true);
            $model = get_post_meta($post_id, 'search_model', true);
            $car = trim($brand . ' ' . $model);
            echo esc_html($car ?: 'Indifférent');
            break;
        case 'budget':
            $min = get_post_meta($post_id, 'search_budget_min', true);
            $max = get_post_meta($post_id, 'search_budget_max', true);
            if ($min && $max) {
                echo esc_html(number_format($min, 0, ',', ' ') . ' - ' . number_format($max, 0, ',', ' ') . ' DH');
            } elseif ($min) {
                echo esc_html('À partir de ' . number_format($min, 0, ',', ' ') . ' DH');
            } elseif ($max) {
                echo esc_html('Jusqu\'à ' . number_format($max, 0, ',', ' ') . ' DH');
            } else {
                echo '—';
            }
            break;
        case 'status':
            $status = get_post_meta($post_id, '_mc_search_status', true);
            if (!$status) $status = 'pending';
            
            $labels = array(
                'pending'     => '🕐 En attente',
                'in_progress' => '🔍 En cours',
                'found'       => '🚗 Trouvé',
                'contacted'   => '📞 Contacté',
                'completed'   => '✅ Terminé',
                'cancelled'   => '❌ Annulé',
            );
            
            $colors = array(
                'pending'     => '#9ca3af',
                'in_progress' => '#3b82f6',
                'found'       => '#f59e0b',
                'contacted'   => '#8b5cf6',
                'completed'   => '#10b981',
                'cancelled'   => '#ef4444',
            );
            
            $label = isset($labels[$status]) ? $labels[$status] : $status;
            $color = isset($colors[$status]) ? $colors[$status] : '#9ca3af';
            
            echo '<span style="background:' . esc_attr($color) . ';color:white;padding:4px 10px;border-radius:4px;font-size:12px;font-weight:600;">' . esc_html($label) . '</span>';
            break;
    }
}
add_action('manage_mc_search_request_posts_custom_column', 'mc_search_request_column_content_new', 10, 2);

// 4. Filtre par Status en haut de la liste
function mc_search_request_status_filter_new() {
    global $typenow;
    if ($typenow !== 'mc_search_request') {
        return;
    }
    
    $current_status = isset($_GET['search_status']) ? $_GET['search_status'] : '';
    
    $statuses = array(
        ''            => 'Tous les statuts',
        'pending'     => '🕐 En attente',
        'in_progress' => '🔍 En cours',
        'found'       => '🚗 Trouvé',
        'contacted'   => '📞 Contacté',
        'completed'   => '✅ Terminé',
        'cancelled'   => '❌ Annulé',
    );
    
    echo '<select name="search_status" style="margin-right:10px;">';
    foreach ($statuses as $value => $label) {
        $selected = ($current_status === $value) ? 'selected' : '';
        echo '<option value="' . esc_attr($value) . '" ' . $selected . '>' . esc_html($label) . '</option>';
    }
    echo '</select>';
}
add_action('restrict_manage_posts', 'mc_search_request_status_filter_new');

// 5. Appliquer le filtre
function mc_search_request_filter_query_new($query) {
    global $pagenow;
    if (!is_admin() || $pagenow !== 'edit.php') {
        return;
    }
    if ($query->get('post_type') !== 'mc_search_request') {
        return;
    }
    
    if (!empty($_GET['search_status'])) {
        $meta_query = $query->get('meta_query');
        if (!$meta_query) {
            $meta_query = array();
        }
        $meta_query[] = array(
            'key'   => '_mc_search_status',
            'value' => sanitize_text_field($_GET['search_status']),
        );
        $query->set('meta_query', $meta_query);
    }
}
add_action('pre_get_posts', 'mc_search_request_filter_query_new');