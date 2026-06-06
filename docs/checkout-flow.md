# Checkout Flow

## Cart Flow

1. Customer adds product to cart from listing or product detail page.
2. Mini-cart confirms item, price, quantity, and checkout CTA.
3. Cart page shows line items, variation details, subtotal, coupon field, and shipping estimate.
4. Free shipping progress bar encourages order value increase.
5. Cross-sell products appear below order summary.

## Checkout Flow

1. Customer enters email or logs in.
2. Shipping address is collected.
3. Shipping method is selected.
4. Billing address defaults to shipping address.
5. Customer selects payment method:
   - Stripe card payment
   - Apple Pay or Google Pay where available
   - PayPal
   - Pay Later where available
6. Customer reviews order summary.
7. Customer accepts terms and places order.
8. Thank you page confirms order number, email, payment method, and next steps.

## Order Status Flow

| Status | Customer Meaning |
| --- | --- |
| Pending payment | Order created, payment not completed |
| Processing | Payment received, order being prepared |
| On hold | Manual review needed |
| Completed | Order shipped or fulfilled |
| Cancelled | Order cancelled |
| Refunded | Payment refunded |
| Failed | Payment failed |

## Customer Account Flow

- View recent orders.
- Track order status.
- Save and edit addresses.
- Manage payment methods when gateway supports it.
- Update account details.
- Access wishlist.
- Contact support from order detail.

## Checkout Optimization

- Enable guest checkout.
- Allow account creation after checkout.
- Keep checkout fields minimal.
- Use address autocomplete if available.
- Show security copy near payment.
- Test checkout on mobile first.
- Do not place newsletter consent as a pre-checked box.

## Payment Testing Checklist

- Successful Stripe sandbox payment.
- Failed Stripe card.
- PayPal sandbox approval.
- PayPal cancellation return.
- Coupon applied.
- Free shipping threshold.
- Tax calculation.
- Order email delivery.
- Refund from WooCommerce admin.

