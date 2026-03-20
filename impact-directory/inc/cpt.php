<?php
if (!defined('ABSPATH')) exit;

/* CPT */
function bdp_register_post_type() {
    register_post_type('business', array(
        'label' => 'Impact Directory',
        'public' => true,
        'supports' => array('title','editor','thumbnail','excerpt'),
        'menu_icon' => 'dashicons-store',
        'has_archive' => true
    ));
}
add_action('init', 'bdp_register_post_type');

/* Taxonomy */
function bdp_register_taxonomy() {
    register_taxonomy('business_category', 'business', array(
        'label' => 'Categories',
        'hierarchical' => true,
        'public' => true
    ));
}
add_action('init', 'bdp_register_taxonomy');
