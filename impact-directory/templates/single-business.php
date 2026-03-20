<?php
/**
 * Single Business Template.
 */

get_header();

// For Block Themes (like Twenty Twenty-Three), render the header part if get_header() didn't find a classic header.php
if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && ! locate_template( 'header.php' ) ) {
	block_template_part( 'header' );
}

while (have_posts()) :
    the_post();
    $id = get_the_ID();
    $phone = get_post_meta($id, '_bdp_phone', true);
    $email = get_post_meta($id, '_bdp_email', true);
    $address = get_post_meta($id, '_bdp_address', true);
    $img = get_the_post_thumbnail_url($id, 'large') ?: 'https://via.placeholder.com/800x600?text=Business+Image';
    $terms = get_terms(array('taxonomy' => 'business_category', 'hide_empty' => true));
    ?>

    <div class="bdp-single-container">
        
        <!-- Row 1: Header Banner -->
        <section class="bdp-header-banner">
            <div class="bdp-banner-overlay"></div>
            <div class="bdp-container bdp-banner-content">
                <h1><?php the_title(); ?></h1>
                <div class="bdp-breadcrumb-nav">
                    <?php if (function_exists('bdp_breadcrumbs')) bdp_breadcrumbs(); ?>
                </div>
            </div>
        </section>

        <div class="bdp-container">
            <!-- Row 2: Primary Info (Two-Column Split 60/40) -->
            <section class="bdp-row bdp-primary-info">
                <div class="bdp-col bdp-info-left">
                    <div class="bdp-info-card">
                        <h2><?php _e('Contact Information', 'impact-directory'); ?></h2>
                        <ul class="bdp-details-list">
                            <?php if ($address) : ?>
                                <li>
                                    <i class="dashicons dashicons-location"></i>
                                    <span class="label"><?php _e('Address:', 'impact-directory'); ?></span>
                                    <span class="value"><?php echo esc_html($address); ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if ($phone) : ?>
                                <li>
                                    <i class="dashicons dashicons-phone"></i>
                                    <span class="label"><?php _e('Phone:', 'impact-directory'); ?></span>
                                    <span class="value"><?php echo esc_html($phone); ?></span>
                                </li>
                            <?php endif; ?>

                            <?php if ($email) : ?>
                                <li>
                                    <i class="dashicons dashicons-email-alt"></i>
                                    <span class="label"><?php _e('Email:', 'impact-directory'); ?></span>
                                    <span class="value"><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></span>
                                </li>
                            <?php endif; ?>

                            <li>
                                <i class="dashicons dashicons-clock"></i>
                                <span class="label"><?php _e('Operating Hours:', 'impact-directory'); ?></span>
                                <span class="value"><?php _e('Contact for hours', 'impact-directory'); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="bdp-col bdp-info-right">
                    <div class="bdp-featured-img">
                        <img src="<?php echo esc_url($img); ?>" alt="<?php the_title_attribute(); ?>">
                    </div>
                </div>
            </section>

            <!-- Row 3: Content & Taxonomy (Two-Column Split 70/30) -->
            <section class="bdp-row bdp-content-taxonomy">
                <div class="bdp-col bdp-content-left">
                    <div class="bdp-description-wrap">
                        <h3><?php _e('About Us', 'impact-directory'); ?></h3>
                        <div class="bdp-full-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
                <div class="bdp-col bdp-taxonomy-right">
                    <div class="bdp-sidebar-box">
                        <h4><?php _e('All Categories', 'impact-directory'); ?></h4>
                        <?php if ($terms && !is_wp_error($terms)) : ?>
                            <ul class="bdp-cat-list">
                                <?php foreach ($terms as $term) : ?>
                                    <li><a href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p><?php _e('No categories assigned.', 'impact-directory'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- Row 4: Related Content -->
            <section class="bdp-related-listings">
                <div class="bdp-section-title">
                    <h3><?php _e('Related Directory Listings', 'impact-directory'); ?></h3>
                </div>
                <div class="bdp-related-grid">
                    <?php
                    $related = bdp_related_listings($id, 4);
                    if ($related->have_posts()) :
                        while ($related->have_posts()) : $related->the_post();
                            ?>
                            <div class="bdp-related-item">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="bdp-related-img">
                                        <?php if (has_post_thumbnail()) the_post_thumbnail('medium'); ?>
                                    </div>
                                    <div class="bdp-related-info">
                                        <h5><?php the_title(); ?></h5>
                                    </div>
                                </a>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        _e('No related listings found.', 'impact-directory');
                    endif;
                    ?>
                </div>
            </section>
        </div>

    </div>

    <?php
endwhile;

// For Block Themes, render the footer part if get_footer() didn't find a classic footer.php
if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && ! locate_template( 'footer.php' ) ) {
	block_template_part( 'footer' );
}

get_footer();
