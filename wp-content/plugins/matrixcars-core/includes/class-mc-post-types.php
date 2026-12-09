<?php
if (!defined('ABSPATH')) exit;

class MC_Post_Types {
    public static function init() {
        add_action('init', [__CLASS__, 'register_vehicle']);
        add_action('init', [__CLASS__, 'register_submission']);
    }

    public static function register_vehicle() {
        $labels = [
            'name' => __('Véhicules', 'matrixcars'),
            'singular_name' => __('Véhicule', 'matrixcars'),
            'add_new' => __('Ajouter', 'matrixcars'),
            'add_new_item' => __('Ajouter un véhicule', 'matrixcars'),
            'edit_item' => __('Modifier', 'matrixcars'),
            'all_items' => __('Tous les véhicules', 'matrixcars'),
            'menu_name' => __('MatrixCars', 'matrixcars'),
        ];

        register_post_type('mc_vehicle', [
            'labels' => $labels,
            'public' => true,
            'has_archive' => true,
            'rewrite' => ['slug' => 'vehicle', 'with_front' => false],
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
            'menu_icon' => 'dashicons-car',
            'show_in_rest' => true,
            'capability_type' => 'post',
            'map_meta_cap' => true,
        ]);
    }

    public static function register_submission() {
        $labels = [
            'name' => __('Soumissions', 'matrixcars'),
            'singular_name' => __('Soumission', 'matrixcars'),
            'menu_name' => __('Soumissions', 'matrixcars'),
        ];

        register_post_type('mc_submission', [
            'labels' => $labels,
            'public' => false,
            'show_ui' => true,
            'show_in_menu' => 'edit.php?post_type=mc_vehicle',
            'supports' => ['title'],
            'capability_type' => 'post',
            'map_meta_cap' => true,
        ]);
    }
}