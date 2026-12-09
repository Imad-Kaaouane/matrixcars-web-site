<?php
if (!defined('ABSPATH')) exit;

class MC_Activator {
    public static function activate() {
        // Create default settings
        if (!get_option('mc_settings')) {
            update_option('mc_settings', [
                'site_name' => 'MatrixCars',
                'default_lang' => 'fr',
            ]);
        }

        // Flush rewrite rules
        flush_rewrite_rules();
    }
}