<?php
/*
Plugin Name: Impact Directory
Description: Searchable impact directory with AJAX filter, logo, pagination, and Elementor support.
Version: 1.6.1
Author: Custom
Update URI: false
*/

if (!defined('ABSPATH')) exit;

// Define Constants
define('IMPACT_DIR_PATH', plugin_dir_path(__FILE__));
define('IMPACT_DIR_URL', plugin_dir_url(__FILE__));

// Include Modular Logic
require_once IMPACT_DIR_PATH . 'inc/cpt.php';
require_once IMPACT_DIR_PATH . 'inc/meta.php';
require_once IMPACT_DIR_PATH . 'inc/ajax.php';
require_once IMPACT_DIR_PATH . 'inc/shortcodes.php';

/* Assets */
function bdp_scripts(){
    $css_path    = IMPACT_DIR_PATH . 'assets/css/style.css';
    $dir_js_path = IMPACT_DIR_PATH . 'assets/js/directory.js';
    $sl_js_path  = IMPACT_DIR_PATH . 'assets/js/slider.js';

    $css_version    = file_exists($css_path) ? filemtime($css_path) : '1.0.1';
    $dir_js_version = file_exists($dir_js_path) ? filemtime($dir_js_path) : '1.0.1';
    $sl_js_version  = file_exists($sl_js_path) ? filemtime($sl_js_path) : '1.0.1';

    // CSS
    wp_enqueue_style('dashicons');
    wp_enqueue_style('bdp-style', IMPACT_DIR_URL . 'assets/css/style.css', array(), $css_version);
    
    // JS - Directory
    wp_enqueue_script('bdp-directory-js', IMPACT_DIR_URL . 'assets/js/directory.js', array('jquery'), $dir_js_version, true);
    wp_localize_script('bdp-directory-js', 'bdp_ajax', array('ajaxurl' => admin_url('admin-ajax.php')));
    
    // JS - Slider
    wp_enqueue_script('bdp-slider-js', IMPACT_DIR_URL . 'assets/js/slider.js', array('jquery'), $sl_js_version, true);
}
add_action('wp_enqueue_scripts', 'bdp_scripts');

/**
 * Load single business template from plugin.
 */
function bdp_single_template($single) {
    global $post;

    if ($post->post_type === 'business') {
        if (file_exists(IMPACT_DIR_PATH . 'templates/single-business.php')) {
            return IMPACT_DIR_PATH . 'templates/single-business.php';
        }
    }

    return $single;
}
add_filter('single_template', 'bdp_single_template');

/**
 * Breadcrumb Helper.
 */
function bdp_breadcrumbs() {
    global $post;
    $home_url = home_url('/');
    $dir_url = home_url('/directory/');

    echo '<nav class="bdp-breadcrumbs">';
    echo '<a href="' . esc_url($home_url) . '">' . __('Home', 'impact-directory') . '</a>';
    echo ' <span class="sep">></span> ';
    echo '<a href="' . esc_url($dir_url) . '">' . __('Directory', 'impact-directory') . '</a>';
    echo ' <span class="sep">></span> ';
    echo '<span class="current">' . get_the_title() . '</span>';
    echo '</nav>';
}

/**
 * Related Listings Helper.
 */
function bdp_related_listings($post_id, $count = 4) {
    $terms = wp_get_post_terms($post_id, 'business_category', array('fields' => 'ids'));
    
    $args = array(
        'post_type' => 'business',
        'posts_per_page' => $count,
        'post__not_in' => array($post_id),
        'orderby' => 'rand',
    );

    if (!empty($terms)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'business_category',
                'field' => 'term_id',
                'terms' => $terms,
            ),
        );
    }

    $query = new WP_Query($args);
    return $query;
}

/* Disable Update Checks */
add_filter('site_transient_update_plugins', function($value) {
    if (isset($value->response[plugin_basename(__FILE__)])) {
        unset($value->response[plugin_basename(__FILE__)]);
    }
    return $value;
});
