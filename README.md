# LENIX Related Products Stock Filter

[![PHP tested: 8.2.37](https://img.shields.io/badge/PHP%20tested-8.2.37-brightgreen)](https://www.php.net/)
[![WooCommerce tested: 11.3.2](https://img.shields.io/badge/WooCommerce%20tested-11.3.2-brightgreen)](https://woocommerce.com/)
[![WordPress tested: 7.2](https://img.shields.io/badge/WordPress%20tested-7.2-brightgreen)](https://wordpress.org/)
[![License GPL-3.0-or-later](https://img.shields.io/badge/license-GPL--3.0--or--later-blue)](LICENSE)
[![Latest Release](https://img.shields.io/github/v/release/LenixNetwork/LNS-WP-WC-RPSF?display_name=tag&label=Latest%20Release)](https://github.com/LenixNetwork/LNS-WP-WC-RPSF/releases/latest)
[![Total Downloads](https://img.shields.io/github/downloads/LenixNetwork/LNS-WP-WC-RPSF/total?label=Total%20Downloads)](https://github.com/LenixNetwork/LNS-WP-WC-RPSF/releases)
[![GitHub Stars](https://img.shields.io/github/stars/LenixNetwork/LNS-WP-WC-RPSF?style=flat&label=GitHub%20Stars)](https://github.com/LenixNetwork/LNS-WP-WC-RPSF/stargazers)

## Product name

**LENIX Related Products Stock Filter**

Version: **1.0.0**  
Project: **LNS-WC-RPSF**  
Author: **LENIX Network Solutions**

## Overview

This lightweight WooCommerce plugin removes unavailable products from the
native related-products result. Products that are in stock or available on
backorder remain eligible.

Its theme-independent architecture integrates directly with WooCommerce rather
than depending on a specific WordPress theme.

The plugin has no settings page, database tables, external connections, or
customer-specific dependencies. It does not modify product data, prices, stock
quantities, global WooCommerce settings, upsells, cross-sells, or the normal
catalog.

## Features

- Filters native WooCommerce related products only.
- Keeps `instock` and `onbackorder` products.
- Theme-independent architecture.
- No dependency on Avada or any other specific WordPress theme.
- Uses native WooCommerce APIs and filters.
- No theme template overrides or custom CSS required.
- Fails safely when WooCommerce is inactive.
- Uses WooCommerce product APIs rather than direct SQL.
- Requires no configuration.
- Deactivates cleanly without stored data.

## How it works

After `plugins_loaded`, the plugin checks whether WooCommerce's `wc_get_product()`
function is available. If so, it registers the `woocommerce_related_products`
filter.

The callback receives WooCommerce's related-product ID list and removes IDs for
which `wc_get_product()` is unavailable or `is_in_stock()` returns false. The
filter is applied to both freshly generated and transient-cached candidate
lists. Existing query arguments and meta queries are not changed.

The implementation does not use direct SQL and does not alter WooCommerce's
related-products cache. It may display fewer products than the configured limit
when unavailable candidates are removed.

## Requirements

- WordPress with support for the `Requires Plugins` plugin header.
- WooCommerce active.
- A PHP version supported by the installed WordPress and WooCommerce versions.

The tested versions below are compatibility evidence, not minimum requirements.

## Tested compatibility

The following results were confirmed on **2026-12-31**. Tested versions are not
minimum requirements.

| Component | Version | Test status |
| --- | --- | --- |
| WooCommerce | 11.3.2 | Manual functional test passed |
| Avada Builder | 3.11.14 | Manual integration test passed |
| Avada Core | 5.11.14 | Manual integration test passed |
| Avada Custom Branding | 1.2 | Present in tested environment |
| PHP CLI | 8.2.37 | Syntax validation passed |
| WordPress | 7.2 | Manual integration test passed |
| Avada Theme | 7.11.14 | Manual integration test passed |
| Webserver PHP | 8.2.37 | Runtime environment tested |

PHP CLI syntax validation is separate from PHP webserver runtime compatibility.
WooCommerce 11.4.2 has not been tested. Storefront, Astra, Flatsome, and other
themes have not been tested.

The plugin has no direct Avada dependency. Theme compatibility depends on use of
WooCommerce's native related-products function.

## Theme compatibility

LENIX Related Products Stock Filter is designed to be theme-independent. It
integrates directly with WooCommerce through the native
`woocommerce_related_products` filter rather than modifying theme templates.

The plugin is designed to work with themes that use the standard WooCommerce
related-products functionality.

Avada 7.11.14 has been successfully tested in a production environment. Other
themes have not yet been individually tested.

Themes or third-party plugins using custom related-product queries may bypass
the standard WooCommerce filter.

## Installation

1. Copy this directory to `wp-content/plugins/`.
2. Activate **LENIX Related Products Stock Filter** from **Plugins**.
3. Keep WooCommerce active.

No additional configuration is required.

## Configuration

There is no configuration UI and no plugin option. Activation enables the
filter; deactivation removes it. No data cleanup is required.

## Frequently asked questions

### Does this change stock, prices, or product data?

No. It only filters the related-products result before rendering.

### Are upsells and cross-sells affected?

No. They are outside the registered filter.

### Are backorder products hidden?

No. WooCommerce considers products available on backorder to be in stock for
customer-facing availability.

### Does the plugin require Avada?

No. WooCommerce is the only required plugin. Avada was used during the initial
integration test but is not a dependency.

## Known limitations

- A custom theme, block, or plugin that builds a separate related-products list
  without calling WooCommerce's native related-products function may bypass the
  filter.
- The plugin removes unavailable candidates; it does not run a second query to
  fill every display slot.
- Custom implementations may have their own caching and rendering behavior.

## Performance considerations

The plugin checks only the candidate IDs supplied by WooCommerce and uses
`wc_get_product()`, allowing WooCommerce's normal product caching to be used.
It performs no additional database query of its own and does not invalidate or
rewrite WooCommerce transients.

## Privacy

The plugin does not collect, store, transmit, or share personal data. It makes
no external network connections and stores no settings or customer information.

## Support

For project information and support, visit [LENIX Network Solutions](https://www.lenix.at).
When the repository is publicly available, reproducible technical issues may be
reported through its GitHub issue tracker.

## License

GPL-3.0-or-later. See [LICENSE](LICENSE).

## Author

[LENIX Network Solutions](https://www.lenix.at)
