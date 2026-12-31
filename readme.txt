=== LENIX Related Products Stock Filter ===
Contributors: lenix
Tags: woocommerce, related products, stock, inventory
Tested up to: 7.2
Stable tag: 1.0.0
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

== Description ==

Hides out-of-stock products from WooCommerce's native related-products section.

Theme-independent architecture integrates directly with WooCommerce and does
not depend on Avada or another specific WordPress theme.

The plugin has no settings page, database tables, external connections, or
customer-specific dependencies. It does not change prices, stock quantities,
global WooCommerce settings, upsells, cross-sells, or the normal catalog.

== Requirements ==

* WordPress with support for the `Requires Plugins` header.
* WooCommerce active.
* A PHP version supported by the installed WordPress and WooCommerce versions.

Without active WooCommerce, no WooCommerce hooks are registered and no error is
raised.

== Technical details ==

After `plugins_loaded`, the plugin checks for WooCommerce's `wc_get_product()`
function and registers the documented `woocommerce_related_products` filter.
The callback receives WooCommerce's related-product ID list and removes IDs for
which `wc_get_product()` is unavailable or `is_in_stock()` is false. This keeps
`instock` and `onbackorder` products eligible while excluding `outofstock`
products.

The filter is intentionally applied to the result list rather than to
WooCommerce's internal SQL query. This avoids direct database access and keeps
the implementation compatible with WooCommerce data stores. WooCommerce's
related-product transient may still contain the original IDs, but the filter
runs for cached and freshly generated results alike, so unavailable products
are not rendered. Existing meta queries and the normal product catalog are not
modified.

Deactivation fully reverses the behavior because the filter is no longer
registered. No stored data needs to be removed.

== Known limitations ==

* Only result lists passing through WooCommerce's native
  `woocommerce_related_products` filter are affected.
* A theme, block, or plugin that builds a separate related-products list without
  calling `wc_get_related_products()` may bypass this filter.
* The filter removes unavailable products from the current candidate list; it
  does not run a second query to refill every display slot.
* On-backorder products are retained.

== Testing ==

PHP syntax validation is performed for the plugin source when `php.exe` is
available. WordPress/WooCommerce runtime tests require a neutral WordPress test
installation and are not claimed unless they have actually been run in that
environment.

== License ==

GNU General Public License, version 3 or later. See `LICENSE`.

== Installation ==

1. Copy the plugin directory to `wp-content/plugins/`.
2. Activate **LENIX Related Products Stock Filter** in **Plugins**.
3. Ensure WooCommerce is active.

No configuration is required.

== Frequently Asked Questions ==

= Does the plugin change product stock or prices? =

No. It only filters the products returned for the native related-products
display.

= Are upsells and cross-sells affected? =

No. They use separate WooCommerce flows and are not filtered by this plugin.

= Are backorder products hidden? =

No. WooCommerce reports products available on backorder as in stock, so they
remain eligible.

= Does the plugin require Avada? =

No. WooCommerce is the only required plugin. Avada was used during the initial
integration test but is not a dependency.

== Theme Compatibility ==

LENIX Related Products Stock Filter is designed to be theme-independent. It
integrates directly with WooCommerce through the native
`woocommerce_related_products` filter rather than modifying theme templates.

The plugin is designed to work with themes that use the standard WooCommerce
related-products functionality.

Avada 7.11.14 has been successfully tested in a production environment. Other
themes have not yet been individually tested.

Themes or third-party plugins using custom related-product queries may bypass
the standard WooCommerce filter.

== Tested compatibility ==

The following results were confirmed on 2026-12-31. Tested versions are not
minimum requirements.

| Component | Version | Status |
| --- | --- | --- |
| WooCommerce | 11.3.2 | Manual functional test passed |
| Avada Builder | 3.11.14 | Manual integration test passed |
| Avada Core | 5.11.14 | Manual integration test passed |
| Avada Custom Branding | 1.2 | Present in tested environment |
| PHP CLI | 8.2.37 | Syntax validation passed |
| WordPress | 7.2 | Manual integration test passed |
| Avada Theme | 7.11.14 | Manual integration test passed |
| Webserver PHP | 8.2.37 | Runtime environment tested |

WooCommerce 11.4.2, Storefront, Astra, Flatsome, and other themes have not been
tested. PHP CLI syntax validation is distinct from a webserver PHP runtime
compatibility test.

== Changelog ==

= 1.0.0 - 2026-12-31 =

* Initial implementation.
* Native WooCommerce related-products stock filtering.
* No additional configuration required.
* WooCommerce plugin dependency declared.
* Initial manual functional test completed successfully.
* Initial public documentation prepared.
