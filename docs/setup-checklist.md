# WordPress Setup Checklist

## Foundation

- Install WordPress on production-grade hosting.
- Enable HTTPS.
- Set permalink structure to `/%postname%/`.
- Install WooCommerce.
- Configure store address, currency, selling locations, and tax settings.
- Create admin, store manager, and support user roles.

## Theme

- Install a WooCommerce-compatible theme such as Storefront, Astra, Kadence, Blocksy, or GeneratePress.
- If using Storefront, upload the included `retail-commerce-child` folder as a child theme.
- Add brand logo, favicon, color palette, and typography.
- Configure header, footer, and mobile menu.

## WooCommerce Settings

- Create product categories and attributes.
- Add demo or real products.
- Configure inventory settings.
- Configure shipping zones:
  - Domestic standard.
  - Domestic express.
  - Local pickup.
  - International where applicable.
- Configure coupon rules.
- Configure tax if required.
- Configure transactional emails.

## Payment Settings

- Install Stripe or WooPayments.
- Install PayPal Payments if needed.
- Connect test/sandbox accounts.
- Run checkout test orders.
- Switch to live keys only after verification.

## Pages

- Assign WooCommerce pages:
  - Shop
  - Cart
  - Checkout
  - My Account
- Create Wishlist page from wishlist plugin shortcode or block.
- Build Home, About, Contact, FAQ, Privacy, and Terms pages.
- Add menus and footer links.

## SEO

- Install Rank Math SEO or Yoast SEO.
- Add metadata from `seo-metadata.md`.
- Submit XML sitemap.
- Connect Google Search Console.
- Add schema settings.
- Optimize category descriptions.

## Conversion QA

- Product search works.
- Product filters work on desktop and mobile.
- Variations show correctly.
- Add to cart works from product card and product page.
- Coupons apply correctly.
- Free shipping threshold works.
- Guest checkout works.
- Account creation works.
- Order emails send.
- Wishlist saves items.
- Contact form sends email.
- WhatsApp/live chat button opens correctly.
- Privacy and terms links appear at checkout.

## Launch QA

- Test on iPhone, Android, tablet, and desktop.
- Test Chrome, Safari, Firefox, and Edge.
- Compress product images.
- Run performance scan.
- Confirm no cache on cart, checkout, and account pages.
- Enable backups.
- Enable security plugin.
- Confirm payment live mode.
- Place one real low-value test order.

