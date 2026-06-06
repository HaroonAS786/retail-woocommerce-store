<?php
/**
 * WooCommerce conversion helpers for Retail Commerce Pro.
 *
 * Add to a small site plugin or Code Snippets plugin after staging review.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('woocommerce_before_shop_loop', function (): void {
    if (!is_shop() && !is_product_category()) {
        return;
    }

    echo '<div class="rc-trust-strip" aria-label="Store benefits">';
    echo '<div class="rc-trust-strip__item">Secure checkout</div>';
    echo '<div class="rc-trust-strip__item">Fast delivery</div>';
    echo '<div class="rc-trust-strip__item">Easy returns</div>';
    echo '<div class="rc-trust-strip__item">Real reviews</div>';
    echo '</div>';
}, 8);

add_action('woocommerce_single_product_summary', function (): void {
    echo '<div class="rc-product-promises" style="margin:16px 0;padding:14px;border:1px solid #e8eaee;border-radius:8px;background:#f6f7f9;">';
    echo '<strong>Checkout with confidence</strong><br>';
    echo '<span>Secure payments, fast shipping over $75, and easy eligible returns.</span>';
    echo '</div>';
}, 32);

add_action('woocommerce_before_cart_totals', function (): void {
    if (!WC()->cart) {
        return;
    }

    $threshold = 75;
    $subtotal = (float) WC()->cart->get_subtotal();
    $remaining = max(0, $threshold - $subtotal);

    echo '<div class="rc-free-shipping" style="margin-bottom:16px;padding:14px;border-radius:8px;background:#effaf8;border:1px solid #b7e4dc;">';
    if ($remaining > 0) {
        echo wp_kses_post(sprintf('You are %s away from free shipping.', wc_price($remaining)));
    } else {
        echo esc_html__('You unlocked free shipping.', 'retail-commerce-child');
    }
    echo '</div>';
});

add_filter('woocommerce_product_add_to_cart_text', function (string $text): string {
    return is_product() ? $text : 'Quick add';
});

add_filter('woocommerce_checkout_fields', function (array $fields): array {
    if (isset($fields['billing']['billing_company'])) {
        $fields['billing']['billing_company']['required'] = false;
    }

    if (isset($fields['shipping']['shipping_company'])) {
        $fields['shipping']['shipping_company']['required'] = false;
    }

    return $fields;
});
