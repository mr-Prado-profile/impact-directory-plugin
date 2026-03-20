<?php
if (!defined('ABSPATH')) exit;

/* Meta Fields */
function bdp_add_meta_boxes() {
    add_meta_box('bdp_details', 'Impact Details', 'bdp_meta_callback', 'business');
}
add_action('add_meta_boxes', 'bdp_add_meta_boxes');

function bdp_meta_callback($post) {
    $phone = get_post_meta($post->ID, '_bdp_phone', true);
    $email = get_post_meta($post->ID, '_bdp_email', true);
    $address = get_post_meta($post->ID, '_bdp_address', true);
    ?>
    <p><label>Phone</label><br>
    <input type="text" name="bdp_phone" value="<?php echo esc_attr($phone); ?>" style="width:100%;"></p>

    <p><label>Email</label><br>
    <input type="text" name="bdp_email" value="<?php echo esc_attr($email); ?>" style="width:100%;"></p>

    <p><label>Address</label><br>
    <input type="text" name="bdp_address" value="<?php echo esc_attr($address); ?>" style="width:100%;"></p>

    <p><label><input type="checkbox" name="bdp_featured" value="1" <?php checked(get_post_meta($post->ID, '_bdp_featured', true), 1); ?>> Mark as Featured</label></p>
    <?php
}

function bdp_save_meta($post_id) {
    if(isset($_POST['bdp_phone']))
        update_post_meta($post_id, '_bdp_phone', $_POST['bdp_phone']);
    if(isset($_POST['bdp_email']))
        update_post_meta($post_id, '_bdp_email', $_POST['bdp_email']);
    if(isset($_POST['bdp_address']))
        update_post_meta($post_id, '_bdp_address', $_POST['bdp_address']);
    
    $featured = isset($_POST['bdp_featured']) ? 1 : 0;
    update_post_meta($post_id, '_bdp_featured', $featured);
}
add_action('save_post', 'bdp_save_meta');
