<?php
defined('ABSPATH') || exit;

get_header();

do_action('woocommerce_before_main_content');

wcs_enqueue_custom_style("shop", "shop");

?>

<main class="p-shop container-lg">

    <aside class="p-shop__sidebar">
        <h3>Sidebar</h3>
    </aside>

    <div class="p-shop__content">

        <div class="p-shop__filters">
            <h3>Filters</h3>
            <?php
            do_action('woocommerce_before_shop_loop');
            ?>
        </div>

        <div class="p-shop__products">
            <?php
            if (woocommerce_product_loop()) {
                woocommerce_product_loop_start();

                while (have_posts()) {
                    the_post();
                    wc_get_template_part('content', 'product');
                }

                woocommerce_product_loop_end();

                // do_action('woocommerce_after_shop_loop');
            } else {
                do_action('woocommerce_no_products_found');
            }
            ?>
        </div>

    </div>

</main>

<?php

do_action('woocommerce_after_main_content');

get_footer();
