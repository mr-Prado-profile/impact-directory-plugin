<?php if (!defined('ABSPATH')) exit; ?>
<div class="bdp-adv-slider-wrap">
    <div class="bdp-adv-slider" id="bdp-adv-slider">
        <!-- Pool of all featured items for JS to handle -->
        <div class="bdp-slider-data" style="display:none;">
            <?php while($query->have_posts()): $query->the_post(); 
                $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
                $title = get_the_title();
                $excerpt = get_the_excerpt();
                $terms = get_the_terms(get_the_ID(), 'business_category');
                $category = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
            ?>
                <div class="bdp-item-source" 
                    data-title="<?php echo esc_attr(wp_trim_words($title, 6)); ?>" 
                    data-img="<?php echo esc_url($img); ?>"
                    data-excerpt="<?php echo esc_attr(mb_strimwidth($excerpt, 0, 100, '...')); ?>"
                    data-category="<?php echo esc_attr($category); ?>"
                    data-link="<?php echo esc_url(get_permalink()); ?>"></div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

        <div class="bdp-slider-container">
            <div class="bdp-slider-track">
                <!-- JS will inject 5 items here: left-2, left-1, center, right-1, right-2 -->
            </div>
        </div>

        <div class="bdp-slider-controls">
            <button class="bdp-adv-prev">❮</button>
            <button class="bdp-adv-next">❯</button>
        </div>
    </div>
</div>
