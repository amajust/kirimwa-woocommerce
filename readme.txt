=== Lulgusta Order Status Messages for WooCommerce ===
Contributors: lulgusta
Tags: whatsapp, woocommerce, order notifications, otp, notification
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.1
License: MIT
License URI: https://opensource.org/licenses/MIT

Send automated order status notifications to your customers through your KirimWA account.

== Description ==

KirimWA connects your WooCommerce store to your own WhatsApp number (linked by QR scan) and automatically notifies customers when an order changes status, with no per-message fees.

**Features**

* Send a notification when an order reaches a chosen status (Processing, Completed, On hold, Cancelled, Refunded, Failed).
* Message template with placeholders: {name}, {order_id}, {total}, {status}, {items}, and more.
* Anti-duplicate: one notification per status per order, so your quota is not spent twice.
* Phone formatting: 08..., 8..., +62... are converted to the 62... format automatically.
* Automatic order notes whenever a message is sent or fails.
* A "Send test message" button to verify the API key.
* Compatible with WooCommerce HPOS (High-Performance Order Storage).

**Requirements**

* A free KirimWA account at https://kirimwa.cloud (1,000 messages per month, no credit card).
* One WhatsApp number linked by QR scan in the KirimWA console.
* An API key from the KirimWA console.

KirimWA uses an unofficial WhatsApp connection (not Meta's official WhatsApp Business API). The service sends text messages only, and delivery is not guaranteed. See https://kirimwa.cloud/legal/terms.

== Installation ==

1. Upload the plugin folder to /wp-content/plugins/, or install the ZIP via Plugins > Add New > Upload Plugin.
2. Activate the plugin through the Plugins menu.
3. Open WooCommerce > Lulgusta Messages.
4. Enter your API Key (leave the default Base URL), choose the trigger statuses, and save.
5. Use "Send test message" to verify the connection.

== Frequently Asked Questions ==

= Is this the official WhatsApp Business API? =

No. KirimWA is an unofficial WhatsApp gateway that connects via QR scan. It is suitable for transactional notifications at a reasonable volume, but it does not offer the uptime or delivery guarantees of the official WhatsApp Business API.

= Will a notification be sent more than once? =

No. The plugin stores the statuses already notified on the order meta, so repeated status changes do not send duplicate messages.

= How do I get an API key? =

Sign up for free at https://kirimwa.cloud, link your WhatsApp number by QR scan in the console, then create an API key in the console.

= Which phone numbers are supported? =

Indonesian numbers in 08..., 8..., 62..., and +62... formats are normalized automatically. International numbers are supported when written with the country code.

== Changelog ==

= 0.1.1 =
* Renamed to Lulgusta Order Status Messages for WooCommerce (slug: lulgusta-order-status-messages).
* Removed load_plugin_textdomain(); WordPress.org loads translations.

= 0.1.0 =
* Initial release: order status notifications, template placeholders, anti-duplicate, and test message.
