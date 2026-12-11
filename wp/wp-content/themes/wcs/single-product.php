<?php
defined('ABSPATH') || exit;

get_header('shop');

do_action('woocommerce_before_main_content');

wcs_enqueue_custom_style("shop", "product");

while (have_posts()) :
    the_post();

    global $product;
    if (! $product instanceof WC_Product) {
        $product = wc_get_product(get_the_ID());
    }

    do_action('woocommerce_before_single_product');
?>

    <div class="p-product container">

        <div class="p-product__header">
            <h3>Header</h3>
        </div>

        <div class="p-product__heading">
            <div class="p-product__photos">
                <div class="p-product__thumbnail">
                    <?= $product->get_image() ?>
                </div>
                <div class="p-product__gallery">
                    <?php $gallery = $product->get_gallery_image_ids(); ?>
                    <?php if (!empty($gallery)): ?>

                        <?php for ($i = 0; $i < 3; $i++): ?>
                            <div class="p-product__gallery-item">
                                <?= wp_get_attachment_image($gallery[$i], 'small') ?>
                            </div>
                        <?php endfor; ?>
                        <?php if (count($gallery) > 3): ?>
                            <button>Zobacz więcej</button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="p-product__info">
                <div class="p-product__info-sale">
                    <?php if ($product->is_on_sale()): ?>
                        <span><?= __("Promocja", "movaro") ?></span>
                    <?php endif; ?>
                </div>

                <div class="p-product__info-title">
                    <h1 class="p-product__tilte">
                        <?= $product->get_title() ?>
                    </h1>
                    <div class="p-product__rating">
                        <span class="p-product__rating-average">
                            <?= $product->get_average_rating() ?>
                        </span>
                        <span class="p-product__rating-count">
                            <?= $product->get_rating_count() ?>
                        </span>
                    </div>
                </div>
                <div class="p-product__info-categories">
                    <h3 class="p-product__info-categories-title"><?= __("Kategorie", "movaro") ?>:</h3>
                    <?= wc_get_product_category_list($product->get_id()); ?>
                </div>
                <div class="p-product__info-price">
                    <?= $product->get_price_html() ?>
                </div>
                <div class="p-product__info-cart-button">
                    <?php if ($product->is_purchasable()): ?>
                        <a href="<?= $product->add_to_cart_url() ?>">
                            <?= $product->add_to_cart_text() ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <div class="p-product__description">
            <?= $product->get_description() ?>
        </div>

        <div class="p-product__reviews">
            <h3>Opinie (<?= $product->get_review_count() ?>)</h3>
            <?php
            $reviews = get_comments(
                [
                    'post_id' => $product->get_id(),
                    'post_type' => 'product',
                    'status' => 'approve',
                    'orderby' => 'comment_date_gmt',
                    'order' => 'DESC',
                ]
            );
            ?>
            <?php foreach ($reviews as $review): ?>
                <div class="p-product__review">
                    <div class="p-product__review-header">
                        <h3><?= $review->comment_author ?></h3>
                        <span><?= (int) get_comment_meta($review->comment_ID, 'rating', true); ?> / 5</span>
                    </div>
                    <div class="p-product__review-content">
                        <?= $review->comment_content ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="p-product__similar">
            <?php $similar_products = wc_get_related_products($product->get_id());
            foreach ($similar_products as $id): ?>
                <div class="p-product__similar-product">
                    <?php $product = wc_get_product($id); ?>
                    <a href="<?= $product->get_permalink() ?>">
                        <div class="p-product__similar-product-thumbnail">
                            <?= $product->get_image() ?>
                        </div>
                        <div class="p-product__similar-product-info">
                            <h3><?= $product->get_title() ?></h3>
                            <span><?= $product->get_average_rating() ?></span>
                        </div>
                        <div class="p-product__similar-product-price">
                            <?= $product->get_price_html() ?>
                        </div>
                        <div class="p-product__similar-product-link">
                            <a href="<?= $product->get_permalink() ?>">Zobacz</a>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    </div>


<?php
    do_action('woocommerce_after_single_product');



// wc_get_template_part('content', 'single-product');
endwhile;

do_action('woocommerce_after_main_content');

get_footer('shop');
