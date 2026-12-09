<?php
if (!defined('ABSPATH')) exit;

class MC_Settings {
    public static function init() {
        add_action('admin_menu', [__CLASS__, 'add_menu']);
        add_action('admin_init', [__CLASS__, 'register_settings']);
    }

    public static function add_menu() {
        add_submenu_page(
            'edit.php?post_type=mc_vehicle',
            __('Réglages', 'matrixcars'),
            __('Réglages', 'matrixcars'),
            'manage_options',
            'mc-settings',
            [__CLASS__, 'render_page']
        );
    }

    public static function register_settings() {
        register_setting('mc_settings_group', 'mc_settings', [__CLASS__, 'sanitize']);
    }

    public static function sanitize($input) {
        $clean = [];
        $fields = ['site_name', 'logo_url', 'contact_email', 'contact_phone', 'whatsapp', 'address', 'business_hours', 'default_lang', 'facebook', 'instagram', 'youtube'];
        foreach ($fields as $f) {
            $clean[$f] = isset($input[$f]) ? sanitize_text_field($input[$f]) : '';
        }
        return $clean;
    }

    public static function render_page() {
        $options = get_option('mc_settings', []);
        ?>
        <div class="wrap">
            <h1><?php _e('Réglages MatrixCars', 'matrixcars'); ?></h1>
            <form method="post" action="options.php">
                <?php settings_fields('mc_settings_group'); ?>
                <table class="form-table">
                    <tr>
                        <th>Nom du site</th>
                        <td><input type="text" name="mc_settings[site_name]" value="<?php echo esc_attr($options['site_name'] ?? 'MatrixCars'); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>URL du logo</th>
                        <td><input type="text" name="mc_settings[logo_url]" value="<?php echo esc_attr($options['logo_url'] ?? ''); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>Email de contact</th>
                        <td><input type="email" name="mc_settings[contact_email]" value="<?php echo esc_attr($options['contact_email'] ?? ''); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>Téléphone</th>
                        <td><input type="text" name="mc_settings[contact_phone]" value="<?php echo esc_attr($options['contact_phone'] ?? ''); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>WhatsApp</th>
                        <td><input type="text" name="mc_settings[whatsapp]" value="<?php echo esc_attr($options['whatsapp'] ?? ''); ?>" class="regular-text" placeholder="212600000000" /></td>
                    </tr>
                    <tr>
                        <th>Adresse</th>
                        <td><textarea name="mc_settings[address]" rows="3" class="large-text"><?php echo esc_textarea($options['address'] ?? ''); ?></textarea></td>
                    </tr>
                    <tr>
                        <th>Heures d'ouverture</th>
                        <td><input type="text" name="mc_settings[business_hours]" value="<?php echo esc_attr($options['business_hours'] ?? ''); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>Langue par défaut</th>
                        <td>
                            <select name="mc_settings[default_lang]">
                                <option value="fr" <?php selected($options['default_lang'] ?? 'fr', 'fr'); ?>>Français</option>
                                <option value="ar" <?php selected($options['default_lang'] ?? 'fr', 'ar'); ?>>العربية</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>Facebook</th>
                        <td><input type="url" name="mc_settings[facebook]" value="<?php echo esc_attr($options['facebook'] ?? ''); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>Instagram</th>
                        <td><input type="url" name="mc_settings[instagram]" value="<?php echo esc_attr($options['instagram'] ?? ''); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>YouTube</th>
                        <td><input type="url" name="mc_settings[youtube]" value="<?php echo esc_attr($options['youtube'] ?? ''); ?>" class="regular-text" /></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}