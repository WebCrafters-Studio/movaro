<?php

add_action('init', function () {

    // remove_action('woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10);
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);

    add_action('woocommerce_page_title', function ($page_title) {
        if (is_shop()) {
            return "<h2 class='p-shop__title'>Sklep</h2>";
        }
        return $page_title;
    });

    add_filter('woocommerce_product_get_rating_html', function ($html, $rating, $count) {
        if (! wc_review_ratings_enabled()) {
            return $html;
        }

        if (0 == $rating) {
            $html  = '<div class="star-rating" role="img" aria-label="' . esc_attr__('Rated 0 out of 5', 'woocommerce') . '">';
            $html .= wc_get_star_rating_html(0, 0);
            $html .= '</div>';
        }

        return $html;
    }, 10, 3);
});
