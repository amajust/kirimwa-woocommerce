# Lulgusta Order Status Messages for WooCommerce

Send automated WhatsApp order notifications to your customers using the
[KirimWA](https://kirimwa.cloud) REST API. Built for Indonesian stores: start free
with 1,000 messages/month, no per-message fees, no Meta business verification.

## Features

- Notify customers when an order reaches a chosen status (Processing, Completed,
  On hold, Cancelled, Refunded, Failed).
- Message template with placeholders: `{name}`, `{full_name}`, `{order_id}`,
  `{total}`, `{status}`, `{order_date}`, `{site_name}`, `{items}`.
- Once per status per order (no double-sends, no wasted quota).
- Phone normalisation: `08…`, `8…`, `62…`, `+62…` → `62…`.
- Automatic order notes on success/failure.
- "Send test message" button in the settings screen.
- WooCommerce HPOS (custom order tables) compatible.

## Requirements

- WordPress 5.8+ and PHP 7.4+
- WooCommerce 6.0+
- A free [KirimWA](https://kirimwa.cloud) account + linked WhatsApp number (QR) +
  API key

## Install

1. Copy this folder to `wp-content/plugins/lulgusta-order-status-messages/`, or zip it and use
   **Plugins → Add New → Upload Plugin**.
2. Activate **Lulgusta Order Status Messages for WooCommerce**.
3. Go to **WooCommerce → Lulgusta Messages**, paste your API key, pick trigger
   statuses, adjust the template, and save.
4. Use **Send test message** to verify.

## How it works

On each configured status change, the plugin reads the order's billing phone,
renders your template, and calls:

```
POST https://kirimwa.cloud/api/v1/otp
Authorization: Bearer <API_KEY>
Content-Type: application/json

{ "phone": "628…", "otp": "<order_id>", "message": "<rendered text>" }
```

The API requires the `otp` field even for free-form notifications, so the order ID
is sent as the reference value.

## License

MIT. GPL-compatible; suitable for the WordPress.org plugin directory.
