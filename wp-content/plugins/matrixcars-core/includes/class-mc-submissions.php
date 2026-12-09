<?php
if (!defined('ABSPATH')) exit;

class MC_Submissions {
    public static function init() {
        add_action('wp_ajax_mc_submit_vehicle', [__CLASS__, 'handle_submission']);
        add_action('wp_ajax_nopriv_mc_submit_vehicle', [__CLASS__, 'handle_submission']);
    }

    public static function handle_submission() {
        check_ajax_referer('mc_submit_nonce', 'nonce');

        $errors = [];
        $data = [];

        // Validate seller info
        $required = [
            'seller_name' => 'Nom requis',
            'seller_email' => 'Email requis',
            'seller_phone' => 'Téléphone requis',
            'sub_brand' => 'Marque requise',
            'sub_model' => 'Modèle requis',
            'sub_year' => 'Année requise',
            'sub_price' => 'Prix requis',
            'sub_city' => 'Ville requise',
        ];

        foreach ($required as $key => $msg) {
            if (empty($_POST[$key])) {
                $errors[$key] = $msg;
            }
        }

        if (!empty($_POST['seller_email']) && !is_email($_POST['seller_email'])) {
            $errors['seller_email'] = 'Email invalide';
        }

        if (!empty($errors)) {
            wp_send_json_error(['errors' => $errors]);
        }

        // Sanitize data
        $data = [
            '_mc_seller_name' => sanitize_text_field($_POST['seller_name']),
            '_mc_seller_email' => sanitize_email($_POST['seller_email']),
            '_mc_seller_phone' => sanitize_text_field($_POST['seller_phone']),
            '_mc_seller_contact_method' => sanitize_text_field($_POST['seller_contact_method'] ?? ''),
            '_mc_sub_brand' => sanitize_text_field($_POST['sub_brand']),
            '_mc_sub_model' => sanitize_text_field($_POST['sub_model']),
            '_mc_sub_version' => sanitize_text_field($_POST['sub_version'] ?? ''),
            '_mc_sub_year' => intval($_POST['sub_year']),
            '_mc_sub_mileage' => intval($_POST['sub_mileage'] ?? 0),
            '_mc_sub_price' => intval($_POST['sub_price']),
            '_mc_sub_transmission' => sanitize_text_field($_POST['sub_transmission'] ?? ''),
            '_mc_sub_fuel' => sanitize_text_field($_POST['sub_fuel'] ?? ''),
            '_mc_sub_body_type' => sanitize_text_field($_POST['sub_body_type'] ?? ''),
            '_mc_sub_city' => sanitize_text_field($_POST['sub_city']),
            '_mc_sub_color' => sanitize_text_field($_POST['sub_color'] ?? ''),
            '_mc_sub_description' => sanitize_textarea_field($_POST['sub_description'] ?? ''),
            '_mc_sub_status' => 'pending',
        ];

        // Handle image uploads
        $image_ids = [];
        if (!empty($_FILES['sub_images'])) {
            if (!function_exists('wp_handle_upload')) {
                require_once(ABSPATH . 'wp-admin/includes/file.php');
            }
            if (!function_exists('wp_generate_attachment_metadata')) {
                require_once(ABSPATH . 'wp-admin/includes/image.php');
            }

            $files = $_FILES['sub_images'];
            $max_files = 10;
            $max_size = 5 * 1024 * 1024; // 5MB
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

            $count = is_array($files['name']) ? count($files['name']) : 1;
            $count = min($count, $max_files);

            for ($i = 0; $i < $count; $i++) {
                $file = [
                    'name' => is_array($files['name']) ? $files['name'][$i] : $files['name'],
                    'type' => is_array($files['type']) ? $files['type'][$i] : $files['type'],
                    'tmp_name' => is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'],
                    'error' => is_array($files['error']) ? $files['error'][$i] : $files['error'],
                    'size' => is_array($files['size']) ? $files['size'][$i] : $files['size'],
                ];

                if ($file['error'] !== UPLOAD_ERR_OK) continue;
                if ($file['size'] > $max_size) continue;
                if (!in_array($file['type'], $allowed)) continue;

                // Verify real MIME
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $real_mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if (!in_array($real_mime, $allowed)) continue;

                $upload = wp_handle_upload($file, ['test_form' => false]);
                if (isset($upload['error'])) continue;

                $attachment = [
                    'post_mime_type' => $upload['type'],
                    'post_title' => sanitize_file_name(pathinfo($upload['file'], PATHINFO_FILENAME)),
                    'post_content' => '',
                    'post_status' => 'inherit',
                ];
                $attach_id = wp_insert_attachment($attachment, $upload['file']);
                if ($attach_id) {
                    $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
                    wp_update_attachment_metadata($attach_id, $attach_data);
                    $image_ids[] = $attach_id;
                }
            }
        }

        // Create submission post
        $title = $data['_mc_sub_brand'] . ' ' . $data['_mc_sub_model'] . ' - ' . $data['_mc_seller_name'];
        $post_id = wp_insert_post([
            'post_type' => 'mc_submission',
            'post_title' => wp_strip_all_tags($title),
            'post_status' => 'publish',
            'post_author' => 0,
        ]);

        if (is_wp_error($post_id)) {
            wp_send_json_error(['message' => 'Erreur lors de la soumission']);
        }

        foreach ($data as $key => $value) {
            update_post_meta($post_id, $key, $value);
        }
        if (!empty($image_ids)) {
            update_post_meta($post_id, '_mc_sub_images', implode(',', $image_ids));
        }

        // Send email notification
        $admin_email = get_option('admin_email');
        $subject = 'Nouvelle soumission de véhicule - MatrixCars';
        $message = "Une nouvelle soumission a été reçue.\n\n";
        $message .= "Vendeur: " . $data['_mc_seller_name'] . "\n";
        $message .= "Email: " . $data['_mc_seller_email'] . "\n";
        $message .= "Téléphone: " . $data['_mc_seller_phone'] . "\n";
        $message .= "Véhicule: " . $data['_mc_sub_brand'] . " " . $data['_mc_sub_model'] . "\n";
        $message .= "Année: " . $data['_mc_sub_year'] . "\n";
        $message .= "Prix: " . $data['_mc_sub_price'] . " DH\n\n";
        $message .= admin_url('post.php?post=' . $post_id . '&action=edit');

        wp_mail($admin_email, $subject, $message);

        wp_send_json_success(['message' => 'Soumission reçue avec succès']);
    }
}