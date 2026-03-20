<?php if (!defined('ABSPATH')) exit; ?>
<div class="bdp-directory">
    <div class="bdp-search-area">
        <div class="bdp-search-input-wrap">
            <i class="eicon-search"></i>
            <input type="text" id="bdp-search" placeholder="Search directory...">
        </div>
    </div>

    <div class="bdp-filter-area">
        <!-- Desktop/Tablet Tabs -->
        <div class="bdp-category-tabs">
            <button class="bdp-tab active" data-category="">All Categories</button>
            <?php
            $terms = get_terms(array('taxonomy'=>'business_category','hide_empty'=>false));
            foreach($terms as $term){
                echo "<button class='bdp-tab' data-category='{$term->slug}'>{$term->name}</button>";
            }
            ?>
        </div>

        <!-- Mobile Dropdown -->
        <div class="bdp-category-mobile">
            <select id="bdp-category">
                <option value="">All Categories</option>
                <?php
                foreach($terms as $term){
                    echo "<option value='{$term->slug}'>{$term->name}</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div id="bdp-results"></div>
</div>
