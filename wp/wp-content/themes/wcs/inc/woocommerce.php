<?php

add_action('init', function () {
    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);

    remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
    remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);

    add_action('woocommerce_shop_loop_item_title', 'wcs_loop_title_and_rating_row', 10);
});

function wcs_loop_title_and_rating_row()
{
    global $product;

    if (! $product) {
        return;
    }
    $average = (float) $product->get_average_rating();
    $count   = (int) $product->get_rating_count();

    if (1 === $count) {
        $opinion_label = 'opinia';
    } elseif ($count % 10 >= 2 && $count % 10 <= 4 && ($count % 100 < 10 || $count % 100 >= 20)) {
        $opinion_label = 'opinie';
    } else {
        $opinion_label = 'opinii';
    }
?>
    <div class="title">
        <h2 class="<?php echo esc_attr(apply_filters('woocommerce_product_loop_title_classes', 'woocommerce-loop-product__title')); ?>">
            <?php echo esc_html($product->get_name()); ?>
        </h2>

        <?php if (wc_review_ratings_enabled() && $count > 0) : ?>
            <span class="rating" aria-label="<?php echo esc_attr(sprintf('%s/5 (%d %s)', number_format_i18n($average, 2), $count, $opinion_label)); ?>">
                <?php echo esc_html(number_format($average, 2, '.', '')); ?>/5
                <span class="rating__count">(<?php echo esc_html($count . ' ' . $opinion_label); ?>)</span>
            </span>
        <?php endif; ?>
    </div>
<?php
}

add_filter('woocommerce_loop_add_to_cart_link', function ($html, $product, $args) {
    return preg_replace_callback(
        '/\bclass=(["\'])(.*?)\1/',
        function ($matches) {
            $quote   = $matches[1];
            $classes = preg_split('/\s+/', trim($matches[2]), -1, PREG_SPLIT_NO_EMPTY);

            foreach (['button', 'button--full'] as $required_class) {
                if (! in_array($required_class, $classes, true)) {
                    $classes[] = $required_class;
                }
            }

            return 'class=' . $quote . esc_attr(implode(' ', $classes)) . $quote;
        },
        $html,
        1
    );
}, 20, 3);
