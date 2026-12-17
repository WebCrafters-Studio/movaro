<?php

/**
 * Custom WooCommerce Cart Page
 * Path: your-child-theme/woocommerce/cart/cart.php
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_cart');

get_header();
wcs_enqueue_custom_style("shop", "cart");

$cart_items   = WC()->cart ? WC()->cart->get_cart() : [];
$item_count   = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$applied_code = WC()->cart ? WC()->cart->get_applied_coupons() : [];
?>

<main class="p-cart container-lg">
    <?php do_action('woocommerce_before_cart'); ?>

    <form class="woocommerce-cart-form p-cart__form" action="<?= wc_get_cart_url() ?>" method="post">
        <?php do_action('woocommerce_before_cart_table') ?>
        <div class="p-cart__grid">
            <div class="p-cart__list">
                <div class="p-cart__header">
                    <h1 class="p-cart__title"><?= __("Koszyk", 'woocommerce') ?></h1>
                    <span class="p-cart__count">(<?= $item_count ?>)</span>
                </div>

                <?php do_action('woocommerce_before_cart_contents'); ?>

                <?php if (empty($cart_items)) : ?>
                    <div class="p-cart__empty">
                        <p><?= __('Your cart is currently empty.', 'woocommerce'); ?></p>
                        <a class="p-cart__continue" href="<?= wc_get_page_permalink('shop'); ?>">
                            <?= __('Kontynuuj zakupy', 'woocommerce'); ?>
                        </a>
                    </div>
                <?php else : ?>
                    <ul class="p-cart__items">
                        <?php foreach ($cart_items as $id => $cart_item):
                            $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $id);
                            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $id);

                            if (! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters('woocommerce_cart_item_visible', true, $cart_item, $id)) {
                                continue;
                            }

                            $product_name      = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $id);
                            $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $id);
                            $thumbnail         = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('woocommerce_thumbnail'), $cart_item, $id);
                        ?>
                            <li class="p-cart__item woocommerce-cart-form__cart-item <?= apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $id) ?>">
                                <div class="p-cart__item-media">
                                    <?php if ($product_permalink): ?>
                                        <a href="<?= $product_permalink ?>"><?= $thumbnail ?></a>
                                    <?php else: ?>
                                        <?= $thumbnail ?>
                                    <?php endif; ?>
                                </div>
                                <div class="p-cart__item-body">
                                    <div class="p-cart__item-top">
                                        <div class="p-cart__item-title">
                                            <?php
                                            if (!$product_permalink) {
                                                echo $product_name;
                                            } else {
                                                echo apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $id);
                                            }
                                            do_action('woocommerce_after_cart_item_name', $cart_item, $id);
                                            echo wc_get_formatted_cart_item_data($cart_item);
                                            ?>
                                        </div>
                                        <div class="p-cart__item-subtotal">
                                            <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $id);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="p-cart__item-unit-price">
                                        <?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $id);
                                        ?>
                                    </div>
                                    <div class="p-cart__item-controls">
                                        <div class="p-cart__quantity">
                                            <?php
                                            $min_quantity = $_product->is_sold_individually() ? 1 : 0;
                                            $max_quantity = $_product->is_sold_individually() ? 1 : $_product->get_max_purchase_quantity();

                                            $product_quantity = woocommerce_quantity_input(
                                                array(
                                                    'input_name'   => "cart[{$id}][qty]",
                                                    'input_value'  => $cart_item['quantity'],
                                                    'max_value'    => $max_quantity,
                                                    'min_value'    => $min_quantity,
                                                    'product_name' => $product_name,
                                                ),
                                                $_product,
                                                false
                                            );

                                            echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                            ?>
                                        </div>
                                        <?php
                                        echo apply_filters(
                                            'woocommerce_cart_item_remove_link',
                                            sprintf(
                                                '<a href="%s" class="p-cart__remove remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s</a>',
                                                esc_url(wc_get_cart_remove_url($id)),
                                                esc_attr(sprintf(__('Remove %s from cart', 'woocommerce'), wp_strip_all_tags($product_name))),
                                                esc_attr($product_id),
                                                esc_attr($_product->get_sku()),
                                                esc_html__('Remove', 'woocommerce')
                                            ),
                                            $id
                                        );
                                        ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php do_action('woocommerce_cart_contents'); ?>

                <div class="p-cart__actions-bar">
                    <button type="submit" class="button p-cart__update-btn" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>">
                        <?php esc_html_e('Update cart', 'woocommerce'); ?>
                    </button>
                    <?php do_action('woocommerce_cart_actions'); ?>
                    <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
                </div>

                <?php do_action('woocommerce_after_cart_contents'); ?>
            </div>
            <div class="p-cart__summary">
                <div class="p-cart__summary-card">
                    <h2 class="p-cart__summary-title"><?php esc_html_e('Order Summary', 'woocommerce'); ?></h2>

                    <?php if (wc_coupons_enabled()) : ?>
                        <div class="p-cart__promo coupon">
                            <label for="coupon_code" class="p-cart__promo-label">
                                <?php esc_html_e('Promo code', 'woocommerce'); ?>
                            </label>
                            <div class="p-cart__promo-row">
                                <input
                                    type="text"
                                    name="coupon_code"
                                    class="input-text p-cart__promo-input"
                                    id="coupon_code"
                                    value=""
                                    placeholder="<?php esc_attr_e('Enter promo code', 'woocommerce'); ?>" />
                                <button
                                    type="submit"
                                    class="button p-cart__promo-btn"
                                    name="apply_coupon"
                                    value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>">
                                    <?php esc_html_e('Apply', 'woocommerce'); ?>
                                </button>
                            </div>
                            <?php do_action('woocommerce_cart_coupon'); ?>

                            <?php if (! empty($applied_code)) : ?>
                                <ul class="p-cart__applied-coupons">
                                    <?php foreach ($applied_code as $code) : ?>
                                        <li class="p-cart__applied-coupon">
                                            <span><?php echo esc_html(strtoupper($code)); ?></span>
                                            <?php wc_cart_totals_coupon_html($code); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="p-cart__totals">
                        <div class="p-cart__total-row">
                            <span><?php esc_html_e('Subtotal', 'woocommerce'); ?></span>
                            <span><?php wc_cart_totals_subtotal_html(); ?></span>
                        </div>

                        <?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) : ?>
                            <div class="p-cart__total-row p-cart__total-row--shipping">
                                <span><?php esc_html_e('Shipping', 'woocommerce'); ?></span>
                                <div class="p-cart__shipping-value">
                                    <?php wc_cart_totals_shipping_html(); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php foreach (WC()->cart->get_fees() as $fee) : ?>
                            <div class="p-cart__total-row">
                                <span><?php echo esc_html($fee->name); ?></span>
                                <span><?php wc_cart_totals_fee_html($fee); ?></span>
                            </div>
                        <?php endforeach; ?>

                        <?php if (wc_tax_enabled() && ! WC()->cart->display_prices_including_tax()) : ?>
                            <?php if ('itemized' === get_option('woocommerce_tax_total_display')) : ?>
                                <?php foreach (WC()->cart->get_tax_totals() as $code => $tax) : ?>
                                    <div class="p-cart__total-row">
                                        <span><?php echo esc_html($tax->label); ?></span>
                                        <span><?php echo wp_kses_post($tax->formatted_amount); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="p-cart__total-row">
                                    <span><?php echo esc_html(WC()->countries->tax_or_vat()); ?></span>
                                    <span><?php wc_cart_totals_taxes_total_html(); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php do_action('woocommerce_cart_totals_before_order_total'); ?>

                        <div class="p-cart__total-row p-cart__total-row--grand">
                            <span><?php esc_html_e('Total', 'woocommerce'); ?></span>
                            <strong><?php wc_cart_totals_order_total_html(); ?></strong>
                        </div>

                        <?php do_action('woocommerce_cart_totals_after_order_total'); ?>
                    </div>

                    <div class="p-cart__checkout">
                        <?php do_action('woocommerce_proceed_to_checkout'); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php do_action('woocommerce_after_cart_table'); ?>
    </form>

    <?php do_action('woocommerce_after_cart'); ?>
</main>

<!-- <div class="custom-cart-wrapper">
    <form class="woocommerce-cart-form custom-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
        <?php do_action('woocommerce_before_cart_table'); ?>

        <div class="custom-cart-items">
            <div class="cart-header">
                <h2><?php esc_html_e('Your Shopping Bag', 'woocommerce'); ?> (<?php echo esc_html(WC()->cart->get_cart_contents_count()); ?>)</h2>
            </div>

            <?php do_action('woocommerce_before_cart_contents'); ?>

            <?php
            foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
                $product_name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);

                if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
                    $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
            ?>
                    <div class="custom-cart-item woocommerce-cart-form__cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
                        
                        <div class="item-thumbnail">
                            <?php
                            $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
                            if (! $product_permalink) {
                                echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            } else {
                                printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            }
                            ?>
                        </div>

                        <div class="item-details">
                            <div class="item-title">
                                <?php
                                if (! $product_permalink) {
                                    echo wp_kses_post($product_name . '&nbsp;');
                                } else {
                                    echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
                                }
                                do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);
                                echo wc_get_formatted_cart_item_data($cart_item); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                ?>
                            </div>
                            <div class="item-price">
                                <?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
                                ?>
                            </div>
                        </div>

                        <div class="item-quantity">
                            <?php
                            if ($_product->is_sold_individually()) {
                                $min_quantity = 1;
                                $max_quantity = 1;
                            } else {
                                $min_quantity = 0;
                                $max_quantity = $_product->get_max_purchase_quantity();
                            }

                            $product_quantity = woocommerce_quantity_input(
                                array(
                                    'input_name'   => "cart[{$cart_item_key}][qty]",
                                    'input_value'  => $cart_item['quantity'],
                                    'max_value'    => $max_quantity,
                                    'min_value'    => $min_quantity,
                                    'product_name' => $product_name,
                                ),
                                $_product,
                                false
                            );

                            echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            ?>
                        </div>

                        <div class="item-actions">
                            <div class="item-subtotal">
                                <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
                                ?>
                            </div>
                            <div class="item-remove">
                                <?php
                                echo apply_filters(
                                    'woocommerce_cart_item_remove_link',
                                    sprintf(
                                        '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times; Remove</a>',
                                        esc_url(wc_get_cart_remove_url($cart_item_key)),
                                        esc_attr(sprintf(__('Remove %s from cart', 'woocommerce'), wp_strip_all_tags($product_name))),
                                        esc_attr($product_id),
                                        esc_attr($_product->get_sku())
                                    ),
                                    $cart_item_key
                                );
                                ?>
                            </div>
                        </div>

                    </div>
                    <?php
                }
            }
                    ?>

            <?php do_action('woocommerce_cart_contents'); ?>

            <div class="custom-cart-footer-actions">
                <?php if (wc_coupons_enabled()) { ?>
                    <div class="coupon">
                        <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>" />
                        <button type="submit" class="button" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>"><?php esc_html_e('Apply', 'woocommerce'); ?></button>
                        <?php do_action('woocommerce_cart_coupon'); ?>
                    </div>
                <?php } ?>

                <button type="submit" class="button update-cart-btn" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"><?php esc_html_e('Update cart', 'woocommerce'); ?></button>

                <?php do_action('woocommerce_cart_actions'); ?>
                <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
            </div>

            <?php do_action('woocommerce_after_cart_contents'); ?>
        </div>

        <?php do_action('woocommerce_after_cart_table'); ?>
    </form>

    <div class="custom-cart-sidebar">
        <div class="cart-collaterals">
            <?php
            /**
             * Cart collaterals hook (includes woocommerce_cart_totals).
             */
            do_action('woocommerce_cart_collaterals');
            ?>
        </div>
    </div>
</div> -->

<?php
get_footer();
do_action('woocommerce_after_cart');
?>