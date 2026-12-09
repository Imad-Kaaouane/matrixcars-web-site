<?php
if (!defined('ABSPATH')) exit;

class MC_Taxonomies {
    public static function init() {
        add_action('init', [__CLASS__, 'register']);
    }

    public static function register() {
        $taxonomies = [
            'mc_brand' => [
                'label' => __('Marques', 'matrixcars'),
                'singular' => __('Marque', 'matrixcars'),
                'hierarchical' => true,
                'rewrite' => ['slug' => 'brand'],
            ],
            'mc_model' => [
                'label' => __('Modèles', 'matrixcars'),
                'singular' => __('Modèle', 'matrixcars'),
                'hierarchical' => true,
                'rewrite' => ['slug' => 'model'],
            ],
            'mc_body_type' => [
                'label' => __('Carrosserie', 'matrixcars'),
                'singular' => __('Type', 'matrixcars'),
                'hierarchical' => false,
                'rewrite' => ['slug' => 'body-type'],
            ],
            'mc_fuel_type' => [
                'label' => __('Carburant', 'matrixcars'),
                'singular' => __('Carburant', 'matrixcars'),
                'hierarchical' => false,
                'rewrite' => ['slug' => 'fuel'],
            ],
            'mc_transmission' => [
                'label' => __('Transmission', 'matrixcars'),
                'singular' => __('Transmission', 'matrixcars'),
                'hierarchical' => false,
                'rewrite' => ['slug' => 'transmission'],
            ],
            'mc_city' => [
                'label' => __('Villes', 'matrixcars'),
                'singular' => __('Ville', 'matrixcars'),
                'hierarchical' => false,
                'rewrite' => ['slug' => 'city'],
            ],
        ];

        foreach ($taxonomies as $slug => $args) {
            register_taxonomy($slug, 'mc_vehicle', [
                'labels' => [
                    'name' => $args['label'],
                    'singular_name' => $args['singular'],
                    'add_new_item' => sprintf(__('Ajouter %s', 'matrixcars'), $args['singular']),
                    'new_item_name' => sprintf(__('Nouveau %s', 'matrixcars'), $args['singular']),
                ],
                'hierarchical' => $args['hierarchical'],
                'show_ui' => true,
                'show_in_rest' => true,
                'rewrite' => $args['rewrite'],
            ]);
        }
    }
}