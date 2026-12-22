=== The Courier Guy Locker Shipping for WooCommerce ===
Tags: ecommerce, e-commerce, woocommerce, shipping, courier
Requires plugin: woocommerce
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.8.0
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

This is the official WooCommerce extension to ship products using The Courier Guy Locker.

== Description ==

The Courier Guy Locker extension for WooCommerce enables you to ship products using The Courier Guy Locker.

= Why choose The Courier Guy Locker? =

The Courier Guy Locker has built a strong reputation through strong customer relations and effective personal service. Today The Courier Guy is trusted, recognised and the fastest growing courier company in South Africa.

== Features ==

* WooCommerce shipping integration
* Real-time shipping rates
* Shipment creation from order admin
* PUDO locker delivery support

== Installation ==

1. Upload plugin to `/wp-content/plugins/`
2. Activate plugin
3. Configure shipping settings

== Frequently Asked Questions ==

= Do I need a Courier Guy account? =
Yes.

== Screenshots ==

1. Shipping settings
2. Checkout option

== External services ==
This plugin uses the following external services:
The Courier Guy: https://thecourierguy.co.za/locker-courier-services/
Checkout information, including names, addresses and telephone numbers, is sent to The Courier Guy for the
purpose of calculating shipping rates and creating shipments. No other information is sent to The Courier Guy.
The API used is fully described here: https://api-pudo.co.za/

OpenStreetMap: https://www.openstreetmap.org/
This plugin uses OpenStreetMap to display a map of locker locations. When the map is displayed, the visitor's
IP address and the map viewport are sent to OpenStreetMap's tile servers in order to load the map tiles.
See https://operations.osmfoundation.org/policies/tiles/ for the tile usage policy.

== Notes for Developers ==
Instructions on how to build the plugin from source code are available in the
README.md file in the plugin's GitHub repository: https://github.com/The-Courier-Guy/Locker-WooCommerce

== Changelog ==
= 1.8.0 - December 22, 2026
* Updated compatibility to PHP 8.3. PHP 8.1 is now the minimum version.
* Replaced the bundled locker library with the shared The Courier Guy common library, given its own namespace so it no longer clashes with The Courier Guy for WooCommerce when both plugins are active.
* Kept the label and price overrides of the 16 locker services the shared library no longer lists (P2P, P2L, P2K, P2D and K2P in XS, S and M, and D2KXL). Saved overrides are no longer lost when the settings are saved.
* The locker selection window no longer opens, and Place Order is no longer disabled, when a The Courier Guy shipping method is chosen on the classic or Blocks checkout.
* Orders shipped with another shipping method, such as The Courier Guy, no longer get TCG Locker shipment details or the "Create The Courier Guy Locker Shipment" order action on the classic checkout.
* Locker to Locker orders on the classic checkout are charged the Locker to Locker rate again and keep the chosen locker. Deliver to a Locker is now selected when the checkout loads, and the order cannot be placed until a locker is chosen.
* A shopper who changes delivery type on the Blocks checkout, for example from Locker to Locker to Locker to Door, now gets an order for the type chosen last. A quick change could leave a Locker to Door order without the "Create The Courier Guy Locker Shipment" order action, or save a door delivery as a locker one.

= 1.7.1 - December 2, 2026
* Updated compatibility to WordPress 7.1 and WooCommerce 11.
* Upgraded the bundled third-party libraries to their latest stable releases.
* Various improvements to the checkout experience, including better handling of locker selection and shipping rate display.
* Improved feedback for errors during shipment creation.
* Enhanced protection against malicious or malformed input by sanitising and validating all relevant data.
* Various bug fixes and code quality improvements.

= 1.7.0 - July 20, 2026
* Added ABSPATH constant checks to all plugin files for security hardening.
* Added nonce verification for admin form submissions.
* Added capability checks for post editing operations.
* Added translators' comments for better localisation support.
* Implemented proper input sanitization using `wp_unslash()` and `sanitize_text_field()`.
* Added sanitisation callbacks to `register_setting()` functions.
* Implemented proper output escaping using `esc_html()`, `esc_attr()`, and `esc_textarea()`.
* Replaced custom directory creation with `wp_mkdir_p()` for safer filesystem operations.
* Enhanced nonce verification in save post operations.
* Added permission checks before post updates.
* Fixed internationalisation by using the correct text domain (`pudo-shipping-for-woocommerce`) across all translatable strings.
* Fixed taxonomy label generation logic (inverted condition fix).
* Fixed unnecessary `__()` calls on non-dynamic strings.
* Fixed global variable naming to use plugin prefix (`pudo_custom_post_types`).
* Fixed form field template output structure and escaping.
* Fixed form field checkbox and radio implementations.
* Fixed undefined variable warnings in post-save operations.
* Fixed post type validation in meta box callbacks.
* Improved code formatting and structure across all template files.
* Updated form field templates with proper HTML5 structure.
* Enhanced code comments with PHPCS ignore directives where needed.
* Improved form field wrapper markup.
* Updated plugin asset manifest formatting.
* Reworked Courier Shipping form
* Ensured compliance with WordPress.org plugin marketplace coding standards.
* Resolved PHPCS warnings for security, localisation, and coding standards.

= 1.6.0 - April 09, 2026
* Added support for WooCommerce Blocks.
* Fixed session handling issues that could cause conflicts between different shipping method types.
* Fixed rate calculation and storage for different PUDO shipping variants (L2D, L2L, D2L).
* Removed unused code related to generic waybills.
* Updated shipping rate management to prevent conflicts between traditional and block-based checkouts.

= 1.5.3 - January 13, 2026
* Fixed compatibility issues between TCG Locker and TCG plugins when both are active.
* Improved session handling for chosen shipping methods and rates to prevent conflicts.
* Enhanced checkout behaviour by properly managing shipping method selection state.
* Replaced deprecated `FILTER_SANITIZE_STRING` with `htmlspecialchars()` for better security and PHP 8.x compatibility.
* Improved input sanitisation for locker names and shipping method data.
