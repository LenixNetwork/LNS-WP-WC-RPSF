=== LENIX Related Products Stock Filter ===
Contributors: lenix
Tags: woocommerce, related products, stock, inventory
Requires at least: 6.0
Requires PHP: 8.2
Stable tag: 1.0.0
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

== Description ==

Hides out-of-stock products from WooCommerce's native related-products section.

The plugin has no settings page, database tables, external connections, or
customer-specific dependencies. It does not change prices, stock quantities,
global WooCommerce settings, upsells, cross-sells, or the normal catalog.

== Requirements ==

* WordPress 6.0 or newer.
* WooCommerce active.
* PHP 8.2 or newer.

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
