<?php
if (!defined('ABSPATH')) {
    exit;
}

function storefront_child_enqueue_styles() {
    wp_enqueue_style('storefront-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('storefront-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('storefront-style'),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'storefront_child_enqueue_styles');

function storefront_child_enqueue_woocommerce_styles() {
    if (!class_exists('WooCommerce')) {
        return;
    }
    wp_enqueue_style(
        'storefront-child-woocommerce',
        get_stylesheet_directory_uri() . '/woocommerce/custom-woocommerce.css',
        array('storefront-style', 'storefront-woocommerce-style'),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'storefront_child_enqueue_woocommerce_styles');

require_once get_stylesheet_directory() . '/create-dummy-products.php';