<?php
if (!defined('ABSPATH')) exit;

class MC_Ajax {
    public static function init() {
        add_action('wp_ajax_mc_contact_form', [__CLASS__, 'handle_contact']);
        add_action('wp_ajax_nopriv_mc_contact_form', [__CLASS__, 'handle_contact']);
        add_action('wp_ajax_mc_get_models', [__CLASS__, 'get_models']);
        add_action('wp_ajax_nopriv_mc_get_models', [__CLASS__, 'get_models']);
        add_action('wp_ajax_mc_set_lang', [__CLASS__, 'set_lang']);
        add_action('wp_ajax_nopriv_mc_set_lang', [__CLASS__, 'set_lang']);
    }

    public static function handle_contact() {
        check_ajax_referer('mc_contact_nonce', 'nonce');

        $name = sanitize_text_field($_POST['name'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        $phone = sanitize_text_field($_POST['phone'] ?? '');
        $subject = sanitize_text_field($_POST['subject'] ?? '');
        $message = sanitize_textarea_field($_POST['message'] ?? '');

        if (empty($name) || empty($email) || empty($message)) {
            wp_send_json_error(['message' => 'Champs requis manquants']);
        }
        if (!is_email($email)) {
            wp_send_json_error(['message' => 'Email invalide']);
        }

        $to = mc_get_setting('contact_email', get_option('admin_email'));
        $subj = '[MatrixCars] ' . ($subject ?: 'Contact');
        $body = "Nom: $name\nEmail: $email\nTéléphone: $phone\n\nMessage:\n$message";
        $headers = ['Reply-To: ' . $name . ' <' . $email . '>'];

        if (wp_mail($to, $subj, $body, $headers)) {
            wp_send_json_success(['message' => 'Message envoyé']);
        } else {
            wp_send_json_error(['message' => "Erreur d'envoi"]);
        }
    }

    public static function get_models() {
        $brand_id = intval($_POST['brand_id'] ?? 0);
        if (!$brand_id) {
            wp_send_json_success([]);
        }

        $terms = get_terms([
            'taxonomy' => 'mc_model',
            'hide_empty' => true,
            'meta_query' => [
                [
                    'key' => '_mc_brand_id',
                    'value' => $brand_id,
                    'compare' => '=',
                ]
            ]
        ]);

        // Fallback: get models used with this brand
        if (empty($terms) || is_wp_error($terms)) {
            $posts = get_posts([
                'post_type' => 'mc_vehicle',
                'posts_per_page' => -1,
                'tax_query' => [
                    ['taxonomy' => 'mc_brand', 'terms' => $brand_id],
                ],
                'fields' => 'ids',
            ]);
            $model_ids = [];
            foreach ($posts as $pid) {
                $mt = wp_get_post_terms($pid, 'mc_model', ['fields' => 'ids']);
                $model_ids = array_merge($model_ids, $mt);
            }
            $model_ids = array_unique($model_ids);
            $terms = !empty($model_ids) ? get_terms(['taxonomy' => 'mc_model', 'include' => $model_ids]) : [];
        }

        $result = [];
        if (!is_wp_error($terms)) {
            foreach ($terms as $t) {
                $result[] = ['id' => $t->term_id, 'name' => $t->name];
            }
        }
        wp_send_json_success($result);
    }

    public static function set_lang() {
        $lang = sanitize_text_field($_POST['lang'] ?? 'fr');
        if (!in_array($lang, ['fr', 'ar'])) $lang = 'fr';
        setcookie('mc_lang', $lang, time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN);
        wp_send_json_success();
    }
}