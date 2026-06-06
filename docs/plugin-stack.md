# Plugin Recommendations

This stack keeps the MVP practical, conversion-ready, and maintainable. Use staging before production and keep the plugin count lean.

## Core Commerce

| Need | Recommended Plugin | Notes |
| --- | --- | --- |
| E-commerce engine | WooCommerce | Product catalog, cart, checkout, orders, coupons, accounts |
| Payments | WooPayments or WooCommerce Stripe Gateway | Use WooPayments for integrated Woo dashboard; use Stripe Gateway when the client manages Stripe directly |
| PayPal | WooCommerce PayPal Payments | Adds PayPal, Pay Later, Venmo in supported markets |
| Wishlist | YITH WooCommerce Wishlist | Mature wishlist option with shop/category placement support |
| Product filters | WooCommerce Product Filters, Filter Everything, or JetSmartFilters | Choose based on builder and budget |
| Forms | Fluent Forms or Contact Form 7 | Fluent Forms for modern UX; Contact Form 7 for lightweight classic setups |
| Newsletter | Mailchimp for WordPress or FluentCRM | Mailchimp for simple external newsletter sync |
| SEO | Rank Math SEO or Yoast SEO | Rank Math for generous free features; Yoast for long-standing editorial workflows |
| Cache/performance | LiteSpeed Cache or WP Rocket | LiteSpeed if server supports it; WP Rocket for broad hosting compatibility |
| Security | Wordfence or Solid Security | Enable login protection, malware scanning, and 2FA for admins |
| Backups | UpdraftPlus or BlogVault | Store backups offsite |
| Analytics | Site Kit by Google or GA4 plugin | Connect Analytics and Search Console |
| Chat | Click to Chat, Tidio, Crisp, or WhatsApp Chat | WhatsApp for local retail; live chat for support-heavy stores |

## Payment Setup

### Stripe-ready

- Install WooPayments or WooCommerce Stripe Gateway.
- Enable test mode first.
- Configure Apple Pay and Google Pay if supported by the selected gateway.
- Add webhook endpoint if using a direct Stripe gateway.
- Test successful payment, failed payment, refund, and dispute notification.

### PayPal-ready

- Install WooCommerce PayPal Payments.
- Connect sandbox account first.
- Enable PayPal buttons on product, cart, and checkout pages.
- Configure Pay Later messaging only where supported and compliant.
- Test completed, pending, failed, and cancelled orders.

## Shipping Setup

- Local pickup for local businesses.
- Flat rate for standard domestic orders.
- Free shipping over a threshold, recommended: $75.
- Express shipping as premium paid option.
- International shipping zones only after rates are validated.

## Coupon Setup

- `WELCOME10`: 10% first order discount.
- `FREESHIP75`: Free shipping threshold campaign.
- `BUNDLE15`: 15% discount for curated bundles.
- `VIP20`: Private client demo or influencer code.

## Performance Notes

- Use WebP product images.
- Keep product card images consistent at 1:1 or 4:5.
- Lazy-load below-the-fold images.
- Avoid heavy sliders on mobile.
- Do not cache cart, checkout, or my account pages.
- Minify CSS and JS only after testing checkout.

## Official References Checked

- WooCommerce PayPal Payments: `https://woocommerce.com/products/woocommerce-paypal-payments/`
- WooPayments: `https://woocommerce.com/products/woopayments/`
- LiteSpeed Cache: `https://wordpress.org/plugins/litespeed-cache/`
- YITH WooCommerce Wishlist: `https://wordpress.org/plugins/yith-woocommerce-wishlist/`
- WooCommerce Stripe Gateway source: `https://github.com/woocommerce/woocommerce-gateway-stripe`
- Yoast SEO: `https://yoast.com/product/yoast-seo-wordpress/`

