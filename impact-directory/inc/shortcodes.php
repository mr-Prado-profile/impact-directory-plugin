<?php
if (!defined('ABSPATH')) exit;

/* Directory Shortcode */
function bdp_directory_shortcode() {
    ob_start();
    include plugin_dir_path(__FILE__) . '../templates/directory.php';
    return ob_get_clean();
}
add_shortcode('business_directory', 'bdp_directory_shortcode');

/* Featured Slider Shortcode */
function bdp_featured_slider_shortcode() {
    $args = array(
        'post_type' => 'business',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => '_bdp_featured',
                'value' => '1',
                'compare' => '='
            )
        )
    );
    $query = new WP_Query($args);

    if(!$query->have_posts()) return '';

    ob_start();
    include plugin_dir_path(__FILE__) . '../templates/slider.php';
    return ob_get_clean();
}
add_shortcode('impact_featured_slider', 'bdp_featured_slider_shortcode');
