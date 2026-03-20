<?php
if (!defined('ABSPATH')) exit;

/* AJAX Search Logic */
function bdp_ajax_search() {
    $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;

    $args = array(
        'post_type' => 'business',
        'posts_per_page' => 6,
        'paged' => $paged,
        's' => sanitize_text_field($_POST['keyword']),
        'no_found_rows' => false, // Performance optimization disabled for pagination
    );

    if(!empty($_POST['category'])){
        $args['tax_query'] = array(array(
            'taxonomy'=>'business_category',
            'field'=>'slug',
            'terms'=>sanitize_text_field($_POST['category'])
        ));
    }

    $query = new WP_Query($args);

    if($query->have_posts()){
        echo "<div class='bdp-grid'>"; 
        while($query->have_posts()){ $query->the_post();

            $phone = get_post_meta(get_the_ID(),'_bdp_phone',true);
            $email = get_post_meta(get_the_ID(),'_bdp_email',true);
            $terms = get_the_terms(get_the_ID(), 'business_category');
            $category = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
            $link = get_permalink();

            echo "<div class='bdp-card'>";
                echo "<div class='bdp-card-image'>";
                    if(has_post_thumbnail()){
                        echo "<a href='$link'>" . get_the_post_thumbnail(get_the_ID(),'medium') . "</a>";
                    }
                    if($category){
                        echo "<span class='bdp-card-cat'>$category</span>";
                    }
                echo "</div>";
                
                echo "<div class='bdp-card-content'>";
                    echo "<h3><a href='$link'>".wp_trim_words(get_the_title(), 6)."</a></h3>";
                    echo "<div class='bdp-excerpt'>".mb_strimwidth(get_the_excerpt(), 0, 100, '...')."</div>";
                    
                    if($phone || $email){
                        echo "<div class='bdp-contact-info'>";
                            if($phone) echo "<p class='bdp-phone'><i class='dashicons dashicons-phone'></i> $phone</p>";
                            if($email) echo "<p class='bdp-email'><i class='dashicons dashicons-email-alt'></i> $email</p>";
                        echo "</div>";
                    }
                    
                    echo "<a href='$link' class='bdp-cta-btn'>View Details</a>";
                echo "</div>";
            echo "</div>";
        }
        echo "</div>"; 

        /* Pagination */
        $pagination = paginate_links( [
            'total'   => $query->max_num_pages,
            'current' => $paged,
            'format'  => '?paged=%#%',
            'type'    => 'plain',
            'prev_text' => '&laquo;',
            'next_text' => '&raquo;',
        ] );

        if ( $pagination ) {
            echo '<div class="bdp-pagination">' . $pagination . '</div>';
        }

    } else {
        echo "<p>No items found.</p>";
    }

    wp_die();
}
add_action('wp_ajax_bdp_search','bdp_ajax_search');
add_action('wp_ajax_nopriv_bdp_search','bdp_ajax_search');
